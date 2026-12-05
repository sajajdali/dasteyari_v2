<div class="dy-design-root">
<div style="display: flex; gap: 10px; flex-wrap: wrap;">
        <div class="sc-for" list="peopleSegChips" as="c" hint-placeholder-count="2" data-sc="for">
          <div onClick="c.onClick" style="">c.label<span style="">c.count</span></div>
        </div>
      </div>
      
        <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
          <span style="font-size: 12.5px; color: #8A9099;">peoplePager.info</span>
          <div style="margin-inline-start: auto; display: flex; gap: 7px; flex-wrap: wrap; align-items: center;">
            <button onClick="peoplePager.prev" style="min-width: 36px; height: 36px; border-radius: 11px; border: 1px solid #EDEEF1; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; cursor: pointer; font-family: inherit;">‹</button>
            <div class="sc-for" list="peoplePager.btns" as="b" hint-placeholder-count="2" data-sc="for">
              <button onClick="b.onClick" style="">b.label</button>
            </div>
            <button onClick="peoplePager.next" style="min-width: 36px; height: 36px; border-radius: 11px; border: 1px solid #EDEEF1; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; cursor: pointer; font-family: inherit;">›</button>
          </div>
        </div>
      
      <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,420px),1fr)); gap: 20px;">
        <div class="sc-for" list="peopleCards" as="p" hint-placeholder-count="4" data-sc="for">
          <div onClick="p.onOpen" style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 14px; cursor: pointer; transition: border-color .12s;" style-hover="border-color:#F4511E">
            <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
              <div style="flex: 0 0 46px; width: 46px; height: 46px; border-radius: 15px; background: #F5F6F8; color: #5A6169; display: flex; align-items: center; justify-content: center; font-size: 14px; font-weight: 800;">p.initials</div>
              <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
                <span style="font-size: 15px; font-weight: 800;">p.name</span>
                <span style="font-size: 11.5px; color: #9AA0A8;">p.type — p.city — p.code</span>
              </div>
              <span style="margin-inline-start: auto;">p.state</span>
            </div>
            <div style="font-size: 12.5px; color: #5A6169; line-height: 2; text-wrap: pretty;">p.story</div>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <div style="height: 7px; background: #F2F3F5; border-radius: 6px; overflow: hidden;"><span style=""></span></div>
              <div style="display: flex; justify-content: space-between; font-size: 11.5px; color: #9AA0A8;">
                <span>p.pctLabel تامین شده</span>
                <span>موعد بعدی: p.next</span>
              </div>
            </div>
            <div style="display: flex; gap: 22px; flex-wrap: wrap; padding-top: 12px; border-top: 1px solid #F2F3F5;">
              <div style="display: flex; flex-direction: column; gap: 3px;">
                <span style="font-size: 11px; color: #9AA0A8;">کمک شما</span>
                <span style="font-size: 15px; font-weight: 800;">p.given</span>
              </div>
              <div style="display: flex; flex-direction: column; gap: 3px;">
                <span style="font-size: 11px; color: #9AA0A8;">مدت حمایت</span>
                <span style="font-size: 15px; font-weight: 800;">p.months</span>
              </div>
              <button onClick="p.onOpen" style="margin-inline-start: auto; align-self: center; height: 38px; padding: 0 14px; border: 1px solid #EDEEF1; border-radius: 11px; background: #fff; color: #23262B; font-size: 12.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#F5F6F8">مشاهده پرونده</button>
            </div>
          </div>
        </div>
      </div>

      <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 20px; overflow: hidden; margin-top: 8px;">
        <div style="padding: 22px 24px; border-bottom: 1px solid #F0F1F3; display: flex; flex-direction: column; gap: 10px;">
          <div style="display: flex; gap: 11px; flex-wrap: wrap; align-items: center;">
            <span style="font-size: 19px; color: #D8420F;">♡</span>
            <span style="font-size: 18px; font-weight: 800; letter-spacing: -.4px;">sgTitle</span>
          </div>
          <span style="font-size: 13.5px; color: #5A6169; line-height: 2.1; text-wrap: pretty; max-width: 70ch;">sgLead</span>
        </div>

        
          <div style="margin: 16px 24px 0; background: #F7FBF9; border: 1px solid #BFE3D0; border-radius: 14px; padding: 14px 16px; display: flex; gap: 11px; flex-wrap: wrap; align-items: center;">
            <span style="font-size: 15px; color: #12805A;">✓</span>
            <span style="font-size: 12.5px; font-weight: 700; color: #0F6B4C; line-height: 1.9; min-width: 0; flex: 1 1 240px;">sgDoneText</span>
            <span onClick="sgClear" style="font-size: 12px; color: #5A6169; font-weight: 700; cursor: pointer;">بستن</span>
          </div>
        

        <div style="padding: 20px 24px; display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,300px),1fr)); gap: 16px;">
          <div class="sc-for" list="sgCards" as="p" hint-placeholder-count="3" data-sc="for">
            <div style="border: 1px solid #EFF0F2; border-radius: 16px; padding: 18px; display: flex; flex-direction: column; gap: 13px; background: #FBFBFC;">
              <div style="display: flex; gap: 11px; align-items: center; flex-wrap: wrap;">
                <div style="flex: 0 0 42px; width: 42px; height: 42px; border-radius: 14px; background: #fff; border: 1px solid #EFF0F2; color: #5A6169; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 800;">p.initials</div>
                <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
                  <span style="font-size: 14.5px; font-weight: 800;">p.name</span>
                  <span style="font-size: 11px; color: #9AA0A8;">p.type — p.city — p.code</span>
                </div>
                <span style="margin-inline-start: auto;">p.urgency</span>
              </div>
              <span style="font-size: 12.5px; color: #5A6169; line-height: 2; text-wrap: pretty;">p.story</span>
              <div style="display: flex; flex-direction: column; gap: 6px;">
                <div style="height: 7px; background: #F2F3F5; border-radius: 6px; overflow: hidden;"><span style=""></span></div>
                <div style="display: flex; justify-content: space-between; font-size: 11.5px; color: #9AA0A8;">
                  <span>p.pctLabel</span>
                  <span>باقی‌مانده: p.left از p.need</span>
                </div>
              </div>
              <div style="background: #fff; border: 1px solid #EFF0F2; border-radius: 12px; padding: 10px 12px; font-size: 11.5px; color: #8A3A1C; font-weight: 700; line-height: 1.9;">چرا این پرونده به شما پیشنهاد شد: p.why</div>
              <div style="display: flex; gap: 7px; flex-wrap: wrap;">
                <button onClick="p.onSupport" style="height: 40px; padding: 0 14px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">حمایت از این پرونده</button>
                <button onClick="p.onDetails" style="height: 40px; padding: 0 13px; border: 1.5px solid #E3E6EA; border-radius: 12px; background: #fff; color: #23262B; font-size: 12.5px; font-weight: 700; cursor: pointer; font-family: inherit; white-space: nowrap;">جزئیات بیشتر</button>
                <button onClick="p.onMark" style="height: 40px; padding: 0 13px; border: 1.5px solid #E3E6EA; border-radius: 12px; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; cursor: pointer; font-family: inherit; white-space: nowrap;">فعلاً نشان کن</button>
              </div>
            </div>
          </div>
        </div>

        <div style="padding: 0 24px 22px;">
          <div style="background: #FBFBFC; border: 1px solid #EFF0F2; border-radius: 14px; padding: 15px 17px; font-size: 12.5px; color: #787F88; line-height: 2.1; text-wrap: pretty;">sgNote</div>
        </div>
      </div>
</div>