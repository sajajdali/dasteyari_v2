<?php

test('money full and short formats', function () {
    expect(money(1_400_000_000, 'full'))->toContain('تومان');
    expect(money(8_943_000_000, 'short'))->toContain('م');
});

test('fa and en digits roundtrip', function () {
    expect(faDigits('123'))->toBe('۱۲۳');
    expect(enDigits('۰۹۱۲'))->toBe('0912');
});

test('initials styles', function () {
    expect(initials('زهرا رستمی', 'spaced'))->toBe('ز ر');
    expect(initials('فاطمه کریمی', 'dotted'))->toBe('ف.ک');
});
