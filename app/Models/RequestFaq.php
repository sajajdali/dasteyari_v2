<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequestFaq extends Model
{
    use HasFactory;

    protected $table = 'request_faqs';

    protected $guarded = [];
}
