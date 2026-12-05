{{-- design-source-ref: design.site-cases.full --}}
<div class="dy-lw-root">
<div style="padding:28px;max-width:1100px;margin:0 auto">
    <h1 style="font-size:28px;font-weight:800;margin:0 0 8px">پرونده‌ها</h1>
    <p style="color:#64748b;margin:0 0 18px">نمایش {{ faDigits($items->total()) }} پرونده</p>
    <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px">
        <input wire:model.live.debounce.300ms="q" placeholder="جست‌وجو…" style="flex:1;min-width:220px;min-height:44px;border:1px solid #e2e8f0;border-radius:10px;padding:0 12px;font-family:inherit">
        <select wire:model.live="group" style="min-height:44px;border:1px solid #e2e8f0;border-radius:10px;padding:0 12px;font-family:inherit">
            <option value="">همه گروه‌ها</option>
            @foreach($groups as $g)
                <option value="{{ $g->key }}">{{ $g->title }}</option>
            @endforeach
        </select>
    </div>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:14px">
        @forelse($items as $case)
            <a href="{{ route('site.case', $case->code) }}" style="border:1px solid rgb(240, 241, 243);border-radius:16px;padding:16px;background:#fff">
                <div style="font-size:12px;color:#64748b">{{ $case->needGroup?->title }} · {{ $case->code }}</div>
                <div style="font-weight:800;margin:8px 0">{{ $case->public_subtitle ?: $case->title }}</div>
                <div style="height:8px;background:#e2e8f0;border-radius:99px;overflow:hidden;margin:10px 0">
                    <div style="height:100%;width:{{ $case->fundedPercent() }}%;background:#16a34a"></div>
                </div>
                <div style="font-size:12px;color:#64748b;display:flex;justify-content:space-between">
                    <span>{{ faDigits($case->fundedPercent()) }}٪</span>
                    <span>مانده {{ money($case->remainingAmount(), 'short') }}</span>
                </div>
            </a>
        @empty
            <div style="color:#64748b">پرونده‌ای با این فیلترها پیدا نشد.</div>
        @endforelse
    </div>
    <div style="margin-top:16px">{{ $items->links() }}</div>
</div>

{{-- @include('design.site-cases.full') available in resources/views/design --}}
</div>
