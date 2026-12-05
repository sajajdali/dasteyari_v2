<div class="dy-design-root">
<helmet>

<style>
  .om-sh-burger{display:none}
  @media (max-width:900px){
    .om-sh-nav{display:none !important}
    .om-sh-burger{display:flex !important}
    .om-sh-top > span{display:none}
    .om-sh-cta{gap:8px !important}
    .om-sh-cta > a:first-child{display:none}
  }
  @media (max-width:560px){
    .om-sh-cta > a{padding:0 14px !important;font-size:13px !important}
  }
</style>
</helmet>
<div dir="rtl" style="position: sticky; top: 0; z-index: 50; background: #fff; border-bottom: 1px solid #EFF0F2; font-family: Vazirmatn,system-ui,sans-serif;">
  <div class="sc-if" value="noticeBar" hint-placeholder-val="false" data-sc="if">
    <div style="">
      <div style="max-width: 1240px; margin-inline: auto; padding: 11px clamp(14px,3vw,24px); display: flex; align-items: center; gap: 11px; flex-wrap: wrap;">
        <span style="">noticeIcon</span>
        <span style="font-size: 13.5px; font-weight: 800; white-space: nowrap;">noticeTitle</span>
        <span style="font-size: 12.5px; line-height: 1.9; opacity: .85; min-width: 0;">noticeText</span>
        <div class="sc-if" value="noticeHasWindow" hint-placeholder-val="false" data-sc="if">
          <span style="">noticeWindow</span>
        </div>
        <div class="sc-if" value="noticeHasCta" hint-placeholder-val="false" data-sc="if">
          <a href="noticeCtaLink" style="">noticeCta</a>
        </div>
        <div class="sc-if" value="noticeDismissible" hint-placeholder-val="false" data-sc="if">
          <span onClick="dismissNotice" style="margin-inline-start: auto; width: 30px; height: 30px; border-radius: 9px; display: flex; align-items: center; justify-content: center; font-size: 12px; cursor: pointer; opacity: .6;">✕</span>
        </div>
      </div>
    </div>
  </div>
  <div style="background: #15181D; color: #fff;">
    <div class="om-sh-top" style="max-width: 1240px; margin-inline: auto; padding: 8px clamp(14px,3vw,24px); min-height: 42px; display: flex; align-items: center; flex-wrap: wrap; gap: 16px;">
      <a href="topPhoneHref" style="display: flex; align-items: center; gap: 8px; color: #fff; font-size: 12.5px; font-weight: 700; text-decoration: none;"><span style="color: #FF7A45;">✆</span>topPhone</a>
      <span style="font-size: 12px; color: rgba(255,255,255,.45);">topNote</span>
      <div style="margin-inline-start: auto; display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
        <a href="topLink1Href" style="height: 32px; padding: 0 13px; border-radius: 10px; border: 1px solid rgba(255,255,255,.2); display: flex; align-items: center; color: #fff; font-size: 12px; font-weight: 700; text-decoration: none;">topLink1</a>
        <a href="topLink2Href" style="height: 32px; padding: 0 13px; border-radius: 10px; border: 1px solid rgba(255,255,255,.2); display: flex; align-items: center; color: #fff; font-size: 12px; font-weight: 700; text-decoration: none;">topLink2</a>
      </div>
    </div>
  </div>
  <div style="max-width: 1240px; margin-inline: auto; padding: 10px clamp(14px,3vw,24px); min-height: 70px; display: flex; align-items: center; flex-wrap: wrap; gap: 12px;">
    <a href="homeHref" style="display: flex; align-items: center;">
      <img src="logo" alt="logoAlt" style="" />
    </a>
    <nav class="om-sh-nav" style="display: flex; gap: 2px; flex-wrap: wrap; margin-inline-start: 10px;">
      <div class="sc-for" list="items" as="i" hint-placeholder-count="5" data-sc="for">
        <div style="position: relative; display: flex;" onMouseEnter="i.onEnter" onMouseLeave="i.onLeave">
          <a href="i.href" style="">i.label<span style="font-size: 8px; margin-inline-start: 6px; opacity: .55;">i.caret</span></a>
          <div class="sc-if" value="i.open" hint-placeholder-val="false" data-sc="if">
            <div style="position: absolute; top: 100%; right: 0; z-index: 70; min-width: 220px; background: #fff; border: 1px solid #EAECEF; border-radius: 16px; box-shadow: 0 24px 50px -24px rgba(20,22,26,.4); padding: 7px; display: flex; flex-direction: column; gap: 2px;">
              <div class="sc-for" list="i.children" as="s" hint-placeholder-count="0" data-sc="for">
                <a href="s.href" style="" style-hover="background:#F5F6F8">s.label</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </nav>
    <div class="om-sh-burger" onClick="toggleMenu" style="width: 44px; height: 44px; border-radius: 13px; border: 1.5px solid #E3E6EA; align-items: center; justify-content: center; font-size: 18px; color: #23262B; cursor: pointer;">☰</div>
    <div class="om-sh-cta" style="margin-inline-start: auto; display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
      <a href="cta1Href" style="height: 44px; padding: 0 15px; border: 1.5px solid #E3E6EA; border-radius: 13px; display: flex; align-items: center; font-size: 13.5px; font-weight: 700; color: #23262B; white-space: nowrap; text-decoration: none;">cta1</a>
      <a href="cta2Href" style="height: 44px; padding: 0 20px; border-radius: 13px; display: flex; align-items: center; background: #F4511E; color: #fff; font-size: 14px; font-weight: 800; white-space: nowrap; text-decoration: none;">cta2</a>
    </div>
  </div>

  <div class="sc-if" value="menuOpen" hint-placeholder-val="false" data-sc="if">
    <div onClick="closeMenu" style="position: fixed; inset: 0; z-index: 60; background: rgba(15,17,20,.55);"></div>
    <div style="position: fixed; top: 0; right: 0; bottom: 0; z-index: 61; width: min(300px,86vw); background: #fff; box-shadow: 0 0 60px -18px rgba(0,0,0,.45); display: flex; flex-direction: column; padding: 16px 14px; gap: 14px; overflow-y: auto;">
      <div style="display: flex; align-items: center; gap: 10px;">
        <img src="assets/logo-t.png" alt="دست یاری" style="height: 46px; width: auto; object-fit: contain;" />
        <div onClick="closeMenu" style="margin-inline-start: auto; width: 36px; height: 36px; border-radius: 11px; border: 1px solid #EDEEF1; display: flex; align-items: center; justify-content: center; color: #5A6169; cursor: pointer;">✕</div>
      </div>
      <div style="display: flex; flex-direction: column; gap: 4px;">
        <div class="sc-for" list="menuItems" as="m" hint-placeholder-count="6" data-sc="for">
          <div style="display: flex; flex-direction: column; gap: 2px;">
            <a href="m.href" style="">m.label</a>
            <div class="sc-for" list="m.children" as="s" hint-placeholder-count="0" data-sc="for">
              <a href="s.href" style="">↳ s.label</a>
            </div>
          </div>
        </div>
      </div>
      <div style="margin-top: auto; display: flex; flex-direction: column; gap: 8px; border-top: 1px solid #F0F1F3; padding-top: 12px;">
        <a href="پنل خیرین دست یاری.dc.html" style="display: flex; align-items: center; justify-content: center; height: 46px; border: 1.5px solid #E3E6EA; border-radius: 13px; font-size: 13.5px; font-weight: 700; color: #23262B; text-decoration: none;">پنل خیرین</a>
        <a href="ثبت درخواست کمک.dc.html" style="display: flex; align-items: center; justify-content: center; height: 46px; border-radius: 13px; background: #15181D; color: #fff; font-size: 13.5px; font-weight: 700; text-decoration: none;">درخواست کمک</a>
      </div>
    </div>
  </div>
</div>
</div>