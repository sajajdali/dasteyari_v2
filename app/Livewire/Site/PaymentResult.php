<?php

namespace App\Livewire\Site;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.site')]
#[Title('نتیجه پرداخت')]
class PaymentResult extends Component
{
    public function render()
    {
        return view('livewire.site.paymentresult');
    }
}
