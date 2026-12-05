<div class="dy-design-root">
<div style="display: grid; grid-template-columns: 1.05fr 1fr; min-height: 100vh; background: #fff;">
    <div style="display: flex; flex-direction: column; justify-content: center; padding: 64px 88px; gap: 34px; max-width: 620px; width: 100%; margin-inline: auto;">
      <div style="display: flex; align-items: center; gap: 14px;">
        <img src="assets/logo.png" alt="دست یاری" style="width: 64px; height: 64px; object-fit: contain; mix-blend-mode: multiply;" />
        <div style="display: flex; flex-direction: column; gap: 3px;">
          <div style="font-size: 22px; font-weight: 800; letter-spacing: -.4px;">دست یاری</div>
          <div style="font-size: 13px; color: #8A9099;">پنل مدیریت خیریه</div>
        </div>
      </div>

      <div style="display: flex; flex-direction: column; gap: 8px;">
        <h1 style="margin: 0; font-size: 30px; font-weight: 800; letter-spacing: -.6px;">ورود به پنل</h1>
        <p style="margin: 0; font-size: 15px; line-height: 1.9; color: #787F88; text-wrap: pretty;">برای مدیریت نیازمندان، پرداخت‌ها و کمپین‌ها وارد حساب مدیریتی خود شوید.</p>
      </div>

      <div style="display: flex; flex-direction: column; gap: 18px;">
        <label style="display: flex; flex-direction: column; gap: 9px;">
          <span style="font-size: 13.5px; font-weight: 600; color: #4E555E;">شماره موبایل یا ایمیل</span>
          <input type="text" value="admin@dastyari.org" style="height: 52px; border: 1.5px solid #E3E6EA; border-radius: 14px; padding: 0 16px; font-size: 15px; background: #FBFBFC; transition: border-color .15s,background .15s;" style-focus="border-color:#F4511E;background:#fff" />
        </label>
        <label style="display: flex; flex-direction: column; gap: 9px;">
          <span style="font-size: 13.5px; font-weight: 600; color: #4E555E;">گذرواژه</span>
          <div style="position: relative; display: flex;">
            <input type="password" value="............" style="height: 52px; flex: 1; border: 1.5px solid #E3E6EA; border-radius: 14px; padding: 0 16px; font-size: 15px; background: #FBFBFC; transition: border-color .15s,background .15s;" style-focus="border-color:#F4511E;background:#fff" />
            <span style="position: absolute; left: 14px; top: 0; height: 52px; display: flex; align-items: center; font-size: 12.5px; color: #9AA0A8; cursor: pointer;">نمایش</span>
          </div>
        </label>
        <div style="display: flex; align-items: center; justify-content: space-between;">
          <label style="display: flex; align-items: center; gap: 8px; font-size: 13.5px; color: #5A6169; cursor: pointer;">
            <span style="width: 18px; height: 18px; border-radius: 6px; border: 1.5px solid #F4511E; background: #F4511E; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 11px;">✓</span>
            من را به خاطر بسپار
          </label>
          <span onClick="goForgot" style="font-size: 13.5px; color: #F4511E; cursor: pointer;">گذرواژه را فراموش کردم</span>
        </div>
        <button onClick="goDash" style="height: 54px; border: 0; border-radius: 14px; background: #F4511E; color: #fff; font-size: 16px; font-weight: 700; cursor: pointer; box-shadow: 0 10px 22px -12px rgba(244,81,30,.85); transition: background .15s,transform .08s;" style-hover="background:#DE4514" style-active="transform:translateY(1px)">ورود به پنل</button>
        <div style="display: flex; align-items: center; gap: 12px; color: #B6BBC2; font-size: 12.5px;">
          <span style="height: 1px; background: #EBEDF0; flex: 1;"></span>ورود دو مرحله‌ای فعال است<span style="height: 1px; background: #EBEDF0; flex: 1;"></span>
        </div>
        <div style="font-size: 12.5px; color: #9AA0A8; line-height: 2;">دسترسی این پنل محدود به مدیران تایید‌شده است. هر ورود ثبت و بازرسی می‌شود.</div>
      </div>
    </div>

    <div style="position: relative; background: #1B1E23; display: flex; flex-direction: column; justify-content: space-between; padding: 56px; overflow: hidden;">
      <div style="position: absolute; inset: auto -140px -180px auto; width: 520px; height: 520px; border-radius: 50%; background: radial-gradient(circle at 30% 30%,rgba(244,81,30,.55),rgba(244,81,30,0) 65%);"></div>
      <div style="position: absolute; top: -120px; left: -100px; width: 380px; height: 380px; border-radius: 50%; border: 1px solid rgba(255,255,255,.08);"></div>
      <div style="position: relative; display: flex; align-items: center; gap: 10px; color: #fff; font-size: 13px; opacity: .75;">
        <span style="width: 8px; height: 8px; border-radius: 50%; background: #4ED08A;"></span>سامانه فعال — نسخه ۲٫۴
      </div>
      <div style="position: relative; display: flex; flex-direction: column; gap: 26px;">
        <div style="font-size: 34px; font-weight: 800; color: #fff; line-height: 1.55; letter-spacing: -.6px; text-wrap: pretty;">با هم،<br />امید را زنده نگه داریم</div>
        <div style="font-size: 15px; color: rgba(255,255,255,.62); line-height: 2.1; max-width: 400px; text-wrap: pretty;">هر پرونده در دست یاری یک انسان است؛ این پنل برای آن ساخته شده که هیچ موعدی فراموش نشود.</div>
        <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(215px,1fr)); gap: 14px; max-width: 440px;">
          <div style="background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.09); border-radius: 16px; padding: 16px;">
            <div style="font-size: 22px; font-weight: 800; color: #fff;">۱٫۲۴۰</div>
            <div style="font-size: 12px; color: rgba(255,255,255,.55); margin-top: 5px;">پرونده فعال</div>
          </div>
          <div style="background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.09); border-radius: 16px; padding: 16px;">
            <div style="font-size: 22px; font-weight: 800; color: #fff;">۸٫۷۶۰</div>
            <div style="font-size: 12px; color: rgba(255,255,255,.55); margin-top: 5px;">خیر همراه</div>
          </div>
          <div style="background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.09); border-radius: 16px; padding: 16px;">
            <div style="font-size: 22px; font-weight: 800; color: #FFA51F;">۹۴٪</div>
            <div style="font-size: 12px; color: rgba(255,255,255,.55); margin-top: 5px;">پرداخت به‌موقع</div>
          </div>
        </div>
      </div>
      <div style="position: relative; font-size: 12.5px; color: rgba(255,255,255,.4);">پشتیبانی: ۰۲۱-۹۱۰۰۲۲۳۳ — واحد فناوری دست یاری</div>
    </div>
  </div>
</div>