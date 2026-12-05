<div class="dy-design-root">
<div style="display: grid; grid-template-columns: 262px minmax(0,1fr); min-height: 100vh;">
    @include('design.admin.sidebar')
    <main style="display: flex; flex-direction: column; min-width: 0;">
      <header style="min-height: 74px; background: #fff; border-bottom: 1px solid #EAECEF; display: flex; align-items: center; flex-wrap: wrap; gap: 16px; padding: 12px 26px; position: sticky; top: 0; z-index: 5;">
        <div style="display: flex; flex-direction: column; gap: 2px;">
          <div style="font-size: 17px; font-weight: 800; letter-spacing: -.3px;">پیگیری معوقات</div>
          <div style="font-size: 12px; color: #9AA0A8;">خیرینی که موعدشان رسیده و پرداخت نشده — پنجشنبه ۲۲ مرداد ۱۴۰۵</div>
        </div>
        <div style="margin-inline-start: auto; display: flex; gap: 10px; flex-wrap: wrap;">
          <button style="height: 42px; padding: 0 15px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #5A6169; font-size: 13.5px; font-weight: 700; cursor: pointer;" style-hover="background:#F5F6F8">خروجی لیست تماس</button>
          <button style="height: 42px; padding: 0 16px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13.5px; font-weight: 700; cursor: pointer;" style-hover="background:#DE4514">پیامک گروهی یادآور</button>
        </div>
      </header>

      <div style="padding: 22px 26px 40px; display: flex; flex-direction: column; gap: 16px;">

        <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(230px,1fr)); gap: 16px;">
          <div style="background: #fff; border: 1px solid #F2C9C9; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 10px;">
            <span style="font-size: 13px; color: #C43034; font-weight: 700;">مجموع معوقات</span>
            <span style="font-size: 26px; font-weight: 800; color: #C43034;">odTotalSum<span style="font-size: 13px; font-weight: 500; color: #C9868A;"> تومان</span></span>
            <span style="font-size: 11.5px; color: #8A9099;">۱۸ تعهد از ۱۲ خیر</span>
          </div>
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 10px;">
            <span style="font-size: 13px; color: #787F88; font-weight: 600;">موعد امروز</span>
            <span style="font-size: 26px; font-weight: 800; color: #B26A00;">odTodayCount</span>
            <span style="font-size: 11.5px; color: #9AA0A8;">قبل از پایان روز تماس بگیرید</span>
          </div>
          <div data-mobile-full style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 10px;">
            <span style="font-size: 13px; color: #787F88; font-weight: 600;">بدون پاسخ به پیگیری</span>
            <span style="font-size: 26px; font-weight: 800;">odNoAnswer</span>
            <span style="font-size: 11.5px; color: #9AA0A8;">قدیمی‌ترین تاخیر: odOldest روز</span>
          </div>
          <div data-mobile-full style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 11px;">
            <span style="font-size: 13px; color: #787F88; font-weight: 600;">سنِ تاخیر</span>
            <div style="display: flex; flex-direction: column; gap: 9px;">
              <div class="sc-for" list="odBuckets" as="b" hint-placeholder-count="4" data-sc="for">
                <div style="display: flex; align-items: center; gap: 10px;">
                  <span style=""></span>
                  <span style="font-size: 12px; color: #5A6169; min-width: 0; flex: 1 1 auto; white-space: nowrap;">b.label</span>
                  <span style=""><span style=""></span></span>
                  <span style="">b.count</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px 20px; display: flex; flex-direction: column; gap: 14px;">
          <div style="display: flex; gap: 9px; flex-wrap: wrap;">
            <div class="sc-for" list="odWhenChips" as="c" hint-placeholder-count="5" data-sc="for">
              <div onClick="c.onClick" style="">c.label<span style="">c.count</span></div>
            </div>
          </div>
          <div style="display: flex; align-items: center; gap: 10px; height: 48px; background: #FBFBFC; border: 1.5px solid #E7E9EC; border-radius: 14px; padding: 0 14px;">
            <span style="color: #A9AEB6; font-size: 15px;">⌕</span>
            <input type="text" value="odq" onChange="onOdSearch" placeholder="نام خیر، شماره تماس، نیازمند یا عنوان درخواست…" style="border: 0; background: transparent; flex: 1; font-size: 13.5px;" />
          </div>
          <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
            <span style="font-size: 12px; color: #9AA0A8; font-weight: 700;">نتیجه پیگیری:</span>
            <div class="sc-for" list="odStateChips" as="c" hint-placeholder-count="7" data-sc="for">
              <div onClick="c.onClick" style="">c.label</div>
            </div>
          </div>
          <div style="display: flex; align-items: center; gap: 16px; flex-wrap: wrap; padding-top: 12px; border-top: 1px solid #F2F3F5;">
            <span style="font-size: 12.5px; color: #787F88;">odCount مورد در این بازه</span>
            <span style="font-size: 12.5px; color: #787F88;">جمع مبلغ: <b style="color: #C43034;">odSum تومان</b></span>
            <span style="font-size: 12px; font-weight: 800; background: #F7FBF9; border: 1px solid #BFE3D0; color: #0F6B4C; padding: 6px 11px; border-radius: 20px; white-space: nowrap;">odTrackedCount مورد پیگیری شده</span>
            <span style="font-size: 12px; font-weight: 800; background: #FEF5F5; border: 1px solid #F5C9C9; color: #C43034; padding: 6px 11px; border-radius: 20px; white-space: nowrap;">odUntrackedCount مورد بدون پیگیری</span>
            <span style="margin-inline-start: auto; font-size: 12px; color: #F4511E; font-weight: 700; cursor: pointer;">انتخاب بازه دلخواه ▤</span>
          </div>
        </div>

        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow-x: auto; overflow-y: hidden;">
          <div style="display: flex; align-items: center; gap: 14px; padding: 11px 20px; background: #FBFBFC; border-bottom: 1px solid #F0F1F3; font-size: 11.5px; color: #9AA0A8; font-weight: 700; min-width: 1290px;">
            <span style="flex: 1 1 170px; min-width: 0;">خیر</span>
            <span style="flex: 1 1 180px; min-width: 0;">نیازمند / درخواست</span>
            <span style="flex: 0 0 120px;">مبلغ</span>
            <span style="flex: 0 0 110px;">موعد</span>
            <span style="flex: 0 0 100px;">تاخیر</span>
            <span style="flex: 1 1 150px; min-width: 0;">آخرین پیگیری</span>
            <span style="flex: 0 0 130px;">نتیجه</span>
            <span style="flex: 0 0 260px;"></span>
          </div>
          <div class="sc-for" list="odRows" as="o" hint-placeholder-count="8" data-sc="for">
            <div style="display: flex; align-items: center; gap: 14px; padding: 14px 20px; border-bottom: 1px solid #F4F5F7; min-width: 1290px; flex-wrap: wrap;" style-hover="background:#FCFCFD">
              <div style="flex: 1 1 170px; min-width: 0; display: flex; flex-direction: column; gap: 4px;">
                <span style="font-size: 13.5px; font-weight: 700;">o.donor</span>
                <span style="font-size: 11.5px; color: #9AA0A8;">o.phone — o.mode</span>
              </div>
              <div style="flex: 1 1 180px; min-width: 0; display: flex; flex-direction: column; gap: 4px;">
                <span style="font-size: 13px; color: #3A4048;">o.needy</span>
                <span style="font-size: 11.5px; color: #9AA0A8;">o.req</span>
              </div>
              <span style="flex: 0 0 120px; font-size: 13.5px; font-weight: 800;">o.amount</span>
              <span style="flex: 0 0 110px; font-size: 12.5px; color: #5A6169;">o.due</span>
              <span style="">o.lateLabel</span>
              <span style="">o.tries</span>
              <span style="flex: 0 0 130px;"><span style="">o.state</span></span>
              <div style="flex: 0 0 260px; display: flex; gap: 7px;">
                <button onClick="o.openDetail" style="height: 34px; padding: 0 12px; border: 1px solid #EDEEF1; border-radius: 10px; background: #fff; color: #23262B; font-size: 12.5px; font-weight: 700; white-space: nowrap; cursor: pointer; font-family: inherit;" style-hover="background:#F5F6F8">جزئیات</button>
                <button onClick="o.openFollow" style="height: 34px; padding: 0 12px; border: 1.5px solid #F0D5C8; border-radius: 10px; background: #FFF6F2; color: #D8420F; font-size: 12.5px; font-weight: 800; white-space: nowrap; cursor: pointer; font-family: inherit;" style-hover="background:#FEF1EC">✎ ثبت پیگیری</button>
                <button onClick="o.onSms" style="height: 34px; padding: 0 12px; border: 1px solid #EDEEF1; border-radius: 10px; background: #fff; color: #23262B; font-size: 12.5px; font-weight: 700; white-space: nowrap; cursor: pointer; font-family: inherit;" style-hover="background:#F5F6F8">✉ پیامک</button>
                <button onClick="o.openPay" style="height: 34px; padding: 0 12px; border: 0; border-radius: 10px; background: #23262B; color: #fff; font-size: 12.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#000">ثبت پرداخت</button>
              </div>
              
                <div style="flex: 1 1 100%; background: #F7FBF9; border: 1px solid #BFE3D0; border-radius: 12px; padding: 10px 13px; display: flex; flex-direction: column; gap: 5px;">
                  <span style="font-size: 11.5px; font-weight: 800; color: #0F6B4C; line-height: 1.9;">o.trackLine</span>
                  <span style="font-size: 11.5px; color: #5A6169; line-height: 1.9; text-wrap: pretty;">o.trackNote</span>
                  <span style="font-size: 11px; color: #8A9099; font-weight: 700;">o.trackNext</span>
                </div>
              
            </div>
          </div>
          <div style="padding: 14px 20px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; font-size: 12.5px; color: #9AA0A8;">
            <span>پیگیری خودکار: پیامک در روز موعد، تماس یادآور در روز سوم تاخیر</span>
            <span style="color: #F4511E; font-weight: 700; cursor: pointer;">تنظیم قواعد پیگیری ←</span>
          </div>
        </div>

      </div>
    </main>

    
      <div dir="rtl" style="position: fixed; inset: 0; z-index: 63; display: flex; align-items: center; justify-content: center; padding: 22px; text-align: right; font-family: Vazirmatn,system-ui,sans-serif;">
        <div onClick="odDetailClose" style="position: absolute; inset: 0; background: rgba(20,22,26,.55);"></div>
        <div style="position: relative; width: min(680px,100%); max-height: 100%; overflow-y: auto; background: #fff; border-radius: 22px; box-shadow: 0 40px 80px -30px rgba(20,22,26,.6);">
          <div style="padding: 18px 22px; border-bottom: 1px solid #EFF0F2; display: flex; align-items: center; gap: 12px; position: sticky; top: 0; background: #fff; z-index: 2;">
            <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
              <span style="font-size: 17px; font-weight: 800; letter-spacing: -.4px;">جزئیات معوق — odDName</span>
              <span style="font-size: 11.5px; color: #9AA0A8;">odDNeedy — odDReq</span>
            </div>
            <span style="">odDLate</span>
            <div onClick="odDetailClose" style="flex: 0 0 34px; width: 34px; height: 34px; border: 1px solid #EDEEF1; border-radius: 11px; display: flex; align-items: center; justify-content: center; color: #6B7280; cursor: pointer;">✕</div>
          </div>
          <div style="padding: 20px 22px 26px; display: flex; flex-direction: column; gap: 16px;">
            <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,180px),1fr)); gap: 10px;">
              <div class="sc-for" list="odDFacts" as="f" hint-placeholder-count="8" data-sc="for">
                <div style="border: 1px solid #EFF0F2; border-radius: 13px; padding: 12px 14px; display: flex; flex-direction: column; gap: 5px;">
                  <span style="font-size: 11.5px; color: #9AA0A8;">f.label</span>
                  <span style="font-size: 13.5px; font-weight: 800;">f.value</span>
                </div>
              </div>
            </div>

            <div style="background: #FBFBFC; border: 1px solid #EFF0F2; border-radius: 14px; padding: 14px 16px; display: flex; flex-direction: column; gap: 7px;">
              <span style="font-size: 12.5px; font-weight: 800; color: #4B5158; line-height: 1.9;">odDLastLine</span>
              <span style="font-size: 12px; color: #8A9099; font-weight: 700;">odDNextLine</span>
              <div style="display: flex; gap: 7px; flex-wrap: wrap; align-items: center;">
                <span style="font-size: 11.5px; color: #9AA0A8;">odDKeeperNote:</span>
                <div class="sc-for" list="odDKeepers" as="k" hint-placeholder-count="1" data-sc="for">
                  <span style="font-size: 11.5px; font-weight: 800; background: #F5F4FF; color: #4B45A8; padding: 5px 10px; border-radius: 9px;">k.name — k.role</span>
                </div>
              </div>
            </div>

            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
              <button onClick="odDGoFollow" style="height: 46px; padding: 0 16px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">✎ ثبت پیگیری جدید</button>
              <button onClick="odDGoPay" style="height: 46px; padding: 0 16px; border: 0; border-radius: 12px; background: #23262B; color: #fff; font-size: 13px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">ثبت پرداخت</button>
              <button onClick="odDGoProfile" style="height: 46px; padding: 0 16px; border: 1.5px solid #E3E6EA; border-radius: 12px; background: #fff; color: #23262B; font-size: 13px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">پرونده خیر ←</button>
            </div>

            <div style="display: flex; flex-direction: column; gap: 10px; border-top: 1px solid #F2F3F5; padding-top: 15px;">
              <span style="font-size: 14px; font-weight: 800;">تاریخچه پیگیری‌ها — odDHistoryCount</span>
              
                <span style="font-size: 12.5px; color: #9AA0A8; line-height: 2;">هنوز پیگیری ثبت نشده — با «ثبت پیگیری جدید» اولین تماس را وارد کنید.</span>
              
              <div class="sc-for" list="odDHistory" as="h" hint-placeholder-count="0" data-sc="for">
                <div style="">
                  <div style="display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
                    <span style="">h.badge</span>
                    <span style="font-size: 12.5px; font-weight: 800;">h.by</span>
                    <span style="font-size: 11.5px; color: #5A6169; font-weight: 700;">h.way — نتیجه: h.result</span>
                    <span style="font-size: 11.5px; color: #9AA0A8; margin-inline-start: auto;">h.when</span>
                  </div>
                  <span style="font-size: 12.5px; color: #4B5158; line-height: 2.1; text-wrap: pretty;">h.note</span>
                  <span style="font-size: 11.5px; color: #8A9099; font-weight: 700;">پیگیری بعدی: h.next</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    

    
      <div style="position: fixed; inset: 0; z-index: 62; display: flex; align-items: center; justify-content: center; padding: 22px;">
        <div onClick="fuClose" style="position: absolute; inset: 0; background: rgba(20,22,26,.55);"></div>
        <div style="position: relative; width: min(640px,100%); max-height: 100%; overflow-y: auto; background: #fff; border-radius: 22px; box-shadow: 0 40px 80px -30px rgba(20,22,26,.6);">
          <div style="padding: 18px 22px; border-bottom: 1px solid #EFF0F2; display: flex; align-items: center; gap: 12px; position: sticky; top: 0; background: #fff; z-index: 2;">
            <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
              <span style="font-size: 17px; font-weight: 800; letter-spacing: -.4px;">ثبت پیگیری معوق — fuTargetName</span>
              <span style="font-size: 11.5px; color: #9AA0A8;">fuTargetMeta</span>
            </div>
            <div onClick="fuClose" style="margin-inline-start: auto; flex: 0 0 34px; width: 34px; height: 34px; border: 1px solid #EDEEF1; border-radius: 11px; display: flex; align-items: center; justify-content: center; color: #6B7280; cursor: pointer;">✕</div>
          </div>
          <div style="padding: 20px 22px 26px; display: flex; flex-direction: column; gap: 15px;">
            <div style="display: flex; flex-direction: column; gap: 8px;">
              <span style="font-size: 12.5px; font-weight: 800; color: #4B5158;">۱ — پیگیری‌کننده</span>
              <div style="display: flex; gap: 7px; flex-wrap: wrap;">
                <div class="sc-for" list="fuByOpts" as="b" hint-placeholder-count="4" data-sc="for">
                  <button onClick="b.onClick" style="">b.label</button>
                </div>
              </div>
            </div>
            <div style="display: flex; flex-direction: column; gap: 8px;">
              <span style="font-size: 12.5px; font-weight: 800; color: #4B5158;">۲ — روش پیگیری</span>
              <div style="display: flex; gap: 7px; flex-wrap: wrap;">
                <div class="sc-for" list="fuWays" as="w" hint-placeholder-count="5" data-sc="for">
                  <button onClick="w.onClick" style="">w.label</button>
                </div>
              </div>
            </div>
            <div style="display: flex; flex-direction: column; gap: 8px; border-top: 1px solid #F2F3F5; padding-top: 14px;">
              <span style="font-size: 12.5px; font-weight: 800; color: #4B5158;">۳ — نتیجه پیگیری (الزامی)</span>
              <div style="display: flex; flex-direction: column; gap: 7px;">
                <div class="sc-for" list="fuResults" as="r" hint-placeholder-count="6" data-sc="for">
                  <div onClick="r.onClick" style="">
                    <span style="">r.mark</span>
                    <span style="font-size: 13px; font-weight: 700;">r.label</span>
                  </div>
                </div>
              </div>
            </div>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 800; color: #4B5158;">۴ — شرح پیگیری و گفت‌وگو (الزامی — حداقل ۱۵ نویسه)</label>
              <textarea value="fuNoteValue" onChange="fuOnNote" placeholder="مثلاً: تماس گرفته شد، گفت تا ۵ شهریور واریز می‌کند و شماره کارت را خواست." style="min-height: 92px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 11px 13px; font-size: 13px; font-family: inherit; line-height: 2; resize: vertical;"></textarea>
              <span style="">fuNoteHint</span>
            </div>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 800; color: #4B5158;">۵ — تاریخ پیگیری بعدی (اختیاری)</label>
              <input type="text" value="fuNextValue" onChange="fuOnNext" placeholder="مثلاً ۵ شهریور ۱۴۰۵" style="height: 48px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13.5px; font-family: inherit;" />
            </div>
            <button onClick="fuSubmit" style="">fuSubmitLabel</button>

            
              <div style="display: flex; flex-direction: column; gap: 10px; border-top: 1px solid #F2F3F5; padding-top: 15px;">
                <span style="font-size: 13px; font-weight: 800;">fuHistoryCount</span>
                <div class="sc-for" list="fuHistory" as="h" hint-placeholder-count="1" data-sc="for">
                  <div style="border: 1px solid #EFF0F2; border-radius: 14px; padding: 13px 15px; display: flex; flex-direction: column; gap: 7px;">
                    <div style="display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
                      <span style="font-size: 11.5px; font-weight: 800; background: #F5F6F8; color: #5A6169; padding: 4px 9px; border-radius: 8px;">پیگیری h.n</span>
                      <span style="font-size: 12.5px; font-weight: 800;">h.by</span>
                      <span style="">h.result</span>
                      <span style="font-size: 11.5px; color: #9AA0A8; margin-inline-start: auto;">h.way — h.when</span>
                    </div>
                    <span style="font-size: 12.5px; color: #4B5158; line-height: 2.1; text-wrap: pretty;">h.note</span>
                    <span style="font-size: 11.5px; color: #8A9099; font-weight: 700;">پیگیری بعدی: h.next</span>
                  </div>
                </div>
              </div>
            
          </div>
        </div>
      </div>
    

    
      <div style="position: fixed; inset: 0; z-index: 60; display: flex; align-items: center; justify-content: center; padding: 24px;">
        <div onClick="closePay" style="position: absolute; inset: 0; background: rgba(20,22,26,.5);"></div>
        <div style="position: relative; width: min(620px,100%); max-height: 100%; overflow-y: auto; background: #fff; border-radius: 22px; box-shadow: 0 40px 80px -30px rgba(20,22,26,.6); display: flex; flex-direction: column;">
          <div style="padding: 20px 22px; border-bottom: 1px solid #EFF0F2; display: flex; align-items: center; gap: 14px;">
            <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
              <div style="font-size: 16.5px; font-weight: 800;">ثبت دستی پرداخت</div>
              <div style="font-size: 12px; color: #9AA0A8;">این پرداخت با برچسب «ثبت دستی» در سیستم ذخیره می‌شود</div>
            </div>
            <div onClick="closePay" style="margin-inline-start: auto; width: 36px; height: 36px; border: 1px solid #EDEEF1; border-radius: 11px; display: flex; align-items: center; justify-content: center; color: #8A9099; cursor: pointer;" style-hover="background:#F5F6F8">✕</div>
          </div>

          <div style="padding: 20px 22px; display: flex; flex-direction: column; gap: 16px;">
            <div style="background: #FBFBFC; border: 1px solid #EFF0F2; border-radius: 16px; padding: 16px; display: flex; flex-direction: column; gap: 9px;">
              <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
                <span style="font-size: 14px; font-weight: 800;">payTarget.donor</span>
                <span style="font-size: 11.5px; background: #FDECEC; color: #C43034; padding: 4px 10px; border-radius: 20px; font-weight: 700;">معوق — موعد payTarget.due</span>
              </div>
              <div style="font-size: 12.5px; color: #787F88; line-height: 1.9;">برای payTarget.needy — payTarget.req<br />مبلغ تعهد: <b style="color: #23262B;">payTarget.amount تومان</b></div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(215px,1fr)); gap: 14px;">
              <label style="display: flex; flex-direction: column; gap: 8px;">
                <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">مبلغ دریافتی *</span>
                <div style="position: relative; display: flex;">
                  <input type="text" value="payTarget.amount" style="height: 46px; flex: 1; min-width: 0; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; font-size: 13.5px; background: #FBFBFC;" style-focus="border-color:#F4511E;background:#fff" />
                  <span style="position: absolute; left: 12px; top: 0; height: 46px; display: flex; align-items: center; font-size: 12px; color: #A9AEB6;">تومان</span>
                </div>
              </label>
              <label style="display: flex; flex-direction: column; gap: 8px;">
                <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">تاریخ دریافت *</span>
                <div style="display: flex; align-items: center; gap: 8px; height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; background: #FBFBFC; color: #4E555E; font-size: 13.5px; cursor: pointer;" style-hover="border-color:#DDE0E4"><span style="color: #A9AEB6;">▤</span>۲۲ مرداد ۱۴۰۵</div>
              </label>
              <label style="display: flex; flex-direction: column; gap: 8px;">
                <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">ساعت</span>
                <input type="text" value="۱۵:۳۰" style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; font-size: 13.5px; background: #FBFBFC;" style-focus="border-color:#F4511E;background:#fff" />
              </label>
              <label style="display: flex; flex-direction: column; gap: 8px;">
                <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">روش دریافت *</span>
                <select style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 12px; font-size: 13.5px; background: #FBFBFC; color: #4E555E;">
                  <div class="sc-for" list="payWayOpts" as="w" hint-placeholder-count="5" data-sc="for">
                    <option>w</option>
                  </div>
                </select>
              </label>
              <label style="display: flex; flex-direction: column; gap: 8px;">
                <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">کد پیگیری / شماره فیش</span>
                <input type="text" placeholder="مثلاً ۸۸۴۵۷۷" style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; font-size: 13.5px; background: #FBFBFC;" style-focus="border-color:#F4511E;background:#fff" />
              </label>
              <label style="display: flex; flex-direction: column; gap: 8px;">
                <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">۴ رقم آخر کارت مبدا</span>
                <input type="text" placeholder="۱۲۳۴" style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; font-size: 13.5px; background: #FBFBFC;" style-focus="border-color:#F4511E;background:#fff" />
              </label>
              <label style="display: flex; flex-direction: column; gap: 8px;">
                <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">تخصیص به</span>
                <select style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 12px; font-size: 13.5px; background: #FBFBFC; color: #4E555E;">
                  <option>همین درخواست (پیش‌فرض)</option>
                  <option>صندوق عمومی</option>
                  <option>درخواست دیگر همین نیازمند</option>
                </select>
              </label>
              <label style="display: flex; flex-direction: column; gap: 8px;">
                <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">ثبت‌کننده *</span>
                <select style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 12px; font-size: 13.5px; background: #FBFBFC; color: #4E555E;">
                  <div class="sc-for" list="payByOpts" as="b" hint-placeholder-count="3" data-sc="for">
                    <option>b</option>
                  </div>
                </select>
              </label>
            </div>

            <label style="display: flex; flex-direction: column; gap: 8px;">
              <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">وضعیت باقی تعهد</span>
              <select style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 12px; font-size: 13.5px; background: #FBFBFC; color: #4E555E;">
                <option>تعهد کامل تسویه شد</option>
                <option>پرداخت جزئی — مانده در همان موعد بماند</option>
                <option>پرداخت جزئی — موعد جدید تعیین شود</option>
              </select>
            </label>

            <label style="display: flex; flex-direction: column; gap: 8px;">
              <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">توضیح پیگیری (چطور دریافت شد)</span>
              <input type="text" placeholder="مثلاً تماس تلفنی، واریز به کارت صندوق، فیش ارسال شد" style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; font-size: 13.5px; background: #FBFBFC;" style-focus="border-color:#F4511E;background:#fff" />
            </label>

            <div style="border: 1.5px dashed #DDE0E4; border-radius: 14px; padding: 15px; display: flex; align-items: center; gap: 12px; background: #FBFBFC;">
              <span style="font-size: 17px; color: #8A9099;">⇪</span>
              <div style="font-size: 12.5px; color: #8A9099; line-height: 1.8;">پیوست رسید یا فیش واریز (اجباری برای مبالغ بالای ۱۰ میلیون)</div>
              <button style="margin-inline-start: auto; height: 36px; padding: 0 14px; border: 1px solid #E7E9EC; border-radius: 10px; background: #fff; font-size: 12.5px; font-weight: 700; color: #5A6169; cursor: pointer;" style-hover="background:#F5F6F8">انتخاب فایل</button>
            </div>

            <div style="display: flex; flex-direction: column; gap: 11px;">
              <label style="display: flex; align-items: center; gap: 9px; font-size: 12.5px; color: #5A6169; cursor: pointer;">
                <span style="width: 17px; height: 17px; border-radius: 5px; border: 1.5px solid #F4511E; background: #F4511E; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 10px;">✓</span>
                ارسال رسید پیامکی به خیر
              </label>
              <label style="display: flex; align-items: center; gap: 9px; font-size: 12.5px; color: #5A6169; cursor: pointer;">
                <span style="width: 17px; height: 17px; border-radius: 5px; border: 1.5px solid #F4511E; background: #F4511E; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 10px;">✓</span>
                خروج این مورد از فهرست معوقات و ثبت در تراکنش‌های امروز
              </label>
              <label style="display: flex; align-items: center; gap: 9px; font-size: 12.5px; color: #5A6169; cursor: pointer;">
                <span style="width: 17px; height: 17px; border-radius: 5px; border: 1.5px solid #DDE0E4; background: #fff;"></span>
                نیاز به تایید ثانویه واحد مالی
              </label>
            </div>

            <div style="display: flex; align-items: center; gap: 10px; background: #FFF8F0; border: 1px solid #F7E2CE; border-radius: 14px; padding: 13px 15px;">
              <span style="color: #B26A00;">◔</span>
              <div style="font-size: 12.5px; color: #8A6529; line-height: 1.8;">این تراکنش با برچسب «ثبت دستی» و نام ثبت‌کننده در تاریخچه ذخیره می‌شود و در مغایرت‌گیری بانکی علامت‌دار خواهد بود.</div>
            </div>
          </div>

          <div style="padding: 16px 22px; border-top: 1px solid #EFF0F2; display: flex; gap: 10px; flex-wrap: wrap; position: sticky; bottom: 0; background: #fff;">
            <button onClick="closePay" style="height: 44px; padding: 0 16px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #5A6169; font-size: 13.5px; font-weight: 700; cursor: pointer;" style-hover="background:#F5F6F8">انصراف</button>
            <button style="height: 44px; padding: 0 16px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #23262B; font-size: 13.5px; font-weight: 700; cursor: pointer;" style-hover="background:#F5F6F8">ثبت و بعدی</button>
            <button style="margin-inline-start: auto; height: 44px; padding: 0 18px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13.5px; font-weight: 700; cursor: pointer; box-shadow: 0 10px 22px -14px rgba(244,81,30,.9);" style-hover="background:#DE4514">ثبت پرداخت در سیستم</button>
          </div>
        </div>
      </div>
    
  </div>
</div>