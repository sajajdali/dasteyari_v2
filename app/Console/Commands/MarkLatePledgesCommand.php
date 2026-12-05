<?php

namespace App\Console\Commands;

use App\Models\Pledge;
use Illuminate\Console\Command;

class MarkLatePledgesCommand extends Command
{
    protected $signature = 'pledges:mark-late';

    protected $description = 'علامت‌گذاری قسط‌های معوق';

    public function handle(): int
    {
        $count = Pledge::query()
            ->where('status', 'pending')
            ->where('due_at', '<', now())
            ->update(['status' => 'late']);

        $this->info("Marked {$count} pledges as late");

        return self::SUCCESS;
    }
}
