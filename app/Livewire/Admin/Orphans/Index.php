<?php

namespace App\Livewire\Admin\Orphans;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('بدون حامی')]
class Index extends Component
{
    public function render()
    {
        return view('livewire.admin.orphans.index');
    }
}
