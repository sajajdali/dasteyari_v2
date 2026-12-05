<?php

namespace App\Actions;

class SupportTransferHandler
{
    public function handle($subject, array $payload, array $config, $actor): void
    {
        $given = (int) $subject->given_total;
        $months = (int) $subject->months_count;
        $payments = (int) $subject->payments_count;
        \App\Models\Transfer::query()->create([
            'support_id' => $subject->id,
            'request_id' => $subject->request_id,
            'from_donor_id' => $subject->donor_id,
            'to_donor_id' => $payload['to_donor_id'] ?? null,
            'mode' => $payload['mode'] ?? 'site',
            'slot' => $payload['slot'] ?? null,
            'reason_id' => $payload['reason_id'] ?? null,
            'reason_text' => $payload['reason_text'] ?? null,
            'description' => $payload['description'] ?? null,
            'admin_id' => $actor?->id,
            'given_snapshot' => $given,
            'months_snapshot' => $months,
            'payments_snapshot' => $payments,
            'created_at' => now(),
        ]);
        $subject->update(['status' => 'transferred']);
        \App\Models\Pledge::query()->where('support_id', $subject->id)->whereIn('status', ['pending', 'late', 'partial'])
            ->update(['status' => 'canceled']);
        if (! empty($payload['to_donor_id'])) {
            $new = \App\Models\Support::query()->create([
                'donor_id' => $payload['to_donor_id'],
                'request_id' => $subject->request_id,
                'plan' => $subject->plan,
                'amount' => $subject->amount,
                'started_at' => now(),
                'status' => 'active',
            ]);
        }
    }
}
