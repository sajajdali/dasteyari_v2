<?php

namespace App\Livewire\Site;

use App\Models\CaseRequest;
use App\Models\NeedGroup;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.site')]
#[Title('پرونده‌ها')]
class Cases extends Component
{
    use WithPagination;

    #[Url]
    public string $q = '';

    #[Url]
    public string $group = '';

    public function render()
    {
        $items = CaseRequest::query()
            ->with(['needy', 'needGroup'])
            ->whereIn('status', ['published', 'funding'])
            ->search($this->q ?: null)
            ->when($this->group !== '', fn ($q) => $q->whereHas('needGroup', fn ($g) => $g->where('key', $this->group)))
            ->latest('published_at')
            ->paginate(12);

        return view('livewire.site.cases', [
            'items' => $items,
            'groups' => NeedGroup::query()->where('active', true)->orderBy('order')->get(),
        ]);
    }
}
