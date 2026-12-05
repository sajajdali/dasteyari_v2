<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DiscrepancyReport extends Model
{
    use HasFactory;

    protected $table = 'discrepancy_reports';

    protected $guarded = [];
}
