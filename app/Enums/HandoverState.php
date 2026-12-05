<?php

namespace App\Enums;

enum HandoverState: string
{
    case open = 'open';
    case temp_resolved = 'temp_resolved';
    case closed = 'closed';

    public function label(): string
    {
        return $this->value;
    }

    public function colors(): array
    {
        return ['bg' => '#eef2ff', 'fg' => '#3730a3'];
    }
}
