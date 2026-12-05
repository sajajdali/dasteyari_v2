<?php

namespace App\Enums;

enum ActorType: string
{
    case staff = 'staff';
    case donor = 'donor';
    case needy = 'needy';
    case system = 'system';

    public function label(): string
    {
        return $this->value;
    }

    public function colors(): array
    {
        return ['bg' => '#eef2ff', 'fg' => '#3730a3'];
    }
}
