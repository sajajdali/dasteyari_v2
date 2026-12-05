<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequestDoc extends Model
{
    use HasFactory;

    protected $table = 'request_docs';

    protected $guarded = [];
}
