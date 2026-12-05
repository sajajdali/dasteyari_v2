<div class="dy-design-root">
<div style="background: #fff; border: 1px solid #EFF0F2; border-radius: 24px; padding: clamp(20px,3vw,30px); display: flex; flex-direction: column; gap: 18px;">
        <div style="display: flex; flex-direction: column; gap: 6px;">
          <span style="font-size: 12.5px; font-weight: 800; color: #D8420F;">گام ۱ از ۳ — عضویت</span>
          <span style="font-size: 19px; font-weight: 800; letter-spacing: -.4px;">authTitle</span>
          <span style="font-size: 13.5px; color: #6B7280; line-height: 2.1;">authNote</span>
        </div>

        
          <div style="display: flex; flex-direction: column; gap: 14px;">
            <div style="display: flex; flex-direction: column; gap: 8px;">
              <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">شماره موبایل</label>
              <input type="tel" value="phone" onChange="onPhone" placeholder="۰۹۱۲۳۴۵۶۷۸۹" style="height: 56px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 14px; font-size: 16px; font-weight: 700; letter-spacing: 1px;" />
            </div>
            <button onClick="sendCode" style="height: 56px; border: 0; border-radius: 14px; background: #F4511E; color: #fff; font-size: 15px; font-weight: 800; cursor: pointer;">ارسال کد یک‌بارمصرف</button>
          </div>
        

        
          <div style="display: flex; flex-direction: column; gap: 16px;">
            <div dir="ltr" style="display: flex; gap: 10px; justify-content: center;">
              <div class="sc-for" list="codeBoxes" as="c" hint-placeholder-count="4" data-sc="for">
                <input type="text" maxlength="1" value="c.value" onChange="c.onChange" style="width: 56px; height: 62px; text-align: center; border: 1.5px solid #E3E6EA; border-radius: 14px; font-size: 22px; font-weight: 800;" />
              </div>
            </div>
            <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
              <span style="font-size: 12.5px; color: #9AA0A8;">timerLabel</span>
              <button onClick="sendCode" style="margin-inline-start: auto; height: 38px; padding: 0 13px; border: 1px solid #E3E6EA; border-radius: 11px; background: #fff; color: #4B5158; font-size: 12.5px; font-weight: 700; cursor: pointer;">ارسال دوباره کد</button>
            </div>
            <button onClick="verify" style="height: 56px; border: 0; border-radius: 14px; background: #F4511E; color: #fff; font-size: 15px; font-weight: 800; cursor: pointer;">تأیید کد</button>
          </div>
        

        
          <div style="display: flex; flex-direction: column; gap: 14px;">
            <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,160px),1fr)); gap: 12px;">
              <div style="display: flex; flex-direction: column; gap: 7px;">
                <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">نام</label>
                <input type="text" placeholder="مثلاً فاطمه" style="height: 52px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 14px; font-size: 14px;" />
              </div>
              <div style="display: flex; flex-direction: column; gap: 7px;">
                <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">نام خانوادگی</label>
                <input type="text" placeholder="مثلاً کریمی" style="height: 52px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 14px; font-size: 14px;" />
              </div>
              <div style="display: flex; flex-direction: column; gap: 7px;">
                <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">کد ملی</label>
                <input type="text" placeholder="۰۰۱۲۳۴۵۶۷۸" style="height: 52px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 14px; font-size: 14px;" />
              </div>
              <div style="display: flex; flex-direction: column; gap: 7px;">
                <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">استان</label>
                <select value="province" onChange="onProvince" style="height: 52px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 12px; font-size: 14px; background: #fff;">
                  <div class="sc-for" list="provinces" as="p" hint-placeholder-count="5" data-sc="for">
                    <option value="p">p</option>
                  </div>
                </select>
              </div>
              <div style="display: flex; flex-direction: column; gap: 7px;">
                <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">شهر</label>
                <select style="height: 52px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 12px; font-size: 14px; background: #fff;">
                  <div class="sc-for" list="cities" as="c" hint-placeholder-count="4" data-sc="for">
                    <option value="c">c</option>
                  </div>
                </select>
              </div>
              <div style="display: flex; flex-direction: column; gap: 7px;">
                <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">تحصیلات</label>
                <select style="height: 52px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 12px; font-size: 14px; background: #fff;">
                  <div class="sc-for" list="educations" as="e" hint-placeholder-count="5" data-sc="for">
                    <option value="e">e</option>
                  </div>
                </select>
              </div>
            </div>
            <button onClick="next" style="height: 56px; border: 0; border-radius: 14px; background: #F4511E; color: #fff; font-size: 15px; font-weight: 800; cursor: pointer;">ثبت عضویت و ادامه به شرایط</button>
          </div>
        
      </div>
</div>