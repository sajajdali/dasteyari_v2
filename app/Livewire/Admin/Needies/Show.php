<?php

namespace App\Livewire\Admin\Needies;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('پروفایل نیازمند')]
class Show extends Component
{
    public function render()
    {
        return view('livewire.admin.needies.show');
    }
}
