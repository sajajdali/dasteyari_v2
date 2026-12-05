{{-- design-source-ref: design.site-home.full --}}
<div class="dy-lw-root">
<div>
    <section style="padding:48px 28px 36px;background:linear-gradient(180deg,#ecfdf5 0%,#ffffff 70%);">
        <div style="max-width:1100px;margin:0 auto;display:grid;gap:18px">
            <div style="font-size:14px;color:#047857;font-weight:700">دست یاری</div>
            <h1 style="margin:0;font-size:clamp(28px,4vw,44px);font-weight:800;line-height:1.4">هر کمک، یک زندگی را دوباره روی پا می‌کند</h1>
            <p style="margin:0;max-width:620px;color:#475569;font-size:15px;line-height:1.9">پرونده‌های راستی‌آزمایی‌شده را ببینید، مستقیم کمک کنید، و مسیر پول را شفاف دنبال کنید.</p>
            <div style="display:flex;gap:10px;flex-wrap:wrap">
                <a href="{{ route('donor.login') }}" style="min-height:48px;display:inline-flex;align-items:center;padding:0 16px;border-radius:12px;background:#0f172a;color:#fff;font-weight:700">☷ ورود / عضویت</a>
                <a href="{{ route('site.cases') }}" style="min-height:48px;display:inline-flex;align-items:center;padding:0 16px;border-radius:12px;background:#16a34a;color:#fff;font-weight:700">⚑ کمک فوری</a>
                <a href="{{ route('site.request') }}" style="min-height:48px;display:inline-flex;align-items:center;padding:0 16px;border-radius:12px;background:#fff;border:1px solid #e2e8f0;font-weight:700">ثبت درخواست کمک</a>
            </div>
        </div>
    </section>

    <section style="padding:28px;max-width:1100px;margin:0 auto">
        <div style="font-size:20px;font-weight:800;margin-bottom:14px">گروه‌های کمک</div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:12px">
            @foreach($groups as $g)
                <a href="{{ route('site.groups') }}?group={{ $g->key }}" style="background:#f8fafc;border-radius:14px;padding:16px;border:1px solid rgb(240, 241, 243)">
                    <div style="font-size:22px;margin-bottom:8px">{{ $g->icon }}</div>
                    <div style="font-weight:700">{{ $g->title }}</div>
                    <div style="font-size:12px;color:#64748b;margin-top:4px">{{ faDigits($g->active_cases) }} پرونده فعال</div>
                </a>
            @endforeach
        </div>
    </section>

    <section style="padding:28px;max-width:1100px;margin:0 auto">
        <div style="display:flex;justify-content:space-between;align-items:end;margin-bottom:14px">
            <div style="font-size:20px;font-weight:800">پرونده‌های نیازمند حمایت</div>
            <a href="{{ route('site.cases') }}" style="color:#2563eb;font-size:13px">همه پرونده‌ها</a>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:14px">
            @foreach($cases as $case)
                <a href="{{ route('site.case', $case->code) }}" style="display:block;border:1px solid rgb(240, 241, 243);border-radius:16px;padding:16px;background:#fff">
                    <div style="font-size:12px;color:#64748b;margin-bottom:6px">{{ $case->needGroup?->title }} · {{ $case->code }}</div>
                    <div style="font-weight:800;margin-bottom:8px">{{ $case->public_subtitle ?: $case->title }}</div>
                    <div style="font-size:12px;color:#64748b;margin-bottom:10px">{{ $case->needy?->city }} — {{ $case->needy?->public_name }}</div>
                    <div style="height:8px;background:#e2e8f0;border-radius:99px;overflow:hidden;margin-bottom:8px">
                        <div style="height:100%;width:{{ $case->fundedPercent() }}%;background:#16a34a"></div>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-size:12px;color:#64748b">
                        <span>{{ faDigits($case->fundedPercent()) }}٪</span>
                        <span>مانده {{ money($case->remainingAmount(), 'short') }}</span>
                    </div>
                    <div style="margin-top:12px;min-height:44px;display:inline-flex;align-items:center;padding:0 12px;border-radius:10px;background:#ecfdf5;color:#166534;font-weight:700;font-size:13px">♥ کمک می‌کنم</div>
                </a>
            @endforeach
        </div>
    </section>

    <section style="padding:28px;max-width:1100px;margin:0 auto">
        <div style="background:#0b1220;color:#fff;border-radius:18px;padding:22px;display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap">
            <div>
                <div style="font-size:18px;font-weight:800">گزارش مالی این ماه</div>
                <div style="opacity:.75;font-size:13px;margin-top:6px">جمع کمک‌های ثبت‌شده</div>
            </div>
            <div style="font-size:28px;font-weight:800">{{ money($monthTotal, 'short') }}</div>
            <a href="{{ route('site.finance') }}" style="min-height:44px;display:inline-flex;align-items:center;padding:0 14px;border-radius:10px;background:#fff;color:#0f172a;font-weight:700">شفافیت مالی</a>
        </div>
    </section>

    <section style="padding:28px;max-width:1100px;margin:0 auto 40px">
        <div style="font-size:20px;font-weight:800;margin-bottom:14px">کمپین‌ها</div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:14px">
            @forelse($campaigns as $c)
                <a href="{{ route('site.campaign', $c->slug) }}" style="border:1px solid rgb(240, 241, 243);border-radius:16px;padding:16px">
                    <div style="font-weight:800">{{ $c->title }}</div>
                    <div style="font-size:12px;color:#64748b;margin:8px 0">{{ money((int)$c->raised, 'short') }} از {{ money((int)$c->goal, 'short') }}</div>
                    <div style="font-size:13px;color:#2563eb">مشاهده و مشارکت ←</div>
                </a>
            @empty
                <div style="color:#64748b">کمپین فعالی نیست.</div>
            @endforelse
        </div>
    </section>
</div>

{{-- @include('design.site-home.full') available in resources/views/design --}}
</div>
