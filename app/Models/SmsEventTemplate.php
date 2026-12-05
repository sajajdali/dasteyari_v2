<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SmsEventTemplate extends Model
{
    use HasFactory;

    protected $table = 'sms_event_templates';

    protected $guarded = [];
}
