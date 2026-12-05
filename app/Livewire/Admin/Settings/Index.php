<?php

namespace App\Livewire\Admin\Settings;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('تنظیمات')]
class Index extends Component
{
    public function render()
    {
        return view('livewire.admin.settings.index');
    }
}
