<div class="dy-design-root">
<div style="display: grid; grid-template-columns: 262px minmax(0,1fr); min-height: 100vh;">
    @include('design.admin.sidebar')
    <main style="display: flex; flex-direction: column; min-width: 0;">
      <header style="min-height: 74px; background: #fff; border-bottom: 1px solid #EAECEF; display: flex; align-items: center; flex-wrap: wrap; gap: 16px; padding: 12px 26px; position: sticky; top: 0; z-index: 5;">
        <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
          <span style="font-size: 17px; font-weight: 800; letter-spacing: -.3px;">وظایف کارمندان</span>
          <span style="font-size: 12px; color: #9AA0A8;">tkOpenCount وظیفه باز — tkDoneCount انجام‌شده — tkStaffCount کارمند فعال</span>
        </div>
        <div style="margin-inline-start: auto; display: flex; gap: 8px; flex-wrap: wrap;">
          <div class="sc-for" list="tkTabs" as="t" hint-placeholder-count="2" data-sc="for">
            <button onClick="t.onClick" style="">t.label</button>
          </div>
        </div>
      </header>

      <div style="padding: 22px 26px 40px; display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,420px),1fr)); gap: 18px; align-items: start;">
        <div style="">
          <span style="font-size: 18px;">⚑</span>
          <span style="">tkLateNote</span>
        </div>

        
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
            <div style="padding: 17px 20px; border-bottom: 1px solid #F0F1F3; font-size: 15px; font-weight: 800;">کارمندان پنل</div>
            <div style="padding: 16px; display: flex; flex-direction: column; gap: 9px;">
              <div class="sc-for" list="tkStaffCards" as="s" hint-placeholder-count="5" data-sc="for">
                <div onClick="s.onClick" style="">
                  <div style="">s.initials</div>
                  <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0; flex: 1 1 140px;">
                    <span style="font-size: 13.5px; font-weight: 800;">s.name</span>
                    <span style="font-size: 11.5px; color: #9AA0A8;">s.role — s.counts</span>
                  </div>
                  <div style="display: flex; flex-direction: column; gap: 5px; align-items: flex-end;">
                    <span style="">s.lateLabel</span>
                    
                      <span style="font-size: 10.5px; font-weight: 800; color: #C43034;">s.warnLabel</span>
                    
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
            <div style="padding: 17px 20px; border-bottom: 1px solid #F0F1F3; display: flex; gap: 11px; flex-wrap: wrap; align-items: center;">
              <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
                <span style="font-size: 15px; font-weight: 800;">وظایف tkSelName</span>
                <span style="font-size: 11.5px; color: #9AA0A8;">tkSelRole — tkSelSummary</span>
              </div>
              <div style="margin-inline-start: auto; display: flex; gap: 7px; flex-wrap: wrap;">
                <button onClick="tkAssignTo" style="height: 38px; padding: 0 13px; border: 0; border-radius: 11px; background: #F4511E; color: #fff; font-size: 12px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">+ وظیفه جدید</button>
                <button onClick="tkOpenWarn" style="height: 38px; padding: 0 13px; border: 1.5px solid #F5C9C9; border-radius: 11px; background: #fff; color: #C43034; font-size: 12px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">پیام / اخطار</button>
              </div>
            </div>
            <div class="sc-for" list="tkSelRows" as="t" hint-placeholder-count="3" data-sc="for">
              <div style="">
                <div style="display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
                  <span style="font-size: 14px; font-weight: 800; min-width: 0;">t.title</span>
                  <span style="">t.prLabel</span>
                  <span style="">t.stLabel</span>
                  <span style="">t.dueLabel</span>
                </div>
                <span style="font-size: 11.5px; color: #8A9099; line-height: 1.9;">t.line</span>
                <span style="font-size: 12.5px; color: #4B5158; line-height: 2.1; text-wrap: pretty;">t.note</span>
                <div style="display: flex; gap: 7px; flex-wrap: wrap;">
                  <button onClick="t.onProgress" style="height: 34px; padding: 0 12px; border: 1px solid #EDEEF1; border-radius: 10px; background: #fff; color: #3B4EA0; font-size: 11.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">در حال انجام</button>
                  <button onClick="t.onDone" style="height: 34px; padding: 0 12px; border: 0; border-radius: 10px; background: #12805A; color: #fff; font-size: 11.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">✓ انجام شد</button>
                  
                    <button onClick="t.onReopen" style="height: 34px; padding: 0 12px; border: 1px solid #EDEEF1; border-radius: 10px; background: #fff; color: #8A9099; font-size: 11.5px; font-weight: 700; cursor: pointer; font-family: inherit; white-space: nowrap;">بازگشایی</button>
                  
                </div>
              </div>
            </div>
            
              <div style="padding: 26px 20px; font-size: 13px; color: #9AA0A8; line-height: 2; text-align: center;">برای این کارمند وظیفه‌ای ثبت نشده است.</div>
            
            
              <div style="padding: 16px 20px; display: flex; flex-direction: column; gap: 9px; background: #FEFAFA; border-top: 1px solid #F5C9C9;">
                <span style="font-size: 13px; font-weight: 800; color: #8E2226;">اخطارها و پیام‌های ثبت‌شده</span>
                <div class="sc-for" list="tkSelWarns" as="w" hint-placeholder-count="1" data-sc="for">
                  <div style="background: #fff; border: 1px solid #F0C9C9; border-radius: 13px; padding: 12px 14px; display: flex; flex-direction: column; gap: 6px;">
                    <div style="display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
                      <span style="">w.level</span>
                      <span style="font-size: 11px; color: #9AA0A8; margin-inline-start: auto;">w.line</span>
                    </div>
                    <span style="font-size: 12.5px; color: #4B5158; line-height: 2.1; text-wrap: pretty;">w.text</span>
                  </div>
                </div>
              </div>
            
          </div>
        

        
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 14px;">
            <span style="font-size: 15px; font-weight: 800;">محول کردن وظیفه جدید</span>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 800; color: #4B5158;">عنوان وظیفه</label>
              <input type="text" value="tkNewTitle" onChange="onTkTitle" placeholder="مثلاً تماس با خیرین معوق بالای ۱۰ روز" style="height: 48px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13.5px; font-family: inherit;" />
            </div>
            <div style="display: flex; flex-direction: column; gap: 8px;">
              <span style="font-size: 12.5px; font-weight: 800; color: #4B5158;">کارمند مسئول (چند نفر ممکن است)</span>
              <div class="sc-for" list="tkStaffOpts" as="s" hint-placeholder-count="5" data-sc="for">
                <div onClick="s.onClick" style="">
                  <span style="">s.mark</span>
                  <div style="display: flex; flex-direction: column; gap: 2px; min-width: 0;">
                    <span style="font-size: 12.5px; font-weight: 800;">s.label</span>
                    <span style="font-size: 11px; color: #9AA0A8;">s.role</span>
                  </div>
                </div>
              </div>
              <span style="font-size: 11.5px; font-weight: 700; color: #8A9099;">tkPickedNote</span>
            </div>
            <div style="display: flex; flex-direction: column; gap: 8px;">
              <span style="font-size: 12.5px; font-weight: 800; color: #4B5158;">اولویت</span>
              <div style="display: flex; gap: 7px; flex-wrap: wrap;">
                <div class="sc-for" list="tkPrOpts" as="p" hint-placeholder-count="3" data-sc="for">
                  <button onClick="p.onClick" style="">p.label</button>
                </div>
              </div>
            </div>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 800; color: #4B5158;">مهلت انجام</label>
              <input type="text" value="tkNewDue" onChange="onTkDue" placeholder="مثلاً امروز یا ۲ شهریور ۱۴۰۵" style="height: 48px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13.5px; font-family: inherit;" />
            </div>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 800; color: #4B5158;">شرح وظیفه (حداقل ۱۵ نویسه)</label>
              <textarea value="tkNewNote" onChange="onTkNote" placeholder="دقیقاً چه کاری باید انجام شود و نتیجه کجا ثبت شود…" style="min-height: 96px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 11px 13px; font-size: 13px; font-family: inherit; line-height: 2; resize: vertical;"></textarea>
            </div>
            <button onClick="tkSubmit" style="">tkSubmitLabel</button>
          </div>

          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
            <div style="padding: 17px 20px; border-bottom: 1px solid #F0F1F3; font-size: 15px; font-weight: 800;">همه وظایف محول‌شده</div>
            <div class="sc-for" list="taskAllRows" as="t" hint-placeholder-count="0" data-sc="for">
              <div style="padding: 15px 20px; border-bottom: 1px solid #F4F5F7; display: flex; flex-direction: column; gap: 9px;">
                <div style="display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
                  <span style="font-size: 14px; font-weight: 800; min-width: 0;">t.title</span>
                  <span style="">t.prLabel</span>
                  <span style="">t.stLabel</span>
                  <span style="">t.dueLabel</span>
                </div>
                <span style="font-size: 11.5px; color: #8A9099; line-height: 1.9;">t.line</span>
                <span style="font-size: 12.5px; color: #4B5158; line-height: 2.1; text-wrap: pretty;">t.note</span>
                <div style="display: flex; gap: 7px; flex-wrap: wrap;">
                  <button onClick="t.onProgress" style="height: 34px; padding: 0 12px; border: 1px solid #EDEEF1; border-radius: 10px; background: #fff; color: #3B4EA0; font-size: 11.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">در حال انجام</button>
                  <button onClick="t.onDone" style="height: 34px; padding: 0 12px; border: 0; border-radius: 10px; background: #12805A; color: #fff; font-size: 11.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">✓ انجام شد</button>
                  
                    <button onClick="t.onReopen" style="height: 34px; padding: 0 12px; border: 1px solid #EDEEF1; border-radius: 10px; background: #fff; color: #8A9099; font-size: 11.5px; font-weight: 700; cursor: pointer; font-family: inherit; white-space: nowrap;">بازگشایی</button>
                  
                </div>
              </div>
            </div>
          </div>
        

        
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 14px;">
            <span style="font-size: 15px; font-weight: 800;">پیام به کارمندان</span>
            <label style="display: flex; gap: 10px; align-items: center; background: #F5F4FF; border: 1px solid #D5D2F5; border-radius: 13px; padding: 12px 14px; cursor: pointer;">
              <input type="checkbox" checked="msAllOn" onChange="msToggleAll" />
              <span style="font-size: 12.5px; font-weight: 800; color: #3B3690;">ارسال گروهی به همه کارمندان</span>
            </label>
            <div style="display: flex; flex-direction: column; gap: 8px;">
              <span style="font-size: 12.5px; font-weight: 800; color: #4B5158;">گیرندگان</span>
              <div class="sc-for" list="msStaffOpts" as="s" hint-placeholder-count="5" data-sc="for">
                <div onClick="s.onClick" style="">
                  <span style="">s.mark</span>
                  <div style="display: flex; flex-direction: column; gap: 2px; min-width: 0;">
                    <span style="font-size: 12.5px; font-weight: 800;">s.label</span>
                    <span style="font-size: 11px; color: #9AA0A8;">s.role</span>
                  </div>
                </div>
              </div>
              <span style="font-size: 11.5px; font-weight: 700; color: #8A9099;">msCountNote</span>
            </div>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 800; color: #4B5158;">موضوع</label>
              <input type="text" value="msSubject" onChange="onMsSubject" placeholder="مثلاً تغییر سقف تعهد ماهانه" style="height: 48px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13.5px; font-family: inherit;" />
            </div>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 800; color: #4B5158;">متن پیام</label>
              <textarea value="msText" onChange="onMsText" placeholder="متن پیام برای کارمندان…" style="min-height: 110px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 11px 13px; font-size: 13px; font-family: inherit; line-height: 2; resize: vertical;"></textarea>
            </div>
            <button onClick="msSubmit" style="">msSubmitLabel</button>
          </div>

          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
            <div style="padding: 17px 20px; border-bottom: 1px solid #F0F1F3; font-size: 15px; font-weight: 800;">پیام‌های ارسال‌شده</div>
            <div class="sc-for" list="msRows" as="m" hint-placeholder-count="2" data-sc="for">
              <div style="padding: 15px 20px; border-bottom: 1px solid #F4F5F7; display: flex; flex-direction: column; gap: 8px;">
                <div style="display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
                  <span style="font-size: 13.5px; font-weight: 800; min-width: 0;">m.subject</span>
                  <span style="">m.kindLabel</span>
                </div>
                <span style="font-size: 11.5px; color: #8A9099; line-height: 1.9;">m.line</span>
                <span style="font-size: 12.5px; color: #4B5158; line-height: 2.1; text-wrap: pretty;">m.text</span>
              </div>
            </div>
          </div>
        
      </div>
    </main>
  </div>
</div>