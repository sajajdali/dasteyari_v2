<?php

namespace App\Livewire\Admin\Overdue;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('معوقات')]
class Index extends Component
{
    public function render()
    {
        return view('livewire.admin.overdue.index');
    }
}
