<div class="dy-design-root">
<div style="display: grid; grid-template-columns: 262px minmax(0,1fr); min-height: 100vh;">
    @include('design.admin.sidebar')
    <main style="display: flex; flex-direction: column; min-width: 0;">
      <header style="min-height: 74px; background: #fff; border-bottom: 1px solid #EAECEF; display: flex; align-items: center; flex-wrap: wrap; gap: 16px; padding: 12px 26px; position: sticky; top: 0; z-index: 5;">
        <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
          <span style="font-size: 17px; font-weight: 800; letter-spacing: -.3px;">وظایف من</span>
          <span style="font-size: 12px; color: #9AA0A8;">myName — deskSummary</span>
        </div>
      </header>

      <div style="padding: 22px 26px 40px; display: flex; flex-direction: column; gap: 18px;">
        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
          <div style="padding: 17px 20px; border-bottom: 1px solid #F0F1F3; font-size: 15px; font-weight: 800;">کارهای امروز من</div>
          <div style="padding: 18px 20px; display: flex; flex-direction: column; gap: 10px;">
            <div class="sc-for" list="deskTodo" as="t" hint-placeholder-count="6" data-sc="for">
              <div style="">
                <div style="">t.icon</div>
                <div style="display: flex; flex-direction: column; gap: 5px; min-width: 0; flex: 1 1 260px;">
                  <span style="">t.label</span>
                  <span style="font-size: 11.5px; color: #8A9099; line-height: 1.9;">t.note</span>
                </div>
                <button onClick="t.go" style="height: 38px; padding: 0 13px; border: 1.5px solid #E3E6EA; border-radius: 11px; background: #fff; color: #23262B; font-size: 12px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">t.goLabel</button>
                <div onClick="t.onToggle" style="">t.checkIcon</div>
              </div>
            </div>
          </div>
        </div>

        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
          <div style="padding: 17px 20px; border-bottom: 1px solid #F0F1F3; font-size: 15px; font-weight: 800;">وظایف محول‌شده به من</div>
          
            <div style="padding: 26px 20px; font-size: 13px; color: #9AA0A8; line-height: 2; text-align: center;">وظیفه‌ای به شما محول نشده است.</div>
          
          <div class="sc-for" list="myTaskRows" as="t" hint-placeholder-count="2" data-sc="for">
            <div style="padding: 15px 20px; border-bottom: 1px solid #F4F5F7; display: flex; flex-direction: column; gap: 9px;">
              <div style="display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
                <span style="font-size: 14px; font-weight: 800; min-width: 0;">t.title</span>
                <span style="">t.prLabel</span>
                <span style="">t.stLabel</span>
              </div>
              <span style="font-size: 11.5px; color: #8A9099; line-height: 1.9;">t.line</span>
              <span style="font-size: 12.5px; color: #4B5158; line-height: 2.1; text-wrap: pretty;">t.note</span>
              <div style="display: flex; gap: 7px; flex-wrap: wrap;">
                <button onClick="t.onProgress" style="height: 34px; padding: 0 12px; border: 1px solid #EDEEF1; border-radius: 10px; background: #fff; color: #3B4EA0; font-size: 11.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">در حال انجام</button>
                <button onClick="t.onDone" style="height: 34px; padding: 0 12px; border: 0; border-radius: 10px; background: #12805A; color: #fff; font-size: 11.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">✓ انجام شد</button>
              </div>
            </div>
          </div>
        </div>

        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
          <div style="padding: 17px 20px; border-bottom: 1px solid #F0F1F3; font-size: 15px; font-weight: 800;">ارجاع‌شده به من</div>
          <div style="padding: 18px 20px; display: flex; flex-direction: column; gap: 11px;">
            <div class="sc-for" list="deskRefsOpen" as="r" hint-placeholder-count="3" data-sc="for">
              <div style="background: #F5F4FF; border: 1.5px solid #D5D2F5; border-radius: 15px; padding: 15px 17px; display: flex; flex-direction: column; gap: 10px;">
                <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
                  <span style="font-size: 11px; font-weight: 800; background: #fff; border: 1px solid #D5D2F5; color: #4B45A8; padding: 4px 9px; border-radius: 8px;">r.kind</span>
                  <span style="font-size: 14px; font-weight: 800; min-width: 0;">r.target</span>
                  <span style="">r.prLabel</span>
                </div>
                <span style="font-size: 12px; font-weight: 700; color: #4B45A8; line-height: 1.9;">⇉ r.line</span>
                <span style="font-size: 12.5px; color: #4B5158; line-height: 2.1; text-wrap: pretty;">r.note</span>
                <button onClick="r.onDone" style="align-self: flex-start; height: 40px; padding: 0 15px; border: 0; border-radius: 12px; background: #4B45A8; color: #fff; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit;">✓ انجام شد و بستن ارجاع</button>
              </div>
            </div>
            
              <span style="font-size: 13px; color: #9AA0A8; line-height: 2;">ارجاع بازی برای شما نیست.</span>
            
          </div>
        </div>

        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
          <div style="padding: 17px 20px; border-bottom: 1px solid #F0F1F3; font-size: 15px; font-weight: 800;">پیام‌های مدیریت به من</div>
          <div style="padding: 18px 20px; display: flex; flex-direction: column; gap: 10px;">
            <div class="sc-for" list="myMsgRows" as="m" hint-placeholder-count="2" data-sc="for">
              <div style="background: #FBFBFC; border: 1px solid #EFF0F2; border-radius: 14px; padding: 14px 16px; display: flex; flex-direction: column; gap: 7px;">
                <div style="display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
                  <span style="font-size: 13px; font-weight: 800;">m.subject</span>
                  <span style="">m.kindLabel</span>
                  <span style="font-size: 11.5px; color: #9AA0A8; margin-inline-start: auto;">m.by — m.when</span>
                </div>
                <span style="font-size: 12.5px; color: #4B5158; line-height: 2.1; text-wrap: pretty;">m.text</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>
</div>