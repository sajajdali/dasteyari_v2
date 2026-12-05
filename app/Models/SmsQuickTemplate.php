<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SmsQuickTemplate extends Model
{
    use HasFactory;

    protected $table = 'sms_quick_templates';

    protected $guarded = [];
}
