<div class="dy-design-root">
<div style="display: flex; flex-direction: column; gap: 16px;">
              <span style="font-size: 13.5px; color: #5A6169; line-height: 2.1;">کد چهاررقمی ارسال‌شده به phoneLabel را وارد کنید.</span>
              <div dir="ltr" style="display: flex; gap: 10px; justify-content: center;">
                <div class="sc-for" list="codeBoxes" as="c" hint-placeholder-count="4" data-sc="for">
                  <input type="text" maxlength="1" value="c.value" onChange="c.onChange" style="width: 56px; height: 62px; text-align: center; border: 1.5px solid #E3E6EA; border-radius: 14px; font-size: 22px; font-weight: 800;" />
                </div>
              </div>
              <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                <span style="font-size: 12.5px; color: #9AA0A8;">timerLabel</span>
                <button onClick="sendCode" style="margin-inline-start: auto; height: 38px; padding: 0 13px; border: 1px solid #E3E6EA; border-radius: 11px; background: #fff; color: #4B5158; font-size: 12.5px; font-weight: 700; cursor: pointer;">ارسال دوباره کد</button>
              </div>
              <button onClick="goProfile" style="height: 54px; border: 0; border-radius: 14px; background: #F4511E; color: #fff; font-size: 15px; font-weight: 800; cursor: pointer;">تأیید کد</button>
            </div>
</div>