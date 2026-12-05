<div class="dy-design-root">
<div style="display: flex; flex-direction: column; gap: 18px;">
          <div style="display: flex; gap: 14px; flex-wrap: wrap; align-items: flex-end;">
            <div style="display: flex; flex-direction: column; gap: 8px;">
              <span style="font-size: 12.5px; font-weight: 800; color: #D8420F;">گزارش مالی ماهانه</span>
              <h2 style="margin: 0; font-size: clamp(20px,2.8vw,29px); font-weight: 800; letter-spacing: -.7px;">آنچه در month جمع شد و به کجا رسید</h2>
            </div>
            <select value="month" onChange="onMonth" style="margin-inline-start: auto; height: 46px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 14px; font-size: 13.5px; font-weight: 700; background: #fff; color: #23262B;">
              <div class="sc-for" list="months" as="m" hint-placeholder-count="6" data-sc="for">
                <option value="m">m</option>
              </div>
            </select>
          </div>

          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,200px),1fr)); gap: 12px;">
            <div class="sc-for" list="monthCards" as="c" hint-placeholder-count="4" data-sc="for">
              <div style="">
                <span style="font-size: 11.5px; color: #8A9099;">c.label</span>
                <span style="">c.value</span>
                <span style="font-size: 11.5px; color: #9AA0A8;">c.note</span>
              </div>
            </div>
          </div>

          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,320px),1fr)); gap: 16px; align-items: start;">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 20px; padding: 20px; display: flex; flex-direction: column; gap: 16px;">
              <div style="display: flex; flex-direction: column; gap: 4px;">
                <span style="font-size: 16px; font-weight: 800;">تخصیص کمک‌ها به گروه‌های نیاز</span>
                <span style="font-size: 12px; color: #9AA0A8;">سهم هر گروه از کل مبلغ تحویل‌شده در month</span>
              </div>
              <div class="sc-for" list="allocation" as="a" hint-placeholder-count="7" data-sc="for">
                <div style="display: flex; flex-direction: column; gap: 7px;">
                  <div style="display: flex; justify-content: space-between; gap: 10px; font-size: 13px; flex-wrap: wrap;">
                    <span style="font-weight: 700; color: #23262B;">a.label</span>
                    <span style="font-weight: 800; color: #D8420F; white-space: nowrap;">a.amount — a.pctLabel</span>
                  </div>
                  <div style="height: 9px; background: #F2F3F5; border-radius: 6px; overflow: hidden;"><span style=""></span></div>
                </div>
              </div>
            </div>

            <div style="display: flex; flex-direction: column; gap: 16px;">
              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 20px; padding: 20px; display: flex; flex-direction: column; gap: 14px;">
                <span style="font-size: 16px; font-weight: 800;">منابع ورودی month</span>
                <div class="sc-for" list="sources" as="s" hint-placeholder-count="4" data-sc="for">
                  <div style="display: flex; align-items: center; gap: 12px; padding: 13px 14px; border: 1px solid #F0F1F3; border-radius: 15px;">
                    <div style="flex: 0 0 34px; width: 34px; height: 34px; border-radius: 11px; background: #FEF1EC; color: #D8420F; display: flex; align-items: center; justify-content: center; font-size: 14px;">s.icon</div>
                    <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
                      <span style="font-size: 13px; font-weight: 800;">s.label</span>
                      <span style="font-size: 11px; color: #9AA0A8;">s.note</span>
                    </div>
                    <span style="margin-inline-start: auto; font-size: 13.5px; font-weight: 800; white-space: nowrap;">s.amount</span>
                  </div>
                </div>
              </div>
              <div style="background: #F7FBF9; border: 1px solid #DFF0E7; border-radius: 20px; padding: 20px; display: flex; flex-direction: column; gap: 10px;">
                <span style="font-size: 14.5px; font-weight: 800; color: #12805A;">تفکیک دو حساب</span>
                <span style="font-size: 12.5px; color: #3F6B57; line-height: 2.1;">کمک‌های پرونده‌ای و صندوق هزینه‌های اداری دو حساب بانکی مجزا دارند. در سامانه هیچ مسیری برای انتقال از حساب پرونده‌ها به حساب اداری وجود ندارد و این تفکیک در هر دوره حسابرسی بررسی می‌شود.</span>
              </div>
            </div>
          </div>

          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 20px; overflow: hidden;">
            <div style="padding: 16px 20px; border-bottom: 1px solid #F0F1F3; display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
              <span style="font-size: 16px; font-weight: 800;">پرونده‌های تحویل‌شده در month</span>
              <span style="margin-inline-start: auto; font-size: 12px; color: #9AA0A8;">هر ردیف رسید و مستند تحویل دارد</span>
            </div>
            <div class="sc-for" list="delivered" as="d" hint-placeholder-count="6" data-sc="for">
              <div style="">
                <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0; flex: 1 1 220px;">
                  <span style="font-size: 13.5px; font-weight: 800;">d.title</span>
                  <span style="font-size: 11.5px; color: #9AA0A8;">d.code — d.city — تحویل d.date</span>
                </div>
                <span style="font-size: 12px; color: #5A6169; white-space: nowrap;">d.to</span>
                <span style="font-size: 13.5px; font-weight: 800; white-space: nowrap;">d.amount</span>
              </div>
            </div>
            <div style="padding: 15px 20px; background: #15181D; color: #fff; display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
              <span style="font-size: 13.5px; font-weight: 800;">جمع تحویل month</span>
              <span style="margin-inline-start: auto; font-size: 15px; font-weight: 800; white-space: nowrap;">deliveredSum</span>
            </div>
          </div>

          <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <button onClick="download" style="height: 52px; padding: 0 20px; border: 0; border-radius: 14px; background: #F4511E; color: #fff; font-size: 14px; font-weight: 800; cursor: pointer;">downloadLabel</button>
            <a href="پنل خیرین دست یاری.dc.html" style="height: 52px; padding: 0 18px; border: 1.5px solid #E3E6EA; border-radius: 14px; background: #fff; color: #23262B; display: flex; align-items: center; font-size: 13.5px; font-weight: 700;">گزارش اختصاصی کمک‌های من</a>
          </div>
        </div>
</div>