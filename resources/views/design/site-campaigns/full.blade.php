<div class="dy-design-root">
<helmet>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css">

<style>
  *{box-sizing:border-box}
  body{margin:0;font-family:Vazirmatn,system-ui,sans-serif;background:#fff;color:#191C21;-webkit-font-smoothing:antialiased}
  a{color:#F4511E;text-decoration:none}
  a:hover{color:#C43C0E}
  input,button,select{font-family:inherit}
  input:focus{outline:none}
  ::placeholder{color:#A9AEB6}
</style>
<link rel="stylesheet" href="./responsive.css" />

</helmet>



<div dir="rtl">
  <dc-import name="SiteHeader" active="campaigns" style="position: sticky; top: 0; z-index: 50;" hint-size="100%,114px"></dc-import>

  <div class="sc-if" value="isList" hint-placeholder-val="true" data-sc="if">
    <div style="background: #15181D; color: #fff;">
      <div style="max-width: 1240px; margin-inline: auto; padding: clamp(30px,6vw,64px) clamp(14px,3vw,24px); display: grid; grid-template-columns: 1.3fr 1fr; gap: clamp(20px,4vw,48px); align-items: center;">
        <div style="display: flex; flex-direction: column; gap: 16px; min-width: 0;">
          <span style="font-size: 12.5px; font-weight: 800; color: #FF7A45; letter-spacing: .4px;">کمپین‌های دست یاری</span>
          <h1 style="margin: 0; font-size: clamp(28px,4.4vw,46px); font-weight: 800; line-height: 1.35; letter-spacing: -1px;">با هم، یک پویش را تا آخر می‌بریم</h1>
          <p style="margin: 0; font-size: clamp(14px,1.6vw,16px); line-height: 2.1; color: rgba(255,255,255,.66); text-wrap: pretty; max-width: 56ch;">هر کمپین مجموعه‌ای از پرونده‌های واقعی است با هدف مالی، مهلت مشخص و گزارش عمومی. سهم شما هر مبلغی باشد، در همان لحظه روی نوار پیشرفت کمپین می‌نشیند و در گزارش شفافیت ثبت می‌شود.</p>
          <div style="display: flex; gap: 22px; flex-wrap: wrap; padding-top: 6px;">
            <div style="display: flex; flex-direction: column; gap: 3px;">
              <span style="font-size: 26px; font-weight: 800;">hActive</span>
              <span style="font-size: 12px; color: rgba(255,255,255,.55);">کمپین در حال اجرا</span>
            </div>
            <div style="display: flex; flex-direction: column; gap: 3px;">
              <span style="font-size: 26px; font-weight: 800; color: #8FE3B8;">hRaised</span>
              <span style="font-size: 12px; color: rgba(255,255,255,.55);">جذب‌شده در کمپین‌ها</span>
            </div>
            <div style="display: flex; flex-direction: column; gap: 3px;">
              <span style="font-size: 26px; font-weight: 800;">hDonors</span>
              <span style="font-size: 12px; color: rgba(255,255,255,.55);">مشارکت‌کننده</span>
            </div>
            <div style="display: flex; flex-direction: column; gap: 3px;">
              <span style="font-size: 26px; font-weight: 800;">hCases</span>
              <span style="font-size: 12px; color: rgba(255,255,255,.55);">پرونده تحت پوشش</span>
            </div>
          </div>
        </div>
        <div style="border-radius: 26px; overflow: hidden; min-height: 280px; background: #22262D;">
          <image-slot id="cmp-hero" style="width: 100%; height: 280px;" placeholder="عکس شاخص کمپین‌ها"></image-slot>
        </div>
      </div>
    </div>

    <div style="max-width: 1240px; margin-inline: auto; padding: clamp(22px,4vw,42px) clamp(14px,3vw,24px); display: flex; flex-direction: column; gap: 22px;">
      <div style="display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
        <span style="font-size: 13px; font-weight: 800; color: #5A6169;">نمایش:</span>
        <div class="sc-for" list="filters" as="f" hint-placeholder-count="4" data-sc="for">
          <button onClick="f.onClick" style="">f.label</button>
        </div>
      </div>

      <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,330px),1fr)); gap: 20px;">
        <div class="sc-for" list="cards" as="c" hint-placeholder-count="4" data-sc="for">
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 24px; overflow: hidden; display: flex; flex-direction: column;" style-hover="border-color:#F7CDBB">
            <div style="position: relative;">
              <image-slot id="c.slotId" style="width: 100%; height: 180px;" placeholder="عکس کمپین"></image-slot>
              <span style="">c.state</span>
            </div>
            <div style="padding: 20px; display: flex; flex-direction: column; gap: 13px; flex: 1;">
              <div style="display: flex; flex-direction: column; gap: 6px;">
                <span style="font-size: 11.5px; font-weight: 800; color: #D8420F;">c.cat</span>
                <span style="font-size: 17px; font-weight: 800; letter-spacing: -.3px; line-height: 1.7;">c.title</span>
              </div>
              <span style="font-size: 12.5px; color: #787F88; line-height: 2; text-wrap: pretty;">c.short</span>
              <div style="display: flex; flex-direction: column; gap: 7px; margin-top: auto;">
                <div style="height: 9px; background: #F2F3F5; border-radius: 8px; overflow: hidden;"><span style=""></span></div>
                <div style="display: flex; justify-content: space-between; font-size: 12px;">
                  <span style="font-weight: 800; color: #12805A;">c.raised جذب‌شده</span>
                  <span style="color: #9AA0A8;">هدف c.goal</span>
                </div>
              </div>
              <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center; font-size: 11.5px; color: #787F88;">
                <span style="font-weight: 800; color: #23262B;">c.pctLabel</span>
                <span>c.donors مشارکت</span>
                <span>c.cases پرونده</span>
                <span style="margin-inline-start: auto; font-weight: 800; color: #B26A00;">c.timeLabel</span>
              </div>
              <button onClick="c.onOpen" style="height: 46px; border: 0; border-radius: 14px; background: #F4511E; color: #fff; font-size: 13.5px; font-weight: 800; cursor: pointer;" style-hover="background:#DE4514">مشاهده و مشارکت ←</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="sc-if" value="isDetail" hint-placeholder-val="false" data-sc="if">
    <div style="background: #FAFAFB; border-bottom: 1px solid #EFF0F2;">
      <div style="max-width: 1240px; margin-inline: auto; padding: 12px clamp(14px,3vw,24px); display: flex; gap: 9px; flex-wrap: wrap; align-items: center; font-size: 12.5px; color: #8A9099;">
        <span onClick="goList" style="cursor: pointer; font-weight: 700; color: #F4511E;">کمپین‌ها</span>
        <span>›</span>
        <span style="font-weight: 700; color: #5A6169;">d.title</span>
      </div>
    </div>

    <div data-cmp-grid style="max-width: 1240px; margin-inline: auto; padding: clamp(20px,4vw,38px) clamp(14px,3vw,24px); display: grid; grid-template-columns: 1.5fr 1fr; gap: clamp(18px,3vw,32px); align-items: start;">
      <div data-cmp-main style="display: flex; flex-direction: column; gap: 18px; min-width: 0;">
        <div style="border-radius: 26px; overflow: hidden; border: 1px solid #EAECEF;">
          <image-slot id="d.slotId" style="width: 100%; height: clamp(220px,32vw,380px);" placeholder="عکس اصلی کمپین"></image-slot>
        </div>
        <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
          <span style="">d.state</span>
          <span style="font-size: 11.5px; font-weight: 800; background: #FFF6F2; color: #D8420F; padding: 6px 12px; border-radius: 20px;">d.cat</span>
          <span style="font-size: 12.5px; color: #787F88;">d.period</span>
        </div>
        <h1 style="margin: 0; font-size: clamp(24px,3.4vw,36px); font-weight: 800; letter-spacing: -.8px; line-height: 1.45;">d.title</h1>
        <p style="margin: 0; font-size: 15px; line-height: 2.2; color: #4B5158; text-wrap: pretty;">d.about</p>

        <div class="sc-if" value="d.paused" hint-placeholder-val="false" data-sc="if">
          <div style="background: #FFF8EE; border: 1.5px solid #F3D9A8; border-radius: 16px; padding: 15px 17px; display: flex; flex-direction: column; gap: 6px;">
            <span style="font-size: 13.5px; font-weight: 800; color: #B26A00;">این کمپین موقتاً متوقف است</span>
            <span style="font-size: 12.5px; color: #8A6420; line-height: 2; text-wrap: pretty;">تا زمان از سرگیری، امکان مشارکت جدید وجود ندارد. مبالغ جذب‌شده در حساب کمپین محفوظ است و گزارش آن در همین صفحه به‌روزرسانی می‌شود.</span>
          </div>
        </div>

        <div data-cmp-stats style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,150px),1fr)); gap: 12px;">
          <div class="sc-for" list="d.stats" as="s" hint-placeholder-count="4" data-sc="for">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 16px 17px; display: flex; flex-direction: column; gap: 5px;">
              <span style="">s.value</span>
              <span style="font-size: 12px; color: #787F88; line-height: 1.8;">s.label</span>
            </div>
          </div>
        </div>

        <div data-cmp-cases style="background: #fff; border: 1px solid #EAECEF; border-radius: 22px; overflow: hidden;">
          <div style="padding: 18px 20px; border-bottom: 1px solid #F0F1F3; display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
            <span style="font-size: 16px; font-weight: 800;">پرونده‌های تحت پوشش این کمپین</span>
            <span style="font-size: 11.5px; font-weight: 800; background: #F5F6F8; color: #5A6169; padding: 4px 10px; border-radius: 20px;">d.caseCount پرونده</span>
          </div>
          <div class="sc-for" list="d.cases" as="r" hint-placeholder-count="4" data-sc="for">
            <div style="padding: 16px 20px; border-bottom: 1px solid #F4F5F7; display: flex; gap: 14px; flex-wrap: wrap; align-items: center;">
              <div style="flex: 1 1 220px; min-width: 0; display: flex; flex-direction: column; gap: 5px;">
                <span style="font-size: 14px; font-weight: 800;">r.needy</span>
                <span style="font-size: 11.5px; color: #9AA0A8;">r.code — نیاز r.need</span>
              </div>
              <div style="flex: 1 1 180px; min-width: 0; display: flex; flex-direction: column; gap: 6px;">
                <div style="height: 6px; background: #F2F3F5; border-radius: 6px; overflow: hidden;"><span style=""></span></div>
                <div style="display: flex; justify-content: space-between; font-size: 11.5px;">
                  <span style="font-weight: 800; color: #12805A;">r.got</span>
                  <span style="color: #9AA0A8;">r.pctLabel</span>
                </div>
              </div>
              <div class="sc-if" value="r.canPick" hint-placeholder-val="false" data-sc="if">
                <button onClick="r.onPick" style="">r.pickLabel</button>
              </div>
            </div>
          </div>
        </div>

        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 22px; padding: 22px; display: flex; flex-direction: column; gap: 16px;">
          <span style="font-size: 16px; font-weight: 800;">روند جذب کمپین</span>
          <div style="display: flex; gap: 6px; align-items: flex-end; height: 120px;">
            <div class="sc-for" list="d.bars" as="b" hint-placeholder-count="12" data-sc="for">
              <span style=""></span>
            </div>
          </div>
          <span style="font-size: 11.5px; color: #9AA0A8;">مبلغ جذب‌شده در ۱۲ روز اخیر — به‌روزرسانی لحظه‌ای</span>
        </div>

        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 22px; overflow: hidden;">
          <div style="padding: 18px 20px; border-bottom: 1px solid #F0F1F3; font-size: 16px; font-weight: 800;">به‌روزرسانی‌های کمپین</div>
          <div class="sc-for" list="d.updates" as="u" hint-placeholder-count="3" data-sc="for">
            <div style="padding: 16px 20px; border-bottom: 1px solid #F4F5F7; display: flex; gap: 14px; align-items: flex-start;">
              <span style="flex: 0 0 10px; width: 10px; height: 10px; border-radius: 50%; background: #F4511E; margin-top: 7px;"></span>
              <div style="display: flex; flex-direction: column; gap: 5px; min-width: 0;">
                <span style="font-size: 13.5px; font-weight: 800;">u.title</span>
                <span style="font-size: 12.5px; color: #5A6169; line-height: 2; text-wrap: pretty;">u.text</span>
                <span style="font-size: 11.5px; color: #9AA0A8;">u.date</span>
              </div>
            </div>
          </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,260px),1fr)); gap: 18px;">
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 22px; padding: 20px; display: flex; flex-direction: column; gap: 13px;">
            <span style="font-size: 15px; font-weight: 800;">پشتیبانان کمپین</span>
            <div class="sc-for" list="d.supporters" as="s" hint-placeholder-count="2" data-sc="for">
              <div style="display: flex; gap: 11px; align-items: center;">
                <span style="flex: 0 0 38px; width: 38px; height: 38px; border-radius: 50%; background: #F5F6F8; color: #5A6169; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 800;">s.initials</span>
                <div style="display: flex; flex-direction: column; gap: 2px; min-width: 0;">
                  <span style="font-size: 13px; font-weight: 800;">s.name</span>
                  <span style="font-size: 11.5px; color: #9AA0A8;">s.role</span>
                </div>
              </div>
            </div>
            <div class="sc-if" value="d.noSupporters" hint-placeholder-val="false" data-sc="if">
              <span style="font-size: 12.5px; color: #9AA0A8; line-height: 2;">هنوز پشتیبان رسانه‌ای برای این کمپین ثبت نشده است.</span>
            </div>
          </div>
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 22px; padding: 20px; display: flex; flex-direction: column; gap: 13px;">
            <span style="font-size: 15px; font-weight: 800;">آخرین مشارکت‌ها</span>
            <div class="sc-for" list="d.recent" as="t" hint-placeholder-count="4" data-sc="for">
              <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap; border-bottom: 1px solid #F4F5F7; padding-bottom: 9px;">
                <span style="font-size: 13px; font-weight: 700; min-width: 0;">t.donor</span>
                <span style="font-size: 11.5px; color: #9AA0A8;">t.date</span>
                <span style="margin-inline-start: auto; font-size: 13px; font-weight: 800; color: #12805A;">t.amount</span>
              </div>
            </div>
          </div>
        </div>

        <div style="background: #F7FBF9; border: 1.5px solid #BFE3D0; border-radius: 22px; padding: 22px; display: flex; flex-direction: column; gap: 12px;">
          <span style="font-size: 15px; font-weight: 800; color: #0F6B4C;">شفافیت این کمپین</span>
          <span style="font-size: 13px; color: #3F6B57; line-height: 2.2; text-wrap: pretty;">تمام مبالغ به حساب مؤسسه واریز و برای همین کمپین هزینه می‌شود. گزارش خرید و تحویل با فاکتور در همین صفحه منتشر می‌شود و در پایان کمپین، صورت‌حساب کامل در بخش شفافیت مالی سایت قرار می‌گیرد.</span>
          <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="شفافیت مالی.dc.html" style="height: 42px; padding: 0 16px; border-radius: 12px; background: #fff; border: 1px solid #BFE3D0; color: #0F6B4C; font-size: 12.5px; font-weight: 800; display: flex; align-items: center;">گزارش مالی مؤسسه ←</a>
            <a href="پروندهها.dc.html" style="height: 42px; padding: 0 16px; border-radius: 12px; background: #fff; border: 1px solid #BFE3D0; color: #0F6B4C; font-size: 12.5px; font-weight: 800; display: flex; align-items: center;">همه پرونده‌ها ←</a>
          </div>
        </div>

        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 22px; overflow: hidden;">
          <div style="padding: 18px 20px; border-bottom: 1px solid #F0F1F3; font-size: 16px; font-weight: 800;">پرسش‌های پرتکرار</div>
          <div class="sc-for" list="faq" as="f" hint-placeholder-count="3" data-sc="for">
            <div onClick="f.onToggle" style="padding: 16px 20px; border-bottom: 1px solid #F4F5F7; cursor: pointer; display: flex; flex-direction: column; gap: 8px;">
              <div style="display: flex; gap: 10px; align-items: center;">
                <span style="font-size: 13.5px; font-weight: 800; min-width: 0;">f.q</span>
                <span style="margin-inline-start: auto; font-size: 13px; color: #A9AEB6;">f.icon</span>
              </div>
              <div class="sc-if" value="f.open" hint-placeholder-val="false" data-sc="if">
                <span style="font-size: 12.5px; color: #5A6169; line-height: 2.1; text-wrap: pretty;">f.a</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div data-cmp-side style="display: flex; flex-direction: column; gap: 16px; position: sticky; top: 120px;">
        <div data-cmp-donate style="background: #fff; border: 1.5px solid #EAECEF; border-radius: 24px; padding: clamp(16px,3vw,22px); display: flex; flex-direction: column; gap: 16px; box-shadow: 0 24px 50px -34px rgba(20,22,26,.35);">
          <div style="display: flex; flex-direction: column; gap: 9px;">
            <div style="display: flex; align-items: baseline; gap: 8px; flex-wrap: wrap;">
              <span style="font-size: 28px; font-weight: 800; color: #12805A; letter-spacing: -.8px;">d.raised</span>
              <span style="font-size: 12.5px; color: #9AA0A8;">از هدف d.goal تومان</span>
            </div>
            <div style="height: 12px; background: #F2F3F5; border-radius: 10px; overflow: hidden;"><span style=""></span></div>
            <div style="display: flex; justify-content: space-between; font-size: 12px; color: #787F88;">
              <span style="font-weight: 800; color: #23262B;">d.pctLabel تحقق</span>
              <span>d.leftLabel</span>
            </div>
          </div>

          <div style="display: flex; gap: 14px; flex-wrap: wrap; padding: 13px 0; border-block: 1px solid #F2F3F5;">
            <div style="display: flex; flex-direction: column; gap: 3px;">
              <span style="font-size: 16px; font-weight: 800;">d.donors</span>
              <span style="font-size: 11.5px; color: #9AA0A8;">مشارکت‌کننده</span>
            </div>
            <div style="display: flex; flex-direction: column; gap: 3px;">
              <span style="font-size: 16px; font-weight: 800;">d.caseCount</span>
              <span style="font-size: 11.5px; color: #9AA0A8;">پرونده</span>
            </div>
            <div style="display: flex; flex-direction: column; gap: 3px;">
              <span style="font-size: 16px; font-weight: 800; color: #B26A00;">d.daysLeft</span>
              <span style="font-size: 11.5px; color: #9AA0A8;">روز باقی‌مانده</span>
            </div>
          </div>

          <div class="sc-if" value="d.canJoin" hint-placeholder-val="true" data-sc="if">
            <div style="display: flex; flex-direction: column; gap: 13px;">
              <div style="display: flex; flex-direction: column; gap: 4px;">
                <span style="font-size: 14px; font-weight: 800;">۱ — کمک شما به کدام پرونده برسد؟</span>
                <span style="font-size: 11.5px; color: #9AA0A8; line-height: 1.9; text-wrap: pretty;">پرونده‌ها به ترتیب کمترین حمایت مرتب شده‌اند؛ مبلغ شما فقط به همان پرونده تخصیص می‌یابد.</span>
              </div>

              <div data-cmp-picks style="display: flex; flex-direction: column; gap: 8px;">
                <div class="sc-for" list="pickCases" as="r" hint-placeholder-count="4" data-sc="for">
                  <button onClick="r.onClick" style="">
                    <div style="display: flex; gap: 8px; align-items: center; width: 100%; flex-wrap: wrap;">
                      <span style="">r.tick</span>
                      <span style="">r.needy</span>
                      <span style="margin-inline-start: auto; font-size: 11.5px; font-weight: 800; color: #C43034; white-space: nowrap;">r.remainLabel</span>
                    </div>
                    <div style="height: 6px; background: #F2F3F5; border-radius: 6px; overflow: hidden; width: 100%;"><span style=""></span></div>
                    <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center; width: 100%;">
                      <span style="font-size: 11px; color: #787F88;">r.pctLabel از r.need</span>
                      <div class="sc-if" value="r.urgent" hint-placeholder-val="false" data-sc="if">
                        <span style="font-size: 10.5px; font-weight: 800; background: #FDECEC; color: #C43034; padding: 3px 8px; border-radius: 20px;">r.urgentLabel</span>
                      </div>
                      <div class="sc-if" value="r.nearly" hint-placeholder-val="false" data-sc="if">
                        <span style="font-size: 10.5px; font-weight: 800; background: #EAF7F1; color: #12805A; padding: 3px 8px; border-radius: 20px;">r.nearlyLabel</span>
                      </div>
                    </div>
                  </button>
                </div>
                <button onClick="pickAll" style="">
                  <span style="">pickAllTick</span>
                  <span style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
                    <span style="font-size: 13px; font-weight: 800; color: #4B45A8;">تقسیم بین همه پرونده‌ها</span>
                    <span style="font-size: 11px; color: #8A9099; line-height: 1.9; text-wrap: pretty;">pickAllNote</span>
                  </span>
                </button>
              </div>

              <div class="sc-if" value="pickedAny" hint-placeholder-val="false" data-sc="if">
                <div ref="amountRef" style="display: flex; flex-direction: column; gap: 12px; border-top: 1px solid #F2F3F5; padding-top: 14px;">
                  <div style="background: #FBFBFC; border: 1px solid #EFF0F2; border-radius: 14px; padding: 12px 13px; display: flex; flex-direction: column; gap: 5px;">
                    <div style="display: flex; gap: 9px; align-items: center; flex-wrap: wrap;">
                      <span style="font-size: 12.5px; font-weight: 800; color: #23262B; min-width: 0;">pickedTitle</span>
                      <span onClick="pickReset" style="margin-inline-start: auto; font-size: 11.5px; font-weight: 700; color: #F4511E; cursor: pointer; white-space: nowrap;">تغییر پرونده</span>
                    </div>
                    <span style="font-size: 11.5px; color: #787F88; line-height: 1.9;">pickedRemainLine</span>
                  </div>

                  <span style="font-size: 14px; font-weight: 800;">۲ — مبلغ کمک</span>
                  <div style="display: flex; flex-direction: column; gap: 8px;">
                    <div class="sc-for" list="amounts" as="a" hint-placeholder-count="3" data-sc="for">
                      <button onClick="a.onClick" style="">
                        <span style="">a.label</span>
                        <span style="">a.note</span>
                      </button>
                    </div>
                  </div>
                  <label style="display: flex; flex-direction: column; gap: 7px;">
                    <span style="font-size: 12px; font-weight: 700; color: #787F88;">یا مبلغ دلخواه (تومان)</span>
                    <input type="text" value="custom" onChange="onCustom" placeholder="مثلاً ۲٫۵۰۰٫۰۰۰" style="height: 50px; border: 1.5px solid #E7E9EC; border-radius: 14px; padding: 0 14px; font-size: 15px; font-weight: 800; background: #FBFBFC; font-family: inherit;" style-focus="border-color:#F4511E;background:#fff" />
                  </label>
                  <div onClick="toggleAnon" style="display: flex; gap: 10px; align-items: center; cursor: pointer;">
                    <span style="">anonIcon</span>
                    <span style="font-size: 12.5px; color: #4B5158;">نامم به‌صورت «خیر ناشناس» نمایش داده شود</span>
                  </div>
                  <div onClick="toggleMonthly" style="display: flex; gap: 10px; align-items: center; cursor: pointer;">
                    <span style="">monthlyIcon</span>
                    <span style="font-size: 12.5px; color: #4B5158;">این مبلغ را ماهانه تکرار کن</span>
                  </div>
                </div>
              </div>

              <button onClick="join" style="">joinLabel</button>
              <span style="font-size: 11.5px; color: #9AA0A8; line-height: 1.95; text-wrap: pretty;">پرداخت از درگاه بانکی امن انجام می‌شود، رسید رسمی پیامک می‌گردد و تخصیص مبلغ به همان پرونده در گزارش شفافیت مالی ثبت می‌شود.</span>
            </div>
          </div>
          <div class="sc-if" value="isSoon" hint-placeholder-val="false" data-sc="if">
            <div style="display: flex; flex-direction: column; gap: 15px;">
              <div style="background: #15181D; color: #fff; border-radius: 20px; padding: 18px; display: flex; flex-direction: column; gap: 13px;">
                <div style="display: flex; gap: 9px; align-items: center; flex-wrap: wrap;">
                  <span style="font-size: 11.5px; font-weight: 800; background: rgba(255,122,69,.16); color: #FF9166; padding: 5px 11px; border-radius: 20px;">به‌زودی</span>
                  <span style="font-size: 12px; color: rgba(255,255,255,.6);">cdStart</span>
                </div>
                <span style="font-size: 14.5px; font-weight: 800;">تا آغاز مشارکت باقی مانده</span>
                <div style="display: grid; grid-template-columns: repeat(4,minmax(0,1fr)); gap: 8px;">
                  <div class="sc-for" list="cdUnits" as="u" hint-placeholder-count="4" data-sc="for">
                    <div style="background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.12); border-radius: 14px; padding: 12px 6px; display: flex; flex-direction: column; gap: 4px; align-items: center;">
                      <span style="font-size: 22px; font-weight: 800; letter-spacing: -.5px; font-variant-numeric: tabular-nums;">u.value</span>
                      <span style="font-size: 10.5px; color: rgba(255,255,255,.55);">u.label</span>
                    </div>
                  </div>
                </div>
                <button onClick="cdRemind" style="">cdRemindLabel</button>
              </div>

              <div style="position: relative; border-radius: 18px; overflow: hidden; border: 1.5px dashed #DDE0E4;">
                <div style="padding: 16px; display: flex; flex-direction: column; gap: 10px; opacity: .4; pointer-events: none; filter: grayscale(1);">
                  <span style="font-size: 14px; font-weight: 800;">۱ — کمک شما به کدام پرونده برسد؟</span>
                  <div class="sc-for" list="cdGhostCases" as="g" hint-placeholder-count="3" data-sc="for">
                    <div style="display: flex; flex-direction: column; gap: 8px; padding: 13px 14px; border: 1.5px solid #EAECEF; border-radius: 16px; background: #fff;">
                      <div style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
                        <span style="flex: 0 0 20px; width: 20px; height: 20px; border-radius: 50%; border: 1.5px solid #DDE0E4;"></span>
                        <span style="font-size: 13.5px; font-weight: 800;">g.needy</span>
                        <span style="margin-inline-start: auto; font-size: 11.5px; font-weight: 800; color: #C43034;">g.need نیاز</span>
                      </div>
                      <div style="height: 6px; background: #F2F3F5; border-radius: 6px;"></div>
                    </div>
                  </div>
                  <div style="height: 50px; border-radius: 14px; background: #EFF0F2;"></div>
                  <div style="height: 54px; border-radius: 15px; background: #DDE0E4;"></div>
                </div>
                <div style="position: absolute; inset: 0; display: flex; flex-direction: column; gap: 7px; align-items: center; justify-content: center; text-align: center; padding: 18px; background: rgba(255,255,255,.72); backdrop-filter: blur(1.5px);">
                  <span style="font-size: 22px;">🔒</span>
                  <span style="font-size: 13.5px; font-weight: 800; color: #23262B;">این کمپین هنوز شروع نشده است</span>
                  <span style="font-size: 11.5px; color: #787F88; line-height: 1.95; text-wrap: pretty; max-width: 34ch;">cdNote</span>
                </div>
              </div>

              <a href="پروندهها.dc.html" style="height: 48px; border-radius: 13px; border: 1.5px solid #E7E9EC; background: #fff; color: #23262B; font-size: 13px; font-weight: 800; display: flex; align-items: center; justify-content: center;">تا آن زمان، پرونده‌های باز را ببینید ←</a>
            </div>
          </div>

          <div class="sc-if" value="d.cannotJoin" hint-placeholder-val="false" data-sc="if">
            <div style="background: #F5F6F8; border-radius: 16px; padding: 16px; display: flex; flex-direction: column; gap: 8px;">
              <span style="font-size: 13.5px; font-weight: 800; color: #5A6169;">d.closedTitle</span>
              <span style="font-size: 12.5px; color: #787F88; line-height: 2; text-wrap: pretty;">d.closedText</span>
              <a href="پروندهها.dc.html" style="height: 46px; border-radius: 13px; background: #15181D; color: #fff; font-size: 13.5px; font-weight: 800; display: flex; align-items: center; justify-content: center;">دیدن پرونده‌های باز ←</a>
            </div>
          </div>
        </div>

        <div style="background: #15181D; color: #fff; border-radius: 22px; padding: 20px; display: flex; flex-direction: column; gap: 12px;">
          <span style="font-size: 14.5px; font-weight: 800;">این کمپین را هم‌رسانی کنید</span>
          <span style="font-size: 12px; color: rgba(255,255,255,.6); line-height: 2;">هر بار هم‌رسانی، به‌طور میانگین دو مشارکت جدید می‌آورد.</span>
          <div style="display: flex; gap: 8px; flex-wrap: wrap;">
            <div class="sc-for" list="shares" as="s" hint-placeholder-count="4" data-sc="for">
              <span onClick="s.onClick" style="height: 40px; padding: 0 14px; border: 1px solid rgba(255,255,255,.18); border-radius: 12px; display: flex; align-items: center; gap: 7px; font-size: 12.5px; font-weight: 700; cursor: pointer;">s.icon s.label</span>
            </div>
            <span onClick="shOpenSheet" style="height: 40px; padding: 0 14px; border-radius: 12px; background: #fff; color: #15181D; display: flex; align-items: center; font-size: 12.5px; font-weight: 800; cursor: pointer;">همه راه‌ها ←</span>
          </div>
          <span style="font-size: 11.5px; color: #8FE3B8;">shareNote</span>
        </div>

        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 22px; padding: 20px; display: flex; flex-direction: column; gap: 10px;">
          <span style="font-size: 14px; font-weight: 800;">کمپین‌های دیگر</span>
          <div class="sc-for" list="others" as="o" hint-placeholder-count="3" data-sc="for">
            <div onClick="o.onOpen" style="display: flex; gap: 11px; align-items: center; cursor: pointer; padding: 9px; border-radius: 14px;" style-hover="background:#FBFBFC">
              <div style="flex: 0 0 46px; width: 46px; height: 46px; border-radius: 13px; overflow: hidden; background: #F5F6F8;">
                <image-slot id="o.slotId" style="width: 46px; height: 46px;" placeholder=""></image-slot>
              </div>
              <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
                <span style="font-size: 12.5px; font-weight: 800; line-height: 1.7;">o.title</span>
                <span style="font-size: 11px; color: #9AA0A8;">o.pctLabel — o.state</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div style="background: #FFF6F2; border-top: 1px solid #F7DCCB;">
      <div style="max-width: 1240px; margin-inline: auto; padding: clamp(26px,5vw,52px) clamp(14px,3vw,24px); display: flex; gap: 20px; flex-wrap: wrap; align-items: center;">
        <div style="display: flex; flex-direction: column; gap: 8px; flex: 1 1 320px; min-width: 0;">
          <span style="font-size: clamp(20px,2.6vw,28px); font-weight: 800; letter-spacing: -.5px;">اگر مبلغ کمپین را ندارید، خبررسانش باشید</span>
          <span style="font-size: 13.5px; color: #8A5A44; line-height: 2.1; text-wrap: pretty;">بازنشر لینک این کمپین برای دوستان و همکاران، سریع‌ترین راه رسیدن به هدف است.</span>
        </div>
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
          <span onClick="copyLink" style="height: 50px; padding: 0 20px; border-radius: 14px; background: #F4511E; color: #fff; font-size: 14px; font-weight: 800; display: flex; align-items: center; cursor: pointer;">کپی لینک کمپین</span>
          <a href="ثبت درخواست کمک.dc.html" style="height: 50px; padding: 0 20px; border-radius: 14px; background: #fff; border: 1.5px solid #F7CDBB; color: #8A3A1C; font-size: 14px; font-weight: 800; display: flex; align-items: center;">ثبت درخواست کمک</a>
        </div>
      </div>
    </div>
  </div>

  <dc-import name="SiteFooter" hint-size="100%,320px"></dc-import>

  <div class="sc-if" value="shOpen" hint-placeholder-val="false" data-sc="if">
    <div style="position: fixed; inset: 0; z-index: 120; display: flex; align-items: flex-end; justify-content: center; padding: 0; background: rgba(11,13,16,.6);">
      <div style="width: min(520px,100%); max-height: 88vh; background: #fff; border-radius: 26px 26px 0 0; display: flex; flex-direction: column; overflow: hidden; box-shadow: 0 -20px 60px -20px rgba(0,0,0,.5);">
        <div style="padding: 18px 22px 14px; display: flex; gap: 12px; align-items: flex-start; border-bottom: 1px solid #F0F1F3;">
          <div style="display: flex; flex-direction: column; gap: 5px; min-width: 0;">
            <span style="font-size: 16.5px; font-weight: 800; letter-spacing: -.3px;">shTitle</span>
            <span style="font-size: 12px; color: #9AA0A8; line-height: 1.9; text-wrap: pretty;">shSub</span>
          </div>
          <span onClick="shClose" style="margin-inline-start: auto; flex: 0 0 36px; width: 36px; height: 36px; border-radius: 11px; border: 1px solid #EDEEF1; display: flex; align-items: center; justify-content: center; font-size: 13px; color: #5A6169; cursor: pointer;">✕</span>
        </div>

        <div style="padding: 16px 22px 24px; display: flex; flex-direction: column; gap: 16px; overflow-y: auto;">
          <div style="border: 1.5px solid #EAECEF; border-radius: 18px; padding: 15px; display: flex; flex-direction: column; gap: 10px; background: #FBFBFC;">
            <span style="font-size: 13.5px; font-weight: 800; line-height: 1.85; text-wrap: pretty;">shCardTitle</span>
            <div style="height: 8px; background: #F2F3F5; border-radius: 8px; overflow: hidden;"><span style=""></span></div>
            <span style="font-size: 11.5px; font-weight: 700; color: #5A6169;">shCardMeta</span>
            <span style="font-size: 11px; color: #9AA0A8; direction: ltr; word-break: break-all; line-height: 1.8;">shCardUrl</span>
          </div>

          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,150px),1fr)); gap: 9px;">
            <div class="sc-for" list="shTargets" as="t" hint-placeholder-count="6" data-sc="for">
              <button onClick="t.onClick" style="display: flex; align-items: center; gap: 11px; text-align: right; padding: 10px 12px; border: 1.5px solid #EFF0F2; border-radius: 14px; background: #fff; font-family: inherit; cursor: pointer;" style-hover="border-color:#DDE0E4;background:#FBFBFC">
                <span style="">t.icon</span>
                <span style="font-size: 13px; font-weight: 800; color: #23262B;">t.label</span>
              </button>
            </div>
          </div>

          <div class="sc-if" value="shNative" hint-placeholder-val="false" data-sc="if">
            <button onClick="shNativeGo" style="min-height: 50px; border: 0; border-radius: 14px; background: #15181D; color: #fff; font-size: 13.5px; font-weight: 800; cursor: pointer; font-family: inherit;">↗ هم‌رسانی با اپ‌های گوشی</button>
          </div>

          <button onClick="shCopyText" style="min-height: 50px; border: 1.5px solid #F7CDBB; border-radius: 14px; background: #FEF6F2; color: #C43C0E; font-size: 13.5px; font-weight: 800; cursor: pointer; font-family: inherit;">⧉ کپی متن و لینک با هم</button>

          <div class="sc-if" value="shFlashAny" hint-placeholder-val="false" data-sc="if">
            <span style="font-size: 12px; font-weight: 800; color: #0F6B4C; background: #F7FBF9; border: 1px solid #BFE3D0; border-radius: 12px; padding: 11px 13px; line-height: 1.9;">✓ shFlash</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</div>