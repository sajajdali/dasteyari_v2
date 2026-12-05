<div class="dy-design-root">
<helmet>
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="" />
<link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;700;800&display=swap" rel="stylesheet" />
<style>
  * { box-sizing: border-box; }
  body { margin: 0; font-family: Vazirmatn, system-ui, sans-serif; background: #FAFAFB; color: #191C21; direction: rtl; }
  a { color: #D8420F; text-decoration: none; }
  a:hover { color: #F4511E; }
  input, select, button { font-family: inherit; }
  @media (max-width:900px){
    div[style*="min-width: 1100px"],div[style*="min-width: 1000px"],div[style*="min-width: 900px"],div[style*="min-width: 820px"],div[style*="min-width: 760px"],div[style*="min-width: 700px"],div[style*="min-width: 640px"]{min-width:0 !important}
    div[style*="grid-template-columns: 1.6fr 1fr"],div[style*="grid-template-columns: 1.5fr 1fr"],div[style*="grid-template-columns: 1.4fr 1fr"],div[style*="grid-template-columns: 1.3fr 1fr"],div[style*="grid-template-columns: 1.2fr 1fr"],div[style*="grid-template-columns: 2fr 1fr"],div[style*="grid-template-columns: 1fr 380px"],div[style*="grid-template-columns: 1fr 360px"],div[style*="grid-template-columns: 1fr 340px"],div[style*="grid-template-columns: 1fr 320px"],div[style*="grid-template-columns: 1fr 300px"],div[style*="grid-template-columns: 320px"],div[style*="grid-template-columns: 300px"],div[style*="grid-template-columns: 280px"],div[style*="grid-template-columns: 260px"]{grid-template-columns:minmax(0,1fr) !important}
    div[style*="repeat(4, 1fr)"],div[style*="repeat(3, 1fr)"]{grid-template-columns:repeat(auto-fit,minmax(min(100%,150px),1fr)) !important}
    div[style*="minmax(190px"],div[style*="minmax(180px"],div[style*="minmax(150px"],div[style*="minmax(130px"]{grid-template-columns:repeat(auto-fit,minmax(min(100%,145px),1fr)) !important}
  }
  .om-cs-mfilter{display:none}
  @media (max-width:900px){
    .om-cs-side{display:none !important}
    .om-cs-mfilter{display:flex !important}
  }
  @media (max-width:560px){
    div[style*="padding: 26px"],div[style*="padding: 24px"],div[style*="padding: 22px"]{padding:16px !important}
    h1{font-size:clamp(24px,7vw,32px) !important}
  }
</style>
<link rel="stylesheet" href="./responsive.css" />

</helmet>


<div style="min-height: 100vh; display: flex; flex-direction: column;">

  <dc-import name="SiteHeader" active="cases" style="position: sticky; top: 0; z-index: 50;" hint-size="100%,114px"></dc-import>
  <div style="display: none;">
    <div style="background: #15181D; color: #fff;">
      <div style="max-width: 1240px; margin-inline: auto; padding: 8px clamp(14px,3vw,24px); min-height: 42px; display: flex; align-items: center; flex-wrap: wrap; gap: 16px;">
        <a href="tel:02191002233" style="display: flex; align-items: center; gap: 8px; color: #fff; font-size: 12.5px; font-weight: 700;"><span style="color: #FF7A45;">✆</span>۰۲۱-۹۱۰۰۲۲۳۳</a>
        <span style="font-size: 12px; color: rgba(255,255,255,.45);">سامانه کمک به نیازمندان</span>
        <div style="margin-inline-start: auto; display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
          <a href="#login" style="height: 32px; padding: 0 13px; border-radius: 10px; border: 1px solid rgba(255,255,255,.2); display: flex; align-items: center; gap: 7px; color: #fff; font-size: 12px; font-weight: 700; white-space: nowrap;">☷ ورود / عضویت</a>
          <span onClick="openModal" style="height: 32px; padding: 0 13px; border-radius: 10px; background: #F4511E; color: #fff; font-size: 12px; font-weight: 800; display: flex; align-items: center; gap: 6px; cursor: pointer; white-space: nowrap;">⚑ کمک فوری</span>
        </div>
      </div>
    </div>
    <div style="max-width: 1240px; margin-inline: auto; padding: 10px clamp(14px,3vw,24px); min-height: 68px; display: flex; align-items: center; flex-wrap: wrap; gap: 12px;">
      <a href="سایت دست یاری.dc.html" style="display: flex; align-items: center; gap: 12px;">
        <img src="assets/logo-t.png" alt="دست یاری" style="height: clamp(52px,7vw,76px); width: auto; object-fit: contain; display: block;" />
      </a>
      <nav style="display: flex; gap: 2px; flex-wrap: wrap; margin-inline-start: 12px;">
        <span style="display: flex; align-items: center; gap: 6px; padding: 10px 13px; border-radius: 11px; font-size: 13.5px; font-weight: 700; white-space: nowrap; background: #FEF1EC; color: #D8420F;">پرونده‌ها</span>
        <a href="سایت دست یاری.dc.html#donate" style="display: flex; align-items: center; padding: 10px 13px; border-radius: 11px; font-size: 13.5px; font-weight: 700; white-space: nowrap; color: #4E555E;">کمک کردن</a>
        <a href="سایت دست یاری.dc.html#reports" style="display: flex; align-items: center; padding: 10px 13px; border-radius: 11px; font-size: 13.5px; font-weight: 700; white-space: nowrap; color: #4E555E;">شفافیت</a>
        <a href="سایت دست یاری.dc.html#news" style="display: flex; align-items: center; padding: 10px 13px; border-radius: 11px; font-size: 13.5px; font-weight: 700; white-space: nowrap; color: #4E555E;">درباره ما</a>
      </nav>
      <div style="margin-inline-start: auto; display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
        <a href="#request" style="height: 44px; padding: 0 15px; border: 1.5px solid #E3E6EA; border-radius: 13px; display: flex; align-items: center; font-size: 13.5px; font-weight: 700; color: #23262B; white-space: nowrap;" style-hover="background:#F5F6F8">ثبت درخواست کمک</a>
        <span onClick="openModal" style="height: 44px; padding: 0 20px; border-radius: 13px; display: flex; align-items: center; gap: 8px; background: #F4511E; color: #fff; font-size: 14px; font-weight: 800; white-space: nowrap; cursor: pointer; box-shadow: 0 10px 22px -12px rgba(244,81,30,.9);">♥ کمک می‌کنم</span>
      </div>
    </div>
  </div>

  <section style="background: #15181D; color: #fff;">
    <div style="max-width: 1240px; margin-inline: auto; padding: clamp(28px,4.5vw,46px) clamp(14px,3vw,24px); display: flex; flex-direction: column; gap: 18px;">
      <div style="display: flex; gap: 8px; align-items: center; font-size: 12.5px; color: rgba(255,255,255,.5); flex-wrap: wrap;">
        <a href="سایت دست یاری.dc.html" style="color: rgba(255,255,255,.5);">خانه</a><span>/</span><span style="color: #fff;">پرونده‌ها</span>
      </div>
      <div style="display: flex; gap: 22px; flex-wrap: wrap; align-items: flex-end;">
        <div style="display: flex; flex-direction: column; gap: 10px; flex: 1 1 320px;">
          <h1 style="margin: 0; font-size: clamp(26px,4vw,40px); font-weight: 800; letter-spacing: -.9px;">پرونده‌های در انتظار کمک</h1>
          <p style="margin: 0; font-size: 14.5px; color: rgba(255,255,255,.6); line-height: 2.1; max-width: 620px; text-wrap: pretty;">همه پرونده‌ها بازدید میدانی و بررسی مدارک شده‌اند. مبلغ، مهلت و مانده هر پرونده لحظه‌ای به‌روز می‌شود.</p>
        </div>
        <div style="display: flex; gap: 12px; flex-wrap: wrap;">
          <div class="sc-for" list="heroStats" as="s" hint-placeholder-count="3" data-sc="for">
            <div style="background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.12); border-radius: 16px; padding: 14px 18px; display: flex; flex-direction: column; gap: 4px; min-width: 120px;">
              <span style="">s.num</span>
              <span style="font-size: 11.5px; color: rgba(255,255,255,.55);">s.label</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <div style="max-width: 1240px; margin-inline: auto; width: 100%; padding: clamp(20px,3vw,30px) clamp(14px,3vw,24px) clamp(40px,6vw,70px); display: flex; gap: clamp(18px,2.6vw,26px); align-items: flex-start; flex-wrap: wrap;">

    <aside class="om-cs-side" style="flex: 1 1 250px; max-width: 290px; min-width: 0; display: flex; flex-direction: column; gap: 16px; position: sticky; top: 128px;">
      <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 20px; padding: 20px; display: flex; flex-direction: column; gap: 18px;">
        <div style="display: flex; align-items: center; gap: 10px;">
          <span style="font-size: 15px; font-weight: 800;">فیلترها</span>
          <button onClick="resetFilters" style="margin-inline-start: auto; border: 0; background: transparent; color: #D8420F; font-size: 12.5px; font-weight: 700; cursor: pointer;">پاک کردن</button>
        </div>

        <div style="display: flex; flex-direction: column; gap: 9px;">
          <span style="font-size: 12.5px; font-weight: 800; color: #5A6169;">جست‌وجو</span>
          <div style="display: flex; align-items: center; gap: 8px; height: 44px; background: #F5F6F8; border: 1px solid #EDEEF1; border-radius: 12px; padding: 0 12px;">
            <span style="color: #A9AEB6; font-size: 14px;">⌕</span>
            <input type="text" value="query" onInput="onQuery" placeholder="عنوان، کد یا شهر…" style="border: 0; background: transparent; flex: 1; min-width: 0; font-size: 13px; color: #191C21; outline: none;" />
          </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 9px;">
          <span style="font-size: 12.5px; font-weight: 800; color: #5A6169;">نوع نیاز</span>
          <div style="display: flex; flex-direction: column; gap: 6px;">
            <div class="sc-for" list="typeOptions" as="t" hint-placeholder-count="7" data-sc="for">
              <div onClick="t.onClick" style="">
                <span>t.label</span>
                <span style="">t.count</span>
              </div>
            </div>
          </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 9px;">
          <span style="font-size: 12.5px; font-weight: 800; color: #5A6169;">فوریت</span>
          <div style="display: flex; gap: 7px; flex-wrap: wrap;">
            <div class="sc-for" list="urgencyOptions" as="u" hint-placeholder-count="4" data-sc="for">
              <span onClick="u.onClick" style="">u.label</span>
            </div>
          </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 9px;">
          <span style="font-size: 12.5px; font-weight: 800; color: #5A6169;">شهر</span>
          <select onChange="onCity" value="city" style="height: 44px; border: 1px solid #E3E6EA; border-radius: 12px; background: #fff; padding: 0 12px; font-size: 13px; color: #191C21;">
            <div class="sc-for" list="cityOptions" as="c" hint-placeholder-count="6" data-sc="for">
              <option value="c">c</option>
            </div>
          </select>
        </div>

        <div style="display: flex; flex-direction: column; gap: 9px;">
          <span style="font-size: 12.5px; font-weight: 800; color: #5A6169;">حداکثر مبلغ مانده</span>
          <input type="range" min="20" max="600" step="20" value="maxLeft" onInput="onMaxLeft" style="width: 100%; accent-color: #F4511E;" />
          <span style="font-size: 12px; color: #9AA0A8;">تا maxLeftLabel میلیون تومان</span>
        </div>
      </div>

      <div style="background: #FEF1EC; border: 1px solid #FBD8C9; border-radius: 20px; padding: 18px; display: flex; flex-direction: column; gap: 10px;">
        <span style="font-size: 14px; font-weight: 800; color: #B93A0C;">نمی‌دانی کدام را انتخاب کنی؟</span>
        <p style="margin: 0; font-size: 12.5px; color: #8A4726; line-height: 2;">بگذار سامانه فوری‌ترین پرونده‌ای را که به مهلتش نزدیک است به تو پیشنهاد دهد.</p>
        <button onClick="wizOpen" style="height: 44px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13.5px; font-weight: 800; cursor: pointer;">راهنمای انتخاب پرونده</button>
      </div>
    </aside>

    <main style="flex: 999 1 520px; min-width: 0; display: flex; flex-direction: column; gap: 18px;">

      <div class="om-cs-mfilter" style="flex-direction: column; gap: 10px;">
        <div style="display: flex; gap: 8px;">
          <div onClick="toggleFilters" style="flex: 1 1 auto; display: flex; align-items: center; gap: 9px; background: #fff; border: 1px solid #EAECEF; border-radius: 15px; padding: 0 14px; height: 52px; cursor: pointer; min-width: 0;">
            <span style="font-size: 15px; color: #D8420F;">⚙</span>
            <span style="font-size: 14px; font-weight: 800; white-space: nowrap;">فیلترها</span>
            <div class="sc-if" value="hasChips" hint-placeholder-val="false" data-sc="if">
              <span style="font-size: 11.5px; font-weight: 800; background: #FEF1EC; color: #D8420F; padding: 3px 9px; border-radius: 20px;">activeCount</span>
            </div>
            <span style="margin-inline-start: auto; font-size: 13px; color: #9AA0A8;">filterCaret</span>
          </div>
          <div onClick="wizOpen" style="flex: 0 0 52px; width: 52px; height: 52px; border-radius: 15px; background: #FEF1EC; border: 1px solid #FBD8C9; color: #D8420F; display: flex; align-items: center; justify-content: center; font-size: 17px; cursor: pointer;">✦</div>
        </div>
        <div class="sc-if" value="filtersOpen" hint-placeholder-val="false" data-sc="if">
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 16px; display: flex; flex-direction: column; gap: 16px;">
            <div style="display: flex; align-items: center; gap: 8px; height: 46px; background: #F5F6F8; border: 1px solid #EDEEF1; border-radius: 12px; padding: 0 12px;">
              <span style="color: #A9AEB6; font-size: 14px;">⌕</span>
              <input type="text" value="query" onInput="onQuery" placeholder="عنوان، کد یا شهر…" style="border: 0; background: transparent; flex: 1; min-width: 0; font-size: 13.5px; color: #191C21; outline: none;" />
            </div>
            <div style="display: flex; flex-direction: column; gap: 9px;">
              <span style="font-size: 12.5px; font-weight: 800; color: #5A6169;">نوع نیاز</span>
              <div style="display: flex; gap: 7px; flex-wrap: wrap;">
                <div class="sc-for" list="typeChips" as="t" hint-placeholder-count="7" data-sc="for">
                  <span onClick="t.onClick" style="">t.label</span>
                </div>
              </div>
            </div>
            <div style="display: flex; flex-direction: column; gap: 9px;">
              <span style="font-size: 12.5px; font-weight: 800; color: #5A6169;">فوریت</span>
              <div style="display: flex; gap: 7px; flex-wrap: wrap;">
                <div class="sc-for" list="urgencyOptions" as="u" hint-placeholder-count="4" data-sc="for">
                  <span onClick="u.onClick" style="">u.label</span>
                </div>
              </div>
            </div>
            <div style="display: flex; flex-direction: column; gap: 9px;">
              <span style="font-size: 12.5px; font-weight: 800; color: #5A6169;">شهر</span>
              <select onChange="onCity" value="city" style="height: 46px; border: 1px solid #E3E6EA; border-radius: 12px; background: #fff; padding: 0 12px; font-size: 13.5px; color: #191C21; width: 100%;">
                <div class="sc-for" list="cityOptions" as="c" hint-placeholder-count="6" data-sc="for">
                  <option value="c">c</option>
                </div>
              </select>
            </div>
            <div style="display: flex; flex-direction: column; gap: 8px;">
              <span style="font-size: 12.5px; font-weight: 800; color: #5A6169;">حداکثر مبلغ مانده</span>
              <input type="range" min="20" max="600" step="20" value="maxLeft" onInput="onMaxLeft" style="width: 100%; accent-color: #F4511E;" />
              <span style="font-size: 12px; color: #9AA0A8;">تا maxLeftLabel میلیون تومان</span>
            </div>
            <div style="display: flex; gap: 9px;">
              <span onClick="closeFilters" style="flex: 1; height: 48px; border-radius: 13px; background: #F4511E; color: #fff; font-size: 14px; font-weight: 800; display: flex; align-items: center; justify-content: center; cursor: pointer;">نمایش resultCount پرونده</span>
              <span onClick="resetFilters" style="height: 48px; padding: 0 16px; border: 1.5px solid #E3E6EA; border-radius: 13px; display: flex; align-items: center; font-size: 13px; font-weight: 700; color: #23262B; cursor: pointer; white-space: nowrap;">پاک کردن</span>
            </div>
          </div>
        </div>
      </div>

      <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 14px 18px; display: flex; align-items: center; gap: 14px; flex-wrap: wrap;">
        <span style="font-size: 13.5px; color: #5A6169;"><b style="color: #191C21;">resultCount</b> پرونده یافت شد</span>
        <div style="margin-inline-start: auto; display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
          <span style="font-size: 12.5px; color: #9AA0A8;">مرتب‌سازی</span>
          <select onChange="onSort" value="sort" style="height: 40px; border: 1px solid #E3E6EA; border-radius: 11px; background: #fff; padding: 0 12px; font-size: 13px;">
            <div class="sc-for" list="sortOptions" as="s" hint-placeholder-count="4" data-sc="for">
              <option value="s">s</option>
            </div>
          </select>
          <div style="display: flex; gap: 4px; background: #F5F6F8; border-radius: 11px; padding: 4px;">
            <span onClick="setGrid" style="">▦</span>
            <span onClick="setList" style="">☰</span>
          </div>
        </div>
      </div>

      <div class="sc-if" value="hasChips" hint-placeholder-val="false" data-sc="if">
        <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
          <span style="font-size: 12.5px; color: #9AA0A8;">فیلترهای فعال:</span>
          <div class="sc-for" list="activeChips" as="c" hint-placeholder-count="2" data-sc="for">
            <span onClick="c.onClick" style="display: flex; align-items: center; gap: 7px; height: 32px; padding: 0 12px; border-radius: 20px; background: #FEF1EC; color: #D8420F; font-size: 12.5px; font-weight: 700; cursor: pointer;">c.label ✕</span>
          </div>
        </div>
      </div>

      <div style="">
        <div class="sc-for" list="cases" as="c" hint-placeholder-count="6" data-sc="for">
          <div style="" style-hover="box-shadow:0 24px 46px -26px rgba(20,22,26,.32);transform:translateY(-3px)">
            <div style="">
              <span style="">c.urgency</span>
            </div>
            <div style="padding: 20px; display: flex; flex-direction: column; gap: 13px; flex: 1; min-width: 0;">
              <div style="display: flex; gap: 9px; align-items: center; flex-wrap: wrap;">
                <span style="font-size: 11.5px; font-weight: 800; background: #F5F6F8; color: #5A6169; padding: 4px 10px; border-radius: 20px;">c.type</span>
                <span style="font-size: 11.5px; color: #9AA0A8;">c.code — c.city</span>
              </div>
              <span style="font-size: 16.5px; font-weight: 800; line-height: 1.65; letter-spacing: -.3px;">c.title</span>
              <p style="margin: 0; font-size: 13px; color: #5A6169; line-height: 2.05; text-wrap: pretty;">c.story</p>
              <div style="display: flex; flex-direction: column; gap: 8px; margin-top: auto; padding-top: 6px;">
                <div style="height: 8px; background: #F2F3F5; border-radius: 6px; overflow: hidden;"><span style=""></span></div>
                <div style="display: flex; justify-content: space-between; font-size: 12px; color: #9AA0A8; flex-wrap: wrap; gap: 8px;">
                  <span><b style="color: #191C21; font-size: 13.5px;">c.raised</b> از c.goal</span>
                  <span>مانده c.left — c.deadline</span>
                </div>
              </div>
              <div style="display: flex; gap: 9px; flex-wrap: wrap;">
                <span onClick="c.onHelp" style="flex: 1; min-width: 130px; height: 46px; border-radius: 13px; background: #F4511E; color: #fff; font-size: 14px; font-weight: 800; display: flex; align-items: center; justify-content: center; cursor: pointer; white-space: nowrap;">کمک به این پرونده</span>
                <span onClick="c.onOpen" style="height: 46px; padding: 0 15px; border: 1.5px solid #E3E6EA; border-radius: 13px; background: #fff; color: #23262B; font-size: 13px; font-weight: 700; display: flex; align-items: center; cursor: pointer; white-space: nowrap;">جزئیات</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="sc-if" value="empty" hint-placeholder-val="false" data-sc="if">
        <div style="background: #fff; border: 1px dashed #DDE0E4; border-radius: 20px; padding: 48px 24px; display: flex; flex-direction: column; gap: 12px; align-items: center; text-align: center;">
          <span style="font-size: 26px; color: #C9CDD3;">⌕</span>
          <span style="font-size: 16px; font-weight: 800;">پرونده‌ای با این فیلترها پیدا نشد</span>
          <p style="margin: 0; font-size: 13px; color: #6B7280; line-height: 2; max-width: 380px;">می‌توانی فیلترها را پاک کنی یا سقف مبلغ را بالاتر ببری.</p>
          <button onClick="resetFilters" style="height: 46px; padding: 0 20px; border: 0; border-radius: 13px; background: #F4511E; color: #fff; font-size: 14px; font-weight: 800; cursor: pointer;">پاک کردن فیلترها</button>
        </div>
      </div>

      <div class="sc-if" value="hasPages" hint-placeholder-val="true" data-sc="if">
        <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap; justify-content: center; padding-top: 8px;">
          <button onClick="prevPage" style="">→ قبلی</button>
          <div style="display: flex; gap: 6px; flex-wrap: wrap;">
            <div class="sc-for" list="pageBtns" as="p" hint-placeholder-count="4" data-sc="for">
              <span onClick="p.onClick" style="">p.label</span>
            </div>
          </div>
          <button onClick="nextPage" style="">بعدی ←</button>
          <span style="font-size: 12.5px; color: #9AA0A8; width: 100%; text-align: center;">صفحه pageLabel</span>
        </div>
      </div>
    </main>
  </div>

  <div class="sc-if" value="detailOpen" hint-placeholder-val="false" data-sc="if">
    <div style="position: fixed; inset: 0; z-index: 90; display: flex; align-items: center; justify-content: center; padding: clamp(10px,3vw,24px);">
      <div onClick="closeDetail" style="position: absolute; inset: 0; background: rgba(15,17,20,.62);"></div>
      <div style="position: relative; width: min(680px,100%); max-height: 100%; overflow-y: auto; background: #fff; border-radius: 24px; box-shadow: 0 40px 80px -30px rgba(0,0,0,.6); display: flex; flex-direction: column;">
        <div style=""></div>
        <div onClick="closeDetail" style="position: absolute; top: 16px; left: 16px; width: 38px; height: 38px; border-radius: 12px; background: rgba(15,17,20,.55); color: #fff; display: flex; align-items: center; justify-content: center; cursor: pointer;">✕</div>
        <div style="padding: 24px; display: flex; flex-direction: column; gap: 16px;">
          <div style="display: flex; gap: 9px; align-items: center; flex-wrap: wrap;">
            <span style="">detail.urgency</span>
            <span style="font-size: 11.5px; font-weight: 800; background: #F5F6F8; color: #5A6169; padding: 5px 11px; border-radius: 20px;">detail.type</span>
            <span style="font-size: 12px; color: #9AA0A8;">detail.code — detail.city</span>
          </div>
          <span style="font-size: 21px; font-weight: 800; line-height: 1.6; letter-spacing: -.5px;">detail.title</span>
          <p style="margin: 0; font-size: 14px; color: #5A6169; line-height: 2.2; text-wrap: pretty;">detail.story</p>
          <div style="display: flex; flex-direction: column; gap: 9px; background: #FAFAFB; border: 1px solid #EFF0F2; border-radius: 16px; padding: 16px;">
            <div style="height: 9px; background: #EDEEF1; border-radius: 6px; overflow: hidden;"><span style=""></span></div>
            <div style="display: flex; justify-content: space-between; font-size: 12.5px; color: #9AA0A8; flex-wrap: wrap; gap: 10px;">
              <span>جمع‌آوری‌شده <b style="color: #191C21;">detail.raised</b></span>
              <span>مانده <b style="color: #D8420F;">detail.left</b></span>
              <span>هدف detail.goal</span>
            </div>
          </div>
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,140px),1fr)); gap: 12px;">
            <div class="sc-for" list="detail.facts" as="f" hint-placeholder-count="4" data-sc="for">
              <div style="border: 1px solid #EAECEF; border-radius: 14px; padding: 13px; display: flex; flex-direction: column; gap: 4px;">
                <span style="font-size: 11.5px; color: #9AA0A8;">f.label</span>
                <span style="font-size: 14px; font-weight: 800;">f.value</span>
              </div>
            </div>
          </div>
          <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <span onClick="openModal" style="flex: 1 1 200px; height: 52px; border-radius: 14px; background: #F4511E; color: #fff; font-size: 15px; font-weight: 800; display: flex; align-items: center; justify-content: center; cursor: pointer;">کمک به این پرونده</span>
            <span onClick="closeDetail" style="height: 52px; padding: 0 20px; border: 1.5px solid #E3E6EA; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 14px; font-weight: 700; color: #23262B; cursor: pointer;">بستن</span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="sc-if" value="wizardOpen" hint-placeholder-val="false" data-sc="if">
    <div style="position: fixed; inset: 0; z-index: 96; display: flex; align-items: center; justify-content: center; padding: clamp(10px,3vw,24px);">
      <div onClick="wizClose" style="position: absolute; inset: 0; background: rgba(15,17,20,.66);"></div>
      <div style="position: relative; width: min(620px,100%); max-height: 100%; overflow-y: auto; background: #fff; border-radius: 24px; box-shadow: 0 40px 80px -30px rgba(0,0,0,.6); display: flex; flex-direction: column;">
        <div style="padding: 20px 24px; border-bottom: 1px solid #EFF0F2; display: flex; align-items: center; gap: 14px; position: sticky; top: 0; background: #fff; z-index: 2;">
          <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
            <span style="font-size: 11.5px; font-weight: 800; color: #D8420F;">گام wizStepLabel</span>
            <span style="font-size: 19px; font-weight: 800; letter-spacing: -.4px;">wizTitle</span>
          </div>
          <div onClick="wizClose" style="margin-inline-start: auto; width: 36px; height: 36px; border: 1px solid #EDEEF1; border-radius: 11px; display: flex; align-items: center; justify-content: center; color: #8A9099; cursor: pointer;">✕</div>
        </div>

        <div style="padding: 6px 24px 0; display: flex; gap: 6px;">
          <div class="sc-for" list="wizBars" as="b" hint-placeholder-count="3" data-sc="for">
            <span style=""></span>
          </div>
        </div>

        <div style="padding: 22px 24px 26px; display: flex; flex-direction: column; gap: 18px;">

          <div class="sc-if" value="wizIs1" hint-placeholder-val="true" data-sc="if">
            <div style="display: flex; flex-direction: column; gap: 12px;">
              <p style="margin: 0; font-size: 13.5px; color: #5A6169; line-height: 2.1; text-wrap: pretty;">نوع همراهی‌ات را انتخاب کن تا پرونده‌هایی را نشانت بدهیم که با توان تو بسته می‌شوند.</p>
              <div class="sc-for" list="wizModes" as="m" hint-placeholder-count="2" data-sc="for">
                <div onClick="m.onClick" style="">
                  <span style="">m.icon</span>
                  <div style="display: flex; flex-direction: column; gap: 5px; min-width: 0;">
                    <span style="font-size: 15.5px; font-weight: 800;">m.title</span>
                    <span style="font-size: 12.5px; color: #6B7280; line-height: 1.9;">m.note</span>
                  </div>
                  <span style=""></span>
                </div>
              </div>
            </div>
          </div>

          <div class="sc-if" value="wizIs2" hint-placeholder-val="false" data-sc="if">
            <div style="display: flex; flex-direction: column; gap: 16px;">
              <p style="margin: 0; font-size: 13.5px; color: #5A6169; line-height: 2.1;">wizAmountHint</p>
              <div style="display: grid; grid-template-columns: repeat(4,1fr); gap: 8px;">
                <div class="sc-for" list="wizRanges" as="r" hint-placeholder-count="4" data-sc="for">
                  <div onClick="r.onClick" style="">
                    <span style=""></span>
                    <span style="font-size: 12.5px; font-weight: 800; line-height: 1.5;">r.label</span>
                    <span style="font-size: 10.5px; color: #8A9099; line-height: 1.6;">r.note</span>
                  </div>
                </div>
              </div>
              <div style="display: flex; flex-direction: column; gap: 10px; background: #FAFAFB; border: 1px solid #EFF0F2; border-radius: 16px; padding: 16px;">
                <span style="font-size: 12.5px; font-weight: 800; color: #5A6169;">مبلغ دقیق در این بازه</span>
                <input type="range" min="wizMin" max="wizMax" step="100000" value="wizAmount" onInput="wizOnRange" style="width: 100%; accent-color: #F4511E;" />
                <div style="display: flex; justify-content: space-between; font-size: 11.5px; color: #9AA0A8;">
                  <span>wizMinLabel</span>
                  <span>wizMaxLabel</span>
                </div>
                <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                  <input type="text" value="wizAmountText" onInput="wizOnText" style="flex: 1 1 180px; height: 50px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 14px; font-size: 16px; font-weight: 800; outline: none;" />
                  <span style="font-size: 13px; color: #9AA0A8;">wizUnit</span>
                </div>
              </div>
              <div style="display: flex; flex-direction: column; gap: 9px;">
                <span style="font-size: 12.5px; font-weight: 800; color: #5A6169;">موضوعی که برایت مهم‌تر است</span>
                <div style="display: flex; gap: 7px; flex-wrap: wrap;">
                  <div class="sc-for" list="wizTopics" as="t" hint-placeholder-count="5" data-sc="for">
                    <span onClick="t.onClick" style="">t.label</span>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="sc-if" value="wizIs3" hint-placeholder-val="false" data-sc="if">
            <div style="display: flex; flex-direction: column; gap: 14px;">
              <div style="background: #EAF7F1; border: 1px solid #C9E9DA; border-radius: 16px; padding: 14px 16px; display: flex; flex-direction: column; gap: 5px;">
                <span style="font-size: 13.5px; font-weight: 800; color: #12805A;">wizSummary</span>
                <span style="font-size: 12.5px; color: #3F6B57; line-height: 1.9;">wizSummaryNote</span>
              </div>
              <div class="sc-for" list="wizPicks" as="p" hint-placeholder-count="3" data-sc="for">
                <div style="border: 1px solid #EAECEF; border-radius: 18px; padding: 14px; display: flex; gap: 13px; align-items: center; flex-wrap: wrap;">
                  <div style=""></div>
                  <div style="display: flex; flex-direction: column; gap: 6px; flex: 1 1 200px; min-width: 0;">
                    <span style="font-size: 14.5px; font-weight: 800; line-height: 1.6;">p.title</span>
                    <span style="font-size: 11.5px; color: #9AA0A8;">p.code — p.city — مانده p.left</span>
                    <span style="font-size: 12px; color: #12805A; font-weight: 700;">p.fit</span>
                  </div>
                  <span onClick="p.onPick" style="height: 44px; padding: 0 16px; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13.5px; font-weight: 800; display: flex; align-items: center; cursor: pointer; white-space: nowrap;">انتخاب</span>
                </div>
              </div>
            </div>
          </div>

          <div style="display: flex; gap: 10px; flex-wrap: wrap; padding-top: 4px;">
            <span onClick="wizNext" style="">wizNextLabel</span>
            <span onClick="wizBack" style="">بازگشت</span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="sc-if" value="modalOpen" hint-placeholder-val="false" data-sc="if">
    <div style="position: fixed; inset: 0; z-index: 95; display: flex; align-items: center; justify-content: center; padding: clamp(10px,3vw,24px);">
      <div onClick="closeModal" style="position: absolute; inset: 0; background: rgba(15,17,20,.62);"></div>
      <div style="position: relative; width: min(500px,100%); max-height: 100%; overflow-y: auto; background: #fff; border-radius: 24px; box-shadow: 0 40px 80px -30px rgba(0,0,0,.6); display: flex; flex-direction: column;">
        <div style="padding: 20px 24px; border-bottom: 1px solid #EFF0F2; display: flex; align-items: center; gap: 14px;">
          <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
            <span style="font-size: 11.5px; font-weight: 800; color: #D8420F;">کمک به نیازمندان</span>
            <span style="font-size: 19px; font-weight: 800; letter-spacing: -.4px;">ثبت کمک</span>
          </div>
          <div onClick="closeModal" style="margin-inline-start: auto; width: 36px; height: 36px; border: 1px solid #EDEEF1; border-radius: 11px; display: flex; align-items: center; justify-content: center; color: #8A9099; cursor: pointer;">✕</div>
        </div>
        <div style="padding: 22px 24px 26px; display: flex; flex-direction: column; gap: 16px;">
          <div style="">
            <div style=""></div>
            <div style="display: flex; flex-direction: column; gap: 5px; min-width: 0;">
              <span style="font-size: 14.5px; font-weight: 800; line-height: 1.6;">modalCase.title</span>
              <span style="font-size: 11.5px; color: #9AA0A8;">modalCase.code — مانده modalCase.left</span>
            </div>
          </div>
          <div style="display: flex; flex-direction: column; gap: 9px;">
            <span style="font-size: 12.5px; font-weight: 800; color: #5A6169;">مبلغ کمک (تومان)</span>
            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
              <div class="sc-for" list="amounts" as="a" hint-placeholder-count="4" data-sc="for">
                <span onClick="a.onClick" style="">a.label</span>
              </div>
            </div>
            <input type="text" value="amount" onInput="onAmount" style="height: 52px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 14px; font-size: 16px; font-weight: 800; color: #191C21; outline: none;" />
          </div>
          <div style="display: flex; flex-direction: column; gap: 9px;">
            <span style="font-size: 12.5px; font-weight: 800; color: #5A6169;">نام (اختیاری)</span>
            <input type="text" placeholder="ناشناس می‌مانم" style="height: 48px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 14px; font-size: 14px; outline: none;" />
          </div>
          <button style="">payLabel</button>
          <span style="font-size: 12px; color: #3F6B57; line-height: 1.9; background: #EAF7F1; border-radius: 12px; padding: 11px 13px;">رسید پرداخت بلافاصله صادر و در پنل خیرین قابل پیگیری است.</span>
        </div>
      </div>
    </div>
  </div>

  <div style="margin-top: auto;"><dc-import name="SiteFooter" hint-size="100%,300px"></dc-import></div>
  <div style="display: none;">
    <div style="max-width: 1240px; margin-inline: auto; padding: 26px clamp(14px,3vw,24px); display: flex; gap: 16px; flex-wrap: wrap; align-items: center; font-size: 12.5px; color: rgba(255,255,255,.45);">
      <span>© ۱۴۰۵ موسسه خیریه دست یاری — همه حقوق محفوظ است.</span>
      <div style="margin-inline-start: auto; display: flex; gap: 16px; flex-wrap: wrap;">
        <a href="قوانین و حریم خصوصی.dc.html" style="color: rgba(255,255,255,.55);">قوانین و حریم خصوصی</a>
        <a href="سایت دست یاری.dc.html#reports" style="color: rgba(255,255,255,.55);">گزارش مالی</a>
      </div>
    </div>
  </div>
</div>
</div>