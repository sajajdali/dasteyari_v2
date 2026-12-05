<?php

namespace App\Livewire\Site;

use App\Models\CaseRequest;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.site')]
#[Title('جزئیات پرونده')]
class CaseShow extends Component
{
    public string $code;

    public function mount(string $code): void
    {
        $this->code = $code;
    }

    public function render()
    {
        $case = CaseRequest::query()
            ->with(['needy', 'needGroup', 'costs', 'faqs'])
            ->where('code', $this->code)
            ->whereIn('status', ['published', 'funding', 'funded'])
            ->firstOrFail();

        return view('livewire.site.caseshow', [
            'case' => $case,
        ]);
    }
}
