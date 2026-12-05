<div class="dy-design-root">
<div style="display: grid; grid-template-columns: 262px minmax(0,1fr); min-height: 100vh;">
    
    <main style="display: flex; flex-direction: column; min-width: 0;">
      <header style="min-height: 74px; background: #fff; border-bottom: 1px solid #EAECEF; display: flex; align-items: center; flex-wrap: wrap; gap: 16px; padding: 12px 26px; position: sticky; top: 0; z-index: 5;">
        <div style="display: flex; flex-direction: column; gap: 2px;">
          <div style="font-size: 17px; font-weight: 800; letter-spacing: -.3px;">پشتیبانان / بلاگرها</div>
          <div style="font-size: 12px; color: #9AA0A8; white-space: nowrap;">supHeadNote</div>
        </div>
        <button onClick="goSupporterNew" style="margin-inline-start: auto; height: 42px; padding: 0 16px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13.5px; font-weight: 700; cursor: pointer;" style-hover="background:#DE4514">+ افزودن پشتیبان</button>
      </header>
      <div style="padding: 22px 26px 40px; display: flex; flex-direction: column; gap: 16px;">

        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 15px 18px; display: flex; flex-direction: column; gap: 12px;">
          <div style="display: flex; align-items: center; gap: 9px; height: 44px; background: #F5F6F8; border: 1px solid #EDEEF1; border-radius: 12px; padding: 0 13px; min-width: 0;">
            <span style="color: #A9AEB6; font-size: 14px;">⌕</span>
            <input type="text" value="supQ" onChange="supOnQ" placeholder="نام پشتیبان، آیدی یا آخرین کمپین…" style="border: 0; background: transparent; flex: 1; font-size: 13.5px; font-family: inherit; min-width: 0;" />
          </div>
          <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
            <span style="font-size: 11.5px; font-weight: 700; color: #9AA0A8; flex: 0 0 auto;">وضعیت:</span>
            <div class="sc-for" list="supKinds" as="k" hint-placeholder-count="5" data-sc="for">
              <button onClick="k.onClick" style="">k.label</button>
            </div>
          </div>
          <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
            <span style="font-size: 11.5px; font-weight: 700; color: #9AA0A8; flex: 0 0 auto;">مرتب‌سازی:</span>
            <div class="sc-for" list="supSorts" as="k" hint-placeholder-count="4" data-sc="for">
              <button onClick="k.onClick" style="">k.label</button>
            </div>
          </div>
          
            <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
              <span style="font-size: 11.5px; color: #9AA0A8;">فیلتر فعال است</span>
              <button onClick="supClear" style="height: 34px; padding: 0 12px; border: 1px solid #EDEEF1; border-radius: 10px; background: #fff; color: #5A6169; font-size: 11.5px; font-weight: 700; cursor: pointer; font-family: inherit;">پاک کردن فیلترها</button>
            </div>
          
        </div>

        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
          <div style="display: flex; align-items: center; gap: 14px; padding: 11px 20px; background: #FBFBFC; border-bottom: 1px solid #F0F1F3; font-size: 11.5px; color: #9AA0A8; font-weight: 700;">
            <span style="flex: 1 1 190px; min-width: 0;">پشتیبان</span>
            <span style="flex: 0 0 110px;">دسترس</span>
            <span style="flex: 0 0 110px;">جذب مرداد</span>
            <span style="flex: 0 0 90px;">کمپین</span>
            <span style="flex: 0 0 90px;">پرونده</span>
            <span style="flex: 0 0 90px;">نرخ تبدیل</span>
            <span style="flex: 0 0 130px;">وضعیت</span>
            <span style="flex: 0 0 100px;"></span>
          </div>
          
            <div style="padding: 34px 20px; display: flex; flex-direction: column; gap: 8px; align-items: center; text-align: center;">
              <span style="font-size: 22px; color: #C9CDD3;">⌕</span>
              <span style="font-size: 13.5px; font-weight: 800; color: #3A4048;">پشتیبانی با این فیلترها پیدا نشد</span>
              <span style="font-size: 12px; color: #9AA0A8; line-height: 1.9;">عبارت جست‌وجو یا وضعیت انتخابی را تغییر دهید.</span>
            </div>
          
          <div class="sc-for" list="supporterRows" as="s" hint-placeholder-count="5" data-sc="for">
            <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 14px; padding: 15px 20px; border-bottom: 1px solid #F4F5F7;" style-hover="background:#FCFCFD">
              <div style="flex: 1 1 190px; min-width: 0; display: flex; align-items: center; gap: 11px;">
                <div style="flex: 0 0 38px; width: 38px; height: 38px; border-radius: 50%; background: #1B1E23; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 800;">★</div>
                <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
                  <span style="font-size: 13.5px; font-weight: 700;">s.name</span>
                  <span style="font-size: 11.5px; color: #9AA0A8;">s.handle — آخرین: s.last</span>
                </div>
              </div>
              <span style="flex: 0 0 110px; font-size: 12.5px; color: #5A6169;">s.reach</span>
              <span style="flex: 0 0 110px; font-size: 13px; font-weight: 800; color: #12805A;">s.raised</span>
              <span style="flex: 0 0 90px; font-size: 12.5px; color: #5A6169;">s.campaigns</span>
              <span style="flex: 0 0 90px; font-size: 12.5px; color: #5A6169;">s.cases</span>
              <span style="flex: 0 0 90px; font-size: 12.5px; font-weight: 700;">s.rate</span>
              <span style="flex: 0 0 130px;"><span style="">s.state</span></span>
              <span onClick="s.onOpen" style="flex: 0 0 100px; font-size: 12.5px; font-weight: 700; color: #F4511E; cursor: pointer;">جزئیات ←</span>
              <div style="flex: 1 1 100%; display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
                <span style="">s.keeperLabel</span>
                <button onClick="s.onKeepers" style="height: 30px; padding: 0 11px; border: 1px solid #EDEEF1; border-radius: 9px; background: #fff; color: #5A6169; font-size: 11.5px; font-weight: 700; cursor: pointer; font-family: inherit; white-space: nowrap;">تعیین پیگیر</button>
              </div>
              
                <div style="flex: 1 1 100%; background: #FEF5F5; border: 1px solid #F5C9C9; border-radius: 12px; padding: 10px 13px; font-size: 11.5px; color: #8C3236; line-height: 1.9; text-wrap: pretty;">s.endLine</div>
              
            </div>
          </div>
          <div style="padding: 14px 20px; display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
            <span style="font-size: 12.5px; color: #9AA0A8;">supPageInfo</span>
            <div style="margin-inline-start: auto; display: flex; gap: 6px; flex-wrap: wrap; align-items: center;">
              <button onClick="supPrev" style="">قبلی</button>
              <div class="sc-for" list="supPages" as="p" hint-placeholder-count="3" data-sc="for">
                <button onClick="p.onClick" style="">p.label</button>
              </div>
              <button onClick="supNext" style="">بعدی</button>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>
</div>