#!/usr/bin/env python3
"""Generate core Dasteyari application scaffolding from the implementation spec."""
from __future__ import annotations

import os
import textwrap
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]


def write(rel: str, content: str) -> None:
    path = ROOT / rel
    path.parent.mkdir(parents=True, exist_ok=True)
    path.write_text(textwrap.dedent(content).lstrip("\n"), encoding="utf-8")
    print("wrote", rel)


def main() -> None:
    # ---------- docker ----------
    write(
        "docker-compose.yml",
        """
        services:
          app:
            image: dunglas/frankenphp:php8.5
            working_dir: /app
            volumes:
              - ./:/app
            ports:
              - "8080:80"
            environment:
              SERVER_NAME: ":80"
              APP_ENV: local
            depends_on:
              - postgres
              - redis
              - minio
              - mailpit
            command: >
              sh -c "install-php-extensions pdo_pgsql redis intl gd zip bcmath &&
                     php artisan octane:frankenphp --host=0.0.0.0 --port=80 ||
                     php artisan serve --host=0.0.0.0 --port=80"

          postgres:
            image: postgres:16
            environment:
              POSTGRES_DB: dasteyari
              POSTGRES_USER: dasteyari
              POSTGRES_PASSWORD: secret
            ports:
              - "5432:5432"
            volumes:
              - pgdata:/var/lib/postgresql/data

          redis:
            image: redis:7
            ports:
              - "6379:6379"

          minio:
            image: minio/minio:latest
            command: server /data --console-address ":9001"
            environment:
              MINIO_ROOT_USER: minio
              MINIO_ROOT_PASSWORD: miniosecret
            ports:
              - "9000:9000"
              - "9001:9001"
            volumes:
              - miniodata:/data

          mailpit:
            image: axllent/mailpit:latest
            ports:
              - "8025:8025"
              - "1025:1025"

        volumes:
          pgdata:
          miniodata:
        """,
    )

    write(
        "tools/normalize-styles.php",
        r"""
        <?php
        /**
         * Normalize inline style="..." attributes to browser-serialized form
         * so responsive.css attribute selectors match Blade output (spec §0.4).
         */
        if ($argc < 3) {
            fwrite(STDERR, "Usage: php tools/normalize-styles.php <input.html> <output.html>\n");
            exit(1);
        }

        $in = file_get_contents($argv[1]);
        if ($in === false) {
            fwrite(STDERR, "Cannot read {$argv[1]}\n");
            exit(1);
        }

        $out = preg_replace_callback('/style=("|\')(.*?)\1/su', function ($m) {
            $q = $m[1];
            $raw = html_entity_decode($m[2], ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $decls = preg_split('/\s*;\s*/', trim($raw), -1, PREG_SPLIT_NO_EMPTY) ?: [];
            $norm = [];
            foreach ($decls as $decl) {
                if (! str_contains($decl, ':')) {
                    continue;
                }
                [$prop, $val] = array_map('trim', explode(':', $decl, 2));
                if ($prop === '' || $val === '') {
                    continue;
                }
                // Expand hex colors that responsive.css matches as rgb()
                if (preg_match('/^#([0-9a-fA-F]{6})$/', $val, $hm)) {
                    $hex = $hm[1];
                    $r = hexdec(substr($hex, 0, 2));
                    $g = hexdec(substr($hex, 2, 2));
                    $b = hexdec(substr($hex, 4, 2));
                    // Only convert known selector colors used in responsive.css
                    if (strtolower($hex) === 'f0f1f3') {
                        $val = "rgb($r, $g, $b)";
                    }
                }
                $norm[] = "$prop: $val";
            }

            return 'style='.$q.implode('; ', $norm).($norm ? ';' : '').$q;
        }, $in);

        // Drop design-only preview scripts / mobile-preview toggle
        $out = preg_replace('#<script[^>]+src="[^"]*(support|image-slot|settings-store|mobile-preview)\.js"[^>]*>\s*</script>#u', '', $out);

        if (! is_dir(dirname($argv[2]))) {
            mkdir(dirname($argv[2]), 0777, true);
        }
        file_put_contents($argv[2], $out);
        echo "Normalized → {$argv[2]}\n";
        """,
    )

    write(
        "app/Support/helpers.php",
        r"""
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
        """,
    )

    write(
        "config/nav.php",
        """
        <?php
        // Spec §9.0 — admin menu order exactly as design DEFAULT_MENUS.admin
        return [
            'admin' => [
                ['key' => 'dash', 'label' => 'داشبورد', 'icon' => '▣', 'route' => 'admin.dashboard', 'permission' => null],
                ['key' => 'mytasks', 'label' => 'وظایف من', 'icon' => '☑', 'route' => 'admin.mytasks', 'permission' => null],
                ['key' => 'intake', 'label' => 'درخواست‌های کاربران', 'icon' => '⇥', 'route' => 'admin.intake', 'permission' => 'intake.view'],
                ['key' => 'list', 'label' => 'نیازمندان', 'icon' => '♡', 'route' => 'admin.needies', 'permission' => 'cases.view'],
                ['key' => 'queue', 'label' => 'صف فعال‌سازی', 'icon' => '◷', 'route' => 'admin.queue', 'permission' => 'queue.view'],
                ['key' => 'reassign', 'label' => 'تعیین تکلیف و جایگزینی', 'icon' => '⇄', 'route' => 'admin.reassign', 'permission' => 'donors.view'],
                ['key' => 'donors', 'label' => 'کمک‌کنندگان (خیرین)', 'icon' => '◍', 'route' => 'admin.donors', 'permission' => 'donors.view'],
                ['key' => 'supporters', 'label' => 'پشتیبانان / بلاگرها', 'icon' => '★', 'route' => 'admin.supporters', 'permission' => 'supporters.view'],
                ['key' => 'overdue', 'label' => 'پیگیری معوقات', 'icon' => '⚑', 'route' => 'admin.overdue', 'permission' => 'overdue.view'],
                ['key' => 'payments', 'label' => 'پرداخت‌ها و تراکنش‌ها', 'icon' => '⇄', 'route' => 'admin.payments', 'permission' => 'payments.view'],
                ['key' => 'campaigns', 'label' => 'کمپین‌ها', 'icon' => '◈', 'route' => 'admin.campaigns', 'permission' => 'campaigns.view'],
                ['key' => 'news', 'label' => 'اخبار و مقالات', 'icon' => '❐', 'route' => 'admin.news', 'permission' => 'news.view'],
                ['key' => 'broadcast', 'label' => 'اطلاع‌رسانی گروهی', 'icon' => '⌾', 'route' => 'admin.broadcast', 'permission' => 'campaigns.view'],
                ['key' => 'fund', 'label' => 'صندوق هزینه‌های جاری', 'icon' => '⛁', 'route' => 'admin.fund', 'permission' => 'fund.view'],
                ['key' => 'reports', 'label' => 'گزارش‌ها', 'icon' => '▤', 'route' => 'admin.reports', 'permission' => 'reports.view'],
                ['key' => 'tickets', 'label' => 'پیام‌ها / تیکت', 'icon' => '✉', 'route' => 'admin.tickets', 'permission' => 'tickets.view'],
                ['key' => 'users', 'label' => 'کاربران پنل', 'icon' => '☷', 'route' => 'admin.users', 'permission' => 'users.view'],
                ['key' => 'tasks', 'label' => 'وظایف کارمندان', 'icon' => '⌗', 'route' => 'admin.tasks', 'permission' => 'users.view'],
                ['key' => 'sms', 'label' => 'آرشیو پیامک‌ها', 'icon' => '✆', 'route' => 'admin.sms', 'permission' => 'reports.view'],
                ['key' => 'logs', 'label' => 'لاگ فعالیت‌ها', 'icon' => '⧖', 'route' => 'admin.logs', 'permission' => 'reports.view'],
                ['key' => 'settings', 'label' => 'تنظیمات', 'icon' => '⚙', 'route' => 'admin.settings', 'permission' => 'settings.view'],
            ],
            'donor' => [
                ['key' => 'dash', 'label' => 'داشبورد', 'icon' => '▣', 'route' => 'donor.dashboard'],
                ['key' => 'pledges', 'label' => 'تعهدهای من', 'icon' => '↻', 'route' => 'donor.pledges'],
                ['key' => 'people', 'label' => 'افراد من', 'icon' => '♡', 'route' => 'donor.people'],
                ['key' => 'payments', 'label' => 'پرداخت‌ها', 'icon' => '⇄', 'route' => 'donor.payments'],
                ['key' => 'fund', 'label' => 'صندوق اداره مجمع', 'icon' => '⛁', 'route' => 'donor.fund'],
                ['key' => 'tickets', 'label' => 'پیام‌ها', 'icon' => '✉', 'route' => 'donor.tickets'],
                ['key' => 'profile', 'label' => 'اطلاعات من', 'icon' => '☷', 'route' => 'donor.profile'],
            ],
            'needy' => [
                ['key' => 'home', 'label' => 'خانه', 'icon' => '⌂', 'route' => 'needy.home'],
                ['key' => 'requests', 'label' => 'درخواست‌های من', 'icon' => '❏', 'route' => 'needy.requests'],
                ['key' => 'aids', 'label' => 'کمک‌های دریافتی', 'icon' => '♡', 'route' => 'needy.aids'],
                ['key' => 'tickets', 'label' => 'تیکت‌ها', 'icon' => '✉', 'route' => 'needy.tickets'],
                ['key' => 'profile', 'label' => 'پروفایل و مدارک', 'icon' => '☷', 'route' => 'needy.profile'],
            ],
            'site' => [
                ['key' => 'home', 'label' => 'صفحه اصلی', 'route' => 'site.home'],
                ['key' => 'cases', 'label' => 'پرونده‌ها', 'route' => 'site.cases', 'from_groups' => true],
                ['key' => 'groups', 'label' => 'گروه‌های کمک', 'route' => 'site.groups'],
                ['key' => 'campaigns', 'label' => 'کمپین‌ها', 'route' => 'site.campaigns'],
                ['key' => 'about', 'label' => 'درباره ما', 'route' => 'site.about', 'children' => [
                    ['key' => 'finance', 'label' => 'شفافیت مالی', 'route' => 'site.finance'],
                    ['key' => 'terms', 'label' => 'قوانین و حریم خصوصی', 'route' => 'site.terms'],
                ]],
                ['key' => 'request', 'label' => 'ثبت درخواست کمک', 'route' => 'site.request'],
            ],
        ];
        """,
    )

    print("bootstrap core files done")


if __name__ == "__main__":
    main()
