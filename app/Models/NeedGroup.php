<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class NeedGroup extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'need_groups';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'plans' => 'array',
            'presets' => 'array',
            'active' => 'boolean',
        ];
    }
}
