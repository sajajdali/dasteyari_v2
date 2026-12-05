<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketReferral extends Model
{
    use HasFactory;

    protected $table = 'ticket_referrals';

    public $timestamps = false;

    protected $guarded = [];
}
