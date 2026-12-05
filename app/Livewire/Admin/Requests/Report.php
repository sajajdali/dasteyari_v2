<?php

namespace App\Livewire\Admin\Requests;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('گزارش کامل')]
class Report extends Component
{
    public function render()
    {
        return view('livewire.admin.requests.report');
    }
}
