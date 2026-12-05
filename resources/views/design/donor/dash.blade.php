<div class="dy-design-root">
<div style="background: #fff; border: 1.5px solid #F0D5C8; border-radius: 22px; padding: 22px; display: flex; flex-direction: column; gap: 16px;">
        <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
          <span style="flex: 0 0 38px; width: 38px; height: 38px; border-radius: 12px; background: #FEF1EC; color: #D8420F; display: flex; align-items: center; justify-content: center; font-size: 17px;">♡</span>
          <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
            <span style="font-size: 17px; font-weight: 800; letter-spacing: -.3px; text-wrap: pretty;">بیشتر دوست دارید در کدام پرونده‌ها مشارکت داشته باشید؟</span>
            <span style="font-size: 12.5px; color: #8A9099; line-height: 1.9;">یکی یا چند دسته را انتخاب کنید؛ پرونده‌های تازه همین دسته‌ها زودتر به شما اطلاع داده می‌شود.</span>
          </div>
          <span style="margin-inline-start: auto; font-size: 11.5px; font-weight: 700; background: #F5F6F8; color: #5A6169; padding: 6px 12px; border-radius: 20px; white-space: nowrap;">intCount</span>
        </div>
        <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,230px),1fr)); gap: 10px;">
          <div class="sc-for" list="intChips" as="g" hint-placeholder-count="7" data-sc="for">
            <div onClick="g.onClick" style="">
              <span style="">g.icon</span>
              <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
                <span style="">g.label</span>
                <span style="font-size: 11.5px; color: #9AA0A8; line-height: 1.85; text-wrap: pretty;">g.desc</span>
              </div>
            </div>
          </div>
        </div>
        <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
          <button onClick="intOnSave" style="">intSaveLabel</button>
          <span style="font-size: 11.5px; color: #9AA0A8; line-height: 1.9;">هر زمان می‌توانید این انتخاب را تغییر دهید.</span>
        </div>
      </div>
    

    
      <div style="background: #F7FBF9; border: 1.5px solid #BFE3D0; border-radius: 20px; padding: 18px 20px; display: flex; gap: 14px; flex-wrap: wrap; align-items: center;">
        <div style="display: flex; flex-direction: column; gap: 6px; min-width: 0; flex: 1 1 260px;">
          <span style="font-size: 13.5px; font-weight: 800; color: #0F6B4C;">پرونده‌های مورد علاقه شما</span>
          <div style="display: flex; gap: 7px; flex-wrap: wrap;">
            <div class="sc-for" list="intPickedChips" as="p" hint-placeholder-count="2" data-sc="for">
              <span style="display: flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 700; background: #fff; border: 1px solid #C9E9DA; color: #0F6B4C; padding: 7px 11px; border-radius: 20px; white-space: nowrap;">p.icon p.label</span>
            </div>
          </div>
        </div>
        <button onClick="intOnEdit" style="margin-inline-start: auto; height: 42px; padding: 0 15px; border: 1px solid #C9E9DA; border-radius: 12px; background: #fff; color: #0F6B4C; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;" style-hover="background:#EAF7F1">تغییر انتخاب</button>
      </div>
    

    
      <div style="background: #fff; border: 2px solid #E5484D; border-radius: 22px; overflow: hidden; box-shadow: 0 18px 40px -26px rgba(229,72,77,.65);">
        <div style="background: #E5484D; color: #fff; padding: 16px 22px; display: flex; align-items: center; gap: 14px; flex-wrap: wrap;">
          <span style="font-size: 19px;">⚑</span>
          <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
            <span style="font-size: 16.5px; font-weight: 800; letter-spacing: -.3px;">پرداخت‌هایی که از موعد گذشته‌اند</span>
            <span style="font-size: 12.5px; color: rgba(255,255,255,.85);">overdueCount تعهد شما پرداخت نشده — مجموع overdueSum تومان</span>
          </div>
          <button style="margin-inline-start: auto; height: 42px; padding: 0 18px; border: 0; border-radius: 12px; background: #fff; color: #C43034; font-size: 13.5px; font-weight: 800; white-space: nowrap; cursor: pointer;">پرداخت همه معوقات</button>
        </div>
        <div class="sc-for" list="overdueItems" as="o" hint-placeholder-count="2" data-sc="for">
          <div style="padding: 20px 22px; border-bottom: 1px solid #F4F5F7; display: flex; gap: 18px; flex-wrap: wrap; align-items: center;">
            <div style="display: flex; flex-direction: column; gap: 8px; min-width: 0; flex: 1 1 320px;">
              <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                <span style="font-size: 18px; font-weight: 800; color: #C43034; letter-spacing: -.3px;">o.headline</span>
                <span style="font-size: 11.5px; font-weight: 700; background: #FDECEC; color: #C43034; padding: 4px 10px; border-radius: 20px;">o.late</span>
              </div>
              <div style="font-size: 14px; color: #3A4048; line-height: 2.1; text-wrap: pretty;">o.line</div>
              <div style="font-size: 11.5px; color: #9AA0A8;">o.need — o.date</div>
            </div>
            <div style="display: flex; flex-direction: column; gap: 4px; flex: 0 0 130px;">
              <span style="font-size: 20px; font-weight: 800;">o.amount</span>
              <span style="font-size: 11px; color: #9AA0A8;">تومان</span>
            </div>
            <div style="margin-inline-start: auto; display: flex; gap: 9px; flex-wrap: wrap;">
              <button style="height: 44px; padding: 0 20px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 14px; font-weight: 800; white-space: nowrap; cursor: pointer;" style-hover="background:#DE4514">پرداخت فوری</button>
            </div>
          </div>
        </div>
      </div>
    

    <div style="background: #1B1E23; border-radius: 22px; padding: 26px; color: #fff; display: flex; gap: 24px; flex-wrap: wrap; align-items: center; position: relative; overflow: hidden;">
      <div style="position: absolute; inset: auto -100px -140px auto; width: 400px; height: 400px; border-radius: 50%; background: radial-gradient(circle at 30% 30%,rgba(244,81,30,.5),rgba(244,81,30,0) 65%);"></div>
      <div style="position: relative; display: flex; flex-direction: column; gap: 12px; min-width: 0; flex: 1 1 320px;">
        <span style="font-size: 12.5px; color: rgba(255,255,255,.6); font-weight: 700;">نزدیک‌ترین تعهد شما</span>
        <div style="font-size: 24px; font-weight: 800; line-height: 1.6; letter-spacing: -.4px; text-wrap: pretty;">hero.headline</div>
        <div style="font-size: 13px; color: rgba(255,255,255,.65); line-height: 2;">hero.sub</div>
        <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-top: 6px;">
          <button style="height: 46px; padding: 0 20px; border: 0; border-radius: 13px; background: #F4511E; color: #fff; font-size: 14px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#DE4514">پرداخت hero.amount تومان</button>
          <button style="height: 46px; padding: 0 16px; border: 1px solid rgba(255,255,255,.2); border-radius: 13px; background: transparent; color: #fff; font-size: 13.5px; font-weight: 700; white-space: nowrap; cursor: pointer;">جابه‌جایی موعد</button>
        </div>
      </div>
      <div style="position: relative; display: grid; grid-template-columns: repeat(auto-fit,minmax(120px,1fr)); gap: 14px; flex: 1 1 300px;">
        <div style="background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.1); border-radius: 16px; padding: 16px; display: flex; flex-direction: column; gap: 6px;">
          <span style="font-size: 11.5px; color: rgba(255,255,255,.55);">مجموع کمک شما</span>
          <span style="font-size: 20px; font-weight: 800;">stats.total</span>
        </div>
        <div style="background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.1); border-radius: 16px; padding: 16px; display: flex; flex-direction: column; gap: 6px;">
          <span style="font-size: 11.5px; color: rgba(255,255,255,.55);">تعهد این ماه</span>
          <span style="font-size: 20px; font-weight: 800; color: #FFA51F;">stats.month</span>
        </div>
        <div style="background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.1); border-radius: 16px; padding: 16px; display: flex; flex-direction: column; gap: 6px;">
          <span style="font-size: 11.5px; color: rgba(255,255,255,.55);">افراد تحت حمایت</span>
          <span style="font-size: 20px; font-weight: 800;">stats.people</span>
        </div>
        <div style="background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.1); border-radius: 16px; padding: 16px; display: flex; flex-direction: column; gap: 6px;">
          <span style="font-size: 11.5px; color: rgba(255,255,255,.55);">پرداخت به‌موقع</span>
          <span style="font-size: 20px; font-weight: 800; color: #4ED08A;">stats.onTime</span>
        </div>
      </div>
    </div>

    
      <div style="background: #fff; border: 1px solid #F7E2CE; border-radius: 18px; padding: 18px 20px; display: flex; gap: 16px; flex-wrap: wrap; align-items: center;">
        <div style="flex: 0 0 42px; width: 42px; height: 42px; border-radius: 13px; background: #FFF4E5; color: #B26A00; display: flex; align-items: center; justify-content: center; font-size: 17px;">✉</div>
        <div style="display: flex; flex-direction: column; gap: 5px; min-width: 0; flex: 1 1 260px;">
          <div style="display: flex; gap: 9px; align-items: center; flex-wrap: wrap;">
            <span style="font-size: 14px; font-weight: 800;">ticket.subject</span>
            <span style="font-size: 11.5px; font-weight: 700; background: #FFF4E5; color: #B26A00; padding: 4px 10px; border-radius: 20px;">ticket.state</span>
            <span style="font-size: 11.5px; color: #9AA0A8;">ticket.id — ticket.when</span>
          </div>
          <div style="font-size: 12.5px; color: #787F88; line-height: 1.9; text-wrap: pretty;">ticket.preview</div>
        </div>
        <div style="margin-inline-start: auto; display: flex; gap: 9px; flex-wrap: wrap;">
          <button style="height: 40px; padding: 0 15px; border: 0; border-radius: 11px; background: #23262B; color: #fff; font-size: 12.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#000">مشاهده و پاسخ</button>
          <button style="height: 40px; padding: 0 15px; border: 1px solid #EDEEF1; border-radius: 11px; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#F5F6F8">تیکت جدید</button>
        </div>
      </div>
    

    <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
      <div style="padding: 18px 20px; border-bottom: 1px solid #F0F1F3; display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
        <div style="display: flex; flex-direction: column; gap: 3px;">
          <div style="font-size: 15.5px; font-weight: 800;">پیغام‌های مدیریت</div>
          <div style="font-size: 12px; color: #9AA0A8;">پیام‌های تیم دست یاری برای شما</div>
        </div>
        <span style="margin-inline-start: auto; font-size: 12px; color: #F4511E; font-weight: 700; cursor: pointer;">همه پیام‌ها</span>
      </div>
      <div class="sc-for" list="adminMsgs" as="m" hint-placeholder-count="3" data-sc="for">
        <div style="">
          <div style="">m.avatar</div>
          <div style="display: flex; flex-direction: column; gap: 7px; min-width: 0; flex: 1 1 280px;">
            <div style="display: flex; gap: 9px; align-items: center; flex-wrap: wrap;">
              <span style="font-size: 14px; font-weight: 800;">m.title</span>
              
                <span style="font-size: 11px; font-weight: 700; background: #FEF1EC; color: #D8420F; padding: 3px 9px; border-radius: 20px;">سنجاق‌شده</span>
              
            </div>
            <div style="font-size: 13px; color: #3A4048; line-height: 2.1; text-wrap: pretty;">m.text</div>
            <div style="font-size: 11.5px; color: #9AA0A8;">m.from — m.when</div>
          </div>
          <div style="margin-inline-start: auto; display: flex; gap: 9px; flex-wrap: wrap;">
            <button style="height: 38px; padding: 0 14px; border: 1px solid #EDEEF1; border-radius: 11px; background: #fff; color: #23262B; font-size: 12.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#F5F6F8">m.cta</button>
            <button style="height: 38px; padding: 0 13px; border: 1px solid #EDEEF1; border-radius: 11px; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#F5F6F8">پاسخ</button>
          </div>
        </div>
      </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,520px),1fr)); gap: 20px; align-items: start;">

      <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
        <div style="padding: 18px 20px; border-bottom: 1px solid #F0F1F3; display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
          <div style="display: flex; flex-direction: column; gap: 3px;">
            <div style="font-size: 15.5px; font-weight: 800;">به کی و کِی باید کمک کنم</div>
            <div style="font-size: 12px; color: #9AA0A8;">تعهدهای شما به ترتیب نزدیک‌ترین موعد</div>
          </div>
          <span style="margin-inline-start: auto; font-size: 11.5px; background: #FDECEC; color: #C43034; padding: 4px 10px; border-radius: 20px; font-weight: 700;">dueSoonCount مورد تا ۷ روز آینده</span>
        </div>
        <div class="sc-for" list="pledges" as="p" hint-placeholder-count="5" data-sc="for">
          <div style="">
            <div style="">
              <span style="font-size: 15px; font-weight: 800;">p.whenBig</span>
              <span style="font-size: 10.5px; opacity: .8;">p.whenSmall</span>
            </div>
            <div style="display: flex; flex-direction: column; gap: 5px; min-width: 0; flex: 1 1 190px;">
              <span style="font-size: 14px; font-weight: 700;">p.text</span>
              <span style="font-size: 11.5px; color: #9AA0A8;">p.date — p.plan</span>
            </div>
            <div style="display: flex; flex-direction: column; gap: 4px; flex: 0 0 120px;">
              <span style="font-size: 14px; font-weight: 800;">p.amount</span>
              <span style="font-size: 11px; color: #9AA0A8;">تومان</span>
            </div>
            <div style="margin-inline-start: auto; display: flex; gap: 8px; flex-wrap: wrap;">
              <button style="">p.payLabel</button>
              <button style="height: 36px; padding: 0 12px; border: 1px solid #EDEEF1; border-radius: 10px; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#F5F6F8">جزئیات</button>
            </div>
          </div>
        </div>
        <div style="padding: 15px 20px; display: flex; align-items: center; gap: 12px; flex-wrap: wrap; font-size: 12.5px; color: #9AA0A8;">
          <span>جمع تعهد باقی‌مانده تا پایان ماه: <b style="color: #23262B;">monthLeft تومان</b></span>
          <span style="margin-inline-start: auto; color: #F4511E; font-weight: 700; cursor: pointer;">پرداخت یکجای همه ←</span>
        </div>
      </div>

      <div style="display: flex; flex-direction: column; gap: 20px;">
        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
          <div style="padding: 18px 20px; border-bottom: 1px solid #F0F1F3; display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
            <div style="font-size: 15.5px; font-weight: 800;">افرادی که حمایت می‌کنید</div>
            <span style="margin-inline-start: auto; font-size: 12px; color: #F4511E; font-weight: 700; cursor: pointer;">همه</span>
          </div>
          <div class="sc-for" list="supported" as="s" hint-placeholder-count="4" data-sc="for">
            <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 13px; padding: 14px 20px; border-bottom: 1px solid #F4F5F7;" style-hover="background:#FCFCFD">
              <div style="flex: 0 0 40px; width: 40px; height: 40px; border-radius: 13px; background: #F5F6F8; color: #5A6169; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 800;">s.initials</div>
              <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0; flex: 1 1 140px;">
                <span style="font-size: 13.5px; font-weight: 700;">s.name</span>
                <span style="font-size: 11.5px; color: #9AA0A8;">s.type — s.months</span>
              </div>
              <div style="display: flex; flex-direction: column; gap: 5px; flex: 0 0 120px;">
                <div style="height: 5px; background: #F2F3F5; border-radius: 5px; overflow: hidden;"><span style=""></span></div>
                <span style="font-size: 11px; color: #9AA0A8;">s.pct تامین شده</span>
              </div>
              <div style="display: flex; flex-direction: column; gap: 4px; flex: 0 0 100px; align-items: flex-end;">
                <span style="font-size: 13px; font-weight: 800;">s.given</span>
                <span style="font-size: 11px; color: #9AA0A8;">کمک شما</span>
              </div>
            </div>
          </div>
        </div>

        <div onClick="goFund" style="position: relative; overflow: hidden; background: #15181D; border: 1px solid rgba(255,255,255,.08); border-radius: 20px; padding: 22px; display: flex; gap: 18px; flex-wrap: wrap; align-items: center; cursor: pointer; box-shadow: 0 20px 44px -30px rgba(20,22,26,.8);">
          <span style="position: absolute; inset-inline-start: -40px; top: -60px; width: 200px; height: 200px; border-radius: 50%; background: radial-gradient(circle,rgba(244,81,30,.28),transparent 70%); pointer-events: none;"></span>
          <div style="flex: 0 0 52px; width: 52px; height: 52px; border-radius: 16px; background: rgba(244,81,30,.16); border: 1px solid rgba(244,81,30,.3); color: #FF8A5C; display: flex; align-items: center; justify-content: center; font-size: 22px;">⛁</div>
          <div style="display: flex; flex-direction: column; gap: 7px; min-width: 0; flex: 1 1 240px;">
            <div style="display: flex; gap: 9px; align-items: center; flex-wrap: wrap;">
              <span style="font-size: 15.5px; font-weight: 800; color: #fff; letter-spacing: -.3px;">از کمک شما به پرونده‌ها، یک ریال هم برداشت نمی‌شود</span>
              <span style="font-size: 10.5px; font-weight: 800; background: rgba(78,208,138,.14); border: 1px solid rgba(78,208,138,.3); color: #4ED08A; padding: 4px 9px; border-radius: 20px; white-space: nowrap;">۱۰۰٪ به پرونده</span>
            </div>
            <span style="font-size: 12.5px; color: rgba(255,255,255,.62); line-height: 2; text-wrap: pretty;">هزینه‌های اداره مجمع — راستی‌آزمایی، بازدید میدانی و نگهداری سامانه — از صندوقی مستقل تأمین می‌شود. اگر بخواهید، می‌توانید جداگانه از آن حمایت کنید.</span>
          </div>
          <div style="display: flex; flex-direction: column; gap: 8px; align-items: flex-end; min-width: 0;">
            <span style="height: 46px; padding: 0 18px; border-radius: 13px; background: #F4511E; color: #fff; display: flex; align-items: center; gap: 8px; font-size: 13.5px; font-weight: 800; white-space: nowrap;">حمایت از صندوق اداره مجمع <span style="font-size: 15px;">←</span></span>
            <span style="font-size: 11px; color: rgba(255,255,255,.45); white-space: nowrap;">اختیاری — قابل لغو در هر زمان</span>
          </div>
        </div>

        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
          <div style="padding: 18px 20px; border-bottom: 1px solid #F0F1F3; display: flex; flex-direction: column; gap: 3px;">
            <div style="font-size: 15.5px; font-weight: 800;">پیشنهاد برای شما</div>
            <div style="font-size: 12px; color: #9AA0A8;">بر اساس سابقه حمایت و توان ماهانه شما</div>
          </div>
          <div class="sc-for" list="suggestions" as="g" hint-placeholder-count="3" data-sc="for">
            <div style="padding: 16px 20px; border-bottom: 1px solid #F4F5F7; display: flex; flex-direction: column; gap: 11px;">
              <div style="display: flex; align-items: center; gap: 11px; flex-wrap: wrap;">
                <div style="flex: 0 0 38px; width: 38px; height: 38px; border-radius: 12px; background: #FEF1EC; color: #D8420F; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 800;">g.initials</div>
                <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
                  <span style="font-size: 13.5px; font-weight: 700;">g.name</span>
                  <span style="font-size: 11.5px; color: #9AA0A8;">g.type — g.city</span>
                </div>
                <span style="margin-inline-start: auto;">g.tag</span>
              </div>
              <div style="font-size: 12.5px; color: #5A6169; line-height: 1.9; text-wrap: pretty;">g.reason</div>
              <div style="display: flex; flex-direction: column; gap: 6px;">
                <div style="height: 6px; background: #F2F3F5; border-radius: 5px; overflow: hidden;"><span style=""></span></div>
                <div style="display: flex; justify-content: space-between; font-size: 11.5px; color: #9AA0A8;">
                  <span>g.raised از g.need</span>
                  <span>مانده g.left</span>
                </div>
              </div>
              <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                <button style="height: 36px; padding: 0 14px; border: 0; border-radius: 10px; background: #F4511E; color: #fff; font-size: 12.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#DE4514">g.cta</button>
                <button style="height: 36px; padding: 0 12px; border: 1px solid #EDEEF1; border-radius: 10px; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#F5F6F8">مشاهده پرونده</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
      <div style="padding: 18px 20px; border-bottom: 1px solid #F0F1F3; display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
        <div style="font-size: 15.5px; font-weight: 800;">پرداخت‌های اخیر شما</div>
        <span style="margin-inline-start: auto; font-size: 12px; color: #F4511E; font-weight: 700; cursor: pointer;">صورت‌حساب سالانه</span>
      </div>
      <div style="display: flex; align-items: center; gap: 14px; padding: 11px 20px; background: #FBFBFC; border-bottom: 1px solid #F0F1F3; font-size: 11.5px; color: #9AA0A8; font-weight: 700;">
        <span style="flex: 0 0 130px;">تاریخ</span>
        <span style="flex: 1 1 160px; min-width: 0;">نیازمند</span>
        <span style="flex: 0 0 130px;">مبلغ</span>
        <span style="flex: 0 0 120px;">روش</span>
        <span style="flex: 0 0 110px;">کد پیگیری</span>
        <span style="flex: 0 0 100px;">رسید</span>
      </div>
      <div class="sc-for" list="payments" as="t" hint-placeholder-count="5" data-sc="for">
        <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 14px; padding: 13px 20px; border-bottom: 1px solid #F4F5F7;" style-hover="background:#FCFCFD">
          <span style="flex: 0 0 130px; font-size: 12.5px; color: #5A6169;">t.date</span>
          <span style="flex: 1 1 160px; min-width: 0; font-size: 13px; font-weight: 700;">t.needy</span>
          <span style="flex: 0 0 130px; font-size: 13px; font-weight: 800;">t.amount</span>
          <span style="flex: 0 0 120px; font-size: 12px; color: #5A6169;">t.way</span>
          <span style="flex: 0 0 110px; font-size: 12px; color: #9AA0A8;">t.ref</span>
          <span style="flex: 0 0 100px; font-size: 12.5px; font-weight: 700; color: #F4511E; cursor: pointer;">دانلود</span>
        </div>
      </div>
      
        <div style="padding: 14px 20px; display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
          <span style="font-size: 12.5px; color: #8A9099;">paymentsPager.info</span>
          <div style="margin-inline-start: auto; display: flex; gap: 7px; flex-wrap: wrap; align-items: center;">
            <button onClick="paymentsPager.prev" style="min-width: 36px; height: 36px; border-radius: 11px; border: 1px solid #EDEEF1; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; cursor: pointer; font-family: inherit;">‹</button>
            <div class="sc-for" list="paymentsPager.btns" as="b" hint-placeholder-count="2" data-sc="for">
              <button onClick="b.onClick" style="">b.label</button>
            </div>
            <button onClick="paymentsPager.next" style="min-width: 36px; height: 36px; border-radius: 11px; border: 1px solid #EDEEF1; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; cursor: pointer; font-family: inherit;">›</button>
          </div>
        </div>
      
    </div>
</div>