<?php

namespace App\Enums;

enum Urgency: string
{
    case normal = 'normal';
    case urgent = 'urgent';
    case critical = 'critical';

    public function label(): string
    {
        return $this->value;
    }

    public function colors(): array
    {
        return ['bg' => '#eef2ff', 'fg' => '#3730a3'];
    }
}
