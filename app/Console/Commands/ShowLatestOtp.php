<?php

namespace App\Console\Commands;

use App\Models\SmsLog;
use Illuminate\Console\Command;

class ShowLatestOtp extends Command
{
    protected $signature = 'otp:latest {phone?}';

    protected $description = 'Show latest OTP from sms_log (local/fake driver smoke-testing)';

    public function handle(): int
    {
        $q = SmsLog::query()->where('kind', 'otp')->latest('id');
        if ($phone = $this->argument('phone')) {
            $q->where('phone', \App\Services\Sms\ShsmsGateway::normalizeMobile($phone) ?: $phone);
        }
        $log = $q->first();
        if (! $log) {
            $this->error('No OTP found.');

            return self::FAILURE;
        }
        $code = null;
        if (preg_match('/(\d{4,6})/u', (string) $log->text, $m)) {
            $code = $m[1];
        }
        $this->table(['phone', 'otp', 'source', 'created_at'], [[
            $log->phone,
            $code ?: '(see text)',
            $log->source,
            (string) $log->created_at,
        ]]);
        if ($code) {
            $this->info($code);
        }

        return self::SUCCESS;
    }
}
