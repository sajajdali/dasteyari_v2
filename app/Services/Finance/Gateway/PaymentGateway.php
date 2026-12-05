<?php

namespace App\Services\Finance\Gateway;

use App\Models\Transaction;

interface PaymentGateway
{
    /** @return array{ok:bool, redirect_url?:string, ref?:string, error?:string} */
    public function start(Transaction $tx): array;

    /** @return array{ok:bool, ref?:string, error?:string} */
    public function verify(Transaction $tx, array $payload): array;

    public function name(): string;
}
