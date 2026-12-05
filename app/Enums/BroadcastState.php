<?php

namespace App\Enums;

enum BroadcastState: string
{
    case scheduled = 'scheduled';
    case queued = 'queued';
    case running = 'running';
    case paused = 'paused';
    case done = 'done';
    case deleted = 'deleted';

    public function label(): string
    {
        return $this->value;
    }

    public function colors(): array
    {
        return ['bg' => '#eef2ff', 'fg' => '#3730a3'];
    }
}
