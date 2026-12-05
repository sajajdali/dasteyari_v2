<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequestCost extends Model
{
    use HasFactory;

    protected $table = 'request_costs';

    protected $guarded = [];
}
