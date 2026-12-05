<?php

namespace App\Livewire\Donor;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.donor')]
#[Title('داشبورد')]
class Dashboard extends Component
{
    public function render()
    {
        return view('livewire.donor.dashboard');
    }
}
