<div class="dy-design-root">
<div style="display: flex; flex-direction: column; gap: 16px;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(210px,1fr)); gap: 16px;">
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 9px;">
            <span style="font-size: 13px; color: #787F88; font-weight: 600;">جمع پرداخت‌های شما</span>
            <span style="font-size: 25px; font-weight: 800;">payYearTotal<span style="font-size: 13px; font-weight: 500; color: #9AA0A8;"> تومان</span></span>
            <span style="font-size: 11.5px; color: #9AA0A8;">payYearCount پرداخت ثبت‌شده</span>
          </div>
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 9px;">
            <span style="font-size: 13px; color: #787F88; font-weight: 600;">مجموع کل از ابتدا</span>
            <span style="font-size: 25px; font-weight: 800;">stats.total<span style="font-size: 13px; font-weight: 500; color: #9AA0A8;"> تومان</span></span>
            <span style="font-size: 11.5px; color: #12805A;">نرخ پرداخت به‌موقع stats.onTime</span>
          </div>
          <div style="background: #1B1E23; border-radius: 18px; padding: 20px; color: #fff; display: flex; flex-direction: column; gap: 9px;">
            <span style="font-size: 13px; color: rgba(255,255,255,.65); font-weight: 600;">صورت‌حساب مالیاتی</span>
            <span style="font-size: 15px; font-weight: 800; color: #FFA51F;">گزارش سال ۱۴۰۴ آماده است</span>
            <span style="font-size: 12px; color: rgba(255,255,255,.55); cursor: pointer;">دانلود PDF ←</span>
          </div>
        </div>
        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
          <div style="padding: 18px 20px; border-bottom: 1px solid #F0F1F3; font-size: 15.5px; font-weight: 800;">همه پرداخت‌های من</div>
          <div style="display: flex; align-items: center; gap: 14px; padding: 11px 20px; background: #FBFBFC; border-bottom: 1px solid #F0F1F3; font-size: 11.5px; color: #9AA0A8; font-weight: 700;">
            <span style="flex: 0 0 130px;">تاریخ</span>
            <span style="flex: 1 1 160px; min-width: 0;">نیازمند</span>
            <span style="flex: 0 0 130px;">مبلغ</span>
            <span style="flex: 0 0 120px;">روش</span>
            <span style="flex: 0 0 110px;">کد پیگیری</span>
            <span style="flex: 0 0 100px;">رسید</span>
          </div>
          <div class="sc-for" list="allPayments" as="t" hint-placeholder-count="8" data-sc="for">
            <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 14px; padding: 13px 20px; border-bottom: 1px solid #F4F5F7;" style-hover="background:#FCFCFD">
              <span style="flex: 0 0 130px; font-size: 12.5px; color: #5A6169;">t.date</span>
              <span style="flex: 1 1 160px; min-width: 0; font-size: 13px; font-weight: 700;">t.needy</span>
              <span style="flex: 0 0 130px; font-size: 13px; font-weight: 800;">t.amount</span>
              <span style="flex: 0 0 120px; font-size: 12px; color: #5A6169;">t.way</span>
              <span style="flex: 0 0 110px; font-size: 12px; color: #9AA0A8;">t.ref</span>
              <span style="flex: 0 0 100px; font-size: 12.5px; font-weight: 700; color: #F4511E; cursor: pointer;">دانلود</span>
            </div>
          </div>
        </div>
      </div>
</div>