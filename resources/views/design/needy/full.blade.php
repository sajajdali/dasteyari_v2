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
    div[style*="min-width: 900px"],div[style*="min-width: 820px"],div[style*="min-width: 760px"],div[style*="min-width: 700px"],div[style*="min-width: 640px"]{min-width:0 !important}
    div[style*="grid-template-columns: repeat(auto-fit, minmax(2"],div[style*="minmax(190px"],div[style*="minmax(180px"],div[style*="minmax(150px"]{grid-template-columns:repeat(auto-fit,minmax(min(100%,150px),1fr)) !important}
    div[style*="grid-template-columns: 1.6fr 1fr"],div[style*="grid-template-columns: 1.4fr 1fr"],div[style*="grid-template-columns: 2fr 1fr"],div[style*="grid-template-columns: 1fr 320px"],div[style*="grid-template-columns: 1fr 300px"]{grid-template-columns:minmax(0,1fr) !important}
  }
  #om-nmenu{display:none}
  @media (max-width:900px){
    #om-nmenu{display:flex !important}
    #om-ntabs{display:none !important}
    #om-nnew{display:none !important}
    header div[style*="max-width: 1240px"]{padding-block:10px !important;min-height:0 !important}
  }
  @media (max-width:560px){
    header div[style*="max-width: 1240px"]{gap:10px !important}
    header span[style*="font-size: 13px"][style*="rgba(255, 255, 255, 0.5)"]{display:none}
    header span[style*="font-size: 11px"]{display:none}
    header div[style*="padding: 7px 12px"]{padding:5px 8px !important;gap:8px !important}
    div[style*="padding: 24px"],div[style*="padding: 22px"],div[style*="padding: 26px"]{padding:16px !important}
  }
</style>
<link rel="stylesheet" href="./responsive.css" />

</helmet>


