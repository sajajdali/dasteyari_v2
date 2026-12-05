<?php

use App\Services\Finance\PaymentService;

test('split remaining sums exactly to total', function () {
    $svc = app(PaymentService::class);
    $parts = $svc->splitRemaining(1000, [300, 500, 200]);
    expect(array_sum($parts))->toBe(1000)
        ->and($parts[0])->toBeLessThanOrEqual(300)
        ->and($parts[1])->toBeLessThanOrEqual(500)
        ->and($parts[2])->toBeLessThanOrEqual(200);
});
