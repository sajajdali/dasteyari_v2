<div class="dy-lw-root">
<div style="padding:24px;font-family:Vazirmatn,sans-serif" dir="rtl">
    <a href="{{ route('admin.supporters') }}" style="font-size:13px;color:#64748b;text-decoration:none">→ فهرست پشتیبانان</a>
    <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;margin:12px 0 20px;flex-wrap:wrap">
        <div>
            <div style="font-size:22px;font-weight:800">{{ $supporter->name }}</div>
            <div style="font-size:13px;color:#64748b">کد ارجاع: {{ $supporter->ref_code }} — وضعیت: {{ $supporter->state ?? 'active' }}</div>
            @if($supporter->handle)
                <div style="font-size:13px;margin-top:4px">{{ $supporter->handle }}</div>
            @endif
        </div>
        <button wire:click="buildMediaPack" style="min-height:44px;padding:0 16px;border:0;border-radius:10px;background:#0f172a;color:#fff;font-family:inherit;font-weight:700">ارسال بسته رسانه‌ای (ZIP)</button>
    </div>
    <div style="border:1px solid #e2e8f0;border-radius:12px;padding:16px;font-size:14px;line-height:1.8">
        <div><strong>لینک اختصاصی:</strong> {{ url('/cases?ref='.$supporter->ref_code) }}</div>
        <div style="margin-top:8px">{{ $supporter->public_bio ?? 'بدون معرفی' }}</div>
    </div>
</div>
</div>
