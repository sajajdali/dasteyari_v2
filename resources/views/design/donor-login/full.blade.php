<div class="dy-design-root">
<helmet>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css">
<style>
  *{box-sizing:border-box}
  body{margin:0;font-family:Vazirmatn,system-ui,sans-serif;background:#F5F6F8;color:#23262B;-webkit-font-smoothing:antialiased}
  a{color:#F4511E;text-decoration:none}
  a:hover{color:#C43C0E}
  input,button,select{font-family:inherit}
  input:focus{outline:none}
  @media (max-width:900px){
    div[style*="grid-template-columns: 1.05fr 1fr"],div[style*="grid-template-columns: 1.1fr 1fr"],div[style*="grid-template-columns: 1fr 1fr"],div[style*="grid-template-columns: 1.2fr 1fr"]{grid-template-columns:minmax(0,1fr) !important}
    div[style*="padding: 64px 88px"],div[style*="padding: 56px"],div[style*="padding: 48px"]{padding:30px 18px !important}
    div[style*="minmax(190px"],div[style*="minmax(180px"],div[style*="minmax(150px"],div[style*="minmax(130px"]{grid-template-columns:repeat(auto-fit,minmax(min(100%,145px),1fr)) !important}
  }
  @media (max-width:720px){
    div[style*="grid-template-columns: minmax(0, 1fr)"] > div:last-child[style*="rgb(27, 30, 35)"]{display:none !important}
    h1{font-size:clamp(23px,7vw,30px) !important}
  }
  ::placeholder{color:#A9AEB6}
</style>
<link rel="stylesheet" href="./responsive.css" />

</helmet>


<div dir="rtl" style="min-height: 100vh; display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,440px),1fr)); background: #fff;">

  <div style="display: flex; flex-direction: column; justify-content: center; padding: 56px 64px; gap: 30px; max-width: 620px; width: 100%; margin-inline: auto;">
    <div style="display: flex; align-items: center; gap: 14px;">
      <img src="assets/logo.png" alt="دست یاری" style="width: 60px; height: 60px; object-fit: contain; mix-blend-mode: multiply;" />
      <div style="display: flex; flex-direction: column; gap: 3px;">
        <div style="font-size: 21px; font-weight: 800; letter-spacing: -.4px;">دست یاری</div>
        <div style="font-size: 13px; color: #8A9099;">ورود و عضویت خیرین</div>
      </div>
    </div>

    <div style="display: flex; gap: 6px; background: #F5F6F8; padding: 5px; border-radius: 14px; align-self: flex-start;">
      <div class="sc-for" list="modeTabs" as="t" hint-placeholder-count="2" data-sc="for">
        <button onClick="t.onClick" style="">t.label</button>
      </div>
    </div>

    <div class="sc-if" value="stepPhone" hint-placeholder-val="true" data-sc="if">
      <div style="display: flex; flex-direction: column; gap: 22px;">
        <div style="display: flex; flex-direction: column; gap: 8px;">
          <h1 style="margin: 0; font-size: 27px; font-weight: 800; letter-spacing: -.6px;">phoneTitle</h1>
          <p style="margin: 0; font-size: 14.5px; line-height: 2; color: #787F88; text-wrap: pretty;">phoneSub</p>
        </div>
        <label style="display: flex; flex-direction: column; gap: 9px;">
          <span style="font-size: 13px; font-weight: 700; color: #4E555E;">phoneLabel</span>
          <div dir="ltr" style="display: flex; align-items: stretch; height: 56px; border: 1.5px solid #E3E6EA; border-radius: 14px; background: #FBFBFC; overflow: hidden;">
            <div onClick="togglePicker" style="flex: 0 0 auto; display: flex; align-items: center; gap: 7px; padding: 0 12px; border-right: 1.5px solid #E3E6EA; background: #F5F6F8; cursor: pointer;">
              <span style="font-size: 19px; line-height: 1;">countryFlag</span>
              <span style="font-size: 14.5px; font-weight: 800; color: #23262B;" dir="ltr">dialCode</span>
              <span style="font-size: 9px; color: #9AA0A8;">▾</span>
            </div>
            <input type="text" dir="ltr" value="phone" onChange="onPhone" placeholder="phonePlaceholder" style="flex: 1; min-width: 0; height: 100%; border: 0; background: transparent; padding: 0 16px; font-size: 16px; font-weight: 700; font-family: inherit; text-align: left; letter-spacing: .5px;" />
          </div>
          <span style="font-size: 11.5px; color: #9AA0A8; line-height: 1.9;">phoneHint</span>
        </label>

        <div class="sc-if" value="pickerOpen" hint-placeholder-val="false" data-sc="if">
          <div style="position: fixed; inset: 0; z-index: 80; display: flex; align-items: center; justify-content: center; padding: 20px;">
            <div onClick="closePicker" style="position: absolute; inset: 0; background: rgba(15,17,20,.5);"></div>
            <div style="position: relative; width: min(420px,100%); max-height: min(560px,90vh); display: flex; flex-direction: column; background: #fff; border-radius: 20px; overflow: hidden; box-shadow: 0 40px 80px -30px rgba(0,0,0,.55);">
              <div style="padding: 16px 18px; border-bottom: 1px solid #EFF0F2; display: flex; flex-direction: column; gap: 12px;">
                <div style="display: flex; align-items: center; gap: 12px;">
                  <span style="font-size: 16px; font-weight: 800;">انتخاب کشور</span>
                  <div onClick="closePicker" style="margin-inline-start: auto; flex: 0 0 32px; width: 32px; height: 32px; border: 1px solid #EDEEF1; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #6B7280; cursor: pointer;">✕</div>
                </div>
                <div style="position: relative; display: flex;">
                  <input type="text" value="countrySearch" onChange="onCountrySearch" placeholder="جست‌وجوی کشور یا کد تماس…" style="height: 48px; flex: 1; min-width: 0; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 40px 0 13px; font-size: 13.5px; font-family: inherit;" />
                  <span style="position: absolute; right: 13px; top: 0; height: 48px; display: flex; align-items: center; color: #A9AEB6;">⌕</span>
                </div>
              </div>
              <div style="flex: 1; overflow-y: auto;">
                <div class="sc-for" list="countryList" as="c" hint-placeholder-count="10" data-sc="for">
                  <div onClick="c.onClick" style="">
                    <span style="font-size: 20px; line-height: 1;">c.flag</span>
                    <span style="font-size: 13.5px; font-weight: 700; min-width: 0;">c.fa</span>
                    <span style="margin-inline-start: auto; font-size: 13px; font-weight: 800; color: #8A9099;" dir="ltr">c.dial</span>
                  </div>
                </div>
                <div class="sc-if" value="countryEmpty" hint-placeholder-val="false" data-sc="if">
                  <div style="padding: 34px 20px; display: flex; flex-direction: column; gap: 8px; align-items: center; text-align: center;">
                    <span style="font-size: 22px; color: #C9CDD3;">⌕</span>
                    <span style="font-size: 13px; font-weight: 700;">کشوری با این نام پیدا نشد</span>
                    <span style="font-size: 12px; color: #9AA0A8;">نام فارسی، نام انگلیسی یا کد تماس را امتحان کنید.</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <button onClick="sendCode" style="height: 56px; border: 0; border-radius: 14px; background: #F4511E; color: #fff; font-size: 16px; font-weight: 700; cursor: pointer; box-shadow: 0 10px 22px -12px rgba(244,81,30,.85);" style-hover="background:#DE4514">ارسال کد تایید</button>
        <div style="font-size: 12.5px; color: #9AA0A8; line-height: 2;">با ادامه، <a href="#">قوانین و حریم خصوصی</a> دست یاری را می‌پذیرید.</div>
      </div>
    </div>

    <div class="sc-if" value="stepCode" hint-placeholder-val="false" data-sc="if">
      <div style="display: flex; flex-direction: column; gap: 22px;">
        <div style="display: flex; flex-direction: column; gap: 8px;">
          <h1 style="margin: 0; font-size: 27px; font-weight: 800; letter-spacing: -.6px;">کد تایید را وارد کنید</h1>
          <p style="margin: 0; font-size: 14.5px; line-height: 2; color: #787F88;">کد چهار رقمی به شماره <b style="color: #23262B;" dir="ltr">dialCode phone</b> ارسال شد. <span onClick="backToPhone" style="color: #F4511E; font-weight: 700; cursor: pointer;">ویرایش شماره</span></p>
        </div>

        <div style="display: flex; gap: 12px; direction: ltr; align-self: center;">
          <div class="sc-for" list="boxes" as="b" hint-placeholder-count="4" data-sc="for">
            <input type="text" value="b.value" onChange="b.onChange" onKeyDown="b.onKeyDown" ref="b.ref" maxLength="1" style="" />
          </div>
        </div>

        <div class="sc-if" value="codeError" hint-placeholder-val="false" data-sc="if">
          <div style="align-self: center; font-size: 13px; font-weight: 700; color: #C43034; background: #FDECEC; padding: 10px 16px; border-radius: 12px;">کد واردشده صحیح نیست — دوباره تلاش کنید</div>
        </div>
        <div class="sc-if" value="codeOk" hint-placeholder-val="false" data-sc="if">
          <div style="align-self: center; font-size: 13px; font-weight: 700; color: #12805A; background: #EAF7F1; padding: 10px 16px; border-radius: 12px;">کد تایید شد ✓</div>
        </div>

        <div style="display: flex; align-items: center; justify-content: center; gap: 10px;">
          <div class="sc-if" value="timerRunning" hint-placeholder-val="true" data-sc="if">
            <div style="display: flex; align-items: center; gap: 10px;">
              <span style=""><span style="width: 34px; height: 34px; border-radius: 50%; background: #fff; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 800; color: #23262B;">timerLabel</span></span>
              <span style="font-size: 13px; color: #787F88;">تا ارسال مجدد کد</span>
            </div>
          </div>
          <div class="sc-if" value="canResend" hint-placeholder-val="false" data-sc="if">
            <button onClick="resend" style="height: 44px; padding: 0 18px; border: 1.5px solid #E3E6EA; border-radius: 12px; background: #fff; color: #23262B; font-size: 13.5px; font-weight: 700; cursor: pointer;" style-hover="background:#F5F6F8">ارسال مجدد کد</button>
          </div>
        </div>

        <div style="font-size: 12.5px; color: #9AA0A8; line-height: 2; text-align: center;">کد را دریافت نکردید؟ پس از پایان شمارش، ارسال مجدد یا <a href="#">تماس با پشتیبانی</a>.</div>
      </div>
    </div>

    <div class="sc-if" value="stepSignup" hint-placeholder-val="false" data-sc="if">
      <div style="display: flex; flex-direction: column; gap: 20px;">
        <div style="display: flex; flex-direction: column; gap: 8px;">
          <h1 style="margin: 0; font-size: 27px; font-weight: 800; letter-spacing: -.6px;">تکمیل عضویت</h1>
          <p style="margin: 0; font-size: 14.5px; line-height: 2; color: #787F88;">شماره phone تایید شد. برای ساخت حساب اطلاعات زیر را کامل کنید.</p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(190px,1fr)); gap: 14px;">
          <label style="display: flex; flex-direction: column; gap: 8px;">
            <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">نام *</span>
            <input type="text" placeholder="مثلاً بهنام" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 14px; font-size: 14px; background: #FBFBFC;" style-focus="border-color:#F4511E;background:#fff" />
          </label>
          <label style="display: flex; flex-direction: column; gap: 8px;">
            <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">نام خانوادگی *</span>
            <input type="text" placeholder="مثلاً اسدی" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 14px; font-size: 14px; background: #FBFBFC;" style-focus="border-color:#F4511E;background:#fff" />
          </label>
          <label style="display: flex; flex-direction: column; gap: 8px;">
            <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">تحصیلات *</span>
            <select style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 12px; font-size: 14px; background: #FBFBFC; color: #4E555E;">
              <div class="sc-for" list="degrees" as="d" hint-placeholder-count="6" data-sc="for">
                <option>d</option>
              </div>
            </select>
          </label>
          <label style="display: flex; flex-direction: column; gap: 8px;">
            <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">استان محل سکونت *</span>
            <select value="province" onChange="onProvince" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 12px; font-size: 14px; background: #FBFBFC; color: #4E555E;">
              <div class="sc-for" list="provinces" as="p" hint-placeholder-count="8" data-sc="for">
                <option>p</option>
              </div>
            </select>
          </label>
          <label style="display: flex; flex-direction: column; gap: 8px;">
            <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">شهر محل سکونت *</span>
            <select value="city" onChange="onCity" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 12px; font-size: 14px; background: #FBFBFC; color: #4E555E;">
              <div class="sc-for" list="cities" as="c" hint-placeholder-count="5" data-sc="for">
                <option>c</option>
              </div>
            </select>
          </label>
          <label style="display: flex; flex-direction: column; gap: 8px;">
            <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">ایمیل (اختیاری)</span>
            <input type="text" placeholder="name@mail.com" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 14px; font-size: 14px; background: #FBFBFC;" style-focus="border-color:#F4511E;background:#fff" />
          </label>
        </div>

        <div style="font-size: 12px; color: #9AA0A8; line-height: 1.9;">شهرها بر اساس استان انتخابی نمایش داده می‌شوند.</div>

        <div class="sc-if" value="showCurrency" hint-placeholder-val="false" data-sc="if">
          <div style="display: flex; flex-direction: column; gap: 11px; background: #FFF6F2; border: 1px solid #F7CDBB; border-radius: 16px; padding: 16px;">
            <div style="display: flex; flex-direction: column; gap: 4px;">
              <span style="font-size: 13.5px; font-weight: 800; color: #8A3A1C;">مبنای پولی شما چیست؟ *</span>
              <span style="font-size: 12px; color: #8A3A1C; line-height: 1.9;">مبالغ پرونده‌ها و کمک‌های شما با این واحد نمایش داده می‌شود؛ بعداً از تنظیمات حساب قابل تغییر است.</span>
            </div>
            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
              <div class="sc-for" list="currencies" as="c" hint-placeholder-count="3" data-sc="for">
                <button onClick="c.onClick" style="">c.label</button>
              </div>
            </div>
          </div>
        </div>

        <label style="display: flex; align-items: center; gap: 10px; font-size: 13px; color: #5A6169; cursor: pointer;">
          <span style="width: 18px; height: 18px; border-radius: 6px; border: 1.5px solid #F4511E; background: #F4511E; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 11px;">✓</span>
          <span><a href="#">قوانین و حریم خصوصی</a> دست یاری را می‌پذیرم</span>
        </label>

        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
          <button onClick="backToPhone" style="height: 54px; padding: 0 18px; border: 1.5px solid #E3E6EA; border-radius: 14px; background: #fff; color: #5A6169; font-size: 14px; font-weight: 700; cursor: pointer;" style-hover="background:#F5F6F8">بازگشت</button>
          <button onClick="finish" style="flex: 1; min-width: 190px; height: 54px; border: 0; border-radius: 14px; background: #F4511E; color: #fff; font-size: 16px; font-weight: 700; cursor: pointer; box-shadow: 0 10px 22px -12px rgba(244,81,30,.85);" style-hover="background:#DE4514">تکمیل عضویت و ورود</button>
        </div>
      </div>
    </div>

    <div class="sc-if" value="stepDone" hint-placeholder-val="false" data-sc="if">
      <div style="display: flex; flex-direction: column; gap: 20px; align-items: flex-start;">
        <div style="width: 64px; height: 64px; border-radius: 22px; background: #EAF7F1; color: #12805A; display: flex; align-items: center; justify-content: center; font-size: 26px;">✓</div>
        <h1 style="margin: 0; font-size: 27px; font-weight: 800; letter-spacing: -.6px;">doneTitle</h1>
        <p style="margin: 0; font-size: 14.5px; line-height: 2; color: #787F88; text-wrap: pretty;">doneSub</p>
        <button onClick="reset" style="height: 54px; padding: 0 22px; border: 0; border-radius: 14px; background: #F4511E; color: #fff; font-size: 15px; font-weight: 700; cursor: pointer;" style-hover="background:#DE4514">ورود به پنل خیرین</button>
      </div>
    </div>
  </div>

  <div style="position: relative; background: #1B1E23; display: flex; flex-direction: column; justify-content: space-between; padding: 52px; overflow: hidden; min-height: 520px;">
    <div style="position: absolute; inset: auto -140px -180px auto; width: 520px; height: 520px; border-radius: 50%; background: radial-gradient(circle at 30% 30%,rgba(244,81,30,.55),rgba(244,81,30,0) 65%);"></div>
    <div style="position: absolute; top: -120px; left: -100px; width: 380px; height: 380px; border-radius: 50%; border: 1px solid rgba(255,255,255,.08);"></div>
    <div style="position: relative; display: flex; align-items: center; gap: 10px; color: #fff; font-size: 13px; opacity: .75;">
      <span style="width: 8px; height: 8px; border-radius: 50%; background: #4ED08A;"></span>ورود امن با کد یک‌بارمصرف
    </div>
    <div style="position: relative; display: flex; flex-direction: column; gap: 24px;">
      <div style="font-size: 32px; font-weight: 800; color: #fff; line-height: 1.6; letter-spacing: -.6px; text-wrap: pretty;">هر کمک شما،<br />یک زندگی را تغییر می‌دهد</div>
      <div style="font-size: 15px; color: rgba(255,255,255,.62); line-height: 2.1; max-width: 400px; text-wrap: pretty;">با عضویت در دست یاری می‌توانید پرونده نیازمندان را ببینید، تعهد ماهانه بگذارید و گزارش دقیق هر پرداخت را دنبال کنید.</div>
      <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(110px,1fr)); gap: 14px; max-width: 440px;">
        <div style="background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.09); border-radius: 16px; padding: 16px;">
          <div style="font-size: 22px; font-weight: 800; color: #fff;">۸٫۷۶۰</div>
          <div style="font-size: 12px; color: rgba(255,255,255,.55); margin-top: 5px;">خیر همراه</div>
        </div>
        <div style="background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.09); border-radius: 16px; padding: 16px;">
          <div style="font-size: 22px; font-weight: 800; color: #fff;">۱٫۲۴۰</div>
          <div style="font-size: 12px; color: rgba(255,255,255,.55); margin-top: 5px;">پرونده فعال</div>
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