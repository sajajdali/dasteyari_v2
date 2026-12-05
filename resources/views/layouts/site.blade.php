<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'دست یاری' }}</title>
    <style>
        @font-face { font-family: Vazirmatn; src: url('/fonts/vazirmatn/Vazirmatn-Regular.woff2') format('woff2'); font-weight: 400; font-display: swap; }
        @font-face { font-family: Vazirmatn; src: url('/fonts/vazirmatn/Vazirmatn-Bold.woff2') format('woff2'); font-weight: 700; font-display: swap; }
        @font-face { font-family: Vazirmatn; src: url('/fonts/vazirmatn/Vazirmatn-ExtraBold.woff2') format('woff2'); font-weight: 800; font-display: swap; }
        body { margin: 0; font-family: Vazirmatn, sans-serif; background: #fff; color: #0f172a; }
        a { color: inherit; text-decoration: none; }
        .notice { background: #0f172a; color: #fff; text-align: center; padding: 10px 16px; font-size: 13px; }
        .header { display: flex; justify-content: space-between; align-items: center; gap: 16px; padding: 14px 28px; border-bottom: 1px solid rgb(240, 241, 243); }
        .menu { display: flex; gap: 8px; flex-wrap: wrap; }
        .menu a { min-height: 44px; display: inline-flex; align-items: center; padding: 0 10px; font-size: 13px; }
        .footer { background: #0b1220; color: #cbd5e1; padding: 36px 28px; margin-top: 40px; }
        @media (max-width: 720px) { .header { flex-direction: column; align-items: stretch; } }
    </style>
    @livewireStyles
</head>
<body>
@if($notice = setting('notice'))
    @if(!empty($notice['title']))
        <div class="notice">{{ $notice['title'] }} — {{ $notice['text'] ?? '' }}</div>
    @endif
@endif
<header class="header">
    <div style="font-weight:800;font-size:18px">دست یاری</div>
    <nav class="menu">
        @foreach(config('nav.site') as $item)
            <a href="{{ route($item['route']) }}">{{ $item['label'] }}</a>
            @foreach(($item['children'] ?? []) as $child)
                <a href="{{ route($child['route']) }}" style="opacity:.8">{{ $child['label'] }}</a>
            @endforeach
        @endforeach
        <a href="{{ route('donor.login') }}">ورود خیرین</a>
        <a href="{{ route('admin.login') }}">پنل مدیریت</a>
    </nav>
</header>
{{ $slot }}
<footer class="footer">
    <div style="font-weight:700;margin-bottom:8px">دست یاری</div>
    <div style="font-size:13px;opacity:.8;max-width:520px">{{ setting('footer_blurb', 'مجمع خیریه دست یاری — کمک‌های پرونده‌ای جدا از صندوق هزینه‌های جاری نگهداری می‌شوند.') }}</div>
    <div style="margin-top:18px;font-size:12px;opacity:.65">پشتیبانی: {{ faDigits(setting('support_phone', '021-91002233')) }}</div>
</footer>
@livewireScripts
</body>
</html>
