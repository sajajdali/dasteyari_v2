<?php

namespace App\Services\Finance;

use App\Models\Account;
use App\Models\Allocation;
use App\Models\CaseRequest;
use App\Models\LedgerEntry;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PaymentService
{
    public function manualPayment(CaseRequest $request, array $payload, ?User $actor): Transaction
    {
        $amount = (int) enDigits((string) ($payload['amount'] ?? 0));
        if ($amount <= 0) {
            throw ValidationException::withMessages(['amount' => 'مبلغ نامعتبر است.']);
        }

        $needsSecond = ! empty($payload['needs_second_approval']);
        $account = Account::query()->where('key', 'case_funds')->firstOrFail();

        return DB::transaction(function () use ($request, $payload, $actor, $amount, $needsSecond, $account) {
            $tx = Transaction::query()->create([
                'code' => 'TX-'.strtoupper(Str::random(8)),
                'kind' => 'in',
                'account_id' => $account->id,
                'payer_name' => $payload['payer_name'] ?? null,
                'display_name' => $payload['display_name'] ?? ($payload['payer_name'] ?? null),
                'anon' => ! empty($payload['anon']),
                'target_type' => 'request',
                'request_id' => $request->id,
                'amount' => $amount,
                'way' => $payload['way'] ?? 'card',
                'ref' => $payload['ref'] ?? null,
                'status' => $needsSecond ? 'pending_second_approval' : 'ok',
                'paid_at' => $payload['paid_at'] ?? now(),
                'registered_by' => $actor?->id,
                'manual' => true,
                'description' => $payload['description'] ?? null,
                'receipt_path' => $payload['receipt_path'] ?? null,
            ]);

            if (! $needsSecond) {
                $this->allocateSuccessful($tx);
            }

            return $tx;
        });
    }

    public function allocateSuccessful(Transaction $tx): void
    {
        if ($tx->status !== 'ok' || $tx->kind !== 'in') {
            return;
        }
        if ($tx->target_type === 'fund') {
            $this->creditLedger($tx->account_id, $tx, (int) $tx->amount);

            return;
        }

        Allocation::query()->create([
            'transaction_id' => $tx->id,
            'request_id' => $tx->request_id,
            'campaign_id' => $tx->campaign_id,
            'fund' => false,
            'amount' => $tx->amount,
            'rule' => 'direct',
            'created_at' => now(),
        ]);

        if ($tx->request_id) {
            $request = CaseRequest::query()->lockForUpdate()->find($tx->request_id);
            $funded = (int) $request->amount_funded + (int) $tx->amount;
            $status = $request->status;
            if (in_array($status, ['published', 'funding'], true) && $funded > 0) {
                $status = $funded >= (int) $request->amount ? 'funded' : 'funding';
            }
            $request->update([
                'amount_funded' => min($funded, (int) $request->amount),
                'status' => $status,
            ]);
        }

        $this->creditLedger($tx->account_id, $tx, (int) $tx->amount);
    }

    public function creditLedger(int $accountId, ?Transaction $tx, int $amount): void
    {
        $last = LedgerEntry::query()->where('account_id', $accountId)->orderByDesc('id')->value('balance_after');
        $balance = (int) $last + $amount;
        LedgerEntry::query()->create([
            'account_id' => $accountId,
            'transaction_id' => $tx?->id,
            'direction' => 'credit',
            'amount' => $amount,
            'balance_after' => $balance,
            'created_at' => now(),
        ]);
    }

    public function splitRemaining(int $total, array $remainders): array
    {
        $sum = array_sum($remainders);
        if ($sum <= 0) {
            return array_fill(0, count($remainders), 0);
        }
        $raw = [];
        $allocated = 0;
        foreach ($remainders as $i => $rem) {
            $share = (int) floor($total * ($rem / $sum));
            $share = min($share, $rem);
            $raw[$i] = $share;
            $allocated += $share;
        }
        $left = $total - $allocated;
        // give rounding remainder to largest remaining capacity
        arsort($remainders);
        foreach (array_keys($remainders) as $i) {
            if ($left <= 0) {
                break;
            }
            $cap = $remainders[$i] - $raw[$i];
            if ($cap <= 0) {
                continue;
            }
            $add = min($cap, $left);
            $raw[$i] += $add;
            $left -= $add;
        }
        ksort($raw);

        return $raw;
    }
}
