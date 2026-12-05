<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'پنل مدیریت' }} — دست یاری</title>
    <style>
        @font-face { font-family: Vazirmatn; src: url('/fonts/vazirmatn/Vazirmatn-Regular.woff2') format('woff2'); font-weight: 400; font-display: swap; }
        @font-face { font-family: Vazirmatn; src: url('/fonts/vazirmatn/Vazirmatn-Medium.woff2') format('woff2'); font-weight: 500; font-display: swap; }
        @font-face { font-family: Vazirmatn; src: url('/fonts/vazirmatn/Vazirmatn-Bold.woff2') format('woff2'); font-weight: 700; font-display: swap; }
        @font-face { font-family: Vazirmatn; src: url('/fonts/vazirmatn/Vazirmatn-ExtraBold.woff2') format('woff2'); font-weight: 800; font-display: swap; }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Vazirmatn, sans-serif; background: #f4f6f8; color: #0f172a; }
        a { color: inherit; text-decoration: none; }
        .shell { display: grid; grid-template-columns: 262px 1fr; min-height: 100vh; }
        .side { background: #0b1220; color: #e2e8f0; padding: 18px 14px; position: sticky; top: 0; height: 100vh; overflow: auto; }
        .brand { display: flex; gap: 10px; align-items: center; padding: 8px 10px 18px; }
        .brand strong { display: block; font-size: 15px; }
        .brand span { display: block; font-size: 11px; opacity: .7; }
        .nav a { display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 10px; font-size: 13px; margin-bottom: 2px; min-height: 44px; }
        .nav a:hover, .nav a.active { background: rgba(255,255,255,.08); }
        .nav .ico { width: 18px; text-align: center; opacity: .85; }
        .fund-card { margin: 14px 8px; padding: 12px; border-radius: 12px; background: rgba(255,255,255,.06); font-size: 12px; }
        .top { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 14px 22px; background: #fff; border-bottom: 1px solid rgb(240, 241, 243); position: sticky; top: 0; z-index: 20; }
        .content { min-width: 0; }
        .burger { display: none; min-width: 44px; min-height: 44px; border: 0; background: #f1f5f9; border-radius: 10px; }
        @media (max-width: 1024px) {
            .shell { grid-template-columns: 1fr; }
            .side { position: fixed; inset: 0 auto 0 0; width: 280px; transform: translateX(100%); transition: .2s; z-index: 40; }
            body[data-nav="1"] .side { transform: none; }
            .scrim { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.35); z-index: 30; }
            body[data-nav="1"] .scrim { display: block; }
            .burger { display: inline-flex; align-items: center; justify-content: center; }
        }
    </style>
    @livewireStyles
</head>
<body x-data="{ nav: false }" x-effect="document.body.dataset.nav = nav ? '1' : '0'">
<div class="scrim" @click="nav=false"></div>
<div class="shell">
    <aside class="side">
        <div class="brand">
            <div style="width:36px;height:36px;border-radius:10px;background:#22c55e;display:grid;place-items:center;font-weight:800;color:#052e16">د</div>
            <div>
                <strong>دست یاری</strong>
                <span>پنل مدیریت</span>
            </div>
        </div>
        <div class="fund-card">
            <div style="opacity:.7;margin-bottom:4px">تراز صندوق</div>
            <div style="font-size:16px;font-weight:800">{{ money((int) ($fundBalance ?? 0), 'short') }} تومان</div>
            <div style="opacity:.65;margin-top:6px">تعهد پرداخت‌نشده: {{ money((int) ($openPledges ?? 0), 'short') }}</div>
        </div>
        <nav class="nav">
            @foreach(config('nav.admin') as $item)
                @php $can = empty($item['permission']) || auth('admin')->user()?->can($item['permission']); @endphp
                @if($can)
                    <a href="{{ route($item['route']) }}" class="{{ request()->routeIs($item['route']) || request()->routeIs($item['route'].'.*') ? 'active' : '' }}">
                        <span class="ico">{{ $item['icon'] }}</span>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endif
            @endforeach
        </nav>
        <div style="padding:16px 12px">
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" style="width:100%;min-height:44px;border:0;border-radius:10px;background:rgba(255,255,255,.08);color:#fff;font-family:inherit;cursor:pointer">خروج از حساب</button>
            </form>
        </div>
    </aside>
    <div class="content">
        <header class="top">
            <div style="display:flex;align-items:center;gap:10px">
                <button class="burger" type="button" id="om-burger" @click="nav=!nav">☰</button>
                <div style="font-size:13px;color:#64748b">{{ jdate(now(), 'l d F Y') }}</div>
            </div>
            <div style="display:flex;align-items:center;gap:10px">
                <a href="{{ route('admin.needies.create') }}" style="min-height:44px;display:inline-flex;align-items:center;padding:0 14px;border-radius:10px;background:#16a34a;color:#fff;font-size:13px;font-weight:700">+ ثبت نیازمند جدید</a>
                <div style="width:280px;max-width:40vw">
                    <input placeholder="جست‌وجوی نیازمند، خیر، کد پرونده..." style="width:100%;min-height:44px;border:1px solid #e2e8f0;border-radius:10px;padding:0 12px;font-family:inherit">
                </div>
                <a href="{{ route('admin.notifs') }}" style="min-width:44px;min-height:44px;display:grid;place-items:center;border-radius:10px;background:#f8fafc">🔔</a>
                <a href="{{ route('admin.me') }}" style="display:flex;align-items:center;gap:8px;min-height:44px">
                    <span style="width:36px;height:36px;border-radius:50%;background:#e2e8f0;display:grid;place-items:center;font-size:12px;font-weight:700">{{ initials(auth('admin')->user()?->name) }}</span>
                    <span style="font-size:13px;font-weight:700">{{ auth('admin')->user()?->name }}</span>
                </a>
            </div>
        </header>
        {{ $slot }}
    </div>
</div>
@livewireScripts
</body>
</html>
