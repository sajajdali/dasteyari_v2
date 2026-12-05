<?php

namespace App\Livewire\Admin;

use App\Models\CaseRequest;
use App\Models\Donor;
use App\Models\Handover;
use App\Models\LedgerEntry;
use App\Models\Pledge;
use App\Models\Referral;
use App\Models\Task;
use App\Models\Transaction;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('داشبورد')]
class Dashboard extends Component
{
    #[Computed]
    public function myTasks()
    {
        $uid = auth('admin')->id();

        return Task::query()
            ->whereHas('assignees', fn ($q) => $q->where('user_id', $uid))
            ->whereIn('state', ['open', 'doing'])
            ->orderBy('due_at')
            ->limit(8)
            ->get();
    }

    #[Computed]
    public function myReferrals()
    {
        return Referral::query()
            ->where('to_user_id', auth('admin')->id())
            ->where('state', 'open')
            ->latest('id')
            ->limit(8)
            ->get();
    }

    #[Computed]
    public function stats(): array
    {
        $monthStart = now('Asia/Tehran')->startOfMonth()->utc();
        $monthIn = (int) Transaction::query()
            ->where('status', 'ok')
            ->where('kind', 'in')
            ->where('paid_at', '>=', $monthStart)
            ->sum('amount');

        $fundAccountId = \App\Models\Account::query()->where('key', 'admin_fund')->value('id');
        $fundBalance = (int) LedgerEntry::query()
            ->where('account_id', $fundAccountId)
            ->orderByDesc('id')
            ->value('balance_after');

        $openPledges = (int) Pledge::query()->whereIn('status', ['pending', 'late', 'partial'])->sum('amount');
        $activeNeedies = CaseRequest::query()->whereIn('status', ['published', 'funding'])->count();
        $pendingIntake = CaseRequest::query()->where('status', 'pending_review')->count();
        $latePledges = Pledge::query()->where('status', 'late')->count();
        $orphans = CaseRequest::query()
            ->whereIn('status', ['published', 'funding'])
            ->whereDoesntHave('supports', fn ($q) => $q->where('status', 'active'))
            ->count();

        return compact('monthIn', 'fundBalance', 'openPledges', 'activeNeedies', 'pendingIntake', 'latePledges', 'orphans');
    }

    #[Computed]
    public function recentNeedies()
    {
        return CaseRequest::query()->with('needy')->latest('requested_at')->limit(6)->get();
    }

    #[Computed]
    public function openHandovers()
    {
        return Handover::query()->where('state', 'open')->with('donor')->limit(5)->get();
    }

    public function render()
    {
        return view('livewire.admin.dashboard');
    }
}
