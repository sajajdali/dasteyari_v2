<?php

namespace App\Livewire\Admin\Needies;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('ثبت نیازمند جدید')]
class Create extends Component
{
    public function render()
    {
        return view('livewire.admin.needies.create');
    }
}
