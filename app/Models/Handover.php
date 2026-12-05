<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Handover extends Model
{
    use HasFactory;

    protected $table = 'handovers';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'opened_at' => 'datetime',
            'closed_at' => 'datetime',
            'send_to_orphans' => 'boolean',
        ];
    }

    public function donor()
    {
        return $this->belongsTo(Donor::class);
    }
}
