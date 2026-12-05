<?php

namespace App\Services\Sms;

use App\Models\Setting;
use App\Models\SmsLog;
use Carbon\Carbon;

class SmsService
{
    public function gateway(): SmsGateway
    {
        $driver = (string) config('services.sms.driver', env('SMS_DRIVER', 'fake'));
        if ($driver === 'shsms') {
            $token = (string) (Setting::getValue('sms.api_key') ?: config('services.sms.api_key'));
            $endpoint = (string) (Setting::getValue('sms.endpoint') ?: config('services.sms.endpoint', 'https://shsms.ir/api/v1/sendms'));
            $sandbox = (bool) filter_var(Setting::getValue('sms.sandbox', config('services.sms.sandbox', true)), FILTER_VALIDATE_BOOLEAN);

            return new ShsmsGateway($token, $endpoint, $sandbox);
        }

        return new FakeSmsGateway;
    }

    public function send(
        string $phone,
        string $text,
        array $attrs = [],
        bool $essential = false,
    ): SmsLog {
        $normalized = ShsmsGateway::normalizeMobile($phone);
        $parts = ShsmsGateway::estimateSegments($text);
        $unit = (int) config('services.sms.unit_cost', env('SMS_UNIT_COST', 1200));
        $cost = $parts * max(0, $unit);
        $gw = $this->gateway();

        if ($normalized === null) {
            return SmsLog::query()->create(array_merge([
                'phone' => mb_substr($phone, 0, 20),
                'text' => $text,
                'parts' => $parts,
                'cost' => 0,
                'state' => 'failed',
                'provider' => $gw->providerName(),
                'error' => 'invalid_mobile_number',
            ], $attrs));
        }

        $tz = 'Asia/Tehran';
        $nowLocal = now($tz);

        if (! $essential) {
            $cap = (int) (Setting::getValue('sms.daily_cap') ?? 20);
            $sentToday = SmsLog::query()
                ->where('phone', $normalized)
                ->whereIn('state', ['queued', 'sent', 'delivered'])
                ->where('kind', '!=', 'otp')
                ->whereDate('created_at', $nowLocal->toDateString())
                ->count();
            if ($cap > 0 && $sentToday >= $cap) {
                return SmsLog::query()->create(array_merge([
                    'phone' => $normalized,
                    'text' => $text,
                    'parts' => $parts,
                    'cost' => 0,
                    'state' => 'failed',
                    'provider' => $gw->providerName(),
                    'error' => 'daily_cap_exceeded',
                ], $attrs));
            }

            $from = (string) (Setting::getValue('sms.window_from') ?? '08:00');
            $to = (string) (Setting::getValue('sms.window_to') ?? '22:00');
            $hm = $nowLocal->format('H:i');
            if ($hm < $from || $hm > $to) {
                $heldUntil = $hm > $to
                    ? $nowLocal->copy()->addDay()->setTimeFromTimeString($from)->utc()
                    : $nowLocal->copy()->setTimeFromTimeString($from)->utc();

                return SmsLog::query()->create(array_merge([
                    'phone' => $normalized,
                    'text' => $text,
                    'parts' => $parts,
                    'cost' => $cost,
                    'state' => 'held',
                    'held_until' => $heldUntil,
                    'provider' => $gw->providerName(),
                ], $attrs));
            }
        }

        $template = (string) config('services.sms.text_template', 'generic-text');
        if (($attrs['kind'] ?? null) === 'otp') {
            $template = 'login-otp';
        }

        $otpCode = $attrs['otp_code'] ?? null;
        unset($attrs['otp_code']);

        $log = SmsLog::query()->create(array_merge([
            'phone' => $normalized,
            'text' => $text,
            'parts' => $parts,
            'cost' => $cost,
            'state' => 'queued',
            'provider' => $gw->providerName(),
            'template' => $template,
            'params' => $otpCode !== null ? ['otp' => enDigits((string) $otpCode)] : null,
        ], $attrs));

        $params = ($attrs['kind'] ?? null) === 'otp'
            ? [enDigits((string) ($otpCode ?? ''))]
            : [ShsmsGateway::stripBidiIsolates($text)];

        $result = $gw->sendPattern($normalized, $template, $params);
        $log->update([
            'state' => $result['ok'] ? 'sent' : 'failed',
            'provider_id' => $result['provider_id'],
            'http_status' => $result['http_status'],
            'request_payload' => $result['request_payload'],
            'is_sandbox' => $result['is_sandbox'],
            'error' => $result['error'],
            'cost' => $result['ok'] ? $cost : 0,
            'sent_at' => $result['ok'] ? now() : null,
        ]);

        return $log->refresh();
    }

    public function sendOtp(string $phone, string $code, string $purpose = 'login'): SmsLog
    {
        return $this->send($phone, "کد ورود شما: $code", [
            'kind' => 'otp',
            'source' => $purpose,
            'otp_code' => $code,
        ], essential: true);
    }
}
