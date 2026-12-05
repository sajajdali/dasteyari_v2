<?php

namespace App\Livewire\Needy;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.needy')]
#[Title('درخواست‌های من')]
class Requests extends Component
{
    public function render()
    {
        return view('livewire.needy.requests');
    }
}
