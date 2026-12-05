<div class="dy-design-root">
<div style="display: grid; grid-template-columns: 262px minmax(0,1fr); min-height: 100vh;">
    @include('design.admin.sidebar')
    <main style="display: flex; flex-direction: column; min-width: 0;">
      <header style="min-height: 74px; background: #fff; border-bottom: 1px solid #EAECEF; display: flex; align-items: center; flex-wrap: wrap; gap: 16px; padding: 12px 26px; position: sticky; top: 0; z-index: 5;">
        <div onClick="orBack" style="flex: 0 0 38px; width: 38px; height: 38px; border: 1px solid #EDEEF1; border-radius: 11px; display: flex; align-items: center; justify-content: center; color: #5A6169; cursor: pointer;">→</div>
        <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
          <span style="font-size: 17px; font-weight: 800; letter-spacing: -.3px;">پرونده‌های بدون حامی</span>
          <span style="font-size: 12px; color: #9AA0A8;">orTotal پرونده در انتظار خیر جدید — orPlacedCount پرونده حامی گرفته</span>
        </div>
      </header>

      <div style="padding: 22px 26px 40px; display: flex; flex-direction: column; gap: 16px;">
        <div style="background: #FFF8EC; border: 1.5px solid #F0D49A; border-radius: 18px; padding: 16px 18px; display: flex; gap: 11px; flex-wrap: wrap; align-items: center;">
          <span style="font-size: 18px; color: #A2600C;">♡</span>
          <span style="font-size: 12.5px; color: #8A5200; line-height: 2; min-width: 0; flex: 1 1 300px; text-wrap: pretty;">orHeadNote</span>
        </div>

        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 16px 18px; display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
          <span style="font-size: 12px; color: #9AA0A8; font-weight: 700;">علت بی‌حامی شدن:</span>
          <div class="sc-for" list="orSrcChips" as="c" hint-placeholder-count="4" data-sc="for">
            <button onClick="c.onClick" style="">c.label</button>
          </div>
          <span style="margin-inline-start: auto; font-size: 12.5px; color: #787F88; font-weight: 700;">orShownCount پرونده در این نما</span>
        </div>

        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
          <div class="sc-for" list="orRows" as="o" hint-placeholder-count="3" data-sc="for">
            <div style="padding: 16px 20px; border-bottom: 1px solid #F4F5F7; display: flex; gap: 13px; flex-wrap: wrap; align-items: center;">
              <span style="flex: 0 0 28px; width: 28px; height: 28px; border-radius: 9px; background: #FFF8EC; color: #A2600C; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 800;">o.n</span>
              <div style="display: flex; flex-direction: column; gap: 6px; min-width: 0; flex: 1 1 260px;">
                <div style="display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
                  <span style="font-size: 14.5px; font-weight: 800;">o.label</span>
                  <span style="">o.source</span>
                  <span style="font-size: 11px; font-weight: 800; background: #FFF8EC; border: 1px solid #F0D49A; color: #8A5200; padding: 4px 9px; border-radius: 8px;">بدون سرپرست مالی</span>
                </div>
                <span style="font-size: 12px; color: #8A5200; line-height: 1.9;">o.line</span>
                <span style="font-size: 11.5px; color: #5A6169; line-height: 1.9; text-wrap: pretty;">o.reason</span>
              </div>
              <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                <button onClick="o.onQueue" style="height: 40px; padding: 0 14px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">بردن به صف جذب حامی</button>
                <button onClick="o.onPlaced" style="height: 40px; padding: 0 14px; border: 1.5px solid #E3E6EA; border-radius: 12px; background: #fff; color: #23262B; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">✓ حامی پیدا شد</button>
              </div>
            </div>
          </div>
          
            <div style="padding: 26px 20px; font-size: 13px; color: #9AA0A8; line-height: 2; text-align: center;">پرونده بی‌حامی در این نما نیست — هر خانواده‌ای که حامی‌اش را از دست بدهد به‌صورت خودکار اینجا می‌آید.</div>
          
        </div>

        
          <div style="background: #F7FBF9; border: 1px solid #BFE3D0; border-radius: 18px; padding: 17px 19px; display: flex; flex-direction: column; gap: 10px;">
            <span style="font-size: 14px; font-weight: 800; color: #0F6B4C;">پرونده‌هایی که حامی جدید گرفتند</span>
            <div class="sc-for" list="orPlacedRows" as="p" hint-placeholder-count="1" data-sc="for">
              <div style="background: #fff; border: 1px solid #BFE3D0; border-radius: 13px; padding: 12px 14px; display: flex; gap: 11px; flex-wrap: wrap; align-items: center;">
                <span style="font-size: 13px; font-weight: 800; min-width: 0; flex: 1 1 200px;">p.label</span>
                <span style="font-size: 11.5px; color: #8A9099;">حامی قبلی: p.from</span>
                <button onClick="p.onUndo" style="height: 36px; padding: 0 12px; border: 1px solid #EDEEF1; border-radius: 11px; background: #fff; color: #5A6169; font-size: 11.5px; font-weight: 700; cursor: pointer; font-family: inherit; white-space: nowrap;">بازگشت به فهرست بی‌حامی</button>
              </div>
            </div>
          </div>
        
      </div>
    </main>
  </div>
</div>