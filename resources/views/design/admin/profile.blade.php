<div class="dy-design-root">
<div style="display: grid; grid-template-columns: 262px minmax(0,1fr); min-height: 100vh;">
    @include('design.admin.sidebar')
    <main style="display: flex; flex-direction: column; min-width: 0;">
      <header style="min-height: 74px; background: #fff; border-bottom: 1px solid #EAECEF; display: flex; align-items: center; flex-wrap: wrap; gap: 16px; padding: 12px 26px; position: sticky; top: 0; z-index: 5;">
        <div onClick="goList" style="width: 38px; height: 38px; border: 1px solid #EDEEF1; border-radius: 11px; display: flex; align-items: center; justify-content: center; color: #5A6169; cursor: pointer;" style-hover="background:#F5F6F8">→</div>
        <div style="display: flex; flex-direction: column; gap: 2px;">
          <div style="font-size: 17px; font-weight: 800; letter-spacing: -.3px;">pName</div>
          <div style="font-size: 12px; color: #9AA0A8;">pCode — pCity — عضو از تیر ۱۴۰۵</div>
        </div>
        <div style="margin-inline-start: auto; display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
          <button style="height: 42px; padding: 0 14px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #23262B; font-size: 13px; font-weight: 700; cursor: pointer;" style-hover="background:#F5F6F8">☎ تماس</button>
          <button onClick="pSms" style="height: 42px; padding: 0 14px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #23262B; font-size: 13px; font-weight: 700; cursor: pointer; font-family: inherit;" style-hover="background:#F5F6F8">✆ ارسال پیامک</button>
          <button style="height: 42px; padding: 0 14px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #23262B; font-size: 13px; font-weight: 700; cursor: pointer;" style-hover="background:#F5F6F8">ویرایش پرونده</button>
          <button style="height: 42px; padding: 0 16px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13px; font-weight: 700; cursor: pointer;" style-hover="background:#DE4514">+ درخواست جدید</button>
        </div>
      </header>

      <div style="padding: 22px 26px 40px; display: flex; flex-direction: column; gap: 18px;">
        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px 20px; display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
          <span style="font-size: 16px; color: #4B45A8;">◉</span>
          <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0; flex: 1 1 220px;">
            <span style="font-size: 14.5px; font-weight: 800;">پیگیران این پرونده</span>
            <span style="font-size: 12px; color: #8A9099; line-height: 1.9;">pKeepersNote</span>
          </div>
          <div style="display: flex; gap: 7px; flex-wrap: wrap;">
            <div class="sc-for" list="pKeepers" as="k" hint-placeholder-count="1" data-sc="for">
              <div style="background: #F5F4FF; border: 1px solid #D5D2F5; border-radius: 12px; padding: 9px 12px; display: flex; flex-direction: column; gap: 3px;">
                <span style="font-size: 12.5px; font-weight: 800; color: #3B3690;">k.name — k.role</span>
                <span style="font-size: 10.5px; color: #8A85C8;">k.line</span>
              </div>
            </div>
          </div>
          <button onClick="pOpenKeepers" style="height: 42px; padding: 0 15px; border: 1.5px solid #D5D2F5; border-radius: 12px; background: #fff; color: #4B45A8; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">مدیریت پیگیران</button>
        </div>
        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; gap: 20px; flex-wrap: wrap; align-items: center;">
          <div style="flex: 0 0 64px; width: 64px; height: 64px; border-radius: 20px; background: #FEF1EC; color: #D8420F; display: flex; align-items: center; justify-content: center; font-size: 18px; font-weight: 800;">pInitials</div>
          <div style="display: flex; flex-direction: column; gap: 7px; min-width: 0; flex: 1 1 220px;">
            <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
              <span style="font-size: 16px; font-weight: 800;">pName</span>
              <span style="font-size: 11.5px; font-weight: 700; background: #FEF1EC; color: #D8420F; padding: 4px 10px; border-radius: 20px;">اولویت A</span>
              <span style="font-size: 11.5px; font-weight: 700; background: #EAF7F1; color: #12805A; padding: 4px 10px; border-radius: 20px;">منتشر شده</span>
              <span style="font-size: 11.5px; font-weight: 700; background: #FFF4E5; color: #B26A00; padding: 4px 10px; border-radius: 20px;">۱ مدرک ناقص</span>
            </div>
            <div style="font-size: 12.5px; color: #787F88; line-height: 1.9;">۰۹۱۲۳۴۵۶۷۸۹ — سرپرست خانوار، ۳ نفر تحت تکفل — معرف: مددکار منطقه ۴ قم</div>
          </div>
          <div style="display: flex; gap: 26px; flex-wrap: wrap; margin-inline-start: auto;">
            <div style="display: flex; flex-direction: column; gap: 4px;">
              <span style="font-size: 11.5px; color: #9AA0A8;">درخواست‌ها</span>
              <span style="font-size: 19px; font-weight: 800;">۴</span>
            </div>
            <div style="display: flex; flex-direction: column; gap: 4px;">
              <span style="font-size: 11.5px; color: #9AA0A8;">در حال تامین</span>
              <span style="font-size: 19px; font-weight: 800; color: #B26A00;">۲</span>
            </div>
            <div style="display: flex; flex-direction: column; gap: 4px;">
              <span style="font-size: 11.5px; color: #9AA0A8;">تکمیل‌شده</span>
              <span style="font-size: 19px; font-weight: 800; color: #12805A;">۱</span>
            </div>
            <div style="display: flex; flex-direction: column; gap: 4px;">
              <span style="font-size: 11.5px; color: #9AA0A8;">جمع دریافتی</span>
              <span style="font-size: 19px; font-weight: 800;">۱۹۹ م</span>
            </div>
            <div style="display: flex; flex-direction: column; gap: 4px;">
              <span style="font-size: 11.5px; color: #9AA0A8;">مانده کل</span>
              <span style="font-size: 19px; font-weight: 800; color: #C43034;">۱۰۱ م</span>
            </div>
          </div>
        </div>

        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
          <div class="sc-for" list="profileTabs" as="t" hint-placeholder-count="5" data-sc="for">
            <div onClick="t.onClick" style="">t.label</div>
          </div>
        </div>

        
          <div style="display: flex; flex-direction: column; gap: 16px;">
            <div class="sc-for" list="requests" as="r" hint-placeholder-count="4" data-sc="for">
              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
                <div style="padding: 18px 20px; display: flex; gap: 16px; flex-wrap: wrap; align-items: center; border-bottom: 1px solid #F0F1F3;">
                  <div style="display: flex; flex-direction: column; gap: 6px; min-width: 0; flex: 1 1 240px;">
                    <div style="display: flex; gap: 9px; align-items: center; flex-wrap: wrap;">
                      <span style="font-size: 15px; font-weight: 800;">r.title</span>
                      <span style="">r.status</span>
                    </div>
                    <div style="font-size: 11.5px; color: #9AA0A8;">r.type — r.plan — بازشده r.opened — مهلت r.deadline</div>
                  </div>
                  <div style="display: flex; gap: 22px; flex-wrap: wrap;">
                    <div style="display: flex; flex-direction: column; gap: 4px;">
                      <span style="font-size: 11.5px; color: #9AA0A8;">مبلغ کل</span>
                      <span style="font-size: 14px; font-weight: 800;">r.total</span>
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 4px;">
                      <span style="font-size: 11.5px; color: #9AA0A8;">پرداخت‌شده</span>
                      <span style="font-size: 14px; font-weight: 800; color: #12805A;">r.paid</span>
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 4px;">
                      <span style="font-size: 11.5px; color: #9AA0A8;">مانده</span>
                      <span style="font-size: 14px; font-weight: 800; color: #C43034;">r.left</span>
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 4px;">
                      <span style="font-size: 11.5px; color: #9AA0A8;">موعد بعدی</span>
                      <span style="font-size: 14px; font-weight: 800;">r.next</span>
                    </div>
                  </div>
                </div>
                <div style="padding: 16px 20px; display: flex; gap: 16px; flex-wrap: wrap; align-items: center;">
                  <div style="flex: 1 1 260px; min-width: 0; display: flex; flex-direction: column; gap: 7px;">
                    <div style="height: 8px; background: #F2F3F5; border-radius: 6px; overflow: hidden;"><span style=""></span></div>
                    <div style="display: flex; justify-content: space-between; font-size: 11.5px; color: #9AA0A8;">
                      <span>r.pctLabel تامین شده</span><span>r.donorsCount خیر متعهد</span>
                    </div>
                  </div>
                  <div style="display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
                    <button onClick="r.onOpenDetail" style="height: 42px; padding: 0 16px; border: 0; border-radius: 12px; background: #23262B; color: #fff; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">صفحه کامل این درخواست →</button>
                    <div onClick="r.toggle" style="font-size: 12.5px; font-weight: 700; color: #F4511E; cursor: pointer;">r.toggleLabel</div>
                  </div>
                </div>
                
                  <div style="border-top: 1px solid #F0F1F3; background: #FBFBFC;">
                    <div style="display: flex; align-items: center; gap: 14px; padding: 11px 20px; font-size: 11.5px; color: #9AA0A8; font-weight: 700; border-bottom: 1px solid #F0F1F3;">
                      <span style="flex: 1 1 150px; min-width: 0;">خیر</span>
                      <span style="flex: 0 0 130px;">مبلغ تعهد</span>
                      <span style="flex: 0 0 100px;">موعد</span>
                      <span style="flex: 0 0 120px;">وضعیت</span>
                      <span style="flex: 0 0 190px;"></span>
                    </div>
                    <div class="sc-for" list="r.donors" as="d" hint-placeholder-count="4" data-sc="for">
                      <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 14px; padding: 13px 20px; border-bottom: 1px solid #F1F2F4;">
                        <span style="flex: 1 1 150px; min-width: 0; font-size: 13.5px; font-weight: 700;">d.name</span>
                        <span style="flex: 0 0 130px; font-size: 13px; font-weight: 800;">d.amount</span>
                        <span style="flex: 0 0 100px; font-size: 12.5px; color: #5A6169;">d.due</span>
                        <span style="flex: 0 0 120px;"><span style="">d.state</span></span>
                        <div style="flex: 0 0 190px; display: flex; gap: 7px;">
                          <button style="height: 31px; padding: 0 11px; border: 1px solid #EDEEF1; border-radius: 9px; background: #fff; color: #23262B; font-size: 12px; font-weight: 700; cursor: pointer;" style-hover="background:#F5F6F8">☎</button>
                          <button style="height: 31px; padding: 0 11px; border: 1px solid #EDEEF1; border-radius: 9px; background: #fff; color: #23262B; font-size: 12px; font-weight: 700; cursor: pointer;" style-hover="background:#F5F6F8">✉</button>
                          <button style="height: 31px; padding: 0 11px; border: 0; border-radius: 9px; background: #23262B; color: #fff; font-size: 12px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#000">ثبت پرداخت</button>
                        </div>
                      </div>
                    </div>
                  </div>
                
              </div>
            </div>
          </div>
        

        
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(340px,1fr)); gap: 20px;">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
              <div style="padding: 16px 20px; font-size: 15px; font-weight: 800; border-bottom: 1px solid #F0F1F3;">موعدهای پیش‌رو</div>
              <div class="sc-for" list="dueRowsProfile" as="d" hint-placeholder-count="4" data-sc="for">
                <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 12px; padding: 14px 20px; border-bottom: 1px solid #F4F5F7;">
                  <div style="display: flex; flex-direction: column; gap: 4px; flex: 1 1 140px; min-width: 0;">
                    <span style="font-size: 13.5px; font-weight: 700;">d.who</span>
                    <span style="font-size: 11.5px; color: #9AA0A8;">d.req</span>
                  </div>
                  <span style="font-size: 12.5px; color: #5A6169; flex: 0 0 100px;">d.due</span>
                  <span style="font-size: 13px; font-weight: 800; flex: 0 0 110px;">d.amount</span>
                  <span style="">d.state</span>
                </div>
              </div>
            </div>
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
              <div style="padding: 16px 20px; font-size: 15px; font-weight: 800; border-bottom: 1px solid #F0F1F3;">پرداخت‌های انجام‌شده</div>
              <div class="sc-for" list="payments" as="p" hint-placeholder-count="5" data-sc="for">
                <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 12px; padding: 14px 20px; border-bottom: 1px solid #F4F5F7;">
                  <div style="display: flex; flex-direction: column; gap: 4px; flex: 1 1 150px; min-width: 0;">
                    <span style="font-size: 13.5px; font-weight: 700;">p.donor</span>
                    <span style="font-size: 11.5px; color: #9AA0A8;">p.req — p.way — کد p.ref</span>
                  </div>
                  <span style="font-size: 12px; color: #5A6169; flex: 0 0 110px;">p.date</span>
                  <span style="font-size: 13px; font-weight: 800; color: #12805A;">p.amount</span>
                </div>
              </div>
            </div>
          </div>
        

        
          <div style="display: flex; flex-direction: column; gap: 14px;">
            <div class="sc-for" list="messages" as="m" hint-placeholder-count="4" data-sc="for">
              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px 20px; display: flex; gap: 14px; flex-wrap: wrap;">
                <div style="flex: 0 0 40px; width: 40px; height: 40px; border-radius: 50%; background: #F5F6F8; color: #5A6169; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 800;">◍</div>
                <div style="display: flex; flex-direction: column; gap: 8px; flex: 1 1 260px; min-width: 0;">
                  <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                    <span style="font-size: 13.5px; font-weight: 800;">m.name</span>
                    <span style="font-size: 11.5px; color: #9AA0A8;">m.when</span>
                    <span style="font-size: 11.5px; font-weight: 700; background: #EAF7F1; color: #12805A; padding: 3px 9px; border-radius: 20px;">m.amount</span>
                  </div>
                  <div style="font-size: 13px; color: #3A4048; line-height: 2; text-wrap: pretty;">m.text</div>
                  <div style="display: flex; gap: 9px; flex-wrap: wrap;">
                    <button style="height: 32px; padding: 0 12px; border: 1px solid #EDEEF1; border-radius: 9px; background: #fff; color: #23262B; font-size: 12px; font-weight: 700; cursor: pointer;" style-hover="background:#F5F6F8">پاسخ</button>
                    <button style="height: 32px; padding: 0 12px; border: 1px solid #EDEEF1; border-radius: 9px; background: #fff; color: #5A6169; font-size: 12px; font-weight: 700; cursor: pointer;" style-hover="background:#F5F6F8">ارجاع به پشتیبانی</button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        

        
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
            <div style="padding: 16px 20px; font-size: 15px; font-weight: 800; border-bottom: 1px solid #F0F1F3;">مدارک پرونده</div>
            <div class="sc-for" list="docs" as="d" hint-placeholder-count="4" data-sc="for">
              <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 12px; padding: 14px 20px; border-bottom: 1px solid #F4F5F7;">
                <span style="">d.mark</span>
                <div style="display: flex; flex-direction: column; gap: 4px; flex: 1 1 200px; min-width: 0;">
                  <span style="font-size: 13.5px; font-weight: 700;">d.name</span>
                  <span style="font-size: 11.5px; color: #9AA0A8;">d.meta</span>
                </div>
                <div style="display: flex; gap: 8px;">
                  <button style="height: 32px; padding: 0 12px; border: 1px solid #EDEEF1; border-radius: 9px; background: #fff; color: #23262B; font-size: 12px; font-weight: 700; cursor: pointer;" style-hover="background:#F5F6F8">مشاهده</button>
                  <button style="height: 32px; padding: 0 12px; border: 1px solid #EDEEF1; border-radius: 9px; background: #fff; color: #5A6169; font-size: 12px; font-weight: 700; cursor: pointer;" style-hover="background:#F5F6F8">جایگزینی</button>
                </div>
              </div>
            </div>
          </div>
        

        
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 16px;">
            <div style="font-size: 15px; font-weight: 800;">تاریخچه فعالیت</div>
            <div class="sc-for" list="logs" as="l" hint-placeholder-count="4" data-sc="for">
              <div style="display: flex; gap: 14px; align-items: flex-start;">
                <span style="flex: 0 0 9px; width: 9px; height: 9px; border-radius: 50%; background: #F4511E; margin-top: 6px;"></span>
                <div style="display: flex; flex-direction: column; gap: 4px;">
                  <span style="font-size: 13px; color: #3A4048; line-height: 1.8;">l.what</span>
                  <span style="font-size: 11.5px; color: #9AA0A8;">l.when — l.who</span>
                </div>
              </div>
            </div>
          </div>
        
      </div>
    </main>
  </div>
</div>