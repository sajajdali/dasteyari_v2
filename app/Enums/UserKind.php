<?php

namespace App\Enums;

enum UserKind: string
{
    case staff = 'staff';
    case donor = 'donor';
    case needy = 'needy';

    public function label(): string
    {
        return $this->value;
    }

    public function colors(): array
    {
        return ['bg' => '#eef2ff', 'fg' => '#3730a3'];
    }
}