<div dir="rtl">

  <div style="position: sticky; top: 0; z-index: 40;">
  <header style="background: #15181D; color: #fff;">
    <div style="max-width: 1240px; margin-inline: auto; padding: 12px clamp(14px,3vw,24px); min-height: 74px; display: flex; align-items: center; gap: 14px; flex-wrap: wrap;">
      <a href="سایت دست یاری.dc.html" style="display: flex; align-items: center;">
        <img src="assets/logo-t.png" alt="دست یاری" style="height: clamp(46px,6vw,62px); width: auto; object-fit: contain; display: block; filter: brightness(1.9) saturate(1.1);" />
      </a>
      <div id="om-nmenu" onClick="toggleMenu" style="width: 40px; height: 40px; border-radius: 12px; border: 1px solid rgba(255,255,255,.2); align-items: center; justify-content: center; color: #fff; font-size: 17px; cursor: pointer;">☰</div>
      <span style="font-size: 13px; color: rgba(255,255,255,.5);">پنل مددجو</span>
      <div style="margin-inline-start: auto; display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
        <a id="om-nnew" href="ثبت درخواست کمک.dc.html" style="height: 42px; padding: 0 15px; border: 1px solid rgba(255,255,255,.2); border-radius: 12px; color: #fff; display: flex; align-items: center; font-size: 13px; font-weight: 700;">درخواست جدید</a>
        <div class="sc-if" value="anyOverlayOpen" hint-placeholder-val="false" data-sc="if">
          <div onClick="closeOverlays" style="position: fixed; inset: 0; z-index: 30;"></div>
        </div>
        <div style="position: relative; z-index: 41;">
          <div onClick="toggleNotif" style="position: relative; width: 40px; height: 40px; border-radius: 12px; border: 1px solid rgba(255,255,255,.2); display: flex; align-items: center; justify-content: center; cursor: pointer;">
            🔔
            <span style="position: absolute; top: -6px; left: -6px; min-width: 19px; height: 19px; padding: 0 5px; border-radius: 20px; background: #E5484D; border: 2px solid #15181D; color: #fff; font-size: 10.5px; font-weight: 800; display: flex; align-items: center; justify-content: center;">notifCount</span>
          </div>
          <div class="sc-if" value="notifOpen" hint-placeholder-val="false" data-sc="if">
            <div style="position: absolute; top: 52px; left: 0; z-index: 40; width: min(400px,88vw); background: #fff; color: #191C21; border: 1px solid #E3E6EA; border-radius: 18px; box-shadow: 0 26px 55px -24px rgba(20,22,26,.4); overflow: hidden;">
              <div style="padding: 15px 16px; border-bottom: 1px solid #F0F1F3; display: flex; align-items: center; gap: 10px;">
                <span style="font-size: 14.5px; font-weight: 800;">اعلان‌ها</span>
                <span style="font-size: 11.5px; background: #FDECEC; color: #C43034; padding: 3px 9px; border-radius: 20px; font-weight: 700;">notifCount خوانده‌نشده</span>
                <span onClick="closeNotif" style="margin-inline-start: auto; font-size: 12px; color: #F4511E; font-weight: 700; cursor: pointer;">خواندن همه</span>
              </div>
              <div style="max-height: 400px; overflow-y: auto;">
                <div class="sc-for" list="notifs" as="n" hint-placeholder-count="4" data-sc="for">
                  <div onClick="n.onClick" style="">
                    <div style="">n.icon</div>
                    <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
                      <span style="font-size: 13px; font-weight: 700; line-height: 1.6;">n.title</span>
                      <span style="font-size: 11.5px; color: #787F88; line-height: 1.8;">n.text</span>
                      <span style="font-size: 11px; color: #B6BBC2;">n.when</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div style="position: relative; z-index: 41;">
          <div onClick="toggleUserMenu" style="display: flex; align-items: center; gap: 10px; background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.13); border-radius: 14px; padding: 7px 12px; cursor: pointer;">
            <div style="width: 34px; height: 34px; border-radius: 11px; background: #FEF1EC; color: #D8420F; display: flex; align-items: center; justify-content: center; font-size: 12.5px; font-weight: 800;">ف.ک</div>
            <div style="display: flex; flex-direction: column; gap: 2px;">
              <span style="font-size: 13px; font-weight: 800;">فاطمه کریمی</span>
              <span style="font-size: 11px; color: rgba(255,255,255,.5);">کد مددجو BN-۱۴۰۵۲۲</span>
            </div>
          </div>
          <div class="sc-if" value="userMenuOpen" hint-placeholder-val="false" data-sc="if">
            <div style="position: absolute; top: 56px; left: 0; z-index: 40; width: 280px; background: #fff; color: #191C21; border: 1px solid #E3E6EA; border-radius: 18px; box-shadow: 0 26px 55px -24px rgba(20,22,26,.4); overflow: hidden; padding: 6px 0;">
              <div style="padding: 14px 16px; border-bottom: 1px solid #F0F1F3; display: flex; flex-direction: column; gap: 3px;">
                <span style="font-size: 13.5px; font-weight: 800;">فاطمه کریمی</span>
                <span style="font-size: 11.5px; color: #9AA0A8;">کد مددجو BN-۱۴۰۵۲۲</span>
              </div>
              <div onClick="goProfileTab" style="display: flex; align-items: center; gap: 11px; padding: 12px 14px; cursor: pointer;" style-hover="background:#F5F6F8">
                <div style="flex: 0 0 34px; width: 34px; height: 34px; border-radius: 11px; background: #FEF1EC; color: #D8420F; display: flex; align-items: center; justify-content: center; font-size: 14px;">☷</div>
                <div style="display: flex; flex-direction: column; gap: 2px;">
                  <span style="font-size: 13px; font-weight: 700;">ویرایش اطلاعات من</span>
                  <span style="font-size: 11px; color: #9AA0A8;">نام، شماره تماس و مدارک</span>
                </div>
              </div>
              <a href="سایت دست یاری.dc.html" style="display: flex; align-items: center; gap: 11px; padding: 12px 14px; color: #5A6169; border-top: 1px solid #F0F1F3;"><span style="color: #F4511E;">⏻</span><span style="font-size: 13px; font-weight: 700;">خروج از حساب</span></a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </header>

  <div class="sc-if" value="menuOpen" hint-placeholder-val="false" data-sc="if">
    <div onClick="closeMenu" style="position: fixed; inset: 0; z-index: 60; background: rgba(15,17,20,.55);"></div>
    <div style="position: fixed; top: 0; right: 0; bottom: 0; z-index: 61; width: min(300px,86vw); background: #fff; box-shadow: 0 0 60px -18px rgba(0,0,0,.45); display: flex; flex-direction: column; padding: 16px 14px; gap: 14px; overflow-y: auto;">
      <div style="display: flex; align-items: center; gap: 10px;">
        <div style="width: 40px; height: 40px; border-radius: 12px; background: #FEF1EC; color: #D8420F; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 800;">ف.ک</div>
        <div style="display: flex; flex-direction: column; gap: 2px;">
          <span style="font-size: 14px; font-weight: 800;">فاطمه کریمی</span>
          <span style="font-size: 11px; color: #9AA0A8;">کد مددجو BN-۱۴۰۵۲۲</span>
        </div>
        <div onClick="closeMenu" style="margin-inline-start: auto; width: 36px; height: 36px; border-radius: 11px; border: 1px solid #EDEEF1; display: flex; align-items: center; justify-content: center; color: #5A6169; cursor: pointer;">✕</div>
      </div>
      <div style="display: flex; flex-direction: column; gap: 4px;">
        <div class="sc-for" list="menuItems" as="m" hint-placeholder-count="5" data-sc="for">
          <div onClick="m.onClick" style="">
            m.label
            <div class="sc-if" value="m.hasBadge" hint-placeholder-val="false" data-sc="if">
              <span style="margin-inline-start: auto; font-size: 11px; font-weight: 800; background: #FDECEC; color: #C43034; padding: 3px 8px; border-radius: 20px;">m.badge</span>
            </div>
          </div>
        </div>
      </div>
      <div style="margin-top: auto; display: flex; flex-direction: column; gap: 4px; border-top: 1px solid #F0F1F3; padding-top: 12px;">
        <a href="ثبت درخواست کمک.dc.html" style="display: flex; align-items: center; gap: 9px; padding: 12px 13px; border-radius: 12px; font-size: 13.5px; font-weight: 700; color: #23262B;"><span style="color: #F4511E;">✎</span>ثبت درخواست جدید</a>
        <a href="سایت دست یاری.dc.html" style="display: flex; align-items: center; gap: 9px; padding: 12px 13px; border-radius: 12px; font-size: 13.5px; font-weight: 700; color: #5A6169;"><span style="color: #F4511E;">⌂</span>صفحه اصلی سایت</a>
      </div>
    </div>
  </div>

  <section id="om-ntabs" style="background: #fff; border-bottom: 1px solid #EFF0F2;">
    <div style="max-width: 1240px; margin-inline: auto; padding: 10px clamp(14px,3vw,24px); display: flex; gap: 8px; overflow-x: auto;">
      <div class="sc-for" list="tabs" as="t" hint-placeholder-count="5" data-sc="for">
        <button onClick="t.onClick" style="">
          t.label
          <div class="sc-if" value="t.hasBadge" hint-placeholder-val="false" data-sc="if">
            <span style="">t.badge</span>
          </div>
        </button>
      </div>
    </div>
  </section>
  </div>

  <main style="max-width: 1240px; margin-inline: auto; padding: clamp(18px,3vw,30px) clamp(14px,3vw,24px) clamp(40px,6vw,70px); display: flex; flex-direction: column; gap: 16px;">

    <div class="sc-if" value="isHome" hint-placeholder-val="true" data-sc="if">
      <div style="display: flex; flex-direction: column; gap: 16px;">

        <div style="background: #15181D; color: #fff; border-radius: 24px; padding: clamp(20px,3vw,30px); display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,220px),1fr)); gap: clamp(16px,3vw,28px); align-items: center;">
          <div style="display: flex; flex-direction: column; gap: 10px;">
            <span style="font-size: 12.5px; color: rgba(255,255,255,.55);">سلام فاطمه،</span>
            <span style="font-size: clamp(19px,2.8vw,26px); font-weight: 800; letter-spacing: -.6px; line-height: 1.6;">یک پرونده شما در حال جمع‌آوری کمک است</span>
            <span style="font-size: 13.5px; color: rgba(255,255,255,.65); line-height: 2.1;">پرونده DY-۲۵۲۹ تا امروز ۲۱٪ تکمیل شده. هر تغییری در وضعیت پرونده‌ها پیامک می‌شود و همین‌جا هم قابل دیدن است.</span>
          </div>
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,130px),1fr)); gap: 10px;">
            <div class="sc-for" list="heroStats" as="s" hint-placeholder-count="4" data-sc="for">
              <div style="background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.13); border-radius: 16px; padding: 14px 16px; display: flex; flex-direction: column; gap: 5px;">
                <span style="font-size: 17px; font-weight: 800; white-space: nowrap;">s.num</span>
                <span style="font-size: 11.5px; color: rgba(255,255,255,.55);">s.label</span>
              </div>
            </div>
          </div>
        </div>

        <div style="background: #FEF5F5; border: 2px solid #E8646A; border-radius: 24px; padding: clamp(18px,3vw,26px); display: flex; flex-direction: column; gap: 16px;">
          <div style="display: flex; gap: 13px; align-items: flex-start; flex-wrap: wrap;">
            <div style="flex: 0 0 46px; width: 46px; height: 46px; border-radius: 15px; background: #C43034; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 20px; font-weight: 800;">!</div>
            <div style="display: flex; flex-direction: column; gap: 6px; min-width: 0; flex: 1 1 240px;">
              <span style="font-size: clamp(16px,2.4vw,20px); font-weight: 800; color: #C43034; letter-spacing: -.4px;">کارشناس از شما مدرک خواسته — پرونده متوقف است</span>
              <span style="font-size: 13px; color: #8C3236; line-height: 2.1;">تا زمانی که موارد زیر را ارسال نکنید، بررسی پرونده DY-۲۶۰۴ ادامه پیدا نمی‌کند. مهلت ارسال: <b>۵ روز</b> (تا ۴ شهریور ۱۴۰۵).</span>
            </div>
          </div>
          <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center; background: #fff; border: 1px solid #F5C9C9; border-radius: 14px; padding: 12px 15px;">
            <span style="font-size: 12.5px; font-weight: 800; color: #C43034; white-space: nowrap;">needProgress</span>
            <span style="font-size: 11.5px; color: #8C3236; margin-inline-start: auto; line-height: 1.9;">هر مورد را جدا ثبت کنید؛ نیازی نیست همه را یک‌جا بفرستید.</span>
          </div>

          <div style="display: flex; flex-direction: column; gap: 12px;">
            <div class="sc-for" list="needItems" as="n" hint-placeholder-count="4" data-sc="for">
              <div style="background: #fff; border: 1px solid #F5C9C9; border-radius: 18px; padding: 15px 16px; display: flex; flex-direction: column; gap: 12px;">
                <div style="display: flex; gap: 12px; align-items: flex-start; flex-wrap: wrap;">
                  <div style="flex: 0 0 32px; width: 32px; height: 32px; border-radius: 10px; background: #FDECEC; color: #C43034; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 800;">n.n</div>
                  <div style="display: flex; flex-direction: column; gap: 5px; min-width: 0; flex: 1 1 200px;">
                    <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
                      <span style="font-size: 13.5px; font-weight: 800;">n.title</span>
                      <span style="">n.reqChip</span>
                      <span style="font-size: 10.5px; font-weight: 700; background: #F5F6F8; color: #7A828B; padding: 4px 9px; border-radius: 8px; white-space: nowrap;">n.typeChip</span>
                    </div>
                    <span style="font-size: 12.5px; color: #6B7280; line-height: 2;">n.note</span>
                    <span style="font-size: 11.5px; color: #9AA0A8;">خواسته‌شده توسط n.by — n.when</span>
                  </div>
                </div>

                <div class="sc-if" value="n.isUpload" hint-placeholder-val="true" data-sc="if">
                  <div onClick="n.onPick" style="border: 1.5px dashed #F0D5C8; border-radius: 14px; background: #FFFAF8; padding: 18px; display: flex; flex-direction: column; gap: 6px; align-items: center; text-align: center; cursor: pointer;">
                    <span style="font-size: 18px; color: #D8420F;">⇪</span>
                    <span style="font-size: 12.5px; font-weight: 700; color: #8A3A1C;">n.slotHint</span>
                    <div class="sc-if" value="n.hasShots" hint-placeholder-val="false" data-sc="if">
                      <span style="font-size: 11.5px; font-weight: 800; color: #12805A; white-space: nowrap;">n.shotsLabel</span>
                    </div>
                  </div>
                </div>

                <div class="sc-if" value="n.isText" hint-placeholder-val="false" data-sc="if">
                  <input type="text" value="n.textValue" onChange="n.onText" placeholder="n.placeholder" style="height: 50px; border: 1.5px solid #E7E9EC; border-radius: 13px; padding: 0 14px; font-size: 13.5px; font-family: inherit;" />
                </div>

                <div class="sc-if" value="n.isLong" hint-placeholder-val="false" data-sc="if">
                  <textarea rows="3" value="n.textValue" onChange="n.onText" placeholder="n.placeholder" style="border: 1.5px solid #E7E9EC; border-radius: 13px; padding: 12px 14px; font-size: 13.5px; line-height: 2.1; resize: vertical; font-family: inherit;"></textarea>
                </div>

                <div style="display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
                  <div class="sc-if" value="n.hasShots" hint-placeholder-val="false" data-sc="if">
                    <button onClick="n.onClear" style="height: 46px; padding: 0 14px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #8A9099; font-size: 12px; font-weight: 700; cursor: pointer; font-family: inherit;">حذف انتخاب</button>
                  </div>
                  <button onClick="n.onUpload" style="">n.btnLabel</button>
                </div>
              </div>
            </div>
          </div>
          <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
            <span style="font-size: 12px; color: #8C3236; line-height: 2;">اگر امکان ارسال ندارید، تیکت بزنید تا کارشناس راه دیگری پیشنهاد کند.</span>
            <button onClick="goTickets" style="margin-inline-start: auto; height: 46px; padding: 0 16px; border: 1.5px solid #F0D5C8; border-radius: 13px; background: #fff; color: #8C3236; font-size: 13px; font-weight: 800; cursor: pointer;">ثبت تیکت</button>
          </div>
        </div>

        <div class="sc-for" list="alerts" as="a" hint-placeholder-count="2" data-sc="for">
          <div style="">
            <div style="">a.icon</div>
            <div style="display: flex; flex-direction: column; gap: 5px; min-width: 0;">
              <span style="font-size: 14px; font-weight: 800;">a.title</span>
              <span style="font-size: 12.5px; line-height: 2;">a.body</span>
            </div>
            <button onClick="a.onClick" style="">a.cta</button>
          </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,300px),1fr)); gap: 16px;">
          <div style="background: #fff; border: 1px solid #EFF0F2; border-radius: 22px; padding: 20px; display: flex; flex-direction: column; gap: 16px;">
            <div style="display: flex; align-items: center; gap: 10px;">
              <span style="font-size: 15px; font-weight: 800;">پرونده در حال جمع‌آوری</span>
              <span style="margin-inline-start: auto; font-size: 11px; font-weight: 800; background: #FFF4E5; color: #A2600C; padding: 5px 10px; border-radius: 20px;">در جریان</span>
            </div>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <span style="font-size: 14.5px; font-weight: 800; line-height: 1.8;">هزینه شیمی‌درمانی — چهار دوره باقی‌مانده</span>
              <span style="font-size: 11.5px; color: #8A9099;">DY-۲۵۲۹ — تأیید ۹ مرداد ۱۴۰۵ — مهلت ۱۴ روز</span>
            </div>
            <div style="display: flex; flex-direction: column; gap: 8px;">
              <div style="height: 10px; background: #F2F3F5; border-radius: 7px; overflow: hidden;"><span style="display: block; height: 100%; width: 21%; background: #F4511E; border-radius: 7px;"></span></div>
              <div style="display: flex; justify-content: space-between; gap: 10px; flex-wrap: wrap; font-size: 12.5px; color: #8A9099;">
                <span style="white-space: nowrap;"><b style="color: #191C21; font-size: 14px;">۲۹ میلیون</b> از ۱۴۰ میلیون</span>
                <span style="white-space: nowrap;">مانده ۱۱۱ میلیون</span>
              </div>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,110px),1fr)); gap: 9px;">
              <div class="sc-for" list="activeFacts" as="f" hint-placeholder-count="3" data-sc="for">
                <div style="background: #FAFAFB; border: 1px solid #EFF0F2; border-radius: 14px; padding: 12px; display: flex; flex-direction: column; gap: 4px;">
                  <span style="font-size: 13.5px; font-weight: 800;">f.value</span>
                  <span style="font-size: 11px; color: #9AA0A8;">f.label</span>
                </div>
              </div>
            </div>
            <button onClick="goRequests" style="height: 48px; border: 1.5px solid #E3E6EA; border-radius: 13px; background: #fff; color: #23262B; font-size: 13.5px; font-weight: 700; cursor: pointer;">مشاهده جزئیات و کمک‌های این پرونده</button>
          </div>

          <div style="background: #fff; border: 1px solid #EFF0F2; border-radius: 22px; padding: 20px; display: flex; flex-direction: column; gap: 14px;">
            <div style="display: flex; align-items: center; gap: 10px;">
              <span style="font-size: 15px; font-weight: 800;">آخرین کمک‌های دریافتی</span>
              <button onClick="goPayments" style="margin-inline-start: auto; height: 32px; padding: 0 11px; border: 1px solid #E3E6EA; border-radius: 10px; background: #fff; color: #6B7280; font-size: 11.5px; font-weight: 700; cursor: pointer;">همه</button>
            </div>
            <div class="sc-for" list="recentPayments" as="p" hint-placeholder-count="4" data-sc="for">
              <div style="display: flex; align-items: center; gap: 12px; padding: 12px; border: 1px solid #F0F1F3; border-radius: 15px;">
                <div style="">p.icon</div>
                <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
                  <span style="font-size: 13px; font-weight: 800;">p.title</span>
                  <span style="font-size: 11px; color: #9AA0A8;">p.meta</span>
                </div>
                <span style="margin-inline-start: auto; font-size: 13.5px; font-weight: 800; color: #12805A; white-space: nowrap;">p.amount</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="sc-if" value="isRequests" hint-placeholder-val="false" data-sc="if">
      <div style="display: flex; flex-direction: column; gap: 16px;">
        <div style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
          <span style="font-size: 17px; font-weight: 800; letter-spacing: -.4px;">درخواست‌های من</span>
          <div style="margin-inline-start: auto; display: flex; gap: 7px; flex-wrap: wrap;">
            <div class="sc-for" list="reqFilters" as="f" hint-placeholder-count="4" data-sc="for">
              <button onClick="f.onClick" style="">f.label</button>
            </div>
          </div>
        </div>
        <div class="sc-for" list="requests" as="r" hint-placeholder-count="4" data-sc="for">
          <div style="background: #fff; border: 1px solid #EFF0F2; border-radius: 22px; overflow: hidden;">
            <div style="padding: 18px 20px; display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-start;">
              <div style="display: flex; flex-direction: column; gap: 6px; min-width: 0; flex: 1 1 240px;">
                <div style="display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
                  <span style="">r.status</span>
                  <span style="font-size: 11.5px; color: #8A9099;">r.code — r.type</span>
                </div>
                <span style="font-size: 15px; font-weight: 800; line-height: 1.8;">r.title</span>
                <span style="font-size: 12px; color: #9AA0A8;">ثبت r.created — r.note</span>
              </div>
              <div style="display: flex; flex-direction: column; gap: 5px; align-items: flex-end; min-width: 0;">
                <span style="font-size: 16px; font-weight: 800; white-space: nowrap;">r.goal</span>
                <span style="font-size: 11.5px; color: #9AA0A8; white-space: nowrap;">مبلغ درخواست</span>
              </div>
            </div>
            <div class="sc-if" value="r.hasBar" hint-placeholder-val="true" data-sc="if">
              <div style="padding: 0 20px 16px; display: flex; flex-direction: column; gap: 8px;">
                <div style="height: 9px; background: #F2F3F5; border-radius: 6px; overflow: hidden;"><span style=""></span></div>
                <div style="display: flex; justify-content: space-between; gap: 10px; flex-wrap: wrap; font-size: 12.5px; color: #8A9099;">
                  <span style="white-space: nowrap;"><b style="color: #191C21;">r.raised</b> جمع‌آوری‌شده (r.pctLabel)</span>
                  <span style="white-space: nowrap;">r.donorsLabel</span>
                </div>
              </div>
            </div>
            <div style="padding: 14px 20px; border-top: 1px solid #F5F6F8; display: flex; gap: 9px; flex-wrap: wrap; align-items: center; background: #FBFBFC;">
              <span style="font-size: 12px; color: #8A9099;">r.stageNote</span>
              <button onClick="r.onToggle" style="margin-inline-start: auto; height: 40px; padding: 0 14px; border: 1.5px solid #E3E6EA; border-radius: 12px; background: #fff; color: #23262B; font-size: 12.5px; font-weight: 700; cursor: pointer;">r.toggleLabel</button>
            </div>
            <div class="sc-if" value="r.rejected" hint-placeholder-val="false" data-sc="if">
              <div style="margin: 0 20px 18px; background: #FEF5F5; border: 1px solid #F5C9C9; border-radius: 18px; padding: 16px 18px; display: flex; flex-direction: column; gap: 10px;">
                <span style="font-size: 13.5px; font-weight: 800; color: #C43034;">دلیل رد درخواست</span>
                <span style="font-size: 13px; color: #8C3236; line-height: 2.1;">r.rejectReason</span>
                <span style="font-size: 12.5px; color: #8C3236; line-height: 2.1;">r.rejectNext</span>
                <div style="display: flex; gap: 9px; flex-wrap: wrap; padding-top: 2px;">
                  <button onClick="r.onTicket" style="height: 44px; padding: 0 15px; border: 0; border-radius: 12px; background: #C43034; color: #fff; font-size: 12.5px; font-weight: 800; cursor: pointer;">درخواست بازبینی با تیکت</button>
                  <a href="ثبت درخواست کمک.dc.html" style="height: 44px; padding: 0 15px; border: 1.5px solid #F0D5C8; border-radius: 12px; background: #fff; color: #8C3236; display: flex; align-items: center; font-size: 12.5px; font-weight: 800;">ثبت درخواست جدید</a>
                </div>
              </div>
            </div>
            <div class="sc-if" value="r.open" hint-placeholder-val="false" data-sc="if">
              <div style="padding: 18px 20px; border-top: 1px solid #F0F1F3; display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,240px),1fr)); gap: 20px;">
                <div style="display: flex; flex-direction: column; gap: 12px;">
                  <span style="font-size: 13.5px; font-weight: 800;">مراحل پرونده</span>
                  <div class="sc-for" list="r.track" as="t" hint-placeholder-count="4" data-sc="for">
                    <div style="display: flex; gap: 11px; align-items: flex-start;">
                      <span style=""></span>
                      <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
                        <span style="">t.title</span>
                        <span style="font-size: 11.5px; color: #9AA0A8;">t.when</span>
                      </div>
                    </div>
                  </div>
                </div>
                <div style="display: flex; flex-direction: column; gap: 12px;">
                  <span style="font-size: 13.5px; font-weight: 800;">کمک‌های این پرونده</span>
                  <div class="sc-for" list="r.donations" as="d" hint-placeholder-count="3" data-sc="for">
                    <div style="display: flex; align-items: center; gap: 11px; padding: 11px 12px; border: 1px solid #F0F1F3; border-radius: 14px;">
                      <div style="flex: 0 0 32px; width: 32px; height: 32px; border-radius: 10px; background: #F7FBF9; color: #12805A; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 800;">✓</div>
                      <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
                        <span style="font-size: 12.5px; font-weight: 700;">d.by</span>
                        <span style="font-size: 11px; color: #9AA0A8;">d.when</span>
                      </div>
                      <span style="margin-inline-start: auto; font-size: 13px; font-weight: 800; white-space: nowrap;">d.amount</span>
                    </div>
                  </div>
                  <div style="display: flex; align-items: center; gap: 10px; padding: 12px 14px; background: #15181D; color: #fff; border-radius: 14px;">
                    <span style="font-size: 12.5px; font-weight: 800;">جمع کمک این پرونده</span>
                    <span style="margin-inline-start: auto; font-size: 14px; font-weight: 800; white-space: nowrap;">r.raised</span>
                  </div>
                  <button onClick="r.onTicket" style="height: 44px; border: 1.5px solid #E3E6EA; border-radius: 12px; background: #fff; color: #23262B; font-size: 12.5px; font-weight: 700; cursor: pointer;">ثبت تیکت درباره این پرونده</button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="sc-if" value="isPayments" hint-placeholder-val="false" data-sc="if">
      <div style="display: flex; flex-direction: column; gap: 16px;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,180px),1fr)); gap: 12px;">
          <div class="sc-for" list="paySummary" as="s" hint-placeholder-count="4" data-sc="for">
            <div style="background: #fff; border: 1px solid #EFF0F2; border-radius: 20px; padding: 18px; display: flex; flex-direction: column; gap: 6px;">
              <span style="font-size: 11.5px; color: #9AA0A8;">s.label</span>
              <span style="font-size: clamp(17px,2.4vw,22px); font-weight: 800; white-space: nowrap;">s.value</span>
              <span style="font-size: 11.5px; color: #8A9099;">s.note</span>
            </div>
          </div>
        </div>
        <div style="background: #fff; border: 1px solid #EFF0F2; border-radius: 22px; overflow: hidden;">
          <div style="padding: 16px 20px; border-bottom: 1px solid #F0F1F3; display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
            <span style="font-size: 15px; font-weight: 800;">تاریخچه کمک‌های دریافتی</span>
            <span style="margin-inline-start: auto; font-size: 12px; color: #9AA0A8;">همه مبالغ به مرجع رسمی پرداخت شده و رسید دارد</span>
          </div>
          <div class="sc-for" list="payments" as="p" hint-placeholder-count="6" data-sc="for">
            <div style="">
              <div style="">p.icon</div>
              <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0; flex: 1 1 200px;">
                <span style="font-size: 13.5px; font-weight: 800;">p.title</span>
                <span style="font-size: 11.5px; color: #9AA0A8;">p.meta</span>
              </div>
              <span style="">p.status</span>
              <span style="font-size: 14px; font-weight: 800; white-space: nowrap; min-width: 90px; text-align: left;">p.amount</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="sc-if" value="isTickets" hint-placeholder-val="false" data-sc="if">
      <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,300px),1fr)); gap: 16px; align-items: start;">
        <div style="display: flex; flex-direction: column; gap: 12px;">
          <span style="font-size: 17px; font-weight: 800; letter-spacing: -.4px;">تیکت‌های من</span>
          <div class="sc-for" list="tickets" as="t" hint-placeholder-count="3" data-sc="for">
            <div style="background: #fff; border: 1px solid #EFF0F2; border-radius: 20px; padding: 18px; display: flex; flex-direction: column; gap: 11px;">
              <div style="display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
                <span style="">t.status</span>
                <span style="font-size: 11.5px; color: #9AA0A8;">t.code — t.topic</span>
              </div>
              <span style="font-size: 14px; font-weight: 800; line-height: 1.8;">t.subject</span>
              <span style="font-size: 12.5px; color: #5A6169; line-height: 2.1;">t.last</span>
              <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center; padding-top: 2px;">
                <span style="font-size: 11.5px; color: #9AA0A8;">t.when</span>
                <button onClick="t.onOpen" style="margin-inline-start: auto; height: 38px; padding: 0 13px; border: 1.5px solid #E3E6EA; border-radius: 11px; background: #fff; color: #23262B; font-size: 12px; font-weight: 700; cursor: pointer;">t.toggleLabel</button>
              </div>
              <div class="sc-if" value="t.open" hint-placeholder-val="false" data-sc="if">
                <div style="display: flex; flex-direction: column; gap: 10px; border-top: 1px solid #F0F1F3; padding-top: 12px;">
                  <div class="sc-for" list="t.messages" as="m" hint-placeholder-count="3" data-sc="for">
                    <div style="">
                      <span style="font-size: 11.5px; font-weight: 800;">m.who</span>
                      <span style="font-size: 12.5px; line-height: 2.1;">m.text</span>
                      <span style="font-size: 10.5px; color: #A9AEB6;">m.when</span>
                    </div>
                  </div>
                  <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                    <input type="text" placeholder="پاسخ خود را بنویسید…" style="flex: 1 1 160px; height: 46px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13px;" />
                    <button style="height: 46px; padding: 0 18px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13px; font-weight: 800; cursor: pointer;">ارسال</button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div style="background: #fff; border: 1px solid #EFF0F2; border-radius: 22px; padding: 20px; display: flex; flex-direction: column; gap: 14px;">
          <div style="display: flex; flex-direction: column; gap: 5px;">
            <span style="font-size: 16px; font-weight: 800;">تیکت جدید</span>
            <span style="font-size: 12.5px; color: #9AA0A8;">میانگین پاسخ‌دهی: کمتر از ۱ روز کاری</span>
          </div>
          <div style="display: flex; flex-direction: column; gap: 8px;">
            <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">موضوع</label>
            <select style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 12px; font-size: 14px; background: #fff;">
              <div class="sc-for" list="ticketTopics" as="t" hint-placeholder-count="5" data-sc="for">
                <option value="t">t</option>
              </div>
            </select>
          </div>
          <div style="display: flex; flex-direction: column; gap: 8px;">
            <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">پرونده مرتبط</label>
            <select style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 12px; font-size: 14px; background: #fff;">
              <div class="sc-for" list="requestCodes" as="c" hint-placeholder-count="3" data-sc="for">
                <option value="c">c</option>
              </div>
            </select>
          </div>
          <div style="display: flex; flex-direction: column; gap: 8px;">
            <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">شرح</label>
            <textarea rows="5" placeholder="مشکل یا سؤال خود را روشن بنویسید…" style="border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 12px 14px; font-size: 14px; line-height: 2.1; resize: vertical;"></textarea>
          </div>
          <div style="border: 1.5px dashed #DDE0E4; border-radius: 15px; padding: 16px; display: flex; flex-direction: column; gap: 6px; align-items: center; text-align: center; background: #FBFBFC;">
            <span style="font-size: 18px; color: #C9CDD3;">⇪</span>
            <span style="font-size: 12.5px; font-weight: 800;">پیوست فایل (اختیاری)</span>
            <span style="font-size: 11px; color: #9AA0A8;">تصویر مدرک یا رسید — تا ۵ مگابایت</span>
          </div>
          <button onClick="submitTicket" style="height: 54px; border: 0; border-radius: 14px; background: #F4511E; color: #fff; font-size: 15px; font-weight: 800; cursor: pointer;">submitLabel</button>
        </div>
      </div>
    </div>

    <div class="sc-if" value="isProfile" hint-placeholder-val="false" data-sc="if">
      <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,300px),1fr)); gap: 16px; align-items: start;">
        <div style="background: #fff; border: 1px solid #EFF0F2; border-radius: 22px; padding: 20px; display: flex; flex-direction: column; gap: 14px;">
          <span style="font-size: 16px; font-weight: 800;">اطلاعات من</span>
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,150px),1fr)); gap: 12px;">
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">نام</label>
              <input type="text" value="فاطمه" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 14px; font-size: 14px;" />
            </div>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">نام خانوادگی</label>
              <input type="text" value="کریمی" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 14px; font-size: 14px;" />
            </div>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">شماره موبایل</label>
              <input type="tel" value="۰۹۱۲۳۴۵۶۷۸۹" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 14px; font-size: 14px;" />
            </div>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">استان</label>
              <select value="province" onChange="onProvince" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 12px; font-size: 14px; background: #fff;">
                <div class="sc-for" list="provinces" as="p" hint-placeholder-count="5" data-sc="for">
                  <option value="p">p</option>
                </div>
              </select>
            </div>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">شهر</label>
              <select style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 12px; font-size: 14px; background: #fff;">
                <div class="sc-for" list="cities" as="c" hint-placeholder-count="4" data-sc="for">
                  <option value="c">c</option>
                </div>
              </select>
            </div>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">تحصیلات</label>
              <select style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 12px; font-size: 14px; background: #fff;">
                <div class="sc-for" list="educations" as="e" hint-placeholder-count="5" data-sc="for">
                  <option value="e">e</option>
                </div>
              </select>
            </div>
          </div>
          <div style="display: flex; flex-direction: column; gap: 7px;">
            <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">نشانی محل زندگی</label>
            <input type="text" value="تهران، منطقه ۱۷، خیابان یاسمن، پلاک ۱۴" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 14px; font-size: 14px;" />
          </div>
          <button onClick="saveProfile" style="height: 52px; border: 0; border-radius: 13px; background: #F4511E; color: #fff; font-size: 14.5px; font-weight: 800; cursor: pointer;">saveLabel</button>
        </div>
        <div style="display: flex; flex-direction: column; gap: 16px;">
          <div style="background: #fff; border: 1px solid #EFF0F2; border-radius: 22px; padding: 20px; display: flex; flex-direction: column; gap: 12px;">
            <span style="font-size: 16px; font-weight: 800;">مدارک پرونده من</span>
            <div class="sc-for" list="myDocs" as="d" hint-placeholder-count="4" data-sc="for">
              <div style="display: flex; align-items: center; gap: 12px; padding: 12px; border: 1px solid #F0F1F3; border-radius: 15px;">
                <div style="">d.icon</div>
                <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
                  <span style="font-size: 13px; font-weight: 800;">d.title</span>
                  <span style="font-size: 11px; color: #9AA0A8;">d.meta</span>
                </div>
                <span style="">d.status</span>
              </div>
            </div>
            <button style="height: 48px; border: 1.5px dashed #DDE0E4; border-radius: 13px; background: #FBFBFC; color: #6B7280; font-size: 13px; font-weight: 700; cursor: pointer;">بارگذاری مدرک جدید</button>
          </div>
          <div style="background: #fff; border: 1px solid #EFF0F2; border-radius: 22px; padding: 20px; display: flex; flex-direction: column; gap: 12px;">
            <span style="font-size: 16px; font-weight: 800;">اطلاع‌رسانی و حساب</span>
            <div class="sc-for" list="toggles" as="t" hint-placeholder-count="3" data-sc="for">
              <div onClick="t.onClick" style="display: flex; align-items: center; gap: 12px; padding: 13px; border: 1px solid #F0F1F3; border-radius: 15px; cursor: pointer;">
                <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
                  <span style="font-size: 13px; font-weight: 800;">t.title</span>
                  <span style="font-size: 11.5px; color: #9AA0A8;">t.note</span>
                </div>
                <span style=""><span style=""></span></span>
              </div>
            </div>
            <div style="background: #FFF6F2; border: 1px solid #F7CDBB; border-radius: 15px; padding: 14px; display: flex; flex-direction: column; gap: 8px;">
              <span style="font-size: 13px; font-weight: 800; color: #8A3A1C;">لغو عضویت</span>
              <span style="font-size: 12px; color: #8A3A1C; line-height: 2;">با لغو عضویت، پرونده‌های باز شما بسته می‌شود و اطلاعاتتان از سامانه حذف می‌گردد. هر زمان بخواهید می‌توانید دوباره عضو شوید.</span>
              <button style="align-self: flex-start; height: 44px; padding: 0 16px; border: 1.5px solid #F0D5C8; border-radius: 12px; background: #fff; color: #C43034; font-size: 12.5px; font-weight: 800; cursor: pointer;">درخواست لغو عضویت</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>

  <dc-import name="SiteFooter" hint-size="100%,300px"></dc-import>
  <div style="display: none;">
    <div style="max-width: 1240px; margin-inline: auto; padding: clamp(24px,4vw,40px) clamp(14px,3vw,24px); display: flex; gap: 14px; flex-wrap: wrap; align-items: center; font-size: 12px; color: rgba(255,255,255,.55);">
      <span>© ۱۴۰۵ موسسه خیریه دست یاری — پشتیبانی ۰۲۱-۹۱۰۰۲۲۳۳</span>
      <div style="margin-inline-start: auto; display: flex; gap: 16px; flex-wrap: wrap;">
        <a href="درباره ما.dc.html" style="color: rgba(255,255,255,.55);">درباره ما</a>
        <a href="قوانین و حریم خصوصی.dc.html" style="color: rgba(255,255,255,.55);">قوانین و حریم خصوصی</a>
      </div>
    </div>
  </div>
</div>
</div>