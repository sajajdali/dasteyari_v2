<?php

namespace App\Livewire\Admin\Tasks;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('وظایف کارمندان')]
class Index extends Component
{
    public function render()
    {
        return view('livewire.admin.tasks.index');
    }
}
