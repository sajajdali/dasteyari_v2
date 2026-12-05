{{-- ActionModal Livewire island — markup mirrors design modals; config-driven fields from config/actions.php --}}
<div class="dy-lw-root">
<div>
    @if($open)
        <div style="position:fixed;inset:0;background:rgba(15,23,42,.45);display:grid;place-items:center;z-index:50;padding:16px">
            <div style="width:min(520px,100%);background:#fff;border-radius:16px;padding:20px">
                <div style="font-size:18px;font-weight:800;margin-bottom:8px">{{ $title }}</div>
                <div style="font-size:13px;color:#64748b;margin-bottom:14px">{{ $subtitle }}</div>

                @if($reasonList)
                    <label style="font-size:12px">۱ — دلیل</label>
                    <select wire:model="reasonId" style="width:100%;min-height:44px;border:1px solid #e2e8f0;border-radius:10px;padding:0 12px;margin:6px 0 12px;font-family:inherit">
                        <option value="">انتخاب کنید</option>
                        @foreach($reasons as $reason)
                            <option value="{{ $reason->id }}">{{ $reason->text }}</option>
                        @endforeach
                    </select>
                    @if($reasons->isEmpty())
                        <div style="color:#b45309;font-size:12px;margin-bottom:10px">فهرست دلیل خالی است. ابتدا در تنظیمات دلیل اضافه کنید.</div>
                    @endif
                @endif

                @if($minNote > 0)
                    <label style="font-size:12px">{{ $reasonList ? '۲ — ' : '' }}توضیح (حداقل {{ faDigits($minNote) }} نویسه)</label>
                    <textarea wire:model="description" rows="4" style="width:100%;border:1px solid #e2e8f0;border-radius:10px;padding:10px 12px;margin:6px 0 12px;font-family:inherit"></textarea>
                @endif

                @if($needsConfirm)
                    <label style="display:flex;gap:8px;align-items:center;min-height:44px;font-size:13px">
                        <input type="checkbox" wire:model="confirmed"> صحت اطلاعات را تأیید می‌کنم
                    </label>
                @endif

                <div style="display:flex;gap:8px;justify-content:flex-end;margin-top:12px">
                    <button type="button" wire:click="close" style="min-height:44px;padding:0 14px;border-radius:10px;border:1px solid #e2e8f0;background:#fff;font-family:inherit">انصراف</button>
                    <button type="button" wire:click="submit" style="min-height:44px;padding:0 14px;border-radius:10px;border:0;background:#0f172a;color:#fff;font-family:inherit;font-weight:700">ثبت اقدام</button>
                </div>
            </div>
        </div>
    @endif
</div>
</div>
