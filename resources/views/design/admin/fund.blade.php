<div class="dy-design-root">
<div style="display: grid; grid-template-columns: 262px minmax(0,1fr); min-height: 100vh;">
    @include('design.admin.sidebar')
    <main style="display: flex; flex-direction: column; min-width: 0;">
      <header style="min-height: 74px; background: #fff; border-bottom: 1px solid #EAECEF; display: flex; align-items: center; flex-wrap: wrap; gap: 16px; padding: 12px 26px; position: sticky; top: 0; z-index: 5;">
        <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
          <span style="font-size: 18px; font-weight: 800; letter-spacing: -.4px;">صندوق هزینه‌های جاری مجمع</span>
          <span style="font-size: 12.5px; color: #8A9099;">حساب مستقل از کمک‌های پرونده‌ای — هر برداشت باید مستند ثبت شود</span>
        </div>
        <div style="margin-inline-start: auto; display: flex; gap: 10px; flex-wrap: wrap;">
          <button onClick="fiOpen" style="height: 44px; padding: 0 16px; border: 1.5px solid #DFF0E7; border-radius: 12px; background: #F7FBF9; color: #12805A; font-size: 13.5px; font-weight: 800; cursor: pointer; white-space: nowrap; font-family: inherit;" style-hover="background:#EDF7F2">+ ثبت ورودی دستی</button>
          <button onClick="fdOpenWithdraw" style="height: 44px; padding: 0 16px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13.5px; font-weight: 800; cursor: pointer; white-space: nowrap; font-family: inherit;" style-hover="background:#DE4514">ثبت برداشت جدید</button>
        </div>
      </header>

      <div style="padding: 22px 26px 40px; display: flex; flex-direction: column; gap: 16px;">
        <div style="background: #15181D; color: #fff; border-radius: 20px; padding: clamp(20px,3vw,28px); display: flex; gap: 20px; flex-wrap: wrap; align-items: center;">
          <div style="display: flex; flex-direction: column; gap: 7px; min-width: 0;">
            <span style="font-size: 12.5px; color: rgba(255,255,255,.55);">موجودی صندوق</span>
            <span style="font-size: clamp(26px,4vw,38px); font-weight: 800; letter-spacing: -1px;">fdBalance</span>
            <span style="font-size: 11.5px; color: rgba(255,255,255,.5);">fdBalanceNote</span>
          </div>
          <div style="margin-inline-start: auto; display: flex; gap: 10px; align-items: flex-start; background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.13); border-radius: 16px; padding: 14px 16px; max-width: 420px;">
            <span style="color: #4ED08A; font-weight: 800;">✓</span>
            <span style="font-size: 12.5px; color: rgba(255,255,255,.72); line-height: 2;">این صندوق فقط از حامیان اداری، وقف اختصاصی و کمک داوطلبانه خیرین پر می‌شود. امکان انتقال از حساب کمک‌های پرونده‌ای در سامانه وجود ندارد.</span>
          </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,180px),1fr)); gap: 12px;">
          <div class="sc-for" list="fdCards" as="c" hint-placeholder-count="4" data-sc="for">
            <div style="">
              <span style="font-size: 11.5px; color: #8A9099;">c.label</span>
              <span style="">c.value</span>
              <span style="font-size: 11.5px; color: #9AA0A8;">c.note</span>
            </div>
          </div>
        </div>

        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
          <div class="sc-for" list="fdFilters" as="f" hint-placeholder-count="3" data-sc="for">
            <button onClick="f.onClick" style="">f.label</button>
          </div>
        </div>

        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
          <div style="padding: 16px 18px; border-bottom: 1px solid #F0F1F3; display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
            <span style="font-size: 15px; font-weight: 800;">گردش صندوق</span>
            <span style="margin-inline-start: auto; font-size: 12px; color: #9AA0A8;">هر ردیف با مستند و نام ثبت‌کننده</span>
          </div>
          <div class="sc-for" list="fdRows" as="r" hint-placeholder-count="8" data-sc="for">
            <div style="">
              <div style="display: flex; flex-direction: column; gap: 5px; min-width: 0; flex: 1 1 260px;">
                <div style="display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
                  <span style="">r.tagLabel</span>
                  <span style="font-size: 11.5px; color: #9AA0A8;">r.cat — r.date</span>
                </div>
                <span style="font-size: 14px; font-weight: 800; line-height: 1.8;">r.title</span>
                <span style="font-size: 12px; color: #6B7280; line-height: 2;">r.note</span>
                <span style="font-size: 11.5px; color: #9AA0A8;">مستند: r.doc — ثبت‌کننده: r.by</span>
              </div>
              <span style="">r.amount</span>
            </div>
          </div>
        </div>

        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 12px;">
          <span style="font-size: 15px; font-weight: 800;">قواعد برداشت از صندوق</span>
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,240px),1fr)); gap: 12px;">
            <div class="sc-for" list="fdRules" as="r" hint-placeholder-count="4" data-sc="for">
              <div style="display: flex; gap: 11px; align-items: flex-start; background: #FAFAFB; border: 1px solid #EFF0F2; border-radius: 15px; padding: 14px 15px;">
                <span style="color: #D8420F; font-weight: 800;">◆</span>
                <span style="font-size: 12.5px; color: #4B5158; line-height: 2.1;">r</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>

  
    <div style="position: fixed; inset: 0; z-index: 90; display: flex; align-items: center; justify-content: center; padding: 20px;">
      <div onClick="fdCloseWithdraw" style="position: absolute; inset: 0; background: rgba(15,17,20,.62);"></div>
      <div style="position: relative; width: min(560px,100%); max-height: 100%; overflow-y: auto; background: #fff; border-radius: 22px; box-shadow: 0 40px 80px -30px rgba(0,0,0,.6);">
        <div style="padding: 18px 22px; border-bottom: 1px solid #EFF0F2; display: flex; align-items: center; gap: 12px; position: sticky; top: 0; background: #fff; z-index: 2;">
          <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
            <span style="font-size: 11.5px; font-weight: 800; color: #D8420F;">موجودی فعلی: fdBalance</span>
            <span style="font-size: 17px; font-weight: 800; letter-spacing: -.4px;">ثبت برداشت از صندوق</span>
          </div>
          <div onClick="fdCloseWithdraw" style="margin-inline-start: auto; flex: 0 0 34px; width: 34px; height: 34px; border: 1px solid #EDEEF1; border-radius: 11px; display: flex; align-items: center; justify-content: center; color: #6B7280; cursor: pointer;">✕</div>
        </div>
        <div style="padding: 20px 22px 26px; display: flex; flex-direction: column; gap: 14px;">
          <div style="display: flex; flex-direction: column; gap: 7px;">
            <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">شرح هزینه (الزامی)</label>
            <input type="text" value="fdTitle" onChange="fdOnTitle" placeholder="مثلاً اجاره دفتر مرکزی — شهریور ۱۴۰۵" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13.5px; font-family: inherit;" />
          </div>
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,150px),1fr)); gap: 12px;">
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">ردیف هزینه</label>
              <select value="fdCat" onChange="fdOnCat" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 12px; font-size: 13.5px; background: #fff; font-family: inherit;">
                <div class="sc-for" list="fdCats" as="c" hint-placeholder-count="7" data-sc="for">
                  <option value="c">c</option>
                </div>
              </select>
            </div>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">مبلغ (تومان)</label>
              <input type="text" value="fdAmountValue" onChange="fdOnAmount" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 15px; font-weight: 800; font-family: inherit;" />
            </div>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">شماره فاکتور یا رسید (الزامی)</label>
              <input type="text" value="fdDoc" onChange="fdOnDoc" placeholder="مثلاً فاکتور ۱۴۰۵/۴۸۲" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13.5px; font-family: inherit;" />
            </div>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">تأییدکننده</label>
              <select style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 12px; font-size: 13.5px; background: #fff; font-family: inherit;">
                <option>زهرا رستمی — مدیرعامل</option>
                <option>دکتر رامین پاک‌نژاد — رئیس هیئت امنا</option>
                <option>امیر تهرانی‌فر — مدیر مالی</option>
              </select>
            </div>
          </div>
          <span style="">fdAfterNote</span>
          <div style="border: 1.5px dashed #DDE0E4; border-radius: 15px; padding: 16px; display: flex; flex-direction: column; gap: 6px; align-items: center; text-align: center; background: #FBFBFC;">
            <span style="font-size: 18px; color: #C9CDD3;">⇪</span>
            <span style="font-size: 12.5px; font-weight: 800;">پیوست تصویر فاکتور یا رسید بانکی</span>
            <span style="font-size: 11px; color: #9AA0A8;">الزامی برای برداشت بالای ۱۰ میلیون تومان — تا ۵ مگابایت</span>
          </div>
          <div style="display: flex; gap: 10px; align-items: flex-start; background: #F7FBF9; border: 1px solid #DFF0E7; border-radius: 14px; padding: 13px 15px;">
            <span style="color: #12805A; font-weight: 800;">✓</span>
            <span style="font-size: 12px; color: #3F6B57; line-height: 2;">این برداشت فقط از حساب صندوق هزینه‌های جاری انجام می‌شود. برداشت از کمک‌های پرونده‌ای در سامانه ممکن نیست و هیچ مسیری برای آن وجود ندارد.</span>
          </div>
          <label style="display: flex; gap: 10px; align-items: flex-start; background: #FFF6F2; border: 1px solid #F7CDBB; border-radius: 14px; padding: 13px 15px; cursor: pointer;">
            <input type="checkbox" checked="fdConfirm" onChange="fdToggleConfirm" style="margin-top: 5px;" />
            <span style="font-size: 12px; color: #8A3A1C; line-height: 2;">تأیید می‌کنم این هزینه واقعی، مستند و مربوط به اداره مجمع است و در گزارش شش‌ماهه و حسابرسی مستقل منتشر می‌شود.</span>
          </label>
          <button onClick="fdSubmit" style="">fdSubmitLabel</button>
        </div>
      </div>
    </div>
  

  
    <div style="position: fixed; inset: 0; z-index: 90; display: flex; align-items: center; justify-content: center; padding: 20px;">
      <div onClick="fiClose" style="position: absolute; inset: 0; background: rgba(15,17,20,.62);"></div>
      <div style="position: relative; width: min(600px,100%); max-height: 100%; overflow-y: auto; background: #fff; border-radius: 22px; box-shadow: 0 40px 80px -30px rgba(0,0,0,.6);">
        <div style="padding: 18px 22px; border-bottom: 1px solid #EFF0F2; display: flex; align-items: center; gap: 12px; position: sticky; top: 0; background: #fff; z-index: 2;">
          <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
            <span style="font-size: 11.5px; font-weight: 800; color: #12805A;">موجودی فعلی: fdBalance</span>
            <span style="font-size: 17px; font-weight: 800; letter-spacing: -.4px;">ثبت ورودی دستی به صندوق</span>
          </div>
          <div onClick="fiClose" style="margin-inline-start: auto; flex: 0 0 34px; width: 34px; height: 34px; border: 1px solid #EDEEF1; border-radius: 11px; display: flex; align-items: center; justify-content: center; color: #6B7280; cursor: pointer;">✕</div>
        </div>
        <div style="padding: 20px 22px 26px; display: flex; flex-direction: column; gap: 14px;">
          <div style="display: flex; flex-direction: column; gap: 7px;">
            <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">عنوان ورودی (الزامی)</label>
            <input type="text" value="fiTitle" onChange="fiOnTitle" placeholder="مثلاً کمک نقدی شرکت پارس‌آوند به هزینه‌های اداری" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13.5px; font-family: inherit;" style-focus="border-color:#12805A" />
          </div>
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,170px),1fr)); gap: 12px;">
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">منبع ورودی</label>
              <select value="fiSource" onChange="fiOnSource" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 12px; font-size: 13.5px; background: #fff; font-family: inherit;">
                <div class="sc-for" list="fiSources" as="s" hint-placeholder-count="6" data-sc="for">
                  <option value="s">s</option>
                </div>
              </select>
            </div>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">مبلغ (تومان)</label>
              <input type="text" value="fiAmountValue" onChange="fiOnAmount" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 15px; font-weight: 800; font-family: inherit;" style-focus="border-color:#12805A" />
            </div>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">تاریخ واریز (الزامی)</label>
              <input type="text" value="fiDate" onChange="fiOnDate" placeholder="مثلاً ۲۸ مرداد ۱۴۰۵" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13.5px; font-family: inherit;" style-focus="border-color:#12805A" />
              <div style="display: flex; gap: 7px; flex-wrap: wrap;">
                <div class="sc-for" list="fiDateChips" as="d" hint-placeholder-count="3" data-sc="for">
                  <span onClick="d.onClick" style="">d.label</span>
                </div>
              </div>
            </div>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">شماره پیگیری / رسید</label>
              <input type="text" value="fiRef" onChange="fiOnRef" placeholder="اختیاری — مثلاً ۹۸۲۳۴۵۶۷" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13.5px; font-family: inherit;" style-focus="border-color:#12805A" />
            </div>
          </div>
          <div style="display: flex; flex-direction: column; gap: 7px;">
            <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">توضیح (الزامی)</label>
            <textarea value="fiNote" onChange="fiOnNote" placeholder="بابت چه چیزی و از طرف چه کسی واریز شده، چه توافقی پشت آن است…" style="min-height: 88px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 12px 13px; font-size: 13.5px; font-family: inherit; line-height: 2; resize: vertical;" style-focus="border-color:#12805A"></textarea>
          </div>

          <div style="display: flex; flex-direction: column; gap: 10px;">
            <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">پیوست مستند</label>
            <label style="border: 1.5px dashed #DDE0E4; border-radius: 15px; padding: 16px; display: flex; flex-direction: column; gap: 6px; align-items: center; text-align: center; background: #FBFBFC; cursor: pointer;" style-hover="border-color:#12805A;background:#F7FBF9">
              <span style="font-size: 18px; color: #C9CDD3;">⇪</span>
              <span style="font-size: 12.5px; font-weight: 800;">فیش واریزی، نامه حامی یا قرارداد را انتخاب کنید</span>
              <span style="font-size: 11px; color: #9AA0A8;">PDF یا تصویر — تا ۵ مگابایت برای هر فایل</span>
              <input type="file" multiple="true" accept="image/*,application/pdf" onChange="fiOnFiles" style="display: none;" />
            </label>
            <div class="sc-for" list="fiFiles" as="f" hint-placeholder-count="0" data-sc="for">
              <div style="display: flex; align-items: center; gap: 10px; background: #F7FBF9; border: 1px solid #DFF0E7; border-radius: 12px; padding: 10px 13px;">
                <span style="color: #12805A; font-weight: 800;">▤</span>
                <span style="font-size: 12.5px; font-weight: 700; min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">f.name</span>
                <span style="font-size: 11px; color: #6B8F7E; white-space: nowrap;">f.size</span>
                <button onClick="f.onRemove" style="margin-inline-start: auto; flex: 0 0 30px; width: 30px; height: 30px; border-radius: 9px; border: 1px solid #DFF0E7; background: #fff; color: #12805A; font-size: 11px; font-weight: 800; cursor: pointer; font-family: inherit;">✕</button>
              </div>
            </div>
            <span style="">fiFilesNote</span>
          </div>

          <span style="font-size: 12px; font-weight: 700; line-height: 2; color: #12805A;">fiAfterNote</span>
          <div style="display: flex; gap: 10px; align-items: flex-start; background: #FFF8F0; border: 1px solid #F7E2CE; border-radius: 14px; padding: 13px 15px;">
            <span style="color: #B26A00; font-weight: 800;">◔</span>
            <span style="font-size: 12px; color: #8A6529; line-height: 2;">ورودی دستی فقط برای واریزهایی است که خارج از درگاه سامانه انجام شده‌اند. هر ردیف با نام ثبت‌کننده و مستند در گزارش شش‌ماهه منتشر می‌شود.</span>
          </div>
          <button onClick="fiSubmit" style="">fiSubmitLabel</button>
        </div>
      </div>
    </div>
</div>