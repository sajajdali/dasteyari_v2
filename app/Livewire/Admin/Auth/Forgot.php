<?php

namespace App\Livewire\Admin\Auth;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('بازیابی گذرواژه')]
class Forgot extends Component
{
    public function render()
    {
        return view('livewire.admin.auth.forgot');
    }
}
