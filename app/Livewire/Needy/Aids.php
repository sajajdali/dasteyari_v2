<?php

namespace App\Livewire\Needy;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.needy')]
#[Title('کمک‌های دریافتی')]
class Aids extends Component
{
    public function render()
    {
        return view('livewire.needy.aids');
    }
}
