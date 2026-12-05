<div class="dy-design-root">
<div style="display: grid; grid-template-columns: 262px minmax(0,1fr); min-height: 100vh;">
    @include('design.admin.sidebar')
    <main style="display: flex; flex-direction: column; min-width: 0;">
      <header style="min-height: 74px; background: #fff; border-bottom: 1px solid #EAECEF; display: flex; align-items: center; flex-wrap: wrap; gap: 16px; padding: 12px 26px; position: sticky; top: 0; z-index: 5;">
        <div style="display: flex; flex-direction: column; gap: 2px;">
          <div style="font-size: 17px; font-weight: 800; letter-spacing: -.3px;">گزارش‌ها</div>
          <div style="font-size: 12px; color: #9AA0A8;">دوره گزارش: rpPeriodLabel</div>
        </div>
        <div style="margin-inline-start: auto; display: flex; gap: 10px; flex-wrap: wrap;">
          <button style="height: 42px; padding: 0 15px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #5A6169; font-size: 13.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#F5F6F8">خروجی اکسل</button>
          <button style="height: 42px; padding: 0 15px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #5A6169; font-size: 13.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#F5F6F8">چاپ / PDF</button>
          <button style="height: 42px; padding: 0 16px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#DE4514">ارسال گزارش به هیئت مدیره</button>
        </div>
      </header>

      <div style="padding: 22px 26px 40px; display: flex; flex-direction: column; gap: 16px;">

        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px 20px; display: flex; flex-direction: column; gap: 14px;">
          <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
            <span style="font-size: 12px; color: #9AA0A8; font-weight: 700;">بازه:</span>
            <div class="sc-for" list="rpRangeChips" as="c" hint-placeholder-count="5" data-sc="for">
              <div onClick="c.onClick" style="">c.label</div>
            </div>
          </div>
          
            <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(200px,1fr)); gap: 14px; background: #FBFBFC; border: 1px solid #EFF0F2; border-radius: 16px; padding: 16px;">
              <label style="display: flex; flex-direction: column; gap: 8px;">
                <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">از تاریخ</span>
                <div style="display: flex; align-items: center; gap: 8px; height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; background: #fff; color: #4E555E; font-size: 13.5px; cursor: pointer;" style-hover="border-color:#F4511E"><span style="color: #A9AEB6;">▤</span>۱ تیر ۱۴۰۵</div>
              </label>
              <label style="display: flex; flex-direction: column; gap: 8px;">
                <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">تا تاریخ</span>
                <div style="display: flex; align-items: center; gap: 8px; height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; background: #fff; color: #4E555E; font-size: 13.5px; cursor: pointer;" style-hover="border-color:#F4511E"><span style="color: #A9AEB6;">▤</span>۳۱ تیر ۱۴۰۵</div>
              </label>
              <label style="display: flex; flex-direction: column; gap: 8px;">
                <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">مقایسه با</span>
                <select style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 12px; font-size: 13.5px; background: #fff; color: #4E555E;"><option>دوره قبل</option><option>سال قبل</option><option>بدون مقایسه</option></select>
              </label>
              <div style="display: flex; align-items: flex-end;">
                <button style="height: 46px; padding: 0 18px; border: 0; border-radius: 12px; background: #23262B; color: #fff; font-size: 13px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#000">اعمال بازه</button>
              </div>
            </div>
          
          <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
            <span style="font-size: 12px; color: #9AA0A8; font-weight: 700;">دسته نیاز:</span>
            <div class="sc-for" list="rpTypeChips" as="c" hint-placeholder-count="6" data-sc="for">
              <div onClick="c.onClick" style="">c.label</div>
            </div>
          </div>
          <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
            <span style="font-size: 12px; color: #9AA0A8; font-weight: 700;">الگوی تامین:</span>
            <div class="sc-for" list="rpPlanChips" as="c" hint-placeholder-count="4" data-sc="for">
              <div onClick="c.onClick" style="">c.label</div>
            </div>
          </div>
          <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center; border-top: 1px solid #F2F3F5; padding-top: 14px;">
            <button onClick="rpApply" style="">اعمال فیلتر</button>
            <button onClick="rpClear" style="height: 44px; padding: 0 15px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; cursor: pointer; font-family: inherit; white-space: nowrap;" style-hover="background:#F5F6F8">پاک کردن فیلترها</button>
            <span style="font-size: 11.5px; color: #8A9099; line-height: 1.9; text-wrap: pretty; min-width: 0; flex: 1 1 200px;">rpFilterNote</span>
          </div>
        </div>

        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
          <div class="sc-for" list="rpTabs" as="t" hint-placeholder-count="5" data-sc="for">
            <div onClick="t.onClick" style="">t.label</div>
          </div>
        </div>

        
          <div style="display: flex; flex-direction: column; gap: 16px;">
            <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(210px,1fr)); gap: 16px;">
              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 9px;">
                <span style="font-size: 13px; color: #787F88; font-weight: 600;">جمع کمک دریافتی</span>
                <span style="font-size: 25px; font-weight: 800;">rpTotalInShort<span style="font-size: 13px; font-weight: 500; color: #9AA0A8;"> تومان</span></span>
                <span style="font-size: 11.5px; color: #12805A;">▲ ۱۱٪ نسبت به خرداد</span>
              </div>
              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 9px;">
                <span style="font-size: 13px; color: #787F88; font-weight: 600;">پرداخت به نیازمندان</span>
                <span style="font-size: 25px; font-weight: 800;">rpTotalOut<span style="font-size: 13px; font-weight: 500; color: #9AA0A8;"> تومان</span></span>
                <span style="font-size: 11.5px; color: #9AA0A8;">۱۴۲ پرداخت</span>
              </div>
              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 9px;">
                <span style="font-size: 13px; color: #787F88; font-weight: 600;">مانده دوره</span>
                <span style="font-size: 25px; font-weight: 800; color: #12805A;">rpBalance<span style="font-size: 13px; font-weight: 500; color: #9AA0A8;"> تومان</span></span>
                <span style="font-size: 11.5px; color: #9AA0A8;">انتقالی به ماه بعد</span>
              </div>
              <div style="background: #fff; border: 1px solid #F2C9C9; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 9px;">
                <span style="font-size: 13px; color: #C43034; font-weight: 700;">معوقات پایان دوره</span>
                <span style="font-size: 25px; font-weight: 800; color: #C43034;">rpOverdueSum<span style="font-size: 13px; font-weight: 500; color: #C9868A;"> تومان</span></span>
                <span style="font-size: 11.5px; color: #8A9099;">نرخ پرداخت به‌موقع rpOnTime</span>
              </div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,420px),1fr)); gap: 20px; align-items: start;">
              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 22px; display: flex; flex-direction: column; gap: 16px;">
                <div style="font-size: 15px; font-weight: 800;">وضعیت پرونده‌ها در دوره</div>
                <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(120px,1fr)); gap: 12px;">
                  <div style="background: #FBFBFC; border: 1px solid #EFF0F2; border-top: 3px solid #1E9E6A; border-radius: 14px; padding: 14px; display: flex; flex-direction: column; gap: 5px;">
                    <span style="font-size: 21px; font-weight: 800; color: #12805A;">rpCasesDone</span>
                    <span style="font-size: 11.5px; color: #8A9099;">تمام‌شده (تامین کامل)</span>
                  </div>
                  <div style="background: #FBFBFC; border: 1px solid #EFF0F2; border-top: 3px solid #3B4EA0; border-radius: 14px; padding: 14px; display: flex; flex-direction: column; gap: 5px;">
                    <span style="font-size: 21px; font-weight: 800; color: #3B4EA0;">rpCasesNew</span>
                    <span style="font-size: 11.5px; color: #8A9099;">اضافه‌شده در دوره</span>
                  </div>
                  <div style="background: #FBFBFC; border: 1px solid #EFF0F2; border-top: 3px solid #FFA51F; border-radius: 14px; padding: 14px; display: flex; flex-direction: column; gap: 5px;">
                    <span style="font-size: 21px; font-weight: 800; color: #B26A00;">rpCasesOpen</span>
                    <span style="font-size: 11.5px; color: #8A9099;">مانده / در حال تامین</span>
                  </div>
                  <div style="background: #FBFBFC; border: 1px solid #EFF0F2; border-top: 3px solid #9AA0A8; border-radius: 14px; padding: 14px; display: flex; flex-direction: column; gap: 5px;">
                    <span style="font-size: 21px; font-weight: 800;">rpCasesQueue</span>
                    <span style="font-size: 11.5px; color: #8A9099;">در صف انتشار</span>
                  </div>
                  <div style="background: #FBFBFC; border: 1px solid #EFF0F2; border-top: 3px solid #C43034; border-radius: 14px; padding: 14px; display: flex; flex-direction: column; gap: 5px;">
                    <span style="font-size: 21px; font-weight: 800; color: #C43034;">rpCasesStopped</span>
                    <span style="font-size: 11.5px; color: #8A9099;">متوقف‌شده</span>
                  </div>
                </div>
                <div style="font-size: 12.5px; color: #787F88; line-height: 1.9;">میانگین مدت تکمیل پرونده در این دوره: <b style="color: #23262B;">rpDoneAvgDays روز</b></div>
              </div>

              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 22px; display: flex; flex-direction: column; gap: 16px;">
                <div style="font-size: 15px; font-weight: 800;">آمار خیرین و تراکنش</div>
                <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(130px,1fr)); gap: 14px;">
                  <div style="display: flex; flex-direction: column; gap: 5px;">
                    <span style="font-size: 11.5px; color: #9AA0A8;">خیرین فعال دوره</span>
                    <span style="font-size: 20px; font-weight: 800;">rpDonorCount</span>
                  </div>
                  <div style="display: flex; flex-direction: column; gap: 5px;">
                    <span style="font-size: 11.5px; color: #9AA0A8;">خیر جدید</span>
                    <span style="font-size: 20px; font-weight: 800; color: #12805A;">rpNewDonors</span>
                  </div>
                  <div style="display: flex; flex-direction: column; gap: 5px;">
                    <span style="font-size: 11.5px; color: #9AA0A8;">تعداد تراکنش</span>
                    <span style="font-size: 20px; font-weight: 800;">rpTxCount</span>
                  </div>
                  <div style="display: flex; flex-direction: column; gap: 5px;">
                    <span style="font-size: 11.5px; color: #9AA0A8;">میانگین هر تراکنش</span>
                    <span style="font-size: 20px; font-weight: 800;">rpAvgTx</span>
                  </div>
                </div>
                <div style="display: flex; flex-direction: column; gap: 11px; padding-top: 14px; border-top: 1px solid #F2F3F5;">
                  <span style="font-size: 13px; font-weight: 800;">تفکیک بر اساس دسته نیاز</span>
                  <div class="sc-for" list="rpTypeRows" as="t" hint-placeholder-count="6" data-sc="for">
                    <div style="display: flex; align-items: center; gap: 11px;">
                      <span style="font-size: 12px; color: #5A6169; flex: 0 0 120px;">t.label</span>
                      <span style="flex: 1; height: 7px; background: #F2F3F5; border-radius: 6px; overflow: hidden; display: block;"><span style=""></span></span>
                      <span style="font-size: 12px; font-weight: 700; flex: 0 0 110px; text-align: left;">t.amount</span>
                      <span style="font-size: 11.5px; color: #9AA0A8; flex: 0 0 38px;">t.share</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        

        
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
            <div style="padding: 17px 20px; border-bottom: 1px solid #F0F1F3; display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
              <div style="font-size: 15px; font-weight: 800;">کیا و چقدر پول دادند</div>
              <span style="font-size: 12.5px; color: #787F88;">جمع: <b style="color: #23262B;">rpTotalIn تومان</b></span>
              <span style="margin-inline-start: auto; font-size: 12px; color: #F4511E; font-weight: 700; cursor: pointer;">خروجی اکسل</span>
            </div>
            <div style="display: flex; align-items: center; gap: 14px; padding: 11px 20px; background: #FBFBFC; border-bottom: 1px solid #F0F1F3; font-size: 11.5px; color: #9AA0A8; font-weight: 700;">
              <span style="flex: 0 0 40px;">#</span>
              <span style="flex: 1 1 170px; min-width: 0;">خیر</span>
              <span style="flex: 0 0 120px;">نوع کمک</span>
              <span style="flex: 0 0 90px;">تراکنش</span>
              <span style="flex: 0 0 90px;">پرونده</span>
              <span style="flex: 0 0 140px;">مبلغ</span>
              <span style="flex: 0 0 130px;">سهم</span>
              <span style="flex: 0 0 90px;">آخرین</span>
            </div>
            <div class="sc-for" list="rpDonorRows" as="d" hint-placeholder-count="10" data-sc="for">
              <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 14px; padding: 13px 20px; border-bottom: 1px solid #F4F5F7;" style-hover="background:#FCFCFD">
                <span style="flex: 0 0 40px; font-size: 12.5px; font-weight: 800; color: #9AA0A8;">d.rank</span>
                <span style="flex: 1 1 170px; min-width: 0; font-size: 13.5px; font-weight: 700;">d.name</span>
                <span style="flex: 0 0 120px; font-size: 12px; color: #5A6169;">d.mode</span>
                <span style="flex: 0 0 90px; font-size: 12.5px; color: #5A6169;">d.count</span>
                <span style="flex: 0 0 90px; font-size: 12.5px; color: #5A6169;">d.cases</span>
                <span style="flex: 0 0 140px; font-size: 13px; font-weight: 800;">d.amount</span>
                <div style="flex: 0 0 130px; display: flex; align-items: center; gap: 8px;">
                  <span style="flex: 1; height: 5px; background: #F2F3F5; border-radius: 5px; overflow: hidden; display: block;"><span style=""></span></span>
                  <span style="font-size: 11px; color: #9AA0A8;">d.share</span>
                </div>
                <span style="flex: 0 0 90px; font-size: 12px; color: #9AA0A8;">d.last</span>
              </div>
            </div>
            
              <div style="padding: 30px 20px; text-align: center; font-size: 13px; color: #9AA0A8; line-height: 1.9;">با این فیلترها خیری پیدا نشد — فیلتر الگوی تامین را تغییر دهید.</div>
            
            <div style="padding: 14px 20px; display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
              <span style="font-size: 12.5px; color: #9AA0A8;">rpDonorPageInfo</span>
              <div style="margin-inline-start: auto; display: flex; gap: 6px; flex-wrap: wrap; align-items: center;">
                <button onClick="rpDonorPrev" style="">قبلی</button>
                <div class="sc-for" list="rpDonorPages" as="p" hint-placeholder-count="3" data-sc="for">
                  <button onClick="p.onClick" style="">p.label</button>
                </div>
                <button onClick="rpDonorNext" style="">بعدی</button>
              </div>
            </div>
          </div>
        

        
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
            <div style="padding: 17px 20px; border-bottom: 1px solid #F0F1F3; font-size: 15px; font-weight: 800;">نیازمندان دوره — تمام‌شده، اضافه‌شده و مانده</div>
            <div style="display: flex; align-items: center; gap: 14px; padding: 11px 20px; background: #FBFBFC; border-bottom: 1px solid #F0F1F3; font-size: 11.5px; color: #9AA0A8; font-weight: 700;">
              <span style="flex: 1 1 180px; min-width: 0;">نیازمند</span>
              <span style="flex: 0 0 140px;">دسته</span>
              <span style="flex: 0 0 140px;">دریافتی دوره</span>
              <span style="flex: 0 0 90px;">خیرین</span>
              <span style="flex: 0 0 140px;">وضعیت</span>
            </div>
            <div class="sc-for" list="rpNeedyRows" as="r" hint-placeholder-count="7" data-sc="for">
              <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 14px; padding: 13px 20px; border-bottom: 1px solid #F4F5F7;" style-hover="background:#FCFCFD">
                <div style="flex: 1 1 180px; min-width: 0; display: flex; flex-direction: column; gap: 4px;">
                  <span style="font-size: 13.5px; font-weight: 700;">r.needy</span>
                  <span style="font-size: 11.5px; color: #9AA0A8;">r.code</span>
                </div>
                <span style="flex: 0 0 140px; font-size: 12px; color: #5A6169;">r.type</span>
                <span style="flex: 0 0 140px; font-size: 13px; font-weight: 800;">r.got</span>
                <span style="flex: 0 0 90px; font-size: 12.5px; color: #5A6169;">r.donors</span>
                <span style="flex: 0 0 140px;"><span style="">r.state</span></span>
              </div>
            </div>
          </div>
        

        
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,400px),1fr)); gap: 20px; align-items: start;">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
              <div style="padding: 17px 20px; border-bottom: 1px solid #F0F1F3; font-size: 15px; font-weight: 800;">صورت مالی دوره</div>
              <div class="sc-for" list="rpFinanceRows" as="f" hint-placeholder-count="6" data-sc="for">
                <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 12px; padding: 14px 20px; border-bottom: 1px solid #F4F5F7;">
                  <div style="display: flex; flex-direction: column; gap: 4px; flex: 1 1 170px; min-width: 0;">
                    <span style="font-size: 13.5px; font-weight: 700;">f.label</span>
                    <span style="font-size: 11.5px; color: #9AA0A8;">f.note</span>
                  </div>
                  <span style="font-size: 14px; font-weight: 800;">f.amount</span>
                </div>
              </div>
            </div>
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 22px; display: flex; flex-direction: column; gap: 16px;">
              <div style="font-size: 15px; font-weight: 800;">تفکیک روش پرداخت</div>
              <div class="sc-for" list="rpWayRows" as="w" hint-placeholder-count="3" data-sc="for">
                <div style="display: flex; align-items: center; gap: 11px;">
                  <span style="font-size: 12px; color: #5A6169; flex: 0 0 110px;">w.label</span>
                  <span style="flex: 1; height: 7px; background: #F2F3F5; border-radius: 6px; overflow: hidden; display: block;"><span style=""></span></span>
                  <span style="font-size: 12px; font-weight: 700; flex: 0 0 110px; text-align: left;">w.amount</span>
                  <span style="font-size: 11.5px; color: #9AA0A8; flex: 0 0 38px;">w.share</span>
                </div>
              </div>
              <div style="display: flex; align-items: center; gap: 10px; background: #FFF8F0; border: 1px solid #F7E2CE; border-radius: 14px; padding: 13px 15px; margin-top: 6px;">
                <span style="color: #B26A00;">◔</span>
                <div style="font-size: 12.5px; color: #8A6529; line-height: 1.8;">هزینه عملیاتی دوره ۴٫۶٪ بوده — زیر سقف مجاز ۵٪ اساسنامه.</div>
              </div>
            </div>
          </div>
        

        
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 22px; display: flex; flex-direction: column; gap: 18px;">
            <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
              <div style="font-size: 15px; font-weight: 800;">روند جذب کمک — ۷ ماه</div>
              <span style="margin-inline-start: auto; font-size: 11.5px; color: #9AA0A8;">ستون روشن: ماه جاری (ناتمام)</span>
            </div>
            <div style="display: flex; gap: 14px; align-items: stretch; padding-bottom: 6px;">
              <div class="sc-for" list="rpTrendBars" as="b" hint-placeholder-count="7" data-sc="for">
                <div style="flex: 1; display: flex; flex-direction: column; align-items: center; gap: 9px;">
                  <span style="font-size: 11.5px; font-weight: 800; color: #5A6169;">b.value</span>
                  <span style="width: 100%; height: 210px; display: flex; align-items: flex-end;"><span style=""></span></span>
                  <span style="font-size: 11.5px; color: #9AA0A8;">b.label</span>
                </div>
              </div>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(180px,1fr)); gap: 14px; padding-top: 16px; border-top: 1px solid #F2F3F5;">
              <div style="display: flex; flex-direction: column; gap: 5px;">
                <span style="font-size: 11.5px; color: #9AA0A8;">بهترین ماه</span>
                <span style="font-size: 17px; font-weight: 800;">تیر ۱۴۰۵ — ۴۵۸ م</span>
              </div>
              <div style="display: flex; flex-direction: column; gap: 5px;">
                <span style="font-size: 11.5px; color: #9AA0A8;">میانگین ۶ ماه</span>
                <span style="font-size: 17px; font-weight: 800;">۳۷۳ م</span>
              </div>
              <div style="display: flex; flex-direction: column; gap: 5px;">
                <span style="font-size: 11.5px; color: #9AA0A8;">رشد نسبت به سال قبل</span>
                <span style="font-size: 17px; font-weight: 800; color: #12805A;">▲ ۲۴٪</span>
              </div>
            </div>
          </div>
        

      </div>
    </main>
  </div>
</div>