<?php

use Carbon\CarbonInterface;
use Morilog\Jalali\Jalalian;

if (! function_exists('faDigits')) {
    function faDigits(int|string|null $value): string
    {
        if ($value === null) {
            return '';
        }
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $fa = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];

        return str_replace($en, $fa, (string) $value);
    }
}

if (! function_exists('enDigits')) {
    function enDigits(int|string|null $value): string
    {
        if ($value === null) {
            return '';
        }
        $fa = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
        $ar = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];

        return str_replace($ar, $en, str_replace($fa, $en, (string) $value));
    }
}

if (! function_exists('money')) {
    /**
     * Amounts are stored in Rials (integer). Display unit from settings (default: toman).
     *
     * @param  'full'|'short'  $style
     */
    function money(int $amountRial, string $style = 'full', ?string $unit = null): string
    {
        $unit = $unit ?? (string) setting('money_unit', 'toman');
        $amount = $unit === 'rial' ? $amountRial : intdiv($amountRial, 10);
        $label = $unit === 'rial' ? 'ریال' : 'تومان';

        if ($style === 'short') {
            $abs = abs($amount);
            if ($abs >= 1_000_000_000) {
                $n = round($abs / 1_000_000_000, 1);

                return faDigits(rtrim(rtrim(number_format($n, 1, '.', ''), '0'), '.')).' م‌م '.$label;
            }
            if ($abs >= 1_000_000) {
                $n = round($abs / 1_000_000, 1);

                return faDigits(rtrim(rtrim(number_format($n, 1, '.', ''), '0'), '.')).' م';
            }
            if ($abs >= 1_000) {
                $n = round($abs / 1_000, 1);

                return faDigits(rtrim(rtrim(number_format($n, 1, '.', ''), '0'), '.')).' ه';
            }

            return faDigits((string) $amount);
        }

        return faDigits(number_format($amount, 0, '', '٬')).' '.$label;
    }
}

if (! function_exists('jdate')) {
    function jdate(CarbonInterface|string|null $date, string $format = 'd F Y'): string
    {
        if ($date === null || $date === '') {
            return '';
        }
        $carbon = $date instanceof CarbonInterface ? $date : \Illuminate\Support\Carbon::parse($date);
        $j = Jalalian::fromCarbon($carbon->timezone('Asia/Tehran'));
        $map = [
            'd F Y' => $j->format('d F Y'),
            'l d F Y' => $j->format('l d F Y'),
            'd F Y — H:i' => $j->format('d F Y').' — '.$j->format('H:i'),
            'Y/m/d' => $j->format('Y/m/d'),
        ];
        $out = $map[$format] ?? $j->format($format);

        return faDigits($out);
    }
}

if (! function_exists('initials')) {
    /**
     * @param  'spaced'|'dotted'  $style  spaced = «ز ر» (admin), dotted = «ف.ک» (needy)
     */
    function initials(?string $name, string $style = 'spaced'): string
    {
        $name = trim((string) $name);
        if ($name === '') {
            return '';
        }
        $parts = preg_split('/\s+/u', $name) ?: [];
        $chars = [];
        foreach (array_slice($parts, 0, 2) as $p) {
            $chars[] = mb_substr($p, 0, 1);
        }
        if ($style === 'dotted') {
            return implode('.', $chars);
        }

        return implode(' ', $chars);
    }
}

if (! function_exists('ageLabel')) {
    function ageLabel(CarbonInterface|string|null $date): string
    {
        if ($date === null || $date === '') {
            return '';
        }
        $carbon = $date instanceof CarbonInterface ? $date : \Illuminate\Support\Carbon::parse($date);
        $days = (int) $carbon->timezone('Asia/Tehran')->startOfDay()->diffInDays(now('Asia/Tehran')->startOfDay());
        if ($days === 0) {
            return 'امروز';
        }
        if ($days === 1) {
            return '۱ روز در انتظار';
        }

        return faDigits((string) $days).' روز';
    }
}

if (! function_exists('setting')) {
    function setting(string $key, mixed $default = null): mixed
    {
        try {
            return \App\Models\Setting::getValue($key, $default);
        } catch (\Throwable) {
            return $default;
        }
    }
}

if (! function_exists('activity_log')) {
    function activity_log(?\App\Models\User $user, string $category, string $description, ?string $subjectType = null, ?int $subjectId = null): void
    {
        \App\Models\ActivityLog::query()->create([
            'user_id' => $user?->id,
            'role' => $user?->getRoleNames()->first(),
            'ip' => request()?->ip(),
            'category' => $category,
            'subject_type' => $subjectType,
            'subject_id' => $subjectId,
            'description' => $description,
            'created_at' => now(),
        ]);
    }
}
