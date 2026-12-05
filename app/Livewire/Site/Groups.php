<?php

namespace App\Livewire\Site;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.site')]
#[Title('گروه‌های کمک')]
class Groups extends Component
{
    public function render()
    {
        return view('livewire.site.groups');
    }
}
