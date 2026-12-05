<div class="dy-design-root">
<div style="display: grid; grid-template-columns: 1.05fr 1fr; min-height: 100vh; background: #fff;">
    <div style="display: flex; flex-direction: column; justify-content: center; padding: 64px 88px; gap: 30px; max-width: 620px; width: 100%; margin-inline: auto;">
      <div style="display: flex; align-items: center; gap: 14px;">
        <img src="assets/logo.png" alt="دست یاری" style="width: 64px; height: 64px; object-fit: contain; mix-blend-mode: multiply;" />
        <div style="display: flex; flex-direction: column; gap: 3px;">
          <div style="font-size: 22px; font-weight: 800; letter-spacing: -.4px;">دست یاری</div>
          <div style="font-size: 13px; color: #8A9099;">بازیابی گذرواژه مدیریت</div>
        </div>
      </div>

      <div style="display: flex; flex-direction: column; gap: 8px;">
        <span style="font-size: 12.5px; font-weight: 800; color: #F4511E;">fgStepLabel</span>
        <h1 style="margin: 0; font-size: 29px; font-weight: 800; letter-spacing: -.6px;">بازیابی گذرواژه</h1>
        <p style="margin: 0; font-size: 14.5px; line-height: 1.9; color: #787F88; text-wrap: pretty;">برای امنیت پرونده‌ها، بازیابی گذرواژه با تأیید دو مرحله‌ای انجام می‌شود و در لاگ فعالیت‌ها ثبت می‌گردد.</p>
      </div>

      <div style="display: flex; gap: 16px; flex-wrap: wrap; align-items: center; padding: 14px 16px; background: #FBFBFC; border: 1px solid #EFF0F2; border-radius: 14px;">
        <div class="sc-for" list="fgSteps" as="s" hint-placeholder-count="3" data-sc="for">
          <div style="display: flex; align-items: center; gap: 8px;">
            <span style="">s.num</span>
            <span style="">s.label</span>
          </div>
        </div>
      </div>

      
        <div style="display: flex; flex-direction: column; gap: 16px;">
          <label style="display: flex; flex-direction: column; gap: 9px;">
            <span style="font-size: 13.5px; font-weight: 600; color: #4E555E;">ایمیل یا شماره موبایل حساب مدیریتی</span>
            <input type="text" value="fgId" onChange="onFgId" placeholder="admin@dastyari.org" style="height: 52px; border: 1.5px solid #E3E6EA; border-radius: 14px; padding: 0 16px; font-size: 15px; background: #FBFBFC; font-family: inherit; direction: ltr; text-align: right;" style-focus="border-color:#F4511E;background:#fff" />
          </label>
          <button onClick="fgSend" style="">fgSendLabel</button>
          <span style="font-size: 12.5px; color: #9AA0A8; line-height: 2;">اگر به شماره ثبت‌شده دسترسی ندارید، با مدیر ارشد سامانه تماس بگیرید — بازیابی دستی فقط با تأیید دو مدیر ممکن است.</span>
        </div>
      

      
        <div style="display: flex; flex-direction: column; gap: 16px;">
          <div style="background: #FFF6F2; border: 1px solid #F7CDBB; border-radius: 14px; padding: 14px 16px; font-size: 12.5px; color: #8A3A1C; line-height: 2;">fgMasked</div>
          <label style="display: flex; flex-direction: column; gap: 9px;">
            <span style="font-size: 13.5px; font-weight: 600; color: #4E555E;">کد تأیید</span>
            <input type="text" value="fgCode" onChange="onFgCode" placeholder="۶ رقم" style="height: 56px; border: 1.5px solid #E3E6EA; border-radius: 14px; padding: 0 16px; font-size: 20px; font-weight: 800; letter-spacing: 8px; background: #FBFBFC; font-family: inherit; direction: ltr; text-align: center;" style-focus="border-color:#F4511E;background:#fff" />
            <span style="">fgCodeHint</span>
          </label>
          <button onClick="fgVerify" style="">fgVerifyLabel</button>
          <span onClick="fgResend" style="font-size: 13px; color: #F4511E; font-weight: 700; cursor: pointer; align-self: flex-start;">ارسال دوباره کد</span>
        </div>
      

      
        <div style="display: flex; flex-direction: column; gap: 16px;">
          <label style="display: flex; flex-direction: column; gap: 9px;">
            <span style="font-size: 13.5px; font-weight: 600; color: #4E555E;">گذرواژه جدید</span>
            <input type="password" value="fgPass" onChange="onFgPass" style="height: 52px; border: 1.5px solid #E3E6EA; border-radius: 14px; padding: 0 16px; font-size: 15px; background: #FBFBFC; font-family: inherit; direction: ltr; text-align: right;" style-focus="border-color:#F4511E;background:#fff" />
          </label>
          <label style="display: flex; flex-direction: column; gap: 9px;">
            <span style="font-size: 13.5px; font-weight: 600; color: #4E555E;">تکرار گذرواژه جدید</span>
            <input type="password" value="fgPass2" onChange="onFgPass2" style="height: 52px; border: 1.5px solid #E3E6EA; border-radius: 14px; padding: 0 16px; font-size: 15px; background: #FBFBFC; font-family: inherit; direction: ltr; text-align: right;" style-focus="border-color:#F4511E;background:#fff" />
          </label>
          <div style="display: flex; flex-direction: column; gap: 7px; background: #FBFBFC; border: 1px solid #EFF0F2; border-radius: 14px; padding: 14px 16px;">
            <div class="sc-for" list="fgRules" as="r" hint-placeholder-count="3" data-sc="for">
              <span style="">r.mark r.label</span>
            </div>
          </div>
          <button onClick="fgSave" style="">fgSaveLabel</button>
        </div>
      

      <div style="display: flex; gap: 16px; flex-wrap: wrap; align-items: center; border-top: 1px solid #F0F1F3; padding-top: 18px;">
        <span onClick="fgBack" style="font-size: 13.5px; color: #5A6169; font-weight: 700; cursor: pointer;">→ بازگشت</span>
        <span onClick="fgGoLogin" style="font-size: 13.5px; color: #F4511E; font-weight: 700; cursor: pointer; margin-inline-start: auto;">ورود با گذرواژه فعلی</span>
      </div>
    </div>

    <div style="position: relative; background: #1B1E23; display: flex; flex-direction: column; justify-content: space-between; padding: 56px; overflow: hidden;">
      <div style="position: absolute; inset: auto -140px -180px auto; width: 520px; height: 520px; border-radius: 50%; background: radial-gradient(circle at 30% 30%,rgba(244,81,30,.55),rgba(244,81,30,0) 65%);"></div>
      <div style="position: absolute; top: -120px; left: -100px; width: 380px; height: 380px; border-radius: 50%; border: 1px solid rgba(255,255,255,.08);"></div>
      <div style="position: relative; display: flex; align-items: center; gap: 10px; color: #fff; font-size: 13px; opacity: .75;">
        <span style="width: 8px; height: 8px; border-radius: 50%; background: #4ED08A;"></span>ارتباط امن — گواهی معتبر
      </div>
      <div style="position: relative; display: flex; flex-direction: column; gap: 24px;">
        <div style="font-size: 32px; font-weight: 800; color: #fff; line-height: 1.55; letter-spacing: -.6px; text-wrap: pretty;">امنیت حساب شما،<br />امانت‌داری از پرونده‌هاست</div>
        <div style="display: flex; flex-direction: column; gap: 12px;">
          <div style="display: flex; gap: 11px; align-items: flex-start;">
            <span style="flex: 0 0 26px; width: 26px; height: 26px; border-radius: 9px; background: rgba(255,255,255,.1); color: #FFA51F; display: flex; align-items: center; justify-content: center; font-size: 12px;">✓</span>
            <span style="font-size: 13.5px; color: rgba(255,255,255,.72); line-height: 2;">هر بازیابی گذرواژه در لاگ فعالیت‌ها با زمان و IP ثبت می‌شود.</span>
          </div>
          <div style="display: flex; gap: 11px; align-items: flex-start;">
            <span style="flex: 0 0 26px; width: 26px; height: 26px; border-radius: 9px; background: rgba(255,255,255,.1); color: #FFA51F; display: flex; align-items: center; justify-content: center; font-size: 12px;">✓</span>
            <span style="font-size: 13.5px; color: rgba(255,255,255,.72); line-height: 2;">پس از تغییر گذرواژه، همه نشست‌های باز روی دستگاه‌های دیگر بسته می‌شود.</span>
          </div>
          <div style="display: flex; gap: 11px; align-items: flex-start;">
            <span style="flex: 0 0 26px; width: 26px; height: 26px; border-radius: 9px; background: rgba(255,255,255,.1); color: #FFA51F; display: flex; align-items: center; justify-content: center; font-size: 12px;">✓</span>
            <span style="font-size: 13.5px; color: rgba(255,255,255,.72); line-height: 2;">کد تأیید فقط دو دقیقه اعتبار دارد و یک‌بار مصرف است.</span>
          </div>
        </div>
      </div>
      <div style="position: relative; font-size: 12.5px; color: rgba(255,255,255,.4); line-height: 2;">پشتیبانی فنی سامانه — ۰۲۱-۹۱۰۰۲۲۰۰ (شنبه تا چهارشنبه، ۹ تا ۱۷)</div>
    </div>
  </div>
</div>