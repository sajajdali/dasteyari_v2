<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'transactions';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'anon' => 'boolean',
            'manual' => 'boolean',
            'recurring' => 'boolean',
            'meta' => 'array',
            'amount' => 'integer',
            'paid_at' => 'datetime',
            'reconciled_at' => 'datetime',
        ];
    }
}
