<?php

namespace App\Livewire\Admin\Settings;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('جزئیات تنظیمات')]
class Show extends Component
{
    public function render()
    {
        return view('livewire.admin.settings.show');
    }
}
