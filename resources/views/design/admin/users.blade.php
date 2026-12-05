<div class="dy-design-root">
<div style="display: grid; grid-template-columns: 262px minmax(0,1fr); min-height: 100vh;">
    @include('design.admin.sidebar')
    <main style="display: flex; flex-direction: column; min-width: 0;">
      <header style="min-height: 74px; background: #fff; border-bottom: 1px solid #EAECEF; display: flex; align-items: center; flex-wrap: wrap; gap: 16px; padding: 12px 26px; position: sticky; top: 0; z-index: 5;">
        <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
          <span style="font-size: 18px; font-weight: 800; letter-spacing: -.4px;">کاربران پرسنل و سطوح دسترسی</span>
          <span style="font-size: 12.5px; color: #8A9099;">برای هر بخش، چهار دسترسی جداگانه: مشاهده، ایجاد، ویرایش و حذف</span>
        </div>
        <button onClick="usOpenNew" style="margin-inline-start: auto; height: 44px; padding: 0 16px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13.5px; font-weight: 800; cursor: pointer; white-space: nowrap;">+ کاربر جدید</button>
      </header>

      <div style="padding: 22px 26px 40px; display: flex; flex-direction: column; gap: 16px;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,180px),1fr)); gap: 12px;">
          <div class="sc-for" list="usStats" as="s" hint-placeholder-count="4" data-sc="for">
            <div style="">
              <span style="font-size: 11.5px; color: #8A9099;">s.label</span>
              <span style="">s.value</span>
              <span style="font-size: 11.5px; color: #9AA0A8;">s.note</span>
            </div>
          </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,290px),1fr)); gap: 16px; align-items: start;">
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 11px;">
            <span style="font-size: 15px; font-weight: 800;">کاربران پرسنل</span>
            <div class="sc-for" list="usRows" as="u" hint-placeholder-count="6" data-sc="for">
              <div onClick="u.onClick" style="">
                <div style="">u.initials</div>
                <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0; flex: 1 1 130px;">
                  <span style="font-size: 13.5px; font-weight: 800;">u.name</span>
                  <span style="font-size: 11px; color: #9AA0A8;">u.role — u.permCount</span>
                </div>
                <span style="">u.stateLabel</span>
              </div>
            </div>
          </div>

          <div style="display: flex; flex-direction: column; gap: 16px; grid-column: span 2; min-width: 0;">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 16px;">
              <div style="display: flex; gap: 13px; align-items: center; flex-wrap: wrap;">
                <div style="flex: 0 0 46px; width: 46px; height: 46px; border-radius: 14px; background: #FEF1EC; color: #D8420F; display: flex; align-items: center; justify-content: center; font-size: 13.5px; font-weight: 800;">usSelInitials</div>
                <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
                  <span style="font-size: 16px; font-weight: 800;">usSelName</span>
                  <span style="font-size: 11.5px; color: #9AA0A8;">usSelMeta</span>
                </div>
                <div style="margin-inline-start: auto; display: flex; flex-direction: column; gap: 6px; min-width: 0;">
                  <label style="font-size: 11.5px; font-weight: 700; color: #4B5158;">نقش (قالب دسترسی)</label>
                  <select value="usRole" onChange="usOnRole" style="height: 44px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 12px; font-size: 13px; background: #fff; font-weight: 700; font-family: inherit;">
                    <div class="sc-for" list="usRoleOptions" as="r" hint-placeholder-count="6" data-sc="for">
                      <option value="r">r</option>
                    </div>
                  </select>
                </div>
              </div>
              <div style="display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
                <span style="font-size: 12.5px; font-weight: 800; color: #12805A;">usPermSummary</span>
                <div style="margin-inline-start: auto; display: flex; gap: 7px; flex-wrap: wrap;">
                  <button onClick="usAllView" style="height: 38px; padding: 0 12px; border: 1px solid #EDEEF1; border-radius: 11px; background: #fff; color: #5A6169; font-size: 11.5px; font-weight: 700; cursor: pointer;">فقط مشاهده همه</button>
                  <button onClick="usAllFull" style="height: 38px; padding: 0 12px; border: 1px solid #EDEEF1; border-radius: 11px; background: #fff; color: #5A6169; font-size: 11.5px; font-weight: 700; cursor: pointer;">دسترسی کامل</button>
                  <button onClick="usClearAll" style="height: 38px; padding: 0 12px; border: 1px solid #F5C9C9; border-radius: 11px; background: #fff; color: #C43034; font-size: 11.5px; font-weight: 700; cursor: pointer;">حذف همه</button>
                  <button onClick="usResetRole" style="height: 38px; padding: 0 12px; border: 1px solid #EDEEF1; border-radius: 11px; background: #fff; color: #5A6169; font-size: 11.5px; font-weight: 700; cursor: pointer;">بازگردانی به نقش</button>
                </div>
              </div>

              <div style="border: 1px solid #EFF0F2; border-radius: 16px; overflow: hidden;">
                <div style="display: grid; grid-template-columns: minmax(120px,1.6fr) repeat(4,minmax(58px,1fr)); gap: 8px; align-items: center; padding: 12px 16px; background: #FAFAFB; border-bottom: 1px solid #EFF0F2;">
                  <span style="font-size: 12px; font-weight: 800; color: #5A6169;">بخش</span>
                  <div class="sc-for" list="usActionHeads" as="a" hint-placeholder-count="4" data-sc="for">
                    <span style="font-size: 11.5px; font-weight: 800; color: #5A6169; text-align: center;">a.label</span>
                  </div>
                </div>
                <div class="sc-for" list="usPermRows" as="r" hint-placeholder-count="13" data-sc="for">
                  <div style="">
                    <span style="font-size: 12.5px; font-weight: 700; min-width: 0;">r.label</span>
                    <div class="sc-for" list="r.cells" as="c" hint-placeholder-count="4" data-sc="for">
                      <div onClick="c.onClick" style="">c.mark</div>
                    </div>
                  </div>
                </div>
              </div>

              <div style="display: flex; gap: 10px; align-items: flex-start; background: #FFF6F2; border: 1px solid #F7CDBB; border-radius: 14px; padding: 13px 15px;">
                <span style="color: #D8420F; font-weight: 800;">؟</span>
                <span style="font-size: 12px; color: #8A3A1C; line-height: 2;">انتخاب «ایجاد»، «ویرایش» یا «حذف» به‌طور خودکار «مشاهده» را هم فعال می‌کند. اگر «مشاهده» را بردارید، همه دسترسی‌های آن بخش حذف می‌شود و آن بخش در نوار کنار کاربر دیده نمی‌شود.</span>
              </div>
              <button onClick="usSave" style="height: 54px; border: 0; border-radius: 14px; background: #F4511E; color: #fff; font-size: 15px; font-weight: 800; cursor: pointer;">usSaveLabel</button>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>

  
    <div style="position: fixed; inset: 0; z-index: 90; display: flex; align-items: center; justify-content: center; padding: 20px;">
      <div onClick="usCloseNew" style="position: absolute; inset: 0; background: rgba(15,17,20,.62);"></div>
      <div style="position: relative; width: min(540px,100%); max-height: 100%; overflow-y: auto; background: #fff; border-radius: 22px; box-shadow: 0 40px 80px -30px rgba(0,0,0,.6);">
        <div style="padding: 18px 22px; border-bottom: 1px solid #EFF0F2; display: flex; align-items: center; gap: 12px;">
          <span style="font-size: 17px; font-weight: 800; letter-spacing: -.4px;">کاربر پرسنل جدید</span>
          <div onClick="usCloseNew" style="margin-inline-start: auto; flex: 0 0 34px; width: 34px; height: 34px; border: 1px solid #EDEEF1; border-radius: 11px; display: flex; align-items: center; justify-content: center; color: #6B7280; cursor: pointer;">✕</div>
        </div>
        <div style="padding: 20px 22px 26px; display: flex; flex-direction: column; gap: 14px;">
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,150px),1fr)); gap: 12px;">
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">نام و نام خانوادگی</label>
              <input type="text" placeholder="مثلاً مریم احمدی" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13.5px; font-family: inherit;" />
            </div>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">شماره موبایل (ورود با کد)</label>
              <input type="tel" placeholder="۰۹۱۲۳۴۵۶۷۸۹" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13.5px; font-family: inherit;" />
            </div>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">رایانامه سازمانی</label>
              <input type="text" placeholder="name@dastyari.org" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13.5px; font-family: inherit;" />
            </div>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">کلمه عبور</label>
              <input type="password" value="usNewPass" onChange="usOnPass" placeholder="حداقل ۸ کاراکتر" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13.5px; font-family: inherit;" />
              <span style="">usPassHint</span>
            </div>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">تکرار کلمه عبور</label>
              <input type="password" value="usNewPass2" onChange="usOnPass2" placeholder="تکرار کلمه عبور" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13.5px; font-family: inherit;" />
              <span style="">usMatchHint</span>
            </div>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">نقش (دسترسی‌ها از نقش گرفته می‌شود)</label>
              <select value="usNewRole" onChange="usOnNewRole" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 12px; font-size: 13.5px; background: #fff; font-family: inherit;">
                <div class="sc-for" list="usRoleOptions" as="r" hint-placeholder-count="6" data-sc="for">
                  <option value="r">r</option>
                </div>
              </select>
            </div>
          </div>
          <div style="background: #F7FBF9; border: 1px solid #DFF0E7; border-radius: 14px; padding: 14px 16px; display: flex; flex-direction: column; gap: 10px;">
            <span style="font-size: 12.5px; font-weight: 800; color: #12805A;">usNewPermSummary</span>
            <div style="display: flex; gap: 6px; flex-wrap: wrap;">
              <div class="sc-for" list="usNewPermChips" as="c" hint-placeholder-count="5" data-sc="for">
                <span style="font-size: 11px; font-weight: 700; background: #fff; border: 1px solid #DFF0E7; color: #3F6B57; padding: 5px 10px; border-radius: 9px;">c.label</span>
              </div>
            </div>
            <span style="font-size: 11.5px; color: #3F6B57; line-height: 2;">همین دسترسی‌ها به کاربر داده می‌شود و بعداً در صفحه کاربران قابل تغییر است.</span>
            <label style="display: flex; gap: 9px; align-items: flex-start; font-size: 11.5px; color: #3F6B57; line-height: 2;">
              <input type="checkbox" checked="usForceChange" onChange="usToggleForce" style="margin-top: 5px;" />
              <span>کاربر در اولین ورود، کلمه عبور را خودش تغییر دهد.</span>
            </label>
          </div>
          <button onClick="usNewSave" style="height: 54px; border: 0; border-radius: 14px; background: #F4511E; color: #fff; font-size: 15px; font-weight: 800; cursor: pointer;">usNewSaveLabel</button>
        </div>
      </div>
    </div>
</div>