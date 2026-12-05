<div class="dy-design-root">
<div style="display: grid; grid-template-columns: 262px minmax(0,1fr); min-height: 100vh;">
    @include('design.admin.sidebar')
    <main style="display: flex; flex-direction: column; min-width: 0;">
      <header style="min-height: 74px; background: #fff; border-bottom: 1px solid #EAECEF; display: flex; align-items: center; flex-wrap: wrap; gap: 16px; padding: 12px 26px; position: sticky; top: 0; z-index: 5;">
        <div style="display: flex; align-items: center; gap: 12px; min-width: 0;">
          <div style="flex: 0 0 46px; width: 46px; height: 46px; border-radius: 50%; overflow: hidden; position: relative; background: #F2F3F5; border: 1px solid #EAECEF;">
            <image-slot id="sp.slotId" shape="circle" fit="cover"></image-slot>
          </div>
          <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
            <span style="font-size: 17px; font-weight: 800; letter-spacing: -.3px;">sp.name</span>
            <span style="font-size: 12px; color: #9AA0A8;">sp.handle — sp.state — آخرین فعالیت: sp.last</span>
          </div>
        </div>
        <div style="margin-inline-start: auto; display: flex; gap: 9px; flex-wrap: wrap;">
          <button onClick="goSupportersBack" style="height: 42px; padding: 0 15px; border: 1.5px solid #E3E6EA; border-radius: 12px; background: #fff; color: #23262B; font-size: 13px; font-weight: 700; cursor: pointer;">→ فهرست پشتیبانان</button>
          <button style="height: 42px; padding: 0 16px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13px; font-weight: 800; cursor: pointer;">ارسال بسته رسانه‌ای</button>
        </div>
      </header>
      <div style="padding: 22px 26px 40px; display: flex; flex-direction: column; gap: 16px;">
        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px 20px; display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
          <span style="font-size: 16px; color: #4B45A8;">◉</span>
          <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0; flex: 1 1 220px;">
            <span style="font-size: 14.5px; font-weight: 800;">پیگیران این پشتیبان</span>
            <span style="font-size: 12px; color: #8A9099; line-height: 1.9;">spKeepersNote</span>
          </div>
          <div style="display: flex; gap: 7px; flex-wrap: wrap;">
            <div class="sc-for" list="spKeepers" as="k" hint-placeholder-count="1" data-sc="for">
              <div style="background: #F5F4FF; border: 1px solid #D5D2F5; border-radius: 12px; padding: 9px 12px; display: flex; flex-direction: column; gap: 3px;">
                <span style="font-size: 12.5px; font-weight: 800; color: #3B3690;">k.name — k.role</span>
                <span style="font-size: 10.5px; color: #8A85C8;">k.line</span>
              </div>
            </div>
          </div>
          <button onClick="spOpenKeepers" style="height: 42px; padding: 0 15px; border: 1.5px solid #D5D2F5; border-radius: 12px; background: #fff; color: #4B45A8; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">مدیریت پیگیران</button>
        </div>

        
          <div style="background: #FEF5F5; border: 2px solid #E5484D; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 12px;">
            <div style="display: flex; gap: 11px; flex-wrap: wrap; align-items: center;">
              <span style="font-size: 20px; color: #C43034;">⛔</span>
              <span style="font-size: 16px; font-weight: 800; color: #8E2226;">همکاری با این پشتیبان پایان یافته و دسترسی بسته شده است</span>
              <button onClick="spReopen" style="margin-inline-start: auto; height: 40px; padding: 0 15px; border: 1.5px solid #F0C9C9; border-radius: 11px; background: #fff; color: #8E2226; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">بازگشایی همکاری</button>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,210px),1fr)); gap: 11px;">
              <div style="background: #fff; border: 1px solid #F0C9C9; border-radius: 13px; padding: 12px 14px; display: flex; flex-direction: column; gap: 5px;">
                <span style="font-size: 11.5px; color: #B0797B; font-weight: 700;">دلیل پایان همکاری</span>
                <span style="font-size: 13px; font-weight: 800; color: #8E2226; line-height: 1.9;">spEndReason</span>
              </div>
              <div style="background: #fff; border: 1px solid #F0C9C9; border-radius: 13px; padding: 12px 14px; display: flex; flex-direction: column; gap: 5px;">
                <span style="font-size: 11.5px; color: #B0797B; font-weight: 700;">ثبت‌کننده</span>
                <span style="font-size: 13px; font-weight: 800; color: #8E2226;">spEndBy</span>
              </div>
              <div style="background: #fff; border: 1px solid #F0C9C9; border-radius: 13px; padding: 12px 14px; display: flex; flex-direction: column; gap: 5px;">
                <span style="font-size: 11.5px; color: #B0797B; font-weight: 700;">زمان ثبت</span>
                <span style="font-size: 13px; font-weight: 800; color: #8E2226;">spEndWhen</span>
              </div>
            </div>
            <div style="background: #fff; border: 1px solid #F0C9C9; border-radius: 13px; padding: 13px 15px; display: flex; flex-direction: column; gap: 6px;">
              <span style="font-size: 11.5px; color: #B0797B; font-weight: 700;">توضیح دقیق مدیر</span>
              <span style="font-size: 12.5px; color: #8C3236; line-height: 2.1; text-wrap: pretty;">spEndNote</span>
            </div>
          </div>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,170px),1fr)); gap: 12px;">
          <div class="sc-for" list="spStats" as="s" hint-placeholder-count="4" data-sc="for">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 16px; padding: 16px 18px; display: flex; flex-direction: column; gap: 5px;">
              <span style="font-size: 11.5px; color: #8A9099;">s.label</span>
              <span style="font-size: 22px; font-weight: 800; letter-spacing: -.5px; white-space: nowrap;">s.value</span>
              <span style="font-size: 11.5px; color: #9AA0A8;">s.note</span>
            </div>
          </div>
        </div>

        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
          <div class="sc-for" list="spTabs" as="t" hint-placeholder-count="4" data-sc="for">
            <button onClick="t.onClick" style="">t.label</button>
          </div>
        </div>

        
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,300px),1fr)); gap: 16px; align-items: start;">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 14px;">
              <span style="font-size: 15px; font-weight: 800;">عکس و معرفی</span>
              <div style="display: flex; gap: 14px; align-items: flex-start; flex-wrap: wrap;">
                <div style="flex: 0 0 92px; width: 92px; height: 92px; border-radius: 50%; overflow: hidden; position: relative; background: #F2F3F5; border: 1px solid #EAECEF;">
                  <image-slot id="sp.slotIdLarge" shape="circle" fit="cover"></image-slot>
                </div>
                <div style="display: flex; flex-direction: column; gap: 8px; min-width: 0; flex: 1 1 200px;">
                  <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">توضیحات نمایش عمومی</label>
                  <textarea rows="4" value="sp.bio" onChange="spOnBio" style="border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 11px 13px; font-size: 13px; line-height: 2.1; resize: vertical; font-family: inherit;"></textarea>
                  <div style="display: flex; gap: 9px; flex-wrap: wrap;">
                    <button onClick="spSaveBio" style="height: 42px; padding: 0 15px; border: 0; border-radius: 11px; background: #F4511E; color: #fff; font-size: 12.5px; font-weight: 800; cursor: pointer;">spSaveBioLabel</button>
                    <span style="font-size: 11.5px; color: #9AA0A8; align-self: center;">sp.bioCount</span>
                  </div>
                </div>
              </div>
              <div style="height: 1px; background: rgb(240, 241, 243);"></div>
              <span style="font-size: 15px; font-weight: 800;">لینک اختصاصی و عملکرد</span>
              <div style="display: flex; align-items: center; gap: 11px; background: #FAFAFB; border: 1px solid #EFF0F2; border-radius: 13px; padding: 13px 15px;">
                <span dir="ltr" style="font-size: 12.5px; font-weight: 700; color: #4B5158; min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">dastyari.org/s/sara</span>
                <button style="margin-inline-start: auto; height: 36px; padding: 0 12px; border: 1px solid #E3E6EA; border-radius: 10px; background: #fff; color: #6B7280; font-size: 11.5px; font-weight: 700; cursor: pointer;">کپی</button>
              </div>
              <div class="sc-for" list="spActivity" as="a" hint-placeholder-count="4" data-sc="for">
                <div style="display: flex; gap: 12px; align-items: flex-start; padding: 12px; border: 1px solid #F0F1F3; border-radius: 14px;">
                  <span style="flex: 0 0 58px; font-size: 11.5px; font-weight: 800; color: #D8420F;">a.when</span>
                  <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
                    <span style="font-size: 13px; font-weight: 800;">a.title</span>
                    <span style="font-size: 11.5px; color: #9AA0A8;">a.note</span>
                  </div>
                </div>
              </div>
            </div>
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 12px;">
              <span style="font-size: 15px; font-weight: 800;">قرارداد و مدارک</span>
              <div class="sc-for" list="spDocs" as="d" hint-placeholder-count="3" data-sc="for">
                <div style="display: flex; align-items: center; gap: 11px; padding: 12px; border: 1px solid #F0F1F3; border-radius: 14px;">
                  <div style="">d.icon</div>
                  <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
                    <span style="font-size: 12.5px; font-weight: 800;">d.title</span>
                    <span style="font-size: 11px; color: #9AA0A8;">d.meta</span>
                  </div>
                  <span style="">d.status</span>
                </div>
              </div>
            </div>
          </div>
        

        
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
            <div class="sc-for" list="spCampaigns" as="c" hint-placeholder-count="3" data-sc="for">
              <div style="display: flex; gap: 14px; align-items: center; flex-wrap: wrap; padding: 16px 20px; border-bottom: 1px solid #F4F5F7;">
                <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0; flex: 1 1 200px;">
                  <span style="font-size: 14px; font-weight: 800;">c.title</span>
                  <span style="font-size: 11.5px; color: #9AA0A8;">c.when — c.cases</span>
                </div>
                <span style="font-size: 14px; font-weight: 800; color: #12805A; white-space: nowrap;">c.raised</span>
                <span style="">c.state</span>
              </div>
            </div>
          </div>
        

        
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 12px;">
            <span style="font-size: 15px; font-weight: 800;">گزارش انتشار و بازخورد</span>
            <div class="sc-for" list="spActivity" as="a" hint-placeholder-count="4" data-sc="for">
              <div style="display: flex; gap: 12px; align-items: flex-start; padding: 13px; border: 1px solid #F0F1F3; border-radius: 14px;">
                <span style="flex: 0 0 58px; font-size: 11.5px; font-weight: 800; color: #D8420F;">a.when</span>
                <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
                  <span style="font-size: 13px; font-weight: 800;">a.title</span>
                  <span style="font-size: 11.5px; color: #9AA0A8;">a.note</span>
                </div>
              </div>
            </div>
          </div>
        

        
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,300px),1fr)); gap: 16px; align-items: start;">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 12px;">
              <span style="font-size: 15px; font-weight: 800;">دسترسی‌ها</span>
              <div class="sc-for" list="spPerms" as="p" hint-placeholder-count="3" data-sc="for">
                <div onClick="p.onClick" style="display: flex; align-items: center; gap: 12px; padding: 13px; border: 1px solid #F0F1F3; border-radius: 14px; cursor: pointer;">
                  <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
                    <span style="font-size: 13px; font-weight: 800;">p.title</span>
                    <span style="font-size: 11.5px; color: #9AA0A8;">p.note</span>
                  </div>
                  <span style=""><span style=""></span></span>
                </div>
              </div>
            </div>
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 12px;">
              <span style="font-size: 15px; font-weight: 800;">وضعیت همکاری</span>
              <div style="display: flex; flex-direction: column; gap: 7px;">
                <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">وضعیت</label>
                <select style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 12px; font-size: 13.5px; background: #fff; font-family: inherit;">
                  <option>فعال</option><option>در انتظار تمدید</option><option>موقتاً متوقف</option><option>پایان همکاری</option>
                </select>
              </div>
              <div style="background: #FEF5F5; border: 1px solid #F5C9C9; border-radius: 14px; padding: 14px; display: flex; flex-direction: column; gap: 8px;">
                <span style="font-size: 12.5px; font-weight: 800; color: #C43034;">پایان همکاری</span>
                <span style="font-size: 12px; color: #8C3236; line-height: 2;">با پایان همکاری، لینک اختصاصی غیرفعال می‌شود اما سابقه جذب و کمپین‌ها در گزارش‌ها باقی می‌ماند.</span>
                
                  <button onClick="spOpenEnd" style="align-self: flex-start; height: 42px; padding: 0 15px; border: 1.5px solid #F0D5C8; border-radius: 11px; background: #fff; color: #C43034; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit;">پایان همکاری و بستن دسترسی</button>
                
                
                  <button onClick="spReopen" style="align-self: flex-start; height: 42px; padding: 0 15px; border: 0; border-radius: 11px; background: #23262B; color: #fff; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit;">بازگشایی همکاری</button>
                
              </div>
            </div>
          </div>
        
      </div>
    </main>
  </div>

  
    <div style="position: fixed; inset: 0; z-index: 93; display: flex; align-items: center; justify-content: center; padding: 20px;">
      <div onClick="peClose" style="position: absolute; inset: 0; background: rgba(15,17,20,.62);"></div>
      <div style="position: relative; width: min(600px,100%); max-height: 100%; overflow-y: auto; background: #fff; border-radius: 22px; box-shadow: 0 40px 80px -30px rgba(0,0,0,.6);">
        <div style="padding: 18px 22px; border-bottom: 1px solid #EFF0F2; display: flex; align-items: center; gap: 12px; position: sticky; top: 0; background: #fff; z-index: 2;">
          <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
            <span style="font-size: 11.5px; font-weight: 800; color: #C43034;">peTarget</span>
            <span style="font-size: 17px; font-weight: 800; letter-spacing: -.4px;">پایان همکاری و بستن دسترسی</span>
          </div>
          <div onClick="peClose" style="margin-inline-start: auto; flex: 0 0 34px; width: 34px; height: 34px; border: 1px solid #EDEEF1; border-radius: 11px; display: flex; align-items: center; justify-content: center; color: #6B7280; cursor: pointer;">✕</div>
        </div>
        <div style="padding: 20px 22px 26px; display: flex; flex-direction: column; gap: 16px;">
          <span style="font-size: 13px; color: #5A6169; line-height: 2.1; text-wrap: pretty;">با ثبت پایان همکاری، لینک اختصاصی و دسترسی این پشتیبان بسته می‌شود؛ سابقه جذب و کمپین‌ها در گزارش‌ها باقی می‌ماند. دلیل، توضیح، نام شما و زمان دقیق ثبت و در فهرست پشتیبانان نمایش داده می‌شود.</span>
          <div style="display: flex; flex-direction: column; gap: 9px;">
            <span style="font-size: 13px; font-weight: 800; color: #8E2226;">۱ — دلیل پایان همکاری (الزامی، از دلایل تنظیمات)</span>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <div class="sc-for" list="peReasons" as="o" hint-placeholder-count="6" data-sc="for">
                <div onClick="o.onClick" style="">
                  <span style="">o.mark</span>
                  <span style="font-size: 13px; font-weight: 700; min-width: 0;">o.label</span>
                </div>
              </div>
            </div>
            <button onClick="peGoSettings" style="align-self: flex-start; height: 34px; padding: 0 11px; border: 1px solid #EDEEF1; border-radius: 10px; background: #fff; color: #5A6169; font-size: 11.5px; font-weight: 700; cursor: pointer; font-family: inherit; white-space: nowrap;">مدیریت این فهرست در تنظیمات ↗</button>
          </div>
          <div style="display: flex; flex-direction: column; gap: 7px; border-top: 1px solid #F2F3F5; padding-top: 14px;">
            <label style="font-size: 13px; font-weight: 800; color: #4B5158;">۲ — توضیح دقیق (الزامی — حداقل ۲۵ نویسه)</label>
            <textarea value="peNoteValue" onChange="peOnNote" placeholder="چه اتفاقی افتاد، چه بررسی‌هایی انجام شد و چرا همکاری پایان می‌یابد…" style="min-height: 104px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 11px 13px; font-size: 13px; font-family: inherit; line-height: 2; resize: vertical;"></textarea>
            <span style="">peNoteHint</span>
          </div>
          <label style="display: flex; gap: 10px; align-items: flex-start; background: #FEF5F5; border: 1px solid #F0C9C9; border-radius: 13px; padding: 13px 15px; cursor: pointer;">
            <input type="checkbox" checked="peConfirm" onChange="peToggleConfirm" style="margin-top: 4px;" />
            <span style="font-size: 12px; color: #8E2226; line-height: 2;">تأیید می‌کنم پایان همکاری با این پشتیبان به نام من ثبت و لینک اختصاصی او غیرفعال می‌شود.</span>
          </label>
          <button onClick="peSubmit" style="">peSubmitLabel</button>
        </div>
      </div>
    </div>
</div>