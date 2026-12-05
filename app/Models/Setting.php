<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    public $timestamps = false;
    protected $primaryKey = 'key';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $guarded = [];

    protected function casts(): array
    {
        return ['value' => 'array', 'updated_at' => 'datetime'];
    }

    public static function getValue(string $key, mixed $default = null): mixed
    {
        return Cache::remember("setting:$key", 60, function () use ($key, $default) {
            $row = static::query()->find($key);
            if (! $row) {
                return $default;
            }
            $v = $row->value;

            return is_array($v) && array_key_exists('v', $v) && count($v) === 1 ? $v['v'] : ($v ?? $default);
        });
    }

    public static function putValue(string $key, mixed $value, ?int $by = null): void
    {
        $old = static::query()->find($key);
        $stored = is_array($value) ? $value : ['v' => $value];
        static::query()->updateOrCreate(['key' => $key], [
            'value' => $stored,
            'updated_by' => $by,
            'updated_at' => now(),
        ]);
        SettingHistory::query()->create([
            'key' => $key,
            'old_value' => $old?->value,
            'new_value' => $stored,
            'by_id' => $by,
            'created_at' => now(),
        ]);
        Cache::forget("setting:$key");
    }
}
