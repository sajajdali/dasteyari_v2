<?php

namespace App\Livewire\Admin\Broadcast;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('جزئیات اطلاع‌رسانی')]
class Show extends Component
{
    public function render()
    {
        return view('livewire.admin.broadcast.show');
    }
}
