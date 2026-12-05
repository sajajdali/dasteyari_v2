<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Donor extends Model
{
    use HasFactory;
    use SoftDeletes;

    public const MORPH = 'donor';

    protected $table = 'donors';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'close_rule' => 'array',
            'notify' => 'array',
            'meta' => 'array',
            'monthly_cap' => 'integer',
            'joined_at' => 'datetime',
            'muted_until' => 'datetime',
            'paused_until' => 'datetime',
            'suspended_until' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function supports()
    {
        return $this->hasMany(Support::class);
    }
}
