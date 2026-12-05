<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CaseEvent extends Model
{
    public $timestamps = false;

    protected $table = 'case_events';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'before' => 'array',
            'after' => 'array',
            'payload' => 'array',
            'created_at' => 'datetime',
        ];
    }
}
