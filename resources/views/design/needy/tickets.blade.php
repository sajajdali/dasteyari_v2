<div class="dy-design-root">
<div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,300px),1fr)); gap: 16px; align-items: start;">
        <div style="display: flex; flex-direction: column; gap: 12px;">
          <span style="font-size: 17px; font-weight: 800; letter-spacing: -.4px;">تیکت‌های من</span>
          <div class="sc-for" list="tickets" as="t" hint-placeholder-count="3" data-sc="for">
            <div style="background: #fff; border: 1px solid #EFF0F2; border-radius: 20px; padding: 18px; display: flex; flex-direction: column; gap: 11px;">
              <div style="display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
                <span style="">t.status</span>
                <span style="font-size: 11.5px; color: #9AA0A8;">t.code — t.topic</span>
              </div>
              <span style="font-size: 14px; font-weight: 800; line-height: 1.8;">t.subject</span>
              <span style="font-size: 12.5px; color: #5A6169; line-height: 2.1;">t.last</span>
              <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center; padding-top: 2px;">
                <span style="font-size: 11.5px; color: #9AA0A8;">t.when</span>
                <button onClick="t.onOpen" style="margin-inline-start: auto; height: 38px; padding: 0 13px; border: 1.5px solid #E3E6EA; border-radius: 11px; background: #fff; color: #23262B; font-size: 12px; font-weight: 700; cursor: pointer;">t.toggleLabel</button>
              </div>
              
                <div style="display: flex; flex-direction: column; gap: 10px; border-top: 1px solid #F0F1F3; padding-top: 12px;">
                  <div class="sc-for" list="t.messages" as="m" hint-placeholder-count="3" data-sc="for">
                    <div style="">
                      <span style="font-size: 11.5px; font-weight: 800;">m.who</span>
                      <span style="font-size: 12.5px; line-height: 2.1;">m.text</span>
                      <span style="font-size: 10.5px; color: #A9AEB6;">m.when</span>
                    </div>
                  </div>
                  <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                    <input type="text" placeholder="پاسخ خود را بنویسید…" style="flex: 1 1 160px; height: 46px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13px;" />
                    <button style="height: 46px; padding: 0 18px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13px; font-weight: 800; cursor: pointer;">ارسال</button>
                  </div>
                </div>
              
            </div>
          </div>
        </div>

        <div style="background: #fff; border: 1px solid #EFF0F2; border-radius: 22px; padding: 20px; display: flex; flex-direction: column; gap: 14px;">
          <div style="display: flex; flex-direction: column; gap: 5px;">
            <span style="font-size: 16px; font-weight: 800;">تیکت جدید</span>
            <span style="font-size: 12.5px; color: #9AA0A8;">میانگین پاسخ‌دهی: کمتر از ۱ روز کاری</span>
          </div>
          <div style="display: flex; flex-direction: column; gap: 8px;">
            <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">موضوع</label>
            <select style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 12px; font-size: 14px; background: #fff;">
              <div class="sc-for" list="ticketTopics" as="t" hint-placeholder-count="5" data-sc="for">
                <option value="t">t</option>
              </div>
            </select>
          </div>
          <div style="display: flex; flex-direction: column; gap: 8px;">
            <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">پرونده مرتبط</label>
            <select style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 12px; font-size: 14px; background: #fff;">
              <div class="sc-for" list="requestCodes" as="c" hint-placeholder-count="3" data-sc="for">
                <option value="c">c</option>
              </div>
            </select>
          </div>
          <div style="display: flex; flex-direction: column; gap: 8px;">
            <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">شرح</label>
            <textarea rows="5" placeholder="مشکل یا سؤال خود را روشن بنویسید…" style="border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 12px 14px; font-size: 14px; line-height: 2.1; resize: vertical;"></textarea>
          </div>
          <div style="border: 1.5px dashed #DDE0E4; border-radius: 15px; padding: 16px; display: flex; flex-direction: column; gap: 6px; align-items: center; text-align: center; background: #FBFBFC;">
            <span style="font-size: 18px; color: #C9CDD3;">⇪</span>
            <span style="font-size: 12.5px; font-weight: 800;">پیوست فایل (اختیاری)</span>
            <span style="font-size: 11px; color: #9AA0A8;">تصویر مدرک یا رسید — تا ۵ مگابایت</span>
          </div>
          <button onClick="submitTicket" style="height: 54px; border: 0; border-radius: 14px; background: #F4511E; color: #fff; font-size: 15px; font-weight: 800; cursor: pointer;">submitLabel</button>
        </div>
      </div>
</div>