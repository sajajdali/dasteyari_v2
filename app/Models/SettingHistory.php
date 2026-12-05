<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SettingHistory extends Model
{
    public $timestamps = false;

    protected $table = 'settings_history';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'old_value' => 'array',
            'new_value' => 'array',
            'created_at' => 'datetime',
        ];
    }
}
