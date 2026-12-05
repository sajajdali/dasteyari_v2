<div class="dy-design-root">
<div style="min-height: 100vh; background: #F5F6F8; display: flex; flex-direction: column;">
    <header style="min-height: 74px; background: #fff; border-bottom: 1px solid #EAECEF; display: flex; align-items: center; flex-wrap: wrap; gap: 14px; padding: 12px 26px; position: sticky; top: 0; z-index: 5;">
      <div onClick="rpBack" style="flex: 0 0 38px; width: 38px; height: 38px; border: 1px solid #EDEEF1; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #5A6169; cursor: pointer;">→</div>
      <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
        <span style="font-size: 17px; font-weight: 800; letter-spacing: -.4px;">گزارش کامل درخواست</span>
        <span style="font-size: 12px; color: #9AA0A8;">rpGenerated</span>
      </div>
      <div style="margin-inline-start: auto; display: flex; gap: 9px; flex-wrap: wrap;">
        <button onClick="rpPrint" style="height: 44px; padding: 0 18px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">⤓ دانلود / چاپ گزارش</button>
      </div>
    </header>

    <div style="padding: 24px; display: flex; justify-content: center;">
      <div style="width: min(920px,100%); background: #fff; border: 1px solid #EAECEF; border-radius: 20px; padding: 32px; display: flex; flex-direction: column; gap: 24px;">
        <div style="display: flex; gap: 14px; flex-wrap: wrap; align-items: center; border-bottom: 2px solid #23262B; padding-bottom: 18px;">
          <div style="flex: 0 0 46px; width: 46px; height: 46px; border-radius: 14px; background: #F4511E; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 16px; font-weight: 800;">د</div>
          <div style="display: flex; flex-direction: column; gap: 4px;">
            <span style="font-size: 19px; font-weight: 800; letter-spacing: -.5px;">مؤسسه خیریه دست یاری</span>
            <span style="font-size: 12px; color: #8A9099;">گزارش رسمی پرونده حمایتی — محرمانه، صرفاً برای استفاده داخلی و حسابرسی</span>
          </div>
          <div style="margin-inline-start: auto; display: flex; flex-direction: column; gap: 4px; text-align: left;">
            <span style="font-size: 12px; color: #8A9099;">کد پرونده</span>
            <span style="font-size: 15px; font-weight: 800;">rdCode</span>
          </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 12px;">
          <span style="font-size: 16px; font-weight: 800;">۱ — مشخصات درخواست</span>
          <span style="font-size: 14px; font-weight: 800; color: #D8420F;">rpTitle</span>
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,200px),1fr)); gap: 10px;">
            <div class="sc-for" list="rpIdentity" as="i" hint-placeholder-count="8" data-sc="for">
              <div style="border: 1px solid #EFF0F2; border-radius: 13px; padding: 12px 14px; display: flex; flex-direction: column; gap: 5px;">
                <span style="font-size: 11.5px; color: #9AA0A8;">i.label</span>
                <span style="font-size: 13.5px; font-weight: 800;">i.value</span>
              </div>
            </div>
          </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 12px; border-top: 1px solid #F0F1F3; padding-top: 20px;">
          <span style="font-size: 16px; font-weight: 800;">۲ — خلاصه مالی</span>
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,170px),1fr)); gap: 10px;">
            <div class="sc-for" list="rpMoney" as="m" hint-placeholder-count="6" data-sc="for">
              <div style="border: 1px solid #EFF0F2; border-radius: 13px; padding: 12px 14px; display: flex; flex-direction: column; gap: 5px; background: #FBFBFC;">
                <span style="font-size: 11.5px; color: #9AA0A8;">m.label</span>
                <span style="font-size: 16px; font-weight: 800;">m.value</span>
              </div>
            </div>
          </div>
          <div style="height: 12px; border-radius: 20px; background: #F2F3F5; overflow: hidden;"><span style=""></span></div>
        </div>

        
          <div style="display: flex; flex-direction: column; gap: 12px; border-top: 1px solid #F0F1F3; padding-top: 20px;">
            <span style="font-size: 16px; font-weight: 800; color: #C43034;">۳ — وضعیت توقف پرونده</span>
            <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,200px),1fr)); gap: 10px;">
              <div class="sc-for" list="rpHalt" as="h" hint-placeholder-count="4" data-sc="for">
                <div style="border: 1px solid #F0C9C9; background: #FEF5F5; border-radius: 13px; padding: 12px 14px; display: flex; flex-direction: column; gap: 5px;">
                  <span style="font-size: 11.5px; color: #B0797B;">h.label</span>
                  <span style="font-size: 13px; font-weight: 800; color: #8E2226; line-height: 1.9;">h.value</span>
                </div>
              </div>
            </div>
            <div style="border: 1px solid #F0C9C9; border-radius: 13px; padding: 13px 15px; display: flex; flex-direction: column; gap: 6px;">
              <span style="font-size: 11.5px; color: #B0797B; font-weight: 700;">توضیح مدیر</span>
              <span style="font-size: 12.5px; color: #8C3236; line-height: 2.1; text-wrap: pretty;">rpHaltNote</span>
            </div>
          </div>
        

        <div style="display: flex; flex-direction: column; gap: 12px; border-top: 1px solid #F0F1F3; padding-top: 20px;">
          <span style="font-size: 16px; font-weight: 800;">۴ — خیرین و تعهدها</span>
          <div style="border: 1px solid #EFF0F2; border-radius: 14px; overflow: hidden;">
            <div style="display: flex; gap: 12px; padding: 11px 14px; background: #FBFBFC; border-bottom: 1px solid #F0F1F3; font-size: 11.5px; color: #9AA0A8; font-weight: 700;">
              <span style="flex: 0 0 28px;">#</span>
              <span style="flex: 1 1 140px; min-width: 0;">خیر</span>
              <span style="flex: 0 0 110px;">مبلغ تعهد</span>
              <span style="flex: 0 0 100px;">موعد</span>
              <span style="flex: 0 0 110px;">وضعیت</span>
            </div>
            <div class="sc-for" list="rpDonors" as="d" hint-placeholder-count="4" data-sc="for">
              <div style="">
                <span style="flex: 0 0 28px; font-size: 12px; color: #9AA0A8; font-weight: 800;">d.n</span>
                <span style="flex: 1 1 140px; min-width: 0; font-size: 13px; font-weight: 700;">d.name</span>
                <span style="flex: 0 0 110px; font-size: 13px; font-weight: 800;">d.amount</span>
                <span style="flex: 0 0 100px; font-size: 12.5px; color: #5A6169;">d.due</span>
                <span style="flex: 0 0 110px;"><span style="">d.state</span></span>
                
                  <span style="flex: 1 1 100%; font-size: 11.5px; color: #8A9099; line-height: 1.9; text-wrap: pretty;">d.line</span>
                
              </div>
            </div>
          </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 12px; border-top: 1px solid #F0F1F3; padding-top: 20px;">
          <span style="font-size: 16px; font-weight: 800;">۵ — پرداخت‌های ثبت‌شده</span>
          <span style="font-size: 12.5px; color: #8A9099; line-height: 2;">rdPaySum</span>
          <div class="sc-for" list="rdPayments" as="p" hint-placeholder-count="3" data-sc="for">
            <div style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center; padding: 11px 14px; border: 1px solid #EFF0F2; border-radius: 13px;">
              <span style="font-size: 12px; color: #9AA0A8; font-weight: 800;">p.n</span>
              <span style="font-size: 13px; font-weight: 700; min-width: 0; flex: 1 1 130px;">p.donor</span>
              <span style="font-size: 12.5px; color: #5A6169;">p.date</span>
              <span style="font-size: 11.5px; color: #8A9099;">p.way — کد p.ref</span>
              <span style="font-size: 13.5px; font-weight: 800; margin-inline-start: auto;">p.amount</span>
            </div>
          </div>
          <span style="font-size: 13.5px; font-weight: 800; padding-top: 6px;">پرداخت‌های دستی ثبت‌شده توسط مدیران</span>
          <div class="sc-for" list="rdManualPays" as="p" hint-placeholder-count="1" data-sc="for">
            <div style="display: flex; flex-direction: column; gap: 7px; padding: 12px 14px; border: 1px solid #DFF0E7; background: #F7FBF9; border-radius: 13px;">
              <div style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
                <span style="font-size: 13px; font-weight: 800; min-width: 0; flex: 1 1 130px;">p.payer</span>
                <span style="font-size: 12.5px; color: #5A6169;">p.date</span>
                <span style="font-size: 11.5px; color: #12805A; font-weight: 700;">p.way — کد p.ref</span>
                <span style="font-size: 13.5px; font-weight: 800; color: #12805A; margin-inline-start: auto;">p.amount</span>
              </div>
              <span style="font-size: 11.5px; color: #5A6169; line-height: 1.9;">ثبت‌کننده: p.by — p.when — p.receiptLabel</span>
              <span style="font-size: 12px; color: #5A6169; line-height: 1.9; text-wrap: pretty;">p.note</span>
            </div>
          </div>
          
            <span style="font-size: 12.5px; color: #9AA0A8;">rdManualNote</span>
          
        </div>

        <div style="display: flex; flex-direction: column; gap: 12px; border-top: 1px solid #F0F1F3; padding-top: 20px;">
          <span style="font-size: 16px; font-weight: 800;">۶ — مدارک و درخواست‌های مدرک</span>
          <span style="font-size: 12.5px; color: #8A9099;">rpDocsCount</span>
          <div class="sc-for" list="rdDocs" as="d" hint-placeholder-count="4" data-sc="for">
            <div style="display: flex; gap: 11px; align-items: center; flex-wrap: wrap; padding: 11px 14px; border: 1px solid #EFF0F2; border-radius: 13px;">
              <span style="">d.mark</span>
              <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0; flex: 1 1 180px;">
                <span style="font-size: 13px; font-weight: 700;">d.name</span>
                <span style="font-size: 11.5px; color: #9AA0A8;">d.meta</span>
              </div>
              <span style="">d.status</span>
            </div>
          </div>
          <div class="sc-for" list="rdAskLog" as="a" hint-placeholder-count="0" data-sc="for">
            <div style="display: flex; flex-direction: column; gap: 8px; padding: 13px 15px; border: 1px solid #F7CDBB; background: #FFF6F2; border-radius: 13px;">
              <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
                <span style="font-size: 12.5px; font-weight: 800; color: #8A3A1C;">درخواست مدرک a.n — در انتظار پاسخ کاربر</span>
                <span style="font-size: 11.5px; color: #9AA0A8; margin-inline-start: auto;">a.when — a.by</span>
              </div>
              <span style="font-size: 12px; color: #8A3A1C; font-weight: 700;">a.countLabel</span>
              <div class="sc-for" list="a.items" as="i" hint-placeholder-count="2" data-sc="for">
                <span style="font-size: 12px; color: #5A6169; line-height: 2;">i.num. i.title — i.type (i.reqLabel)</span>
              </div>
            </div>
          </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 12px; border-top: 1px solid #F0F1F3; padding-top: 20px;">
          <span style="font-size: 16px; font-weight: 800;">۷ — پیام‌ها و یادداشت‌های مدیران</span>
          <span style="font-size: 12.5px; color: #8A9099;">rpNotesCount</span>
          <div class="sc-for" list="rdNotes" as="n" hint-placeholder-count="3" data-sc="for">
            <div style="border: 1px solid #EFF0F2; border-radius: 13px; padding: 12px 14px; display: flex; flex-direction: column; gap: 6px;">
              <div style="display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
                <span style="font-size: 12.5px; font-weight: 800;">n.who</span>
                <span style="">n.kindLabel</span>
                <span style="font-size: 11.5px; color: #9AA0A8; margin-inline-start: auto;">n.when</span>
              </div>
              <span style="font-size: 12.5px; color: #4B5158; line-height: 2.1; text-wrap: pretty;">n.text</span>
            </div>
          </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 12px; border-top: 1px solid #F0F1F3; padding-top: 20px;">
          <span style="font-size: 16px; font-weight: 800;">۸ — تاریخچه رویدادهای پرونده</span>
          <div class="sc-for" list="rdLogs" as="l" hint-placeholder-count="4" data-sc="for">
            <div style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center; padding: 10px 14px; border-bottom: 1px solid #F4F5F7;">
              <span style="font-size: 11.5px; color: #9AA0A8; flex: 0 0 110px;">l.when</span>
              <span style="font-size: 12.5px; color: #4B5158; line-height: 1.9; min-width: 0; flex: 1 1 200px;">l.what</span>
              <span style="font-size: 11.5px; font-weight: 700; color: #8A9099;">l.who</span>
            </div>
          </div>
        </div>

        <div style="display: flex; gap: 40px; flex-wrap: wrap; border-top: 2px solid #23262B; padding-top: 20px;">
          <div style="display: flex; flex-direction: column; gap: 26px;">
            <span style="font-size: 12px; color: #8A9099;">مهر و امضای مدیر پرونده</span>
            <span style="font-size: 12px; color: #C9CDD3;">.....................................</span>
          </div>
          <div style="display: flex; flex-direction: column; gap: 26px;">
            <span style="font-size: 12px; color: #8A9099;">تأیید واحد مالی</span>
            <span style="font-size: 12px; color: #C9CDD3;">.....................................</span>
          </div>
          <div style="margin-inline-start: auto; display: flex; flex-direction: column; gap: 5px; text-align: left;">
            <span style="font-size: 11.5px; color: #9AA0A8;">rpGenerated</span>
            <span style="font-size: 11.5px; color: #9AA0A8;">dastyari.org — سامانه مدیریت پرونده‌ها</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>