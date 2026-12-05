<?php

namespace App\Livewire\Admin\Tickets;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('تیکت‌ها')]
class Index extends Component
{
    public function render()
    {
        return view('livewire.admin.tickets.index');
    }
}
