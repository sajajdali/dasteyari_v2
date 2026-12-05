<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecurringPlan extends Model
{
    use HasFactory;

    protected $table = 'recurring_plans';

    protected $guarded = [];
}
