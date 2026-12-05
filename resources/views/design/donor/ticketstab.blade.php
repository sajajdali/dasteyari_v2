<div class="dy-design-root">
<div style="display: flex; flex-direction: column; gap: 16px;">
        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; gap: 14px; flex-wrap: wrap; align-items: center;">
          <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0; flex: 1 1 240px;">
            <span style="font-size: 15px; font-weight: 800;">سوالی دارید؟</span>
            <span style="font-size: 12.5px; color: #787F88; line-height: 1.9;">درباره تعهد، رسید، تغییر موعد یا برداشتن پرونده جدید پیام بگذارید — میانگین پاسخ ۴۲ دقیقه.</span>
          </div>
          <button style="margin-inline-start: auto; height: 44px; padding: 0 18px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#DE4514">+ تیکت جدید</button>
        </div>
        <div class="sc-for" list="myTickets" as="t" hint-placeholder-count="3" data-sc="for">
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px 20px; display: flex; flex-direction: column; gap: 10px;">
            <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
              <span style="font-size: 11.5px; color: #9AA0A8; font-weight: 700;">t.id</span>
              <span style="font-size: 14px; font-weight: 800;">t.subject</span>
              <span style="">t.state</span>
              <span style="margin-inline-start: auto; font-size: 11.5px; color: #9AA0A8;">t.when</span>
            </div>
            <div style="font-size: 13px; color: #3A4048; line-height: 2; text-wrap: pretty;">t.last</div>
            <div style="display: flex; gap: 9px; flex-wrap: wrap;">
              <button style="height: 36px; padding: 0 13px; border: 1px solid #EDEEF1; border-radius: 10px; background: #fff; color: #23262B; font-size: 12.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#F5F6F8">مشاهده گفتگو</button>
            </div>
          </div>
        </div>
        
          <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
            <span style="font-size: 12.5px; color: #8A9099;">ticketsPager.info</span>
            <div style="margin-inline-start: auto; display: flex; gap: 7px; flex-wrap: wrap; align-items: center;">
              <button onClick="ticketsPager.prev" style="min-width: 36px; height: 36px; border-radius: 11px; border: 1px solid #EDEEF1; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; cursor: pointer; font-family: inherit;">‹</button>
              <div class="sc-for" list="ticketsPager.btns" as="b" hint-placeholder-count="2" data-sc="for">
                <button onClick="b.onClick" style="">b.label</button>
              </div>
              <button onClick="ticketsPager.next" style="min-width: 36px; height: 36px; border-radius: 11px; border: 1px solid #EDEEF1; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; cursor: pointer; font-family: inherit;">›</button>
            </div>
          </div>
        
      </div>
</div>