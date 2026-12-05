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
  ::placeholder{color:#A9AEB6}
  ::-webkit-scrollbar{width:8px;height:8px}
  ::-webkit-scrollbar-thumb{background:#D8DBE0;border-radius:8px}
  #om-dmenu{display:none}

  @media (max-width:900px){
    header > div{padding:10px 14px !important;min-height:0 !important;gap:10px !important}
    header nav{margin-inline-start:0 !important;width:100%;overflow-x:auto;flex-wrap:nowrap !important;gap:6px !important;padding-bottom:2px;scrollbar-width:none}
    header nav::-webkit-scrollbar{display:none}
    header nav > div{white-space:nowrap;flex:0 0 auto}
    /* موبایل: لوگو و نام کاربر و اعلان یک خط؛ تب‌ها داخل همبرگر منو */
    header nav{display:none !important}
    #om-dmenu{display:flex !important}
    header img[alt="دست یاری"]{width:62px !important;height:62px !important}
    header > div{gap:6px !important}
    header > div > a:first-child{gap:0 !important}
    header div[style*="font-size: 16px"][style*="font-weight: 800"]{display:none}
    header div[style*="font-size: 11.5px"]{display:none}
    header > div > div:last-child{margin-inline-start:auto !important}
    main > div,div[style*="max-width: 1180px"]{padding-inline:14px !important}
    div[style*="min-width: 900px"],div[style*="min-width: 820px"],div[style*="min-width: 760px"],div[style*="min-width: 700px"]{min-width:0 !important}
    div[style*="grid-template-columns: repeat(auto-fit, minmax(210px"],div[style*="minmax(190px"],div[style*="minmax(150px"],div[style*="minmax(130px"],div[style*="minmax(120px"]{grid-template-columns:repeat(auto-fit,minmax(min(100%,140px),1fr)) !important}
  }
  @media (max-width:560px){
    header div[style*="font-size: 11.5px"][style*="color: rgb(154, 160, 168)"]{display:none}
    header div[style*="padding-inline-start: 12px"]{padding-inline-start:4px !important;border-inline-start:0 !important}
    header div[style*="font-size: 13.5px"][style*="font-weight: 700"]{display:none}
    header span[style*="font-size: 10px"]{display:none}
    header > div > div:last-child{gap:8px !important}
    div[style*="padding: 24px"],div[style*="padding: 22px"]{padding:16px !important}
    span[style*="font-size: 25px"],span[style*="font-size: 26px"]{font-size:21px !important}
  }
</style>
<link rel="stylesheet" href="./responsive.css" />

</helmet>


<div class="sc-if" value="caseOpen" hint-placeholder-val="false" data-sc="if">
  <div dir="rtl" style="position: fixed; inset: 0; z-index: 120; background: #F7F8F9; overflow-y: auto; font-family: Vazirmatn,system-ui,sans-serif;">
    <div style="position: sticky; top: 0; z-index: 3; background: #fff; border-bottom: 1px solid #EAECEF; padding: 13px clamp(14px,3vw,26px); display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
      <span onClick="cClose" style="height: 42px; padding: 0 15px; border: 1px solid #EDEEF1; border-radius: 12px; display: flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 800; color: #3A4048; cursor: pointer;">→ بازگشت به تعهدهای من</span>
      <div style="display: flex; flex-direction: column; gap: 2px; min-width: 0;">
        <span style="font-size: 16px; font-weight: 800; letter-spacing: -.3px;">پرونده cName</span>
        <span style="font-size: 11.5px; color: #9AA0A8;">cSubtitle</span>
      </div>
    </div>

    <div class="sc-if" value="wdIsPersuade" hint-placeholder-val="false" data-sc="if">
      <div style="max-width: 760px; margin-inline: auto; padding: clamp(18px,4vw,40px) clamp(14px,3vw,26px);">
        <div style="background: #15181D; color: #fff; border-radius: 26px; padding: clamp(24px,4vw,40px); display: flex; flex-direction: column; gap: 18px;">
          <span style="font-size: 11.5px; font-weight: 800; color: #FF8A5C;">یک لحظه صبر کنید</span>
          <span style="font-size: clamp(21px,3.4vw,30px); font-weight: 800; line-height: 1.55; letter-spacing: -.6px; text-wrap: pretty;">cName هنوز به شما تکیه کرده است</span>
          <p style="margin: 0; font-size: 14.5px; color: rgba(255,255,255,.72); line-height: 2.2; text-wrap: pretty;">cStory</p>
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,150px),1fr)); gap: 11px;">
            <div class="sc-if" value="cHasGiven" hint-placeholder-val="true" data-sc="if">
              <div style="background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.1); border-radius: 16px; padding: 15px; display: flex; flex-direction: column; gap: 6px;">
                <span style="font-size: 11.5px; color: rgba(255,255,255,.55);">شما تا امروز پرداخته‌اید</span>
                <span style="font-size: 19px; font-weight: 800; color: #FFA51F;">cTotalGiven</span>
              </div>
            </div>
            <div class="sc-if" value="cHasMonths" hint-placeholder-val="true" data-sc="if">
              <div style="background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.1); border-radius: 16px; padding: 15px; display: flex; flex-direction: column; gap: 6px;">
                <span style="font-size: 11.5px; color: rgba(255,255,255,.55);">مدت همراهی شما</span>
                <span style="font-size: 19px; font-weight: 800;">cMonths</span>
              </div>
            </div>
            <div style="background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.1); border-radius: 16px; padding: 15px; display: flex; flex-direction: column; gap: 6px;">
              <span style="font-size: 11.5px; color: rgba(255,255,255,.55);">وضعیت پرونده</span>
              <span style="font-size: 19px; font-weight: 800;">cPctLabel</span>
            </div>
          </div>
          <p style="margin: 0; font-size: 13.5px; color: rgba(255,255,255,.6); line-height: 2.2; text-wrap: pretty;">اگر مشکل، مبلغ یا زمان پرداخت است، لازم نیست پرونده را رها کنید: می‌توانید مبلغ را کم کنید، موعد را جابه‌جا کنید یا چند ماه توقف موقت بگیرید. پرونده شما محفوظ می‌ماند و بعد از دوره توقف، اولویت بازگشت همان پرونده به شما داده می‌شود.</p>
          <div style="display: flex; gap: 11px; flex-wrap: wrap; padding-top: 6px;">
            <span onClick="wdCancel" style="flex: 1 1 220px; height: 54px; border-radius: 15px; background: #F4511E; color: #fff; font-size: 14.5px; font-weight: 800; display: flex; align-items: center; justify-content: center; cursor: pointer;">به حمایتم ادامه می‌دهم</span>
            <span onClick="wdGoForm" style="flex: 1 1 200px; height: 54px; border-radius: 15px; border: 1.5px solid rgba(255,255,255,.28); color: rgba(255,255,255,.75); font-size: 13.5px; font-weight: 700; display: flex; align-items: center; justify-content: center; cursor: pointer;">با این حال انصراف می‌دهم</span>
          </div>
        </div>
      </div>
    </div>

    <div class="sc-if" value="wdIsForm" hint-placeholder-val="false" data-sc="if">
      <div style="max-width: 680px; margin-inline: auto; padding: clamp(18px,4vw,40px) clamp(14px,3vw,26px);">
        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 24px; padding: clamp(20px,4vw,32px); display: flex; flex-direction: column; gap: 20px;">
          <div style="display: flex; flex-direction: column; gap: 6px;">
            <span style="font-size: 19px; font-weight: 800; letter-spacing: -.4px;">wdTitle</span>
            <span style="font-size: 13px; color: #787F88; line-height: 2.1; text-wrap: pretty;">wdNoteText</span>
          </div>
          <div style="display: flex; flex-direction: column; gap: 9px;">
            <span style="font-size: 12.5px; font-weight: 800; color: #5A6169;">انتخاب دلیل الزامی است</span>
            <div class="sc-for" list="wdReasons" as="r" hint-placeholder-count="6" data-sc="for">
              <button onClick="r.onClick" style="">r.label</button>
            </div>
          </div>
          <div style="display: flex; flex-direction: column; gap: 8px;">
            <span style="font-size: 12.5px; font-weight: 800; color: #5A6169;">توضیح بیشتر (اختیاری)</span>
            <textarea rows="4" value="wdNote" onChange="wdOnNote" placeholder="اگر توضیحی دارید بنویسید؛ به ما در پیدا کردن خیر مناسب کمک می‌کند." style="border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 12px 14px; font-size: 13px; font-family: inherit; line-height: 2; resize: vertical; background: #fff;"></textarea>
          </div>
          <div style="display: flex; gap: 11px; flex-wrap: wrap;">
            <button onClick="wdSubmit" style="">wdBtnLabel</button>
            <span onClick="wdCancel" style="height: 50px; padding: 0 18px; border: 1.5px solid #E3E6EA; border-radius: 14px; display: flex; align-items: center; font-size: 13px; font-weight: 700; color: #3A4048; cursor: pointer;">بازگشت</span>
          </div>
        </div>
      </div>
    </div>

    <div class="sc-if" value="wdIsDone" hint-placeholder-val="false" data-sc="if">
      <div style="max-width: 620px; margin-inline: auto; padding: clamp(18px,4vw,40px) clamp(14px,3vw,26px);">
        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 24px; padding: clamp(22px,4vw,34px); display: flex; flex-direction: column; gap: 16px; align-items: center; text-align: center;">
          <div style="width: 62px; height: 62px; border-radius: 20px; background: #FEF3E7; color: #8A4B08; display: flex; align-items: center; justify-content: center; font-size: 26px;">⏳</div>
          <span style="font-size: 19px; font-weight: 800; letter-spacing: -.4px;">درخواست انصراف شما ثبت شد</span>
          <p style="margin: 0; font-size: 13.5px; color: #5A6169; line-height: 2.2; text-wrap: pretty;">پرونده cName در فهرست تعهدهای شما با رنگ متفاوت نشان داده می‌شود و تا تایید مدیر مجمع در پنل شما باقی می‌ماند. پس از تایید، پرونده از پنل شما خارج و برای خیر جدید آماده می‌شود. اگر نظرتان عوض شد، پیش از تایید مدیر می‌توانید از طریق پیام‌ها اطلاع دهید.</p>
          <span style="font-size: 12.5px; font-weight: 700; color: #8A4B08; background: #FEF3E7; border: 1px solid #F3D9BD; border-radius: 12px; padding: 11px 14px; line-height: 1.9;">دلیل ثبت‌شده: wdDoneReason</span>
          <span onClick="wdBackToPanel" style="height: 50px; padding: 0 20px; border-radius: 14px; background: #15181D; color: #fff; font-size: 13.5px; font-weight: 800; display: flex; align-items: center; cursor: pointer;">بازگشت به پنل</span>
        </div>
      </div>
    </div>

    <div class="sc-if" value="cShowDossier" hint-placeholder-val="true" data-sc="if">
      <div style="max-width: 1100px; margin-inline: auto; padding: clamp(16px,3vw,26px) clamp(14px,3vw,26px) 46px; display: flex; flex-direction: column; gap: 16px;">

        <div class="sc-if" value="cIsClosed" hint-placeholder-val="false" data-sc="if">
          <div style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center; background: #EAF7F1; border: 1.5px solid #C9E9DA; border-radius: 20px; padding: 18px 20px;">
            <span style="flex: 0 0 42px; width: 42px; height: 42px; border-radius: 14px; background: #fff; color: #12805A; display: flex; align-items: center; justify-content: center; font-size: 18px;">✓</span>
            <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
              <span style="font-size: 15px; font-weight: 800; color: #0F6B4C;">این پرونده تکمیل و بسته شده است</span>
              <span style="font-size: 12.5px; color: #2C7A5C; line-height: 1.9;">cClosedNote</span>
            </div>
          </div>
        </div>

        <div class="sc-if" value="cHasCountdown" hint-placeholder-val="true" data-sc="if">
        <div style="">
          <span style="font-size: 12.5px; font-weight: 800; opacity: .7;">cCdLabel</span>
          <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <div class="sc-for" list="cCdCells" as="c" hint-placeholder-count="4" data-sc="for">
              <div style="flex: 1 1 90px; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.12); border-radius: 16px; padding: 14px 10px; display: flex; flex-direction: column; gap: 4px; align-items: center;">
                <span style="font-size: clamp(24px,4vw,34px); font-weight: 800; letter-spacing: -1px; line-height: 1; font-variant-numeric: tabular-nums;">c.num</span>
                <span style="font-size: 11.5px; opacity: .6;">c.label</span>
              </div>
            </div>
          </div>
          <div style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center; padding-top: 4px;">
            <span style="font-size: 13px; opacity: .75;">cPlan — موعد cDate</span>
            <span style="margin-inline-start: auto; font-size: clamp(18px,3vw,24px); font-weight: 800;">cAmount تومان</span>
          </div>
        </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,320px),1fr)); gap: 16px; align-items: start;">
          <div style="display: flex; flex-direction: column; gap: 16px; min-width: 0;">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 20px; padding: 20px; display: flex; flex-direction: column; gap: 14px;">
              <span style="font-size: 15.5px; font-weight: 800;">این خانواده کیست؟</span>
              <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                <div class="sc-for" list="cChips" as="ch" hint-placeholder-count="4" data-sc="for">
                  <span style="">ch.label</span>
                </div>
              </div>
              <p style="margin: 0; font-size: 13.5px; color: #3A4048; line-height: 2.3; text-wrap: pretty;">cStory</p>
              <div style="background: #FBFBFC; border: 1px solid #EFF0F2; border-radius: 14px; padding: 14px; display: flex; flex-direction: column; gap: 7px;">
                <span style="font-size: 12.5px; font-weight: 800; color: #5A6169;">چرا این پرونده وارد سامانه شد؟</span>
                <p style="margin: 0; font-size: 12.5px; color: #5A6169; line-height: 2.2; text-wrap: pretty;">cWhy</p>
              </div>
              <div style="display: flex; flex-direction: column; gap: 9px;">
                <span style="font-size: 12.5px; font-weight: 800; color: #5A6169;">مدارک تأییدشده پرونده</span>
                <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,220px),1fr)); gap: 8px;">
                  <div class="sc-for" list="cDocs" as="d" hint-placeholder-count="4" data-sc="for">
                    <div style="">
                      <span style="">d.icon</span>
                      d.label
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 20px; padding: 20px; display: flex; flex-direction: column; gap: 13px;">
              <span style="font-size: 15.5px; font-weight: 800;">ویدئوی پرونده</span>
              <div class="sc-if" value="cHasVideo" hint-placeholder-val="true" data-sc="if">
                <div style="border-radius: 16px; overflow: hidden; background: #15181D; aspect-ratio: 16/9; display: flex; align-items: center; justify-content: center; position: relative;">
                  <image-slot id="case-video-thumb" shape="rect" fit="cover" placeholder="فریم ویدئوی مددکار"></image-slot>
                  <div style="position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; pointer-events: none;">
                    <div style="width: 64px; height: 64px; border-radius: 50%; background: rgba(255,255,255,.92); color: #15181D; display: flex; align-items: center; justify-content: center; font-size: 22px;">▶</div>
                  </div>
                </div>
                <span style="font-size: 12px; color: #9AA0A8; line-height: 1.9;">cVideoNote</span>
              </div>
              <div class="sc-if" value="cNoVideo" hint-placeholder-val="false" data-sc="if">
                <span style="font-size: 12.5px; color: #9AA0A8; background: #FBFBFC; border: 1.5px dashed #E3E6EA; border-radius: 14px; padding: 22px; text-align: center; line-height: 1.9;">cVideoNote</span>
              </div>
            </div>

            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 20px; padding: 20px; display: flex; flex-direction: column; gap: 13px;">
              <span style="font-size: 15.5px; font-weight: 800;">تصاویر پرونده</span>
              <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,150px),1fr)); gap: 10px;">
                <div class="sc-for" list="cPhotos" as="ph" hint-placeholder-count="3" data-sc="for">
                  <div style="display: flex; flex-direction: column; gap: 7px;">
                    <div style="border-radius: 14px; overflow: hidden; aspect-ratio: 4/3; background: #F5F6F8;">
                      <image-slot id="ph.slot" shape="rect" fit="cover" placeholder="تصویر پرونده"></image-slot>
                    </div>
                    <span style="font-size: 11.5px; color: #9AA0A8;">ph.label</span>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div style="display: flex; flex-direction: column; gap: 16px; min-width: 0;">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 20px; padding: 20px; display: flex; flex-direction: column; gap: 13px;">
              <span style="font-size: 15.5px; font-weight: 800;">پیشرفت پرونده</span>
              <div style="height: 12px; border-radius: 20px; background: #F1F2F4; overflow: hidden;">
                <div style=""></div>
              </div>
              <span style="font-size: 12.5px; font-weight: 700; color: #5A6169;">cPctLabel</span>
              <div class="sc-if" value="cHasStats" hint-placeholder-val="true" data-sc="if">
                <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,130px),1fr)); gap: 10px;">
                  <div class="sc-if" value="cHasGiven" hint-placeholder-val="true" data-sc="if">
                    <div style="background: #FBFBFC; border: 1px solid #EFF0F2; border-radius: 14px; padding: 13px; display: flex; flex-direction: column; gap: 5px;">
                      <span style="font-size: 11.5px; color: #9AA0A8;">مجموع کمک شما</span>
                      <span style="font-size: 16px; font-weight: 800;">cTotalGiven</span>
                    </div>
                  </div>
                  <div class="sc-if" value="cHasMonths" hint-placeholder-val="true" data-sc="if">
                    <div style="background: #FBFBFC; border: 1px solid #EFF0F2; border-radius: 14px; padding: 13px; display: flex; flex-direction: column; gap: 5px;">
                      <span style="font-size: 11.5px; color: #9AA0A8;">مدت همراهی</span>
                      <span style="font-size: 16px; font-weight: 800;">cMonths</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 20px; overflow: hidden;">
              <div style="padding: 17px 20px; border-bottom: 1px solid #F0F1F3;">
                <span style="font-size: 15.5px; font-weight: 800;">پرداخت‌های شما به این پرونده</span>
              </div>
              <div class="sc-if" value="cHasPayments" hint-placeholder-val="false" data-sc="if">
                <span style="display: none;"></span>
              </div>
              <div class="sc-for" list="cPayments" as="pm" hint-placeholder-count="4" data-sc="for">
                <div style="padding: 14px 20px; border-bottom: 1px solid #F4F5F7; display: flex; gap: 11px; flex-wrap: wrap; align-items: center;">
                  <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0; flex: 1 1 130px;">
                    <span style="font-size: 13px; font-weight: 700;">pm.when</span>
                    <span style="font-size: 11.5px; color: #9AA0A8;">pm.receipt</span>
                  </div>
                  <span style="font-size: 13.5px; font-weight: 800; white-space: nowrap;">pm.amount</span>
                  <span style="font-size: 11px; font-weight: 800; background: #EAF7F1; color: #12805A; padding: 5px 10px; border-radius: 20px; white-space: nowrap;">pm.state</span>
                </div>
              </div>
              <div class="sc-if" value="cNoPayments" hint-placeholder-val="false" data-sc="if">
                <span style="display: block; padding: 20px; font-size: 12.5px; color: #9AA0A8; text-align: center; line-height: 1.9;">پرداختی برای این پرونده ثبت نشده است.</span>
              </div>
            </div>

            <div class="sc-if" value="cHasReports" hint-placeholder-val="true" data-sc="if">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 20px; overflow: hidden;">
              <div style="padding: 17px 20px; border-bottom: 1px solid #F0F1F3;">
                <span style="font-size: 15.5px; font-weight: 800;">گزارش‌های پرونده</span>
              </div>
              <div class="sc-for" list="cReports" as="rp" hint-placeholder-count="3" data-sc="for">
                <div style="padding: 15px 20px; border-bottom: 1px solid #F4F5F7; display: flex; flex-direction: column; gap: 7px;">
                  <div style="display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
                    <span style="font-size: 12.5px; font-weight: 800;">rp.when</span>
                    <span style="font-size: 11.5px; color: #9AA0A8;">rp.by</span>
                  </div>
                  <p style="margin: 0; font-size: 12.5px; color: #5A6169; line-height: 2.2; text-wrap: pretty;">rp.text</p>
                </div>
              </div>
            </div>
            </div>
          </div>
        </div>

        <div class="sc-if" value="cCanWithdraw" hint-placeholder-val="true" data-sc="if">
          <div style="display: flex; justify-content: center; padding-top: 6px;">
            <span onClick="cOpenWithdraw" style="height: 38px; padding: 0 14px; border: 1px solid #EDEEF1; border-radius: 11px; display: flex; align-items: center; font-size: 11.5px; font-weight: 700; color: #9AA0A8; cursor: pointer;">دیگر قصد حمایت ندارم</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div dir="rtl" style="min-height: 100vh; display: flex; flex-direction: column;">

  <header style="background: #fff; border-bottom: 1px solid #EAECEF; position: sticky; top: 0; z-index: 10;">
    <div style="max-width: 1180px; margin-inline: auto; padding: 12px 24px; min-height: 76px; display: flex; align-items: center; flex-wrap: wrap; gap: 16px;">
      <a href="سایت دست یاری.dc.html" style="display: flex; align-items: center; gap: 11px; color: #191C21; text-decoration: none;">
        <img src="assets/logo.png" alt="دست یاری" style="width: 44px; height: 44px; object-fit: contain; mix-blend-mode: multiply;" />
        <div style="display: flex; flex-direction: column; gap: 2px;">
          <div style="font-size: 16px; font-weight: 800; letter-spacing: -.3px;">دست یاری</div>
          <div style="font-size: 11.5px; color: #9AA0A8;">پنل خیرین</div>
        </div>
      </a>
      <div id="om-dmenu" onClick="toggleMenu" style="width: 40px; height: 40px; border-radius: 12px; border: 1px solid #EDEEF1; align-items: center; justify-content: center; color: #23262B; font-size: 17px; cursor: pointer;" style-hover="background:#F5F6F8">☰</div>
      <nav style="display: flex; gap: 4px; margin-inline-start: 22px; flex-wrap: wrap;">
        <div class="sc-for" list="navItems" as="n" hint-placeholder-count="4" data-sc="for">
          <div onClick="n.onClick" style="">n.label</div>
        </div>
      </nav>
      <div style="margin-inline-start: auto; display: flex; align-items: center; gap: 12px;">
        <div class="sc-if" value="anyOverlayOpen" hint-placeholder-val="false" data-sc="if">
          <div onClick="closeOverlays" style="position: fixed; inset: 0; z-index: 30;"></div>
        </div>
        <div style="position: relative; z-index: 41;">
          <div onClick="toggleNotif" style="position: relative; width: 40px; height: 40px; border-radius: 12px; border: 1px solid #EDEEF1; display: flex; align-items: center; justify-content: center; color: #5A6169; cursor: pointer;" style-hover="background:#F5F6F8">
            🔔
            <span style="position: absolute; top: -6px; left: -6px; min-width: 19px; height: 19px; padding: 0 5px; border-radius: 20px; background: #E5484D; border: 2px solid #fff; color: #fff; font-size: 10.5px; font-weight: 800; display: flex; align-items: center; justify-content: center;">notifCount</span>
          </div>
          <div class="sc-if" value="notifOpen" hint-placeholder-val="false" data-sc="if">
            <div style="position: absolute; top: 52px; left: 0; z-index: 40; width: min(400px,88vw); background: #fff; border: 1px solid #E3E6EA; border-radius: 18px; box-shadow: 0 26px 55px -24px rgba(20,22,26,.4); overflow: hidden;">
              <div style="padding: 15px 16px; border-bottom: 1px solid #F0F1F3; display: flex; align-items: center; gap: 10px;">
                <span style="font-size: 14.5px; font-weight: 800;">اعلان‌ها</span>
                <span style="font-size: 11.5px; background: #FDECEC; color: #C43034; padding: 3px 9px; border-radius: 20px; font-weight: 700;">notifCount خوانده‌نشده</span>
                <span onClick="closeNotif" style="margin-inline-start: auto; font-size: 12px; color: #F4511E; font-weight: 700; cursor: pointer;">خواندن همه</span>
              </div>
              <div style="max-height: 400px; overflow-y: auto;">
                <div class="sc-for" list="notifs" as="n" hint-placeholder-count="5" data-sc="for">
                  <div onClick="n.onClick" style="">
                    <div style="">n.icon</div>
                    <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
                      <span style="font-size: 13px; font-weight: 700; line-height: 1.6;">n.title</span>
                      <span style="font-size: 11.5px; color: #787F88; line-height: 1.8;">n.text</span>
                      <span style="font-size: 11px; color: #B6BBC2;">n.when</span>
                    </div>
                    <span style=""></span>
                  </div>
                </div>
              </div>
              <div style="padding: 13px 16px; text-align: center; font-size: 12.5px; color: #F4511E; font-weight: 700; cursor: pointer;">همه اعلان‌ها ←</div>
            </div>
          </div>
        </div>
        <div style="position: relative; z-index: 41; padding-inline-start: 12px; border-inline-start: 1px solid #EDEEF1;">
          <div onClick="toggleUserMenu" style="display: flex; align-items: center; gap: 10px; padding: 5px 8px; border-radius: 12px; cursor: pointer; transition: background .12s;" style-hover="background:#F5F6F8">
            <div style="width: 38px; height: 38px; border-radius: 50%; background: #FEF1EC; color: #D8420F; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 800;">ب ا</div>
            <div style="display: flex; flex-direction: column; gap: 2px;">
              <div style="font-size: 13.5px; font-weight: 700;">بهنام اسدی</div>
              <div style="font-size: 11.5px; color: #9AA0A8;">خیر سطح طلایی</div>
            </div>
            <span style="font-size: 10px; color: #9AA0A8; margin-inline-start: 4px;">▼</span>
          </div>
          <div class="sc-if" value="userMenuOpen" hint-placeholder-val="false" data-sc="if">
            <div style="position: absolute; top: 56px; left: 0; z-index: 40; width: 280px; background: #fff; border: 1px solid #E3E6EA; border-radius: 18px; box-shadow: 0 26px 55px -24px rgba(20,22,26,.4); overflow: hidden; padding: 6px 0;">
              <div style="padding: 14px 16px; border-bottom: 1px solid #F0F1F3; display: flex; flex-direction: column; gap: 3px;">
                <span style="font-size: 13.5px; font-weight: 800;">بهنام اسدی</span>
                <span style="font-size: 11.5px; color: #9AA0A8;">۰۹۱۲۳۳۴۵۵۶۷ — عضو از ۱۴۰۳</span>
              </div>
              <div onClick="goProfileTab" style="display: flex; align-items: center; gap: 11px; padding: 11px 14px; cursor: pointer;" style-hover="background:#F5F6F8">
                <div style="flex: 0 0 34px; width: 34px; height: 34px; border-radius: 11px; background: #FEF1EC; color: #D8420F; display: flex; align-items: center; justify-content: center; font-size: 14px;">☷</div>
                <div style="display: flex; flex-direction: column; gap: 2px;">
                  <span style="font-size: 13px; font-weight: 700;">ویرایش اطلاعات من</span>
                  <span style="font-size: 11px; color: #9AA0A8;">نام، عکس و شماره تماس</span>
                </div>
              </div>
              <div class="sc-for" list="userMenuItems" as="i" hint-placeholder-count="3" data-sc="for">
                <div onClick="i.onClick" style="" style-hover="background:#F5F6F8">
                  <div style="">i.icon</div>
                  <div style="display: flex; flex-direction: column; gap: 2px; min-width: 0;">
                    <span style="font-size: 13px; font-weight: 700;">i.label</span>
                    <span style="font-size: 11px; color: #9AA0A8;">i.note</span>
                  </div>
                </div>
              </div>
              <div style="display: flex; align-items: center; gap: 11px; padding: 11px 14px; margin-top: 6px; border-top: 1px solid #F0F1F3; color: #C43034; cursor: pointer;" style-hover="background:#FDECEC">
                <div style="flex: 0 0 34px; width: 34px; height: 34px; border-radius: 11px; background: #FDECEC; color: #C43034; display: flex; align-items: center; justify-content: center; font-size: 14px;">⏻</div>
                <span style="font-size: 13px; font-weight: 700;">خروج از حساب</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </header>

  <div class="sc-if" value="menuOpen" hint-placeholder-val="false" data-sc="if">
    <div onClick="closeMenu" style="position: fixed; inset: 0; z-index: 60; background: rgba(15,17,20,.5);"></div>
    <div style="position: fixed; top: 0; right: 0; bottom: 0; z-index: 61; width: min(300px,86vw); background: #fff; box-shadow: 0 0 60px -18px rgba(0,0,0,.45); display: flex; flex-direction: column; padding: 16px 14px; gap: 14px; overflow-y: auto;">
      <div style="display: flex; align-items: center; gap: 10px;">
        <img src="assets/logo.png" alt="دست یاری" style="width: 42px; height: 42px; object-fit: contain; mix-blend-mode: multiply;" />
        <div style="display: flex; flex-direction: column; gap: 2px;">
          <span style="font-size: 15px; font-weight: 800;">دست یاری</span>
          <span style="font-size: 11.5px; color: #9AA0A8;">پنل خیرین</span>
        </div>
        <div onClick="closeMenu" style="margin-inline-start: auto; width: 36px; height: 36px; border-radius: 11px; border: 1px solid #EDEEF1; display: flex; align-items: center; justify-content: center; color: #5A6169; cursor: pointer;">✕</div>
      </div>
      <div style="display: flex; flex-direction: column; gap: 4px;">
        <div class="sc-for" list="menuItems" as="m" hint-placeholder-count="6" data-sc="for">
          <div onClick="m.onClick" style="">m.label</div>
        </div>
      </div>
      <div style="margin-top: auto; display: flex; flex-direction: column; gap: 4px; border-top: 1px solid #F0F1F3; padding-top: 12px;">
        <a href="سایت دست یاری.dc.html" style="display: flex; align-items: center; gap: 9px; padding: 12px 13px; border-radius: 12px; font-size: 13.5px; font-weight: 700; color: #23262B;"><span style="color: #F4511E;">⌂</span>صفحه اصلی سایت</a>
      </div>
    </div>
  </div>

  <div style="flex: 1; max-width: 1180px; width: 100%; margin-inline: auto; padding: 24px 24px 48px; display: flex; flex-direction: column; gap: 20px;">

    <div class="sc-if" value="accountClosed" hint-placeholder-val="false" data-sc="if">
      <div style="background: #2A1416; border: 2px solid #C43034; border-radius: 22px; padding: clamp(22px,4vw,34px); display: flex; gap: 20px; flex-wrap: wrap; align-items: center;">
        <div style="flex: 0 0 58px; width: 58px; height: 58px; border-radius: 18px; background: #C43034; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 26px; font-weight: 800;">!</div>
        <div style="display: flex; flex-direction: column; gap: 9px; min-width: 0; flex: 1 1 260px;">
          <span style="font-size: clamp(20px,3vw,28px); font-weight: 800; color: #fff; letter-spacing: -.6px;">حساب شما بسته است</span>
          <span style="font-size: 13.5px; color: rgba(255,255,255,.7); line-height: 2.1;">هیچ پیامی برایتان ارسال نمی‌شود و تعهد جدیدی ثبت نمی‌گردد. اطلاعات و سابقه کمک‌های شما محفوظ است — هر زمان بخواهید با یک کلیک برمی‌گردید.</span>
        </div>
        <button onClick="reactivate" style="height: 54px; padding: 0 24px; border: 0; border-radius: 15px; background: #F4511E; color: #fff; font-size: 15px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">فعال‌سازی دوباره حساب</button>
      </div>
    </div>

    <div class="sc-if" value="isMuted" hint-placeholder-val="false" data-sc="if">
      <div style="background: #F4F8FE; border: 1px solid #CFE0F5; border-radius: 16px; padding: 15px 18px; display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
        <span style="font-size: 16px; color: #2660B8;">⏸</span>
        <span style="font-size: 13px; color: #2F5580; line-height: 2; min-width: 0; flex: 1 1 200px;">پیام‌ها و اعلان‌های شما خاموش است — یادآوری موعد پرداخت ارسال نمی‌شود.</span>
        <button onClick="unmute" style="height: 40px; padding: 0 15px; border: 1.5px solid #CFE0F5; border-radius: 12px; background: #fff; color: #2660B8; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit;">روشن کردن پیام‌ها</button>
      </div>
    </div>

    <div class="sc-if" value="isPaused" hint-placeholder-val="false" data-sc="if">
      <div style="background: #FFF6F2; border: 1px solid #F7CDBB; border-radius: 16px; padding: 15px 18px; display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
        <span style="font-size: 16px; color: #D8420F;">⌛</span>
        <span style="font-size: 13px; color: #8A3A1C; line-height: 2; min-width: 0; flex: 1 1 200px;">pausedLabel — پرونده‌هایتان موقتاً به خیر دیگری سپرده شده است.</span>
        <button onClick="resume" style="height: 40px; padding: 0 15px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit;">ازسرگیری حمایت</button>
      </div>
    </div>

    <div class="sc-if" value="isDash" hint-placeholder-val="true" data-sc="if">
    <div class="sc-if" value="intAsk" hint-placeholder-val="true" data-sc="if">
      <div style="background: #fff; border: 1.5px solid #F0D5C8; border-radius: 22px; padding: 22px; display: flex; flex-direction: column; gap: 16px;">
        <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
          <span style="flex: 0 0 38px; width: 38px; height: 38px; border-radius: 12px; background: #FEF1EC; color: #D8420F; display: flex; align-items: center; justify-content: center; font-size: 17px;">♡</span>
          <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
            <span style="font-size: 17px; font-weight: 800; letter-spacing: -.3px; text-wrap: pretty;">بیشتر دوست دارید در کدام پرونده‌ها مشارکت داشته باشید؟</span>
            <span style="font-size: 12.5px; color: #8A9099; line-height: 1.9;">یکی یا چند دسته را انتخاب کنید؛ پرونده‌های تازه همین دسته‌ها زودتر به شما اطلاع داده می‌شود.</span>
          </div>
          <span style="margin-inline-start: auto; font-size: 11.5px; font-weight: 700; background: #F5F6F8; color: #5A6169; padding: 6px 12px; border-radius: 20px; white-space: nowrap;">intCount</span>
        </div>
        <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,230px),1fr)); gap: 10px;">
          <div class="sc-for" list="intChips" as="g" hint-placeholder-count="7" data-sc="for">
            <div onClick="g.onClick" style="">
              <span style="">g.icon</span>
              <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
                <span style="">g.label</span>
                <span style="font-size: 11.5px; color: #9AA0A8; line-height: 1.85; text-wrap: pretty;">g.desc</span>
              </div>
            </div>
          </div>
        </div>
        <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
          <button onClick="intOnSave" style="">intSaveLabel</button>
          <span style="font-size: 11.5px; color: #9AA0A8; line-height: 1.9;">هر زمان می‌توانید این انتخاب را تغییر دهید.</span>
        </div>
      </div>
    </div>

    <div class="sc-if" value="intAnswered" hint-placeholder-val="false" data-sc="if">
      <div style="background: #F7FBF9; border: 1.5px solid #BFE3D0; border-radius: 20px; padding: 18px 20px; display: flex; gap: 14px; flex-wrap: wrap; align-items: center;">
        <div style="display: flex; flex-direction: column; gap: 6px; min-width: 0; flex: 1 1 260px;">
          <span style="font-size: 13.5px; font-weight: 800; color: #0F6B4C;">پرونده‌های مورد علاقه شما</span>
          <div style="display: flex; gap: 7px; flex-wrap: wrap;">
            <div class="sc-for" list="intPickedChips" as="p" hint-placeholder-count="2" data-sc="for">
              <span style="display: flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 700; background: #fff; border: 1px solid #C9E9DA; color: #0F6B4C; padding: 7px 11px; border-radius: 20px; white-space: nowrap;">p.icon p.label</span>
            </div>
          </div>
        </div>
        <button onClick="intOnEdit" style="margin-inline-start: auto; height: 42px; padding: 0 15px; border: 1px solid #C9E9DA; border-radius: 12px; background: #fff; color: #0F6B4C; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;" style-hover="background:#EAF7F1">تغییر انتخاب</button>
      </div>
    </div>

    <div class="sc-if" value="hasOverdue" hint-placeholder-val="true" data-sc="if">
      <div style="background: #fff; border: 2px solid #E5484D; border-radius: 22px; overflow: hidden; box-shadow: 0 18px 40px -26px rgba(229,72,77,.65);">
        <div style="background: #E5484D; color: #fff; padding: 16px 22px; display: flex; align-items: center; gap: 14px; flex-wrap: wrap;">
          <span style="font-size: 19px;">⚑</span>
          <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
            <span style="font-size: 16.5px; font-weight: 800; letter-spacing: -.3px;">پرداخت‌هایی که از موعد گذشته‌اند</span>
            <span style="font-size: 12.5px; color: rgba(255,255,255,.85);">overdueCount تعهد شما پرداخت نشده — مجموع overdueSum تومان</span>
          </div>
          <button style="margin-inline-start: auto; height: 42px; padding: 0 18px; border: 0; border-radius: 12px; background: #fff; color: #C43034; font-size: 13.5px; font-weight: 800; white-space: nowrap; cursor: pointer;">پرداخت همه معوقات</button>
        </div>
        <div class="sc-for" list="overdueItems" as="o" hint-placeholder-count="2" data-sc="for">
          <div style="padding: 20px 22px; border-bottom: 1px solid #F4F5F7; display: flex; gap: 18px; flex-wrap: wrap; align-items: center;">
            <div style="display: flex; flex-direction: column; gap: 8px; min-width: 0; flex: 1 1 320px;">
              <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                <span style="font-size: 18px; font-weight: 800; color: #C43034; letter-spacing: -.3px;">o.headline</span>
                <span style="font-size: 11.5px; font-weight: 700; background: #FDECEC; color: #C43034; padding: 4px 10px; border-radius: 20px;">o.late</span>
              </div>
              <div style="font-size: 14px; color: #3A4048; line-height: 2.1; text-wrap: pretty;">o.line</div>
              <div style="font-size: 11.5px; color: #9AA0A8;">o.need — o.date</div>
            </div>
            <div style="display: flex; flex-direction: column; gap: 4px; flex: 0 0 130px;">
              <span style="font-size: 20px; font-weight: 800;">o.amount</span>
              <span style="font-size: 11px; color: #9AA0A8;">تومان</span>
            </div>
            <div style="margin-inline-start: auto; display: flex; gap: 9px; flex-wrap: wrap;">
              <button style="height: 44px; padding: 0 20px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 14px; font-weight: 800; white-space: nowrap; cursor: pointer;" style-hover="background:#DE4514">پرداخت فوری</button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div style="background: #1B1E23; border-radius: 22px; padding: 26px; color: #fff; display: flex; gap: 24px; flex-wrap: wrap; align-items: center; position: relative; overflow: hidden;">
      <div style="position: absolute; inset: auto -100px -140px auto; width: 400px; height: 400px; border-radius: 50%; background: radial-gradient(circle at 30% 30%,rgba(244,81,30,.5),rgba(244,81,30,0) 65%);"></div>
      <div style="position: relative; display: flex; flex-direction: column; gap: 12px; min-width: 0; flex: 1 1 320px;">
        <span style="font-size: 12.5px; color: rgba(255,255,255,.6); font-weight: 700;">نزدیک‌ترین تعهد شما</span>
        <div style="font-size: 24px; font-weight: 800; line-height: 1.6; letter-spacing: -.4px; text-wrap: pretty;">hero.headline</div>
        <div style="font-size: 13px; color: rgba(255,255,255,.65); line-height: 2;">hero.sub</div>
        <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-top: 6px;">
          <button style="height: 46px; padding: 0 20px; border: 0; border-radius: 13px; background: #F4511E; color: #fff; font-size: 14px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#DE4514">پرداخت hero.amount تومان</button>
          <button style="height: 46px; padding: 0 16px; border: 1px solid rgba(255,255,255,.2); border-radius: 13px; background: transparent; color: #fff; font-size: 13.5px; font-weight: 700; white-space: nowrap; cursor: pointer;">جابه‌جایی موعد</button>
        </div>
      </div>
      <div style="position: relative; display: grid; grid-template-columns: repeat(auto-fit,minmax(120px,1fr)); gap: 14px; flex: 1 1 300px;">
        <div style="background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.1); border-radius: 16px; padding: 16px; display: flex; flex-direction: column; gap: 6px;">
          <span style="font-size: 11.5px; color: rgba(255,255,255,.55);">مجموع کمک شما</span>
          <span style="font-size: 20px; font-weight: 800;">stats.total</span>
        </div>
        <div style="background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.1); border-radius: 16px; padding: 16px; display: flex; flex-direction: column; gap: 6px;">
          <span style="font-size: 11.5px; color: rgba(255,255,255,.55);">تعهد این ماه</span>
          <span style="font-size: 20px; font-weight: 800; color: #FFA51F;">stats.month</span>
        </div>
        <div style="background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.1); border-radius: 16px; padding: 16px; display: flex; flex-direction: column; gap: 6px;">
          <span style="font-size: 11.5px; color: rgba(255,255,255,.55);">افراد تحت حمایت</span>
          <span style="font-size: 20px; font-weight: 800;">stats.people</span>
        </div>
        <div style="background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.1); border-radius: 16px; padding: 16px; display: flex; flex-direction: column; gap: 6px;">
          <span style="font-size: 11.5px; color: rgba(255,255,255,.55);">پرداخت به‌موقع</span>
          <span style="font-size: 20px; font-weight: 800; color: #4ED08A;">stats.onTime</span>
        </div>
      </div>
    </div>

    <div class="sc-if" value="hasTicket" hint-placeholder-val="true" data-sc="if">
      <div style="background: #fff; border: 1px solid #F7E2CE; border-radius: 18px; padding: 18px 20px; display: flex; gap: 16px; flex-wrap: wrap; align-items: center;">
        <div style="flex: 0 0 42px; width: 42px; height: 42px; border-radius: 13px; background: #FFF4E5; color: #B26A00; display: flex; align-items: center; justify-content: center; font-size: 17px;">✉</div>
        <div style="display: flex; flex-direction: column; gap: 5px; min-width: 0; flex: 1 1 260px;">
          <div style="display: flex; gap: 9px; align-items: center; flex-wrap: wrap;">
            <span style="font-size: 14px; font-weight: 800;">ticket.subject</span>
            <span style="font-size: 11.5px; font-weight: 700; background: #FFF4E5; color: #B26A00; padding: 4px 10px; border-radius: 20px;">ticket.state</span>
            <span style="font-size: 11.5px; color: #9AA0A8;">ticket.id — ticket.when</span>
          </div>
          <div style="font-size: 12.5px; color: #787F88; line-height: 1.9; text-wrap: pretty;">ticket.preview</div>
        </div>
        <div style="margin-inline-start: auto; display: flex; gap: 9px; flex-wrap: wrap;">
          <button style="height: 40px; padding: 0 15px; border: 0; border-radius: 11px; background: #23262B; color: #fff; font-size: 12.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#000">مشاهده و پاسخ</button>
          <button style="height: 40px; padding: 0 15px; border: 1px solid #EDEEF1; border-radius: 11px; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#F5F6F8">تیکت جدید</button>
        </div>
      </div>
    </div>

    <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
      <div style="padding: 18px 20px; border-bottom: 1px solid #F0F1F3; display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
        <div style="display: flex; flex-direction: column; gap: 3px;">
          <div style="font-size: 15.5px; font-weight: 800;">پیغام‌های مدیریت</div>
          <div style="font-size: 12px; color: #9AA0A8;">پیام‌های تیم دست یاری برای شما</div>
        </div>
        <span style="margin-inline-start: auto; font-size: 12px; color: #F4511E; font-weight: 700; cursor: pointer;">همه پیام‌ها</span>
      </div>
      <div class="sc-for" list="adminMsgs" as="m" hint-placeholder-count="3" data-sc="for">
        <div style="">
          <div style="">m.avatar</div>
          <div style="display: flex; flex-direction: column; gap: 7px; min-width: 0; flex: 1 1 280px;">
            <div style="display: flex; gap: 9px; align-items: center; flex-wrap: wrap;">
              <span style="font-size: 14px; font-weight: 800;">m.title</span>
              <div class="sc-if" value="m.pinned" hint-placeholder-val="false" data-sc="if">
                <span style="font-size: 11px; font-weight: 700; background: #FEF1EC; color: #D8420F; padding: 3px 9px; border-radius: 20px;">سنجاق‌شده</span>
              </div>
            </div>
            <div style="font-size: 13px; color: #3A4048; line-height: 2.1; text-wrap: pretty;">m.text</div>
            <div style="font-size: 11.5px; color: #9AA0A8;">m.from — m.when</div>
          </div>
          <div style="margin-inline-start: auto; display: flex; gap: 9px; flex-wrap: wrap;">
            <button style="height: 38px; padding: 0 14px; border: 1px solid #EDEEF1; border-radius: 11px; background: #fff; color: #23262B; font-size: 12.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#F5F6F8">m.cta</button>
            <button style="height: 38px; padding: 0 13px; border: 1px solid #EDEEF1; border-radius: 11px; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#F5F6F8">پاسخ</button>
          </div>
        </div>
      </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,520px),1fr)); gap: 20px; align-items: start;">

      <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
        <div style="padding: 18px 20px; border-bottom: 1px solid #F0F1F3; display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
          <div style="display: flex; flex-direction: column; gap: 3px;">
            <div style="font-size: 15.5px; font-weight: 800;">به کی و کِی باید کمک کنم</div>
            <div style="font-size: 12px; color: #9AA0A8;">تعهدهای شما به ترتیب نزدیک‌ترین موعد</div>
          </div>
          <span style="margin-inline-start: auto; font-size: 11.5px; background: #FDECEC; color: #C43034; padding: 4px 10px; border-radius: 20px; font-weight: 700;">dueSoonCount مورد تا ۷ روز آینده</span>
        </div>
        <div class="sc-for" list="pledges" as="p" hint-placeholder-count="5" data-sc="for">
          <div style="">
            <div style="">
              <span style="font-size: 15px; font-weight: 800;">p.whenBig</span>
              <span style="font-size: 10.5px; opacity: .8;">p.whenSmall</span>
            </div>
            <div style="display: flex; flex-direction: column; gap: 5px; min-width: 0; flex: 1 1 190px;">
              <span style="font-size: 14px; font-weight: 700;">p.text</span>
              <span style="font-size: 11.5px; color: #9AA0A8;">p.date — p.plan</span>
            </div>
            <div style="display: flex; flex-direction: column; gap: 4px; flex: 0 0 120px;">
              <span style="font-size: 14px; font-weight: 800;">p.amount</span>
              <span style="font-size: 11px; color: #9AA0A8;">تومان</span>
            </div>
            <div style="margin-inline-start: auto; display: flex; gap: 8px; flex-wrap: wrap;">
              <button style="">p.payLabel</button>
              <button style="height: 36px; padding: 0 12px; border: 1px solid #EDEEF1; border-radius: 10px; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#F5F6F8">جزئیات</button>
            </div>
          </div>
        </div>
        <div style="padding: 15px 20px; display: flex; align-items: center; gap: 12px; flex-wrap: wrap; font-size: 12.5px; color: #9AA0A8;">
          <span>جمع تعهد باقی‌مانده تا پایان ماه: <b style="color: #23262B;">monthLeft تومان</b></span>
          <span style="margin-inline-start: auto; color: #F4511E; font-weight: 700; cursor: pointer;">پرداخت یکجای همه ←</span>
        </div>
      </div>

      <div style="display: flex; flex-direction: column; gap: 20px;">
        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
          <div style="padding: 18px 20px; border-bottom: 1px solid #F0F1F3; display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
            <div style="font-size: 15.5px; font-weight: 800;">افرادی که حمایت می‌کنید</div>
            <span style="margin-inline-start: auto; font-size: 12px; color: #F4511E; font-weight: 700; cursor: pointer;">همه</span>
          </div>
          <div class="sc-for" list="supported" as="s" hint-placeholder-count="4" data-sc="for">
            <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 13px; padding: 14px 20px; border-bottom: 1px solid #F4F5F7;" style-hover="background:#FCFCFD">
              <div style="flex: 0 0 40px; width: 40px; height: 40px; border-radius: 13px; background: #F5F6F8; color: #5A6169; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 800;">s.initials</div>
              <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0; flex: 1 1 140px;">
                <span style="font-size: 13.5px; font-weight: 700;">s.name</span>
                <span style="font-size: 11.5px; color: #9AA0A8;">s.type — s.months</span>
              </div>
              <div style="display: flex; flex-direction: column; gap: 5px; flex: 0 0 120px;">
                <div style="height: 5px; background: #F2F3F5; border-radius: 5px; overflow: hidden;"><span style=""></span></div>
                <span style="font-size: 11px; color: #9AA0A8;">s.pct تامین شده</span>
              </div>
              <div style="display: flex; flex-direction: column; gap: 4px; flex: 0 0 100px; align-items: flex-end;">
                <span style="font-size: 13px; font-weight: 800;">s.given</span>
                <span style="font-size: 11px; color: #9AA0A8;">کمک شما</span>
              </div>
            </div>
          </div>
        </div>

        <div onClick="goFund" style="position: relative; overflow: hidden; background: #15181D; border: 1px solid rgba(255,255,255,.08); border-radius: 20px; padding: 22px; display: flex; gap: 18px; flex-wrap: wrap; align-items: center; cursor: pointer; box-shadow: 0 20px 44px -30px rgba(20,22,26,.8);">
          <span style="position: absolute; inset-inline-start: -40px; top: -60px; width: 200px; height: 200px; border-radius: 50%; background: radial-gradient(circle,rgba(244,81,30,.28),transparent 70%); pointer-events: none;"></span>
          <div style="flex: 0 0 52px; width: 52px; height: 52px; border-radius: 16px; background: rgba(244,81,30,.16); border: 1px solid rgba(244,81,30,.3); color: #FF8A5C; display: flex; align-items: center; justify-content: center; font-size: 22px;">⛁</div>
          <div style="display: flex; flex-direction: column; gap: 7px; min-width: 0; flex: 1 1 240px;">
            <div style="display: flex; gap: 9px; align-items: center; flex-wrap: wrap;">
              <span style="font-size: 15.5px; font-weight: 800; color: #fff; letter-spacing: -.3px;">از کمک شما به پرونده‌ها، یک ریال هم برداشت نمی‌شود</span>
              <span style="font-size: 10.5px; font-weight: 800; background: rgba(78,208,138,.14); border: 1px solid rgba(78,208,138,.3); color: #4ED08A; padding: 4px 9px; border-radius: 20px; white-space: nowrap;">۱۰۰٪ به پرونده</span>
            </div>
            <span style="font-size: 12.5px; color: rgba(255,255,255,.62); line-height: 2; text-wrap: pretty;">هزینه‌های اداره مجمع — راستی‌آزمایی، بازدید میدانی و نگهداری سامانه — از صندوقی مستقل تأمین می‌شود. اگر بخواهید، می‌توانید جداگانه از آن حمایت کنید.</span>
          </div>
          <div style="display: flex; flex-direction: column; gap: 8px; align-items: flex-end; min-width: 0;">
            <span style="height: 46px; padding: 0 18px; border-radius: 13px; background: #F4511E; color: #fff; display: flex; align-items: center; gap: 8px; font-size: 13.5px; font-weight: 800; white-space: nowrap;">حمایت از صندوق اداره مجمع <span style="font-size: 15px;">←</span></span>
            <span style="font-size: 11px; color: rgba(255,255,255,.45); white-space: nowrap;">اختیاری — قابل لغو در هر زمان</span>
          </div>
        </div>

        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
          <div style="padding: 18px 20px; border-bottom: 1px solid #F0F1F3; display: flex; flex-direction: column; gap: 3px;">
            <div style="font-size: 15.5px; font-weight: 800;">پیشنهاد برای شما</div>
            <div style="font-size: 12px; color: #9AA0A8;">بر اساس سابقه حمایت و توان ماهانه شما</div>
          </div>
          <div class="sc-for" list="suggestions" as="g" hint-placeholder-count="3" data-sc="for">
            <div style="padding: 16px 20px; border-bottom: 1px solid #F4F5F7; display: flex; flex-direction: column; gap: 11px;">
              <div style="display: flex; align-items: center; gap: 11px; flex-wrap: wrap;">
                <div style="flex: 0 0 38px; width: 38px; height: 38px; border-radius: 12px; background: #FEF1EC; color: #D8420F; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 800;">g.initials</div>
                <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
                  <span style="font-size: 13.5px; font-weight: 700;">g.name</span>
                  <span style="font-size: 11.5px; color: #9AA0A8;">g.type — g.city</span>
                </div>
                <span style="margin-inline-start: auto;">g.tag</span>
              </div>
              <div style="font-size: 12.5px; color: #5A6169; line-height: 1.9; text-wrap: pretty;">g.reason</div>
              <div style="display: flex; flex-direction: column; gap: 6px;">
                <div style="height: 6px; background: #F2F3F5; border-radius: 5px; overflow: hidden;"><span style=""></span></div>
                <div style="display: flex; justify-content: space-between; font-size: 11.5px; color: #9AA0A8;">
                  <span>g.raised از g.need</span>
                  <span>مانده g.left</span>
                </div>
              </div>
              <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                <button style="height: 36px; padding: 0 14px; border: 0; border-radius: 10px; background: #F4511E; color: #fff; font-size: 12.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#DE4514">g.cta</button>
                <button style="height: 36px; padding: 0 12px; border: 1px solid #EDEEF1; border-radius: 10px; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#F5F6F8">مشاهده پرونده</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
      <div style="padding: 18px 20px; border-bottom: 1px solid #F0F1F3; display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
        <div style="font-size: 15.5px; font-weight: 800;">پرداخت‌های اخیر شما</div>
        <span style="margin-inline-start: auto; font-size: 12px; color: #F4511E; font-weight: 700; cursor: pointer;">صورت‌حساب سالانه</span>
      </div>
      <div style="display: flex; align-items: center; gap: 14px; padding: 11px 20px; background: #FBFBFC; border-bottom: 1px solid #F0F1F3; font-size: 11.5px; color: #9AA0A8; font-weight: 700;">
        <span style="flex: 0 0 130px;">تاریخ</span>
        <span style="flex: 1 1 160px; min-width: 0;">نیازمند</span>
        <span style="flex: 0 0 130px;">مبلغ</span>
        <span style="flex: 0 0 120px;">روش</span>
        <span style="flex: 0 0 110px;">کد پیگیری</span>
        <span style="flex: 0 0 100px;">رسید</span>
      </div>
      <div class="sc-for" list="payments" as="t" hint-placeholder-count="5" data-sc="for">
        <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 14px; padding: 13px 20px; border-bottom: 1px solid #F4F5F7;" style-hover="background:#FCFCFD">
          <span style="flex: 0 0 130px; font-size: 12.5px; color: #5A6169;">t.date</span>
          <span style="flex: 1 1 160px; min-width: 0; font-size: 13px; font-weight: 700;">t.needy</span>
          <span style="flex: 0 0 130px; font-size: 13px; font-weight: 800;">t.amount</span>
          <span style="flex: 0 0 120px; font-size: 12px; color: #5A6169;">t.way</span>
          <span style="flex: 0 0 110px; font-size: 12px; color: #9AA0A8;">t.ref</span>
          <span style="flex: 0 0 100px; font-size: 12.5px; font-weight: 700; color: #F4511E; cursor: pointer;">دانلود</span>
        </div>
      </div>
      <div class="sc-if" value="paymentsPager.show" hint-placeholder-val="true" data-sc="if">
        <div style="padding: 14px 20px; display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
          <span style="font-size: 12.5px; color: #8A9099;">paymentsPager.info</span>
          <div style="margin-inline-start: auto; display: flex; gap: 7px; flex-wrap: wrap; align-items: center;">
            <button onClick="paymentsPager.prev" style="min-width: 36px; height: 36px; border-radius: 11px; border: 1px solid #EDEEF1; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; cursor: pointer; font-family: inherit;">‹</button>
            <div class="sc-for" list="paymentsPager.btns" as="b" hint-placeholder-count="2" data-sc="for">
              <button onClick="b.onClick" style="">b.label</button>
            </div>
            <button onClick="paymentsPager.next" style="min-width: 36px; height: 36px; border-radius: 11px; border: 1px solid #EDEEF1; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; cursor: pointer; font-family: inherit;">›</button>
          </div>
        </div>
      </div>
    </div>
    </div>

    <div class="sc-if" value="isFundTab" hint-placeholder-val="false" data-sc="if">
      <div style="display: flex; flex-direction: column; gap: 16px;">

        <div style="background: #15181D; color: #fff; border-radius: 22px; padding: clamp(20px,3vw,32px); display: flex; flex-direction: column; gap: 16px;">
          <div style="display: flex; align-items: center; gap: 10px; align-self: flex-start; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.14); padding: 7px 14px; border-radius: 30px;">
            <span style="width: 7px; height: 7px; border-radius: 50%; background: #4ED08A;"></span>
            <span style="font-size: 12px; color: rgba(255,255,255,.8); font-weight: 700;">جدا از کمک‌های پرونده‌ای</span>
          </div>
          <span style="font-size: clamp(19px,2.8vw,26px); font-weight: 800; letter-spacing: -.6px; line-height: 1.6;">کمک شما به پرونده‌ها دست‌نخورده می‌ماند؛ اداره مجمع هزینه‌ی جداگانه‌ای دارد</span>
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,280px),1fr)); gap: clamp(16px,3vw,32px);">
          <p style="margin: 0; font-size: 14px; color: rgba(255,255,255,.72); line-height: 2.2; text-wrap: pretty;">سیاست دست یاری از روز اول یک اصل ساده داشته است: از کمکی که برای یک پرونده می‌دهید، حتی یک ریال برای هزینه‌های خودمان برنمی‌داریم. مبلغی که برای درمان یک بیمار یا اجاره‌بهای یک خانواده می‌پردازید، تمام و کمال به همان مورد می‌رسد و رسید آن در پنل شما ثبت می‌شود.</p>
          <p style="margin: 0; font-size: 14px; color: rgba(255,255,255,.72); line-height: 2.2; text-wrap: pretty;">اما راستی‌آزمایی هر پرونده، بازدید میدانی، پیگیری تا لحظه تحویل و نگهداری این سامانه، خودش هزینه دارد. این هزینه‌ها از یک صندوق مستقل تأمین می‌شود که فقط از حامیان اداری، وقف اختصاصی و کمک‌های داوطلبانه‌ی خیرینی مثل شما پر می‌شود. اگر این صندوق خالی بماند، سرعت و دقت بررسی پرونده‌ها کم می‌شود — نه اینکه از سهم نیازمندان برداشت شود.</p>
          </div>
          <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="شفافیت مالی.dc.html" style="height: 48px; padding: 0 18px; border-radius: 13px; border: 1.5px solid rgba(255,255,255,.22); color: #fff; display: flex; align-items: center; font-size: 13.5px; font-weight: 700;">گزارش حسابرسی صندوق</a>
          </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,180px),1fr)); gap: 12px;">
          <div class="sc-for" list="fundStats" as="s" hint-placeholder-count="4" data-sc="for">
            <div style="">
              <span style="font-size: 11.5px; color: #8A9099;">s.label</span>
              <span style="">s.value</span>
              <span style="font-size: 11.5px; color: #9AA0A8;">s.note</span>
            </div>
          </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,300px),1fr)); gap: 16px; align-items: start;">
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 14px;">
            <div style="display: flex; flex-direction: column; gap: 5px;">
              <span style="font-size: 16px; font-weight: 800;">هزینه‌های جاری صندوق شامل چیست؟</span>
              <span style="font-size: 12px; color: #9AA0A8;">سهم هر ردیف از هزینه ماه گذشته — بر پایه صورت‌های مالی</span>
            </div>
            <div class="sc-for" list="fundCosts" as="c" hint-placeholder-count="6" data-sc="for">
              <div style="display: flex; gap: 12px; align-items: flex-start; padding: 13px 14px; border: 1px solid #F0F1F3; border-radius: 15px;">
                <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0; flex: 1 1 180px;">
                  <span style="font-size: 13.5px; font-weight: 800;">c.title</span>
                  <span style="font-size: 12px; color: #6B7280; line-height: 2;">c.note</span>
                </div>
                <span style="font-size: 13px; font-weight: 800; color: #D8420F; white-space: nowrap;">c.share</span>
              </div>
            </div>
            <div style="display: flex; gap: 10px; align-items: flex-start; background: #F7FBF9; border: 1px solid #DFF0E7; border-radius: 14px; padding: 13px 15px;">
              <span style="color: #12805A; font-weight: 800;">✓</span>
              <span style="font-size: 12px; color: #3F6B57; line-height: 2;">هیچ‌یک از این ردیف‌ها از کمک‌های پرونده‌ای تأمین نمی‌شود. تفکیک این دو حساب در گزارش حسابرسی مستقل قابل بررسی است.</span>
            </div>
          </div>

          <div style="display: flex; flex-direction: column; gap: 16px;">
            <div style="background: #FFF6F2; border: 1px solid #F7CDBB; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 14px;">
              <div style="display: flex; flex-direction: column; gap: 5px;">
                <span style="font-size: 16px; font-weight: 800; color: #8A3A1C;">حمایت از هزینه‌های اداره مجمع</span>
                <span style="font-size: 12px; color: #8A3A1C;">اختیاری، قابل لغو در هر زمان، جدا از کمک به پرونده‌ها</span>
              </div>
              <div style="display: flex; gap: 7px; background: #fff; padding: 5px; border-radius: 13px;">
                <div class="sc-for" list="fundModes" as="m" hint-placeholder-count="2" data-sc="for">
                  <button onClick="m.onClick" style="">m.label</button>
                </div>
              </div>
              <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                <div class="sc-for" list="fundAmounts" as="a" hint-placeholder-count="4" data-sc="for">
                  <button onClick="a.onClick" style="">a.label</button>
                </div>
              </div>
              <div style="display: flex; flex-direction: column; gap: 7px;">
                <label style="font-size: 12.5px; font-weight: 700; color: #8A3A1C;">مبلغ (تومان)</label>
                <input type="text" value="fundAmountValue" onChange="onFundAmount" style="height: 54px; border: 1.5px solid #F0D5C8; border-radius: 13px; padding: 0 14px; font-size: 17px; font-weight: 800; background: #fff; font-family: inherit;" />
              </div>
              <span style="font-size: 12.5px; color: #8A3A1C; line-height: 2;">fundImpact</span>
              <button style="height: 54px; border: 0; border-radius: 14px; background: #F4511E; color: #fff; font-size: 15px; font-weight: 800; cursor: pointer;">پرداخت به صندوق اداره مجمع</button>
              <span style="font-size: 11.5px; color: #8A3A1C; line-height: 2;">این مبلغ در گزارش شما با عنوان «حمایت از هزینه‌های اداری» ثبت می‌شود و با کمک‌های پرونده‌ای شما مخلوط نمی‌شود.</span>
            </div>

            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 12px;">
              <span style="font-size: 15px; font-weight: 800;">حمایت‌های اداری من</span>
              <div class="sc-for" list="fundMyHistory" as="h" hint-placeholder-count="3" data-sc="for">
                <div style="display: flex; align-items: center; gap: 12px; padding: 12px; border: 1px solid #F0F1F3; border-radius: 14px;">
                  <div style="flex: 0 0 32px; width: 32px; height: 32px; border-radius: 10px; background: #F7FBF9; color: #12805A; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 800;">✓</div>
                  <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
                    <span style="font-size: 12.5px; font-weight: 800;">h.title</span>
                    <span style="font-size: 11px; color: #9AA0A8;">h.when</span>
                  </div>
                  <span style="margin-inline-start: auto; font-size: 13px; font-weight: 800; white-space: nowrap;">h.amount</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 12px;">
          <span style="font-size: 15px; font-weight: 800;">تعهد ما به شما</span>
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,240px),1fr)); gap: 12px;">
            <div class="sc-for" list="fundPrinciples" as="p" hint-placeholder-count="4" data-sc="for">
              <div style="display: flex; gap: 11px; align-items: flex-start; background: #FAFAFB; border: 1px solid #EFF0F2; border-radius: 15px; padding: 14px 15px;">
                <span style="color: #12805A; font-weight: 800;">✓</span>
                <span style="font-size: 12.5px; color: #4B5158; line-height: 2.1;">p</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="sc-if" value="isPledgesTab" hint-placeholder-val="false" data-sc="if">
      <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
        <div style="padding: 18px 20px; border-bottom: 1px solid #F0F1F3; display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
          <div style="display: flex; flex-direction: column; gap: 3px;">
            <div style="font-size: 15.5px; font-weight: 800;">تعهدهای من</div>
            <div style="font-size: 12px; color: #9AA0A8;">همه تعهدها — معوق، در پیش و پرداخت‌شده</div>
          </div>
          <span style="margin-inline-start: auto; font-size: 12.5px; color: #787F88;">تعهد باقی‌مانده ماه: <b style="color: #23262B;">monthLeft تومان</b></span>
        </div>
        <div style="display: flex; align-items: center; gap: 14px; padding: 11px 20px; background: #FBFBFC; border-bottom: 1px solid #F0F1F3; font-size: 11.5px; color: #9AA0A8; font-weight: 700;">
          <span style="flex: 1 1 180px; min-width: 0;">نیازمند و نیاز</span>
          <span style="flex: 0 0 190px;">الگو و قسط</span>
          <span style="flex: 0 0 130px;">تاریخ موعد</span>
          <span style="flex: 0 0 130px;">مبلغ</span>
          <span style="flex: 0 0 120px;">وضعیت</span>
          <span style="flex: 0 0 110px;"></span>
        </div>
        <div class="sc-for" list="allPledges" as="p" hint-placeholder-count="5" data-sc="for">
          <div style="">
            <div style="flex: 1 1 180px; min-width: 0; display: flex; flex-direction: column; gap: 4px;">
              <span style="font-size: 13.5px; font-weight: 700;">p.who</span>
              <span style="font-size: 11.5px; color: #9AA0A8;">p.need</span>
              <div class="sc-if" value="p.isPending" hint-placeholder-val="false" data-sc="if">
                <span style="font-size: 11px; font-weight: 800; color: #8A4B08; background: #FEF3E7; border: 1px solid #F3D9BD; padding: 4px 9px; border-radius: 8px; align-self: flex-start;">p.pendLabel</span>
              </div>
            </div>
            <span style="flex: 0 0 190px; font-size: 12px; color: #5A6169;">p.plan</span>
            <span style="flex: 0 0 130px; font-size: 12.5px; color: #5A6169;">p.date</span>
            <span style="flex: 0 0 130px; font-size: 13.5px; font-weight: 800;">p.amount</span>
            <span style="flex: 0 0 120px;"><span style="">p.state</span></span>
            <span onClick="p.onDetails" style="flex: 0 0 110px; font-size: 12.5px; font-weight: 700; color: #F4511E; cursor: pointer;">جزئیات ←</span>
          </div>
        </div>
        <div class="sc-if" value="pledgePager.show" hint-placeholder-val="true" data-sc="if">
          <div style="padding: 14px 20px; display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
            <span style="font-size: 12.5px; color: #8A9099;">pledgePager.info</span>
            <div style="margin-inline-start: auto; display: flex; gap: 7px; flex-wrap: wrap; align-items: center;">
              <button onClick="pledgePager.prev" style="min-width: 36px; height: 36px; border-radius: 11px; border: 1px solid #EDEEF1; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; cursor: pointer; font-family: inherit;">‹</button>
              <div class="sc-for" list="pledgePager.btns" as="b" hint-placeholder-count="3" data-sc="for">
                <button onClick="b.onClick" style="">b.label</button>
              </div>
              <button onClick="pledgePager.next" style="min-width: 36px; height: 36px; border-radius: 11px; border: 1px solid #EDEEF1; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; cursor: pointer; font-family: inherit;">›</button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="sc-if" value="isPeopleTab" hint-placeholder-val="false" data-sc="if">
      <div style="display: flex; gap: 10px; flex-wrap: wrap;">
        <div class="sc-for" list="peopleSegChips" as="c" hint-placeholder-count="2" data-sc="for">
          <div onClick="c.onClick" style="">c.label<span style="">c.count</span></div>
        </div>
      </div>
      <div class="sc-if" value="peoplePager.show" hint-placeholder-val="true" data-sc="if">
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

        <div class="sc-if" value="sgDone" hint-placeholder-val="false" data-sc="if">
          <div style="margin: 16px 24px 0; background: #F7FBF9; border: 1px solid #BFE3D0; border-radius: 14px; padding: 14px 16px; display: flex; gap: 11px; flex-wrap: wrap; align-items: center;">
            <span style="font-size: 15px; color: #12805A;">✓</span>
            <span style="font-size: 12.5px; font-weight: 700; color: #0F6B4C; line-height: 1.9; min-width: 0; flex: 1 1 240px;">sgDoneText</span>
            <span onClick="sgClear" style="font-size: 12px; color: #5A6169; font-weight: 700; cursor: pointer;">بستن</span>
          </div>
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

    <div class="sc-if" value="isPaymentsTab" hint-placeholder-val="false" data-sc="if">
      <div style="display: flex; flex-direction: column; gap: 16px;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(210px,1fr)); gap: 16px;">
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 9px;">
            <span style="font-size: 13px; color: #787F88; font-weight: 600;">جمع پرداخت‌های شما</span>
            <span style="font-size: 25px; font-weight: 800;">payYearTotal<span style="font-size: 13px; font-weight: 500; color: #9AA0A8;"> تومان</span></span>
            <span style="font-size: 11.5px; color: #9AA0A8;">payYearCount پرداخت ثبت‌شده</span>
          </div>
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 9px;">
            <span style="font-size: 13px; color: #787F88; font-weight: 600;">مجموع کل از ابتدا</span>
            <span style="font-size: 25px; font-weight: 800;">stats.total<span style="font-size: 13px; font-weight: 500; color: #9AA0A8;"> تومان</span></span>
            <span style="font-size: 11.5px; color: #12805A;">نرخ پرداخت به‌موقع stats.onTime</span>
          </div>
          <div style="background: #1B1E23; border-radius: 18px; padding: 20px; color: #fff; display: flex; flex-direction: column; gap: 9px;">
            <span style="font-size: 13px; color: rgba(255,255,255,.65); font-weight: 600;">صورت‌حساب مالیاتی</span>
            <span style="font-size: 15px; font-weight: 800; color: #FFA51F;">گزارش سال ۱۴۰۴ آماده است</span>
            <span style="font-size: 12px; color: rgba(255,255,255,.55); cursor: pointer;">دانلود PDF ←</span>
          </div>
        </div>
        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
          <div style="padding: 18px 20px; border-bottom: 1px solid #F0F1F3; font-size: 15.5px; font-weight: 800;">همه پرداخت‌های من</div>
          <div style="display: flex; align-items: center; gap: 14px; padding: 11px 20px; background: #FBFBFC; border-bottom: 1px solid #F0F1F3; font-size: 11.5px; color: #9AA0A8; font-weight: 700;">
            <span style="flex: 0 0 130px;">تاریخ</span>
            <span style="flex: 1 1 160px; min-width: 0;">نیازمند</span>
            <span style="flex: 0 0 130px;">مبلغ</span>
            <span style="flex: 0 0 120px;">روش</span>
            <span style="flex: 0 0 110px;">کد پیگیری</span>
            <span style="flex: 0 0 100px;">رسید</span>
          </div>
          <div class="sc-for" list="allPayments" as="t" hint-placeholder-count="8" data-sc="for">
            <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 14px; padding: 13px 20px; border-bottom: 1px solid #F4F5F7;" style-hover="background:#FCFCFD">
              <span style="flex: 0 0 130px; font-size: 12.5px; color: #5A6169;">t.date</span>
              <span style="flex: 1 1 160px; min-width: 0; font-size: 13px; font-weight: 700;">t.needy</span>
              <span style="flex: 0 0 130px; font-size: 13px; font-weight: 800;">t.amount</span>
              <span style="flex: 0 0 120px; font-size: 12px; color: #5A6169;">t.way</span>
              <span style="flex: 0 0 110px; font-size: 12px; color: #9AA0A8;">t.ref</span>
              <span style="flex: 0 0 100px; font-size: 12.5px; font-weight: 700; color: #F4511E; cursor: pointer;">دانلود</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="sc-if" value="isTicketsTab" hint-placeholder-val="false" data-sc="if">
      <div style="display: flex; flex-direction: column; gap: 16px;">
        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; gap: 14px; flex-wrap: wrap; align-items: center;">
          <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0; flex: 1 1 240px;">
            <span style="font-size: 15px; font-weight: 800;">سوالی دارید؟</span>
            <span style="font-size: 12.5px; color: #787F88; line-height: 1.9;">درباره تعهد، رسید، تغییر موعد یا برداشتن پرونده جدید پیام بگذارید — میانگین پاسخ ۴۲ دقیقه.</span>
          </div>
          <button style="margin-inline-start: auto; height: 44px; padding: 0 18px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#DE4514">+ تیکت جدید</button>
        </div>
        <div class="sc-for" list="myTickets" as="t" hint-placeholder-count="3" data-sc="for">
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px 20px; display: flex; flex-direction: column; gap: 10px;">
            <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
              <span style="font-size: 11.5px; color: #9AA0A8; font-weight: 700;">t.id</span>
              <span style="font-size: 14px; font-weight: 800;">t.subject</span>
              <span style="">t.state</span>
              <span style="margin-inline-start: auto; font-size: 11.5px; color: #9AA0A8;">t.when</span>
            </div>
            <div style="font-size: 13px; color: #3A4048; line-height: 2; text-wrap: pretty;">t.last</div>
            <div style="display: flex; gap: 9px; flex-wrap: wrap;">
              <button style="height: 36px; padding: 0 13px; border: 1px solid #EDEEF1; border-radius: 10px; background: #fff; color: #23262B; font-size: 12.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#F5F6F8">مشاهده گفتگو</button>
            </div>
          </div>
        </div>
        <div class="sc-if" value="ticketsPager.show" hint-placeholder-val="true" data-sc="if">
          <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
            <span style="font-size: 12.5px; color: #8A9099;">ticketsPager.info</span>
            <div style="margin-inline-start: auto; display: flex; gap: 7px; flex-wrap: wrap; align-items: center;">
              <button onClick="ticketsPager.prev" style="min-width: 36px; height: 36px; border-radius: 11px; border: 1px solid #EDEEF1; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; cursor: pointer; font-family: inherit;">‹</button>
              <div class="sc-for" list="ticketsPager.btns" as="b" hint-placeholder-count="2" data-sc="for">
                <button onClick="b.onClick" style="">b.label</button>
              </div>
              <button onClick="ticketsPager.next" style="min-width: 36px; height: 36px; border-radius: 11px; border: 1px solid #EDEEF1; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; cursor: pointer; font-family: inherit;">›</button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="sc-if" value="isProfileTab" hint-placeholder-val="false" data-sc="if">
      <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,380px),1fr)); gap: 20px; align-items: start;">
        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 22px; display: flex; flex-direction: column; gap: 18px;">
          <div style="font-size: 15.5px; font-weight: 800;">ویرایش اطلاعات</div>
          <div style="display: flex; gap: 18px; flex-wrap: wrap; align-items: center; padding-bottom: 18px; border-bottom: 1px solid #F2F3F5;">
            <div style="flex: 0 0 86px; width: 86px; height: 86px; border-radius: 26px; background: #FEF1EC; color: #D8420F; display: flex; align-items: center; justify-content: center; font-size: 22px; font-weight: 800;">ب ا</div>
            <div style="display: flex; flex-direction: column; gap: 9px; min-width: 0; flex: 1 1 200px;">
              <span style="font-size: 13px; font-weight: 700; color: #4E555E;">عکس پروفایل</span>
              <span style="font-size: 11.5px; color: #9AA0A8; line-height: 1.8;">JPG یا PNG تا ۲ مگابایت — مربعی بهترین نتیجه را می‌دهد.</span>
              <div style="display: flex; gap: 9px; flex-wrap: wrap;">
                <button style="height: 38px; padding: 0 14px; border: 0; border-radius: 11px; background: #23262B; color: #fff; font-size: 12.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#000">انتخاب عکس جدید</button>
                <button style="height: 38px; padding: 0 14px; border: 1px solid #EDEEF1; border-radius: 11px; background: #fff; color: #C43034; font-size: 12.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#FDECEC">حذف عکس</button>
              </div>
            </div>
          </div>
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(190px,1fr)); gap: 14px;">
            <label style="display: flex; flex-direction: column; gap: 8px;">
              <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">نام و نام خانوادگی</span>
              <input type="text" value="بهنام اسدی" style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; font-size: 13.5px; background: #FBFBFC;" style-focus="border-color:#F4511E;background:#fff" />
            </label>
            <label style="display: flex; flex-direction: column; gap: 8px;">
              <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">شماره موبایل</span>
              <input type="text" value="۰۹۱۲۳۳۴۵۵۶۷" style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; font-size: 13.5px; background: #FBFBFC;" style-focus="border-color:#F4511E;background:#fff" />
            </label>
            <label style="display: flex; flex-direction: column; gap: 8px;">
              <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">ایمیل</span>
              <input type="text" placeholder="اختیاری" style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; font-size: 13.5px; background: #FBFBFC;" style-focus="border-color:#F4511E;background:#fff" />
            </label>
            <label style="display: flex; flex-direction: column; gap: 8px;">
              <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">شهر</span>
              <input type="text" value="تهران" style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; font-size: 13.5px; background: #FBFBFC;" style-focus="border-color:#F4511E;background:#fff" />
            </label>
            <label style="display: flex; flex-direction: column; gap: 8px;">
              <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">روش ارتباط ترجیحی</span>
              <select style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 12px; font-size: 13.5px; background: #FBFBFC; color: #4E555E;">
                <option>پیامک</option><option>تماس تلفنی</option><option>واتس‌اپ</option><option>ایمیل</option>
              </select>
            </label>
            <label style="display: flex; flex-direction: column; gap: 8px;">
              <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">نمایش نام در گزارش عمومی</span>
              <select style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 12px; font-size: 13.5px; background: #FBFBFC; color: #4E555E;">
                <option>ناشناس</option><option>با نام کامل</option><option>با حرف اول نام</option>
              </select>
            </label>
          </div>
          <button style="align-self: flex-start; height: 44px; padding: 0 20px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13.5px; font-weight: 700; cursor: pointer;" style-hover="background:#DE4514">ذخیره تغییرات</button>
        </div>

        <div style="display: flex; flex-direction: column; gap: 20px;">
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 14px;">
            <div style="font-size: 15px; font-weight: 800;">تنظیمات یادآوری</div>
            <label style="display: flex; align-items: center; gap: 10px; font-size: 12.5px; color: #4E555E; cursor: pointer;">
              <span style="width: 17px; height: 17px; border-radius: 5px; border: 1.5px solid #F4511E; background: #F4511E; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 10px;">✓</span>
              پیامک یادآور ۲۴ ساعت قبل از موعد
            </label>
            <label style="display: flex; align-items: center; gap: 10px; font-size: 12.5px; color: #4E555E; cursor: pointer;">
              <span style="width: 17px; height: 17px; border-radius: 5px; border: 1.5px solid #F4511E; background: #F4511E; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 10px;">✓</span>
              اطلاع از تکمیل پرونده افرادی که حمایت می‌کنم
            </label>
            <label style="display: flex; align-items: center; gap: 10px; font-size: 12.5px; color: #4E555E; cursor: pointer;">
              <span style="width: 17px; height: 17px; border-radius: 5px; border: 1.5px solid #DDE0E4; background: #fff;"></span>
              پیشنهاد پرونده جدید هنگام آزاد شدن ظرفیت
            </label>
            <label style="display: flex; flex-direction: column; gap: 8px; padding-top: 12px; border-top: 1px solid #F2F3F5;">
              <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">سقف کمک ماهانه من</span>
              <div style="position: relative; display: flex;">
                <input type="text" value="۱۵٫۰۰۰٫۰۰۰" style="height: 46px; flex: 1; min-width: 0; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; font-size: 13.5px; background: #FBFBFC;" style-focus="border-color:#F4511E;background:#fff" />
                <span style="position: absolute; left: 12px; top: 0; height: 46px; display: flex; align-items: center; font-size: 12px; color: #A9AEB6;">تومان</span>
              </div>
            </label>
          </div>
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 14px;">
            <div style="font-size: 15px; font-weight: 800;">امنیت حساب</div>
            <div style="font-size: 12.5px; color: #787F88; line-height: 1.9;">آخرین ورود: امروز ۰۸:۱۲ — تهران</div>
            <div style="display: flex; gap: 9px; flex-wrap: wrap; border-top: 1px solid #F2F3F5; padding-top: 14px;">
              <button onClick="openPw" style="height: 40px; padding: 0 15px; border: 1.5px solid #E3E6EA; border-radius: 11px; background: #fff; color: #23262B; font-size: 12.5px; font-weight: 800; white-space: nowrap; cursor: pointer; font-family: inherit;" style-hover="background:#F5F6F8">تغییر گذرواژه</button>
              <button style="height: 40px; padding: 0 15px; border: 1px solid #EDEEF1; border-radius: 11px; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; white-space: nowrap; cursor: pointer; font-family: inherit;" style-hover="background:#F5F6F8">خروج از همه دستگاه‌ها</button>
            </div>
          </div>

          <div style="background: #fff; border: 1px solid #F3DACE; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 11px;">
            <div style="font-size: 15px; font-weight: 800;">بستن حساب کاربری</div>
            <div style="font-size: 12.5px; color: #787F88; line-height: 2;">اگر دیگر مایل به فعالیت نیستید و نمی‌خواهید هیچ پیامی برایتان ارسال شود، می‌توانید حسابتان را ببندید. حساب حذف نمی‌شود و هر زمان بخواهید دوباره فعال می‌شود.</div>
            <button onClick="openClose" style="align-self: flex-start; height: 42px; padding: 0 16px; border: 1.5px solid #F0D5C8; border-radius: 12px; background: #fff; color: #C43034; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit;">بستن حساب کاربری</button>
          </div>
        </div>
      </div>
    </div>

  </div>

  <div class="sc-if" value="oldCaseOpen" hint-placeholder-val="false" data-sc="if">
    <div style="position: fixed; inset: 0; z-index: 60; display: flex; justify-content: flex-start;">
      <div onClick="closeCase" style="position: absolute; inset: 0; background: rgba(20,22,26,.5);"></div>
      <div style="position: relative; width: min(620px,100%); height: 100%; background: #F7F8F9; box-shadow: -24px 0 60px -30px rgba(20,22,26,.6); display: flex; flex-direction: column; overflow-y: auto;">
        <div style="padding: 20px 22px; background: #fff; border-bottom: 1px solid #EAECEF; display: flex; align-items: center; gap: 14px; position: sticky; top: 0; z-index: 2;">
          <div style="flex: 0 0 46px; width: 46px; height: 46px; border-radius: 15px; background: #F5F6F8; color: #5A6169; display: flex; align-items: center; justify-content: center; font-size: 14px; font-weight: 800;">caseData.initials</div>
          <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
            <div style="font-size: 16px; font-weight: 800;">caseData.name</div>
            <div style="font-size: 11.5px; color: #9AA0A8;">caseData.code — caseData.type — caseData.city</div>
          </div>
          <div onClick="closeCase" style="margin-inline-start: auto; width: 36px; height: 36px; border: 1px solid #EDEEF1; border-radius: 11px; display: flex; align-items: center; justify-content: center; color: #8A9099; cursor: pointer;" style-hover="background:#F5F6F8">✕</div>
        </div>

        <div style="padding: 20px 22px 40px; display: flex; flex-direction: column; gap: 16px;">

          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 14px;">
            <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
              <span style="">caseData.state</span>
              <span style="font-size: 11.5px; color: #9AA0A8;">بازشده caseData.opened — مهلت caseData.deadline</span>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(130px,1fr)); gap: 14px;">
              <div style="display: flex; flex-direction: column; gap: 4px;">
                <span style="font-size: 11.5px; color: #9AA0A8;">مبلغ کل پرونده</span>
                <span style="font-size: 16px; font-weight: 800;">caseData.need</span>
              </div>
              <div style="display: flex; flex-direction: column; gap: 4px;">
                <span style="font-size: 11.5px; color: #9AA0A8;">تامین‌شده</span>
                <span style="font-size: 16px; font-weight: 800; color: #12805A;">caseData.raised</span>
              </div>
              <div style="display: flex; flex-direction: column; gap: 4px;">
                <span style="font-size: 11.5px; color: #9AA0A8;">مانده</span>
                <span style="font-size: 16px; font-weight: 800; color: #C43034;">caseData.left</span>
              </div>
              <div style="display: flex; flex-direction: column; gap: 4px;">
                <span style="font-size: 11.5px; color: #9AA0A8;">کمک شما</span>
                <span style="font-size: 16px; font-weight: 800;">caseData.given</span>
              </div>
            </div>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <div style="height: 8px; background: #F2F3F5; border-radius: 6px; overflow: hidden;"><span style=""></span></div>
              <div style="display: flex; justify-content: space-between; font-size: 11.5px; color: #9AA0A8;">
                <span>caseData.pctLabel تامین شده</span>
                <span>caseData.donors خیر حامی — موعد بعدی caseData.next</span>
              </div>
            </div>
          </div>

          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 11px;">
            <div style="font-size: 14.5px; font-weight: 800;">توضیحات پرونده</div>
            <div style="font-size: 13px; color: #3A4048; line-height: 2.2; text-wrap: pretty;">caseData.description</div>
          </div>

          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 14px;">
            <div style="font-size: 14.5px; font-weight: 800;">تصاویر پرونده</div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(150px,1fr)); gap: 12px;">
              <div class="sc-for" list="caseData.photos" as="ph" hint-placeholder-count="3" data-sc="for">
                <div style="aspect-ratio: 4/3; border-radius: 14px; background: #F2F3F5; color: #9AA0A8; display: flex; align-items: center; justify-content: center; font-size: 11.5px; text-align: center; padding: 10px; cursor: pointer;">🖼 ph</div>
              </div>
            </div>
            <div style="font-size: 14.5px; font-weight: 800; padding-top: 8px;">ویدئوها</div>
            <div class="sc-for" list="caseData.videos" as="v" hint-placeholder-count="2" data-sc="for">
              <div style="display: flex; align-items: center; gap: 12px; border: 1px solid #EFF0F2; border-radius: 14px; padding: 12px 14px; background: #FBFBFC; cursor: pointer;" style-hover="border-color:#DDE0E4">
                <div style="flex: 0 0 56px; width: 56px; height: 38px; border-radius: 9px; background: #23262B; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 12px;">▶</div>
                <span style="font-size: 13px; font-weight: 700;">v</span>
                <span style="margin-inline-start: auto; font-size: 12px; color: #F4511E; font-weight: 700;">پخش</span>
              </div>
            </div>
          </div>

          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
            <div style="padding: 16px 20px; border-bottom: 1px solid #F0F1F3; font-size: 14.5px; font-weight: 800;">مبالغی که شما پرداخت کرده‌اید</div>
            <div class="sc-for" list="caseData.pays" as="p" hint-placeholder-count="4" data-sc="for">
              <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 12px; padding: 13px 20px; border-bottom: 1px solid #F4F5F7;">
                <span style="flex: 0 0 130px; font-size: 12.5px; color: #5A6169;">p.date</span>
                <span style="flex: 0 0 120px; font-size: 13px; font-weight: 800;">p.amount</span>
                <span style="flex: 0 0 110px; font-size: 12px; color: #5A6169;">p.way</span>
                <span style="flex: 0 0 90px; font-size: 12px; color: #9AA0A8;">p.ref</span>
                <span style="margin-inline-start: auto;">p.state</span>
              </div>
            </div>
          </div>

          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 14px;">
            <div style="font-size: 14.5px; font-weight: 800;">به‌روزرسانی‌های پرونده</div>
            <div class="sc-for" list="caseData.updates" as="u" hint-placeholder-count="3" data-sc="for">
              <div style="display: flex; gap: 12px; align-items: flex-start;">
                <span style="flex: 0 0 8px; width: 8px; height: 8px; border-radius: 50%; background: #F4511E; margin-top: 6px;"></span>
                <div style="display: flex; flex-direction: column; gap: 3px;">
                  <span style="font-size: 12.5px; color: #3A4048; line-height: 1.9;">u.text</span>
                  <span style="font-size: 11.5px; color: #9AA0A8;">u.when</span>
                </div>
              </div>
            </div>
          </div>

          <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <button style="height: 46px; padding: 0 20px; border: 0; border-radius: 13px; background: #F4511E; color: #fff; font-size: 13.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#DE4514">پرداخت موعد بعدی</button>
            <button style="height: 46px; padding: 0 16px; border: 1px solid #EDEEF1; border-radius: 13px; background: #fff; color: #23262B; font-size: 13px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#F5F6F8">پیام به مدیریت درباره این پرونده</button>
          </div>

        </div>
      </div>
    </div>
  </div>

  <div class="sc-if" value="pwOpen" hint-placeholder-val="false" data-sc="if">
    <div style="position: fixed; inset: 0; z-index: 95; display: flex; align-items: center; justify-content: center; padding: 20px;">
      <div onClick="closePw" style="position: absolute; inset: 0; background: rgba(15,17,20,.62);"></div>
      <div style="position: relative; width: min(480px,100%); max-height: 100%; overflow-y: auto; background: #fff; border-radius: 22px;">
        <div style="padding: 18px 22px; border-bottom: 1px solid #EFF0F2; display: flex; align-items: center; gap: 12px;">
          <span style="font-size: 17px; font-weight: 800;">تغییر گذرواژه</span>
          <div onClick="closePw" style="margin-inline-start: auto; flex: 0 0 34px; width: 34px; height: 34px; border: 1px solid #EDEEF1; border-radius: 11px; display: flex; align-items: center; justify-content: center; color: #6B7280; cursor: pointer;">✕</div>
        </div>
        <div style="padding: 20px 22px 26px; display: flex; flex-direction: column; gap: 14px;">
          <label style="display: flex; flex-direction: column; gap: 7px;">
            <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">گذرواژه فعلی</span>
            <input type="password" value="pwOld" onChange="onPwOld" style="height: 50px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; font-size: 13.5px; font-family: inherit;" />
          </label>
          <label style="display: flex; flex-direction: column; gap: 7px;">
            <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">گذرواژه جدید</span>
            <input type="password" value="pwNew" onChange="onPwNew" placeholder="حداقل ۸ کاراکتر، ترکیب حرف و عدد" style="height: 50px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; font-size: 13.5px; font-family: inherit;" />
            <span style="">pwHint</span>
          </label>
          <label style="display: flex; flex-direction: column; gap: 7px;">
            <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">تکرار گذرواژه جدید</span>
            <input type="password" value="pwNew2" onChange="onPwNew2" style="height: 50px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; font-size: 13.5px; font-family: inherit;" />
            <span style="">pwMatchHint</span>
          </label>
          <button onClick="savePw" style="">pwBtnLabel</button>
        </div>
      </div>
    </div>
  </div>

  <div class="sc-if" value="closeOpen" hint-placeholder-val="false" data-sc="if">
    <div style="position: fixed; inset: 0; z-index: 95; display: flex; align-items: center; justify-content: center; padding: 20px;">
      <div onClick="cancelClose" style="position: absolute; inset: 0; background: rgba(15,17,20,.66);"></div>
      <div style="position: relative; width: min(600px,100%); max-height: 100%; overflow-y: auto; background: #fff; border-radius: 24px;">

        <div class="sc-if" value="closeStep1" hint-placeholder-val="true" data-sc="if">
          <div style="display: flex; flex-direction: column;">
            <div style="background: #15181D; color: #fff; padding: clamp(20px,4vw,28px); display: flex; flex-direction: column; gap: 12px;">
              <span style="font-size: clamp(18px,2.6vw,23px); font-weight: 800; line-height: 1.6;">قبل از رفتن، یک لحظه صبر کنید</span>
              <span style="font-size: 13.5px; color: rgba(255,255,255,.7); line-height: 2.1; text-wrap: pretty;">بستن حساب یعنی دیگر هیچ پیامی برایتان ارسال نمی‌شود و تعهدهای فعال شما متوقف می‌گردد. اما پیش از آن، بد نیست بدانید چه چیزی از دست می‌رود.</span>
              <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,130px),1fr)); gap: 10px; padding-top: 4px;">
                <div class="sc-for" list="closeImpact" as="i" hint-placeholder-count="3" data-sc="for">
                  <div style="background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.13); border-radius: 15px; padding: 13px 14px; display: flex; flex-direction: column; gap: 5px;">
                    <span style="font-size: 17px; font-weight: 800;">i.n</span>
                    <span style="font-size: 11px; color: rgba(255,255,255,.6); line-height: 1.8;">i.label</span>
                  </div>
                </div>
              </div>
            </div>
            <div style="padding: clamp(18px,3vw,24px); display: flex; flex-direction: column; gap: 13px;">
              <span style="font-size: 14.5px; font-weight: 800;">شاید یکی از این‌ها کافی باشد</span>
              <div class="sc-for" list="closeAlternatives" as="a" hint-placeholder-count="3" data-sc="for">
                <div style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap; border: 1.5px solid #EFF0F2; border-radius: 16px; padding: 14px 15px;">
                  <div style="flex: 0 0 38px; width: 38px; height: 38px; border-radius: 12px; background: #FEF1EC; color: #D8420F; display: flex; align-items: center; justify-content: center; font-size: 15px;">a.icon</div>
                  <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0; flex: 1 1 170px;">
                    <span style="font-size: 13.5px; font-weight: 800;">a.title</span>
                    <span style="font-size: 12px; color: #6B7280; line-height: 2;">a.note</span>
                  </div>
                  <button onClick="a.onPick" style="height: 40px; padding: 0 14px; border: 1.5px solid #E3E6EA; border-radius: 12px; background: #fff; color: #23262B; font-size: 12.5px; font-weight: 800; cursor: pointer; white-space: nowrap; font-family: inherit;">a.cta</button>
                </div>
              </div>
              <div style="display: flex; gap: 10px; flex-wrap: wrap; padding-top: 4px;">
                <button onClick="cancelClose" style="flex: 1 1 200px; height: 54px; border: 0; border-radius: 14px; background: #F4511E; color: #fff; font-size: 15px; font-weight: 800; cursor: pointer; font-family: inherit;">می‌مانم و ادامه می‌دهم</button>
                <button onClick="goCloseStep2" style="height: 54px; padding: 0 18px; border: 1.5px solid #E3E6EA; border-radius: 14px; background: #fff; color: #8A9099; font-size: 13.5px; font-weight: 700; cursor: pointer; font-family: inherit;">با این حال می‌خواهم ببندم</button>
              </div>
            </div>
          </div>
        </div>

        <div class="sc-if" value="closeStepAlt" hint-placeholder-val="false" data-sc="if">
          <div style="display: flex; flex-direction: column;">
            <div style="padding: 18px 22px; border-bottom: 1px solid #EFF0F2; display: flex; align-items: center; gap: 12px;">
              <div onClick="backToClose1" style="flex: 0 0 34px; width: 34px; height: 34px; border: 1px solid #EDEEF1; border-radius: 11px; display: flex; align-items: center; justify-content: center; color: #6B7280; cursor: pointer;">→</div>
              <span style="font-size: 17px; font-weight: 800;">altTitle</span>
              <div onClick="cancelClose" style="margin-inline-start: auto; flex: 0 0 34px; width: 34px; height: 34px; border: 1px solid #EDEEF1; border-radius: 11px; display: flex; align-items: center; justify-content: center; color: #6B7280; cursor: pointer;">✕</div>
            </div>
            <div style="padding: 20px 22px 26px; display: flex; flex-direction: column; gap: 15px;">
              <span style="font-size: 13px; color: #5A6169; line-height: 2.1; text-wrap: pretty;">altNote</span>

              <div class="sc-if" value="altIsMute" hint-placeholder-val="false" data-sc="if">
                <div style="display: flex; flex-direction: column; gap: 9px;">
                  <span style="font-size: 12.5px; font-weight: 700; color: #4B5158;">تا چه مدت پیام‌ها خاموش باشد؟</span>
                  <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                    <div class="sc-for" list="muteOptions" as="m" hint-placeholder-count="3" data-sc="for">
                      <button onClick="m.onClick" style="">m.label</button>
                    </div>
                  </div>
                </div>
              </div>

              <div class="sc-if" value="altIsAmount" hint-placeholder-val="false" data-sc="if">
                <div style="display: flex; flex-direction: column; gap: 9px;">
                  <span style="font-size: 12.5px; font-weight: 700; color: #4B5158;">مبلغ جدید ماهانه (تومان)</span>
                  <input type="text" value="newAmountValue" onChange="onNewAmount" style="height: 54px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 14px; font-size: 17px; font-weight: 800; font-family: inherit;" />
                  <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                    <div class="sc-for" list="amountChipsAlt" as="c" hint-placeholder-count="3" data-sc="for">
                      <button onClick="c.onClick" style="">c.label</button>
                    </div>
                  </div>
                </div>
              </div>

              <div class="sc-if" value="altIsPause" hint-placeholder-val="false" data-sc="if">
                <div style="display: flex; flex-direction: column; gap: 9px;">
                  <span style="font-size: 12.5px; font-weight: 700; color: #4B5158;">مدت توقف</span>
                  <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                    <div class="sc-for" list="pauseOptions" as="p" hint-placeholder-count="3" data-sc="for">
                      <button onClick="p.onClick" style="">p.label</button>
                    </div>
                  </div>
                </div>
              </div>

              <div style="display: flex; gap: 10px; flex-wrap: wrap; padding-top: 4px;">
                <button onClick="confirmAlt" style="flex: 1 1 190px; height: 54px; border: 0; border-radius: 14px; background: #F4511E; color: #fff; font-size: 15px; font-weight: 800; cursor: pointer; font-family: inherit;">altConfirmLabel</button>
                <button onClick="backToClose1" style="height: 54px; padding: 0 18px; border: 1.5px solid #E3E6EA; border-radius: 14px; background: #fff; color: #5A6169; font-size: 13.5px; font-weight: 700; cursor: pointer; font-family: inherit;">بازگشت</button>
              </div>
            </div>
          </div>
        </div>

        <div class="sc-if" value="closeStep2" hint-placeholder-val="false" data-sc="if">
          <div style="display: flex; flex-direction: column;">
            <div style="padding: 18px 22px; border-bottom: 1px solid #EFF0F2; display: flex; align-items: center; gap: 12px;">
              <span style="font-size: 17px; font-weight: 800;">تأیید بستن حساب</span>
              <div onClick="cancelClose" style="margin-inline-start: auto; flex: 0 0 34px; width: 34px; height: 34px; border: 1px solid #EDEEF1; border-radius: 11px; display: flex; align-items: center; justify-content: center; color: #6B7280; cursor: pointer;">✕</div>
            </div>
            <div style="padding: 20px 22px 26px; display: flex; flex-direction: column; gap: 15px;">
              <div style="background: #FEF5F5; border: 1px solid #F5C9C9; border-radius: 16px; padding: 16px; display: flex; flex-direction: column; gap: 9px;">
                <span style="font-size: 13.5px; font-weight: 800; color: #C43034;">با بستن حساب چه می‌شود؟</span>
                <span style="font-size: 12.5px; color: #8C3236; line-height: 2.1;">ارسال هر نوع پیامک و اعلان متوقف می‌شود، تعهدهای فعال شما لغو و پرونده‌هایتان به صف خیر جدید بازمی‌گردد. اطلاعات و سابقه کمک‌های شما حذف نمی‌شود و هر زمان بخواهید حساب دوباره فعال می‌شود.</span>
              </div>
              <div style="display: flex; flex-direction: column; gap: 9px;">
                <span style="font-size: 12.5px; font-weight: 700; color: #4B5158;">اگر مایل هستید، دلیل را بگویید (اختیاری)</span>
                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                  <div class="sc-for" list="closeReasons" as="r" hint-placeholder-count="5" data-sc="for">
                    <button onClick="r.onClick" style="">r.label</button>
                  </div>
                </div>
              </div>
              <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <button onClick="cancelClose" style="flex: 1 1 180px; height: 54px; border: 0; border-radius: 14px; background: #F4511E; color: #fff; font-size: 15px; font-weight: 800; cursor: pointer; font-family: inherit;">منصرف شدم</button>
                <button onClick="doClose" style="height: 54px; padding: 0 18px; border: 1.5px solid #F5C9C9; border-radius: 14px; background: #fff; color: #C43034; font-size: 13.5px; font-weight: 800; cursor: pointer; font-family: inherit;">بله، حسابم را ببند</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</div>