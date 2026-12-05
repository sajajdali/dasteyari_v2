<div class="dy-design-root">
<div style="display: grid; grid-template-columns: 262px minmax(0,1fr); min-height: 100vh;">
    @include('design.admin.sidebar')
    <main style="display: flex; flex-direction: column; min-width: 0;">
      <header style="min-height: 74px; background: #fff; border-bottom: 1px solid #EAECEF; display: flex; align-items: center; flex-wrap: wrap; gap: 16px; padding: 12px 26px; position: sticky; top: 0; z-index: 5;">
        <div style="display: flex; flex-direction: column; gap: 2px;">
          <div style="font-size: 17px; font-weight: 800; letter-spacing: -.3px;">صف فعال‌سازی</div>
          <div style="font-size: 12px; color: #9AA0A8;">۲۴ پرونده در صف — ترتیب بر اساس اولویت و فوریت</div>
        </div>
        <div style="margin-inline-start: auto; display: flex; align-items: center; gap: 10px;">
          <button onClick="goList" style="height: 42px; padding: 0 15px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #5A6169; font-size: 13.5px; font-weight: 700; cursor: pointer;" style-hover="background:#F5F6F8">همه نیازمندان</button>
          <button style="height: 42px; padding: 0 16px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13.5px; font-weight: 700; cursor: pointer;" style-hover="background:#DE4514">انتشار ۳ پرونده اول</button>
        </div>
      </header>

      <div style="padding: 22px 26px 40px; display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,560px),1fr)); gap: 20px; align-items: start;">
        <div style="display: flex; flex-direction: column; gap: 16px; min-width: 0;">
          <div style="background: #F7FBF9; border: 1.5px solid #BFE3D0; border-radius: 18px; padding: 18px 20px; display: flex; flex-direction: column; gap: 12px;">
            <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
              <span style="font-size: 17px; color: #12805A;">◷</span>
              <span style="font-size: 15px; font-weight: 800; color: #0F6B4C;">موعد انتشار رسیده — نیازمند تأیید مدیر</span>
              <span style="font-size: 11.5px; font-weight: 800; background: #fff; border: 1px solid #BFE3D0; color: #0F6B4C; padding: 5px 11px; border-radius: 20px; margin-inline-start: auto;">dueQueueCount مورد در انتظار تأیید</span>
            </div>
            <div class="sc-for" list="dueRowsQueue" as="d" hint-placeholder-count="2" data-sc="for">
              <div style="background: #fff; border: 1px solid #BFE3D0; border-radius: 14px; padding: 14px 16px; display: flex; gap: 13px; flex-wrap: wrap; align-items: center;">
                <div style="display: flex; flex-direction: column; gap: 5px; min-width: 0; flex: 1 1 180px;">
                  <div style="display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
                    <span style="font-size: 14.5px; font-weight: 800;">d.name</span>
                    <span style="font-size: 11.5px; font-weight: 800; background: #EAF7F1; color: #12805A; padding: 4px 10px; border-radius: 9px; white-space: nowrap;">موعد انتشار: d.due</span>
                  </div>
                  <span style="font-size: 11.5px; color: #9AA0A8;">d.code — d.type — d.amount</span>
                  <span style="font-size: 12px; color: #5A6169; line-height: 1.9;">d.note</span>
                  
                    <span style="font-size: 11.5px; font-weight: 700; color: #0F6B4C; line-height: 1.9;">d.pubLine</span>
                  
                </div>
                <button onClick="d.onPublish" style="">d.btnLabel</button>
              </div>
            </div>
          </div>
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 14px;">
            <div style="display: flex; align-items: center; gap: 14px; flex-wrap: wrap;">
              <div style="font-size: 14.5px; font-weight: 800;">ظرفیت انتشار همزمان</div>
              <button onClick="goCapSettings" style="height: 32px; padding: 0 12px; border: 1px solid #EDEEF1; border-radius: 10px; background: #fff; color: #5A6169; font-size: 11.5px; font-weight: 700; white-space: nowrap; cursor: pointer; font-family: inherit;" style-hover="background:#F5F6F8;border-color:#F4511E;color:#D8420F">تغییر در تنظیمات</button>
              <div style="margin-inline-start: auto; font-size: 12.5px; color: #787F88;">capacityUsed فعال از capacityTotal — <b style="color: #12805A;">capacityFree جای خالی</b></div>
            </div>
            <div style="height: 10px; border-radius: 8px; background: #F2F3F5; overflow: hidden; display: flex;">
              <span style=""></span>
            </div>
            <div style="font-size: 12px; color: #12805A; font-weight: 700;">capAutoNote</div>
            <div style="font-size: 12.5px; color: #8A9099; line-height: 1.9; text-wrap: pretty;">زمان انتشار تخمینی است: هر پرونده وقتی منتشر می‌شود که یک پرونده فعال تکمیل یا بسته شود. مدیر می‌تواند ترتیب را دستی جابه‌جا کند یا پرونده‌ای را فوری منتشر کند (ظرفیت موقتاً بیش از حد مجاز می‌شود).</div>
          </div>

          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
            <div style="padding: 15px 20px; display: flex; align-items: center; gap: 12px; border-bottom: 1px solid #F0F1F3;">
              <div style="font-size: 15px; font-weight: 800;">ترتیب انتشار</div>
              <span style="font-size: 11.5px; background: #F5F6F8; color: #5A6169; padding: 4px 10px; border-radius: 20px;">۳ مورد اول با اولویت بالا</span>
              <span style="margin-inline-start: auto; font-size: 12px; color: #9AA0A8;">با فلش‌ها جابه‌جا کنید</span>
            </div>
            <div class="sc-for" list="queueRows" as="q" hint-placeholder-count="8" data-sc="for">
              <div style="">
                <div style="display: flex; flex-direction: column; gap: 4px; align-items: center; flex: 0 0 34px;">
                  <span onClick="q.up" style="font-size: 11px; color: #9AA0A8; cursor: pointer;">▲</span>
                  <span style="font-size: 13px; font-weight: 800; color: #5A6169;">q.pos</span>
                  <span onClick="q.down" style="font-size: 11px; color: #9AA0A8; cursor: pointer;">▼</span>
                </div>
                <div style="">q.pr</div>
                <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0; flex: 1 1 170px;">
                  <div onClick="q.onOpenReq" style="font-size: 14px; font-weight: 700; cursor: pointer; text-decoration: underline; text-underline-offset: 3px;">q.name</div>
                  <div style="font-size: 11.5px; color: #9AA0A8;"><span onClick="q.onOpenCase" style="font-weight: 800; color: #F4511E; cursor: pointer; direction: ltr;">q.code</span> — q.type</div>
                </div>
                <div style="display: flex; flex-direction: column; gap: 4px; flex: 1 1 150px; min-width: 0;">
                  <div style="font-size: 12.5px; color: #5A6169;">q.reason</div>
                  <span style="">q.readyLabel</span>
                </div>
                <div style="display: flex; flex-direction: column; gap: 4px; flex: 0 0 110px;">
                  <div style="font-size: 12.5px; font-weight: 700;">q.amount</div>
                  <div style="font-size: 11.5px; color: #B26A00;">q.eta</div>
                </div>
                <div style="margin-inline-start: auto; display: flex; gap: 8px; flex-wrap: wrap;">
                  <button onClick="q.publishNow" style="">q.publishLabel</button>
                  <button onClick="q.onOpenCase" style="height: 34px; padding: 0 13px; border: 1px solid #EDEEF1; border-radius: 10px; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; cursor: pointer; font-family: inherit;" style-hover="background:#F5F6F8">پرونده</button>
                </div>
                
                  <div style="flex: 1 1 100%; background: #F7FBF9; border: 1px solid #BFE3D0; border-radius: 12px; padding: 10px 13px; display: flex; flex-direction: column; gap: 5px;">
                    <span style="font-size: 11.5px; font-weight: 800; color: #0F6B4C; line-height: 1.9;">q.pubLine</span>
                    <span style="font-size: 11.5px; color: #5A6169; line-height: 1.9; text-wrap: pretty;">q.pubNote</span>
                  </div>
                
              </div>
            </div>
            <div style="padding: 14px 20px; font-size: 12.5px; color: #9AA0A8; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
              <span>۱۶ پرونده دیگر در صف (اولویت G و پایین‌تر)</span>
              <span style="color: #F4511E; font-weight: 700; cursor: pointer;">نمایش کل صف ←</span>
            </div>
          </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 16px; position: sticky; top: 96px;">
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 12px;">
            <div style="font-size: 14px; font-weight: 800;">به‌زودی جا باز می‌شود</div>
            <div class="sc-for" list="leaving" as="l" hint-placeholder-count="3" data-sc="for">
              <div style="display: flex; flex-direction: column; gap: 4px; padding: 11px; border: 1px solid #F0F1F3; border-radius: 13px;">
                <div style="font-size: 13px; font-weight: 700;">l.name</div>
                <div style="font-size: 11.5px; color: #9AA0A8;">l.code — l.note</div>
              </div>
            </div>
          </div>
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 10px;">
            <div style="font-size: 14px; font-weight: 800;">تخمین زمان چطور محاسبه می‌شود</div>
            <div style="font-size: 12.5px; color: #787F88; line-height: 2; text-wrap: pretty;">میانگین مدت تکمیل پرونده‌های فعال (۱۹ روز) و تعداد نوبت‌های خالی پیش‌بینی‌شده در هفته آینده، با وزن اولویت حرف A تا Z. هر تغییر دستی ترتیب، تخمین بقیه را به‌روز می‌کند.</div>
            <div style="font-size: 12px; color: #F4511E; font-weight: 700; cursor: pointer;">تنظیم قواعد صف ←</div>
          </div>
          <div style="background: #1B1E23; border-radius: 18px; padding: 18px; color: #fff; display: flex; flex-direction: column; gap: 9px;">
            <div style="font-size: 13.5px; font-weight: 800;">هشدار</div>
            <div style="font-size: 12px; color: rgba(255,255,255,.6); line-height: 2;">۲ پرونده اولویت A بیش از ۱۴ روز در صف مانده‌اند. انتشار فوری آن‌ها ظرفیت را به ۶۲ می‌رساند.</div>
          </div>

          
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
              <div style="padding: 16px 19px; border-bottom: 1px solid #F0F1F3; display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
                <span style="font-size: 15px; font-weight: 800;">تاریخچه جابه‌جایی‌های صف</span>
                <span style="font-size: 11.5px; font-weight: 800; background: #FEF1EC; color: #D8420F; padding: 5px 11px; border-radius: 20px; margin-inline-start: auto; white-space: nowrap;">qMoveCount</span>
              </div>
              <div class="sc-for" list="qMoveLog" as="m" hint-placeholder-count="1" data-sc="for">
                <div style="padding: 14px 19px; border-bottom: 1px solid #F4F5F7; display: flex; flex-direction: column; gap: 7px;">
                  <div style="display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
                    <span style="font-size: 11.5px; font-weight: 800; background: #F5F6F8; color: #5A6169; padding: 4px 9px; border-radius: 8px;">m.n</span>
                    <span style="font-size: 13.5px; font-weight: 800; min-width: 0;">m.name</span>
                    <span style="font-size: 11.5px; color: #9AA0A8;">m.code</span>
                    <span style="">m.reason</span>
                  </div>
                  <span style="font-size: 11.5px; color: #8A9099; line-height: 1.9;">m.line</span>
                  <span style="font-size: 12.5px; color: #4B5158; line-height: 2.1; text-wrap: pretty;">m.note</span>
                </div>
              </div>
            </div>
          
        </div>
      </div>
    </main>
  </div>

  
    <div dir="rtl" style="position: fixed; inset: 0; z-index: 94; display: flex; align-items: center; justify-content: center; padding: 20px; text-align: right; font-family: Vazirmatn,system-ui,sans-serif;">
      <div onClick="mvClose" style="position: absolute; inset: 0; background: rgba(15,17,20,.62);"></div>
      <div style="position: relative; width: min(580px,100%); max-height: 100%; overflow-y: auto; background: #fff; border-radius: 22px; box-shadow: 0 40px 80px -30px rgba(0,0,0,.6);">
        <div style="padding: 18px 22px; border-bottom: 1px solid #EFF0F2; display: flex; align-items: center; gap: 12px; position: sticky; top: 0; background: #fff; z-index: 2;">
          <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
            <span style="font-size: 11.5px; font-weight: 800; color: #D8420F;">mvTarget</span>
            <span style="font-size: 17px; font-weight: 800; letter-spacing: -.4px;">جابه‌جایی در صف فعال‌سازی</span>
          </div>
          <div onClick="mvClose" style="margin-inline-start: auto; flex: 0 0 34px; width: 34px; height: 34px; border: 1px solid #EDEEF1; border-radius: 11px; display: flex; align-items: center; justify-content: center; color: #6B7280; cursor: pointer;">✕</div>
        </div>
        <div style="padding: 20px 22px 26px; display: flex; flex-direction: column; gap: 15px;">
          <div style="background: #FEF1EC; border: 1px solid #F7CDBB; border-radius: 13px; padding: 13px 15px; font-size: 12.5px; font-weight: 800; color: #8A3A1C; line-height: 1.9;">mvDirLabel</div>
          <div style="display: flex; flex-direction: column; gap: 9px;">
            <span style="font-size: 12.5px; font-weight: 800; color: #4B5158;">۱ — دلیل جابه‌جایی (الزامی، از دلایل تنظیمات)</span>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <div class="sc-for" list="mvReasons" as="o" hint-placeholder-count="6" data-sc="for">
                <div onClick="o.onClick" style="">
                  <span style="">o.mark</span>
                  <span style="min-width: 0;">o.label</span>
                </div>
              </div>
            </div>
            <button onClick="mvGoSettings" style="align-self: flex-start; height: 34px; padding: 0 11px; border: 1px solid #EDEEF1; border-radius: 10px; background: #fff; color: #5A6169; font-size: 11.5px; font-weight: 700; cursor: pointer; font-family: inherit; white-space: nowrap;">مدیریت این فهرست در تنظیمات ↗</button>
          </div>
          <div style="display: flex; flex-direction: column; gap: 7px; border-top: 1px solid #F2F3F5; padding-top: 14px;">
            <label style="font-size: 12.5px; font-weight: 800; color: #4B5158;">۲ — توضیح (الزامی — حداقل ۱۵ نویسه)</label>
            <textarea value="mvNoteValue" onChange="mvOnNote" placeholder="چرا ترتیب صف تغییر می‌کند و چه پرونده‌ای عقب می‌افتد…" style="min-height: 92px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 11px 13px; font-size: 13px; font-family: inherit; line-height: 2; resize: vertical;"></textarea>
            <span style="">mvNoteHint</span>
          </div>
          <span style="font-size: 11.5px; color: #9AA0A8; line-height: 1.9;">این جابه‌جایی با نام شما، زمان دقیق و همین دلیل در تاریخچه صف ثبت می‌شود.</span>
          <button onClick="mvSubmit" style="">mvSubmitLabel</button>
        </div>
      </div>
    </div>
  

  
    <div style="position: fixed; inset: 0; z-index: 93; display: flex; align-items: center; justify-content: center; padding: 20px;">
      <div onClick="rsClose" style="position: absolute; inset: 0; background: rgba(15,17,20,.62);"></div>
      <div style="position: relative; width: min(600px,100%); max-height: 100%; overflow-y: auto; background: #fff; border-radius: 22px; box-shadow: 0 40px 80px -30px rgba(0,0,0,.6);">
        <div style="padding: 18px 22px; border-bottom: 1px solid #EFF0F2; display: flex; align-items: center; gap: 12px; position: sticky; top: 0; background: #fff; z-index: 2;">
          <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
            <span style="font-size: 11.5px; font-weight: 800; color: #D8420F;">rsTarget</span>
            <span style="font-size: 17px; font-weight: 800; letter-spacing: -.4px;">انتشار فوری پرونده</span>
          </div>
          <div onClick="rsClose" style="margin-inline-start: auto; flex: 0 0 34px; width: 34px; height: 34px; border: 1px solid #EDEEF1; border-radius: 11px; display: flex; align-items: center; justify-content: center; color: #6B7280; cursor: pointer;">✕</div>
        </div>
        <div style="padding: 20px 22px 26px; display: flex; flex-direction: column; gap: 16px;">
          <span style="font-size: 13px; color: #5A6169; line-height: 2.1; text-wrap: pretty;">انتشار فوری، این پرونده را بدون رسیدن نوبت روی سایت می‌برد و ظرفیت را موقتاً از حد مجاز بالاتر می‌برد. دلیل، توضیح، نام شما و زمان دقیق ثبت می‌شود.</span>
          <div style="display: flex; flex-direction: column; gap: 9px;">
            <span style="font-size: 13px; font-weight: 800; color: #8A3A1C;">۱ — دلیل انتشار فوری (الزامی، از دلایل تنظیمات)</span>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <div class="sc-for" list="rsReasons" as="o" hint-placeholder-count="6" data-sc="for">
                <div onClick="o.onClick" style="">
                  <span style="">o.mark</span>
                  <span style="font-size: 13px; font-weight: 700; min-width: 0;">o.label</span>
                </div>
              </div>
            </div>
            <button onClick="rsGoSettings" style="align-self: flex-start; height: 34px; padding: 0 11px; border: 1px solid #EDEEF1; border-radius: 10px; background: #fff; color: #5A6169; font-size: 11.5px; font-weight: 700; cursor: pointer; font-family: inherit; white-space: nowrap;">مدیریت این فهرست در تنظیمات ↗</button>
          </div>
          <div style="display: flex; flex-direction: column; gap: 7px; border-top: 1px solid #F2F3F5; padding-top: 14px;">
            <label style="font-size: 13px; font-weight: 800; color: #4B5158;">۲ — توضیح دقیق (الزامی — حداقل ۲۰ نویسه)</label>
            <textarea value="rsNoteValue" onChange="rsOnNote" placeholder="چه فوریتی وجود دارد و چرا نوبت عادی صف کافی نیست…" style="min-height: 96px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 11px 13px; font-size: 13px; font-family: inherit; line-height: 2; resize: vertical;"></textarea>
            <span style="">rsNoteHint</span>
          </div>
          <label style="display: flex; gap: 10px; align-items: flex-start; background: #FFF6F2; border: 1px solid #F7CDBB; border-radius: 13px; padding: 13px 15px; cursor: pointer;">
            <input type="checkbox" checked="rsConfirm" onChange="rsToggleConfirm" style="margin-top: 4px;" />
            <span style="font-size: 12px; color: #8A3A1C; line-height: 2;">تأیید می‌کنم انتشار فوری این پرونده به نام من ثبت و در تاریخچه نگهداری می‌شود.</span>
          </label>
          <button onClick="rsSubmit" style="">rsSubmitLabel</button>
        </div>
      </div>
    </div>
  

  
    <div style="position: fixed; inset: 0; z-index: 93; display: flex; align-items: center; justify-content: center; padding: 20px;">
      <div onClick="dpubClose" style="position: absolute; inset: 0; background: rgba(15,17,20,.62);"></div>
      <div style="position: relative; width: min(520px,100%); background: #fff; border-radius: 22px; box-shadow: 0 40px 80px -30px rgba(0,0,0,.6);">
        <div style="padding: 18px 22px; border-bottom: 1px solid #EFF0F2; display: flex; align-items: center; gap: 12px;">
          <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
            <span style="font-size: 11.5px; font-weight: 800; color: #12805A;">dpubTarget</span>
            <span style="font-size: 17px; font-weight: 800; letter-spacing: -.4px;">تأیید انتشار در سایت</span>
          </div>
          <div onClick="dpubClose" style="margin-inline-start: auto; flex: 0 0 34px; width: 34px; height: 34px; border: 1px solid #EDEEF1; border-radius: 11px; display: flex; align-items: center; justify-content: center; color: #6B7280; cursor: pointer;">✕</div>
        </div>
        <div style="padding: 20px 22px 26px; display: flex; flex-direction: column; gap: 15px;">
          <div style="background: #F7FBF9; border: 1px solid #BFE3D0; border-radius: 14px; padding: 14px; display: flex; flex-direction: column; gap: 6px;">
            <span style="font-size: 12.5px; font-weight: 800; color: #0F6B4C;">موعد انتشار: dpubDue</span>
            <span style="font-size: 12.5px; color: #0F6B4C; line-height: 2;">با تأیید شما، پرونده dpubName همین حالا روی سایت منتشر می‌شود و در معرض حمایت خیرین قرار می‌گیرد. این تأیید با نام شما و زمان دقیق ثبت می‌شود.</span>
          </div>
          <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <button onClick="dpubConfirm" style="flex: 1 1 200px; height: 54px; border: 0; border-radius: 14px; background: #12805A; color: #fff; font-size: 15px; font-weight: 800; cursor: pointer; font-family: inherit;">تأیید و انتشار در سایت</button>
            <button onClick="dpubClose" style="height: 54px; padding: 0 18px; border: 1.5px solid #E3E6EA; border-radius: 14px; background: #fff; color: #5A6169; font-size: 13.5px; font-weight: 700; cursor: pointer; font-family: inherit;">انصراف</button>
          </div>
        </div>
      </div>
    </div>
</div>