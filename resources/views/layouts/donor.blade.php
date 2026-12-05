<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'پنل خیرین' }} — دست یاری</title>
    <style>
        @font-face { font-family: Vazirmatn; src: url('/fonts/vazirmatn/Vazirmatn-Regular.woff2') format('woff2'); font-weight: 400; font-display: swap; }
        @font-face { font-family: Vazirmatn; src: url('/fonts/vazirmatn/Vazirmatn-Bold.woff2') format('woff2'); font-weight: 700; font-display: swap; }
        body { margin: 0; font-family: Vazirmatn, sans-serif; background: #f7f8fa; color: #0f172a; }
        a { color: inherit; text-decoration: none; }
        .top { display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 14px 22px; background: #fff; border-bottom: 1px solid rgb(240, 241, 243); }
        .nav { display: flex; gap: 6px; flex-wrap: wrap; padding: 10px 18px; background: #fff; border-bottom: 1px solid rgb(240, 241, 243); }
        .nav a { min-height: 44px; display: inline-flex; align-items: center; gap: 8px; padding: 0 12px; border-radius: 10px; font-size: 13px; }
        .nav a.active, .nav a:hover { background: #eef2ff; }
    </style>
    @livewireStyles
</head>
<body>
<header class="top">
    <div>
        <div style="font-weight:800">دست یاری</div>
        <div style="font-size:12px;color:#64748b">پنل خیرین</div>
    </div>
    <div style="display:flex;gap:10px;align-items:center">
        <a href="{{ route('site.home') }}" style="font-size:13px;color:#64748b">صفحه اصلی سایت</a>
        @auth('donor')
            <span style="width:36px;height:36px;border-radius:50%;background:#e2e8f0;display:grid;place-items:center;font-size:12px;font-weight:700">{{ initials(auth('donor')->user()?->name) }}</span>
        @endauth
    </div>
</header>
<nav class="nav">
    @foreach(config('nav.donor') as $item)
        <a href="{{ route($item['route']) }}" class="{{ request()->routeIs($item['route']) ? 'active' : '' }}">
            <span>{{ $item['icon'] }}</span><span>{{ $item['label'] }}</span>
        </a>
    @endforeach
</nav>
{{ $slot }}
@livewireScripts
</body>
</html>
