<?php

namespace App\Livewire\Admin\Reassign;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('تعیین تکلیف')]
class Index extends Component
{
    public function render()
    {
        return view('livewire.admin.reassign.index');
    }
}
