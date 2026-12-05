<?php

namespace App\Livewire\Admin\Intake;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('جزئیات درخواست')]
class Show extends Component
{
    public function render()
    {
        return view('livewire.admin.intake.show');
    }
}
