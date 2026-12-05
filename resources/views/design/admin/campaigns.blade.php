<div class="dy-design-root">
<div style="display: grid; grid-template-columns: 262px minmax(0,1fr); min-height: 100vh;">
    @include('design.admin.sidebar')
    <main style="display: flex; flex-direction: column; min-width: 0;">
      <header style="min-height: 74px; background: #fff; border-bottom: 1px solid #EAECEF; display: flex; align-items: center; flex-wrap: wrap; gap: 16px; padding: 12px 26px; position: sticky; top: 0; z-index: 5;">
        <div style="display: flex; flex-direction: column; gap: 2px;">
          <div style="font-size: 17px; font-weight: 800; letter-spacing: -.3px;">کمپین‌ها</div>
          <div style="font-size: 12px; color: #9AA0A8;">cpStatActive کمپین در حال اجرا — cpStatCases پرونده تحت پوشش</div>
        </div>
        <button onClick="goCampaignNew" style="margin-inline-start: auto; height: 42px; padding: 0 16px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#DE4514">+ کمپین جدید</button>
      </header>

      <div style="padding: 22px 26px 40px; display: flex; flex-direction: column; gap: 16px;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(210px,1fr)); gap: 16px;">
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 9px;">
            <span style="font-size: 13px; color: #787F88; font-weight: 600;">جمع جذب‌شده</span>
            <span style="font-size: 26px; font-weight: 800;">cpStatRaised<span style="font-size: 13px; font-weight: 500; color: #9AA0A8;"> تومان</span></span>
            <span style="font-size: 11.5px; color: #9AA0A8;">از هدف کل cpStatGoal</span>
          </div>
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 9px;">
            <span style="font-size: 13px; color: #787F88; font-weight: 600;">کمپین در حال اجرا</span>
            <span style="font-size: 26px; font-weight: 800; color: #12805A;">cpStatActive</span>
            <span style="font-size: 11.5px; color: #9AA0A8;">۱ پیش‌نویس — ۱ متوقف</span>
          </div>
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 9px;">
            <span style="font-size: 13px; color: #787F88; font-weight: 600;">خیرین مشارکت‌کننده</span>
            <span style="font-size: 26px; font-weight: 800;">cpStatDonors</span>
            <span style="font-size: 11.5px; color: #9AA0A8;">در همه کمپین‌ها</span>
          </div>
          <div style="background: #1B1E23; border-radius: 18px; padding: 20px; color: #fff; display: flex; flex-direction: column; gap: 9px;">
            <span style="font-size: 13px; color: rgba(255,255,255,.65); font-weight: 600;">موفق‌ترین کمپین</span>
            <span style="font-size: 17px; font-weight: 800; color: #FFA51F;">آزادی زندانیان تیر</span>
            <span style="font-size: 11.5px; color: rgba(255,255,255,.5);">۱۰۲٪ تحقق هدف — ۸۸ خیر</span>
          </div>
        </div>

        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px 20px; display: flex; flex-direction: column; gap: 13px;">
          <div style="display: flex; align-items: center; gap: 10px; height: 48px; background: #FBFBFC; border: 1.5px solid #E7E9EC; border-radius: 14px; padding: 0 14px;">
            <span style="color: #A9AEB6; font-size: 15px;">⌕</span>
            <input type="text" value="cpq" onChange="onCpSearch" placeholder="کد کمپین، عنوان، دسته یا مسئول…" style="border: 0; background: transparent; flex: 1; font-size: 13.5px;" />
          </div>
          <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
            <span style="font-size: 12px; color: #9AA0A8; font-weight: 700;">وضعیت:</span>
            <div class="sc-for" list="cpStateChips" as="c" hint-placeholder-count="5" data-sc="for">
              <div onClick="c.onClick" style="">c.label</div>
            </div>
            <span style="margin-inline-start: auto; font-size: 12px; color: #9AA0A8;">cpCount کمپین</span>
          </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,380px),1fr)); gap: 16px;">
          <div class="sc-for" list="cpRows" as="c" hint-placeholder-count="5" data-sc="for">
            <div onClick="c.onOpen" style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 14px; cursor: pointer; transition: border-color .12s;" style-hover="border-color:#F4511E">
              <div style="display: flex; align-items: center; gap: 9px; flex-wrap: wrap;">
                <span style="font-size: 11.5px; color: #9AA0A8; font-weight: 700;">c.id</span>
                <span style="">c.state</span>
                <span style="margin-inline-start: auto; font-size: 12px; color: #F4511E; font-weight: 700;">مشاهده ←</span>
              </div>
              <div style="display: flex; flex-direction: column; gap: 5px;">
                <span style="font-size: 15.5px; font-weight: 800; line-height: 1.5;">c.title</span>
                <span style="font-size: 11.5px; color: #9AA0A8;">c.cat — c.period — مسئول c.owner</span>
              </div>
              <div style="display: flex; flex-direction: column; gap: 7px;">
                <div style="height: 8px; background: #F2F3F5; border-radius: 6px; overflow: hidden;"><span style=""></span></div>
                <div style="display: flex; justify-content: space-between; font-size: 11.5px; color: #9AA0A8;">
                  <span><b style="color: #23262B;">c.raised</b> از c.goal</span>
                  <span>c.pctLabel</span>
                </div>
              </div>
              <div style="display: flex; gap: 20px; flex-wrap: wrap; padding-top: 12px; border-top: 1px solid #F2F3F5;">
                <div style="display: flex; flex-direction: column; gap: 3px;">
                  <span style="font-size: 11px; color: #9AA0A8;">خیرین</span>
                  <span style="font-size: 14px; font-weight: 800;">c.donors</span>
                </div>
                <div style="display: flex; flex-direction: column; gap: 3px;">
                  <span style="font-size: 11px; color: #9AA0A8;">پرونده</span>
                  <span style="font-size: 14px; font-weight: 800;">c.cases</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>
</div>