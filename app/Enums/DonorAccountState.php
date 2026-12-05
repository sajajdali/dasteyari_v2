<?php

namespace App\Enums;

enum DonorAccountState: string
{
    case active = 'active';
    case muted = 'muted';
    case paused = 'paused';
    case suspended = 'suspended';
    case closed_by_self = 'closed_by_self';
    case blocked = 'blocked';

    public function label(): string
    {
        return $this->value;
    }

    public function colors(): array
    {
        return ['bg' => '#eef2ff', 'fg' => '#3730a3'];
    }
}
