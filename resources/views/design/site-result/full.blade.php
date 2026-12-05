<div class="dy-design-root">
<helmet>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css">
<style>
  *{box-sizing:border-box}
  body{margin:0;font-family:Vazirmatn,system-ui,sans-serif;background:#FAFAFB;color:#191C21;-webkit-font-smoothing:antialiased}
  a{color:#F4511E;text-decoration:none}
  a:hover{color:#C43C0E}
  button,input{font-family:inherit}
  ::-webkit-scrollbar{width:9px}
  ::-webkit-scrollbar-thumb{background:#D8DBE0;border-radius:8px}
  @media (max-width:900px){
    div[style*="grid-template-columns: 1.6fr 1fr"],div[style*="grid-template-columns: 1.4fr 1fr"],div[style*="grid-template-columns: 1.2fr 1fr"],div[style*="grid-template-columns: 2fr 1fr"],div[style*="grid-template-columns: 1fr 340px"],div[style*="grid-template-columns: 1fr 320px"],div[style*="grid-template-columns: 1fr 300px"]{grid-template-columns:minmax(0,1fr) !important}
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
      <span style="font-size: 13px; color: rgba(255,255,255,.55);">نتیجه پرداخت — درگاه بانکی</span>
      <a href="پروندهها.dc.html" style="margin-inline-start: auto; height: 42px; padding: 0 16px; border: 1px solid rgba(255,255,255,.2); border-radius: 12px; color: #fff; display: flex; align-items: center; font-size: 13px; font-weight: 700;">همه پرونده‌ها</a>
    </div>
  </div>

  <section style="max-width: 1240px; margin-inline: auto; padding: 14px clamp(14px,3vw,24px) 0; display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
    <span style="font-size: 11.5px; color: #9AA0A8;">نمایش وضعیت برای طراحی:</span>
    <div class="sc-for" list="stateTabs" as="t" hint-placeholder-count="2" data-sc="for">
      <button onClick="t.onClick" style="">t.label</button>
    </div>
  </section>

  <main style="max-width: 820px; margin-inline: auto; padding: clamp(18px,3vw,34px) clamp(14px,3vw,24px) clamp(40px,6vw,70px); display: flex; flex-direction: column; gap: 16px;">

    <div style="">
      <div style="">icon</div>
      <h1 style="margin: 0; font-size: clamp(22px,3.4vw,32px); font-weight: 800; letter-spacing: -.7px; text-wrap: balance;">title</h1>
      <p style="margin: 0; font-size: 14.5px; line-height: 2.2; max-width: 520px; text-wrap: pretty;">subtitle</p>
      <span style="">amountLabel</span>
    </div>

    <div style="background: #fff; border: 1px solid #EFF0F2; border-radius: 22px; overflow: hidden;">
      <div style="padding: 16px 20px; border-bottom: 1px solid #F0F1F3; display: flex; align-items: center; gap: 12px;">
        <span style="font-size: 15px; font-weight: 800;">جزئیات تراکنش</span>
        <span style="">badgeLabel</span>
      </div>
      <div class="sc-for" list="rows" as="r" hint-placeholder-count="6" data-sc="for">
        <div style="">
          <span style="font-size: 13px; color: #8A9099;">r.label</span>
          <span style="margin-inline-start: auto; font-size: 13.5px; font-weight: 800; white-space: nowrap;">r.value</span>
        </div>
      </div>
    </div>

    <div class="sc-if" value="ok" hint-placeholder-val="true" data-sc="if">
      <div style="display: flex; flex-direction: column; gap: 16px;">
        <div style="background: #fff; border: 1px solid #EFF0F2; border-radius: 22px; padding: 20px; display: flex; flex-direction: column; gap: 14px;">
          <span style="font-size: 15px; font-weight: 800;">از این لحظه چه اتفاقی می‌افتد؟</span>
          <div class="sc-for" list="nextSteps" as="s" hint-placeholder-count="3" data-sc="for">
            <div style="display: flex; gap: 12px; align-items: flex-start;">
              <div style="flex: 0 0 30px; width: 30px; height: 30px; border-radius: 10px; background: #FEF1EC; color: #D8420F; display: flex; align-items: center; justify-content: center; font-size: 12.5px; font-weight: 800;">s.n</div>
              <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
                <span style="font-size: 13.5px; font-weight: 800;">s.title</span>
                <span style="font-size: 12.5px; color: #6B7280; line-height: 2;">s.body</span>
              </div>
            </div>
          </div>
        </div>
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
          <a href="پنل خیرین دست یاری.dc.html" style="flex: 1 1 220px; height: 56px; border-radius: 14px; background: #F4511E; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 15px; font-weight: 800;">مشاهده در پنل خیرین</a>
          <button onClick="receipt" style="flex: 1 1 180px; height: 56px; border: 1.5px solid #E3E6EA; border-radius: 14px; background: #fff; color: #23262B; font-size: 14px; font-weight: 700; cursor: pointer;">receiptLabel</button>
          <a href="پرونده های گروه.dc.html" style="flex: 1 1 180px; height: 56px; border: 1.5px solid #E3E6EA; border-radius: 14px; background: #fff; color: #23262B; display: flex; align-items: center; justify-content: center; font-size: 14px; font-weight: 700;">کمک به پرونده‌ای دیگر</a>
        </div>
        <div style="background: #FFF6F2; border: 1px solid #F7CDBB; border-radius: 20px; padding: 20px; display: flex; flex-direction: column; gap: 12px;">
          <span style="font-size: 15px; font-weight: 800; color: #8A3A1C;">حامی ماهانه همین خانواده شوید</span>
          <span style="font-size: 13px; color: #8A3A1C; line-height: 2.1;">این خانواده تا پایان دوره درمان به حمایت ماهانه نیاز دارد. می‌توانید ماهی یک مبلغ ثابت تعیین کنید و هر زمان خواستید با یک کلیک لغو کنید.</span>
          <a href="ورود خیرین دست یاری.dc.html" style="align-self: flex-start; height: 48px; padding: 0 20px; border-radius: 13px; background: #F4511E; color: #fff; display: flex; align-items: center; font-size: 14px; font-weight: 800;">تعیین حمایت ماهانه</a>
        </div>
      </div>
    </div>

    <div class="sc-if" value="failed" hint-placeholder-val="false" data-sc="if">
      <div style="display: flex; flex-direction: column; gap: 16px;">
        <div style="background: #fff; border: 1px solid #EFF0F2; border-radius: 22px; padding: 20px; display: flex; flex-direction: column; gap: 14px;">
          <span style="font-size: 15px; font-weight: 800;">چرا پرداخت انجام نشد؟</span>
          <div class="sc-for" list="reasons" as="r" hint-placeholder-count="4" data-sc="for">
            <div style="display: flex; gap: 11px; align-items: flex-start;">
              <span style="color: #C43034; font-weight: 800; font-size: 12px;">•</span>
              <span style="font-size: 13px; color: #4B5158; line-height: 2.1;">r</span>
            </div>
          </div>
          <div style="display: flex; gap: 10px; align-items: flex-start; background: #F7FBF9; border: 1px solid #DFF0E7; border-radius: 14px; padding: 12px 14px;">
            <span style="color: #12805A; font-weight: 800;">✓</span>
            <span style="font-size: 12.5px; color: #3F6B57; line-height: 2;">اگر مبلغ از حساب شما کسر شده باشد، حداکثر تا ۷۲ ساعت به‌صورت خودکار برمی‌گردد. در غیر این صورت با شماره ۰۲۱-۹۱۰۰۲۲۳۳ تماس بگیرید.</span>
          </div>
        </div>
        <div style="background: #fff; border: 1px solid #EFF0F2; border-radius: 22px; padding: 20px; display: flex; flex-direction: column; gap: 14px;">
          <span style="font-size: 15px; font-weight: 800;">پرداخت مجدد</span>
          <div style="display: flex; flex-direction: column; gap: 8px;">
            <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">مبلغ (تومان)</label>
            <input type="text" value="amountValue" onChange="onAmount" style="height: 56px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 14px; font-size: 18px; font-weight: 800;" />
          </div>
          <div style="display: flex; gap: 8px; flex-wrap: wrap;">
            <div class="sc-for" list="amountChips" as="a" hint-placeholder-count="4" data-sc="for">
              <button onClick="a.onClick" style="">a.label</button>
            </div>
          </div>
          <div style="display: flex; flex-direction: column; gap: 8px;">
            <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">درگاه پرداخت</label>
            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
              <div class="sc-for" list="gateways" as="g" hint-placeholder-count="3" data-sc="for">
                <button onClick="g.onClick" style="">g.label</button>
              </div>
            </div>
          </div>
          <button style="height: 56px; border: 0; border-radius: 14px; background: #F4511E; color: #fff; font-size: 15.5px; font-weight: 800; cursor: pointer;">تلاش مجدد برای پرداخت</button>
          <a href="جزئیات پرونده.dc.html" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 13px; background: #fff; color: #23262B; display: flex; align-items: center; justify-content: center; font-size: 13.5px; font-weight: 700;">بازگشت به پرونده</a>
        </div>
      </div>
    </div>

    <div style="display: flex; gap: 10px; align-items: flex-start; padding: 4px 6px;">
      <span style="font-size: 12px; color: #9AA0A8; line-height: 2;">در صورت هر مشکلی در پرداخت، شماره پیگیری بالا را یادداشت کنید و با پشتیبانی مجمع در تماس باشید: ۰۲۱-۹۱۰۰۲۲۳۳ (هر روز ۸ تا ۲۰).</span>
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