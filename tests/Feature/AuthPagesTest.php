<?php

test('admin login page loads', function () {
    $this->seed();
    $this->get('/admin/login')->assertOk();
});

test('donor login page loads', function () {
    $this->seed();
    $this->get('/donor/login')->assertOk();
});

test('needy register page loads', function () {
    $this->seed();
    $this->get('/request')->assertOk();
});

test('seeded staff users exist with roles', function () {
    $this->seed();
    expect(\App\Models\User::query()->where('kind', 'staff')->count())->toBeGreaterThanOrEqual(4)
        ->and(\App\Models\User::query()->where('phone', '09120000000')->where('kind', 'staff')->exists())->toBeTrue()
        ->and(\App\Models\User::query()->where('phone', '09123334455')->where('kind', 'donor')->exists())->toBeTrue()
        ->and(\App\Models\User::query()->where('phone', '09121112233')->where('kind', 'needy')->exists())->toBeTrue()
        ->and(\App\Models\Supporter::query()->where('ref_code', 'SP-ARIA')->exists())->toBeTrue();
});

test('published case and guest pay page load', function () {
    $this->seed();
    $this->get('/cases/DY-2604')->assertOk();
    $this->get('/pay/DY-2604')->assertOk();
});
