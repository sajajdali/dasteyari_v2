<?php

namespace App\Enums;

enum PledgeStatus: string
{
    case pending = 'pending';
    case paid = 'paid';
    case partial = 'partial';
    case late = 'late';
    case canceled = 'canceled';
    case moved = 'moved';

    public function label(): string
    {
        return $this->value;
    }

    public function colors(): array
    {
        return ['bg' => '#eef2ff', 'fg' => '#3730a3'];
    }
}
