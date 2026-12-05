<div class="dy-design-root">
<div style="display: grid; grid-template-columns: 262px minmax(0,1fr); min-height: 100vh;">
    @include('design.admin.sidebar')
    <main style="display: flex; flex-direction: column; min-width: 0;">
      <header style="min-height: 74px; background: #fff; border-bottom: 1px solid #EAECEF; display: flex; align-items: center; flex-wrap: wrap; gap: 16px; padding: 12px 26px; position: sticky; top: 0; z-index: 5;">
        <div style="display: flex; flex-direction: column; gap: 2px;">
          <div style="font-size: 17px; font-weight: 800; letter-spacing: -.3px;">پیام‌ها و تیکت‌ها</div>
          <div style="font-size: 12px; color: #9AA0A8;">tkStatOpen تیکت باز — tkStatUnread پیام خوانده‌نشده</div>
        </div>
        <div style="margin-inline-start: auto; display: flex; gap: 10px; flex-wrap: wrap;">
          <button style="height: 42px; padding: 0 15px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #5A6169; font-size: 13.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#F5F6F8">پاسخ‌های آماده</button>
          <button style="height: 42px; padding: 0 16px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#DE4514">+ تیکت جدید</button>
        </div>
      </header>

      <div style="padding: 22px 26px 0; display: grid; grid-template-columns: repeat(auto-fit,minmax(190px,1fr)); gap: 16px;">
        <div style="background: #fff; border: 1px solid #F2C9C9; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 8px;">
          <span style="font-size: 12.5px; color: #C43034; font-weight: 700;">تیکت باز</span>
          <span style="font-size: 25px; font-weight: 800; color: #C43034;">tkStatOpen</span>
          <span style="font-size: 11.5px; color: #8A9099;">tkStatUnassigned مورد واگذار نشده</span>
        </div>
        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 8px;">
          <span style="font-size: 12.5px; color: #787F88; font-weight: 600;">پاسخ داده شده</span>
          <span style="font-size: 25px; font-weight: 800; color: #12805A;">tkStatAnswered</span>
          <span style="font-size: 11.5px; color: #9AA0A8;">در انتظار تایید فرستنده</span>
        </div>
        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 8px;">
          <span style="font-size: 12.5px; color: #787F88; font-weight: 600;">بسته‌شده</span>
          <span style="font-size: 25px; font-weight: 800;">tkStatClosed</span>
          <span style="font-size: 11.5px; color: #9AA0A8;">در ۷ روز گذشته</span>
        </div>
        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 8px;">
          <span style="font-size: 12.5px; color: #787F88; font-weight: 600;">میانگین اولین پاسخ</span>
          <span style="font-size: 25px; font-weight: 800;">۴۲<span style="font-size: 13px; font-weight: 500; color: #9AA0A8;"> دقیقه</span></span>
          <span style="font-size: 11.5px; color: #12805A;">۹۲٪ داخل تعهد پاسخ‌دهی</span>
        </div>
        <div data-mobile-full style="background: #1B1E23; border-radius: 18px; padding: 18px; color: #fff; display: flex; flex-direction: column; gap: 8px;">
          <span style="font-size: 12.5px; color: rgba(255,255,255,.65); font-weight: 600;">پرتکرارترین موضوع</span>
          <span style="font-size: 17px; font-weight: 800; color: #FFA51F;">مالی و رسید</span>
          <span style="font-size: 11.5px; color: rgba(255,255,255,.5);">۴۸٪ تیکت‌های این هفته</span>
        </div>
      </div>

      <div style="padding: 20px 26px 40px; display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,360px),1fr)); gap: 20px; align-items: start;">

        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden; display: flex; flex-direction: column; max-width: 420px;">
          <div style="padding: 16px; display: flex; flex-direction: column; gap: 12px; border-bottom: 1px solid #F0F1F3;">
            <div style="display: flex; align-items: center; gap: 9px; height: 44px; background: #FBFBFC; border: 1.5px solid #E7E9EC; border-radius: 13px; padding: 0 13px;">
              <span style="color: #A9AEB6; font-size: 14px;">⌕</span>
              <input type="text" value="tkq" onChange="onTkSearch" placeholder="کد تیکت، موضوع، فرستنده یا متن پیام…" style="border: 0; background: transparent; flex: 1; font-size: 13px;" />
            </div>
            <div style="display: flex; gap: 7px; flex-wrap: wrap;">
              <div class="sc-for" list="tkStateChips" as="c" hint-placeholder-count="4" data-sc="for">
                <div onClick="c.onClick" style="">c.label<span style="">c.count</span></div>
              </div>
            </div>
            <div style="display: flex; gap: 7px; flex-wrap: wrap;">
              <div class="sc-for" list="tkCatChips" as="c" hint-placeholder-count="5" data-sc="for">
                <div onClick="c.onClick" style="">c.label</div>
              </div>
            </div>
            <span style="font-size: 11.5px; color: #9AA0A8;">tkListCount تیکت</span>
          </div>
          <div style="display: flex; flex-direction: column; max-height: 620px; overflow-y: auto;">
            <div class="sc-for" list="tkRows" as="t" hint-placeholder-count="6" data-sc="for">
              <div onClick="t.onClick" style="">
                <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                  <span style="font-size: 11.5px; color: #9AA0A8; font-weight: 700;">t.id</span>
                  <span style="">t.pr</span>
                  <span style="margin-inline-start: auto;">t.unread</span>
                </div>
                <div style="font-size: 13.5px; font-weight: 700; line-height: 1.6;">t.subject</div>
                <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                  <span style="font-size: 11.5px; color: #787F88;">t.from (t.role)</span>
                  <span style="font-size: 11.5px; color: #B6BBC2;">t.last</span>
                  <span style="margin-inline-start: auto;">t.state</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden; display: flex; flex-direction: column; min-width: 0;">
          <div style="padding: 18px 20px; border-bottom: 1px solid #F0F1F3; display: flex; gap: 14px; flex-wrap: wrap; align-items: center;">
            <div style="display: flex; flex-direction: column; gap: 6px; min-width: 0; flex: 1 1 240px;">
              <div style="display: flex; gap: 9px; align-items: center; flex-wrap: wrap;">
                <span style="font-size: 11.5px; color: #9AA0A8; font-weight: 700;">tk.id</span>
                <span style="">tk.state</span>
                <span style="">اولویت tk.pr</span>
              </div>
              <div style="font-size: 16px; font-weight: 800; line-height: 1.6;">tk.subject</div>
              <div style="font-size: 11.5px; color: #9AA0A8;">tk.from (tk.role) — tk.channel — tk.cat</div>
            </div>
            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
              <button style="height: 38px; padding: 0 13px; border: 1px solid #EDEEF1; border-radius: 11px; background: #fff; color: #23262B; font-size: 12.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#F5F6F8">واگذاری</button>
              <button style="height: 38px; padding: 0 13px; border: 1px solid #EDEEF1; border-radius: 11px; background: #fff; color: #23262B; font-size: 12.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#F5F6F8">پرونده مرتبط</button>
              <button onClick="closeTicket" style="height: 38px; padding: 0 14px; border: 0; border-radius: 11px; background: #23262B; color: #fff; font-size: 12.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#000">بستن تیکت</button>
            </div>
          </div>

          <div style="padding: 12px 20px; background: #FBFBFC; border-bottom: 1px solid #F0F1F3; display: flex; gap: 18px; flex-wrap: wrap; font-size: 11.5px; color: #787F88;">
            <span>مسئول: <b style="color: #23262B;">tk.assignee</b></span>
            <span>مرتبط با: <b style="color: #23262B;">tk.related</b></span>
            <span>تعهد پاسخ: <b style="color: #B26A00;">tk.sla</b></span>
            <button onClick="openRefer" style="margin-inline-start: auto; height: 32px; padding: 0 12px; border: 1.5px solid #E3E6EA; border-radius: 10px; background: #fff; color: #23262B; font-size: 11.5px; font-weight: 800; cursor: pointer; font-family: inherit;">ارجاع به کارتابل دیگر</button>
          </div>

          
            <div style="padding: 16px 20px; border-bottom: 1px solid #F0F1F3; background: #FFF9F6; display: flex; flex-direction: column; gap: 14px;">
              <div style="display: flex; align-items: center; gap: 10px;">
                <span style="font-size: 14px; font-weight: 800;">ارجاع تیکت tk.id</span>
                <div onClick="closeRefer" style="margin-inline-start: auto; flex: 0 0 30px; width: 30px; height: 30px; border: 1px solid #EDEEF1; border-radius: 9px; display: flex; align-items: center; justify-content: center; color: #6B7280; cursor: pointer; background: #fff;">✕</div>
              </div>
              <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,190px),1fr)); gap: 12px;">
                <div style="display: flex; flex-direction: column; gap: 7px;">
                  <label style="font-size: 12px; font-weight: 700; color: #4B5158;">ارجاع به کارتابل</label>
                  <select value="referTo" onChange="onReferTo" style="height: 46px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 12px; font-size: 13px; background: #fff; font-family: inherit;">
                    <div class="sc-for" list="staffOptions" as="s" hint-placeholder-count="6" data-sc="for">
                      <option value="s">s</option>
                    </div>
                  </select>
                </div>
                <div style="display: flex; flex-direction: column; gap: 7px;">
                  <label style="font-size: 12px; font-weight: 700; color: #4B5158;">شخص مرتبط با تیکت</label>
                  <select value="referPerson" onChange="onReferPerson" style="height: 46px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 12px; font-size: 13px; background: #fff; font-family: inherit;">
                    <div class="sc-for" list="personOptions" as="p" hint-placeholder-count="6" data-sc="for">
                      <option value="p">p</option>
                    </div>
                  </select>
                </div>
                <div style="display: flex; flex-direction: column; gap: 7px;">
                  <label style="font-size: 12px; font-weight: 700; color: #4B5158;">فوریت</label>
                  <select value="referPr" onChange="onReferPr" style="height: 46px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 12px; font-size: 13px; background: #fff; font-family: inherit;">
                    <option value="فوری">فوری — پاسخ تا ۴ ساعت</option>
                    <option value="عادی">عادی — پاسخ تا ۱ روز کاری</option>
                    <option value="کم">کم — پاسخ تا ۳ روز کاری</option>
                  </select>
                </div>
              </div>
              <div style="display: flex; flex-direction: column; gap: 7px;">
                <label style="font-size: 12px; font-weight: 700; color: #4B5158;">یادداشت برای گیرنده</label>
                <textarea rows="2" value="referNote" onChange="onReferNote" placeholder="مثلاً: لطفاً رسید واریز اسفند را از بایگانی مالی پیدا کنید." style="border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 11px 13px; font-size: 13px; line-height: 2; resize: vertical; font-family: inherit; background: #fff;"></textarea>
              </div>
              <div style="display: flex; gap: 10px; align-items: flex-start; background: #fff; border: 1px solid #DFF0E7; border-radius: 13px; padding: 12px 14px;">
                <span style="color: #12805A; font-weight: 800;">✓</span>
                <span style="font-size: 12px; color: #3F6B57; line-height: 2;">referNotifyNote</span>
              </div>
              <div style="display: flex; gap: 9px; flex-wrap: wrap;">
                <button onClick="doRefer" style="">referBtnLabel</button>
                <button onClick="closeRefer" style="height: 48px; padding: 0 16px; border: 1.5px solid #E3E6EA; border-radius: 13px; background: #fff; color: #5A6169; font-size: 13px; font-weight: 700; cursor: pointer; font-family: inherit;">انصراف</button>
              </div>
            </div>
          

          <div style="padding: 20px; display: flex; flex-direction: column; gap: 16px; background: #F7F8F9; max-height: 520px; overflow-y: auto;">
            <div class="sc-for" list="tk.msgs" as="m" hint-placeholder-count="4" data-sc="for">
              <div style="">
                <div style="">m.avatar</div>
                <div style="">
                  <div style="">m.who — m.when</div>
                  <div style="">m.text</div>
                  
                    <div onClick="m.onImg" style="">🖼 m.img — برای بزرگ‌نمایی کلیک کنید</div>
                  
                </div>
              </div>
            </div>
          </div>

          <div style="padding: 16px 20px; border-top: 1px solid #F0F1F3; display: flex; flex-direction: column; gap: 12px;">
            <div style="display: flex; gap: 7px; flex-wrap: wrap; align-items: center;">
              <span style="font-size: 11.5px; color: #9AA0A8; font-weight: 700;">پاسخ آماده:</span>
              <div class="sc-for" list="quickGroups" as="g" hint-placeholder-count="4" data-sc="for">
                <button onClick="g.onClick" style="">g.label</button>
              </div>
              <span onClick="goReplySettings" style="margin-inline-start: auto; font-size: 11.5px; font-weight: 800; background: #FEF1EC; color: #D8420F; padding: 7px 12px; border-radius: 20px; cursor: pointer; white-space: nowrap;">⚙ مدیریت پاسخ‌های آماده</span>
            </div>
            <div style="display: flex; gap: 7px; flex-wrap: wrap; align-items: center;">
              <div class="sc-for" list="quickReplies" as="q" hint-placeholder-count="4" data-sc="for">
                <span onClick="q.onClick" style="font-size: 11.5px; background: #F5F6F8; color: #5A6169; padding: 8px 12px; border-radius: 12px; cursor: pointer; line-height: 1.8; max-width: 100%;" style-hover="background:#EDEEF1;color:#23262B">q.label</span>
              </div>
              
                <span style="font-size: 11.5px; color: #9AA0A8; line-height: 1.9;">همه پاسخ‌های این گروه در تنظیمات غیرفعال شده‌اند.</span>
              
            </div>
            <div style="display: flex; gap: 11px; align-items: flex-end; flex-wrap: wrap;">
              <textarea value="tkReplyValue" onChange="onTkReply" rows="2" placeholder="پاسخ خود را بنویسید یا از پاسخ‌های آماده بالا انتخاب کنید…" style="flex: 1 1 240px; min-width: 0; border: 1.5px solid #E7E9EC; border-radius: 14px; padding: 12px 14px; font-size: 13.5px; line-height: 2; background: #FBFBFC; font-family: inherit; resize: vertical;" style-focus="border-color:#F4511E;background:#fff"></textarea>
              <button onClick="tkReplyClear" style="width: 48px; height: 48px; border: 1.5px solid #E7E9EC; border-radius: 14px; background: #fff; color: #5A6169; font-size: 14px; cursor: pointer; font-family: inherit;" style-hover="background:#F5F6F8">✕</button>
              <button onClick="tkSend" style="">tkSendLabel</button>
            </div>
            <div onClick="tkSmsToggle" style="display: flex; align-items: center; gap: 9px; font-size: 12px; color: #787F88; cursor: pointer;">
              <span style="">✓</span>
              اطلاع‌رسانی پیامکی پاسخ به فرستنده
            </div>
          </div>
        </div>
      </div>
    </main>

    
      <div style="position: fixed; inset: 0; z-index: 70; display: flex; align-items: center; justify-content: center; padding: 32px;">
        <div onClick="closeImg" style="position: absolute; inset: 0; background: rgba(15,17,20,.86);"></div>
        <div style="position: relative; display: flex; flex-direction: column; gap: 14px; align-items: center; max-width: 100%;">
          <div style="width: min(760px,86vw); height: min(520px,62vh); border-radius: 18px; background: #2A2E34; color: rgba(255,255,255,.5); display: flex; align-items: center; justify-content: center; font-size: 14px;">🖼 imgName</div>
          <div style="display: flex; gap: 10px; flex-wrap: wrap; justify-content: center;">
            <span style="font-size: 13px; color: rgba(255,255,255,.75);">imgName</span>
          </div>
          <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <button style="height: 40px; padding: 0 16px; border: 1px solid rgba(255,255,255,.2); border-radius: 12px; background: transparent; color: #fff; font-size: 12.5px; font-weight: 700; cursor: pointer;">دانلود</button>
            <button onClick="closeImg" style="height: 40px; padding: 0 16px; border: 0; border-radius: 12px; background: #fff; color: #23262B; font-size: 12.5px; font-weight: 700; cursor: pointer;">بستن</button>
          </div>
        </div>
      </div>
    

    
      <div style="position: fixed; inset: 0; z-index: 75; display: flex; align-items: center; justify-content: center; padding: 24px;">
        <div onClick="cancelClose" style="position: absolute; inset: 0; background: rgba(20,22,26,.5);"></div>
        <div style="position: relative; width: min(460px,100%); background: #fff; border-radius: 20px; padding: 24px; display: flex; flex-direction: column; gap: 16px; box-shadow: 0 40px 80px -30px rgba(20,22,26,.6);">
          <div style="font-size: 16.5px; font-weight: 800;">بستن تیکت tk.id</div>
          <div style="font-size: 13px; color: #787F88; line-height: 2; text-wrap: pretty;">با بستن تیکت، گفتگو آرشیو می‌شود و فرستنده می‌تواند در صورت نیاز آن را دوباره باز کند.</div>
          <label style="display: flex; flex-direction: column; gap: 8px;">
            <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">نتیجه نهایی</span>
            <select style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 12px; font-size: 13.5px; background: #FBFBFC; color: #4E555E;">
              <option>حل شد</option><option>بدون پاسخ فرستنده</option><option>تکراری</option><option>خارج از حوزه</option>
            </select>
          </label>
          <label style="display: flex; flex-direction: column; gap: 8px;">
            <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">یادداشت بستن (اختیاری)</span>
            <input type="text" placeholder="مثلاً رسید ارسال و تایید شد" style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; font-size: 13.5px; background: #FBFBFC;" style-focus="border-color:#F4511E;background:#fff" />
          </label>
          <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <button onClick="cancelClose" style="height: 44px; padding: 0 16px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #5A6169; font-size: 13.5px; font-weight: 700; cursor: pointer;" style-hover="background:#F5F6F8">انصراف</button>
            <button onClick="doClose" style="margin-inline-start: auto; height: 44px; padding: 0 18px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13.5px; font-weight: 700; cursor: pointer;" style-hover="background:#DE4514">بستن تیکت</button>
          </div>
        </div>
      </div>
    
  </div>
</div>