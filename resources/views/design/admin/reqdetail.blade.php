<div class="dy-design-root">
<div style="display: grid; grid-template-columns: 262px minmax(0,1fr); min-height: 100vh;">
    @include('design.admin.sidebar')
    <main style="display: flex; flex-direction: column; min-width: 0;">
      <header style="min-height: 74px; background: #fff; border-bottom: 1px solid #EAECEF; display: flex; align-items: center; flex-wrap: wrap; gap: 14px; padding: 12px 26px; position: sticky; top: 0; z-index: 5;">
        <div onClick="rdBack" style="flex: 0 0 38px; width: 38px; height: 38px; border: 1px solid #EDEEF1; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #5A6169; cursor: pointer;">→</div>
        <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
          <div style="display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
            <span style="font-size: 18px; font-weight: 800; letter-spacing: -.4px;">rdTitle</span>
            <span style="">rdStatus</span>
          </div>
          <span style="font-size: 12.5px; color: #8A9099;">rdName — rdCode — rdCity — rdType — rdPlan</span>
        </div>
        <div style="margin-inline-start: auto; display: flex; gap: 9px; flex-wrap: wrap;">
          <button onClick="rdSms" style="height: 44px; padding: 0 16px; border: 1.5px solid #E7E9EC; border-radius: 12px; background: #fff; color: #23262B; font-size: 13px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;" style-hover="border-color:#F4511E;color:#D8420F">✉ پیامک‌های آماده</button>
          
            <button onClick="rdOpenHalt" style="height: 44px; padding: 0 16px; border: 1.5px solid #F5C9C9; border-radius: 12px; background: #fff; color: #C43034; font-size: 13px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">⏸ متوقف کردن درخواست</button>
          
          
            <button onClick="rdResume" style="height: 44px; padding: 0 16px; border: 0; border-radius: 12px; background: #23262B; color: #fff; font-size: 13px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">▷ رفع توقف و ادامه بررسی</button>
          
          
            <button onClick="rdOpenClose" style="height: 44px; padding: 0 16px; border: 0; border-radius: 12px; background: #12805A; color: #fff; font-size: 13px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">اتمام و بستن پرونده</button>
          
          
            <span style="height: 44px; padding: 0 16px; border-radius: 12px; background: #F1F2F4; color: #5A6169; font-size: 13px; font-weight: 800; display: flex; align-items: center; white-space: nowrap;">✓ این پرونده بسته شده است</span>
          
        </div>
      </header>

      <div style="padding: 22px 26px 40px; display: flex; flex-direction: column; gap: 18px;">
        
          <div style="background: #FEF5F5; border: 1.5px solid #F5C9C9; border-radius: 18px; padding: 18px 20px; display: flex; flex-direction: column; gap: 11px;">
            <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
              <span style="font-size: 18px; color: #C43034;">⏸</span>
              <span style="font-size: 15px; font-weight: 800; color: #8E2226;">این درخواست متوقف شده است — توسط مدیریت</span>
              <span style="font-size: 11.5px; font-weight: 800; background: #fff; border: 1px solid #F0C9C9; color: #8E2226; padding: 5px 11px; border-radius: 20px; margin-inline-start: auto;">rdHaltUntil</span>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,220px),1fr)); gap: 11px;">
              <div style="background: #fff; border: 1px solid #F0C9C9; border-radius: 13px; padding: 12px 14px; display: flex; flex-direction: column; gap: 5px;">
                <span style="font-size: 11.5px; color: #B0797B; font-weight: 700;">دلیل توقف</span>
                <span style="font-size: 13px; font-weight: 800; color: #8E2226; line-height: 1.9;">rdHaltReason</span>
              </div>
              <div style="background: #fff; border: 1px solid #F0C9C9; border-radius: 13px; padding: 12px 14px; display: flex; flex-direction: column; gap: 5px;">
                <span style="font-size: 11.5px; color: #B0797B; font-weight: 700;">متوقف‌کننده</span>
                <span style="font-size: 13px; font-weight: 800; color: #8E2226;">rdHaltBy</span>
              </div>
              <div style="background: #fff; border: 1px solid #F0C9C9; border-radius: 13px; padding: 12px 14px; display: flex; flex-direction: column; gap: 5px;">
                <span style="font-size: 11.5px; color: #B0797B; font-weight: 700;">زمان ثبت توقف</span>
                <span style="font-size: 13px; font-weight: 800; color: #8E2226;">rdHaltWhen</span>
              </div>
            </div>
            <div style="background: #fff; border: 1px solid #F0C9C9; border-radius: 13px; padding: 13px 15px; display: flex; flex-direction: column; gap: 6px;">
              <span style="font-size: 11.5px; color: #B0797B; font-weight: 700;">توضیح مدیر</span>
              <span style="font-size: 12.5px; color: #8C3236; line-height: 2.1; text-wrap: pretty;">rdHaltNote</span>
            </div>
          </div>
        

        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px 20px; display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
          <span style="font-size: 16px; color: #4B45A8;">◉</span>
          <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0; flex: 1 1 220px;">
            <span style="font-size: 14.5px; font-weight: 800;">پیگیران این پرونده</span>
            <span style="font-size: 12px; color: #8A9099; line-height: 1.9;">rdKeepersNote</span>
          </div>
          <div style="display: flex; gap: 7px; flex-wrap: wrap;">
            <div class="sc-for" list="rdKeepers" as="k" hint-placeholder-count="1" data-sc="for">
              <div style="background: #F5F4FF; border: 1px solid #D5D2F5; border-radius: 12px; padding: 9px 12px; display: flex; flex-direction: column; gap: 3px;">
                <span style="font-size: 12.5px; font-weight: 800; color: #3B3690;">k.name — k.role</span>
                <span style="font-size: 10.5px; color: #8A85C8;">k.line</span>
              </div>
            </div>
          </div>
          <button onClick="rdOpenKeepers" style="height: 42px; padding: 0 15px; border: 1.5px solid #D5D2F5; border-radius: 12px; background: #fff; color: #4B45A8; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">مدیریت پیگیران</button>
        </div>

        
          <div style="background: #F5F4FF; border: 1.5px solid #D5D2F5; border-radius: 18px; padding: 18px 20px; display: flex; flex-direction: column; gap: 11px;">
            <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
              <span style="font-size: 17px; color: #4B45A8;">⇉</span>
              <span style="font-size: 14.5px; font-weight: 800; color: #3B3690;">rdRefsHead</span>
              <button onClick="rdOpenRefer" style="margin-inline-start: auto; height: 38px; padding: 0 13px; border: 1.5px solid #D5D2F5; border-radius: 11px; background: #fff; color: #4B45A8; font-size: 12px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">+ ارجاع جدید</button>
            </div>
            <div class="sc-for" list="rdRefs" as="x" hint-placeholder-count="1" data-sc="for">
              <div style="background: #fff; border: 1px solid #D5D2F5; border-radius: 14px; padding: 14px 16px; display: flex; flex-direction: column; gap: 8px;">
                <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
                  <span style="font-size: 11px; font-weight: 800; background: #F5F4FF; color: #4B45A8; padding: 4px 9px; border-radius: 8px;">ارجاع x.n</span>
                  <span style="">x.prLabel</span>
                  <span style="font-size: 11.5px; color: #9AA0A8; margin-inline-start: auto;">مهلت: x.due</span>
                </div>
                <span style="font-size: 12.5px; font-weight: 800; color: #3B3690; line-height: 1.9;">x.line</span>
                <span style="font-size: 12.5px; color: #4B5158; line-height: 2.1; text-wrap: pretty;">x.note</span>
              </div>
            </div>
          </div>
        

        
          <div style="background: #FFF6F2; border: 1.5px solid #F7CDBB; border-radius: 18px; padding: 18px 20px; display: flex; flex-direction: column; gap: 12px;">
            <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
              <span style="font-size: 16px; color: #D8420F;">⎙</span>
              <span style="font-size: 14.5px; font-weight: 800; color: #8A3A1C;">rdAskHeadline</span>
              <button onClick="rdAskOpen" style="margin-inline-start: auto; height: 38px; padding: 0 13px; border: 1.5px solid #F0D5C8; border-radius: 11px; background: #fff; color: #8A3A1C; font-size: 12px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">+ درخواست مدرک جدید</button>
            </div>
            <div class="sc-for" list="rdAskLog" as="a" hint-placeholder-count="1" data-sc="for">
              <div style="background: #fff; border: 1px solid #F7CDBB; border-radius: 14px; padding: 14px 16px; display: flex; flex-direction: column; gap: 10px;">
                <div style="display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
                  <span style="font-size: 11.5px; font-weight: 800; background: #FEF1EC; color: #D8420F; padding: 5px 10px; border-radius: 9px;">درخواست a.n</span>
                  <span style="font-size: 11.5px; font-weight: 800; background: #FFF4E5; color: #A2600C; padding: 5px 10px; border-radius: 9px;">در انتظار ارسال کاربر</span>
                  <span style="font-size: 11.5px; color: #9AA0A8; margin-inline-start: auto;">ارسال a.when — توسط a.by</span>
                </div>
                <span style="font-size: 12px; color: #8A3A1C; font-weight: 700;">a.countLabel</span>
                <div class="sc-for" list="a.items" as="i" hint-placeholder-count="3" data-sc="for">
                  <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap; padding: 10px 12px; background: #FBFBFC; border: 1px solid #F0F1F3; border-radius: 12px;">
                    <span style="flex: 0 0 24px; width: 24px; height: 24px; border-radius: 8px; background: #F5F6F8; color: #8A9099; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 800;">i.num</span>
                    <span style="font-size: 12.5px; font-weight: 700; min-width: 0; flex: 1 1 160px;">i.title</span>
                    <span style="font-size: 11.5px; color: #8A9099; white-space: nowrap;">i.type</span>
                    <span style="">i.reqLabel</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        

        <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,180px),1fr)); gap: 12px;">
          <div class="sc-for" list="rdStats" as="s" hint-placeholder-count="6" data-sc="for">
            <div style="">
              <span style="font-size: 11.5px; color: #8A9099;">s.label</span>
              <span style="">s.value</span>
              <span style="font-size: 11.5px; color: #9AA0A8;">s.note</span>
            </div>
          </div>
        </div>

        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 10px;">
          <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
            <span style="font-size: 13.5px; font-weight: 800;">پیشرفت تأمین مبلغ</span>
            <span style="font-size: 12.5px; font-weight: 800; color: #F4511E; margin-inline-start: auto;">rdPctLabel</span>
          </div>
          <div style="height: 12px; border-radius: 20px; background: #F2F3F5; overflow: hidden;"><span style=""></span></div>
          <div style="display: flex; gap: 8px; flex-wrap: wrap; padding-top: 4px;">
            <div class="sc-for" list="rdActions" as="a" hint-placeholder-count="4" data-sc="for">
              <button onClick="a.onClick" style="height: 40px; padding: 0 14px; border: 1.5px solid #E3E6EA; border-radius: 12px; background: #fff; color: #23262B; font-size: 12px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;" style-hover="background:#F5F6F8">a.icon a.label</button>
            </div>
          </div>
        </div>

        
          <div style="background: #FEF5F5; border: 1.5px solid #F5C9C9; border-radius: 18px; padding: 16px 18px; display: flex; flex-direction: column; gap: 11px;">
            <span style="font-size: 14px; font-weight: 800; color: #C43034;">دیرکرد پرداخت در این درخواست</span>
            <div class="sc-for" list="rdLate" as="l" hint-placeholder-count="1" data-sc="for">
              <div style="background: #fff; border: 1px solid #F5C9C9; border-radius: 14px; padding: 12px 14px; display: flex; gap: 11px; flex-wrap: wrap; align-items: center;">
                <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0; flex: 1 1 150px;">
                  <span style="font-size: 13.5px; font-weight: 800;">l.name</span>
                  <a href="l.telHref" style="font-size: 12.5px; font-weight: 700; color: #2660B8; text-decoration: none; direction: ltr; text-align: right;">☎ l.phone</a>
                </div>
                <span style="font-size: 12.5px; color: #8C3236; white-space: nowrap;">تعهد l.amount — موعد l.due</span>
                <span style="font-size: 11px; font-weight: 800; background: #FDECEC; color: #C43034; padding: 5px 10px; border-radius: 9px; white-space: nowrap;">l.days</span>
                <button onClick="l.onProfile" style="height: 38px; padding: 0 13px; border: 1.5px solid #E3E6EA; border-radius: 11px; background: #fff; color: #23262B; font-size: 12px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">پروفایل خیر</button>
                <button onClick="l.onRemind" style="">l.remindLabel</button>
              </div>
            </div>
          </div>
        

        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
          <div class="sc-for" list="rdTabs" as="t" hint-placeholder-count="5" data-sc="for">
            <button onClick="t.onClick" style="">t.label</button>
          </div>
        </div>

        
          <div style="display: flex; flex-direction: column; gap: 14px;">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
              <div style="padding: 15px 18px; border-bottom: 1px solid #F0F1F3; display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
                <span style="font-size: 14px; font-weight: 800;">پرداخت‌های انجام‌شده</span>
                <span style="font-size: 12px; color: #8A9099; margin-inline-start: auto;">rdPaySum</span>
              </div>
              <div class="sc-for" list="rdPayments" as="p" hint-placeholder-count="3" data-sc="for">
                <div style="padding: 13px 18px; border-bottom: 1px solid #F4F5F7; display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
                  <span style="flex: 0 0 26px; width: 26px; height: 26px; border-radius: 8px; background: #F5F6F8; color: #8A9099; display: flex; align-items: center; justify-content: center; font-size: 11.5px; font-weight: 800;">p.n</span>
                  <span style="font-size: 13.5px; font-weight: 800; min-width: 0; flex: 1 1 130px;">p.donor</span>
                  <span style="font-size: 12.5px; color: #5A6169; white-space: nowrap;">p.date</span>
                  <span style="font-size: 12px; color: #8A9099; white-space: nowrap;">p.way — کد p.ref</span>
                  <span style="font-size: 14px; font-weight: 800; white-space: nowrap; margin-inline-start: auto;">p.amount</span>
                  <span style="">p.state</span>
                </div>
              </div>
              
                <div style="padding: 26px; text-align: center; font-size: 13px; color: #9AA0A8;">هنوز پرداختی برای این درخواست ثبت نشده است.</div>
              
            </div>
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
              <div style="padding: 15px 18px; border-bottom: 1px solid #F0F1F3; display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
                <span style="font-size: 14px; font-weight: 800;">پرداخت‌های دستی ثبت‌شده توسط مدیران</span>
                <button onClick="rdOpenManual" style="margin-inline-start: auto; height: 38px; padding: 0 13px; border: 1.5px solid #DFF0E7; border-radius: 11px; background: #F7FBF9; color: #12805A; font-size: 12px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">＋ ثبت پرداخت دستی</button>
              </div>
              <div class="sc-for" list="rdManualPays" as="p" hint-placeholder-count="1" data-sc="for">
                <div style="padding: 14px 18px; border-bottom: 1px solid #F4F5F7; display: flex; flex-direction: column; gap: 9px;">
                  <div style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
                    <span style="flex: 0 0 26px; width: 26px; height: 26px; border-radius: 8px; background: #F7FBF9; color: #12805A; display: flex; align-items: center; justify-content: center; font-size: 11.5px; font-weight: 800;">p.n</span>
                    <span style="font-size: 13.5px; font-weight: 800; min-width: 0; flex: 1 1 130px;">p.payer</span>
                    <span style="font-size: 12.5px; color: #5A6169; white-space: nowrap;">p.date</span>
                    <span style="font-size: 12px; color: #8A9099; white-space: nowrap;">p.way — کد p.ref</span>
                    <span style="font-size: 14px; font-weight: 800; color: #12805A; white-space: nowrap; margin-inline-start: auto;">p.amount</span>
                    <span style="">p.receiptLabel</span>
                  </div>
                  <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center; background: #FBFBFC; border: 1px solid #F0F1F3; border-radius: 12px; padding: 10px 12px;">
                    <span style="font-size: 11.5px; color: #8A9099; font-weight: 700; white-space: nowrap;">ثبت‌کننده: p.by — p.when</span>
                    <span style="font-size: 11.5px; color: #5A6169; line-height: 1.9; min-width: 0; text-wrap: pretty;">p.note</span>
                  </div>
                </div>
              </div>
              <div style="padding: 13px 18px; font-size: 12px; color: #9AA0A8; line-height: 1.9;">rdManualNote</div>
            </div>
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
              <div style="padding: 15px 18px; border-bottom: 1px solid #F0F1F3; font-size: 14px; font-weight: 800;">تعهدهای در جریان</div>
              <div class="sc-for" list="rdPending" as="d" hint-placeholder-count="2" data-sc="for">
                <div style="padding: 13px 18px; border-bottom: 1px solid #F4F5F7; display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
                  <span style="font-size: 13.5px; font-weight: 800; min-width: 0; flex: 1 1 130px;">d.name</span>
                  <span style="font-size: 12.5px; color: #5A6169; white-space: nowrap;">موعد d.due</span>
                  <span style="font-size: 14px; font-weight: 800; white-space: nowrap; margin-inline-start: auto;">d.amount</span>
                  <span style="">d.state</span>
                  <button onClick="d.onSms" style="height: 32px; padding: 0 11px; border: 1px solid #EDEEF1; border-radius: 9px; background: #fff; color: #23262B; font-size: 11.5px; font-weight: 800; white-space: nowrap; cursor: pointer; font-family: inherit;" style-hover="background:#F5F6F8">✆ پیامک</button>
                </div>
              </div>
              
                <div style="padding: 26px; text-align: center; font-size: 13px; color: #9AA0A8;">تعهد بازی برای این درخواست وجود ندارد.</div>
              
            </div>
          </div>
        

        
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
            <div style="padding: 15px 18px; border-bottom: 1px solid #F0F1F3; font-size: 14px; font-weight: 800;">همه موعدهای این درخواست</div>
            <div class="sc-for" list="rdPending" as="d" hint-placeholder-count="2" data-sc="for">
              <div style="padding: 13px 18px; border-bottom: 1px solid #F4F5F7; display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
                <span style="font-size: 13.5px; font-weight: 800; min-width: 0; flex: 1 1 130px;">d.name</span>
                <span style="font-size: 12.5px; color: #5A6169; white-space: nowrap;">موعد d.due</span>
                <span style="font-size: 14px; font-weight: 800; white-space: nowrap; margin-inline-start: auto;">d.amount</span>
                <span style="">d.state</span>
              </div>
            </div>
            <div class="sc-for" list="rdLate" as="l" hint-placeholder-count="1" data-sc="for">
              <div style="padding: 13px 18px; border-bottom: 1px solid #F4F5F7; background: #FEFAFA; display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
                <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0; flex: 1 1 140px;">
                  <span style="font-size: 13.5px; font-weight: 800;">l.name</span>
                  <a href="l.telHref" style="font-size: 12.5px; font-weight: 700; color: #2660B8; text-decoration: none; direction: ltr; text-align: right;">☎ l.phone</a>
                </div>
                <span style="font-size: 12.5px; color: #8C3236; white-space: nowrap;">موعد l.due — l.days</span>
                <span style="font-size: 14px; font-weight: 800; color: #C43034; white-space: nowrap; margin-inline-start: auto;">l.amount</span>
                <button onClick="l.onProfile" style="height: 38px; padding: 0 13px; border: 1.5px solid #E3E6EA; border-radius: 11px; background: #fff; color: #23262B; font-size: 12px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">پروفایل خیر</button>
                <button onClick="l.onRemind" style="">l.remindLabel</button>
              </div>
            </div>
          </div>
        

        
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
            <div style="padding: 15px 18px; border-bottom: 1px solid #F0F1F3; display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
              <span style="font-size: 14px; font-weight: 800;">مدارک مربوط به این درخواست</span>
              <button style="margin-inline-start: auto; height: 40px; padding: 0 14px; border: 1.5px solid #E3E6EA; border-radius: 12px; background: #fff; color: #23262B; font-size: 12px; font-weight: 800; cursor: pointer; font-family: inherit;">+ بارگذاری مدرک</button>
            </div>
            <div class="sc-for" list="rdDocs" as="d" hint-placeholder-count="4" data-sc="for">
              <div style="padding: 13px 18px; border-bottom: 1px solid #F4F5F7; display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
                <span style="">d.mark</span>
                <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0; flex: 1 1 180px;">
                  <span style="font-size: 13px; font-weight: 700;">d.name</span>
                  <span style="font-size: 11.5px; color: #9AA0A8;">d.meta</span>
                </div>
                <span style="">d.status</span>
                <span style="font-size: 12px; font-weight: 700; color: #F4511E; cursor: pointer; white-space: nowrap;">مشاهده</span>
              </div>
            </div>
          </div>
        

        
          <div style="display: flex; flex-direction: column; gap: 14px;">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 12px;">
              <span style="font-size: 14px; font-weight: 800;">ثبت پیام مدیر برای این درخواست</span>
              <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                <div class="sc-for" list="rdNoteKinds" as="k" hint-placeholder-count="3" data-sc="for">
                  <button onClick="k.onClick" style="">k.label</button>
                </div>
              </div>
              <textarea rows="3" value="rdNoteValue" onChange="onRdNote" placeholder="متن پیام یا یادداشت… (یادداشت داخلی فقط برای پرسنل دیده می‌شود)" style="border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 12px 14px; font-size: 13.5px; line-height: 2.1; resize: vertical; font-family: inherit;"></textarea>
              <button onClick="rdSaveNote" style="">rdSaveNoteLabel</button>
            </div>
            <div class="sc-for" list="rdNotes" as="n" hint-placeholder-count="3" data-sc="for">
              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 16px; padding: 15px 17px; display: flex; flex-direction: column; gap: 8px;">
                <div style="display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
                  <span style="font-size: 13px; font-weight: 800;">n.who</span>
                  <span style="">n.kindLabel</span>
                  <span style="font-size: 11.5px; color: #9AA0A8; margin-inline-start: auto;">n.when</span>
                </div>
                <span style="font-size: 13px; color: #4B5158; line-height: 2.1; text-wrap: pretty;">n.text</span>
              </div>
            </div>
          </div>
        

        
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
            <div class="sc-for" list="rdLogs" as="l" hint-placeholder-count="4" data-sc="for">
              <div style="padding: 14px 18px; border-bottom: 1px solid #F4F5F7; display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
                <span style="font-size: 11.5px; color: #9AA0A8; flex: 0 0 110px; white-space: nowrap;">l.when</span>
                <span style="font-size: 13px; color: #4B5158; line-height: 1.9; min-width: 0; flex: 1 1 200px;">l.what</span>
                <span style="font-size: 11.5px; font-weight: 700; color: #8A9099; white-space: nowrap;">l.who</span>
              </div>
            </div>
          </div>
        
      </div>
    </main>
  </div>

  
    <div style="position: fixed; inset: 0; z-index: 93; display: flex; align-items: center; justify-content: center; padding: 20px;">
      <div onClick="rfClose" style="position: absolute; inset: 0; background: rgba(15,17,20,.62);"></div>
      <div style="position: relative; width: min(600px,100%); max-height: 100%; overflow-y: auto; background: #fff; border-radius: 22px; box-shadow: 0 40px 80px -30px rgba(0,0,0,.6);">
        <div style="padding: 18px 22px; border-bottom: 1px solid #EFF0F2; display: flex; align-items: center; gap: 12px; position: sticky; top: 0; background: #fff; z-index: 2;">
          <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
            <span style="font-size: 11.5px; font-weight: 800; color: #4B45A8;">rfTargetLabel</span>
            <span style="font-size: 17px; font-weight: 800; letter-spacing: -.4px;">ارجاع پرونده به یک مسئول</span>
          </div>
          <div onClick="rfClose" style="margin-inline-start: auto; flex: 0 0 34px; width: 34px; height: 34px; border: 1px solid #EDEEF1; border-radius: 11px; display: flex; align-items: center; justify-content: center; color: #6B7280; cursor: pointer;">✕</div>
        </div>
        <div style="padding: 20px 22px 26px; display: flex; flex-direction: column; gap: 15px;">
          <span style="font-size: 13px; color: #5A6169; line-height: 2.1; text-wrap: pretty;">با ارجاع، این پرونده در «میز کار» فرد انتخاب‌شده ظاهر می‌شود و برای بقیه پرسنل هم مشخص می‌شود که ارجاع شده، به چه کسی، توسط چه کسی و در چه ساعتی.</span>
          <div style="display: flex; flex-direction: column; gap: 9px;">
            <span style="font-size: 12.5px; font-weight: 800; color: #4B5158;">۱ — مسئول این کار (الزامی)</span>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <div class="sc-for" list="rfStaff" as="s" hint-placeholder-count="6" data-sc="for">
                <div onClick="s.onClick" style="">
                  <span style="">s.mark</span>
                  <span style="min-width: 0;">s.label</span>
                </div>
              </div>
            </div>
          </div>
          <div style="display: flex; flex-direction: column; gap: 8px; border-top: 1px solid #F2F3F5; padding-top: 14px;">
            <span style="font-size: 12.5px; font-weight: 800; color: #4B5158;">۲ — اولویت</span>
            <div style="display: flex; gap: 7px; flex-wrap: wrap;">
              <div class="sc-for" list="rfPrOpts" as="p" hint-placeholder-count="3" data-sc="for">
                <button onClick="p.onClick" style="">p.label</button>
              </div>
            </div>
          </div>
          <div style="display: flex; flex-direction: column; gap: 7px;">
            <label style="font-size: 12.5px; font-weight: 800; color: #4B5158;">۳ — مهلت انجام (اختیاری)</label>
            <input type="text" value="rfDueValue" onChange="rfOnDue" placeholder="مثلاً امروز یا ۲ شهریور ۱۴۰۵" style="height: 48px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13.5px; font-family: inherit;" />
          </div>
          <div style="display: flex; flex-direction: column; gap: 7px;">
            <label style="font-size: 12.5px; font-weight: 800; color: #4B5158;">۴ — شرح ارجاع (الزامی — حداقل ۱۵ نویسه)</label>
            <textarea value="rfNoteValue" onChange="rfOnNote" placeholder="چه کاری باید انجام شود و چه نکته‌ای مهم است…" style="min-height: 92px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 11px 13px; font-size: 13px; font-family: inherit; line-height: 2; resize: vertical;"></textarea>
            <span style="">rfNoteHint</span>
          </div>
          <button onClick="rfSubmit" style="">rfSubmitLabel</button>
        </div>
      </div>
    </div>
  

  
    <div style="position: fixed; inset: 0; z-index: 93; display: flex; align-items: center; justify-content: center; padding: 20px;">
      <div onClick="htClose" style="position: absolute; inset: 0; background: rgba(15,17,20,.62);"></div>
      <div style="position: relative; width: min(600px,100%); max-height: 100%; overflow-y: auto; background: #fff; border-radius: 22px; box-shadow: 0 40px 80px -30px rgba(0,0,0,.6);">
        <div style="padding: 18px 22px; border-bottom: 1px solid #EFF0F2; display: flex; align-items: center; gap: 12px; position: sticky; top: 0; background: #fff; z-index: 2;">
          <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
            <span style="font-size: 11.5px; font-weight: 800; color: #C43034;">rdCode — rdName</span>
            <span style="font-size: 17px; font-weight: 800; letter-spacing: -.4px;">متوقف کردن موقت این درخواست</span>
          </div>
          <div onClick="htClose" style="margin-inline-start: auto; flex: 0 0 34px; width: 34px; height: 34px; border: 1px solid #EDEEF1; border-radius: 11px; display: flex; align-items: center; justify-content: center; color: #6B7280; cursor: pointer;">✕</div>
        </div>
        <div style="padding: 20px 22px 26px; display: flex; flex-direction: column; gap: 16px;">
          <span style="font-size: 13px; color: #5A6169; line-height: 2.1; text-wrap: pretty;">با ثبت توقف، پرونده از صف تأمین کنار می‌رود و در فهرست نیازمندان با برچسب «متوقف شده توسط مدیریت» دیده می‌شود. نام شما، زمان، دلیل و توضیح کامل در تاریخچه پرونده ثبت می‌شود.</span>

          <div style="display: flex; flex-direction: column; gap: 9px;">
            <span style="font-size: 13px; font-weight: 800; color: #8E2226;">۱ — دلیل توقف (الزامی، از دلایل تعریف‌شده در تنظیمات)</span>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <div class="sc-for" list="htReasons" as="o" hint-placeholder-count="6" data-sc="for">
                <div onClick="o.onClick" style="">
                  <span style="">o.mark</span>
                  <span style="font-size: 13px; font-weight: 700; min-width: 0;">o.label</span>
                </div>
              </div>
            </div>
            <button onClick="htGoSettings" style="align-self: flex-start; height: 34px; padding: 0 11px; border: 1px solid #EDEEF1; border-radius: 10px; background: #fff; color: #5A6169; font-size: 11.5px; font-weight: 700; cursor: pointer; font-family: inherit; white-space: nowrap;">مدیریت این فهرست در تنظیمات ↗</button>
          </div>

          <div style="display: flex; flex-direction: column; gap: 9px; border-top: 1px solid #F2F3F5; padding-top: 14px;">
            <span style="font-size: 13px; font-weight: 800; color: #4B5158;">۲ — توقف تا چه زمانی؟</span>
            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
              <div class="sc-for" list="htUntilOptions" as="u" hint-placeholder-count="5" data-sc="for">
                <button onClick="u.onClick" style="">u.label</button>
              </div>
            </div>
          </div>

          <div style="display: flex; flex-direction: column; gap: 7px; border-top: 1px solid #F2F3F5; padding-top: 14px;">
            <label style="font-size: 13px; font-weight: 800; color: #4B5158;">۳ — توضیح کامل توقف (الزامی — حداقل ۲۰ نویسه)</label>
            <textarea value="htNoteValue" onChange="htOnNote" placeholder="چه چیزی باعث توقف شد، چه اقدامی لازم است و توقف با چه شرطی رفع می‌شود…" style="min-height: 96px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 11px 13px; font-size: 13px; font-family: inherit; line-height: 2; resize: vertical; background: #fff;"></textarea>
            <span style="">htNoteHint</span>
          </div>

          <label style="display: flex; gap: 10px; align-items: flex-start; background: #FEF5F5; border: 1px solid #F0C9C9; border-radius: 13px; padding: 13px 15px; cursor: pointer;">
            <input type="checkbox" checked="htConfirm" onChange="htToggleConfirm" style="margin-top: 4px;" />
            <span style="font-size: 12px; color: #8E2226; line-height: 2;">تأیید می‌کنم توقف این درخواست به نام من ثبت و برای کاربر و پرسنل قابل مشاهده می‌شود.</span>
          </label>

          <button onClick="htSubmit" style="">htSubmitLabel</button>
        </div>
      </div>
    </div>
  

  
    <div style="position: fixed; inset: 0; z-index: 93; display: flex; align-items: center; justify-content: center; padding: 20px;">
      <div onClick="mpClose" style="position: absolute; inset: 0; background: rgba(15,17,20,.62);"></div>
      <div style="position: relative; width: min(640px,100%); max-height: 100%; overflow-y: auto; background: #fff; border-radius: 22px; box-shadow: 0 40px 80px -30px rgba(0,0,0,.6);">
        <div style="padding: 18px 22px; border-bottom: 1px solid #EFF0F2; display: flex; align-items: center; gap: 12px; position: sticky; top: 0; background: #fff; z-index: 2;">
          <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
            <span style="font-size: 11.5px; font-weight: 800; color: #12805A;">rdCode — rdName</span>
            <span style="font-size: 17px; font-weight: 800; letter-spacing: -.4px;">ثبت پرداخت دستی</span>
          </div>
          <div onClick="mpClose" style="margin-inline-start: auto; flex: 0 0 34px; width: 34px; height: 34px; border: 1px solid #EDEEF1; border-radius: 11px; display: flex; align-items: center; justify-content: center; color: #6B7280; cursor: pointer;">✕</div>
        </div>
        <div style="padding: 20px 22px 26px; display: flex; flex-direction: column; gap: 15px;">
          <span style="font-size: 13px; color: #5A6169; line-height: 2.1;">پرداخت‌هایی که بیرون از درگاه انجام شده‌اند (کارت به کارت، نقدی، چک) را اینجا ثبت کنید. همه فیلدهای ستاره‌دار الزامی است.</span>

          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,220px),1fr)); gap: 13px;">
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 800; color: #4B5158;">نام پرداخت‌کننده ★</label>
              <input type="text" value="mpPayer" onChange="onMpPayer" placeholder="نام خیر یا عنوان سازمان" style="height: 48px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13.5px; font-family: inherit;" />
            </div>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 800; color: #4B5158;">مبلغ پرداخت (تومان) ★</label>
              <input type="text" value="mpAmountValue" onChange="onMpAmount" placeholder="مثلاً 5000000" style="height: 48px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13.5px; font-family: inherit; direction: ltr; text-align: right;" />
              <span style="font-size: 11.5px; color: #8A9099; font-weight: 700;">mpAmountHint</span>
            </div>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 800; color: #4B5158;">تاریخ پرداخت ★</label>
              <input type="text" value="mpDate" onChange="onMpDate" placeholder="مثلاً ۲۸ مرداد ۱۴۰۵" style="height: 48px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13.5px; font-family: inherit;" />
            </div>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 800; color: #4B5158;">کد پیگیری یا شماره رسید</label>
              <input type="text" value="mpRef" onChange="onMpRef" placeholder="اختیاری" style="height: 48px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13.5px; font-family: inherit; direction: ltr; text-align: right;" />
            </div>
          </div>

          <div style="display: flex; flex-direction: column; gap: 8px;">
            <span style="font-size: 12.5px; font-weight: 800; color: #4B5158;">روش پرداخت ★</span>
            <div style="display: flex; gap: 7px; flex-wrap: wrap;">
              <div class="sc-for" list="mpWays" as="w" hint-placeholder-count="6" data-sc="for">
                <button onClick="w.onClick" style="">w.label</button>
              </div>
            </div>
          </div>

          <div style="display: flex; flex-direction: column; gap: 7px;">
            <label style="font-size: 12.5px; font-weight: 800; color: #4B5158;">توضیح پرداخت</label>
            <textarea value="mpNote" onChange="onMpNote" placeholder="مثلاً: مبلغ نقدی در دفتر تحویل و به حساب مؤسسه واریز شد." style="min-height: 78px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 11px 13px; font-size: 13px; font-family: inherit; line-height: 2; resize: vertical;"></textarea>
          </div>

          <div style="display: flex; flex-direction: column; gap: 9px; background: #FBFBFC; border: 1.5px dashed #DDE0E4; border-radius: 14px; padding: 15px;">
            <span style="font-size: 12.5px; font-weight: 800; color: #4B5158;">پیوست تصویر رسید (اختیاری)</span>
            <input type="file" accept="image/*,application/pdf" onChange="onMpReceipt" style="font-size: 12.5px; font-family: inherit;" />
            
              <span style="font-size: 12px; font-weight: 800; color: #12805A;">✓ فایل انتخاب شد: mpReceiptName</span>
            
          </div>

          <label style="display: flex; gap: 10px; align-items: flex-start; background: #F7FBF9; border: 1px solid #DFF0E7; border-radius: 13px; padding: 13px 15px; cursor: pointer;">
            <input type="checkbox" checked="mpConfirm" onChange="mpToggleConfirm" style="margin-top: 4px;" />
            <span style="font-size: 12px; color: #12805A; line-height: 2;">صحت مبلغ و اطلاعات این پرداخت را تأیید می‌کنم. mpByNote</span>
          </label>

          <button onClick="mpSubmit" style="">mpSubmitLabel</button>
        </div>
      </div>
    </div>
  

  
    <div style="position: fixed; inset: 0; z-index: 92; display: flex; align-items: center; justify-content: center; padding: 20px;">
      <div onClick="rdCancelClose" style="position: absolute; inset: 0; background: rgba(15,17,20,.62);"></div>
      <div style="position: relative; width: min(540px,100%); max-height: 100%; overflow-y: auto; background: #fff; border-radius: 22px;">
        <div style="padding: 18px 22px; border-bottom: 1px solid #EFF0F2; display: flex; align-items: center; gap: 12px;">
          <span style="font-size: 17px; font-weight: 800;">اتمام و بستن پرونده</span>
          <div onClick="rdCancelClose" style="margin-inline-start: auto; flex: 0 0 34px; width: 34px; height: 34px; border: 1px solid #EDEEF1; border-radius: 11px; display: flex; align-items: center; justify-content: center; color: #6B7280; cursor: pointer;">✕</div>
        </div>
        <div style="padding: 20px 22px 26px; display: flex; flex-direction: column; gap: 15px;">
          <div style="background: #FFF6F2; border: 1px solid #F7CDBB; border-radius: 14px; padding: 14px; font-size: 12.5px; color: #8A3A1C; line-height: 2.1;">rdCloseWarn</div>
          <div style="display: flex; flex-direction: column; gap: 9px;">
            <span style="font-size: 12.5px; font-weight: 700; color: #4B5158;">دلیل اتمام پرونده</span>
            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
              <div class="sc-for" list="rdCloseReasons" as="r" hint-placeholder-count="5" data-sc="for">
                <button onClick="r.onClick" style="">r.label</button>
              </div>
            </div>
          </div>
          <textarea rows="3" placeholder="صورت‌جلسه یا توضیح تحویل (در تاریخچه پرونده ثبت می‌شود)" style="border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 12px 14px; font-size: 13px; line-height: 2.1; resize: vertical; font-family: inherit;"></textarea>
          <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <button onClick="rdDoClose" style="flex: 1 1 190px; height: 54px; border: 0; border-radius: 14px; background: #12805A; color: #fff; font-size: 15px; font-weight: 800; cursor: pointer; font-family: inherit;">تأیید و بستن پرونده</button>
            <button onClick="rdCancelClose" style="height: 54px; padding: 0 18px; border: 1.5px solid #E3E6EA; border-radius: 14px; background: #fff; color: #5A6169; font-size: 13.5px; font-weight: 700; cursor: pointer; font-family: inherit;">انصراف</button>
          </div>
        </div>
      </div>
    </div>
</div>