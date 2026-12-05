<?php

namespace App\Livewire\Needy;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.needy')]
#[Title('خانه')]
class Home extends Component
{
    public function render()
    {
        return view('livewire.needy.home');
    }
}
