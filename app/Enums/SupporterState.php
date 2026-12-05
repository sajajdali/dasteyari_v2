<?php

namespace App\Enums;

enum SupporterState: string
{
    case active = 'active';
    case renewal = 'renewal';
    case paused = 'paused';
    case ended = 'ended';

    public function label(): string
    {
        return $this->value;
    }

    public function colors(): array
    {
        return ['bg' => '#eef2ff', 'fg' => '#3730a3'];
    }
}
