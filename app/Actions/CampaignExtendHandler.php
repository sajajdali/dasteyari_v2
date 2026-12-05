<?php

namespace App\Actions;

class CampaignExtendHandler
{
    public function handle($subject, array $payload, array $config, $actor): void
    {
        if (! empty($payload['ends_at'])) {
            $subject->update(['ends_at' => $payload['ends_at']]);
        } elseif (! empty($payload['extend_days'])) {
            $base = $subject->ends_at ? \Illuminate\Support\Carbon::parse($subject->ends_at) : now();
            $subject->update(['ends_at' => $base->addDays((int) $payload['extend_days'])]);
        }
    }
}
