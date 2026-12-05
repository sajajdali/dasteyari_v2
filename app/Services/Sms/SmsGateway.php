<?php

namespace App\Services\Sms;

interface SmsGateway
{
    /** @return array{ok:bool,provider:string,provider_id:?string,http_status:?int,is_sandbox:bool,request_payload:array,error:?string} */
    public function sendPattern(string $mobile, string $template, array $params): array;

    /** @return array{state:string} */
    public function checkDelivery(string $providerId): array;

    public function providerName(): string;
}
