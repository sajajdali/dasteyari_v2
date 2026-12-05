<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HouseholdFact extends Model
{
    use HasFactory;

    protected $table = 'household_facts';

    protected $guarded = [];
}
