<?php

namespace App\Enums;

enum TransactionKind: string
{
    case in = 'in';
    case out = 'out';
    case refund = 'refund';

    public function label(): string
    {
        return $this->value;
    }

    public function colors(): array
    {
        return ['bg' => '#eef2ff', 'fg' => '#3730a3'];
    }
}
