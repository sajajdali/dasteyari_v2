<div class="dy-design-root">
<div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,300px),1fr)); gap: 16px; align-items: start;">
        <div style="background: #fff; border: 1px solid #EFF0F2; border-radius: 22px; padding: 20px; display: flex; flex-direction: column; gap: 14px;">
          <span style="font-size: 16px; font-weight: 800;">اطلاعات من</span>
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,150px),1fr)); gap: 12px;">
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">نام</label>
              <input type="text" value="فاطمه" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 14px; font-size: 14px;" />
            </div>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">نام خانوادگی</label>
              <input type="text" value="کریمی" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 14px; font-size: 14px;" />
            </div>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">شماره موبایل</label>
              <input type="tel" value="۰۹۱۲۳۴۵۶۷۸۹" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 14px; font-size: 14px;" />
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
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">تحصیلات</label>
              <select style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 12px; font-size: 14px; background: #fff;">
                <div class="sc-for" list="educations" as="e" hint-placeholder-count="5" data-sc="for">
                  <option value="e">e</option>
                </div>
              </select>
            </div>
          </div>
          <div style="display: flex; flex-direction: column; gap: 7px;">
            <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">نشانی محل زندگی</label>
            <input type="text" value="تهران، منطقه ۱۷، خیابان یاسمن، پلاک ۱۴" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 14px; font-size: 14px;" />
          </div>
          <button onClick="saveProfile" style="height: 52px; border: 0; border-radius: 13px; background: #F4511E; color: #fff; font-size: 14.5px; font-weight: 800; cursor: pointer;">saveLabel</button>
        </div>
        <div style="display: flex; flex-direction: column; gap: 16px;">
          <div style="background: #fff; border: 1px solid #EFF0F2; border-radius: 22px; padding: 20px; display: flex; flex-direction: column; gap: 12px;">
            <span style="font-size: 16px; font-weight: 800;">مدارک پرونده من</span>
            <div class="sc-for" list="myDocs" as="d" hint-placeholder-count="4" data-sc="for">
              <div style="display: flex; align-items: center; gap: 12px; padding: 12px; border: 1px solid #F0F1F3; border-radius: 15px;">
                <div style="">d.icon</div>
                <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
                  <span style="font-size: 13px; font-weight: 800;">d.title</span>
                  <span style="font-size: 11px; color: #9AA0A8;">d.meta</span>
                </div>
                <span style="">d.status</span>
              </div>
            </div>
            <button style="height: 48px; border: 1.5px dashed #DDE0E4; border-radius: 13px; background: #FBFBFC; color: #6B7280; font-size: 13px; font-weight: 700; cursor: pointer;">بارگذاری مدرک جدید</button>
          </div>
          <div style="background: #fff; border: 1px solid #EFF0F2; border-radius: 22px; padding: 20px; display: flex; flex-direction: column; gap: 12px;">
            <span style="font-size: 16px; font-weight: 800;">اطلاع‌رسانی و حساب</span>
            <div class="sc-for" list="toggles" as="t" hint-placeholder-count="3" data-sc="for">
              <div onClick="t.onClick" style="display: flex; align-items: center; gap: 12px; padding: 13px; border: 1px solid #F0F1F3; border-radius: 15px; cursor: pointer;">
                <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
                  <span style="font-size: 13px; font-weight: 800;">t.title</span>
                  <span style="font-size: 11.5px; color: #9AA0A8;">t.note</span>
                </div>
                <span style=""><span style=""></span></span>
              </div>
            </div>
            <div style="background: #FFF6F2; border: 1px solid #F7CDBB; border-radius: 15px; padding: 14px; display: flex; flex-direction: column; gap: 8px;">
              <span style="font-size: 13px; font-weight: 800; color: #8A3A1C;">لغو عضویت</span>
              <span style="font-size: 12px; color: #8A3A1C; line-height: 2;">با لغو عضویت، پرونده‌های باز شما بسته می‌شود و اطلاعاتتان از سامانه حذف می‌گردد. هر زمان بخواهید می‌توانید دوباره عضو شوید.</span>
              <button style="align-self: flex-start; height: 44px; padding: 0 16px; border: 1.5px solid #F0D5C8; border-radius: 12px; background: #fff; color: #C43034; font-size: 12.5px; font-weight: 800; cursor: pointer;">درخواست لغو عضویت</button>
            </div>
          </div>
        </div>
      </div>
</div>