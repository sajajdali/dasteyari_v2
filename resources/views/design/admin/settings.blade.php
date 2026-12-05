<div class="dy-design-root">
<div style="display: grid; grid-template-columns: 262px minmax(0,1fr); min-height: 100vh;">
    @include('design.admin.sidebar')
    <main style="display: flex; flex-direction: column; min-width: 0;">
      <header style="min-height: 74px; background: #fff; border-bottom: 1px solid #EAECEF; display: flex; align-items: center; flex-wrap: wrap; gap: 16px; padding: 12px 26px; position: sticky; top: 0; z-index: 5;">
        <div style="display: flex; flex-direction: column; gap: 2px;">
          <div style="font-size: 17px; font-weight: 800; letter-spacing: -.3px;">تنظیمات</div>
          <div style="font-size: 12px; color: #9AA0A8;">پیکربندی سامانه دست یاری — روی هر کارت بزنید</div>
        </div>
        <button style="margin-inline-start: auto; height: 42px; padding: 0 15px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #5A6169; font-size: 13.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#F5F6F8">تاریخچه تغییرات</button>
      </header>

      <div style="padding: 22px 26px 40px; display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,300px),1fr)); gap: 16px; align-content: start;">
        <div class="sc-for" list="setCards" as="c" hint-placeholder-count="9" data-sc="for">
          <div onClick="c.onOpen" style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 13px; cursor: pointer; transition: border-color .12s,transform .08s;" style-hover="border-color:#F4511E" style-active="transform:translateY(1px)">
            <div style="display: flex; align-items: center; gap: 12px;">
              <div style="flex: 0 0 42px; width: 42px; height: 42px; border-radius: 13px; background: #FEF1EC; color: #D8420F; display: flex; align-items: center; justify-content: center; font-size: 17px;">c.icon</div>
              <span style="font-size: 11.5px; background: #F5F6F8; color: #5A6169; padding: 4px 10px; border-radius: 20px; font-weight: 700;">c.meta</span>
              <span style="margin-inline-start: auto; font-size: 14px; color: #C9CDD3;">←</span>
            </div>
            <div style="display: flex; flex-direction: column; gap: 6px;">
              <span style="font-size: 15px; font-weight: 800;">c.title</span>
              <span style="font-size: 12.5px; color: #787F88; line-height: 1.9; text-wrap: pretty;">c.desc</span>
            </div>
            <span style="font-size: 11.5px; color: #9AA0A8; padding-top: 11px; border-top: 1px solid #F2F3F5;">c.tabCount</span>
          </div>
        </div>
      </div>
    </main>
  </div>
</div>