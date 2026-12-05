<div class="dy-design-root">
<div style="display: grid; grid-template-columns: 262px minmax(0,1fr); min-height: 100vh;">
    @include('design.admin.sidebar')
    <main style="display: flex; flex-direction: column; min-width: 0;">
      <header style="min-height: 74px; background: #fff; border-bottom: 1px solid #EAECEF; display: flex; align-items: center; flex-wrap: wrap; gap: 16px; padding: 12px 26px; position: sticky; top: 0; z-index: 5;">
        <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
          <span style="font-size: 18px; font-weight: 800; letter-spacing: -.4px;">لاگ فعالیت‌ها</span>
          <span style="font-size: 12.5px; color: #8A9099;">هر کاری که کاربران پنل و سیستم انجام داده‌اند — با تاریخ، ساعت، کاربر و نشانی شبکه</span>
        </div>
        <div style="margin-inline-start: auto; display: flex; gap: 9px; flex-wrap: wrap;">
          <button onClick="lgReset" style="height: 44px; padding: 0 15px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #5A6169; font-size: 13px; font-weight: 700; cursor: pointer; font-family: inherit; white-space: nowrap;">پاک کردن فیلترها</button>
          <button style="height: 44px; padding: 0 16px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">⤓ خروجی اکسل</button>
        </div>
      </header>

      <div style="padding: 22px 26px 40px; display: flex; flex-direction: column; gap: 16px;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,190px),1fr)); gap: 12px;">
          <div class="sc-for" list="lgStats" as="s" hint-placeholder-count="4" data-sc="for">
            <div style="">
              <span style="font-size: 11.5px; color: #8A9099;">s.label</span>
              <span style="">s.value</span>
              <span style="font-size: 11.5px; color: #9AA0A8;">s.note</span>
            </div>
          </div>
        </div>

        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px 20px; display: flex; flex-direction: column; gap: 13px;">
          <div style="display: flex; align-items: center; gap: 10px; height: 48px; background: #FBFBFC; border: 1.5px solid #E7E9EC; border-radius: 14px; padding: 0 14px;">
            <span style="color: #A9AEB6; font-size: 15px;">⌕</span>
            <input type="text" value="lgq" onChange="onLgSearch" placeholder="نام کاربر، شرح رخداد، کد پرونده، شماره یا IP…" style="border: 0; background: transparent; flex: 1; font-size: 13.5px; font-family: inherit;" />
          </div>
          <div style="display: flex; flex-direction: column; gap: 8px;">
            <span style="font-size: 11.5px; color: #9AA0A8; font-weight: 700;">نوع رخداد</span>
            <div style="display: flex; gap: 7px; flex-wrap: wrap;">
              <div class="sc-for" list="lgCats" as="c" hint-placeholder-count="10" data-sc="for">
                <button onClick="c.onClick" style="">c.label</button>
              </div>
            </div>
          </div>
          <div style="display: flex; flex-direction: column; gap: 8px; border-top: 1px solid #F4F5F7; padding-top: 12px;">
            <span style="font-size: 11.5px; color: #9AA0A8; font-weight: 700;">کاربر</span>
            <div style="display: flex; gap: 7px; flex-wrap: wrap;">
              <div class="sc-for" list="lgPeople" as="p" hint-placeholder-count="8" data-sc="for">
                <button onClick="p.onClick" style="">p.label</button>
              </div>
            </div>
          </div>
        </div>

        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
          <div class="sc-for" list="lgRows" as="l" hint-placeholder-count="10" data-sc="for">
            <div style="padding: 14px 18px; border-bottom: 1px solid #F4F5F7; display: flex; gap: 13px; flex-wrap: wrap; align-items: flex-start;">
              <div style="">l.initials</div>
              <div style="display: flex; flex-direction: column; gap: 5px; min-width: 0; flex: 1 1 260px;">
                <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
                  <span style="font-size: 13.5px; font-weight: 800;">l.who</span>
                  <span style="font-size: 11px; color: #9AA0A8;">l.role</span>
                  <span style="">l.cat</span>
                </div>
                <span style="font-size: 13px; color: #3A4048; line-height: 2; text-wrap: pretty;">l.what</span>
                <span style="font-size: 11.5px; color: #9AA0A8;">موضوع: l.target</span>
              </div>
              <div style="display: flex; flex-direction: column; gap: 4px; align-items: flex-end;">
                <span style="font-size: 12px; font-weight: 700; color: #5A6169; white-space: nowrap;">l.when</span>
                <span style="font-size: 11px; color: #A9AEB6; direction: ltr; white-space: nowrap;">IP l.ip</span>
              </div>
            </div>
          </div>
          
            <div style="padding: 34px; text-align: center; font-size: 13px; color: #9AA0A8;">رخدادی با این فیلترها پیدا نشد.</div>
          
          <div style="padding: 14px 18px; display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
            <span style="font-size: 12.5px; color: #8A9099;">lgInfo</span>
            <div style="margin-inline-start: auto; display: flex; gap: 7px; flex-wrap: wrap; align-items: center;">
              <button onClick="lgPrev" style="min-width: 36px; height: 36px; border-radius: 11px; border: 1px solid #EDEEF1; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; cursor: pointer; font-family: inherit;">‹</button>
              <div class="sc-for" list="lgPageBtns" as="p" hint-placeholder-count="3" data-sc="for">
                <button onClick="p.onClick" style="">p.label</button>
              </div>
              <button onClick="lgNext" style="min-width: 36px; height: 36px; border-radius: 11px; border: 1px solid #EDEEF1; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; cursor: pointer; font-family: inherit;">›</button>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>
</div>