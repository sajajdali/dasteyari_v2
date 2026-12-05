<?php

use App\Services\Sms\ShsmsGateway;

test('normalize mobile variants', function (string $in, ?string $out) {
    expect(ShsmsGateway::normalizeMobile($in))->toBe($out);
})->with([
    ['۰۹۱۲-۱۱۱-۲۲۳۳', '09121112233'],
    ['+98 912 111 2233', '09121112233'],
    ['00989121112233', '09121112233'],
    ['9121112233', '09121112233'],
    ['0912***2233', null],
    ['12345', null],
]);

test('estimate segments persian and latin', function () {
    expect(ShsmsGateway::estimateSegments(str_repeat('آ', 70)))->toBe(1);
    expect(ShsmsGateway::estimateSegments(str_repeat('آ', 71)))->toBe(2);
    expect(ShsmsGateway::estimateSegments(str_repeat('a', 160)))->toBe(1);
    expect(ShsmsGateway::estimateSegments(str_repeat('a', 161)))->toBe(2);
});
