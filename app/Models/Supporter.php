<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Supporter extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'supporters';

    protected $guarded = [];
}
