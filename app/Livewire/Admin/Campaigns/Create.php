<?php

namespace App\Livewire\Admin\Campaigns;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('کمپین جدید')]
class Create extends Component
{
    public function render()
    {
        return view('livewire.admin.campaigns.create');
    }
}
