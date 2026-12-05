{{-- design-source-ref: design.site-case.full --}}
<div class="dy-lw-root">
<div style="padding:28px;max-width:960px;margin:0 auto">
    <div style="font-size:12px;color:#64748b;margin-bottom:8px">{{ $case->needGroup?->title }} · {{ $case->code }} · ✓ راستی‌آزمایی شده</div>
    <h1 style="font-size:30px;font-weight:800;margin:0 0 8px">{{ $case->public_subtitle ?: $case->title }}</h1>
    <div style="color:#64748b;font-size:13px;margin-bottom:18px">{{ $case->needy?->public_name }} — {{ $case->needy?->city }} — ثبت {{ jdate($case->requested_at, 'd F Y') }}</div>

    <div style="background:#f8fafc;border-radius:16px;padding:18px;margin-bottom:18px;border:1px solid rgb(240, 241, 243)">
        <div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap">
            <div>
                <div style="font-size:12px;color:#64748b">جمع‌آوری‌شده</div>
                <div style="font-size:22px;font-weight:800">{{ money((int)$case->amount_funded, 'short') }}</div>
            </div>
            <div>
                <div style="font-size:12px;color:#64748b">مانده</div>
                <div style="font-size:22px;font-weight:800">{{ money($case->remainingAmount(), 'short') }}</div>
            </div>
            <div>
                <div style="font-size:12px;color:#64748b">پیشرفت</div>
                <div style="font-size:22px;font-weight:800">{{ faDigits($case->fundedPercent()) }}٪</div>
            </div>
        </div>
        <div style="height:10px;background:#e2e8f0;border-radius:99px;overflow:hidden;margin:14px 0">
            <div style="height:100%;width:{{ $case->fundedPercent() }}%;background:#16a34a"></div>
        </div>
        <a href="{{ route('site.pay', $case->code) }}" style="display:inline-flex;min-height:54px;align-items:center;padding:0 18px;border-radius:12px;background:#16a34a;color:#fff;font-weight:800">پرداخت و ثبت کمک</a>
    </div>

    <div style="display:grid;gap:14px">
        <section style="background:#fff;border:1px solid rgb(240, 241, 243);border-radius:14px;padding:16px">
            <div style="font-weight:800;margin-bottom:8px">روایت پرونده</div>
            <div style="font-size:14px;line-height:2;color:#334155">{{ $case->story_full ?: $case->story_summary }}</div>
        </section>
        @if($case->if_not_funded)
            <section style="background:#fff7ed;border:1px solid #fed7aa;border-radius:14px;padding:16px">
                <div style="font-weight:800;margin-bottom:6px">اگر این پرونده به‌موقع تکمیل نشود</div>
                <div style="font-size:13px;line-height:1.9">{{ $case->if_not_funded }}</div>
            </section>
        @endif
    </div>
</div>

{{-- @include('design.site-case.full') available in resources/views/design --}}
</div>
