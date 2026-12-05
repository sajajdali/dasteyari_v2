<?php

namespace App\Livewire\Admin\Sms;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('آرشیو پیامک')]
class Index extends Component
{
    public function render()
    {
        return view('livewire.admin.sms.index');
    }
}
