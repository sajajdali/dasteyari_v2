<?php

namespace App\Livewire\Admin\Intake;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('درخواست‌های کاربران')]
class Index extends Component
{
    public function render()
    {
        return view('livewire.admin.intake.index');
    }
}
