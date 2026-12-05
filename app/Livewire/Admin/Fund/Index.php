<?php

namespace App\Livewire\Admin\Fund;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('صندوق')]
class Index extends Component
{
    public function render()
    {
        return view('livewire.admin.fund.index');
    }
}
