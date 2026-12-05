<?php

namespace App\Enums;

enum PlanType: string
{
    case once = 'once';
    case monthly = 'monthly';
    case period = 'period';

    public function label(): string
    {
        return $this->value;
    }

    public function colors(): array
    {
        return ['bg' => '#eef2ff', 'fg' => '#3730a3'];
    }
}
