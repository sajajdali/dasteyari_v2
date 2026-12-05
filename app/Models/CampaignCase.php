<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CampaignCase extends Model
{
    use HasFactory;

    protected $table = 'campaign_cases';

    protected $guarded = [];
}
