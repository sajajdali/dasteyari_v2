<div class="dy-design-root">
<div style="display: grid; grid-template-columns: 262px minmax(0,1fr); min-height: 100vh;">
    @include('design.admin.sidebar')
    <main style="display: flex; flex-direction: column; min-width: 0;">
      <header style="min-height: 74px; background: #fff; border-bottom: 1px solid #EAECEF; display: flex; align-items: center; flex-wrap: wrap; gap: 16px; padding: 12px 26px; position: sticky; top: 0; z-index: 5;">
        <div onClick="goDonors" style="width: 38px; height: 38px; border: 1px solid #EDEEF1; border-radius: 11px; display: flex; align-items: center; justify-content: center; color: #5A6169; cursor: pointer;" style-hover="background:#F5F6F8">→</div>
        <div style="display: flex; flex-direction: column; gap: 2px;">
          <div style="font-size: 17px; font-weight: 800; letter-spacing: -.3px;">dp.name</div>
          <div style="font-size: 12px; color: #9AA0A8;">dp.mode — dp.since — dp.phone</div>
        </div>
        <div style="margin-inline-start: auto; display: flex; gap: 10px; flex-wrap: wrap;">
          <button style="height: 42px; padding: 0 14px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #23262B; font-size: 13px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#F5F6F8">☎ تماس</button>
          <button onClick="dpSms" style="height: 42px; padding: 0 14px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #23262B; font-size: 13px; font-weight: 700; white-space: nowrap; cursor: pointer; font-family: inherit;" style-hover="background:#F5F6F8">✆ ارسال پیامک</button>
          <button style="height: 42px; padding: 0 14px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #23262B; font-size: 13px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#F5F6F8">صورت‌حساب سالانه</button>
          <button style="height: 42px; padding: 0 16px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#DE4514">+ تعهد جدید</button>
        </div>
      </header>

      <div style="padding: 22px 26px 40px; display: flex; flex-direction: column; gap: 18px;">

        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px 20px; display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
          <span style="font-size: 16px; color: #4B45A8;">◉</span>
          <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0; flex: 1 1 220px;">
            <span style="font-size: 14.5px; font-weight: 800;">پیگیران این خیر</span>
            <span style="font-size: 12px; color: #8A9099; line-height: 1.9;">dnKeepersNote</span>
          </div>
          <div style="display: flex; gap: 7px; flex-wrap: wrap;">
            <div class="sc-for" list="dnKeepers" as="k" hint-placeholder-count="1" data-sc="for">
              <div style="background: #F5F4FF; border: 1px solid #D5D2F5; border-radius: 12px; padding: 9px 12px; display: flex; flex-direction: column; gap: 3px;">
                <span style="font-size: 12.5px; font-weight: 800; color: #3B3690;">k.name — k.role</span>
                <span style="font-size: 10.5px; color: #8A85C8;">k.line</span>
              </div>
            </div>
          </div>
          <button onClick="dnOpenKeepers" style="height: 42px; padding: 0 15px; border: 1.5px solid #D5D2F5; border-radius: 12px; background: #fff; color: #4B45A8; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">مدیریت پیگیران</button>
        </div>

        
          <div style="background: #FEF5F5; border: 2px solid #E8646A; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 12px;">
            <div style="display: flex; gap: 11px; flex-wrap: wrap; align-items: center;">
              <span style="font-size: 20px; color: #C43034;">⚠</span>
              <span style="font-size: 16px; font-weight: 800; color: #8E2226;">این خیر فعالیت خود را متوقف کرده است</span>
              <span style="">dnStopStateLabel</span>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,200px),1fr)); gap: 11px;">
              <div style="background: #fff; border: 1px solid #F0C9C9; border-radius: 13px; padding: 12px 14px; display: flex; flex-direction: column; gap: 5px;">
                <span style="font-size: 11.5px; color: #B0797B; font-weight: 700;">نوع توقف</span>
                <span style="font-size: 13px; font-weight: 800; color: #8E2226; line-height: 1.9;">dnStopTag</span>
              </div>
              <div style="background: #fff; border: 1px solid #F0C9C9; border-radius: 13px; padding: 12px 14px; display: flex; flex-direction: column; gap: 5px;">
                <span style="font-size: 11.5px; color: #B0797B; font-weight: 700;">زمان توقف</span>
                <span style="font-size: 13px; font-weight: 800; color: #8E2226;">dnStopWhen</span>
              </div>
              <div style="background: #fff; border: 1px solid #F0C9C9; border-radius: 13px; padding: 12px 14px; display: flex; flex-direction: column; gap: 5px;">
                <span style="font-size: 11.5px; color: #B0797B; font-weight: 700;">تعهد بدون پوشش</span>
                <span style="font-size: 13px; font-weight: 800; color: #8E2226;">dnStopAmount</span>
              </div>
              <div style="background: #fff; border: 1px solid #F0C9C9; border-radius: 13px; padding: 12px 14px; display: flex; flex-direction: column; gap: 5px;">
                <span style="font-size: 11.5px; color: #B0797B; font-weight: 700;">دلیل اعلام‌شده خیر</span>
                <span style="font-size: 13px; font-weight: 800; color: #8E2226; line-height: 1.9;">dnStopReason</span>
              </div>
            </div>
            <div style="background: #fff; border: 1px solid #F0C9C9; border-radius: 13px; padding: 13px 15px; display: flex; flex-direction: column; gap: 8px;">
              <span style="font-size: 11.5px; color: #B0797B; font-weight: 700;">اثر روی پرونده‌ها</span>
              <span style="font-size: 12.5px; color: #8C3236; line-height: 2.1; text-wrap: pretty;">dnStopImpact</span>
              <div style="display: flex; gap: 7px; flex-wrap: wrap;">
                <div class="sc-for" list="dnStopCases" as="c" hint-placeholder-count="3" data-sc="for">
                  <span style="font-size: 11px; font-weight: 700; background: #FEF5F5; border: 1px solid #F0D5C8; color: #8C3236; padding: 5px 10px; border-radius: 9px;">c.label</span>
                </div>
              </div>
            </div>
            
              <div style="background: #fff; border: 1px solid #BFE3D0; border-radius: 13px; padding: 13px 15px; display: flex; flex-direction: column; gap: 6px;">
                <span style="font-size: 12.5px; font-weight: 800; color: #0F6B4C; line-height: 1.9;">dnStopDecision</span>
                <span style="font-size: 12.5px; color: #4B5158; line-height: 2.1; text-wrap: pretty;">dnStopDecisionNote</span>
              </div>
            
            
              <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                <button onClick="dnStopResolve" style="height: 44px; padding: 0 15px; border: 0; border-radius: 12px; background: #12805A; color: #fff; font-size: 13px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">✓ تعیین تکلیف</button>
                <button onClick="dnStopCall" style="height: 44px; padding: 0 15px; border: 1.5px solid #F0D5C8; border-radius: 12px; background: #fff; color: #C43034; font-size: 13px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">ثبت تماس پیگیری</button>
              </div>
            
          </div>
        

        
          <div style="background: #FEF5F5; border: 2px solid #E5484D; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 12px;">
            <div style="display: flex; gap: 11px; flex-wrap: wrap; align-items: center;">
              <span style="font-size: 20px; color: #C43034;">⛔</span>
              <span style="font-size: 16px; font-weight: 800; color: #8E2226;">دسترسی این خیر بسته شده و حمایت پایان یافته است</span>
              <button onClick="dnUnblock" style="margin-inline-start: auto; height: 40px; padding: 0 15px; border: 1.5px solid #F0C9C9; border-radius: 11px; background: #fff; color: #8E2226; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">بازکردن دسترسی</button>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,210px),1fr)); gap: 11px;">
              <div style="background: #fff; border: 1px solid #F0C9C9; border-radius: 13px; padding: 12px 14px; display: flex; flex-direction: column; gap: 5px;">
                <span style="font-size: 11.5px; color: #B0797B; font-weight: 700;">دلیل بستن دسترسی</span>
                <span style="font-size: 13px; font-weight: 800; color: #8E2226; line-height: 1.9;">dnBlockReason</span>
              </div>
              <div style="background: #fff; border: 1px solid #F0C9C9; border-radius: 13px; padding: 12px 14px; display: flex; flex-direction: column; gap: 5px;">
                <span style="font-size: 11.5px; color: #B0797B; font-weight: 700;">بسته‌شده توسط</span>
                <span style="font-size: 13px; font-weight: 800; color: #8E2226;">dnBlockBy</span>
              </div>
              <div style="background: #fff; border: 1px solid #F0C9C9; border-radius: 13px; padding: 12px 14px; display: flex; flex-direction: column; gap: 5px;">
                <span style="font-size: 11.5px; color: #B0797B; font-weight: 700;">زمان ثبت</span>
                <span style="font-size: 13px; font-weight: 800; color: #8E2226;">dnBlockWhen</span>
              </div>
            </div>
            <div style="background: #fff; border: 1px solid #F0C9C9; border-radius: 13px; padding: 13px 15px; display: flex; flex-direction: column; gap: 6px;">
              <span style="font-size: 11.5px; color: #B0797B; font-weight: 700;">توضیح دقیق مدیر</span>
              <span style="font-size: 12.5px; color: #8C3236; line-height: 2.1; text-wrap: pretty;">dnBlockNote</span>
            </div>
          </div>
        

        
          <div style="background: #FFF8EC; border: 1.5px solid #F0D49A; border-radius: 18px; padding: 18px 20px; display: flex; flex-direction: column; gap: 10px;">
            <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
              <span style="font-size: 17px; color: #A2600C;">⏸</span>
              <span style="font-size: 14.5px; font-weight: 800; color: #8A5200;">تعهدهای این خیر به مدت ۳ ماه معلق شده است</span>
              <button onClick="dnUnsuspend" style="margin-inline-start: auto; height: 38px; padding: 0 14px; border: 1.5px solid #F0D49A; border-radius: 11px; background: #fff; color: #8A5200; font-size: 12px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">رفع تعلیق</button>
            </div>
            <span style="font-size: 12.5px; color: #8A5200; line-height: 2;">دلیل: dnSuspendReason — توسط dnSuspendBy — dnSuspendWhen</span>
            <span style="font-size: 12.5px; color: #8A5200; line-height: 2.1; text-wrap: pretty;">dnSuspendNote</span>
          </div>
        

        
          <div style="background: #F7FBF9; border: 1.5px solid #BFE3D0; border-radius: 18px; padding: 18px 20px; display: flex; flex-direction: column; gap: 12px;">
            <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
              <span style="font-size: 17px; color: #12805A;">⇄</span>
              <span style="font-size: 14.5px; font-weight: 800; color: #0F6B4C;">پرونده‌های منتقل‌شده به این خیر</span>
            </div>
            <div class="sc-for" list="dnTrIn" as="t" hint-placeholder-count="1" data-sc="for">
              <div style="background: #fff; border: 1px solid #BFE3D0; border-radius: 14px; padding: 14px 16px; display: flex; flex-direction: column; gap: 9px;">
                <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
                  <span style="font-size: 12.5px; font-weight: 800; color: #0F6B4C;">t.countLabel</span>
                  <span style="font-size: 11.5px; color: #9AA0A8; margin-inline-start: auto;">منتقل‌شده t.when — توسط t.by</span>
                </div>
                <div class="sc-for" list="t.cases" as="c" hint-placeholder-count="2" data-sc="for">
                  <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap; background: #FBFBFC; border: 1px solid #F0F1F3; border-radius: 12px; padding: 10px 12px;">
                    <span style="flex: 0 0 24px; width: 24px; height: 24px; border-radius: 8px; background: #F7FBF9; color: #12805A; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 800;">c.num</span>
                    <span style="font-size: 12.5px; font-weight: 700;">c.needy</span>
                    <span style="font-size: 11.5px; color: #8A9099;">c.code</span>
                    <span style="font-size: 11px; font-weight: 800; background: #EAF7F1; color: #12805A; padding: 5px 10px; border-radius: 9px; margin-inline-start: auto;">منتقل شده</span>
                  </div>
                </div>
                <div style="background: #FBFBFC; border: 1px solid #F0F1F3; border-radius: 12px; padding: 11px 13px; display: flex; flex-direction: column; gap: 5px;">
                  <span style="font-size: 11.5px; color: #8A9099; font-weight: 700;">دلیل و توضیح انتقال</span>
                  <span style="font-size: 12.5px; color: #4B5158; line-height: 2.1; text-wrap: pretty;">t.reason</span>
                </div>
              </div>
            </div>
          </div>
        

        
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px 20px; display: flex; flex-direction: column; gap: 11px;">
            <span style="font-size: 14px; font-weight: 800;">پرونده‌های واگذارشده از این خیر</span>
            <div class="sc-for" list="dnTrOut" as="t" hint-placeholder-count="1" data-sc="for">
              <div style="border: 1px solid #EFF0F2; border-radius: 14px; padding: 13px 15px; display: flex; flex-direction: column; gap: 8px;">
                <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
                  <span style="font-size: 12.5px; font-weight: 800;">t.countLabel</span>
                  <span style="font-size: 11.5px; color: #9AA0A8; margin-inline-start: auto;">t.when — توسط t.by</span>
                </div>
                <div class="sc-for" list="t.cases" as="c" hint-placeholder-count="2" data-sc="for">
                  <span style="font-size: 12px; color: #5A6169; line-height: 2;">c.num. c.needy — c.code</span>
                </div>
                <span style="font-size: 12.5px; color: #4B5158; line-height: 2.1; text-wrap: pretty;">t.reason</span>
              </div>
            </div>
          </div>
        

        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; gap: 20px; flex-wrap: wrap; align-items: center;">
          <div style="flex: 0 0 76px; width: 76px; height: 76px; border-radius: 22px; background: #FEF1EC; color: #D8420F; display: flex; align-items: center; justify-content: center; font-size: 20px; font-weight: 800; position: relative;">
            dp.initials
            <span style="position: absolute; bottom: -4px; left: -4px; width: 22px; height: 22px; border-radius: 50%; background: #1E9E6A; border: 2.5px solid #fff; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 10px;">✓</span>
          </div>
          <div style="display: flex; flex-direction: column; gap: 8px; min-width: 0; flex: 1 1 240px;">
            <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
              <span style="font-size: 17px; font-weight: 800;">dp.name</span>
              <span style="font-size: 11.5px; font-weight: 700; background: #EAF7F1; color: #12805A; padding: 4px 10px; border-radius: 20px;">dp.mode</span>
              <span style="font-size: 11.5px; font-weight: 700; background: #FEF1EC; color: #D8420F; padding: 4px 10px; border-radius: 20px;">خیر سطح طلایی</span>
              <span style="font-size: 11.5px; font-weight: 700; background: #F1F2F4; color: #5A6169; padding: 4px 10px; border-radius: 20px;">شناسه DN-۱۰۲۴</span>
            </div>
            <div style="font-size: 12.5px; color: #787F88; line-height: 1.9;">dp.phone — تهران، سعادت‌آباد — عضو dp.since<br />نرخ پرداخت به‌موقع: <b style="color: #12805A;">۹۴٪</b> — کانال ارجاع: معرفی مسجد محله</div>
          </div>
          <div style="display: flex; gap: 26px; flex-wrap: wrap; margin-inline-start: auto;">
            <div style="display: flex; flex-direction: column; gap: 4px;">
              <span style="font-size: 11.5px; color: #9AA0A8;">مجموع کمک</span>
              <span style="font-size: 20px; font-weight: 800;">dp.total</span>
            </div>
            <div style="display: flex; flex-direction: column; gap: 4px;">
              <span style="font-size: 11.5px; color: #9AA0A8;">تعهد باز</span>
              <span style="font-size: 20px; font-weight: 800; color: #B26A00;">dp.open</span>
            </div>
            <div style="display: flex; flex-direction: column; gap: 4px;">
              <span style="font-size: 11.5px; color: #9AA0A8;">نیازمندان تحت حمایت</span>
              <span style="font-size: 20px; font-weight: 800;">dp.cases</span>
            </div>
            <div style="display: flex; flex-direction: column; gap: 4px;">
              <span style="font-size: 11.5px; color: #9AA0A8;">تا پایان ماه</span>
              <span style="font-size: 20px; font-weight: 800; color: #C43034;">dpMonthEnd</span>
            </div>
          </div>
        </div>

        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
          <div class="sc-for" list="dpTabs" as="t" hint-placeholder-count="6" data-sc="for">
            <div onClick="t.onClick" style="">t.label</div>
          </div>
        </div>

        
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,420px),1fr)); gap: 20px; align-items: start;">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
              <div style="padding: 17px 20px; border-bottom: 1px solid #F0F1F3; display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                <div style="font-size: 15px; font-weight: 800;">موعدهای بعدی — به ترتیب</div>
                <span style="margin-inline-start: auto; font-size: 11.5px; background: #FDECEC; color: #C43034; padding: 4px 10px; border-radius: 20px; font-weight: 700;">dpMonthEndCount مورد تا پایان ماه</span>
              </div>
              <div class="sc-for" list="dpUpcoming" as="u" hint-placeholder-count="5" data-sc="for">
                <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 13px; padding: 14px 20px; border-bottom: 1px solid #F4F5F7;" style-hover="background:#FCFCFD">
                  <span style="">u.when</span>
                  <div style="display: flex; flex-direction: column; gap: 4px; flex: 1 1 150px; min-width: 0;">
                    <span style="font-size: 13.5px; font-weight: 700;">u.needy</span>
                    <span style="font-size: 11.5px; color: #9AA0A8;">u.req — u.date</span>
                  </div>
                  <span style="font-size: 13.5px; font-weight: 800; flex: 0 0 110px;">u.amount</span>
                  <span style="">u.state</span>
                </div>
              </div>
              <div style="padding: 14px 20px; display: flex; gap: 9px; flex-wrap: wrap;">
                <button style="height: 36px; padding: 0 13px; border: 1px solid #EDEEF1; border-radius: 10px; background: #fff; color: #23262B; font-size: 12.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#F5F6F8">یادآور پیامکی برای همه</button>
                <button style="height: 36px; padding: 0 13px; border: 1px solid #EDEEF1; border-radius: 10px; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#F5F6F8">جابه‌جایی موعدها</button>
              </div>
            </div>

            <div style="display: flex; flex-direction: column; gap: 20px;">
              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 14px;">
                <div style="font-size: 15px; font-weight: 800;">سقف بستن پرونده</div>
                <div style="font-size: 12.5px; color: #787F88; line-height: 2; text-wrap: pretty;">اگر مجموع تعهد فعال این خیر از حد تعیین‌شده کمتر شود، پرونده‌های او بسته و ظرفیت برای خیر دیگری آزاد می‌شود؛ درخواست مربوطه هم دوباره در سیستم فعال می‌گردد.</div>
                <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(160px,1fr)); gap: 14px;">
                  <label style="display: flex; flex-direction: column; gap: 8px;">
                    <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">حداقل تعهد ماهانه</span>
                    <div style="position: relative; display: flex;">
                      <input type="text" value="dpCapMin" style="height: 46px; flex: 1; min-width: 0; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; font-size: 13.5px; background: #FBFBFC;" style-focus="border-color:#F4511E;background:#fff" />
                      <span style="position: absolute; left: 12px; top: 0; height: 46px; display: flex; align-items: center; font-size: 12px; color: #A9AEB6;">تومان</span>
                    </div>
                  </label>
                  <label style="display: flex; flex-direction: column; gap: 8px;">
                    <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">پس از چند ماه عدم پرداخت</span>
                    <input type="text" value="dpCapMonths" style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; font-size: 13.5px; background: #FBFBFC;" style-focus="border-color:#F4511E;background:#fff" />
                  </label>
                </div>
                <div onClick="toggleCapAuto" style="display: flex; align-items: center; gap: 11px; cursor: pointer;">
                  <span style=""><span style=""></span></span>
                  <span style="font-size: 12.5px; color: #4E555E;">بستن خودکار پرونده و فعال‌سازی درخواست جانشین</span>
                </div>
                <div style="display: flex; align-items: center; gap: 10px; background: #FFF8F0; border: 1px solid #F7E2CE; border-radius: 14px; padding: 13px 15px;">
                  <span style="color: #B26A00;">◔</span>
                  <div style="font-size: 12.5px; color: #8A6529; line-height: 1.8;">تعهد فعال فعلی ۱۴٫۵ م است — بالاتر از سقف. اگر به زیر ۲ م برسد، ۱ پرونده بسته می‌شود.</div>
                </div>
                <div style="display: flex; gap: 9px; flex-wrap: wrap;">
                  <button style="height: 38px; padding: 0 14px; border: 0; border-radius: 11px; background: #23262B; color: #fff; font-size: 12.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#000">ذخیره قاعده</button>
                  <button style="height: 38px; padding: 0 14px; border: 1px solid #F2C9C9; border-radius: 11px; background: #fff; color: #C43034; font-size: 12.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#FDECEC">بستن دستی همه پرونده‌ها</button>
                </div>
              </div>

              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 14px;">
                <div style="font-size: 15px; font-weight: 800;">تاریخچه فعالیت</div>
                <div class="sc-for" list="dpLogs" as="l" hint-placeholder-count="5" data-sc="for">
                  <div style="display: flex; gap: 12px; align-items: flex-start;">
                    <span style="flex: 0 0 8px; width: 8px; height: 8px; border-radius: 50%; background: #F4511E; margin-top: 6px;"></span>
                    <div style="display: flex; flex-direction: column; gap: 3px;">
                      <span style="font-size: 12.5px; color: #3A4048; line-height: 1.8;">l.what</span>
                      <span style="font-size: 11.5px; color: #9AA0A8;">l.when</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        

        
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
            <div style="padding: 17px 20px; border-bottom: 1px solid #F0F1F3; display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
              <div style="font-size: 15px; font-weight: 800;">نیازمندانی که حمایت می‌کند</div>
              <span style="font-size: 11.5px; color: #9AA0A8;">به ترتیب بیشترین مبلغ کمک — روی هر ردیف بزنید تا پرداخت‌ها باز شود</span>
            </div>
            <div style="display: flex; align-items: center; gap: 14px; padding: 11px 20px; background: #FBFBFC; border-bottom: 1px solid #F0F1F3; font-size: 11.5px; color: #9AA0A8; font-weight: 700;">
              <span style="flex: 1 1 180px; min-width: 0;">نیازمند</span>
              <span style="flex: 0 0 130px;">نوع نیاز</span>
              <span style="flex: 0 0 120px;">الگوی تعهد</span>
              <span style="flex: 0 0 100px;">مدت حمایت</span>
              <span style="flex: 0 0 110px;">مبلغ داده‌شده</span>
              <span style="flex: 0 0 130px;">تامین پرونده</span>
              <span style="flex: 0 0 140px;">وضعیت</span>
              <span style="flex: 0 0 130px;"></span>
            </div>
            <div class="sc-for" list="dpNeedies" as="n" hint-placeholder-count="5" data-sc="for">
              <div style="display: flex; flex-direction: column;">
                <div onClick="n.toggle" style="">
                  <div style="flex: 1 1 180px; min-width: 0; display: flex; flex-direction: column; gap: 4px;">
                    <span style="font-size: 13.5px; font-weight: 700;">n.needy</span>
                    <span style="font-size: 11.5px; color: #9AA0A8;">n.code — n.payCount پرداخت انجام‌شده</span>
                  </div>
                  <span style="flex: 0 0 130px; font-size: 12px; color: #5A6169;">n.type</span>
                  <span style="flex: 0 0 120px; font-size: 12px; color: #787F88;">n.plan</span>
                  <span style="flex: 0 0 100px; font-size: 12.5px; color: #5A6169;">n.months</span>
                  <span style="flex: 0 0 110px; font-size: 14px; font-weight: 800;">n.given</span>
                  <div style="flex: 0 0 130px; display: flex; flex-direction: column; gap: 5px;">
                    <div style="height: 5px; background: #F2F3F5; border-radius: 5px; overflow: hidden;"><span style=""></span></div>
                    <span style="font-size: 11px; color: #9AA0A8;">n.pctLabel</span>
                  </div>
                  <span style="flex: 0 0 140px;"><span style="">n.state</span></span>
                  <span style="flex: 0 0 130px; font-size: 12.5px; font-weight: 700; color: #F4511E;">n.toggleLabel</span>
                </div>
                <div style="">
                  
                    <span style="font-size: 11.5px; color: #9AA0A8; font-weight: 700;">اقدام مدیر:</span>
                    <button onClick="n.onTransferSite" style="height: 34px; padding: 0 12px; border: 1.5px solid #C9DDF8; border-radius: 10px; background: #fff; color: #144A9C; font-size: 12px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;" style-hover="background:#EAF2FE">↗ انتقال به سایت برای حامی جدید</button>
                    <button onClick="n.onTransferDonor" style="height: 34px; padding: 0 12px; border: 1.5px solid #E3E6EA; border-radius: 10px; background: #fff; color: #23262B; font-size: 12px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;" style-hover="background:#F5F6F8">⇄ انتقال به خیر دیگر</button>
                  
                  
                    <div style="flex: 1 1 100%; display: flex; flex-direction: column; gap: 7px; background: #fff; border: 1.5px dashed #DDE0E4; border-radius: 13px; padding: 12px 14px;">
                      <div style="display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
                        <span style="font-size: 11.5px; font-weight: 800; background: #F2F3F5; border: 1px solid #E3E6EA; color: #5A6169; padding: 5px 11px; border-radius: 20px;">↗ منتقل شده — حمایت این خیر پایان یافته</span>
                        <span style="font-size: 11.5px; font-weight: 700; color: #787F88;">n.trFrozenTo</span>
                      </div>
                      <span style="font-size: 12px; font-weight: 700; color: #4B5158; line-height: 1.95; text-wrap: pretty;">n.trFrozenLine</span>
                      <span style="font-size: 11.5px; color: #8A9099; line-height: 1.9; text-wrap: pretty;">n.transferLine</span>
                      <span style="font-size: 11.5px; color: #9AA0A8; line-height: 1.9; text-wrap: pretty;">n.transferNote</span>
                    </div>
                  
                </div>
                
                  <div style="background: #FBFBFC; border-bottom: 1px solid #F0F1F3;">
                    <div style="display: flex; align-items: center; gap: 14px; padding: 10px 20px; font-size: 11.5px; color: #9AA0A8; font-weight: 700; border-bottom: 1px solid #F0F1F3;">
                      <span style="flex: 0 0 140px;">تاریخ پرداخت</span>
                      <span style="flex: 0 0 130px;">مبلغ</span>
                      <span style="flex: 0 0 120px;">روش</span>
                      <span style="flex: 0 0 110px;">کد پیگیری</span>
                      <span style="flex: 1 1 140px; min-width: 0;">وضعیت</span>
                    </div>
                    <div class="sc-for" list="n.pays" as="p" hint-placeholder-count="3" data-sc="for">
                      <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 14px; padding: 12px 20px; border-bottom: 1px solid #F1F2F4;">
                        <span style="flex: 0 0 140px; font-size: 12.5px; color: #5A6169;">p.date</span>
                        <span style="flex: 0 0 130px; font-size: 13px; font-weight: 800;">p.amount</span>
                        <span style="flex: 0 0 120px; font-size: 12px; color: #5A6169;">p.way</span>
                        <span style="flex: 0 0 110px; font-size: 12px; color: #9AA0A8;">p.ref</span>
                        <span style="flex: 1 1 140px; min-width: 0;"><span style="">p.state</span></span>
                      </div>
                    </div>
                  </div>
                
              </div>
            </div>
          </div>
        

        
          <div style="display: flex; flex-direction: column; gap: 16px;">
            <div class="sc-for" list="dpMonths" as="m" hint-placeholder-count="4" data-sc="for">
              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
                <div style="padding: 16px 20px; display: flex; align-items: center; gap: 16px; flex-wrap: wrap; border-bottom: 1px solid #F0F1F3; background: #FBFBFC;">
                  <div style="font-size: 14.5px; font-weight: 800;">m.title</div>
                  <span style="font-size: 12.5px; color: #787F88;">تعهد: <b style="color: #23262B;">m.due</b></span>
                  <span style="font-size: 12.5px; color: #787F88;">پرداخت‌شده: <b style="color: #12805A;">m.paid</b></span>
                  <span style="margin-inline-start: auto; font-size: 12.5px; font-weight: 800;">m.rate تحقق</span>
                </div>
                <div class="sc-for" list="m.rows" as="r" hint-placeholder-count="4" data-sc="for">
                  <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 13px; padding: 13px 20px; border-bottom: 1px solid #F4F5F7;">
                    <span style="flex: 1 1 160px; min-width: 0; font-size: 13px; font-weight: 700;">r.needy</span>
                    <span style="flex: 0 0 120px; font-size: 13px; font-weight: 800;">r.amount</span>
                    <span style="flex: 0 0 110px; font-size: 12.5px; color: #5A6169;">r.date</span>
                    <span style="">r.state</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        

        
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
            <div style="padding: 17px 20px; border-bottom: 1px solid #F0F1F3; display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
              <div style="font-size: 15px; font-weight: 800;">همه تراکنش‌ها</div>
              <span style="margin-inline-start: auto; font-size: 12px; color: #F4511E; font-weight: 700; cursor: pointer;">خروجی اکسل</span>
            </div>
            <div style="display: flex; align-items: center; gap: 14px; padding: 11px 20px; background: #FBFBFC; border-bottom: 1px solid #F0F1F3; font-size: 11.5px; color: #9AA0A8; font-weight: 700;">
              <span style="flex: 0 0 130px;">تاریخ</span>
              <span style="flex: 1 1 160px; min-width: 0;">نیازمند</span>
              <span style="flex: 0 0 130px;">مبلغ</span>
              <span style="flex: 0 0 120px;">روش</span>
              <span style="flex: 0 0 110px;">کد پیگیری</span>
              <span style="flex: 0 0 150px;">وضعیت</span>
            </div>
            <div class="sc-for" list="dpTxRows" as="t" hint-placeholder-count="7" data-sc="for">
              <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 14px; padding: 13px 20px; border-bottom: 1px solid #F4F5F7;" style-hover="background:#FCFCFD">
                <span style="flex: 0 0 130px; font-size: 12.5px; color: #5A6169;">t.date</span>
                <span style="flex: 1 1 160px; min-width: 0; font-size: 13px; font-weight: 700;">t.needy</span>
                <span style="flex: 0 0 130px; font-size: 13px; font-weight: 800;">t.amount</span>
                <span style="flex: 0 0 120px; font-size: 12px; color: #5A6169;">t.way</span>
                <span style="flex: 0 0 110px; font-size: 12px; color: #9AA0A8;">t.ref</span>
                <span style="flex: 0 0 150px;"><span style="">t.state</span></span>
              </div>
            </div>
          </div>
        

        
          <div style="display: flex; flex-direction: column; gap: 14px;">
            <div class="sc-for" list="dpTickets" as="t" hint-placeholder-count="3" data-sc="for">
              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px 20px; display: flex; flex-direction: column; gap: 10px;">
                <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                  <span style="font-size: 11.5px; color: #9AA0A8; font-weight: 700;">t.id</span>
                  <span style="font-size: 14px; font-weight: 800;">t.subject</span>
                  <span style="">t.state</span>
                  <span style="margin-inline-start: auto; font-size: 11.5px; color: #9AA0A8;">t.when</span>
                </div>
                <div style="font-size: 13px; color: #3A4048; line-height: 2; text-wrap: pretty;">t.msg</div>
                <div style="display: flex; gap: 9px; flex-wrap: wrap;">
                  <button style="height: 34px; padding: 0 13px; border: 1px solid #EDEEF1; border-radius: 10px; background: #fff; color: #23262B; font-size: 12.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#F5F6F8">مشاهده گفتگو</button>
                  <button style="height: 34px; padding: 0 13px; border: 1px solid #EDEEF1; border-radius: 10px; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#F5F6F8">پاسخ سریع</button>
                </div>
              </div>
            </div>
          </div>
        

        
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,380px),1fr)); gap: 20px; align-items: start;">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 22px; display: flex; flex-direction: column; gap: 16px;">
              <div style="font-size: 15px; font-weight: 800;">اطلاعات خیر</div>
              <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(190px,1fr)); gap: 14px;">
                <label style="display: flex; flex-direction: column; gap: 8px;">
                  <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">نام و نام خانوادگی</span>
                  <input type="text" value="dp.name" style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; font-size: 13.5px; background: #FBFBFC;" style-focus="border-color:#F4511E;background:#fff" />
                </label>
                <label style="display: flex; flex-direction: column; gap: 8px;">
                  <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">شماره موبایل</span>
                  <input type="text" value="dp.phone" style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; font-size: 13.5px; background: #FBFBFC;" style-focus="border-color:#F4511E;background:#fff" />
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
              <label style="display: flex; flex-direction: column; gap: 8px;">
                <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">یادداشت داخلی</span>
                <input type="text" placeholder="مثلاً ترجیح می‌دهد فقط پرونده‌های مسکن بردارد" style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; font-size: 13.5px; background: #FBFBFC;" style-focus="border-color:#F4511E;background:#fff" />
              </label>
              <button style="align-self: flex-start; height: 42px; padding: 0 18px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13.5px; font-weight: 700; cursor: pointer;" style-hover="background:#DE4514">ذخیره تغییرات</button>
            </div>

            <div style="display: flex; flex-direction: column; gap: 20px;">
              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 13px;">
                <div style="font-size: 15px; font-weight: 800;">مدارک و پیوست‌ها</div>
                <div style="display: flex; align-items: center; gap: 12px; border: 1px solid #F0F1F3; border-radius: 13px; padding: 12px 14px;">
                  <span style="width: 22px; height: 22px; border-radius: 7px; background: #1E9E6A; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 800;">✓</span>
                  <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
                    <span style="font-size: 13px; font-weight: 700;">تعهدنامه حمایت ماهانه.pdf</span>
                    <span style="font-size: 11.5px; color: #9AA0A8;">امضا شده — ۵ دی ۱۴۰۴</span>
                  </div>
                  <span style="margin-inline-start: auto; font-size: 12px; color: #F4511E; font-weight: 700; cursor: pointer;">مشاهده</span>
                </div>
                <div style="border: 1.5px dashed #DDE0E4; border-radius: 13px; padding: 14px; text-align: center; font-size: 12.5px; font-weight: 700; color: #8A9099; cursor: pointer;" style-hover="border-color:#F4511E;color:#D8420F">＋ افزودن پیوست</div>
              </div>

              <div style="background: #1B1E23; border-radius: 18px; padding: 20px; color: #fff; display: flex; flex-direction: column; gap: 12px;">
                <div style="font-size: 14px; font-weight: 800;">اقدامات مدیریتی</div>
                <div style="font-size: 12px; color: rgba(255,255,255,.6); line-height: 2;">تعلیق موقت تعهدها، انتقال پرونده‌ها به خیر دیگر یا بستن کامل حمایت و دسترسی.</div>
                <div style="display: flex; gap: 9px; flex-wrap: wrap;">
                  <button onClick="dnOpenSuspend" style="height: 38px; padding: 0 14px; border: 1px solid rgba(255,255,255,.18); border-radius: 11px; background: transparent; color: #fff; font-size: 12.5px; font-weight: 700; white-space: nowrap; cursor: pointer; font-family: inherit;">تعلیق ۳ ماهه</button>
                  <button onClick="dnOpenTransfer" style="height: 38px; padding: 0 14px; border: 1px solid rgba(255,255,255,.18); border-radius: 11px; background: transparent; color: #fff; font-size: 12.5px; font-weight: 700; white-space: nowrap; cursor: pointer; font-family: inherit;">انتقال پرونده‌ها</button>
                  <button onClick="dnOpenBlock" style="height: 38px; padding: 0 14px; border: 0; border-radius: 11px; background: #E5484D; color: #fff; font-size: 12.5px; font-weight: 700; white-space: nowrap; cursor: pointer; font-family: inherit;">پایان حمایت و بستن دسترسی</button>
                </div>
              </div>

              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 13px;">
                <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
                  <span style="font-size: 15px; font-weight: 800;">یادداشت مدیریتی این خیر</span>
                  <span style="font-size: 11px; font-weight: 800; background: #F1F2F4; color: #5A6169; padding: 5px 10px; border-radius: 20px; white-space: nowrap;">فقط برای مدیریت — خیر نمی‌بیند</span>
                </div>
                <span style="font-size: 12.5px; color: #787F88; line-height: 2; text-wrap: pretty;">این یادداشت‌ها در پنل خیر و هیچ گزارش عمومی نمایش داده نمی‌شوند و فقط برای پرسنل مجمع قابل مشاهده است.</span>
                <textarea rows="3" value="dnNoteValue" onChange="onDnNote" placeholder="مثلاً: تماس تلفنی گرفته شد؛ گفت تا شهریور توان پرداخت ندارد." style="border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 12px 14px; font-size: 13px; line-height: 2.1; resize: vertical; font-family: inherit;"></textarea>
                <button onClick="dnSaveNote" style="">dnSaveNoteLabel</button>
                <span style="font-size: 11.5px; color: #9AA0A8; font-weight: 700;">dnNotesCount</span>
                <div class="sc-for" list="dnNotes" as="n" hint-placeholder-count="0" data-sc="for">
                  <div style="background: #FBFBFC; border: 1px solid #EFF0F2; border-radius: 14px; padding: 13px 15px; display: flex; flex-direction: column; gap: 7px;">
                    <div style="display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
                      <span style="font-size: 12.5px; font-weight: 800;">n.who</span>
                      <span style="font-size: 10.5px; font-weight: 800; background: #F1F2F4; color: #7A828B; padding: 4px 9px; border-radius: 8px;">یادداشت داخلی</span>
                      <span style="font-size: 11.5px; color: #9AA0A8; margin-inline-start: auto;">n.when</span>
                    </div>
                    <span style="font-size: 12.5px; color: #4B5158; line-height: 2.1; text-wrap: pretty;">n.text</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        

      </div>
    </main>
  </div>

  
    <div style="position: fixed; inset: 0; z-index: 93; display: flex; align-items: center; justify-content: center; padding: 20px;">
      <div onClick="dbClose" style="position: absolute; inset: 0; background: rgba(15,17,20,.62);"></div>
      <div style="position: relative; width: min(600px,100%); max-height: 100%; overflow-y: auto; background: #fff; border-radius: 22px; box-shadow: 0 40px 80px -30px rgba(0,0,0,.6);">
        <div style="padding: 18px 22px; border-bottom: 1px solid #EFF0F2; display: flex; align-items: center; gap: 12px; position: sticky; top: 0; background: #fff; z-index: 2;">
          <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
            <span style="font-size: 11.5px; font-weight: 800; color: #C43034;">dp.name — dp.mode</span>
            <span style="font-size: 17px; font-weight: 800; letter-spacing: -.4px;">پایان حمایت و بستن دسترسی خیر</span>
          </div>
          <div onClick="dbClose" style="margin-inline-start: auto; flex: 0 0 34px; width: 34px; height: 34px; border: 1px solid #EDEEF1; border-radius: 11px; display: flex; align-items: center; justify-content: center; color: #6B7280; cursor: pointer;">✕</div>
        </div>
        <div style="padding: 20px 22px 26px; display: flex; flex-direction: column; gap: 16px;">
          <span style="font-size: 13px; color: #5A6169; line-height: 2.1; text-wrap: pretty;">با بستن دسترسی، ورود این خیر به پنل مسدود می‌شود، تعهدهای باز او لغو و پرونده‌هایش برای جذب حامی جدید آزاد می‌شوند. دلیل، توضیح، نام شما و زمان دقیق ثبت و در فهرست خیرین نمایش داده می‌شود.</span>

          <div style="display: flex; flex-direction: column; gap: 9px;">
            <span style="font-size: 13px; font-weight: 800; color: #8E2226;">۱ — دلیل بستن دسترسی (الزامی، از دلایل تنظیمات)</span>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <div class="sc-for" list="dbReasons" as="o" hint-placeholder-count="6" data-sc="for">
                <div onClick="o.onClick" style="">
                  <span style="">o.mark</span>
                  <span style="font-size: 13px; font-weight: 700; min-width: 0;">o.label</span>
                </div>
              </div>
            </div>
            <button onClick="dbGoSettings" style="align-self: flex-start; height: 34px; padding: 0 11px; border: 1px solid #EDEEF1; border-radius: 10px; background: #fff; color: #5A6169; font-size: 11.5px; font-weight: 700; cursor: pointer; font-family: inherit; white-space: nowrap;">مدیریت این فهرست در تنظیمات ↗</button>
          </div>

          <div style="display: flex; flex-direction: column; gap: 7px; border-top: 1px solid #F2F3F5; padding-top: 14px;">
            <label style="font-size: 13px; font-weight: 800; color: #4B5158;">۲ — توضیح دقیق (الزامی — حداقل ۲۵ نویسه)</label>
            <textarea value="dbNoteValue" onChange="dbOnNote" placeholder="چه اتفاقی افتاد، چه بررسی‌هایی انجام شد و چرا دسترسی بسته می‌شود…" style="min-height: 104px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 11px 13px; font-size: 13px; font-family: inherit; line-height: 2; resize: vertical;"></textarea>
            <span style="">dbNoteHint</span>
          </div>

          <label style="display: flex; gap: 10px; align-items: flex-start; background: #FEF5F5; border: 1px solid #F0C9C9; border-radius: 13px; padding: 13px 15px; cursor: pointer;">
            <input type="checkbox" checked="dbConfirm" onChange="dbToggleConfirm" style="margin-top: 4px;" />
            <span style="font-size: 12px; color: #8E2226; line-height: 2;">تأیید می‌کنم بستن دسترسی این خیر به نام من ثبت می‌شود و تعهدهای باز او لغو می‌گردد.</span>
          </label>

          <button onClick="dbSubmit" style="">dbSubmitLabel</button>
        </div>
      </div>
    </div>
  

  
    <div style="position: fixed; inset: 0; z-index: 93; display: flex; align-items: center; justify-content: center; padding: 20px;">
      <div onClick="suClose" style="position: absolute; inset: 0; background: rgba(15,17,20,.62);"></div>
      <div style="position: relative; width: min(560px,100%); max-height: 100%; overflow-y: auto; background: #fff; border-radius: 22px; box-shadow: 0 40px 80px -30px rgba(0,0,0,.6);">
        <div style="padding: 18px 22px; border-bottom: 1px solid #EFF0F2; display: flex; align-items: center; gap: 12px; position: sticky; top: 0; background: #fff; z-index: 2;">
          <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
            <span style="font-size: 11.5px; font-weight: 800; color: #A2600C;">dp.name</span>
            <span style="font-size: 17px; font-weight: 800; letter-spacing: -.4px;">تعلیق ۳ ماهه تعهدها</span>
          </div>
          <div onClick="suClose" style="margin-inline-start: auto; flex: 0 0 34px; width: 34px; height: 34px; border: 1px solid #EDEEF1; border-radius: 11px; display: flex; align-items: center; justify-content: center; color: #6B7280; cursor: pointer;">✕</div>
        </div>
        <div style="padding: 20px 22px 26px; display: flex; flex-direction: column; gap: 15px;">
          <span style="font-size: 13px; color: #5A6169; line-height: 2.1;">در دوره تعلیق، موعدهای این خیر یادآوری نمی‌شود و پرونده‌های او برای حامی جایگزین علامت‌گذاری می‌شوند؛ اولویت بازگشت با خودِ اوست.</span>
          <div style="display: flex; flex-direction: column; gap: 9px;">
            <span style="font-size: 12.5px; font-weight: 800; color: #4B5158;">دلیل تعلیق (الزامی)</span>
            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
              <div class="sc-for" list="suReasons" as="o" hint-placeholder-count="5" data-sc="for">
                <button onClick="o.onClick" style="">o.label</button>
              </div>
            </div>
          </div>
          <div style="display: flex; flex-direction: column; gap: 7px;">
            <label style="font-size: 12.5px; font-weight: 800; color: #4B5158;">توضیح تعلیق (الزامی — حداقل ۲۰ نویسه)</label>
            <textarea value="suNoteValue" onChange="suOnNote" placeholder="نتیجه تماس یا توافق با خیر و شرط بازگشت…" style="min-height: 90px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 11px 13px; font-size: 13px; font-family: inherit; line-height: 2; resize: vertical;"></textarea>
            <span style="">suNoteHint</span>
          </div>
          <label style="display: flex; gap: 10px; align-items: flex-start; background: #FFF8EC; border: 1px solid #F0D49A; border-radius: 13px; padding: 13px 15px; cursor: pointer;">
            <input type="checkbox" checked="suConfirm" onChange="suToggleConfirm" style="margin-top: 4px;" />
            <span style="font-size: 12px; color: #8A5200; line-height: 2;">تأیید می‌کنم تعلیق ۳ ماهه به نام من در پرونده این خیر ثبت شود.</span>
          </label>
          <button onClick="suSubmit" style="">suSubmitLabel</button>
        </div>
      </div>
    </div>
  

  
    <div style="position: fixed; inset: 0; z-index: 93; display: flex; align-items: center; justify-content: center; padding: 20px;">
      <div onClick="trClose" style="position: absolute; inset: 0; background: rgba(15,17,20,.62);"></div>
      <div style="position: relative; width: min(620px,100%); max-height: 100%; overflow-y: auto; background: #fff; border-radius: 22px; box-shadow: 0 40px 80px -30px rgba(0,0,0,.6);">
        <div style="padding: 18px 22px; border-bottom: 1px solid #EFF0F2; display: flex; align-items: center; gap: 12px; position: sticky; top: 0; background: #fff; z-index: 2;">
          <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
            <span style="font-size: 11.5px; font-weight: 800; color: #D8420F;">trStepLabel</span>
            <span style="font-size: 17px; font-weight: 800; letter-spacing: -.4px;">انتقال پرونده‌های dp.name</span>
          </div>
          <div onClick="trClose" style="margin-inline-start: auto; flex: 0 0 34px; width: 34px; height: 34px; border: 1px solid #EDEEF1; border-radius: 11px; display: flex; align-items: center; justify-content: center; color: #6B7280; cursor: pointer;">✕</div>
        </div>
        <div style="padding: 20px 22px 26px; display: flex; flex-direction: column; gap: 15px;">
          
            <div style="display: flex; flex-direction: column; gap: 11px;">
              <span style="font-size: 13px; color: #5A6169; line-height: 2.1;">هر پرونده جداگانه منتقل می‌شود — پرونده‌هایی را که باید به خیر دیگری برود انتخاب کنید.</span>
              <div class="sc-for" list="trCaseItems" as="c" hint-placeholder-count="4" data-sc="for">
                <div onClick="c.onClick" style="">
                  <span style="">c.mark</span>
                  <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0; flex: 1 1 150px;">
                    <span style="font-size: 13.5px; font-weight: 800;">c.needy</span>
                    <span style="font-size: 11.5px; color: #9AA0A8;">c.code — c.plan</span>
                  </div>
                </div>
              </div>
              <span style="font-size: 12px; font-weight: 700; color: #8A9099;">trCountNote</span>
              <button onClick="trNext" style="">trNextLabel</button>
            </div>
          

          
            <div style="display: flex; flex-direction: column; gap: 11px;">
              <span style="font-size: 13px; color: #5A6169; line-height: 2.1;">پرونده‌های انتخاب‌شده به کدام خیر منتقل شود؟</span>
              <div class="sc-for" list="trTargets" as="t" hint-placeholder-count="6" data-sc="for">
                <div onClick="t.onClick" style="">t.label</div>
              </div>
              <div style="display: flex; gap: 9px; flex-wrap: wrap;">
                <button onClick="trNext" style="">trNextLabel</button>
                <button onClick="trPrev" style="height: 50px; padding: 0 16px; border: 1.5px solid #E3E6EA; border-radius: 13px; background: #fff; color: #5A6169; font-size: 13px; font-weight: 700; cursor: pointer; font-family: inherit;">← گام قبل</button>
              </div>
            </div>
          

          
            <div style="display: flex; flex-direction: column; gap: 13px;">
              <div style="background: #FBFBFC; border: 1px solid #EFF0F2; border-radius: 14px; padding: 14px; display: flex; flex-direction: column; gap: 7px;">
                <span style="font-size: 12.5px; font-weight: 800;">خیر جدید: trToLabel</span>
                <span style="font-size: 12px; color: #8A9099; font-weight: 700;">trCountNote</span>
              </div>
              <div style="display: flex; flex-direction: column; gap: 7px;">
                <label style="font-size: 12.5px; font-weight: 800; color: #4B5158;">دلیل و توضیح انتقال (الزامی — حداقل ۲۰ نویسه)</label>
                <textarea value="trNoteValue" onChange="onTrNote" placeholder="چرا این پرونده‌ها منتقل می‌شوند و چه توافقی با خیر جدید انجام شده است…" style="min-height: 100px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 11px 13px; font-size: 13px; font-family: inherit; line-height: 2; resize: vertical;"></textarea>
                <span style="">trNoteHint</span>
              </div>
              <span style="font-size: 11.5px; color: #9AA0A8; line-height: 1.9;">این انتقال با نام شما، زمان دقیق و همین توضیح، در پروفایل خیر جدید و پروفایل خیر فعلی ثبت می‌شود.</span>
              <div style="display: flex; gap: 9px; flex-wrap: wrap;">
                <button onClick="trSubmit" style="">trSubmitLabel</button>
                <button onClick="trPrev" style="height: 54px; padding: 0 16px; border: 1.5px solid #E3E6EA; border-radius: 13px; background: #fff; color: #5A6169; font-size: 13px; font-weight: 700; cursor: pointer; font-family: inherit;">← گام قبل</button>
              </div>
            </div>
          
        </div>
      </div>
    </div>
</div>