<div class="dy-design-root">
<helmet>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css">
<style>
  *{box-sizing:border-box}
  body{margin:0;font-family:Vazirmatn,system-ui,sans-serif;background:#F5F6F8;color:#23262B;-webkit-font-smoothing:antialiased}
  a{color:#F4511E;text-decoration:none}
  a:hover{color:#C43C0E}
  input,button{font-family:inherit}
  ::-webkit-scrollbar{width:8px}
  ::-webkit-scrollbar-thumb{background:#D8DBE0;border-radius:8px}
  @media (max-width:900px){
    div[style*="grid-template-columns: 1fr 300px"],div[style*="grid-template-columns: 1fr 320px"],div[style*="grid-template-columns: 1fr 340px"],div[style*="grid-template-columns: 300px"],div[style*="grid-template-columns: 280px"],div[style*="grid-template-columns: 260px"],div[style*="grid-template-columns: 1.6fr 1fr"],div[style*="grid-template-columns: 2fr 1fr"]{grid-template-columns:minmax(0,1fr) !important}
    div[style*="repeat(4, 1fr)"],div[style*="repeat(3, 1fr)"]{grid-template-columns:repeat(auto-fit,minmax(min(100%,150px),1fr)) !important}
    aside,div[style*="position: sticky"][style*="top: 90px"]{position:static !important}
  }
  @media (max-width:560px){
    div[style*="padding: 26px"],div[style*="padding: 24px"],div[style*="padding: 22px"]{padding:16px !important}
    h1{font-size:clamp(24px,7vw,32px) !important}
  }
</style>
<link rel="stylesheet" href="./responsive.css" />

</helmet>


<div dir="rtl" style="min-height: 100vh;">

  <dc-import name="SiteHeader" active="terms" style="position: sticky; top: 0; z-index: 50;" hint-size="100%,114px"></dc-import>
  <div style="display: none;">
    <div style="max-width: 1140px; margin-inline: auto; padding: 14px 24px; min-height: 76px; display: flex; align-items: center; flex-wrap: wrap; gap: 16px;">
      <div style="display: flex; align-items: center; gap: 12px;">
        <img src="assets/logo.png" alt="دست یاری" style="width: 46px; height: 46px; object-fit: contain; mix-blend-mode: multiply;" />
        <div style="display: flex; flex-direction: column; gap: 2px;">
          <div style="font-size: 16px; font-weight: 800; letter-spacing: -.3px;">دست یاری</div>
          <div style="font-size: 11.5px; color: #9AA0A8;">قوانین و حریم خصوصی</div>
        </div>
      </div>
      <div style="margin-inline-start: auto; display: flex; gap: 10px; flex-wrap: wrap;">
        <button style="height: 42px; padding: 0 15px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #5A6169; font-size: 13.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#F5F6F8">دریافت PDF</button>
        <button style="height: 42px; padding: 0 16px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#DE4514">بازگشت به ثبت‌نام</button>
      </div>
    </div>
  </div>

  <div style="max-width: 1140px; margin-inline: auto; padding: 26px 24px 60px; display: flex; flex-wrap: wrap; gap: 24px; align-items: flex-start;">

    <aside style="position: sticky; top: 104px; display: flex; flex-direction: column; gap: 16px; flex: 1 1 260px; max-width: 300px;">
      <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 6px;">
        <div style="font-size: 14px; font-weight: 800; margin-bottom: 6px;">فهرست مطالب</div>
        <div class="sc-for" list="toc" as="t" hint-placeholder-count="9" data-sc="for">
          <a href="t.href" style=""><span style="font-size: 11.5px; color: #B6BBC2; font-weight: 700;">t.num</span>t.label</a>
        </div>
      </div>
      <div style="background: #1B1E23; border-radius: 18px; padding: 18px; color: #fff; display: flex; flex-direction: column; gap: 8px;">
        <div style="font-size: 13.5px; font-weight: 800;">آخرین بازنگری</div>
        <div style="font-size: 12px; color: rgba(255,255,255,.6); line-height: 2;">updated<br />نسخه version — مصوب هیئت امنا</div>
      </div>
      <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 9px;">
        <div style="font-size: 13.5px; font-weight: 800;">سوال حقوقی دارید؟</div>
        <div style="font-size: 12px; color: #787F88; line-height: 2;">واحد حقوقی دست یاری در ساعات اداری پاسخ‌گوست.</div>
        <div style="font-size: 12.5px; color: #F4511E; font-weight: 700; cursor: pointer;">۰۲۱-۹۱۰۰۲۲۳۳ — داخلی ۴</div>
      </div>
    </aside>

    <main style="display: flex; flex-direction: column; gap: 20px; min-width: 0; flex: 999 1 480px;">

      <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 22px; padding: 30px; display: flex; flex-direction: column; gap: 16px;">
        <span style="font-size: 11.5px; font-weight: 700; background: #FEF1EC; color: #D8420F; padding: 5px 12px; border-radius: 20px; align-self: flex-start;">c.badge</span>
        <h1 style="margin: 0; font-size: 30px; font-weight: 800; letter-spacing: -.7px; line-height: 1.5;">c.heroTitle</h1>
        <p style="margin: 0; font-size: 15px; color: #5A6169; line-height: 2.2; text-wrap: pretty;">c.heroText</p>
        <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(160px,1fr)); gap: 14px; padding-top: 8px;">
          <div style="background: #FBFBFC; border: 1px solid #EFF0F2; border-radius: 14px; padding: 14px; display: flex; flex-direction: column; gap: 5px;">
            <span style="font-size: 11.5px; color: #9AA0A8;">تاریخ اجرا</span>
            <span style="font-size: 14px; font-weight: 800;">effective</span>
          </div>
          <div style="background: #FBFBFC; border: 1px solid #EFF0F2; border-radius: 14px; padding: 14px; display: flex; flex-direction: column; gap: 5px;">
            <span style="font-size: 11.5px; color: #9AA0A8;">شماره ثبت موسسه</span>
            <span style="font-size: 14px; font-weight: 800;">regNo</span>
          </div>
          <div style="background: #FBFBFC; border: 1px solid #EFF0F2; border-radius: 14px; padding: 14px; display: flex; flex-direction: column; gap: 5px;">
            <span style="font-size: 11.5px; color: #9AA0A8;">مرجع نظارتی</span>
            <span style="font-size: 14px; font-weight: 800;">سازمان بهزیستی</span>
          </div>
        </div>
      </div>

      <div class="sc-for" list="sections" as="s" hint-placeholder-count="9" data-sc="for">
        <div id="s.id" style="background: #fff; border: 1px solid #EAECEF; border-radius: 22px; padding: 28px; display: flex; flex-direction: column; gap: 16px; scroll-margin-top: 110px;">
          <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
            <div style="flex: 0 0 38px; width: 38px; height: 38px; border-radius: 13px; background: #FEF1EC; color: #D8420F; display: flex; align-items: center; justify-content: center; font-size: 14px; font-weight: 800;">s.num</div>
            <h2 style="margin: 0; font-size: 20px; font-weight: 800; letter-spacing: -.4px;">s.title</h2>
          </div>
          <p style="margin: 0; font-size: 14.5px; color: #3A4048; line-height: 2.4; text-wrap: pretty;">s.intro</p>
          <div style="display: flex; flex-direction: column; gap: 12px;">
            <div class="sc-for" list="s.items" as="it" hint-placeholder-count="4" data-sc="for">
              <div style="display: flex; gap: 12px; align-items: flex-start;">
                <span style="flex: 0 0 7px; width: 7px; height: 7px; border-radius: 50%; background: #F4511E; margin-top: 11px;"></span>
                <span style="font-size: 14px; color: #3A4048; line-height: 2.3; text-wrap: pretty;">it</span>
              </div>
            </div>
          </div>
          <div class="sc-if" value="s.hasNote" hint-placeholder-val="false" data-sc="if">
            <div style="display: flex; gap: 11px; background: #FFF8F0; border: 1px solid #F7E2CE; border-radius: 14px; padding: 15px 16px;">
              <span style="color: #B26A00;">◔</span>
              <span style="font-size: 13px; color: #8A6529; line-height: 2.1; text-wrap: pretty;">s.note</span>
            </div>
          </div>
        </div>
      </div>

      <div style="background: #1B1E23; border-radius: 22px; padding: 30px; color: #fff; display: flex; flex-direction: column; gap: 16px;">
        <h2 style="margin: 0; font-size: 20px; font-weight: 800; letter-spacing: -.4px;">c.acceptTitle</h2>
        <p style="margin: 0; font-size: 14px; color: rgba(255,255,255,.65); line-height: 2.3; text-wrap: pretty;">با زدن دکمه ثبت‌نام در سامانه، تایید می‌کنید که این سند را خوانده و پذیرفته‌اید. هرگونه تغییر در قوانین از طریق پیامک و اعلان داخل پنل به اطلاع شما می‌رسد و در صورت عدم پذیرش می‌توانید حساب خود را غیرفعال کنید.</p>
        <div style="display: flex; gap: 10px; flex-wrap: wrap; padding-top: 4px;">
          <button style="height: 48px; padding: 0 22px; border: 0; border-radius: 13px; background: #F4511E; color: #fff; font-size: 14.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#DE4514">می‌پذیرم و ادامه می‌دهم</button>
          <button style="height: 48px; padding: 0 18px; border: 1px solid rgba(255,255,255,.2); border-radius: 13px; background: transparent; color: #fff; font-size: 13.5px; font-weight: 700; white-space: nowrap; cursor: pointer;">دریافت نسخه PDF</button>
        </div>
      </div>

    </main>
  </div>
  <dc-import name="SiteFooter" hint-size="100%,300px"></dc-import>
</div>
</div>