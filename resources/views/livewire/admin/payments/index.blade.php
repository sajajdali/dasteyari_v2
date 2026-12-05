<div class="dy-lw-root">
<div style="padding:24px;font-family:Vazirmatn,sans-serif" dir="rtl">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:16px">
        <div>
            <div style="font-size:22px;font-weight:800">پرداخت‌ها و تراکنش‌ها</div>
            <div style="font-size:13px;color:#64748b">امروز — {{ faDigits(now('Asia/Tehran')->format('Y/m/d')) }} — در انتظار تایید ثانویه: {{ faDigits($pendingSecond) }}</div>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
            <button wire:click="exportExcel" style="min-height:44px;padding:0 14px;border:1px solid #e2e8f0;border-radius:10px;background:#fff;font-family:inherit">خروجی اکسل</button>
        </div>
    </div>

    @if (session('ok'))
        <div style="background:#ecfdf5;color:#065f46;padding:10px 14px;border-radius:10px;margin-bottom:12px">{{ session('ok') }}</div>
    @endif
    @error('second') <div style="color:#dc2626;margin-bottom:8px">{{ $message }}</div> @enderror

    <div style="display:grid;grid-template-columns:1.2fr .8fr;gap:16px">
        <div>
            <div style="display:flex;gap:8px;margin-bottom:12px">
                <input wire:model.live.debounce.300ms="q" placeholder="جست‌وجو کد/مرجع/پرداخت‌کننده" style="flex:1;min-height:44px;border:1px solid #e2e8f0;border-radius:10px;padding:0 12px;font-family:inherit">
                <select wire:model.live="status" style="min-height:44px;border:1px solid #e2e8f0;border-radius:10px;padding:0 12px;font-family:inherit">
                    <option value="">همه وضعیت‌ها</option>
                    <option value="ok">موفق</option>
                    <option value="pending">در انتظار</option>
                    <option value="pending_second_approval">تایید ثانویه</option>
                    <option value="failed">ناموفق</option>
                </select>
            </div>
            <div style="overflow:auto;border:1px solid #e2e8f0;border-radius:12px">
                <table style="width:100%;border-collapse:collapse;font-size:13px">
                    <thead style="background:#f8fafc">
                    <tr>
                        <th style="text-align:right;padding:10px">کد</th>
                        <th style="text-align:right;padding:10px">مبلغ (ریال)</th>
                        <th style="text-align:right;padding:10px">وضعیت</th>
                        <th style="text-align:right;padding:10px">مرجع</th>
                        <th style="text-align:right;padding:10px">دستی</th>
                        <th style="text-align:right;padding:10px"></th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($items as $t)
                        <tr style="border-top:1px solid #f1f5f9">
                            <td style="padding:10px">{{ $t->code }}</td>
                            <td style="padding:10px">{{ faDigits(number_format($t->amount)) }}</td>
                            <td style="padding:10px">{{ $t->status }}</td>
                            <td style="padding:10px">{{ $t->ref }}</td>
                            <td style="padding:10px">{{ $t->manual ? 'بله' : '—' }}</td>
                            <td style="padding:10px">
                                @if($t->status === 'pending_second_approval')
                                    <button wire:click="secondApprove({{ $t->id }})" style="min-height:36px;padding:0 10px;border:0;border-radius:8px;background:#0f172a;color:#fff;font-family:inherit">تایید ثانویه</button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" style="padding:16px;color:#64748b">تراکنشی نیست.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div style="display:grid;gap:12px">
            <div style="border:1px solid #e2e8f0;border-radius:12px;padding:14px">
                <div style="font-weight:800;margin-bottom:10px">+ ثبت پرداخت دستی</div>
                <div style="display:grid;gap:8px">
                    <input wire:model="manualRequestCode" placeholder="کد پرونده مثلاً DY-2604" style="min-height:40px;border:1px solid #e2e8f0;border-radius:8px;padding:0 10px;font-family:inherit">
                    @error('manualRequestCode') <div style="color:#dc2626;font-size:12px">{{ $message }}</div> @enderror
                    <input wire:model="manualAmount" placeholder="مبلغ (تومان)" style="min-height:40px;border:1px solid #e2e8f0;border-radius:8px;padding:0 10px;font-family:inherit">
                    <input wire:model="manualPayer" placeholder="نام پرداخت‌کننده" style="min-height:40px;border:1px solid #e2e8f0;border-radius:8px;padding:0 10px;font-family:inherit">
                    <input wire:model="manualRef" placeholder="شماره پیگیری" style="min-height:40px;border:1px solid #e2e8f0;border-radius:8px;padding:0 10px;font-family:inherit">
                    <label style="display:flex;gap:8px;align-items:center;font-size:13px"><input type="checkbox" wire:model="needsSecond"> نیاز به تایید ثانویهٔ واحد مالی</label>
                    <button wire:click="registerManual" style="min-height:44px;border:0;border-radius:10px;background:#16a34a;color:#fff;font-family:inherit;font-weight:700">ثبت</button>
                </div>
            </div>

            <div style="border:1px solid #e2e8f0;border-radius:12px;padding:14px">
                <div style="font-weight:800;margin-bottom:10px">مغایرت‌گیری بانکی</div>
                <div style="font-size:12px;color:#64748b;margin-bottom:8px">CSV با ستون‌های amount,ref,date (مبلغ به ریال)</div>
                <input type="file" wire:model="bankFile" accept=".csv,.txt,.xlsx" style="margin-bottom:8px">
                @error('bankFile') <div style="color:#dc2626;font-size:12px">{{ $message }}</div> @enderror
                <button wire:click="reconcile" style="min-height:44px;width:100%;border:0;border-radius:10px;background:#0f172a;color:#fff;font-family:inherit;font-weight:700">اجرای مغایرت‌گیری</button>
                @if($reconcileResult)
                    <div style="margin-top:12px;font-size:13px;display:grid;gap:6px">
                        <div>مطابق: {{ faDigits(count($reconcileResult['matched'])) }}</div>
                        <div>ناموجود در سامانه: {{ faDigits(count($reconcileResult['missing_in_system'])) }}</div>
                        <div>ناموجود در بانک (نمونه): {{ faDigits(count($reconcileResult['missing_in_bank'])) }}</div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
</div>
