<div class="dy-design-root">
<div style="display: grid; grid-template-columns: 262px minmax(0,1fr); min-height: 100vh;">
    @include('design.admin.sidebar')
    <main style="display: flex; flex-direction: column; min-width: 0;">
      <header style="min-height: 74px; background: #fff; border-bottom: 1px solid #EAECEF; display: flex; align-items: center; flex-wrap: wrap; gap: 16px; padding: 12px 26px; position: sticky; top: 0; z-index: 5;">
        <div onClick="nfBack" style="flex: 0 0 38px; width: 38px; height: 38px; border: 1px solid #EDEEF1; border-radius: 11px; display: flex; align-items: center; justify-content: center; color: #5A6169; cursor: pointer;">→</div>
        <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
          <span style="font-size: 17px; font-weight: 800; letter-spacing: -.3px;">همه اعلان‌ها</span>
          <span style="font-size: 12px; color: #9AA0A8;">nfCountNote</span>
        </div>
        <div style="margin-inline-start: auto; display: flex; gap: 8px; flex-wrap: wrap;">
          <button onClick="nfMarkAll" style="height: 42px; padding: 0 15px; border: 0; border-radius: 12px; background: #23262B; color: #fff; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">✓ همه را خوانده‌شده کن</button>
          <button onClick="nfReset" style="height: 42px; padding: 0 15px; border: 1.5px solid #E3E6EA; border-radius: 12px; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; cursor: pointer; font-family: inherit; white-space: nowrap;">بازگردانی</button>
        </div>
      </header>

      <div style="padding: 22px 26px 40px; display: flex; flex-direction: column; gap: 16px;">
        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 16px 18px; display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
          <span style="font-size: 12px; color: #9AA0A8; font-weight: 700;">دسته:</span>
          <div class="sc-for" list="nfGroups" as="g" hint-placeholder-count="6" data-sc="for">
            <button onClick="g.onClick" style="">g.label</button>
          </div>
        </div>

        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
          <div class="sc-for" list="nfRows" as="n" hint-placeholder-count="8" data-sc="for">
            <div onClick="n.onClick" style="" style-hover="background:#FAFAFB">
              <div style="">n.icon</div>
              <div style="display: flex; flex-direction: column; gap: 5px; min-width: 0; flex: 1 1 240px;">
                <div style="display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
                  <span style="font-size: 13.5px; font-weight: 800; min-width: 0;">n.title</span>
                  <span style="">n.group</span>
                </div>
                <span style="font-size: 12.5px; color: #5A6169; line-height: 2; text-wrap: pretty;">n.text</span>
              </div>
              <span style="font-size: 11.5px; color: #9AA0A8; white-space: nowrap;">n.when</span>
              <span style=""></span>
            </div>
          </div>
          
            <div style="padding: 28px 20px; font-size: 13px; color: #9AA0A8; line-height: 2; text-align: center;">اعلانی در این دسته نیست.</div>
          
        </div>
      </div>
    </main>
  </div>
</div>