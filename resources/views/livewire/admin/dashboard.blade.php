{{-- design-source-ref: design.admin.dashboard --}}
<div class="dy-lw-root">
<div style="padding: 22px 24px; display: grid; gap: 18px;">
    <div style="display:flex;justify-content:space-between;align-items:end;gap:12px;flex-wrap:wrap">
        <div>
            <div style="font-size:22px;font-weight:800">میز کار من</div>
            <div style="font-size:13px;color:#64748b">کارهای امروز، ارجاع‌ها و وضعیت جذب</div>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px">
        <div style="background:#fff;border-radius:14px;padding:16px;border:1px solid rgb(240, 241, 243)">
            <div style="font-size:12px;color:#64748b">کمک‌های ماه جاری</div>
            <div style="font-size:22px;font-weight:800;margin-top:6px">{{ money($this->stats['monthIn'], 'short') }}</div>
        </div>
        <div style="background:#fff;border-radius:14px;padding:16px;border:1px solid rgb(240, 241, 243)">
            <div style="font-size:12px;color:#64748b">تراز صندوق</div>
            <div style="font-size:22px;font-weight:800;margin-top:6px">{{ money($this->stats['fundBalance'], 'short') }}</div>
        </div>
        <div style="background:#fff;border-radius:14px;padding:16px;border:1px solid rgb(240, 241, 243)">
            <div style="font-size:12px;color:#64748b">نیازمندان فعال</div>
            <div style="font-size:22px;font-weight:800;margin-top:6px">{{ faDigits($this->stats['activeNeedies']) }}</div>
        </div>
        <div style="background:#fff;border-radius:14px;padding:16px;border:1px solid rgb(240, 241, 243)">
            <div style="font-size:12px;color:#64748b">پرداخت عقب‌افتاده</div>
            <div style="font-size:22px;font-weight:800;margin-top:6px">{{ faDigits($this->stats['latePledges']) }}</div>
            <a href="{{ route('admin.overdue') }}" style="font-size:12px;color:#2563eb">پیگیری ←</a>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:1.2fr .8fr;gap:14px">
        <div style="background:#fff;border-radius:14px;padding:16px;border:1px solid rgb(240, 241, 243)">
            <div style="font-weight:800;margin-bottom:10px">ارجاع‌ها به من</div>
            @forelse($this->myReferrals as $ref)
                <div style="padding:12px 0;border-bottom:1px solid rgb(240, 241, 243);font-size:13px">
                    ارجاع {{ faDigits($ref->n) }} — {{ $ref->description ?: 'بدون شرح' }}
                    <div style="color:#64748b;font-size:12px;margin-top:4px">مهلت: {{ $ref->due_at ? jdate($ref->due_at, 'd F Y') : '—' }}</div>
                </div>
            @empty
                <div style="color:#64748b;font-size:13px;padding:12px 0">ارجاع بازی برای شما نیست…</div>
            @endforelse
        </div>
        <div style="background:#fff;border-radius:14px;padding:16px;border:1px solid rgb(240, 241, 243)">
            <div style="font-weight:800;margin-bottom:10px">در انتظار تایید</div>
            <div style="font-size:28px;font-weight:800">{{ faDigits($this->stats['pendingIntake']) }}</div>
            <div style="font-size:13px;color:#64748b;margin:6px 0 12px">پرونده جدید</div>
            <a href="{{ route('admin.intake') }}" style="display:inline-flex;min-height:44px;align-items:center;padding:0 14px;background:#0f172a;color:#fff;border-radius:10px;font-size:13px">بررسی</a>
        </div>
    </div>

    <div style="background:#fff;border-radius:14px;padding:16px;border:1px solid rgb(240, 241, 243)">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px">
            <div style="font-weight:800">آخرین نیازمندان ثبت‌شده</div>
            <a href="{{ route('admin.needies') }}" style="font-size:13px;color:#2563eb">لیست کامل ←</a>
        </div>
        @foreach($this->recentNeedies as $req)
            <div style="display:flex;justify-content:space-between;gap:10px;padding:12px 0;border-bottom:1px solid rgb(240, 241, 243);font-size:13px">
                <div>
                    <div style="font-weight:700">{{ $req->needy?->name }}</div>
                    <div style="color:#64748b">{{ $req->code }} — {{ $req->title }}</div>
                </div>
                <div style="color:#64748b">{{ $req->status->label() }}</div>
            </div>
        @endforeach
    </div>

    <div style="background:#fff;border-radius:14px;padding:16px;border:1px solid rgb(240, 241, 243)">
        <div style="font-weight:800;margin-bottom:8px">پرونده‌های بدون حامی — نیازمند جذب خیر جدید</div>
        <div style="font-size:13px;color:#64748b;margin-bottom:12px">{{ faDigits($this->stats['orphans']) }} پرونده بدون سرپرست مالی</div>
        <a href="{{ route('admin.orphans') }}" style="font-size:13px;color:#2563eb">دیدن همه پرونده‌های بدون حامی ←</a>
    </div>
</div>
</div>
