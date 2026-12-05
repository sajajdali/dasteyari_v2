<?php

namespace App\Livewire\Site;

use App\Models\Audit;
use App\Models\Campaign;
use App\Models\CaseRequest;
use App\Models\NeedGroup;
use App\Models\Post;
use App\Models\Transaction;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.site')]
#[Title('دست یاری')]
class Home extends Component
{
    public function render()
    {
        return view('livewire.site.home', [
            'cases' => CaseRequest::query()
                ->with('needy', 'needGroup')
                ->whereIn('status', ['published', 'funding'])
                ->latest('published_at')
                ->limit(6)
                ->get(),
            'groups' => NeedGroup::query()->where('active', true)->orderBy('order')->get()
                ->map(function (NeedGroup $g) {
                    $g->active_cases = CaseRequest::query()
                        ->where('need_group_id', $g->id)
                        ->whereIn('status', ['published', 'funding'])
                        ->count();

                    return $g;
                }),
            'campaigns' => Campaign::query()->where('state', 'running')->latest('id')->limit(3)->get(),
            'posts' => Post::query()->where('state', 'published')->latest('published_at')->limit(3)->get(),
            'recentHelps' => Transaction::query()
                ->where('status', 'ok')
                ->where('kind', 'in')
                ->whereNotNull('request_id')
                ->latest('paid_at')
                ->limit(8)
                ->get(),
            'audit' => Audit::query()->latest('published_at')->first(),
            'monthTotal' => (int) Transaction::query()
                ->where('status', 'ok')
                ->where('kind', 'in')
                ->where('paid_at', '>=', now('Asia/Tehran')->startOfMonth()->utc())
                ->sum('amount'),
        ]);
    }
}
