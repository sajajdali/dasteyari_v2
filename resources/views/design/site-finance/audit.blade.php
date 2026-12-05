<div class="dy-design-root">
<div style="display: flex; flex-direction: column; gap: 18px;">
          <div style="display: flex; flex-direction: column; gap: 8px;">
            <span style="font-size: 12.5px; font-weight: 800; color: #D8420F;">حسابرسی مستقل</span>
            <h2 style="margin: 0; font-size: clamp(20px,2.8vw,29px); font-weight: 800; letter-spacing: -.7px;">c.auditTitle</h2>
            <p style="margin: 0; font-size: 14.5px; color: #5A6169; line-height: 2.2; max-width: 720px; text-wrap: pretty;">c.auditText</p>
          </div>

          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,300px),1fr)); gap: 16px; align-items: start;">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 20px; padding: 22px; display: flex; flex-direction: column; gap: 16px;">
              <div style="display: flex; gap: 13px; align-items: center; flex-wrap: wrap;">
                <div style="flex: 0 0 48px; width: 48px; height: 48px; border-radius: 15px; background: #F7FBF9; color: #12805A; display: flex; align-items: center; justify-content: center; font-size: 20px; font-weight: 800;">✓</div>
                <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
                  <span style="font-size: 16.5px; font-weight: 800;">آخرین گزارش: نیمه اول ۱۴۰۵</span>
                  <span style="font-size: 12px; color: #9AA0A8;">مؤسسه حسابرسی آگاه‌نگر — منتشرشده ۲۸ مرداد ۱۴۰۵</span>
                </div>
              </div>
              <div style="background: #F7FBF9; border: 1px solid #DFF0E7; border-radius: 16px; padding: 16px; display: flex; flex-direction: column; gap: 7px;">
                <span style="font-size: 13.5px; font-weight: 800; color: #12805A;">اظهارنظر: مقبول، بدون بند شرطی</span>
                <span style="font-size: 12.5px; color: #3F6B57; line-height: 2.1;">صورت‌های مالی مجمع، وضعیت مالی و گردش وجوه را به‌طور منصفانه منعکس می‌کند و تفکیک حساب کمک‌های پرونده‌ای از حساب اداری به‌درستی رعایت شده است.</span>
              </div>
              <div class="sc-for" list="auditChecks" as="a" hint-placeholder-count="5" data-sc="for">
                <div style="display: flex; align-items: flex-start; gap: 11px; padding: 13px 14px; border: 1px solid #F0F1F3; border-radius: 15px;">
                  <span style="color: #12805A; font-weight: 800;">✓</span>
                  <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
                    <span style="font-size: 13px; font-weight: 800;">a.title</span>
                    <span style="font-size: 12px; color: #6B7280; line-height: 2;">a.note</span>
                  </div>
                </div>
              </div>
              <button onClick="download" style="height: 52px; border: 0; border-radius: 14px; background: #F4511E; color: #fff; font-size: 14px; font-weight: 800; cursor: pointer;">downloadLabel</button>
            </div>

            <div style="display: flex; flex-direction: column; gap: 16px;">
              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 20px; overflow: hidden;">
                <div style="padding: 16px 20px; border-bottom: 1px solid #F0F1F3; font-size: 16px; font-weight: 800;">سابقه دوره‌های حسابرسی</div>
                <div class="sc-for" list="auditHistory" as="h" hint-placeholder-count="5" data-sc="for">
                  <div style="">
                    <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0; flex: 1 1 160px;">
                      <span style="font-size: 13px; font-weight: 800;">h.period</span>
                      <span style="font-size: 11.5px; color: #9AA0A8;">h.firm</span>
                    </div>
                    <span style="">h.result</span>
                    <span style="font-size: 12px; font-weight: 700; color: #F4511E; cursor: pointer; white-space: nowrap;">دانلود PDF</span>
                  </div>
                </div>
              </div>
              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 20px; padding: 20px; display: flex; flex-direction: column; gap: 12px;">
                <span style="font-size: 16px; font-weight: 800;">مجوزها و نظارت بیرونی</span>
                <div class="sc-for" list="licenses" as="l" hint-placeholder-count="4" data-sc="for">
                  <div style="display: flex; align-items: center; gap: 12px; padding: 12px 13px; border: 1px solid #F0F1F3; border-radius: 14px;">
                    <div style="flex: 0 0 34px; width: 34px; height: 34px; border-radius: 11px; background: #FEF1EC; color: #D8420F; display: flex; align-items: center; justify-content: center; font-size: 13px;">◆</div>
                    <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
                      <span style="font-size: 12.5px; font-weight: 800;">l.title</span>
                      <span style="font-size: 11px; color: #9AA0A8;">l.meta</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
</div>