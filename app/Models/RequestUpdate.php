<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequestUpdate extends Model
{
    use HasFactory;

    protected $table = 'request_updates';

    protected $guarded = [];
}
