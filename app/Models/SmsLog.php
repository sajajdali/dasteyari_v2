<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SmsLog extends Model
{
    use HasFactory;

    protected $table = 'sms_log';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'params' => 'array',
            'request_payload' => 'array',
            'is_sandbox' => 'boolean',
            'held_until' => 'datetime',
            'sent_at' => 'datetime',
        ];
    }
}
