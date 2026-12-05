<?php

namespace App\Enums;

enum PaymentWay: string
{
    case gateway = 'gateway';
    case card = 'card';
    case cash = 'cash';
    case cheque = 'cheque';
    case deposit = 'deposit';
    case pos = 'pos';

    public function label(): string
    {
        return $this->value;
    }

    public function colors(): array
    {
        return ['bg' => '#eef2ff', 'fg' => '#3730a3'];
    }
}
