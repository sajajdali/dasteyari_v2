<div class="dy-design-root">
<helmet>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css">
<style>
  *{box-sizing:border-box}
  body{margin:0;font-family:Vazirmatn,system-ui,sans-serif;background:#FAFAFB;color:#191C21;-webkit-font-smoothing:antialiased}
  a{color:#F4511E;text-decoration:none}
  a:hover{color:#C43C0E}
  button,input,select,textarea{font-family:inherit}
  ::-webkit-scrollbar{width:9px}
  ::-webkit-scrollbar-thumb{background:#D8DBE0;border-radius:8px}
  @media (max-width:900px){
    div[style*="min-width: 1000px"],div[style*="min-width: 900px"],div[style*="min-width: 820px"],div[style*="min-width: 760px"],div[style*="min-width: 700px"],div[style*="min-width: 640px"]{min-width:0 !important}
    div[style*="grid-template-columns: 1.6fr 1fr"],div[style*="grid-template-columns: 1.5fr 1fr"],div[style*="grid-template-columns: 1.4fr 1fr"],div[style*="grid-template-columns: 1.3fr 1fr"],div[style*="grid-template-columns: 1.2fr 1fr"],div[style*="grid-template-columns: 2fr 1fr"],div[style*="grid-template-columns: 1fr 380px"],div[style*="grid-template-columns: 1fr 340px"],div[style*="grid-template-columns: 1fr 320px"],div[style*="grid-template-columns: 1fr 300px"],div[style*="grid-template-columns: 300px"],div[style*="grid-template-columns: 280px"]{grid-template-columns:minmax(0,1fr) !important}
    div[style*="repeat(4, 1fr)"],div[style*="repeat(3, 1fr)"]{grid-template-columns:repeat(auto-fit,minmax(min(100%,150px),1fr)) !important}
    div[style*="minmax(190px"],div[style*="minmax(180px"],div[style*="minmax(150px"],div[style*="minmax(130px"]{grid-template-columns:repeat(auto-fit,minmax(min(100%,145px),1fr)) !important}
  }
  @media (max-width:560px){
    div[style*="padding: 26px"],div[style*="padding: 24px"],div[style*="padding: 22px"]{padding:16px !important}
    h1{font-size:clamp(24px,7vw,32px) !important}
  }
</style>
<link rel="stylesheet" href="./responsive.css" />

</helmet>


<div dir="rtl">

  <dc-import name="SiteHeader" style="position: sticky; top: 0; z-index: 50;" hint-size="100%,114px"></dc-import>
  <div style="display: none;">
    <div style="max-width: 1240px; margin-inline: auto; padding: 12px clamp(14px,3vw,24px); min-height: 70px; display: flex; align-items: center; gap: 14px; flex-wrap: wrap;">
      <a href="سایت دست یاری.dc.html" style="display: flex; align-items: center;">
        <img src="assets/logo-t.png" alt="دست یاری" style="height: clamp(48px,6vw,64px); width: auto; object-fit: contain; display: block; filter: brightness(1.9) saturate(1.1);" />
      </a>
      <span style="font-size: 13px; color: rgba(255,255,255,.55);">ثبت درخواست کمک</span>
      <a href="tel:02191002233" style="margin-inline-start: auto; height: 42px; padding: 0 16px; border: 1px solid rgba(255,255,255,.2); border-radius: 12px; color: #fff; display: flex; align-items: center; font-size: 13px; font-weight: 700;">۰۲۱-۹۱۰۰۲۲۳۳</a>
    </div>
  </div>

  <section style="background: #fff; border-bottom: 1px solid #EFF0F2;">
    <div style="max-width: 900px; margin-inline: auto; padding: 18px clamp(14px,3vw,24px); display: flex; gap: 10px; flex-wrap: wrap;">
      <div class="sc-for" list="steps" as="s" hint-placeholder-count="4" data-sc="for">
        <div style="">
          <span style="">s.n</span>
          <span style="">s.label</span>
        </div>
      </div>
    </div>
  </section>

  <main style="max-width: 900px; margin-inline: auto; padding: clamp(20px,3.5vw,36px) clamp(14px,3vw,24px) clamp(40px,6vw,70px); display: flex; flex-direction: column; gap: 16px;">

    <div class="sc-if" value="isIntro" hint-placeholder-val="true" data-sc="if">
      <div style="display: flex; flex-direction: column; gap: 16px;">
        <div style="background: #15181D; color: #fff; border-radius: 26px; padding: clamp(24px,4vw,40px); display: flex; flex-direction: column; gap: 16px;">
          <span style="font-size: 12.5px; font-weight: 800; color: #FF8A5C;">c.eyebrow</span>
          <h1 style="margin: 0; font-size: clamp(22px,3.4vw,34px); font-weight: 800; letter-spacing: -.8px; line-height: 1.5; text-wrap: balance;">c.heroTitle</h1>
          <p style="margin: 0; font-size: 14.5px; color: rgba(255,255,255,.7); line-height: 2.2; max-width: 600px; text-wrap: pretty;">c.heroText</p>
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,160px),1fr)); gap: 10px;">
            <div class="sc-for" list="introFacts" as="f" hint-placeholder-count="3" data-sc="for">
              <div style="background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.13); border-radius: 16px; padding: 14px 16px; display: flex; flex-direction: column; gap: 5px;">
                <span style="font-size: 16px; font-weight: 800;">f.num</span>
                <span style="font-size: 11.5px; color: rgba(255,255,255,.6);">f.label</span>
              </div>
            </div>
          </div>
        </div>
        <div style="background: #fff; border: 1px solid #EFF0F2; border-radius: 22px; padding: 22px; display: flex; flex-direction: column; gap: 14px;">
          <span style="font-size: 15px; font-weight: 800;">پیش از شروع، این‌ها را آماده داشته باشید</span>
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,240px),1fr)); gap: 12px;">
            <div class="sc-for" list="checklist" as="c" hint-placeholder-count="4" data-sc="for">
              <div style="display: flex; gap: 11px; align-items: flex-start; background: #FAFAFB; border: 1px solid #EFF0F2; border-radius: 16px; padding: 14px 15px;">
                <span style="color: #D8420F; font-weight: 800; font-size: 12px;">◆</span>
                <span style="font-size: 13px; color: #4B5158; line-height: 2;">c</span>
              </div>
            </div>
          </div>
          <button onClick="next" style="height: 56px; border: 0; border-radius: 14px; background: #F4511E; color: #fff; font-size: 15.5px; font-weight: 800; cursor: pointer;">شروع — عضویت با کد یک‌بارمصرف</button>
          <span style="font-size: 12px; color: #9AA0A8; line-height: 2;">اگر امکان تکمیل فرم را ندارید، با شماره ۰۲۱-۹۱۰۰۲۲۳۳ تماس بگیرید؛ همکاران ما درخواست شما را تلفنی ثبت می‌کنند.</span>
        </div>
      </div>
    </div>

    <div class="sc-if" value="isAuth" hint-placeholder-val="false" data-sc="if">
      <div style="background: #fff; border: 1px solid #EFF0F2; border-radius: 24px; padding: clamp(20px,3vw,30px); display: flex; flex-direction: column; gap: 18px;">
        <div style="display: flex; flex-direction: column; gap: 6px;">
          <span style="font-size: 12.5px; font-weight: 800; color: #D8420F;">گام ۱ از ۳ — عضویت</span>
          <span style="font-size: 19px; font-weight: 800; letter-spacing: -.4px;">authTitle</span>
          <span style="font-size: 13.5px; color: #6B7280; line-height: 2.1;">authNote</span>
        </div>

        <div class="sc-if" value="askPhone" hint-placeholder-val="true" data-sc="if">
          <div style="display: flex; flex-direction: column; gap: 14px;">
            <div style="display: flex; flex-direction: column; gap: 8px;">
              <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">شماره موبایل</label>
              <input type="tel" value="phone" onChange="onPhone" placeholder="۰۹۱۲۳۴۵۶۷۸۹" style="height: 56px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 14px; font-size: 16px; font-weight: 700; letter-spacing: 1px;" />
            </div>
            <button onClick="sendCode" style="height: 56px; border: 0; border-radius: 14px; background: #F4511E; color: #fff; font-size: 15px; font-weight: 800; cursor: pointer;">ارسال کد یک‌بارمصرف</button>
          </div>
        </div>

        <div class="sc-if" value="askCode" hint-placeholder-val="false" data-sc="if">
          <div style="display: flex; flex-direction: column; gap: 16px;">
            <div dir="ltr" style="display: flex; gap: 10px; justify-content: center;">
              <div class="sc-for" list="codeBoxes" as="c" hint-placeholder-count="4" data-sc="for">
                <input type="text" maxlength="1" value="c.value" onChange="c.onChange" style="width: 56px; height: 62px; text-align: center; border: 1.5px solid #E3E6EA; border-radius: 14px; font-size: 22px; font-weight: 800;" />
              </div>
            </div>
            <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
              <span style="font-size: 12.5px; color: #9AA0A8;">timerLabel</span>
              <button onClick="sendCode" style="margin-inline-start: auto; height: 38px; padding: 0 13px; border: 1px solid #E3E6EA; border-radius: 11px; background: #fff; color: #4B5158; font-size: 12.5px; font-weight: 700; cursor: pointer;">ارسال دوباره کد</button>
            </div>
            <button onClick="verify" style="height: 56px; border: 0; border-radius: 14px; background: #F4511E; color: #fff; font-size: 15px; font-weight: 800; cursor: pointer;">تأیید کد</button>
          </div>
        </div>

        <div class="sc-if" value="askProfile" hint-placeholder-val="false" data-sc="if">
          <div style="display: flex; flex-direction: column; gap: 14px;">
            <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,160px),1fr)); gap: 12px;">
              <div style="display: flex; flex-direction: column; gap: 7px;">
                <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">نام</label>
                <input type="text" placeholder="مثلاً فاطمه" style="height: 52px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 14px; font-size: 14px;" />
              </div>
              <div style="display: flex; flex-direction: column; gap: 7px;">
                <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">نام خانوادگی</label>
                <input type="text" placeholder="مثلاً کریمی" style="height: 52px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 14px; font-size: 14px;" />
              </div>
              <div style="display: flex; flex-direction: column; gap: 7px;">
                <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">کد ملی</label>
                <input type="text" placeholder="۰۰۱۲۳۴۵۶۷۸" style="height: 52px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 14px; font-size: 14px;" />
              </div>
              <div style="display: flex; flex-direction: column; gap: 7px;">
                <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">استان</label>
                <select value="province" onChange="onProvince" style="height: 52px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 12px; font-size: 14px; background: #fff;">
                  <div class="sc-for" list="provinces" as="p" hint-placeholder-count="5" data-sc="for">
                    <option value="p">p</option>
                  </div>
                </select>
              </div>
              <div style="display: flex; flex-direction: column; gap: 7px;">
                <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">شهر</label>
                <select style="height: 52px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 12px; font-size: 14px; background: #fff;">
                  <div class="sc-for" list="cities" as="c" hint-placeholder-count="4" data-sc="for">
                    <option value="c">c</option>
                  </div>
                </select>
              </div>
              <div style="display: flex; flex-direction: column; gap: 7px;">
                <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">تحصیلات</label>
                <select style="height: 52px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 12px; font-size: 14px; background: #fff;">
                  <div class="sc-for" list="educations" as="e" hint-placeholder-count="5" data-sc="for">
                    <option value="e">e</option>
                  </div>
                </select>
              </div>
            </div>
            <button onClick="next" style="height: 56px; border: 0; border-radius: 14px; background: #F4511E; color: #fff; font-size: 15px; font-weight: 800; cursor: pointer;">ثبت عضویت و ادامه به شرایط</button>
          </div>
        </div>
      </div>
    </div>

    <div class="sc-if" value="isTerms" hint-placeholder-val="false" data-sc="if">
      <div style="background: #fff; border: 1px solid #EFF0F2; border-radius: 24px; padding: clamp(20px,3vw,30px); display: flex; flex-direction: column; gap: 18px;">
        <div style="display: flex; flex-direction: column; gap: 6px;">
          <span style="font-size: 12.5px; font-weight: 800; color: #D8420F;">گام ۲ از ۳ — شرایط و قوانین</span>
          <span style="font-size: 19px; font-weight: 800; letter-spacing: -.4px;">شرایط ثبت و بررسی درخواست</span>
          <span style="font-size: 13.5px; color: #6B7280; line-height: 2.1;">لطفاً متن زیر را تا پایان بخوانید. ثبت درخواست به‌معنای پذیرش این شرایط است.</span>
        </div>
        <div onScroll="onScrollTerms" style="max-height: 320px; overflow-y: auto; border: 1px solid #EFF0F2; border-radius: 18px; padding: 18px; background: #FAFAFB; display: flex; flex-direction: column; gap: 14px;">
          <div class="sc-for" list="terms" as="t" hint-placeholder-count="7" data-sc="for">
            <div style="display: flex; flex-direction: column; gap: 6px;">
              <span style="font-size: 13.5px; font-weight: 800;">t.title</span>
              <span style="font-size: 13px; color: #5A6169; line-height: 2.2;">t.body</span>
            </div>
          </div>
        </div>
        <label style="display: flex; gap: 11px; align-items: flex-start; background: #FFF6F2; border: 1px solid #F7CDBB; border-radius: 16px; padding: 14px 16px; cursor: pointer;">
          <input type="checkbox" checked="accepted" onChange="toggleAccept" style="margin-top: 5px;" />
          <span style="font-size: 13px; color: #8A3A1C; line-height: 2.1;">شرایط بالا را خوانده‌ام و می‌پذیرم. تأیید می‌کنم اطلاعاتی که ثبت می‌کنم درست است و در صورت خلاف واقع بودن، پرونده‌ام بسته می‌شود.</span>
        </label>
        <a href="قوانین و حریم خصوصی.dc.html" style="font-size: 12.5px; font-weight: 700;">مشاهده متن کامل قوانین و حریم خصوصی</a>
        <button onClick="next" style="">acceptBtnLabel</button>
      </div>
    </div>

    <div class="sc-if" value="isForm" hint-placeholder-val="false" data-sc="if">
      <div style="display: flex; flex-direction: column; gap: 16px;">
        <div style="background: #fff; border: 1px solid #EFF0F2; border-radius: 24px; padding: clamp(20px,3vw,30px); display: flex; flex-direction: column; gap: 18px;">
          <div style="display: flex; flex-direction: column; gap: 6px;">
            <span style="font-size: 12.5px; font-weight: 800; color: #D8420F;">گام ۳ از ۳ — فرم درخواست</span>
            <span style="font-size: 19px; font-weight: 800; letter-spacing: -.4px;">اطلاعات درخواست</span>
          </div>
          <div style="display: flex; flex-direction: column; gap: 9px;">
            <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">نوع کمک مورد نیاز</label>
            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
              <div class="sc-for" list="typeChips" as="t" hint-placeholder-count="7" data-sc="for">
                <button onClick="t.onClick" style="">t.label</button>
              </div>
            </div>
          </div>
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,170px),1fr)); gap: 12px;">
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">مبلغ مورد نیاز (تومان)</label>
              <input type="text" value="amountValue" onChange="onAmount" style="height: 52px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 14px; font-size: 15px; font-weight: 800;" />
            </div>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">فوریت</label>
              <select style="height: 52px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 12px; font-size: 14px; background: #fff;">
                <option>فوری (کمتر از ۱۰ روز)</option>
                <option>معمولی (یک تا دو ماه)</option>
                <option>نیاز ماهانه و مستمر</option>
              </select>
            </div>
          </div>
          <div style="display: flex; flex-direction: column; gap: 7px;">
            <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">نشانی محل زندگی</label>
            <input type="text" placeholder="استان، شهر، محله، خیابان و پلاک" style="height: 52px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 14px; font-size: 14px;" />
          </div>
          <div style="display: flex; flex-direction: column; gap: 12px; border-top: 1px solid #F0F1F3; padding-top: 18px;">
            <div style="display: flex; flex-direction: column; gap: 5px;">
              <span style="font-size: 15px; font-weight: 800;">پرسش‌های schemaTitle</span>
              <span style="font-size: 12px; color: #9AA0A8; line-height: 2;">schemaNote</span>
            </div>
            <div class="sc-for" list="schemaQuestions" as="q" hint-placeholder-count="6" data-sc="for">
              <div style="display: flex; flex-direction: column; gap: 7px;">
                <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">q.label <span style="">q.reqMark</span></label>
                <div class="sc-if" value="q.isText" hint-placeholder-val="true" data-sc="if">
                  <input type="q.inputType" placeholder="q.placeholder" style="height: 52px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 14px; font-size: 14px; font-family: inherit;" />
                </div>
                <div class="sc-if" value="q.isArea" hint-placeholder-val="false" data-sc="if">
                  <textarea rows="4" placeholder="q.placeholder" style="border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 12px 14px; font-size: 14px; line-height: 2.1; resize: vertical; font-family: inherit;"></textarea>
                </div>
                <div class="sc-if" value="q.isSelect" hint-placeholder-val="false" data-sc="if">
                  <select style="height: 52px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 12px; font-size: 14px; background: #fff; font-family: inherit;">
                    <div class="sc-for" list="q.options" as="o" hint-placeholder-count="3" data-sc="for">
                      <option value="o.value">o.value</option>
                    </div>
                  </select>
                </div>
                <div class="sc-if" value="q.isChoice" hint-placeholder-val="false" data-sc="if">
                  <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                    <div class="sc-for" list="q.choiceOptions" as="o" hint-placeholder-count="3" data-sc="for">
                      <div onClick="o.onClick" style="">o.mark o.value</div>
                    </div>
                  </div>
                </div>
                <div class="sc-if" value="q.hasHint" hint-placeholder-val="false" data-sc="if">
                  <span style="font-size: 11.5px; color: #9AA0A8; line-height: 1.9;">q.hint</span>
                </div>
              </div>
            </div>
          </div>

          <div style="display: flex; flex-direction: column; gap: 12px; border-top: 1px solid #F0F1F3; padding-top: 18px;">
            <div style="display: flex; flex-direction: column; gap: 5px;">
              <span style="font-size: 15px; font-weight: 800;">مدارک لازم برای schemaTitle</span>
              <span style="font-size: 12px; color: #9AA0A8; line-height: 2;">حجم هر فایل تا ۵ مگابایت. مدارک اجباری تا زمان بارگذاری، مانع بررسی پرونده می‌شوند.</span>
            </div>
            <div class="sc-for" list="schemaDocs" as="d" hint-placeholder-count="4" data-sc="for">
              <div style="border: 1.5px dashed #DDE0E4; border-radius: 16px; padding: 15px; display: flex; flex-direction: column; gap: 9px; background: #FBFBFC;">
                <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                  <span style="flex: 0 0 34px; width: 34px; height: 34px; border-radius: 11px; background: #fff; border: 1px solid #EAECEF; display: flex; align-items: center; justify-content: center; font-size: 15px; color: #8A9099;">d.icon</span>
                  <span style="font-size: 13.5px; font-weight: 800; min-width: 0;">d.label</span>
                  <span style="">d.reqLabel</span>
                  <span style="margin-inline-start: auto; font-size: 11.5px; color: #9AA0A8; white-space: nowrap;">d.limit</span>
                </div>
                <div class="sc-if" value="d.hasHint" hint-placeholder-val="false" data-sc="if">
                  <span style="font-size: 11.5px; color: #9AA0A8; line-height: 1.9;">d.hint</span>
                </div>
                <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,120px),1fr)); gap: 9px;">
                  <div class="sc-for" list="d.slots" as="s" hint-placeholder-count="2" data-sc="for">
                    <image-slot id="s.slotId" shape="rounded" radius="12" placeholder="s.label" style="width: 100%; height: 96px;"></image-slot>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <label style="display: flex; gap: 11px; align-items: flex-start; font-size: 12.5px; color: #4B5158; line-height: 2.1;">
            <input type="checkbox" style="margin-top: 5px;" />
            <span>اجازه می‌دهم کارشناس مجمع برای بازدید میدانی با من تماس بگیرد و به محل زندگی مراجعه کند.</span>
          </label>
          <button onClick="next" style="height: 56px; border: 0; border-radius: 14px; background: #F4511E; color: #fff; font-size: 15.5px; font-weight: 800; cursor: pointer;">ثبت نهایی درخواست</button>
        </div>
      </div>
    </div>

    <div class="sc-if" value="isDone" hint-placeholder-val="false" data-sc="if">
      <div style="display: flex; flex-direction: column; gap: 16px;">
        <div style="background: #0F2E22; color: #fff; border-radius: 26px; padding: clamp(24px,4vw,42px); display: flex; flex-direction: column; gap: 14px; align-items: center; text-align: center;">
          <div style="width: 66px; height: 66px; border-radius: 22px; background: #12805A; display: flex; align-items: center; justify-content: center; font-size: 28px; font-weight: 800;">✓</div>
          <h1 style="margin: 0; font-size: clamp(21px,3.2vw,30px); font-weight: 800; letter-spacing: -.7px;">c.successTitle</h1>
          <p style="margin: 0; font-size: 14.5px; color: rgba(255,255,255,.7); line-height: 2.2; max-width: 520px; text-wrap: pretty;">پرونده شما با کد <b style="color: #fff;">DY-۲۶۰۴</b> تشکیل شد و در نوبت بررسی قرار گرفت. نتیجه هر مرحله پیامک می‌شود و در همین صفحه هم قابل پیگیری است.</p>
          <span style="padding: 11px 20px; border-radius: 15px; background: rgba(255,255,255,.1); font-size: 13.5px; font-weight: 800;">c.successStatus</span>
        </div>
        <div style="background: #fff; border: 1px solid #EFF0F2; border-radius: 22px; padding: 22px; display: flex; flex-direction: column; gap: 16px;">
          <span style="font-size: 15px; font-weight: 800;">مراحل بعدی پرونده شما</span>
          <div style="display: flex; flex-direction: column; gap: 0;">
            <div class="sc-for" list="track" as="t" hint-placeholder-count="5" data-sc="for">
              <div style="display: flex; gap: 14px; align-items: flex-start;">
                <div style="display: flex; flex-direction: column; align-items: center; flex: 0 0 24px;">
                  <span style=""></span>
                  <span style=""></span>
                </div>
                <div style="display: flex; flex-direction: column; gap: 5px; padding-bottom: 18px; min-width: 0;">
                  <span style="">t.title</span>
                  <span style="font-size: 12px; color: #9AA0A8;">t.when</span>
                  <span style="font-size: 13px; color: #5A6169; line-height: 2.1;">t.body</span>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div style="background: #FFF6F2; border: 1px solid #F7CDBB; border-radius: 20px; padding: 20px; display: flex; flex-direction: column; gap: 10px;">
          <span style="font-size: 14.5px; font-weight: 800; color: #8A3A1C;">تا زمان بررسی چه کاری لازم است؟</span>
          <span style="font-size: 13px; color: #8A3A1C; line-height: 2.1;">فقط تلفن خود را پاسخگو نگه دارید. کارشناس ما تا ۴ روز کاری برای هماهنگی بازدید تماس می‌گیرد. اگر مدرک جدیدی به دست آوردید، از همین صفحه به پرونده اضافه کنید.</span>
        </div>
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
          <button onClick="addDoc" style="flex: 1 1 200px; height: 54px; border: 1.5px solid #E3E6EA; border-radius: 14px; background: #fff; color: #23262B; font-size: 14px; font-weight: 700; cursor: pointer;">addDocLabel</button>
          <a href="tel:02191002233" style="flex: 1 1 200px; height: 54px; border-radius: 14px; background: #F4511E; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 14.5px; font-weight: 800;">تماس با پشتیبانی</a>
        </div>
      </div>
    </div>

    <div class="sc-if" value="showBack" hint-placeholder-val="false" data-sc="if">
      <button onClick="back" style="align-self: flex-start; height: 44px; padding: 0 16px; border: 1px solid #E3E6EA; border-radius: 12px; background: #fff; color: #6B7280; font-size: 13px; font-weight: 700; cursor: pointer;">→ بازگشت به گام قبل</button>
    </div>
  </main>

  <dc-import name="SiteFooter" hint-size="100%,300px"></dc-import>
  <div style="display: none;">
    <div style="max-width: 1240px; margin-inline: auto; padding: clamp(24px,4vw,40px) clamp(14px,3vw,24px); display: flex; gap: 14px; flex-wrap: wrap; align-items: center; font-size: 12px; color: rgba(255,255,255,.55);">
      <span>© ۱۴۰۵ موسسه خیریه دست یاری</span>
      <div style="margin-inline-start: auto; display: flex; gap: 16px; flex-wrap: wrap;">
        <a href="درباره ما.dc.html" style="color: rgba(255,255,255,.55);">درباره ما</a>
        <a href="قوانین و حریم خصوصی.dc.html" style="color: rgba(255,255,255,.55);">قوانین و حریم خصوصی</a>
      </div>
    </div>
  </div>
</div>
</div>