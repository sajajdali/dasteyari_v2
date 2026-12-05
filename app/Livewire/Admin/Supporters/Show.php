<?php

namespace App\Livewire\Admin\Supporters;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('پروفایل پشتیبان')]
class Show extends Component
{
    public function render()
    {
        return view('livewire.admin.supporters.show');
    }
}
