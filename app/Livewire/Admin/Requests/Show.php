<?php

namespace App\Livewire\Admin\Requests;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('صفحه کامل درخواست')]
class Show extends Component
{
    public function render()
    {
        return view('livewire.admin.requests.show');
    }
}
