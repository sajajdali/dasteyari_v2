<div class="dy-design-root">
<div style="display: flex; flex-direction: column; gap: 14px;">
              <span style="font-size: 13.5px; color: #5A6169; line-height: 2.1;">همین چند مورد کافی است؛ نه کد ملی می‌خواهیم و نه اطلاعات بانکی.</span>
              <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,150px),1fr)); gap: 12px;">
                <div style="display: flex; flex-direction: column; gap: 7px;">
                  <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">نام</label>
                  <input type="text" placeholder="زهرا" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 14px; font-size: 14px;" />
                </div>
                <div style="display: flex; flex-direction: column; gap: 7px;">
                  <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">نام خانوادگی</label>
                  <input type="text" placeholder="محمدی" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 14px; font-size: 14px;" />
                </div>
                <div style="display: flex; flex-direction: column; gap: 7px;">
                  <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">استان</label>
                  <select value="province" onChange="onProvince" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 12px; font-size: 14px; background: #fff;">
                    <div class="sc-for" list="provinces" as="p" hint-placeholder-count="5" data-sc="for">
                      <option value="p">p</option>
                    </div>
                  </select>
                </div>
                <div style="display: flex; flex-direction: column; gap: 7px;">
                  <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">شهر</label>
                  <select style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 12px; font-size: 14px; background: #fff;">
                    <div class="sc-for" list="cities" as="c" hint-placeholder-count="4" data-sc="for">
                      <option value="c">c</option>
                    </div>
                  </select>
                </div>
                <div style="display: flex; flex-direction: column; gap: 7px; grid-column: 1/-1;">
                  <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">تحصیلات</label>
                  <select style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 12px; font-size: 14px; background: #fff;">
                    <div class="sc-for" list="educations" as="e" hint-placeholder-count="5" data-sc="for">
                      <option value="e">e</option>
                    </div>
                  </select>
                </div>
              </div>
              <div style="display: flex; gap: 9px; align-items: flex-start; background: #F7FBF9; border: 1px solid #DFF0E7; border-radius: 14px; padding: 12px 14px;">
                <span style="color: #12805A; font-weight: 800; font-size: 12px;">✓</span>
                <span style="font-size: 12px; color: #3F6B57; line-height: 2;">عضویت رایگان است و هر زمان بخواهید از پنل خودتان لغو می‌شود؛ اطلاعات شما در اختیار هیچ فرد یا سازمان دیگری قرار نمی‌گیرد.</span>
              </div>
              <button onClick="goPay" style="height: 54px; border: 0; border-radius: 14px; background: #F4511E; color: #fff; font-size: 15px; font-weight: 800; cursor: pointer;">ثبت عضویت و ادامه به پرداخت</button>
            </div>
</div>