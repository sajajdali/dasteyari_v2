# دست یاری (Dasteyari)

سامانه جامع خیریه طبق **سند جامع پیاده‌سازی دست یاری** (نسخه ۳.۰).

## استک

- PHP 8.5 + Laravel 13 + Livewire 4 + Alpine
- PostgreSQL 16 (پیشنهادی) / SQLite برای توسعه سریع محلی
- Redis 7 (صف و کش — در docker-compose)
- MinIO / S3، Mailpit، FrankenPHP (docker-compose)

## راه‌اندازی روی این مک (XAMPP / Homebrew)

### پیش‌نیاز

```bash
export PATH="/opt/homebrew/opt/php@8.5/bin:/opt/homebrew/opt/php@8.5/sbin:$PATH"
php -v   # باید 8.5.x باشد
composer -V
```

### ۱) نصب وابستگی‌ها

```bash
cd /Applications/XAMPP/xamppfiles/htdocs/github/dasteyari_app
composer install
cp .env.example .env   # اگر .env ندارید
php artisan key:generate
```

### ۲) دیتابیس

**گزینه A — SQLite (سریع، بدون Docker):**

در `.env`:

```
DB_CONNECTION=sqlite
```

سپس:

```bash
touch database/database.sqlite
php artisan migrate:fresh --seed
```

**گزینه B — PostgreSQL 16 با Docker (مطابق سند):**

```bash
docker compose up -d postgres redis mailpit minio
```

در `.env`:

```
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=dasteyari
DB_USERNAME=dasteyari
DB_PASSWORD=secret
QUEUE_CONNECTION=redis
CACHE_STORE=redis
```

```bash
php artisan migrate:fresh --seed
```

### ۳) اجرا

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

یا با Docker/FrankenPHP:

```bash
docker compose up
```

### آدرس‌ها

| پنل | URL |
|---|---|
| سایت | http://127.0.0.1:8000/ |
| مدیریت | http://127.0.0.1:8000/admin/login |
| خیرین | http://127.0.0.1:8000/donor/login |
| ثبت درخواست / نیازمند | http://127.0.0.1:8000/request |

### حساب نمونه مدیر

- موبایل/ایمیل: `09120000000` یا `admin@dasteyari.local`
- گذرواژه: `password`
- سپس کد ۶ رقمی OTP (در محیط local در لاگ/`sms_log` با درایور `fake`)

خیر نمونه: `09123334455` — ورود فقط OTP  
نیازمند نمونه: `09121112233`

## قالب‌ها و سند

- سند مرجع: `docs/سند جامع پیاده‌سازی دست یاری.md`
- قالب‌های خام: `design-source/*.dc.html`
- قالب نرمال‌شده (بند ۰.۴): `resources/design-normalized/`
- یکسان‌سازی style: `php tools/normalize-styles.php input.html output.html`
- فونت Vazirmatn v33.003: `public/fonts/vazirmatn/`
- تصاویر: `public/assets/`

## پیامک

```
SMS_DRIVER=fake|shsms
SHSMS_API_TOKEN=...
SHSMS_TEXT_TEMPLATE=generic-text
SMS_SEND_SANDBOX=true
```

الگوهای `generic-text` و `login-otp` باید در پنل SHSMS تأیید شده باشند.

## تست

```bash
php artisan test
```

## ساختار مهم

- `config/actions.php` — موتور اقدام
- `config/nav.php` — منوی ۲۱ آیتمی پنل مدیریت
- `app/Services/CaseEventService.php` — ثبت همه اقدامات
- `app/Services/Sms/` — درایور SHSMS / Fake
- `app/Services/Finance/PaymentService.php` — تخصیص و دفتر
- `app/Livewire/Admin|Donor|Needy|Site` — صفحات

## پیش‌فرض تصمیم‌های باز (بخش ۲۰ سند)

PostgreSQL، درگاه fake، واحد تومان، کارشناس فقط پرونده‌های خودش، SHSMS، ناشناس‌سازی به‌جای حذف نیازمند، و سایر پیش‌فرض‌های جدول بخش ۲۰.
