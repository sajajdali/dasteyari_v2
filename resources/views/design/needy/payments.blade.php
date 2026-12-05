<div class="dy-design-root">
<div style="display: flex; flex-direction: column; gap: 16px;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,180px),1fr)); gap: 12px;">
          <div class="sc-for" list="paySummary" as="s" hint-placeholder-count="4" data-sc="for">
            <div style="background: #fff; border: 1px solid #EFF0F2; border-radius: 20px; padding: 18px; display: flex; flex-direction: column; gap: 6px;">
              <span style="font-size: 11.5px; color: #9AA0A8;">s.label</span>
              <span style="font-size: clamp(17px,2.4vw,22px); font-weight: 800; white-space: nowrap;">s.value</span>
              <span style="font-size: 11.5px; color: #8A9099;">s.note</span>
            </div>
          </div>
        </div>
        <div style="background: #fff; border: 1px solid #EFF0F2; border-radius: 22px; overflow: hidden;">
          <div style="padding: 16px 20px; border-bottom: 1px solid #F0F1F3; display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
            <span style="font-size: 15px; font-weight: 800;">تاریخچه کمک‌های دریافتی</span>
            <span style="margin-inline-start: auto; font-size: 12px; color: #9AA0A8;">همه مبالغ به مرجع رسمی پرداخت شده و رسید دارد</span>
          </div>
          <div class="sc-for" list="payments" as="p" hint-placeholder-count="6" data-sc="for">
            <div style="">
              <div style="">p.icon</div>
              <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0; flex: 1 1 200px;">
                <span style="font-size: 13.5px; font-weight: 800;">p.title</span>
                <span style="font-size: 11.5px; color: #9AA0A8;">p.meta</span>
              </div>
              <span style="">p.status</span>
              <span style="font-size: 14px; font-weight: 800; white-space: nowrap; min-width: 90px; text-align: left;">p.amount</span>
            </div>
          </div>
        </div>
      </div>
</div>