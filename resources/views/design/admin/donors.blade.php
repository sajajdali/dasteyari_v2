<div class="dy-design-root">
<div style="display: grid; grid-template-columns: 262px minmax(0,1fr); min-height: 100vh;">
    @include('design.admin.sidebar')
    <main style="display: flex; flex-direction: column; min-width: 0;">
      <header style="min-height: 74px; background: #fff; border-bottom: 1px solid #EAECEF; display: flex; align-items: center; flex-wrap: wrap; gap: 16px; padding: 12px 26px; position: sticky; top: 0; z-index: 5;">
        <div style="display: flex; flex-direction: column; gap: 2px;">
          <div style="font-size: 17px; font-weight: 800; letter-spacing: -.3px;">کمک‌کنندگان (خیرین)</div>
          <div style="font-size: 12px; color: #9AA0A8;">۸٫۷۶۰ خیر — ۱٫۲۳۰ حامی ماهانه فعال</div>
        </div>
        <div style="margin-inline-start: auto; display: flex; gap: 10px; flex-wrap: wrap;">
          <button style="height: 42px; padding: 0 15px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #5A6169; font-size: 13.5px; font-weight: 700; cursor: pointer;" style-hover="background:#F5F6F8">خروجی اکسل</button>
          <button style="height: 42px; padding: 0 16px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13.5px; font-weight: 700; cursor: pointer;" style-hover="background:#DE4514">+ ثبت خیر جدید</button>
        </div>
      </header>
      <div style="padding: 22px 26px 40px; display: flex; flex-direction: column; gap: 16px;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(230px,1fr)); gap: 16px;">
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 9px;">
            <span style="font-size: 13px; color: #787F88; font-weight: 600;">تعهد پرداخت‌نشده</span>
            <span style="font-size: 26px; font-weight: 800;">۳۱۸ م<span style="font-size: 13px; font-weight: 500; color: #9AA0A8;"> تومان</span></span>
            <span style="font-size: 11.5px; color: #C43034;">۱۸ مورد عقب‌افتاده</span>
          </div>
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 9px;">
            <span style="font-size: 13px; color: #787F88; font-weight: 600;">حامیان ماهانه فعال</span>
            <span style="font-size: 26px; font-weight: 800;">۱٫۲۳۰</span>
            <span style="font-size: 11.5px; color: #12805A;">۴۲ حامی جدید در مرداد</span>
          </div>
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 9px;">
            <span style="font-size: 13px; color: #787F88; font-weight: 600;">میانگین کمک ماهانه</span>
            <span style="font-size: 26px; font-weight: 800;">۳٫۱ م<span style="font-size: 13px; font-weight: 500; color: #9AA0A8;"> تومان</span></span>
            <span style="font-size: 11.5px; color: #9AA0A8;">میانه: ۲٫۰ م</span>
          </div>
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 9px;">
            <span style="font-size: 13px; color: #787F88; font-weight: 600;">نرخ ماندگاری حامیان</span>
            <span style="font-size: 26px; font-weight: 800;">۸۱٪</span>
            <span style="font-size: 11.5px; color: #9AA0A8;">۱۱۴ حامی غیرفعال ۳ ماه</span>
          </div>
        </div>

        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px 20px; display: flex; flex-direction: column; gap: 13px;">
          <div style="display: flex; align-items: center; gap: 10px; height: 48px; background: #FBFBFC; border: 1.5px solid #E7E9EC; border-radius: 14px; padding: 0 14px;">
            <span style="color: #A9AEB6; font-size: 15px;">⌕</span>
            <input type="text" value="dq" onChange="onDonorSearch" placeholder="نام خیر، شماره تماس، کد پیگیری پرداخت…" style="border: 0; background: transparent; flex: 1; font-size: 13.5px;" />
          </div>
          
            <div style="background: #FEF5F5; border: 1.5px solid #F5C9C9; border-radius: 14px; padding: 12px 15px; display: flex; gap: 11px; flex-wrap: wrap; align-items: center;">
              <span style="font-size: 15px; color: #C43034;">⚠</span>
              <span style="font-size: 12.5px; font-weight: 800; color: #8E2226; line-height: 1.9; min-width: 0;">dnStoppedBanner</span>
            </div>
          
          <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
            <span style="font-size: 12px; color: #9AA0A8; font-weight: 700;">نوع کمک:</span>
            <div class="sc-for" list="donorModeChips" as="c" hint-placeholder-count="4" data-sc="for">
              <div onClick="c.onClick" style="">c.label</div>
            </div>
            <button onClick="dnToggleStopped" style="">dnStoppedChipLabel</button>
          </div>
        </div>

        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
          <div style="padding: 15px 20px; display: flex; align-items: center; gap: 12px; flex-wrap: wrap; border-bottom: 1px solid #F0F1F3;">
            <div style="font-size: 13.5px; font-weight: 800;">donorCount خیر</div>
            <span style="margin-inline-start: auto; font-size: 12px; color: #9AA0A8;">مرتب‌شده بر اساس مجموع کمک</span>
          </div>
          <div style="display: flex; align-items: center; gap: 14px; padding: 11px 20px; background: #FBFBFC; border-bottom: 1px solid #F0F1F3; font-size: 11.5px; color: #9AA0A8; font-weight: 700;">
            <span style="flex: 1 1 180px; min-width: 0;">خیر</span>
            <span style="flex: 0 0 120px;">نوع کمک</span>
            <span style="flex: 0 0 100px;">مجموع</span>
            <span style="flex: 0 0 100px;">تعهد باز</span>
            <span style="flex: 0 0 80px;">پرونده‌ها</span>
            <span style="flex: 0 0 100px;">موعد بعدی</span>
            <span style="flex: 0 0 110px;">وضعیت</span>
            <span style="flex: 0 0 170px;"></span>
          </div>
          <div class="sc-for" list="donorRows" as="d" hint-placeholder-count="10" data-sc="for">
            <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 14px; padding: 14px 20px; border-bottom: 1px solid #F4F5F7;" style-hover="background:#FCFCFD">
              <div style="flex: 1 1 180px; min-width: 0; display: flex; flex-direction: column; gap: 4px;">
                <span style="font-size: 13.5px; font-weight: 700;">d.name</span>
                <span style="font-size: 11.5px; color: #9AA0A8;">d.phone — d.since</span>
              </div>
              <span style="flex: 0 0 120px; font-size: 12px; color: #5A6169;">d.mode</span>
              <span style="flex: 0 0 100px; font-size: 13px; font-weight: 800;">d.total</span>
              <span style="flex: 0 0 100px; font-size: 13px; font-weight: 700; color: #B26A00;">d.open</span>
              <span style="flex: 0 0 80px; font-size: 12.5px; color: #5A6169;">d.cases</span>
              <span style="flex: 0 0 100px; font-size: 12.5px; color: #5A6169;">d.due</span>
              <span style="flex: 0 0 110px;"><span style="">d.state</span></span>
              <div style="flex: 0 0 170px; display: flex; gap: 7px;">
                <button style="height: 32px; padding: 0 11px; border: 1px solid #EDEEF1; border-radius: 9px; background: #fff; color: #23262B; font-size: 12px; font-weight: 700; cursor: pointer;" style-hover="background:#F5F6F8">☎</button>
                <button onClick="d.onSms" style="height: 32px; padding: 0 11px; border: 1px solid #EDEEF1; border-radius: 9px; background: #fff; color: #23262B; font-size: 12px; font-weight: 700; cursor: pointer; font-family: inherit;" style-hover="background:#F5F6F8">✆</button>
                <button onClick="d.onOpen" style="height: 32px; padding: 0 12px; border: 1px solid #EDEEF1; border-radius: 9px; background: #fff; color: #5A6169; font-size: 12px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#F5F6F8">تعهدها</button>
              </div>
              <div style="flex: 1 1 100%; display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
                <span style="">d.keeperLabel</span>
                <button onClick="d.onKeepers" style="height: 30px; padding: 0 11px; border: 1px solid #EDEEF1; border-radius: 9px; background: #fff; color: #5A6169; font-size: 11.5px; font-weight: 700; cursor: pointer; font-family: inherit; white-space: nowrap;">تعیین پیگیر</button>
              </div>
              
                <div style="flex: 1 1 100%; background: #FEF5F5; border: 1px solid #F5C9C9; border-radius: 12px; padding: 10px 13px; font-size: 11.5px; color: #8C3236; line-height: 1.9; text-wrap: pretty;">d.blockLine</div>
              
              
                <div style="flex: 1 1 100%; background: #FFF8EC; border: 1px solid #F0D49A; border-radius: 12px; padding: 10px 13px; font-size: 11.5px; font-weight: 700; color: #8A5200; line-height: 1.9; text-wrap: pretty;">d.tempLine</div>
              
              
                <div style="flex: 1 1 100%; background: #FEF5F5; border: 1px solid #F5C9C9; border-radius: 12px; padding: 11px 13px; display: flex; gap: 11px; flex-wrap: wrap; align-items: center;">
                  <span style="font-size: 11.5px; font-weight: 800; color: #C43034; white-space: nowrap;">⚠ فعالیت متوقف — تعیین تکلیف نشده</span>
                  <span style="font-size: 11.5px; color: #8C3236; line-height: 1.9; min-width: 0; flex: 1 1 200px; text-wrap: pretty;">d.stopLine</span>
                  <button onClick="d.onResolveStop" style="height: 36px; padding: 0 13px; border: 0; border-radius: 11px; background: #12805A; color: #fff; font-size: 12px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">✓ تعیین تکلیف</button>
                </div>
              
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>
</div>