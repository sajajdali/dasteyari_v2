<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DonorAttachment extends Model
{
    use HasFactory;

    protected $table = 'donor_attachments';

    protected $guarded = [];
}
