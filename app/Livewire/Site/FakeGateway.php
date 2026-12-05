<?php

namespace App\Livewire\Site;

use App\Models\Transaction;
use App\Services\Finance\GatewayPaymentService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.design')]
#[Title('درگاه آزمایشی')]
class FakeGateway extends Component
{
    public string $code;

    public string $token = '';

    public function mount(string $code): void
    {
        $this->code = $code;
        $this->token = (string) request('token', '');
        Transaction::query()->where('code', $code)->where('status', 'pending')->firstOrFail();
    }

    public function succeed(GatewayPaymentService $payments)
    {
        $tx = $payments->complete($this->code, ['status' => 'ok', 'token' => $this->token]);

        return redirect()->route('site.payment.result', $tx->code);
    }

    public function fail(GatewayPaymentService $payments)
    {
        $tx = $payments->complete($this->code, ['status' => 'fail', 'token' => $this->token]);

        return redirect()->route('site.payment.result', $tx->code);
    }

    public function render()
    {
        return view('livewire.site.fake-gateway', [
            'tx' => Transaction::query()->where('code', $this->code)->firstOrFail(),
        ]);
    }
}
