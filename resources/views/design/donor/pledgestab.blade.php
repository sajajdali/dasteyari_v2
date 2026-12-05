<div class="dy-design-root">
<div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
        <div style="padding: 18px 20px; border-bottom: 1px solid #F0F1F3; display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
          <div style="display: flex; flex-direction: column; gap: 3px;">
            <div style="font-size: 15.5px; font-weight: 800;">تعهدهای من</div>
            <div style="font-size: 12px; color: #9AA0A8;">همه تعهدها — معوق، در پیش و پرداخت‌شده</div>
          </div>
          <span style="margin-inline-start: auto; font-size: 12.5px; color: #787F88;">تعهد باقی‌مانده ماه: <b style="color: #23262B;">monthLeft تومان</b></span>
        </div>
        <div style="display: flex; align-items: center; gap: 14px; padding: 11px 20px; background: #FBFBFC; border-bottom: 1px solid #F0F1F3; font-size: 11.5px; color: #9AA0A8; font-weight: 700;">
          <span style="flex: 1 1 180px; min-width: 0;">نیازمند و نیاز</span>
          <span style="flex: 0 0 190px;">الگو و قسط</span>
          <span style="flex: 0 0 130px;">تاریخ موعد</span>
          <span style="flex: 0 0 130px;">مبلغ</span>
          <span style="flex: 0 0 120px;">وضعیت</span>
          <span style="flex: 0 0 110px;"></span>
        </div>
        <div class="sc-for" list="allPledges" as="p" hint-placeholder-count="5" data-sc="for">
          <div style="">
            <div style="flex: 1 1 180px; min-width: 0; display: flex; flex-direction: column; gap: 4px;">
              <span style="font-size: 13.5px; font-weight: 700;">p.who</span>
              <span style="font-size: 11.5px; color: #9AA0A8;">p.need</span>
              
                <span style="font-size: 11px; font-weight: 800; color: #8A4B08; background: #FEF3E7; border: 1px solid #F3D9BD; padding: 4px 9px; border-radius: 8px; align-self: flex-start;">p.pendLabel</span>
              
            </div>
            <span style="flex: 0 0 190px; font-size: 12px; color: #5A6169;">p.plan</span>
            <span style="flex: 0 0 130px; font-size: 12.5px; color: #5A6169;">p.date</span>
            <span style="flex: 0 0 130px; font-size: 13.5px; font-weight: 800;">p.amount</span>
            <span style="flex: 0 0 120px;"><span style="">p.state</span></span>
            <span onClick="p.onDetails" style="flex: 0 0 110px; font-size: 12.5px; font-weight: 700; color: #F4511E; cursor: pointer;">جزئیات ←</span>
          </div>
        </div>
        
          <div style="padding: 14px 20px; display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
            <span style="font-size: 12.5px; color: #8A9099;">pledgePager.info</span>
            <div style="margin-inline-start: auto; display: flex; gap: 7px; flex-wrap: wrap; align-items: center;">
              <button onClick="pledgePager.prev" style="min-width: 36px; height: 36px; border-radius: 11px; border: 1px solid #EDEEF1; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; cursor: pointer; font-family: inherit;">‹</button>
              <div class="sc-for" list="pledgePager.btns" as="b" hint-placeholder-count="3" data-sc="for">
                <button onClick="b.onClick" style="">b.label</button>
              </div>
              <button onClick="pledgePager.next" style="min-width: 36px; height: 36px; border-radius: 11px; border: 1px solid #EDEEF1; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; cursor: pointer; font-family: inherit;">›</button>
            </div>
          </div>
        
      </div>
</div>