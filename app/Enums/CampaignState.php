<?php

namespace App\Enums;

enum CampaignState: string
{
    case draft = 'draft';
    case soon = 'soon';
    case running = 'running';
    case paused = 'paused';
    case completed = 'completed';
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
