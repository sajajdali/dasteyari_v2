<?php

namespace App\Models;

use App\Enums\RequestStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class CaseRequest extends Model
{
    use HasFactory, SoftDeletes;

    public const MORPH = 'request';

    protected $table = 'requests';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'amount_min' => 'integer',
            'amount_funded' => 'integer',
            'deadline_at' => 'datetime',
            'monthly_start_at' => 'datetime',
            'period_start_at' => 'datetime',
            'requested_at' => 'datetime',
            'published_at' => 'datetime',
            'publish_scheduled_at' => 'datetime',
            'halted_until' => 'datetime',
            'auto_renew' => 'boolean',
            'visibility' => 'array',
            'answers' => 'array',
            'meta' => 'array',
            'status' => RequestStatus::class,
        ];
    }

    public function statusEnum(): RequestStatus
    {
        return $this->status instanceof RequestStatus
            ? $this->status
            : RequestStatus::from((string) $this->status);
    }

    public function needy(): BelongsTo
    {
        return $this->belongsTo(Needy::class);
    }

    public function needGroup(): BelongsTo
    {
        return $this->belongsTo(NeedGroup::class);
    }

    public function supports(): HasMany
    {
        return $this->hasMany(Support::class, 'request_id');
    }

    public function pledges(): HasMany
    {
        return $this->hasMany(Pledge::class, 'request_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'request_id');
    }

    public function events(): HasMany
    {
        return $this->hasMany(CaseEvent::class, 'subject_id')
            ->where('subject_type', 'request');
    }

    public function costs(): HasMany
    {
        return $this->hasMany(RequestCost::class, 'request_id')->orderBy('order');
    }

    public function faqs(): HasMany
    {
        return $this->hasMany(RequestFaq::class, 'request_id')->orderBy('order');
    }

    public function media(): HasMany
    {
        return $this->hasMany(RequestMedia::class, 'request_id')->orderBy('order');
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);
        if ($term === '') {
            return $query;
        }

        $like = '%'.$term.'%';
        if (DB::getDriverName() === 'pgsql') {
            return $query->where(function (Builder $q) use ($like) {
                $q->where('title', 'ILIKE', $like)
                    ->orWhere('code', 'ILIKE', $like)
                    ->orWhereHas('needy', fn (Builder $n) => $n->where('name', 'ILIKE', $like)->orWhere('code', 'ILIKE', $like));
            });
        }

        return $query->where(function (Builder $q) use ($like) {
            $q->where('title', 'like', $like)
                ->orWhere('code', 'like', $like);
        });
    }

    public function remainingAmount(): int
    {
        return max(0, (int) $this->amount - (int) $this->amount_funded);
    }

    public function fundedPercent(): float
    {
        if ((int) $this->amount <= 0) {
            return 0;
        }

        return min(100, round(((int) $this->amount_funded / (int) $this->amount) * 100, 1));
    }
}
