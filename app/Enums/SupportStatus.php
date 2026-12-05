<?php

namespace App\Enums;

enum SupportStatus: string
{
    case active = 'active';
    case paused = 'paused';
    case ending_requested = 'ending_requested';
    case ended = 'ended';
    case transferred = 'transferred';

    public function label(): string
    {
        return $this->value;
    }

    public function colors(): array
    {
        return ['bg' => '#eef2ff', 'fg' => '#3730a3'];
    }
}
