<?php

namespace App\Livewire\Site;

use App\Models\Transaction;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.design')]
#[Title('نتیجه پرداخت')]
class PaymentResult extends Component
{
    public string $code;

    public function mount(string $code): void
    {
        $this->code = $code;
    }

    public function render()
    {
        $tx = Transaction::query()->where('code', $this->code)->firstOrFail();

        return view('livewire.site.paymentresult', [
            'tx' => $tx,
            'ok' => $tx->status === 'ok',
        ]);
    }
}
