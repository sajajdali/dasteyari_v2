<?php

use App\Models\CaseRequest;
use App\Models\Reason;
use App\Models\User;
use App\Services\CaseEventService;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    $this->seed();
});

test('case halt records event with reason snapshot', function () {
    $admin = User::query()->where('kind', 'staff')->first();
    $this->actingAs($admin, 'admin');

    $request = CaseRequest::query()->where('status', 'published')->first();
    $reason = Reason::query()->where('list_key', 'request_halt')->first();

    $event = app(CaseEventService::class)->record(
        'case.halt',
        $request,
        $reason->id,
        str_repeat('توضیح توقف پرونده برای تست ', 2),
        ['confirmed' => true, 'halted_until' => now()->addDays(3)],
    );

    expect($event->reason_text)->toBe($reason->text)
        ->and($event->actor_name)->not->toBeEmpty()
        ->and($request->fresh()->status->value)->toBe('halted');
});

test('unknown action throws', function () {
    $admin = User::query()->where('kind', 'staff')->first();
    $this->actingAs($admin, 'admin');
    $request = CaseRequest::query()->first();

    app(CaseEventService::class)->record('nope.action', $request, null, 'x');
})->throws(InvalidArgumentException::class);

test('admin login page renders', function () {
    $this->get(route('admin.login'))->assertOk();
});

test('site home renders seeded cases', function () {
    $this->get(route('site.home'))->assertOk()->assertSee('دست یاری');
});
