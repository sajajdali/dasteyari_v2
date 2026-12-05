<div class="dy-design-root">
<div style="display: grid; grid-template-columns: 262px minmax(0,1fr); min-height: 100vh;">
    @include('design.admin.sidebar')
    <main style="display: flex; flex-direction: column; min-width: 0;">
      <header style="min-height: 74px; background: #fff; border-bottom: 1px solid #EAECEF; display: flex; align-items: center; flex-wrap: wrap; gap: 16px; padding: 12px 26px; position: sticky; top: 0; z-index: 5;">
        <div style="display: flex; flex-direction: column; gap: 2px;">
          <div style="font-size: 17px; font-weight: 800; letter-spacing: -.3px;">پرداخت‌ها و تراکنش‌ها</div>
          <div style="font-size: 12px; color: #9AA0A8;">پنجشنبه ۲۲ مرداد ۱۴۰۵ — statTodayCount تراکنش امروز</div>
        </div>
        <div style="margin-inline-start: auto; display: flex; gap: 10px; flex-wrap: wrap;">
          <button style="height: 42px; padding: 0 15px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #5A6169; font-size: 13.5px; font-weight: 700; cursor: pointer;" style-hover="background:#F5F6F8">خروجی اکسل</button>
          <button style="height: 42px; padding: 0 15px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #5A6169; font-size: 13.5px; font-weight: 700; cursor: pointer;" style-hover="background:#F5F6F8">مغایرت‌گیری بانکی</button>
          <button style="height: 42px; padding: 0 16px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13.5px; font-weight: 700; cursor: pointer;" style-hover="background:#DE4514">+ ثبت پرداخت دستی</button>
        </div>
      </header>

      <div style="padding: 22px 26px 40px; display: flex; flex-direction: column; gap: 16px;">

        <div data-mobile-stack style="display: grid; grid-template-columns: repeat(auto-fit,minmax(230px,1fr)); gap: 16px;">
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 11px;">
            <div style="display: flex; align-items: center; justify-content: space-between;">
              <span style="font-size: 13px; color: #787F88; font-weight: 600;">جمع امروز</span>
              <span style="font-size: 11.5px; font-weight: 700; background: #FEF1EC; color: #D8420F; padding: 3px 9px; border-radius: 20px;">statTodayCount تراکنش</span>
            </div>
            <span style="font-size: 26px; font-weight: 800; letter-spacing: -.5px;">statToday<span style="font-size: 13px; font-weight: 500; color: #9AA0A8;"> تومان</span></span>
            <span style="font-size: 11.5px; color: #12805A;">دیروز: statYesterday</span>
          </div>
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 11px;">
            <div style="display: flex; align-items: center; justify-content: space-between;">
              <span style="font-size: 13px; color: #787F88; font-weight: 600;">جمع این هفته</span>
              <span style="font-size: 11.5px; color: #9AA0A8;">statWeekCount تراکنش</span>
            </div>
            <span style="font-size: 26px; font-weight: 800; letter-spacing: -.5px;">statWeek<span style="font-size: 13px; font-weight: 500; color: #9AA0A8;"> تومان</span></span>
            <span style="font-size: 11.5px; color: #9AA0A8;">میانگین هر تراکنش: statAvg</span>
          </div>
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 11px;">
            <span style="font-size: 13px; color: #787F88; font-weight: 600;">مجموع کل ثبت‌شده</span>
            <span style="font-size: 26px; font-weight: 800; letter-spacing: -.5px;">statAll<span style="font-size: 13px; font-weight: 500; color: #9AA0A8;"> تومان</span></span>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <div class="sc-for" list="wayBars" as="b" hint-placeholder-count="3" data-sc="for">
                <div style="display: flex; align-items: center; gap: 9px;">
                  <span style="font-size: 11px; color: #9AA0A8; flex: 0 0 82px;">b.label</span>
                  <span style="flex: 1; height: 5px; background: #F2F3F5; border-radius: 5px; overflow: hidden; display: block;"><span style=""></span></span>
                  <span style="font-size: 11px; color: #5A6169; flex: 0 0 34px;">b.pctLabel</span>
                </div>
              </div>
            </div>
          </div>
          <div style="background: #fff; border: 1px solid #F2C9C9; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 11px;">
            <span style="font-size: 13px; color: #C43034; font-weight: 700;">نیازمند بررسی</span>
            <div style="display: flex; gap: 20px;">
              <div style="display: flex; flex-direction: column; gap: 5px;">
                <span style="font-size: 24px; font-weight: 800; color: #B26A00;">statPendingCount</span>
                <span style="font-size: 11.5px; color: #8A9099;">در انتظار تایید</span>
              </div>
              <div style="display: flex; flex-direction: column; gap: 5px;">
                <span style="font-size: 24px; font-weight: 800; color: #C43034;">statFailedCount</span>
                <span style="font-size: 11.5px; color: #8A9099;">ناموفق / مرجوع</span>
              </div>
            </div>
            <span style="font-size: 11.5px; color: #F4511E; font-weight: 700; cursor: pointer;">بررسی موارد باز ←</span>
          </div>
        </div>

        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px 20px; display: flex; flex-direction: column; gap: 14px;">
          <div style="display: flex; gap: 9px; flex-wrap: wrap;">
            <div class="sc-for" list="txTabs" as="t" hint-placeholder-count="4" data-sc="for">
              <div onClick="t.onClick" style="">t.label<span style="">t.count</span></div>
            </div>
          </div>
          <div style="display: flex; align-items: center; gap: 10px; height: 48px; background: #FBFBFC; border: 1.5px solid #E7E9EC; border-radius: 14px; padding: 0 14px;">
            <span style="color: #A9AEB6; font-size: 15px;">⌕</span>
            <input type="text" value="txq" onChange="onTxSearch" placeholder="نام خیر، نام نیازمند، عنوان درخواست، کد پیگیری، شماره کارت یا مبلغ…" style="border: 0; background: transparent; flex: 1; font-size: 13.5px;" />
          </div>
          <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
            <span style="font-size: 12px; color: #9AA0A8; font-weight: 700;">روش:</span>
            <div class="sc-for" list="wayChips" as="c" hint-placeholder-count="4" data-sc="for">
              <div onClick="c.onClick" style="">c.label</div>
            </div>
          </div>
          <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
            <span style="font-size: 12px; color: #9AA0A8; font-weight: 700;">وضعیت:</span>
            <div class="sc-for" list="txStateChips" as="c" hint-placeholder-count="5" data-sc="for">
              <div onClick="c.onClick" style="">c.label</div>
            </div>
          </div>
          <div style="display: flex; align-items: center; gap: 16px; flex-wrap: wrap; padding-top: 12px; border-top: 1px solid #F2F3F5;">
            <span style="font-size: 12.5px; color: #787F88;">txCount تراکنش در این بازه</span>
            <span style="font-size: 12.5px; color: #787F88;">جمع تاییدشده: <b style="color: #23262B;">txSumLabel تومان</b></span>
            <span style="margin-inline-start: auto; font-size: 12px; color: #F4511E; font-weight: 700; cursor: pointer;">انتخاب بازه دلخواه ▤</span>
          </div>
        </div>

        <div class="sc-for" list="txGroups" as="g" hint-placeholder-count="1" data-sc="for">
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
            <div style="padding: 15px 20px; display: flex; align-items: center; gap: 14px; flex-wrap: wrap; border-bottom: 1px solid #F0F1F3; background: #FBFBFC;">
              <div style="font-size: 14.5px; font-weight: 800;">g.title</div>
              <span style="font-size: 11.5px; background: #F1F2F4; color: #6B7280; padding: 4px 10px; border-radius: 20px; font-weight: 700;">g.count تراکنش</span>
              <div style="margin-inline-start: auto; font-size: 13px; color: #787F88;">مجموع: <b style="color: #23262B;">g.sum تومان</b></div>
            </div>
            <div style="display: flex; align-items: center; gap: 14px; padding: 11px 20px; border-bottom: 1px solid #F0F1F3; font-size: 11.5px; color: #9AA0A8; font-weight: 700;">
              <span style="flex: 0 0 92px;">زمان</span>
              <span style="flex: 1 1 170px; min-width: 0;">خیر</span>
              <span style="flex: 1 1 190px; min-width: 0;">نیازمند / درخواست</span>
              <span style="flex: 0 0 110px;">روش</span>
              <span style="flex: 0 0 100px;">کد پیگیری</span>
              <span style="flex: 0 0 130px;">مبلغ</span>
              <span style="flex: 0 0 120px;">وضعیت</span>
              <span style="flex: 0 0 80px;"></span>
            </div>
            <div class="sc-for" list="g.rows" as="t" hint-placeholder-count="6" data-sc="for">
              <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 14px; padding: 14px 20px; border-bottom: 1px solid #F4F5F7;" style-hover="background:#FCFCFD">
                <span style="flex: 0 0 92px; font-size: 12.5px; color: #5A6169;">t.time</span>
                <span style="flex: 1 1 170px; min-width: 0; font-size: 13.5px; font-weight: 700;">t.donor</span>
                <div style="flex: 1 1 190px; min-width: 0; display: flex; flex-direction: column; gap: 4px;">
                  <span style="font-size: 13px; color: #3A4048;">t.needy</span>
                  <span style="font-size: 11.5px; color: #9AA0A8;">t.req</span>
                </div>
                <span style="flex: 0 0 110px; font-size: 12px; color: #5A6169;">t.way</span>
                <span style="flex: 0 0 100px; font-size: 12px; color: #9AA0A8;">t.ref</span>
                <span style="flex: 0 0 130px; font-size: 13.5px; font-weight: 800;">t.amount</span>
                <span style="flex: 0 0 120px;"><span style="">t.state</span></span>
                <span onClick="t.onOpen" style="flex: 0 0 80px; font-size: 12.5px; font-weight: 700; color: #F4511E; cursor: pointer;">جزئیات ←</span>
              </div>
            </div>
          </div>
        </div>

      </div>
    </main>

    
      <div style="position: fixed; inset: 0; z-index: 50; display: flex; justify-content: flex-start;">
        <div onClick="closeTx" style="position: absolute; inset: 0; background: rgba(20,22,26,.45);"></div>
        <div style="position: relative; width: min(560px,100%); height: 100%; background: #F7F8F9; box-shadow: -24px 0 60px -30px rgba(20,22,26,.6); display: flex; flex-direction: column; overflow-y: auto;">
          <div style="padding: 20px 22px; background: #fff; border-bottom: 1px solid #EAECEF; display: flex; align-items: center; gap: 14px; position: sticky; top: 0; z-index: 2;">
            <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
              <div style="font-size: 16px; font-weight: 800;">جزئیات تراکنش</div>
              <div style="font-size: 12px; color: #9AA0A8;">کد پیگیری tx.ref — tx.way</div>
            </div>
            <div onClick="closeTx" style="margin-inline-start: auto; width: 36px; height: 36px; border: 1px solid #EDEEF1; border-radius: 11px; display: flex; align-items: center; justify-content: center; color: #8A9099; cursor: pointer;" style-hover="background:#F5F6F8">✕</div>
          </div>

          <div style="padding: 20px 22px 40px; display: flex; flex-direction: column; gap: 16px;">

            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 14px;">
              <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                <span style="font-size: 28px; font-weight: 800; letter-spacing: -.6px;">tx.amount<span style="font-size: 13px; font-weight: 500; color: #9AA0A8;"> تومان</span></span>
                <span style="">tx.state</span>
              </div>
              <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(150px,1fr)); gap: 14px;">
                <div style="display: flex; flex-direction: column; gap: 4px;">
                  <span style="font-size: 11.5px; color: #9AA0A8;">تاریخ و ساعت</span>
                  <span style="font-size: 13px; font-weight: 700;">tx.time — ۱۴۰۵</span>
                </div>
                <div style="display: flex; flex-direction: column; gap: 4px;">
                  <span style="font-size: 11.5px; color: #9AA0A8;">روش پرداخت</span>
                  <span style="font-size: 13px; font-weight: 700;">tx.way</span>
                </div>
                <div style="display: flex; flex-direction: column; gap: 4px;">
                  <span style="font-size: 11.5px; color: #9AA0A8;">کد پیگیری</span>
                  <span style="font-size: 13px; font-weight: 700;">tx.ref</span>
                </div>
              </div>
              <div style="display: flex; gap: 9px; flex-wrap: wrap; padding-top: 12px; border-top: 1px solid #F2F3F5;">
                <button style="height: 36px; padding: 0 13px; border: 1px solid #EDEEF1; border-radius: 10px; background: #fff; color: #23262B; font-size: 12.5px; font-weight: 700; cursor: pointer;" style-hover="background:#F5F6F8">دانلود رسید</button>
                <button style="height: 36px; padding: 0 13px; border: 1px solid #EDEEF1; border-radius: 10px; background: #fff; color: #23262B; font-size: 12.5px; font-weight: 700; cursor: pointer;" style-hover="background:#F5F6F8">ارسال رسید به خیر</button>
                <button style="height: 36px; padding: 0 13px; border: 1px solid #F2C9C9; border-radius: 10px; background: #fff; color: #C43034; font-size: 12.5px; font-weight: 700; cursor: pointer;" style-hover="background:#FDECEC">مرجوع کردن</button>
              </div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(220px,1fr)); gap: 16px;">
              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 12px;">
                <span style="font-size: 12.5px; color: #9AA0A8; font-weight: 700;">خیر پرداخت‌کننده</span>
                <div style="display: flex; align-items: center; gap: 11px;">
                  <div style="flex: 0 0 40px; width: 40px; height: 40px; border-radius: 50%; background: #FEF1EC; color: #D8420F; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 800;">◍</div>
                  <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
                    <span style="font-size: 14px; font-weight: 700;">tx.donor</span>
                    <span style="font-size: 11.5px; color: #9AA0A8;">۰۹۱۲۳۳۴۵۵۶۷</span>
                  </div>
                </div>
                <div style="display: flex; gap: 8px;">
                  <button style="height: 34px; flex: 1; border: 1px solid #EDEEF1; border-radius: 10px; background: #fff; color: #23262B; font-size: 12.5px; font-weight: 700; cursor: pointer;" style-hover="background:#F5F6F8">☎ تماس</button>
                  <button style="height: 34px; flex: 1; border: 1px solid #EDEEF1; border-radius: 10px; background: #fff; color: #23262B; font-size: 12.5px; font-weight: 700; cursor: pointer;" style-hover="background:#F5F6F8">✉ پیامک</button>
                </div>
              </div>
              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 12px;">
                <span style="font-size: 12.5px; color: #9AA0A8; font-weight: 700;">نیازمند دریافت‌کننده</span>
                <div style="display: flex; align-items: center; gap: 11px;">
                  <div style="flex: 0 0 40px; width: 40px; height: 40px; border-radius: 12px; background: #F5F6F8; color: #5A6169; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 800;">♡</div>
                  <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
                    <span style="font-size: 14px; font-weight: 700;">tx.needy</span>
                    <span style="font-size: 11.5px; color: #9AA0A8;">tx.req</span>
                  </div>
                </div>
                <button style="height: 34px; border: 1px solid #EDEEF1; border-radius: 10px; background: #fff; color: #23262B; font-size: 12.5px; font-weight: 700; cursor: pointer;" style-hover="background:#F5F6F8">مشاهده پروفایل نیازمند</button>
              </div>
            </div>

            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 14px;">
              <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                <span style="font-size: 14.5px; font-weight: 800;">وضعیت درخواست</span>
                <span style="font-size: 11.5px; background: #F1F2F4; color: #6B7280; padding: 4px 10px; border-radius: 20px;">tx.plan</span>
              </div>
              <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(130px,1fr)); gap: 14px;">
                <div style="display: flex; flex-direction: column; gap: 4px;">
                  <span style="font-size: 11.5px; color: #9AA0A8;">مبلغ درخواست</span>
                  <span style="font-size: 15px; font-weight: 800;">tx.reqTotal</span>
                </div>
                <div style="display: flex; flex-direction: column; gap: 4px;">
                  <span style="font-size: 11.5px; color: #9AA0A8;">تامین‌شده</span>
                  <span style="font-size: 15px; font-weight: 800; color: #12805A;">tx.reqPaid</span>
                </div>
                <div style="display: flex; flex-direction: column; gap: 4px;">
                  <span style="font-size: 11.5px; color: #9AA0A8;">مانده</span>
                  <span style="font-size: 15px; font-weight: 800; color: #C43034;">tx.reqLeft</span>
                </div>
              </div>
              <div style="display: flex; flex-direction: column; gap: 7px;">
                <div style="height: 8px; background: #F2F3F5; border-radius: 6px; overflow: hidden;"><span style=""></span></div>
                <div style="display: flex; justify-content: space-between; font-size: 11.5px; color: #9AA0A8;">
                  <span>tx.reqPct تامین شده</span>
                  <span>tx.donorsCount خیر متعهد — مهلت tx.deadline</span>
                </div>
              </div>
            </div>

            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
              <div style="padding: 15px 18px; font-size: 14.5px; font-weight: 800; border-bottom: 1px solid #F0F1F3;">آخرین تراکنش‌های این درخواست</div>
              <div class="sc-for" list="tx.related" as="r" hint-placeholder-count="4" data-sc="for">
                <div style="">
                  <div style="display: flex; flex-direction: column; gap: 4px; flex: 1 1 130px; min-width: 0;">
                    <span style="font-size: 13px; font-weight: 700;">r.donor</span>
                    <span style="font-size: 11.5px; color: #9AA0A8;">r.time — r.way</span>
                  </div>
                  <span style="font-size: 13px; font-weight: 800; flex: 0 0 120px;">r.amount</span>
                  <span style="">r.state</span>
                </div>
              </div>
            </div>

            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 14px;">
              <span style="font-size: 14.5px; font-weight: 800;">سیر تراکنش</span>
              <div class="sc-for" list="tx.logs" as="l" hint-placeholder-count="3" data-sc="for">
                <div style="display: flex; gap: 12px; align-items: flex-start;">
                  <span style="flex: 0 0 8px; width: 8px; height: 8px; border-radius: 50%; background: #F4511E; margin-top: 6px;"></span>
                  <div style="display: flex; flex-direction: column; gap: 3px;">
                    <span style="font-size: 12.5px; color: #3A4048; line-height: 1.8;">l.what</span>
                    <span style="font-size: 11.5px; color: #9AA0A8;">l.when</span>
                  </div>
                </div>
              </div>
              <label style="display: flex; flex-direction: column; gap: 8px; padding-top: 12px; border-top: 1px solid #F2F3F5;">
                <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">یادداشت مالی (فقط مدیران)</span>
                <input type="text" placeholder="مثلاً فاکتور رسمی برای این واریز صادر شود" style="height: 44px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; font-size: 13px; background: #FBFBFC;" style-focus="border-color:#F4511E;background:#fff" />
              </label>
            </div>

          </div>
        </div>
      </div>
    
  </div>
</div>