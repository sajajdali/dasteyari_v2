<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupportFollowup extends Model
{
    use HasFactory;

    protected $table = 'support_followups';

    public $timestamps = false;

    protected $guarded = [];
}
