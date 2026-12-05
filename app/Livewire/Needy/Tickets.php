<?php

namespace App\Livewire\Needy;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.needy')]
#[Title('تیکت‌ها')]
class Tickets extends Component
{
    public function render()
    {
        return view('livewire.needy.tickets');
    }
}
