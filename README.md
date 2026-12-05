# دست یاری (Dasteyari)

سامانه جامع خیریه طبق **سند جامع پیاده‌سازی دست یاری** (نسخه ۳.۰).

**مسیر مطلق پروژه:** `/Applications/XAMPP/xamppfiles/htdocs/github/dasteyari_app`

## استک

- PHP 8.5 + Laravel 13 + Livewire 4 + Alpine
- PostgreSQL 16 (پیشنهادی روی این مک: Homebrew؛ در صورت بالا بودن Docker: `docker compose`)
- Redis (صف/کش اختیاری)
- MinIO / S3، Mailpit، FrankenPHP (در `docker-compose.yml`)

## راه‌اندازی سریع روی این مک

```bash
export PATH="/opt/homebrew/opt/php@8.5/bin:/opt/homebrew/opt/php@8.5/sbin:/opt/homebrew/opt/postgresql@16/bin:$PATH"
cd /Applications/XAMPP/xamppfiles/htdocs/github/dasteyari_app
composer install
```

### دیتابیس (Postgres محلی — وضعیت فعلی این ماشین)

Docker daemon ممکن است خاموش باشد؛ Postgres 16 از Homebrew روی `127.0.0.1:5432` استفاده می‌شود.

`.env` فعلی:

```
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=dasteyari
DB_USERNAME=dasteyari
DB_PASSWORD=secret
SMS_DRIVER=fake
```

ایجاد DB (اگر نباشد) و migrate+seed:

```bash
createuser -h 127.0.0.1 -s dasteyari 2>/dev/null || true
createdb -h 127.0.0.1 -O dasteyari dasteyari 2>/dev/null || true
psql -h 127.0.0.1 -U dasteyari -d dasteyari -c "ALTER USER dasteyari WITH PASSWORD 'secret';"
php artisan migrate:fresh --seed
```

گزینه Docker (اگر daemon بالا باشد):

```bash
docker compose up -d postgres redis mailpit minio
php artisan migrate:fresh --seed
```

### اجرا

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

آدرس پایه: **http://127.0.0.1:8000/**

---

## حساب‌های تست (بعد از `--seed`)

همه گذرواژه‌های پرسنل: **`password`**  
OTPها با `SMS_DRIVER=fake` در `sms_log` و لاگ ذخیره می‌شوند.

### خواندن آخرین OTP

```bash
php artisan otp:latest              # آخرین کد
php artisan otp:latest 09120000000  # برای یک شماره
```

### پرسنل (پنل مدیریت — ورود دو مرحله‌ای)

| نقش | موبایل | ایمیل | گذرواژه | OTP |
|---|---|---|---|---|
| مدیر کل | `09120000000` | `admin@dasteyari.local` | `password` | ۶ رقمی → `php artisan otp:latest 09120000000` |
| مددکار/کارشناس | `09120000001` | `worker@dasteyari.local` | `password` | ۶ رقمی |
| مدیر مالی | `09120000002` | `finance@dasteyari.local` | `password` | ۶ رقمی |
| روابط عمومی | `09120000003` | `pr@dasteyari.local` | `password` | ۶ رقمی |

ورود: http://127.0.0.1:8000/admin/login

### خیر (فقط OTP چهاررقمی)

| نقش | موبایل | کد خیر |
|---|---|---|
| خیر نمونه (طلایی) | `09123334455` | `DN-1024` |

ورود: http://127.0.0.1:8000/donor/login → شماره → OTP با `php artisan otp:latest 09123334455`

### نیازمند (ثبت‌نام/ورود OTP)

| نقش | موبایل | کد نیازمند |
|---|---|---|
| نیازمند نمونه | `09121112233` | `DY-2531` |

ثبت درخواست / ورود: http://127.0.0.1:8000/request  
پس از OTP، پنل: http://127.0.0.1:8000/needy

### پشتیبان (ادمین)

| نام | کد ارجاع | پروفایل ادمین |
|---|---|---|
| آریا حامی | `SP-ARIA` | از منوی پشتیبانان |

---

## مسیرهای smoke-test دستی

| چه چیزی | URL |
|---|---|
| سایت | http://127.0.0.1:8000/ |
| فهرست پرونده‌ها | http://127.0.0.1:8000/cases |
| پرونده نمونه | http://127.0.0.1:8000/cases/DY-2604 |
| پرداخت مهمان (مدال کمک) | http://127.0.0.1:8000/pay/DY-2604 |
| درگاه آزمایشی | پس از «پرداخت» → `/payment/fake/{TX-…}` (دکمه موفق/ناموفق) |
| نتیجه پرداخت | http://127.0.0.1:8000/payment/result/{TX-…} |
| کمپین‌ها | http://127.0.0.1:8000/campaigns |
| شفافیت مالی | http://127.0.0.1:8000/finance |
| ادمین — داشبورد | http://127.0.0.1:8000/admin |
| ادمین — پرداخت‌ها / مغایرت‌گیری / اکسل | http://127.0.0.1:8000/admin/payments |
| ادمین — پشتیبان + ZIP رسانه‌ای | http://127.0.0.1:8000/admin/supporters |
| خیر — داشبورد | http://127.0.0.1:8000/donor |
| نیازمند — خانه | http://127.0.0.1:8000/needy |

**نکته تایید ثانویه مالی:** با مدیر کل یک پرداخت دستی با تیک «نیاز به تایید ثانویه» ثبت کنید، سپس با **مدیر مالی** (`09120000002`) همان تراکنش را تایید کنید (ثبت‌کننده ≠ تاییدکننده).

---

## تست خودکار

```bash
php artisan test
```

تست‌ها روی SQLite `:memory:` اجرا می‌شوند (مستقل از Postgres محلی).

---

## قالب‌ها و سند

- سند مرجع: `docs/سند جامع پیاده‌سازی دست یاری.md`
- قالب‌های خام: `design-source/*.dc.html`
- قالب نرمال‌شده: `resources/design-normalized/`
- فونت Vazirmatn: `public/fonts/vazirmatn/`
- Blade استخراج‌شده از طرح: `resources/views/design/`

## پیامک

```
SMS_DRIVER=fake|shsms
SHSMS_API_TOKEN=...
SHSMS_TEXT_TEMPLATE=generic-text
SMS_SEND_SANDBOX=true
```

## ساختار مهم

- `config/actions.php` — موتور اقدام
- `config/nav.php` — منوی پنل مدیریت
- `app/Services/CaseEventService.php`
- `app/Services/Sms/` — SHSMS / Fake
- `app/Services/Finance/` — Payment، Gateway، Reconciliation
- `app/Services/Exports/` — Excel / PDF
- `app/Services/Supporters/MediaPackService.php` — ZIP رسانه‌ای
- `app/Livewire/Admin|Donor|Needy|Site`

## پیش‌فرض‌های بخش ۲۰ سند

PostgreSQL، درگاه fake، واحد تومان، کارشناس فقط پرونده‌های خودش (`cases_scope=own`)، SHSMS، ناشناس‌سازی به‌جای حذف نیازمند.
