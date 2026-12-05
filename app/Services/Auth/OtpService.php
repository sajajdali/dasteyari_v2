<?php

namespace App\Services\Auth;

use App\Models\OtpCode;
use App\Services\Sms\SmsService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class OtpService
{
    public function __construct(private SmsService $sms) {}

    public function issue(string $phone, string $purpose, int $digits = 4): string
    {
        $code = str_pad((string) random_int(0, (10 ** $digits) - 1), $digits, '0', STR_PAD_LEFT);
        OtpCode::query()->create([
            'phone' => $phone,
            'purpose' => $purpose,
            'code_hash' => Hash::make($code),
            'expires_at' => now()->addMinutes(2),
            'attempts' => 0,
            'ip' => request()?->ip(),
        ]);
        $this->sms->sendOtp($phone, $code, $purpose);

        return app()->environment('local', 'testing') ? $code : 'sent';
    }

    public function verify(string $phone, string $purpose, string $code): void
    {
        $otp = OtpCode::query()
            ->where('phone', $phone)
            ->where('purpose', $purpose)
            ->whereNull('consumed_at')
            ->latest('id')
            ->first();

        if (! $otp || $otp->expires_at->isPast()) {
            throw ValidationException::withMessages(['code' => 'کد واردشده صحیح نیست.']);
        }
        if ($otp->attempts >= 5) {
            throw ValidationException::withMessages(['code' => 'کد واردشده صحیح نیست.']);
        }
        if (! Hash::check(enDigits($code), $otp->code_hash)) {
            $otp->increment('attempts');
            throw ValidationException::withMessages(['code' => 'کد واردشده صحیح نیست.']);
        }
        $otp->update(['consumed_at' => now()]);
    }
}
