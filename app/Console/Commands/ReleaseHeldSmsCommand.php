<?php

namespace App\Console\Commands;

use App\Models\SmsLog;
use App\Services\Sms\SmsService;
use Illuminate\Console\Command;

class ReleaseHeldSmsCommand extends Command
{
    protected $signature = 'sms:release-held';

    protected $description = 'ارسال پیامک‌های نگه‌داشته‌شده خارج از ساعت مجاز';

    public function handle(SmsService $sms): int
    {
        $rows = SmsLog::query()
            ->where('state', 'held')
            ->where('held_until', '<=', now())
            ->orderBy('id')
            ->limit(200)
            ->get();

        $released = 0;
        foreach ($rows as $row) {
            // Re-queue by calling send which creates a new attempt; mark held as failed-superseded
            $result = $sms->send($row->phone, (string) $row->text, [
                'to_name' => $row->to_name,
                'side' => $row->side,
                'kind' => $row->kind,
                'source' => $row->source.'|release-held',
            ], essential: $row->kind === 'otp' || $row->kind === 'receipt');

            $row->update([
                'state' => 'failed',
                'error' => 'released_as_'.$result->id,
            ]);
            $released++;
        }

        $this->info("Released {$released} held SMS");

        return self::SUCCESS;
    }
}
