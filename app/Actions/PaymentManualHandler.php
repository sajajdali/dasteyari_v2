<?php

namespace App\Actions;

class PaymentManualHandler
{
    public function handle($subject, array $payload, array $config, $actor): void
    {
        app(\App\Services\Finance\PaymentService::class)->manualPayment($subject, $payload, $actor);
    }
}
