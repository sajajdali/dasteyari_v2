<?php

namespace App\Services\Finance;

use App\Models\Account;
use App\Models\CaseRequest;
use App\Models\Transaction;
use App\Services\Finance\Gateway\FakePaymentGateway;
use App\Services\Finance\Gateway\PaymentGateway;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class GatewayPaymentService
{
    public function gateway(): PaymentGateway
    {
        return new FakePaymentGateway;
    }

    public function startGuestPayment(CaseRequest $request, int $amountRial, array $meta = []): array
    {
        if ($amountRial <= 0) {
            throw ValidationException::withMessages(['amount' => 'مبلغ نامعتبر است.']);
        }
        $account = Account::query()->where('key', 'case_funds')->firstOrFail();
        $gw = $this->gateway();

        $tx = Transaction::query()->create([
            'code' => 'TX-'.strtoupper(Str::random(8)),
            'kind' => 'in',
            'account_id' => $account->id,
            'guest_phone' => $meta['guest_phone'] ?? null,
            'payer_name' => $meta['payer_name'] ?? null,
            'display_name' => $meta['display_name'] ?? null,
            'anon' => ! empty($meta['anon']),
            'target_type' => 'request',
            'request_id' => $request->id,
            'supporter_id' => $meta['supporter_id'] ?? null,
            'amount' => $amountRial,
            'way' => 'gateway',
            'status' => 'pending',
            'manual' => false,
            'recurring' => ! empty($meta['recurring']),
            'meta' => $meta,
        ]);

        $start = $gw->start($tx);
        if (! $start['ok']) {
            $tx->update(['status' => 'failed']);
            throw ValidationException::withMessages(['gateway' => $start['error'] ?? 'خطای درگاه']);
        }
        $tx->update(['ref' => $start['ref'] ?? null]);

        return ['transaction' => $tx, 'redirect_url' => $start['redirect_url']];
    }

    public function complete(string $code, array $payload): Transaction
    {
        return DB::transaction(function () use ($code, $payload) {
            $tx = Transaction::query()->where('code', $code)->lockForUpdate()->firstOrFail();
            if ($tx->status === 'ok') {
                return $tx; // idempotent
            }
            $result = $this->gateway()->verify($tx, $payload);
            if (! $result['ok']) {
                $tx->update(['status' => 'failed']);

                return $tx->refresh();
            }
            $tx->update([
                'status' => 'ok',
                'paid_at' => now(),
                'ref' => $result['ref'] ?? $tx->ref,
            ]);
            app(PaymentService::class)->allocateSuccessful($tx->refresh());

            return $tx->refresh();
        });
    }
}
