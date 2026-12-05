<div class="dy-design-root">
<div style="display: flex; flex-direction: column; gap: 16px;">
              <div style="display: flex; gap: 11px; align-items: center; background: #FFF6F2; border: 1px solid #F7CDBB; border-radius: 16px; padding: 13px 15px;">
                <span style="color: #D8420F; font-weight: 800;">♡</span>
                <span style="font-size: 12.5px; color: #8A3A1C; line-height: 2;">payerNote</span>
              </div>
              <div style="display: flex; flex-direction: column; gap: 9px;">
                <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">مبلغ کمک (تومان) — هر مقدار که بخواهید</label>
                <input type="text" value="amountValue" onChange="onAmount" style="height: 56px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 14px; font-size: 18px; font-weight: 800;" />
              </div>
              <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                <div class="sc-for" list="amountChips" as="a" hint-placeholder-count="4" data-sc="for">
                  <button onClick="a.onClick" style="">a.label</button>
                </div>
              </div>
              
                <div style="display: flex; flex-direction: column; gap: 7px;">
                  <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">شماره موبایل برای ارسال رسید</label>
                  <input type="tel" value="phone" onChange="onPhone" placeholder="۰۹۱۲۳۴۵۶۷۸۹" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 14px; font-size: 14px;" />
                </div>
              
              <div style="display: flex; flex-direction: column; gap: 7px;">
                <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">نام نمایشی در فهرست خیرین</label>
                <input type="text" placeholder="مثلاً ز. محمدی یا ناشناس" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 14px; font-size: 14px;" />
              </div>
              <span style="font-size: 12.5px; color: #5A6169; line-height: 2;">impactNote</span>
              <button style="height: 56px; border: 0; border-radius: 14px; background: #F4511E; color: #fff; font-size: 15.5px; font-weight: 800; cursor: pointer;">انتقال به درگاه پرداخت</button>
              
                <button onClick="goSignup" style="height: 48px; border: 1.5px solid #F7CDBB; border-radius: 13px; background: #FFF6F2; color: #8A3A1C; font-size: 13px; font-weight: 800; cursor: pointer;">می‌خواهم عضو شوم تا گزارش تحویل را ببینم</button>
              
            </div>
</div>