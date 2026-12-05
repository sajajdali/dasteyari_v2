<?php

namespace App\Services\Finance\Gateway;

use App\Models\Transaction;
use Illuminate\Support\Str;

class FakePaymentGateway implements PaymentGateway
{
    public function start(Transaction $tx): array
    {
        $token = 'fake_'.Str::random(12);

        return [
            'ok' => true,
            'redirect_url' => url('/payment/fake/'.$tx->code.'?token='.$token),
            'ref' => $token,
        ];
    }

    public function verify(Transaction $tx, array $payload): array
    {
        if (($payload['status'] ?? '') === 'ok') {
            return ['ok' => true, 'ref' => $payload['token'] ?? $tx->ref];
        }

        return ['ok' => false, 'error' => 'payment_failed'];
    }

    public function name(): string
    {
        return 'fake';
    }
}
