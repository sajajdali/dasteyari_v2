<?php

namespace App\Livewire\Admin\Donors;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('خیرین')]
class Index extends Component
{
    public function render()
    {
        return view('livewire.admin.donors.index');
    }
}
