<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupporterPublication extends Model
{
    use HasFactory;

    protected $table = 'supporter_publications';

    protected $guarded = [];
}
