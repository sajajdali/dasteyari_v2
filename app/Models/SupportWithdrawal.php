<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupportWithdrawal extends Model
{
    use HasFactory;

    protected $table = 'support_withdrawals';

    protected $guarded = [];
}
