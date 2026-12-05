<div class="dy-design-root">
<div style="display: grid; grid-template-columns: 262px minmax(0,1fr); min-height: 100vh;">
    @include('design.admin.sidebar')
    <main style="display: flex; flex-direction: column; min-width: 0;">
      <header style="min-height: 74px; background: #fff; border-bottom: 1px solid #EAECEF; display: flex; align-items: center; flex-wrap: wrap; gap: 16px; padding: 12px 26px; position: sticky; top: 0; z-index: 5;">
        <div onClick="meBack" style="flex: 0 0 38px; width: 38px; height: 38px; border: 1px solid #EDEEF1; border-radius: 11px; display: flex; align-items: center; justify-content: center; color: #5A6169; cursor: pointer;">→</div>
        <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
          <span style="font-size: 17px; font-weight: 800; letter-spacing: -.3px;">پروفایل من</span>
          <span style="font-size: 12px; color: #9AA0A8;">meName — meRole</span>
        </div>
      </header>

      <div style="padding: 22px 26px 40px; display: flex; flex-direction: column; gap: 18px;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,170px),1fr)); gap: 12px;">
          <div class="sc-for" list="meStats" as="s" hint-placeholder-count="4" data-sc="for">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 16px; padding: 16px 18px; display: flex; flex-direction: column; gap: 6px;">
              <span style="font-size: 11.5px; color: #9AA0A8;">s.label</span>
              <span style="font-size: 20px; font-weight: 800; letter-spacing: -.4px;">s.value</span>
              <span style="font-size: 11px; color: #8A9099;">s.note</span>
            </div>
          </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,340px),1fr)); gap: 18px; align-items: start;">
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 22px; display: flex; flex-direction: column; gap: 16px; align-items: center;">
            <div style="width: 150px; height: 150px; border-radius: 50%; overflow: hidden; position: relative; background: #F2F3F5; border: 1.5px solid #EAECEF;">
              <image-slot id="me-avatar" shape="circle" fit="cover" placeholder="تصویر پروفایل خود را اینجا بیندازید"></image-slot>
            </div>
            <div style="display: flex; flex-direction: column; gap: 5px; align-items: center; text-align: center;">
              <span style="font-size: 16px; font-weight: 800;">meName</span>
              <span style="font-size: 12.5px; color: #9AA0A8;">meRole — meEmail</span>
            </div>
            <span style="font-size: 11.5px; color: #9AA0A8; line-height: 2; text-align: center; text-wrap: pretty;">تصویر مربعی با حداقل ۴۰۰×۴۰۰ پیکسل پیشنهاد می‌شود؛ همین تصویر در نوار بالای پنل و کنار اقدامات شما نمایش داده می‌شود.</span>
            <div style="display: flex; gap: 8px; flex-wrap: wrap; justify-content: center;">
              <button onClick="meGoTasks" style="height: 40px; padding: 0 14px; border: 1.5px solid #E3E6EA; border-radius: 12px; background: #fff; color: #23262B; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">وظایف من ←</button>
              <button onClick="meGoLogs" style="height: 40px; padding: 0 14px; border: 1.5px solid #E3E6EA; border-radius: 12px; background: #fff; color: #23262B; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">گزارش فعالیت من ←</button>
            </div>
          </div>

          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 22px; display: flex; flex-direction: column; gap: 14px;">
            <span style="font-size: 15px; font-weight: 800;">اطلاعات حساب</span>
            <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,200px),1fr)); gap: 13px;">
              <div style="display: flex; flex-direction: column; gap: 7px;">
                <label style="font-size: 12.5px; font-weight: 800; color: #4B5158;">نام و نام خانوادگی</label>
                <input type="text" value="meName" onChange="onMeName" style="height: 48px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13.5px; font-family: inherit;" />
              </div>
              <div style="display: flex; flex-direction: column; gap: 7px;">
                <label style="font-size: 12.5px; font-weight: 800; color: #4B5158;">سمت</label>
                <input type="text" value="meRole" onChange="onMeRole" style="height: 48px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13.5px; font-family: inherit;" />
              </div>
              <div style="display: flex; flex-direction: column; gap: 7px;">
                <label style="font-size: 12.5px; font-weight: 800; color: #4B5158;">ایمیل</label>
                <input type="text" value="meEmail" onChange="onMeEmail" style="height: 48px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13.5px; font-family: inherit; direction: ltr; text-align: right;" />
              </div>
              <div style="display: flex; flex-direction: column; gap: 7px;">
                <label style="font-size: 12.5px; font-weight: 800; color: #4B5158;">شماره تماس</label>
                <input type="text" value="mePhone" onChange="onMePhone" style="height: 48px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13.5px; font-family: inherit;" />
              </div>
            </div>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 800; color: #4B5158;">درباره من / حوزه مسئولیت</label>
              <textarea value="meBio" onChange="onMeBio" style="min-height: 92px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 11px 13px; font-size: 13px; font-family: inherit; line-height: 2; resize: vertical;"></textarea>
            </div>
            <button onClick="meSave" style="">meSaveLabel</button>
            <div style="border-top: 1px solid #F2F3F5; padding-top: 14px; display: flex; gap: 11px; flex-wrap: wrap; align-items: center;">
              <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0; flex: 1 1 200px;">
                <span style="font-size: 13px; font-weight: 800;">امنیت حساب</span>
                <span style="font-size: 11.5px; color: #9AA0A8; line-height: 1.9;">تغییر گذرواژه و ورود دو مرحله‌ای در تنظیمات امنیت انجام می‌شود.</span>
              </div>
              <button onClick="meGoSecurity" style="height: 42px; padding: 0 15px; border: 1.5px solid #E3E6EA; border-radius: 12px; background: #fff; color: #23262B; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">تنظیمات امنیت ↗</button>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>
</div>