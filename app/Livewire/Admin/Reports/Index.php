<?php

namespace App\Livewire\Admin\Reports;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('گزارش‌ها')]
class Index extends Component
{
    public function render()
    {
        return view('livewire.admin.reports.index');
    }
}
