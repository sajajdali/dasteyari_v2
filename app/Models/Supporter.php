<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Supporter extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'supporters';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'platforms' => 'array',
            'interest_groups' => 'array',
            'permissions' => 'array',
            'mou_expires_at' => 'datetime',
            'last_activity_at' => 'datetime',
            'ended_at' => 'datetime',
        ];
    }
}
