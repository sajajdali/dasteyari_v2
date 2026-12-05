<div class="dy-design-root">
<div style="display: grid; grid-template-columns: 262px minmax(0,1fr); min-height: 100vh;">
    @include('design.admin.sidebar')
    <main style="display: flex; flex-direction: column; min-width: 0;">
      <header style="min-height: 74px; background: #fff; border-bottom: 1px solid #EAECEF; display: flex; align-items: center; flex-wrap: wrap; gap: 16px; padding: 12px 26px; position: sticky; top: 0; z-index: 5;">
        <div style="display: flex; flex-direction: column; gap: 2px;">
          <div style="font-size: 17px; font-weight: 800; letter-spacing: -.3px;">نیازمندان</div>
          <div style="font-size: 12px; color: #9AA0A8;">۱٫۲۴۰ پرونده — ۳۸۲ ماهانه، ۸۵۸ یک‌باره</div>
        </div>
        <div style="margin-inline-start: auto; display: flex; align-items: center; gap: 10px;">
          <button onClick="goQueue" style="height: 42px; padding: 0 15px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #5A6169; font-size: 13.5px; font-weight: 700; cursor: pointer;" style-hover="background:#F5F6F8">صف فعال‌سازی (۲۴)</button>
          <button onClick="goNew" style="height: 42px; padding: 0 16px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13.5px; font-weight: 700; cursor: pointer;" style-hover="background:#DE4514">+ ثبت نیازمند جدید</button>
        </div>
      </header>

      <div style="padding: 22px 26px 40px; display: flex; flex-direction: column; gap: 16px;">
        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px 20px; display: flex; flex-direction: column; gap: 15px;">
          <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
            <div style="flex: 1 1 320px; display: flex; align-items: center; gap: 10px; height: 48px; background: #FBFBFC; border: 1.5px solid #E7E9EC; border-radius: 14px; padding: 0 14px;">
              <span style="color: #A9AEB6; font-size: 15px;">⌕</span>
              <input type="text" value="q" onChange="onSearch" placeholder="نام، کد پرونده، کد ملی، شهر، نوع نیاز، معرف یا شماره تماس…" style="border: 0; background: transparent; flex: 1; font-size: 13.5px;" />
              <span style="font-size: 11.5px; color: #A9AEB6; white-space: nowrap;">Ctrl + K</span>
            </div>
            <button onClick="toggleAdv" style="height: 48px; padding: 0 16px; border: 1.5px solid #E7E9EC; border-radius: 14px; background: #fff; color: #23262B; font-size: 13px; font-weight: 700; cursor: pointer;" style-hover="background:#F5F6F8">جست‌وجوی پیشرفته ⌄</button>
          </div>

          <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
            <span style="font-size: 12px; color: #9AA0A8; font-weight: 700;">نوع نیاز:</span>
            <div class="sc-for" list="typeChips" as="c" hint-placeholder-count="6" data-sc="for">
              <div onClick="c.onClick" style="">c.label</div>
            </div>
          </div>
          <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
            <span style="font-size: 12px; color: #9AA0A8; font-weight: 700;">الگوی تامین:</span>
            <div class="sc-for" list="planChips" as="c" hint-placeholder-count="4" data-sc="for">
              <div onClick="c.onClick" style="">c.label</div>
            </div>
            <span style="font-size: 11.5px; color: #A9AEB6; margin-inline-start: 4px;">planSummary</span>
          </div>
          
            <div style="background: #FBFBFC; border: 1.5px solid #E7E9EC; border-radius: 16px; padding: 16px; display: flex; flex-direction: column; gap: 13px;">
              <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
                <span style="font-size: 12.5px; font-weight: 800; color: #4E555E;">انتخاب بازه زمانی (تاریخ ثبت درخواست)</span>
                
                  <span style="display: flex; align-items: center; gap: 8px; font-size: 11.5px; font-weight: 800; background: #FEF1EC; border: 1px solid #F7C3AE; color: #D8420F; padding: 5px 11px; border-radius: 20px;">rangeChipLabel<span onClick="dtClear" style="cursor: pointer; font-size: 12px;">✕</span></span>
                
              </div>
              <div style="display: flex; gap: 14px; flex-wrap: wrap; align-items: flex-end;">
                <div style="display: flex; flex-direction: column; gap: 7px;">
                  <span style="font-size: 12px; font-weight: 700; color: #787F88;">از تاریخ</span>
                  <div style="display: flex; gap: 7px;">
                    <select name="d" value="dtFromD" onChange="onDtFrom" style="height: 44px; border: 1.5px solid #E7E9EC; border-radius: 11px; padding: 0 10px; font-size: 13px; background: #fff; color: #23262B; font-family: inherit;">
                      <div class="sc-for" list="dtDayOpts" as="o" hint-placeholder-count="3" data-sc="for"><option value="o.v">o.label</option></div>
                    </select>
                    <select name="m" value="dtFromM" onChange="onDtFrom" style="height: 44px; border: 1.5px solid #E7E9EC; border-radius: 11px; padding: 0 10px; font-size: 13px; background: #fff; color: #23262B; font-family: inherit;">
                      <div class="sc-for" list="dtMonthOpts" as="o" hint-placeholder-count="3" data-sc="for"><option value="o.v">o.label</option></div>
                    </select>
                    <select name="y" value="dtFromY" onChange="onDtFrom" style="height: 44px; border: 1.5px solid #E7E9EC; border-radius: 11px; padding: 0 10px; font-size: 13px; background: #fff; color: #23262B; font-family: inherit;">
                      <div class="sc-for" list="dtYearOpts" as="o" hint-placeholder-count="3" data-sc="for"><option value="o.v">o.label</option></div>
                    </select>
                  </div>
                </div>
                <div style="display: flex; flex-direction: column; gap: 7px;">
                  <span style="font-size: 12px; font-weight: 700; color: #787F88;">تا تاریخ</span>
                  <div style="display: flex; gap: 7px;">
                    <select name="d" value="dtToD" onChange="onDtTo" style="height: 44px; border: 1.5px solid #E7E9EC; border-radius: 11px; padding: 0 10px; font-size: 13px; background: #fff; color: #23262B; font-family: inherit;">
                      <div class="sc-for" list="dtDayOpts" as="o" hint-placeholder-count="3" data-sc="for"><option value="o.v">o.label</option></div>
                    </select>
                    <select name="m" value="dtToM" onChange="onDtTo" style="height: 44px; border: 1.5px solid #E7E9EC; border-radius: 11px; padding: 0 10px; font-size: 13px; background: #fff; color: #23262B; font-family: inherit;">
                      <div class="sc-for" list="dtMonthOpts" as="o" hint-placeholder-count="3" data-sc="for"><option value="o.v">o.label</option></div>
                    </select>
                    <select name="y" value="dtToY" onChange="onDtTo" style="height: 44px; border: 1.5px solid #E7E9EC; border-radius: 11px; padding: 0 10px; font-size: 13px; background: #fff; color: #23262B; font-family: inherit;">
                      <div class="sc-for" list="dtYearOpts" as="o" hint-placeholder-count="3" data-sc="for"><option value="o.v">o.label</option></div>
                    </select>
                  </div>
                </div>
                <button onClick="dtApply" style="height: 44px; padding: 0 18px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;" style-hover="background:#DE4514">اعمال بازه</button>
              </div>
              <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
                <span style="font-size: 12px; color: #9AA0A8; font-weight: 700;">بازه‌های آماده:</span>
                <div class="sc-for" list="dtPresets" as="p" hint-placeholder-count="4" data-sc="for">
                  <div onClick="p.onClick" style="">p.label</div>
                </div>
              </div>
              <span style="font-size: 11.5px; color: #8A9099; line-height: 1.9;">dtResultNote</span>
            </div>
          
          <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
            <span style="font-size: 12px; color: #9AA0A8; font-weight: 700;">حمایت:</span>
            <div class="sc-for" list="supportChips" as="c" hint-placeholder-count="5" data-sc="for">
              <div onClick="c.onClick" style="">c.label</div>
            </div>
          </div>
          <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
            <span style="font-size: 12px; color: #9AA0A8; font-weight: 700;">وضعیت:</span>
            <div class="sc-for" list="statusChips" as="c" hint-placeholder-count="6" data-sc="for">
              <div onClick="c.onClick" style="">c.label</div>
            </div>
          </div>
          
            <div style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center; background: #FEF5F5; border: 1px solid #F5C9C9; border-radius: 14px; padding: 12px 15px;">
              <span style="font-size: 12.5px; font-weight: 800; color: #C43034;">⚠ staleCount پرونده بیش از staleDaysLabel روز است که ثبت شده و هیچ خیری در سایت حمایتشان نکرده</span>
              <button onClick="staleApply" style="margin-inline-start: auto; height: 34px; padding: 0 13px; border: 1px solid #E7A8A8; border-radius: 10px; background: #fff; color: #C43034; font-size: 12.5px; font-weight: 700; cursor: pointer; font-family: inherit;" style-hover="background:#FDECEC">نمایش این پرونده‌ها</button>
            </div>
          
          <div style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center; background: #FBFBFC; border: 1px solid #EFF0F2; border-radius: 14px; padding: 11px 15px;">
            <span style="font-size: 12px; font-weight: 800; color: #5A6169;">قاعدهٔ هشدار بی‌حامی:</span>
            <label style="display: flex; align-items: center; gap: 8px;">
              <span style="font-size: 12px; color: #787F88;">بیش از</span>
              <input type="number" value="staleDaysInput" onChange="onStaleDays" onBlur="onStaleDaysBlur" style="width: 74px; height: 38px; border: 1.5px solid #E7E9EC; border-radius: 11px; padding: 0 10px; font-size: 13.5px; font-weight: 800; text-align: center; background: #fff; font-family: inherit;" style-focus="border-color:#F4511E" />
              <span style="font-size: 12px; color: #787F88;">روز از ثبت درخواست</span>
            </label>
            <label style="display: flex; align-items: center; gap: 8px;">
              <span style="font-size: 12px; color: #787F88;">نمایش هشدار از</span>
              <input type="number" value="staleMinInput" onChange="onStaleMin" onBlur="onStaleMinBlur" style="width: 74px; height: 38px; border: 1.5px solid #E7E9EC; border-radius: 11px; padding: 0 10px; font-size: 13.5px; font-weight: 800; text-align: center; background: #fff; font-family: inherit;" style-focus="border-color:#F4511E" />
              <span style="font-size: 12px; color: #787F88;">پرونده به بالا</span>
            </label>
            
              <span style="font-size: 11.5px; font-weight: 800; background: #F7FBF9; border: 1px solid #BFE3D0; color: #0F6B4C; padding: 4px 10px; border-radius: 20px;">ذخیره شد</span>
            
            <span onClick="goStaleSettings" style="margin-inline-start: auto; font-size: 12px; font-weight: 700; color: #F4511E; cursor: pointer;">تنظیمات ← صف و انتشار</span>
          </div>
          <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
            <span style="font-size: 12px; color: #9AA0A8; font-weight: 700;">مرتب‌سازی:</span>
            <div class="sc-for" list="sortChips" as="c" hint-placeholder-count="3" data-sc="for">
              <div onClick="c.onClick" style="">c.label</div>
            </div>
          </div>

          
            <div style="background: #FBFBFC; border: 1px solid #EFF0F2; border-radius: 16px; padding: 18px; display: grid; grid-template-columns: repeat(auto-fit,minmax(215px,1fr)); gap: 14px;">
              <label style="display: flex; flex-direction: column; gap: 8px;">
                <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">الگوی تامین</span>
                <select style="height: 44px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 12px; font-size: 13px; background: #fff; color: #4E555E;"><option>همه</option><option>یک‌باره</option><option>ماهانه</option><option>بازه زمانی</option></select>
              </label>
              <label style="display: flex; flex-direction: column; gap: 8px;">
                <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">استان</span>
                <select style="height: 44px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 12px; font-size: 13px; background: #fff; color: #4E555E;"><option>همه استان‌ها</option><option>تهران</option><option>قم</option><option>فارس</option><option>خوزستان</option></select>
              </label>
              <label style="display: flex; flex-direction: column; gap: 8px;">
                <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">اولویت انتشار</span>
                <select style="height: 44px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 12px; font-size: 13px; background: #fff; color: #4E555E;"><option>همه</option><option>A تا C</option><option>D تا F</option><option>G و پایین‌تر</option></select>
              </label>
              <label style="display: flex; flex-direction: column; gap: 8px;">
                <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">مبلغ مورد نیاز (از — تا)</span>
                <div style="display: flex; gap: 8px;">
                  <input type="text" placeholder="از" style="height: 44px; flex: 1; min-width: 0; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 12px; font-size: 13px; background: #fff;" style-focus="border-color:#F4511E" />
                  <input type="text" placeholder="تا" style="height: 44px; flex: 1; min-width: 0; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 12px; font-size: 13px; background: #fff;" style-focus="border-color:#F4511E" />
                </div>
              </label>
              <label style="display: flex; flex-direction: column; gap: 8px;">
                <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">درصد تامین</span>
                <select style="height: 44px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 12px; font-size: 13px; background: #fff; color: #4E555E;"><option>همه</option><option>کمتر از ۲۵٪</option><option>۲۵٪ تا ۷۵٪</option><option>بیش از ۷۵٪</option></select>
              </label>
              <label style="display: flex; flex-direction: column; gap: 8px;">
                <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">بازه ثبت پرونده</span>
                <div style="display: flex; align-items: center; gap: 8px; height: 44px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 12px; background: #fff; color: #4E555E; font-size: 13px; cursor: pointer;"><span style="color: #A9AEB6;">▤</span>۱ تیر تا ۲۲ مرداد</div>
              </label>
              <label style="display: flex; flex-direction: column; gap: 8px;">
                <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">پشتیبان / کمپین</span>
                <select style="height: 44px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 12px; font-size: 13px; background: #fff; color: #4E555E;"><option>همه</option><option>سارا رستمی</option><option>امیر تهرانی</option><option>کمپین جهیزیه مرداد</option></select>
              </label>
              <label style="display: flex; flex-direction: column; gap: 8px;">
                <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">فیلترهای سریع</span>
                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                  <span style="font-size: 11.5px; background: #fff; border: 1.5px solid #E7E9EC; padding: 7px 11px; border-radius: 10px; color: #5A6169; cursor: pointer;">مدرک ناقص</span>
                  <span style="font-size: 11.5px; background: #fff; border: 1.5px solid #E7E9EC; padding: 7px 11px; border-radius: 10px; color: #5A6169; cursor: pointer;">فقط عقب‌افتاده</span>
                  <span style="font-size: 11.5px; background: #fff; border: 1.5px solid #E7E9EC; padding: 7px 11px; border-radius: 10px; color: #5A6169; cursor: pointer;">بدون خیر حامی</span>
                </div>
              </label>
            </div>
          

          <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center; padding-top: 4px; border-top: 1px solid #F2F3F5;">
            <span style="font-size: 12px; color: #9AA0A8; font-weight: 700;">جست‌وجوهای ذخیره‌شده:</span>
            <div class="sc-for" list="savedSearches" as="s" hint-placeholder-count="4" data-sc="for">
              <span style="font-size: 11.5px; background: #F5F6F8; color: #5A6169; padding: 6px 11px; border-radius: 20px; cursor: pointer;">s</span>
            </div>
            <span style="font-size: 11.5px; color: #F4511E; font-weight: 700; cursor: pointer; margin-inline-start: auto;">ذخیره این جست‌وجو +</span>
          </div>
        </div>

        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
          <div style="padding: 15px 20px; display: flex; align-items: center; gap: 12px; flex-wrap: wrap; border-bottom: 1px solid #F0F1F3;">
            <div style="font-size: 13.5px; font-weight: 800;">listCount نتیجه</div>
            <div style="margin-inline-start: auto; display: flex; gap: 8px; flex-wrap: wrap;">
              <button style="height: 36px; padding: 0 13px; border: 1px solid #EDEEF1; border-radius: 10px; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; cursor: pointer;" style-hover="background:#F5F6F8">پیامک گروهی</button>
              <button style="height: 36px; padding: 0 13px; border: 1px solid #EDEEF1; border-radius: 10px; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; cursor: pointer;" style-hover="background:#F5F6F8">تغییر اولویت</button>
              <button style="height: 36px; padding: 0 13px; border: 1px solid #EDEEF1; border-radius: 10px; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; cursor: pointer;" style-hover="background:#F5F6F8">خروجی اکسل</button>
            </div>
          </div>
          <div style="display: flex; align-items: center; gap: 14px; padding: 11px 20px; background: #FBFBFC; border-bottom: 1px solid #F0F1F3; font-size: 11.5px; color: #9AA0A8; font-weight: 700;">
            <span style="flex: 1 1 190px; min-width: 0;">نیازمند</span>
            <span style="flex: 0 0 130px;">نوع نیاز</span>
            <span style="flex: 0 0 110px;">الگو</span>
            <span style="flex: 0 0 110px;">مبلغ</span>
            <span style="flex: 0 0 130px;">تامین</span>
            <span style="flex: 0 0 120px;">عمر درخواست</span>
            <span style="flex: 0 0 100px;">حامیان</span>
            <span style="flex: 0 0 90px;">موعد بعدی</span>
            <span style="flex: 0 0 110px;">وضعیت</span>
            <span style="flex: 0 0 60px;">اولویت</span>
            <span style="flex: 0 0 70px;"></span>
          </div>
          <div class="sc-for" list="listRows" as="r" hint-placeholder-count="8" data-sc="for">
            <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 14px; padding: 14px 20px; border-bottom: 1px solid #F4F5F7;" style-hover="background:#FCFCFD">
              <div style="flex: 1 1 190px; min-width: 0; display: flex; flex-direction: column; gap: 4px;">
                <div style="font-size: 13.5px; font-weight: 700;">r.name</div>
                <div style="font-size: 11.5px; color: #9AA0A8;"><span onClick="r.onOpenReq" style="font-weight: 800; color: #F4511E; cursor: pointer; text-decoration: underline; text-underline-offset: 3px;">r.code</span> — r.city</div>
                <div style="font-size: 11px; color: #A9AEB6;">r.joined</div>
              </div>
              <span style="flex: 0 0 130px; font-size: 12px; color: #5A6169;">r.type</span>
              <span style="">r.plan</span>
              <span style="flex: 0 0 110px; font-size: 12.5px; font-weight: 700;">r.total</span>
              <div style="flex: 0 0 130px; display: flex; flex-direction: column; gap: 5px;">
                <div style="height: 5px; background: #F2F3F5; border-radius: 5px; overflow: hidden;"><span style=""></span></div>
                <span style="font-size: 11px; color: #9AA0A8;">r.pct</span>
              </div>
              <div style="flex: 0 0 120px; display: flex; flex-direction: column; gap: 4px;">
                <span style="">r.reqAge</span>
                <span style="font-size: 10.5px; color: #A9AEB6;">r.reqDate</span>
              </div>
              <span style="flex: 0 0 100px;"><span style="">r.donorsLabel</span></span>
              <span style="flex: 0 0 90px; font-size: 12px; color: #5A6169;">r.next</span>
              <span style="flex: 0 0 110px;"><span style="">r.status</span></span>
              <span style="flex: 0 0 60px; font-size: 13px; font-weight: 800; color: #D8420F;">r.pr</span>
              <span onClick="r.onOpen" style="flex: 0 0 70px; font-size: 12.5px; font-weight: 700; color: #F4511E; cursor: pointer;">پروفایل ←</span>
              <div style="flex: 1 1 100%; display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
                <span style="">r.keeperLabel</span>
                <button onClick="r.onKeepers" style="height: 30px; padding: 0 11px; border: 1px solid #EDEEF1; border-radius: 9px; background: #fff; color: #5A6169; font-size: 11.5px; font-weight: 700; cursor: pointer; font-family: inherit; white-space: nowrap;">تعیین پیگیر</button>
                <button onClick="r.onSms" style="height: 30px; padding: 0 11px; border: 1px solid #EDEEF1; border-radius: 9px; background: #fff; color: #5A6169; font-size: 11.5px; font-weight: 700; cursor: pointer; font-family: inherit; white-space: nowrap;" style-hover="border-color:#F4511E;color:#D8420F">✉ پیامک آماده</button>
              </div>
              
                <div style="flex: 1 1 100%; display: flex; gap: 9px; align-items: flex-start; background: #FFF8EE; border: 1px solid #F3D9A8; border-radius: 12px; padding: 10px 13px;">
                  <span style="font-size: 12px; color: #B26A00; font-weight: 800; white-space: nowrap;">⏳ بدون حامی</span>
                  <span style="font-size: 11.5px; color: #8A6420; line-height: 1.9; text-wrap: pretty;">r.staleLine</span>
                </div>
              
              
                <div style="flex: 1 1 100%; display: flex; gap: 9px; align-items: flex-start; background: #FEF5F5; border: 1px solid #F5C9C9; border-radius: 12px; padding: 10px 13px;">
                  <span style="font-size: 12px; color: #C43034; font-weight: 800; white-space: nowrap;">⏸ متوقف شده توسط مدیریت</span>
                  <span style="font-size: 11.5px; color: #8C3236; line-height: 1.9; text-wrap: pretty;">r.haltLine</span>
                </div>
              
            </div>
          </div>
          <div style="padding: 14px 20px; display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
            <span style="font-size: 12.5px; color: #9AA0A8;">listPageInfo</span>
            <div style="margin-inline-start: auto; display: flex; gap: 6px; flex-wrap: wrap;">
              <div class="sc-for" list="listPages" as="p" hint-placeholder-count="2" data-sc="for">
                <button onClick="p.onClick" style="">p.label</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>
</div>