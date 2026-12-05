<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'پنل نیازمندان' }} — دست یاری</title>
    <style>
        @font-face { font-family: Vazirmatn; src: url('/fonts/vazirmatn/Vazirmatn-Regular.woff2') format('woff2'); font-weight: 400; font-display: swap; }
        @font-face { font-family: Vazirmatn; src: url('/fonts/vazirmatn/Vazirmatn-Bold.woff2') format('woff2'); font-weight: 700; font-display: swap; }
        body { margin: 0; font-family: Vazirmatn, sans-serif; background: #f7f8fa; color: #0f172a; }
        a { color: inherit; text-decoration: none; }
        .top { padding: 14px 22px; background: #fff; border-bottom: 1px solid rgb(240, 241, 243); display:flex; justify-content:space-between; align-items:center; }
        .nav { display:flex; gap:6px; flex-wrap:wrap; padding:10px 18px; background:#fff; border-bottom:1px solid rgb(240, 241, 243); }
        .nav a { min-height:44px; display:inline-flex; align-items:center; gap:8px; padding:0 12px; border-radius:10px; font-size:13px; }
        .nav a.active, .nav a:hover { background:#ecfdf5; }
    </style>
    @livewireStyles
</head>
<body>
<header class="top">
    <div>
        <div style="font-weight:800">پنل مددجو</div>
        <div style="font-size:12px;color:#64748b">دست یاری</div>
    </div>
    <a href="{{ route('site.request') }}" style="min-height:44px;display:inline-flex;align-items:center;padding:0 14px;background:#16a34a;color:#fff;border-radius:10px;font-size:13px;font-weight:700">درخواست جدید</a>
</header>
<nav class="nav">
    @foreach(config('nav.needy') as $item)
        <a href="{{ route($item['route']) }}" class="{{ request()->routeIs($item['route']) ? 'active' : '' }}">
            <span>{{ $item['icon'] }}</span><span>{{ $item['label'] }}</span>
        </a>
    @endforeach
</nav>
{{ $slot }}
@livewireScripts
</body>
</html>
