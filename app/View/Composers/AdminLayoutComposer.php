<?php

namespace App\View\Composers;

use App\Models\Account;
use App\Models\LedgerEntry;
use App\Models\Pledge;
use Illuminate\View\View;

class AdminLayoutComposer
{
    public function compose(View $view): void
    {
        $fundAccountId = Account::query()->where('key', 'admin_fund')->value('id');
        $view->with([
            'fundBalance' => (int) LedgerEntry::query()
                ->where('account_id', $fundAccountId)
                ->orderByDesc('id')
                ->value('balance_after'),
            'openPledges' => (int) Pledge::query()
                ->whereIn('status', ['pending', 'late', 'partial'])
                ->sum('amount'),
        ]);
    }
}
