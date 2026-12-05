<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuickReplyGroup extends Model
{
    use HasFactory;

    protected $table = 'quick_reply_groups';

    protected $guarded = [];
}
