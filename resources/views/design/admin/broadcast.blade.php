<div class="dy-design-root">
<div style="display: grid; grid-template-columns: 262px minmax(0,1fr); min-height: 100vh;">
    @include('design.admin.sidebar')
    <main style="display: flex; flex-direction: column; min-width: 0;">
      <header style="min-height: 74px; background: #fff; border-bottom: 1px solid #EAECEF; display: flex; align-items: center; flex-wrap: wrap; gap: 16px; padding: 12px 26px; position: sticky; top: 0; z-index: 5;">
        <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
          <span style="font-size: 18px; font-weight: 800; letter-spacing: -.4px;">اطلاع‌رسانی گروهی به خیرین</span>
          <span style="font-size: 12.5px; color: #8A9099;">معرفی یک نیازمند، معرفی کمپین یا پیام عمومی — با انتخاب دقیق مخاطب و کانال</span>
        </div>
        <button onClick="bcTest" style="margin-inline-start: auto; height: 44px; padding: 0 16px; border: 1.5px solid #E3E6EA; border-radius: 12px; background: #fff; color: #23262B; font-size: 13px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">bcTestLabel</button>
      </header>

      <div style="padding: 22px 26px 40px; display: flex; flex-direction: column; gap: 18px;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,190px),1fr)); gap: 12px;">
          <div class="sc-for" list="bcStats" as="s" hint-placeholder-count="4" data-sc="for">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 16px; padding: 15px 17px; display: flex; flex-direction: column; gap: 6px;">
              <span style="font-size: 11.5px; color: #8A9099;">s.label</span>
              <span style="font-size: 21px; font-weight: 800; letter-spacing: -.5px;">s.value</span>
              <span style="font-size: 11.5px; color: #9AA0A8;">s.note</span>
            </div>
          </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 11px;">
          <span style="font-size: 14px; font-weight: 800;">۱ — نوع اطلاع‌رسانی</span>
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,220px),1fr)); gap: 12px;">
            <div class="sc-for" list="bcModes" as="m" hint-placeholder-count="3" data-sc="for">
              <div onClick="m.onClick" style="">
                <div style="">m.icon</div>
                <span style="font-size: 14.5px; font-weight: 800;">m.title</span>
                <span style="font-size: 12px; color: #8A9099; line-height: 1.9;">m.note</span>
              </div>
            </div>
          </div>
        </div>

        
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 11px;">
            <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
              <span style="font-size: 14px; font-weight: 800;">۲ — کدام پرونده معرفی شود؟</span>
              <span style="font-size: 12px; color: #9AA0A8; margin-inline-start: auto;">bcCaseInfo</span>
            </div>
            <div style="display: flex; align-items: center; gap: 10px; height: 48px; background: #FBFBFC; border: 1.5px solid #E7E9EC; border-radius: 14px; padding: 0 14px;">
              <span style="color: #A9AEB6; font-size: 15px;">⌕</span>
              <input type="text" value="bcCaseQ" onChange="onBcCaseQ" placeholder="نام نیازمند، شماره موبایل، کد پرونده یا شهر…" style="border: 0; background: transparent; flex: 1; font-size: 13.5px; font-family: inherit;" />
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,300px),1fr)); gap: 9px;">
              <div class="sc-for" list="bcCaseRows" as="c" hint-placeholder-count="10" data-sc="for">
                <div onClick="c.onClick" style="">
                  <span style="">✓</span>
                  <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0; flex: 1 1 140px;">
                    <span style="font-size: 13px; font-weight: 800;">c.name</span>
                    <span style="font-size: 11.5px; color: #9AA0A8;">c.code — c.title — c.city</span>
                    <span style="font-size: 11.5px; color: #8A9099; direction: ltr; text-align: right;">c.phone</span>
                  </div>
                  <span style="font-size: 12.5px; font-weight: 800; color: #C43034; white-space: nowrap;">c.need</span>
                </div>
              </div>
            </div>
            <div style="display: flex; gap: 7px; flex-wrap: wrap; align-items: center; padding-top: 4px;">
              <button onClick="bcCasePrev" style="min-width: 36px; height: 36px; border-radius: 11px; border: 1px solid #EDEEF1; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; cursor: pointer; font-family: inherit;">‹</button>
              <div class="sc-for" list="bcCasePages" as="p" hint-placeholder-count="3" data-sc="for">
                <button onClick="p.onClick" style="">p.label</button>
              </div>
              <button onClick="bcCaseNext" style="min-width: 36px; height: 36px; border-radius: 11px; border: 1px solid #EDEEF1; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; cursor: pointer; font-family: inherit;">›</button>
            </div>
          </div>
        

        
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 11px;">
            <span style="font-size: 14px; font-weight: 800;">۲ — کدام کمپین معرفی شود؟</span>
            <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,240px),1fr)); gap: 9px;">
              <div class="sc-for" list="bcCampaignOptions" as="c" hint-placeholder-count="5" data-sc="for">
                <button onClick="c.onClick" style="">c.label</button>
              </div>
            </div>
          </div>
        

        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 12px;">
          <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
            <span style="font-size: 14px; font-weight: 800;">۳ — مخاطب</span>
            <span style="font-size: 12px; color: #9AA0A8; margin-inline-start: auto;">موضوع: bcTargetLabel</span>
          </div>
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,230px),1fr)); gap: 10px;">
            <div class="sc-for" list="bcAudiences" as="a" hint-placeholder-count="7" data-sc="for">
              <div onClick="a.onClick" style="">
                <span style="">✓</span>
                <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
                  <span style="font-size: 13px; font-weight: 800;">a.label</span>
                  <span style="font-size: 11.5px; color: #9AA0A8; line-height: 1.8;">a.note</span>
                </div>
                <span style="font-size: 12px; font-weight: 800; color: #5A6169; margin-inline-start: auto; white-space: nowrap;">a.n</span>
              </div>
            </div>
          </div>
          
            <div style="display: flex; flex-direction: column; gap: 11px; background: #FBFBFC; border: 1px solid #EFF0F2; border-radius: 16px; padding: 15px;">
              <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                <span style="font-size: 13px; font-weight: 800;">دسته کمک مورد علاقه خیرین</span>
                <button onClick="bcGoGroupSettings" style="margin-inline-start: auto; height: 32px; padding: 0 11px; border: 1px solid #EDEEF1; border-radius: 10px; background: #fff; color: #5A6169; font-size: 11.5px; font-weight: 700; cursor: pointer; font-family: inherit;" style-hover="background:#F5F6F8">ویرایش دسته‌ها در تنظیمات</button>
              </div>
              <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,215px),1fr)); gap: 9px;">
                <div class="sc-for" list="bcGroupChips" as="g" hint-placeholder-count="7" data-sc="for">
                  <div onClick="g.onClick" style="">
                    <span style="">g.icon</span>
                    <span style="">g.label</span>
                    <span style="margin-inline-start: auto; font-size: 11px; color: #9AA0A8; white-space: nowrap;">g.count</span>
                  </div>
                </div>
              </div>
              <span style="font-size: 11.5px; color: #787F88; line-height: 1.9; text-wrap: pretty;">bcGroupNote</span>
            </div>
          
          
            <input type="text" value="bcOneValue" onChange="onBcOne" placeholder="نام یا شماره موبایل خیر…" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 14px; font-size: 13.5px; font-family: inherit;" />
          
        </div>

        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 11px;">
          <span style="font-size: 14px; font-weight: 800;">۴ — کانال ارسال</span>
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,180px),1fr)); gap: 10px;">
            <div class="sc-for" list="bcChannels" as="c" hint-placeholder-count="4" data-sc="for">
              <div onClick="c.onClick" style="">
                <span style="">c.label</span>
                <span style="font-size: 11.5px; color: #9AA0A8; line-height: 1.8;">c.note</span>
              </div>
            </div>
          </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,320px),1fr)); gap: 16px; align-items: start;">
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 12px;">
            <span style="font-size: 14px; font-weight: 800;">۵ — متن پیام</span>
            <input type="text" value="bcTitleValue" onChange="onBcTitle" placeholder="عنوان (برای اعلان پنل و رایانامه)" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 14px; font-size: 13.5px; font-weight: 700; font-family: inherit;" />
            <textarea rows="5" value="bcBodyValue" onChange="onBcBody" placeholder="متن پیام…" style="border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 12px 14px; font-size: 13.5px; line-height: 2.1; resize: vertical; font-family: inherit;"></textarea>
            <span style="font-size: 11.5px; color: #9AA0A8;">bcLenNote</span>
            <div style="display: flex; flex-direction: column; gap: 8px; border-top: 1px solid #F2F3F5; padding-top: 12px;">
              <span style="font-size: 12.5px; font-weight: 800; color: #4B5158;">نمونه‌های آماده</span>
              <div class="sc-for" list="bcTemplates" as="t" hint-placeholder-count="3" data-sc="for">
                <button onClick="t.onClick" style="">t.label</button>
              </div>
            </div>
          </div>

          <div style="display: flex; flex-direction: column; gap: 16px;">
            <div style="background: #15181D; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 11px;">
              <span style="font-size: 12px; font-weight: 800; color: rgba(255,255,255,.5);">پیش‌نمایش پیام برای خیر</span>
              <div style="background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.13); border-radius: 14px; padding: 15px; display: flex; flex-direction: column; gap: 8px;">
                <span style="font-size: 14px; font-weight: 800; color: #fff;">bcPreviewTitle</span>
                <span style="font-size: 12.5px; color: rgba(255,255,255,.72); line-height: 2.1; text-wrap: pretty;">bcPreviewBody</span>
                <span style="font-size: 11px; color: rgba(255,255,255,.4);">مجمع دست یاری — لغو: dastyari.ir/off</span>
              </div>
            </div>

            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 11px;">
              <span style="font-size: 14px; font-weight: 800;">۶ — زمان ارسال</span>
              <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                <div class="sc-for" list="bcWhenOptions" as="w" hint-placeholder-count="4" data-sc="for">
                  <button onClick="w.onClick" style="">w.label</button>
                </div>
              </div>
              <div style="display: flex; flex-direction: column; gap: 8px; border-top: 1px solid #F2F3F5; padding-top: 12px;">
                <div class="sc-for" list="bcSummary" as="s" hint-placeholder-count="6" data-sc="for">
                  <div style="display: flex; gap: 10px; align-items: center;">
                    <span style="font-size: 12px; color: #8A9099;">s.label</span>
                    <span style="margin-inline-start: auto; font-size: 12.5px; font-weight: 800; text-align: left;">s.value</span>
                  </div>
                </div>
              </div>
              <button onClick="bcSend" style="">bcSendLabel</button>
            </div>
          </div>
        </div>

        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
          <div style="padding: 15px 18px; border-bottom: 1px solid #F0F1F3; font-size: 14px; font-weight: 800;">اطلاع‌رسانی‌های ارسال‌شده — برای دیدن وضعیت ارسال کلیک کنید</div>
          <div class="sc-for" list="bcSentRows" as="h" hint-placeholder-count="4" data-sc="for">
            <div onClick="h.onOpen" style="padding: 14px 18px; border-bottom: 1px solid #F4F5F7; display: flex; gap: 12px; flex-wrap: wrap; align-items: center; cursor: pointer;" style-hover="background:#FCFCFD">
              <div style="display: flex; flex-direction: column; gap: 6px; min-width: 0; flex: 1 1 240px;">
                <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
                  <span style="font-size: 13.5px; font-weight: 800;">h.title</span>
                  <span style="">h.mode</span>
                  <span style="">h.stateLabel</span>
                </div>
                <span style="font-size: 11.5px; color: #9AA0A8;">h.when — h.to — h.channels</span>
                <div style="height: 7px; border-radius: 20px; background: #F2F3F5; overflow: hidden; max-width: 320px;"><span style=""></span></div>
              </div>
              <div style="display: flex; gap: 18px; flex-wrap: wrap; align-items: center;">
                <div style="display: flex; flex-direction: column; gap: 3px;">
                  <span style="font-size: 10.5px; color: #9AA0A8;">ارسال‌شده</span>
                  <span style="font-size: 13px; font-weight: 800; white-space: nowrap;">h.progress</span>
                </div>
                <div style="display: flex; flex-direction: column; gap: 3px;">
                  <span style="font-size: 10.5px; color: #9AA0A8;">نتیجه</span>
                  <span style="font-size: 13px; font-weight: 800; color: #12805A; white-space: nowrap;">h.result</span>
                </div>
                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                  
                    <button onClick="h.onStop" style="height: 34px; padding: 0 12px; border: 1.5px solid #F3D9A8; border-radius: 10px; background: #FFF8EE; color: #B26A00; font-size: 12px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">⏸ توقف</button>
                  
                  <button onClick="h.onDelete" style="height: 34px; padding: 0 12px; border: 1.5px solid #F5C9C9; border-radius: 10px; background: #fff; color: #C43034; font-size: 12px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">✕ حذف</button>
                </div>
                <span style="font-size: 12.5px; font-weight: 800; color: #F4511E; white-space: nowrap;">جزئیات ←</span>
              </div>
            </div>
          </div>
        </div>

        
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 11px;">
            <span style="font-size: 14px; font-weight: 800;">سابقه توقف و حذف اطلاع‌رسانی‌ها</span>
            <div class="sc-for" list="bcActLog" as="l" hint-placeholder-count="1" data-sc="for">
              <div style="">
                <span style="font-size: 13px; font-weight: 800;">l.title</span>
                <span style="font-size: 12px; font-weight: 700; color: #5A6169; line-height: 1.9;">l.reason</span>
                <span style="font-size: 12px; color: #5A6169; line-height: 1.95; text-wrap: pretty;">l.desc</span>
                <span style="font-size: 11.5px; color: #8A9099; line-height: 1.9;">l.who</span>
              </div>
            </div>
          </div>
        
      </div>
    </main>
  </div>
</div>