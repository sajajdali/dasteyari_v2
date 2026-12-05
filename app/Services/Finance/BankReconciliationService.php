<?php

namespace App\Services\Finance;

use App\Models\ActivityLog;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Carbon;

class BankReconciliationService
{
    /**
     * @param  array<int, array{ref?:string,amount:int,date?:string}>  $bankRows  amounts in rials
     * @return array{matched:array, missing_in_bank:array, missing_in_system:array}
     */
    public function reconcile(array $bankRows, ?User $actor = null): array
    {
        $matched = [];
        $missingInSystem = [];
        $usedTxIds = [];

        foreach ($bankRows as $row) {
            $amount = (int) ($row['amount'] ?? 0);
            $ref = $row['ref'] ?? null;
            $q = Transaction::query()->where('status', 'ok')->where('kind', 'in')->where('amount', $amount);
            if ($ref) {
                $q->where('ref', $ref);
            }
            if (! empty($row['date'])) {
                $day = Carbon::parse($row['date']);
                $q->whereDate('paid_at', $day->toDateString());
            }
            $tx = $q->whereNotIn('id', $usedTxIds)->first();
            if ($tx) {
                $tx->update([
                    'reconciled_at' => now(),
                    'reconciled_by' => $actor?->id,
                ]);
                $usedTxIds[] = $tx->id;
                $matched[] = ['bank' => $row, 'transaction_id' => $tx->id, 'code' => $tx->code];
            } else {
                $missingInSystem[] = $row;
            }
        }

        $missingInBank = Transaction::query()
            ->where('status', 'ok')
            ->where('kind', 'in')
            ->whereNull('reconciled_at')
            ->whereNotIn('id', $usedTxIds)
            ->limit(200)
            ->get(['id', 'code', 'amount', 'ref', 'paid_at', 'manual'])
            ->toArray();

        ActivityLog::query()->create([
            'user_id' => $actor?->id,
            'role' => $actor?->getRoleNames()->first(),
            'ip' => request()?->ip(),
            'category' => 'finance',
            'description' => 'مغایرت‌گیری بانکی — مطابق: '.count($matched).' — ناموجود در سامانه: '.count($missingInSystem),
            'created_at' => now(),
        ]);

        return [
            'matched' => $matched,
            'missing_in_bank' => $missingInBank,
            'missing_in_system' => $missingInSystem,
        ];
    }
}
