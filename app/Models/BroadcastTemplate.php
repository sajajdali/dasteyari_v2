<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BroadcastTemplate extends Model
{
    use HasFactory;

    protected $table = 'broadcast_templates';

    protected $guarded = [];
}
