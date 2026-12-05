<?php

namespace App\Livewire\Admin\Supporters;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('پشتیبانان')]
class Index extends Component
{
    public function render()
    {
        return view('livewire.admin.supporters.index');
    }
}
