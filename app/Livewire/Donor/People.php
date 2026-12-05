<?php

namespace App\Livewire\Donor;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.donor')]
#[Title('افراد من')]
class People extends Component
{
    public function render()
    {
        return view('livewire.donor.people');
    }
}
