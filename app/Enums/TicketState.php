<?php

namespace App\Enums;

enum TicketState: string
{
    case open = 'open';
    case answered = 'answered';
    case waiting = 'waiting';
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
