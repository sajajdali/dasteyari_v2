<div class="dy-design-root">
<div style="display: grid; grid-template-columns: 262px minmax(0,1fr); min-height: 100vh;">
    @include('design.admin.sidebar')
    <main style="display: flex; flex-direction: column; min-width: 0;">
      <header style="min-height: 74px; background: #fff; border-bottom: 1px solid #EAECEF; display: flex; align-items: center; flex-wrap: wrap; gap: 14px; padding: 12px 26px; position: sticky; top: 0; z-index: 5;">
        <div onClick="bdBack" style="flex: 0 0 38px; width: 38px; height: 38px; border: 1px solid #EDEEF1; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #5A6169; cursor: pointer;">→</div>
        <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
          <div style="display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
            <span style="font-size: 17px; font-weight: 800; letter-spacing: -.4px;">bdTitle</span>
            <span style="">bdMode</span>
            <span style="">bdStateLabel</span>
          </div>
          <span style="font-size: 12.5px; color: #8A9099;">bdMeta</span>
        </div>
        <div style="margin-inline-start: auto; display: flex; gap: 9px; flex-wrap: wrap;">
          
            <button onClick="bdPause" style="height: 44px; padding: 0 16px; border: 0; border-radius: 12px; background: #C43034; color: #fff; font-size: 13px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">توقف ارسال</button>
          
          
            <button onClick="bdResume" style="height: 44px; padding: 0 16px; border: 0; border-radius: 12px; background: #12805A; color: #fff; font-size: 13px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">ازسرگیری ارسال</button>
          
          <button onClick="bdDelete" style="height: 44px; padding: 0 16px; border: 1.5px solid #F5C9C9; border-radius: 12px; background: #fff; color: #C43034; font-size: 13px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;" style-hover="background:#FDECEC">✕ حذف اطلاع‌رسانی</button>
        </div>
      </header>

      <div style="padding: 22px 26px 40px; display: flex; flex-direction: column; gap: 18px;">
        
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 11px;">
            <span style="font-size: 14px; font-weight: 800;">سابقه توقف و حذف این اطلاع‌رسانی</span>
            <div class="sc-for" list="bdLog" as="l" hint-placeholder-count="1" data-sc="for">
              <div style="">
                <span style="font-size: 13px; font-weight: 800;">l.title</span>
                <span style="font-size: 12px; font-weight: 700; color: #5A6169; line-height: 1.9;">l.reason</span>
                <span style="font-size: 12px; color: #5A6169; line-height: 1.95; text-wrap: pretty;">l.desc</span>
                <span style="font-size: 11.5px; color: #8A9099; line-height: 1.9;">l.who</span>
              </div>
            </div>
          </div>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,180px),1fr)); gap: 12px;">
          <div class="sc-for" list="bdStats" as="s" hint-placeholder-count="6" data-sc="for">
            <div style="">
              <span style="font-size: 11.5px; color: #8A9099;">s.label</span>
              <span style="">s.value</span>
              <span style="font-size: 11.5px; color: #9AA0A8;">s.note</span>
            </div>
          </div>
        </div>

        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 11px;">
          <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
            <span style="font-size: 13.5px; font-weight: 800;">وضعیت ارسال</span>
            <span style="font-size: 12.5px; font-weight: 800; color: #F4511E; margin-inline-start: auto;">bdPctLabel</span>
          </div>
          <div style="height: 12px; border-radius: 20px; background: #F2F3F5; overflow: hidden;"><span style=""></span></div>
          <span style="font-size: 12.5px; color: #5A6169; line-height: 2;">نتیجه: bdResult</span>
          <div style="display: flex; gap: 8px; flex-wrap: wrap; padding-top: 4px;">
            <div class="sc-for" list="bdActions" as="a" hint-placeholder-count="4" data-sc="for">
              <button onClick="a.onClick" style="" style-hover="background:#F5F6F8">a.icon a.label</button>
            </div>
          </div>
        </div>

        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
          <div class="sc-for" list="bdSegs" as="s" hint-placeholder-count="5" data-sc="for">
            <button onClick="s.onClick" style="">s.label</button>
          </div>
        </div>

        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
          <div class="sc-for" list="bdRecipients" as="r" hint-placeholder-count="10" data-sc="for">
            <div style="padding: 13px 18px; border-bottom: 1px solid #F4F5F7; display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
              <span style="font-size: 13.5px; font-weight: 800; min-width: 0; flex: 1 1 140px;">r.name</span>
              <span style="font-size: 12px; color: #8A9099; direction: ltr; white-space: nowrap;">r.phone</span>
              <span style="font-size: 12px; color: #5A6169; white-space: nowrap;">r.when</span>
              <span style="">r.openLabel</span>
              <span style="">r.state</span>
            </div>
          </div>
          <div style="padding: 14px 18px; font-size: 12px; color: #9AA0A8;">bdRecipientNote</div>
        </div>
      </div>
    </main>
  </div>
</div>