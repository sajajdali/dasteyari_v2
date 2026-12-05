<?php

namespace App\Livewire\Admin\Needies;

use App\Models\CaseRequest;
use App\Models\NeedGroup;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('نیازمندان')]
class Index extends Component
{
    use WithPagination;

    #[Url]
    public string $q = '';

    #[Url]
    public string $status = '';

    #[Url]
    public string $group = '';

    #[Computed]
    public function staleCount(): int
    {
        $days = (int) setting('stale_days', 50);

        return CaseRequest::query()
            ->whereIn('status', ['published', 'funding'])
            ->where('requested_at', '<=', now()->subDays($days))
            ->whereDoesntHave('supports', fn ($q) => $q->where('status', 'active'))
            ->count();
    }

    public function render()
    {
        $items = CaseRequest::query()
            ->with(['needy', 'needGroup', 'supports'])
            ->search($this->q ?: null)
            ->when($this->status !== '', fn ($q) => $q->where('status', $this->status))
            ->when($this->group !== '', fn ($q) => $q->where('need_group_id', $this->group))
            ->latest('requested_at')
            ->paginate(20);

        return view('livewire.admin.needies.index', [
            'items' => $items,
            'groups' => NeedGroup::query()->where('active', true)->orderBy('order')->get(),
            'total' => CaseRequest::query()->count(),
            'monthly' => CaseRequest::query()->where('plan', 'monthly')->count(),
            'once' => CaseRequest::query()->where('plan', 'once')->count(),
            'queueCount' => CaseRequest::query()->where('status', 'queued')->count(),
        ]);
    }
}
