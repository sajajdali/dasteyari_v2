<?php

namespace App\Enums;

enum TransactionStatus: string
{
    case pending = 'pending';
    case pending_second_approval = 'pending_second_approval';
    case ok = 'ok';
    case failed = 'failed';
    case refunded = 'refunded';
    case rejected = 'rejected';

    public function label(): string
    {
        return $this->value;
    }

    public function colors(): array
    {
        return ['bg' => '#eef2ff', 'fg' => '#3730a3'];
    }
}
