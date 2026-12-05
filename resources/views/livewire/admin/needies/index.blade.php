{{-- design-source-ref: design.admin.list --}}
<div class="dy-lw-root">
<div style="padding:22px 24px">
    <div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:16px">
        <div>
            <div style="font-size:22px;font-weight:800">نیازمندان</div>
            <div style="font-size:13px;color:#64748b">{{ faDigits($total) }} پرونده — {{ faDigits($monthly) }} ماهانه، {{ faDigits($once) }} یک‌باره</div>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
            <a href="{{ route('admin.queue') }}" style="min-height:44px;display:inline-flex;align-items:center;padding:0 14px;border-radius:10px;background:#eef2ff;font-size:13px">صف فعال‌سازی ({{ faDigits($queueCount) }})</a>
            <a href="{{ route('admin.needies.create') }}" style="min-height:44px;display:inline-flex;align-items:center;padding:0 14px;border-radius:10px;background:#16a34a;color:#fff;font-size:13px;font-weight:700">+ ثبت نیازمند جدید</a>
        </div>
    </div>

    @if($this->staleCount >= (int) setting('stale_min', 1))
        <div style="background:#fff7ed;border:1px solid #fdba74;border-radius:12px;padding:14px;margin-bottom:14px;font-size:13px">
            ⚠ {{ faDigits($this->staleCount) }} پرونده بیش از {{ faDigits(setting('stale_days', 50)) }} روز است که ثبت شده و هیچ خیری در سایت حمایتشان نکرده
        </div>
    @endif

    <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px">
        <input wire:model.live.debounce.300ms="q" placeholder="نام، کد پرونده، کد ملی، شهر، نوع نیاز، معرف یا شماره تماس…" style="flex:1;min-width:240px;min-height:44px;border:1px solid #e2e8f0;border-radius:10px;padding:0 12px;font-family:inherit">
        <select wire:model.live="status" style="min-height:44px;border:1px solid #e2e8f0;border-radius:10px;padding:0 12px;font-family:inherit">
            <option value="">همه وضعیت‌ها</option>
            @foreach(\App\Enums\RequestStatus::cases() as $st)
                <option value="{{ $st->value }}">{{ $st->label() }}</option>
            @endforeach
        </select>
        <select wire:model.live="group" style="min-height:44px;border:1px solid #e2e8f0;border-radius:10px;padding:0 12px;font-family:inherit">
            <option value="">همه گروه‌ها</option>
            @foreach($groups as $g)
                <option value="{{ $g->id }}">{{ $g->title }}</option>
            @endforeach
        </select>
    </div>

    <div style="background:#fff;border-radius:14px;border:1px solid rgb(240, 241, 243);overflow:auto">
        <table style="width:100%;border-collapse:collapse;min-width:900px">
            <thead>
            <tr style="text-align:right;font-size:12px;color:#64748b;background:#f8fafc">
                <th style="padding:12px">نیازمند</th>
                <th style="padding:12px">نوع نیاز</th>
                <th style="padding:12px">الگو</th>
                <th style="padding:12px">مبلغ</th>
                <th style="padding:12px">تامین</th>
                <th style="padding:12px">عمر درخواست</th>
                <th style="padding:12px">حامیان</th>
                <th style="padding:12px">وضعیت</th>
                <th style="padding:12px">اولویت</th>
                <th style="padding:12px"></th>
            </tr>
            </thead>
            <tbody>
            @forelse($items as $row)
                <tr wire:key="req-{{ $row->id }}" style="border-top:1px solid rgb(240, 241, 243);font-size:13px">
                    <td style="padding:12px">
                        <div style="font-weight:700">{{ $row->needy?->name }}</div>
                        <div style="color:#64748b;font-size:12px">{{ $row->code }} — {{ $row->needy?->city }}</div>
                    </td>
                    <td style="padding:12px">{{ $row->needGroup?->title }}</td>
                    <td style="padding:12px">{{ $row->plan === 'monthly' ? 'ماهانه' : ($row->plan === 'period' ? 'بازه' : 'یک‌باره') }}</td>
                    <td style="padding:12px">{{ money((int)$row->amount, 'short') }}</td>
                    <td style="padding:12px">{{ faDigits($row->fundedPercent()) }}٪</td>
                    <td style="padding:12px">{{ ageLabel($row->requested_at) }}</td>
                    <td style="padding:12px">{{ faDigits($row->supports->where('status','active')->count()) }}</td>
                    <td style="padding:12px">
                        @if($row->supports->where('status','active')->count() === 0 && in_array($row->status->value, ['published','funding'], true))
                            <span style="color:#b45309">⏳ بدون حامی</span>
                        @elseif($row->status->value === 'halted')
                            <span style="color:#dc2626">{{ $row->status->label() }}</span>
                        @else
                            {{ $row->status->label() }}
                        @endif
                    </td>
                    <td style="padding:12px">{{ $row->priority_letter }}</td>
                    <td style="padding:12px"><a href="{{ route('admin.needies.show', $row->needy_id) }}" style="color:#2563eb">پروفایل ←</a></td>
                </tr>
            @empty
                <tr><td colspan="10" style="padding:24px;color:#64748b">خیری با این جست‌وجو پیدا نشد.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:14px">{{ $items->links() }}</div>
</div>
</div>
