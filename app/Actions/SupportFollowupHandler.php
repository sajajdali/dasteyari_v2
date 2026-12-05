<?php

namespace App\Actions;

class SupportFollowupHandler
{
    public function handle($subject, array $payload, array $config, $actor): void
    {
        $n = (int) \App\Models\SupportFollowup::query()->where('support_id', $subject->id)->count() + 1;
        $grace = (int) ($payload['grace_days'] ?? 3);
        \App\Models\SupportFollowup::query()->create([
            'support_id' => $subject->id,
            'n' => $n,
            'admin_id' => $actor?->id,
            'result' => $payload['result'] ?? null,
            'grace_days' => $grace,
            'due_at' => now()->addDays($grace),
            'note' => $payload['note'] ?? null,
            'created_at' => now(),
        ]);
    }
}
