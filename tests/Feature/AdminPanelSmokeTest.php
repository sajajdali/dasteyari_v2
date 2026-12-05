<?php

use App\Models\User;

test('admin panel key pages load for super admin', function () {
    $this->seed();
    $admin = User::query()->where('phone', '09120000000')->where('kind', 'staff')->firstOrFail();
    $this->actingAs($admin, 'admin');

    foreach ([
        '/admin',
        '/admin/payments',
        '/admin/supporters',
        '/admin/needies',
        '/admin/donors',
        '/admin/queue',
        '/admin/campaigns',
        '/admin/fund',
        '/admin/reports',
        '/admin/settings',
        '/admin/users',
        '/admin/sms',
        '/admin/logs',
    ] as $uri) {
        $this->get($uri)->assertOk();
    }
});

test('donor and needy dashboards load', function () {
    $this->seed();
    $donor = User::query()->where('phone', '09123334455')->where('kind', 'donor')->firstOrFail();
    $this->actingAs($donor, 'donor');
    $this->get('/donor')->assertOk();
    $this->get('/donor/pledges')->assertOk();
    $this->get('/donor/payments')->assertOk();

    $needy = User::query()->where('phone', '09121112233')->where('kind', 'needy')->firstOrFail();
    $this->actingAs($needy, 'needy');
    $this->get('/needy')->assertOk();
    $this->get('/needy/requests')->assertOk();
});
