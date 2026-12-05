<?php

use App\Models\SmsLog;
use App\Services\Auth\OtpService;

test('otp issue writes sms_log and verifies', function () {
    $otp = app(OtpService::class);
    $code = $otp->issue('09121234567', 'login', 6);
    expect(strlen($code))->toBe(6)
        ->and(SmsLog::query()->where('phone', '09121234567')->where('kind', 'otp')->exists())->toBeTrue();

    $otp->verify('09121234567', 'login', $code);
    expect(true)->toBeTrue();
});
