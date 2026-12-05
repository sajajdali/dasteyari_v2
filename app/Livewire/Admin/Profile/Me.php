<?php

namespace App\Livewire\Admin\Profile;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('پروفایل من')]
class Me extends Component
{
    public function render()
    {
        return view('livewire.admin.profile.me');
    }
}
