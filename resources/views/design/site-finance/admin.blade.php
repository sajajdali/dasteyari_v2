<div class="dy-design-root">
<div style="display: flex; flex-direction: column; gap: 18px;">
          <div style="background: #15181D; color: #fff; border-radius: 22px; padding: clamp(20px,3vw,30px); display: flex; flex-direction: column; gap: 14px;">
            <span style="font-size: 12.5px; font-weight: 800; color: #FF8A5C;">هزینه‌های اداری</span>
            <h2 style="margin: 0; font-size: clamp(19px,2.8vw,27px); font-weight: 800; letter-spacing: -.6px; line-height: 1.6;">از کمک شما به پرونده‌ها، حتی یک ریال صرف اداره مجمع نمی‌شود</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,280px),1fr)); gap: clamp(16px,3vw,30px);">
              <p style="margin: 0; font-size: 14px; color: rgba(255,255,255,.72); line-height: 2.2; text-wrap: pretty;">بازدید میدانی، راستی‌آزمایی مدارک، پیگیری تا لحظه تحویل و نگهداری این سامانه هزینه دارد. این هزینه‌ها از صندوقی مستقل تأمین می‌شود که فقط از سه منبع پر می‌شود: حامیان سازمانی، وقف اختصاصی، و کمک داوطلبانه خیرینی که جداگانه به این صندوق کمک می‌کنند.</p>
              <p style="margin: 0; font-size: 14px; color: rgba(255,255,255,.72); line-height: 2.2; text-wrap: pretty;">اگر این صندوق کم بیاورد، نتیجه‌اش کاهش سرعت و دقت بررسی پرونده‌هاست — نه برداشت از سهم نیازمندان. به همین دلیل وضعیت این صندوق را هر ماه عمومی منتشر می‌کنیم.</p>
            </div>
            <div style="display: flex; gap: 10px; flex-wrap: wrap; padding-top: 4px;">
              <a href="پنل خیرین دست یاری.dc.html" style="height: 50px; padding: 0 20px; border-radius: 14px; background: #F4511E; color: #fff; display: flex; align-items: center; font-size: 14px; font-weight: 800;">حمایت از صندوق اداره مجمع</a>
            </div>
          </div>

          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,190px),1fr)); gap: 12px;">
            <div class="sc-for" list="adminCards" as="c" hint-placeholder-count="4" data-sc="for">
              <div style="">
                <span style="font-size: 11.5px; color: #8A9099;">c.label</span>
                <span style="">c.value</span>
                <span style="font-size: 11.5px; color: #9AA0A8;">c.note</span>
              </div>
            </div>
          </div>

          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,320px),1fr)); gap: 16px; align-items: start;">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 20px; padding: 20px; display: flex; flex-direction: column; gap: 14px;">
              <div style="display: flex; flex-direction: column; gap: 4px;">
                <span style="font-size: 16px; font-weight: 800;">این هزینه‌ها دقیقاً چیست؟</span>
                <span style="font-size: 12px; color: #9AA0A8;">سهم هر ردیف از هزینه‌های month</span>
              </div>
              <div class="sc-for" list="adminCosts" as="c" hint-placeholder-count="6" data-sc="for">
                <div style="display: flex; flex-direction: column; gap: 8px; padding: 14px; border: 1px solid #F0F1F3; border-radius: 15px;">
                  <div style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
                    <span style="font-size: 13.5px; font-weight: 800; min-width: 0;">c.title</span>
                    <span style="margin-inline-start: auto; font-size: 13px; font-weight: 800; color: #D8420F; white-space: nowrap;">c.amount — c.share</span>
                  </div>
                  <span style="font-size: 12px; color: #6B7280; line-height: 2;">c.note</span>
                  <div style="height: 7px; background: #F2F3F5; border-radius: 5px; overflow: hidden;"><span style=""></span></div>
                </div>
              </div>
            </div>

            <div style="display: flex; flex-direction: column; gap: 16px;">
              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 20px; overflow: hidden;">
                <div style="padding: 16px 20px; border-bottom: 1px solid #F0F1F3; display: flex; flex-direction: column; gap: 3px;">
                  <span style="font-size: 16px; font-weight: 800;">آخرین برداشت‌های ثبت‌شده</span>
                  <span style="font-size: 12px; color: #9AA0A8;">هر برداشت با فاکتور و نام تأییدکننده ثبت می‌شود</span>
                </div>
                <div class="sc-for" list="adminLedger" as="l" hint-placeholder-count="5" data-sc="for">
                  <div style="">
                    <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0; flex: 1 1 190px;">
                      <span style="font-size: 13px; font-weight: 800;">l.title</span>
                      <span style="font-size: 11px; color: #9AA0A8;">l.date — مستند: l.doc — تأیید: l.by</span>
                    </div>
                    <span style="font-size: 13px; font-weight: 800; color: #C43034; white-space: nowrap;">l.amount</span>
                  </div>
                </div>
              </div>
              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 20px; padding: 20px; display: flex; flex-direction: column; gap: 12px;">
                <span style="font-size: 16px; font-weight: 800;">قواعدی که خودمان را به آن بسته‌ایم</span>
                <div class="sc-for" list="adminRules" as="r" hint-placeholder-count="4" data-sc="for">
                  <div style="display: flex; gap: 11px; align-items: flex-start; background: #FAFAFB; border: 1px solid #EFF0F2; border-radius: 14px; padding: 13px 14px;">
                    <span style="color: #D8420F; font-weight: 800;">◆</span>
                    <span style="font-size: 12.5px; color: #4B5158; line-height: 2.1;">r</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
</div>