<?php

namespace App\Livewire\Needy\Auth;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.needy')]
#[Title('ثبت درخواست کمک')]
class Register extends Component
{
    public function render()
    {
        return view('livewire.needy.auth.register');
    }
}
