<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocRequestItem extends Model
{
    use HasFactory;

    protected $table = 'doc_request_items';

    protected $guarded = [];
}
