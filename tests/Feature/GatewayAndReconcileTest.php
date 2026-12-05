<?php

use App\Models\CaseRequest;
use App\Models\Supporter;
use App\Models\Transaction;
use App\Models\User;
use App\Services\Finance\BankReconciliationService;
use App\Services\Finance\GatewayPaymentService;
use App\Services\Supporters\MediaPackService;

test('guest gateway payment completes idempotently', function () {
    $this->seed();
    $request = CaseRequest::query()->where('code', 'DY-2604')->firstOrFail();
    $before = (int) $request->amount_funded;

    $svc = app(GatewayPaymentService::class);
    $started = $svc->startGuestPayment($request, 1_000_000, [
        'guest_phone' => '09129998877',
        'payer_name' => 'مهمان تست',
        'display_name' => 'مهمان',
        'anon' => false,
    ]);

    expect($started['redirect_url'])->toContain('/payment/fake/')
        ->and($started['transaction']->status)->toBe('pending');

    $tx = $svc->complete($started['transaction']->code, ['status' => 'ok', 'token' => 'tok']);
    expect($tx->status)->toBe('ok');

    $again = $svc->complete($started['transaction']->code, ['status' => 'ok', 'token' => 'tok']);
    expect($again->status)->toBe('ok')
        ->and(Transaction::query()->where('code', $tx->code)->count())->toBe(1);

    $request->refresh();
    expect((int) $request->amount_funded)->toBe($before + 1_000_000);
});

test('bank reconciliation matches by amount and ref', function () {
    $this->seed();
    $admin = User::query()->where('phone', '09120000000')->where('kind', 'staff')->firstOrFail();
    $request = CaseRequest::query()->where('code', 'DY-2604')->firstOrFail();
    $svc = app(GatewayPaymentService::class);
    $started = $svc->startGuestPayment($request, 2_500_000, ['guest_phone' => '09121110000']);
    $tx = $svc->complete($started['transaction']->code, ['status' => 'ok', 'token' => 'r1']);
    $tx->update(['ref' => 'BANK-REF-1', 'paid_at' => now()]);

    $result = app(BankReconciliationService::class)->reconcile([
        ['ref' => 'BANK-REF-1', 'amount' => 2_500_000, 'date' => now()->toDateString()],
        ['ref' => 'MISSING', 'amount' => 999, 'date' => now()->toDateString()],
    ], $admin);

    expect($result['matched'])->toHaveCount(1)
        ->and($result['missing_in_system'])->toHaveCount(1)
        ->and(Transaction::query()->find($tx->id)->reconciled_at)->not->toBeNull();
});

test('media pack zip is created for supporter', function () {
    $this->seed();
    $supporter = Supporter::query()->where('ref_code', 'SP-ARIA')->firstOrFail();
    $path = app(MediaPackService::class)->build($supporter);
    expect($path)->toContain('media-packs/')
        ->and(\Illuminate\Support\Facades\Storage::disk('local')->path($path))->toBeFile();
});
