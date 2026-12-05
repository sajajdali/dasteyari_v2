<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Needy extends Model
{
    use HasFactory;
    use SoftDeletes;

    public const MORPH = 'needy';

    protected $table = 'needies';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'joined_at' => 'datetime',
            'meta' => 'array',
        ];
    }

    public function requests()
    {
        return $this->hasMany(CaseRequest::class, 'needy_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
