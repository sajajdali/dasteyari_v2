<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DonorCall extends Model
{
    use HasFactory;

    protected $table = 'donor_calls';

    public $timestamps = false;

    protected $guarded = [];
}
