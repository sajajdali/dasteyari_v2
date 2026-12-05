<?php

namespace App\Livewire\Admin\Logs;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('لاگ فعالیت‌ها')]
class Index extends Component
{
    public function render()
    {
        return view('livewire.admin.logs.index');
    }
}
