<div class="dy-design-root">
<div style="display: grid; grid-template-columns: 262px minmax(0,1fr); min-height: 100vh;">
    @include('design.admin.sidebar')
    <main style="display: flex; flex-direction: column; min-width: 0;">
      <header style="min-height: 74px; background: #fff; border-bottom: 1px solid #EAECEF; display: flex; align-items: center; flex-wrap: wrap; gap: 16px; padding: 12px 26px; position: sticky; top: 0; z-index: 5;">
        <div style="display: flex; flex-direction: column; gap: 3px;">
          <span style="font-size: 17px; font-weight: 800; letter-spacing: -.3px;">افزودن پشتیبان / بلاگر</span>
          <span style="font-size: 12px; color: #9AA0A8;">ثبت همکار رسانه‌ای برای معرفی پرونده‌ها و اجرای کمپین</span>
        </div>
        <button onClick="goSupportersBack" style="margin-inline-start: auto; height: 42px; padding: 0 15px; border: 1.5px solid #E3E6EA; border-radius: 12px; background: #fff; color: #23262B; font-size: 13px; font-weight: 700; cursor: pointer;">→ بازگشت به فهرست</button>
      </header>
      <div style="padding: 22px 26px 40px; display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,320px),1fr)); gap: 16px; align-items: start;">

        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 16px;">
          <span style="font-size: 15px; font-weight: 800;">اطلاعات پایه</span>
          <div style="display: flex; gap: 14px; align-items: center; flex-wrap: wrap; background: #FBFBFC; border: 1px solid #EFF0F2; border-radius: 16px; padding: 14px;">
            <div style="flex: 0 0 96px; width: 96px; height: 96px; border-radius: 50%; overflow: hidden; position: relative; background: #F2F3F5; border: 1px solid #EAECEF;">
              <image-slot id="sn-avatar" shape="circle" fit="cover"></image-slot>
            </div>
            <div style="display: flex; flex-direction: column; gap: 6px; min-width: 0; flex: 1 1 200px;">
              <span style="font-size: 13.5px; font-weight: 800;">عکس پشتیبان</span>
              <span style="font-size: 12px; color: #8A9099; line-height: 2;">تصویر را روی کادر بکشید یا انتخاب کنید. مربع، حداقل ۴۰۰×۴۰۰ پیکسل — در صفحه پشتیبانان سایت هم همین عکس نمایش داده می‌شود.</span>
            </div>
          </div>
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,160px),1fr)); gap: 12px;">
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">نام و نام خانوادگی / نام مجموعه</label>
              <input type="text" placeholder="مثلاً سارا رستمی" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13.5px; font-family: inherit;" />
            </div>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">شناسه / آی‌دی</label>
              <input type="text" placeholder="@sara.life" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13.5px; font-family: inherit;" />
            </div>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">شماره تماس</label>
              <input type="tel" placeholder="۰۹۱۲۳۴۵۶۷۸۹" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13.5px; font-family: inherit;" />
            </div>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">تعداد مخاطب (دسترس)</label>
              <input type="text" placeholder="۸۴۰ هزار" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13.5px; font-family: inherit;" />
            </div>
          </div>
          <div style="display: flex; flex-direction: column; gap: 9px;">
            <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">نوع همکاری</label>
            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
              <div class="sc-for" list="snKinds" as="k" hint-placeholder-count="5" data-sc="for">
                <button onClick="k.onClick" style="">k.label</button>
              </div>
            </div>
          </div>
          <div style="display: flex; flex-direction: column; gap: 9px;">
            <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">بسترهای انتشار</label>
            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
              <div class="sc-for" list="snPlatforms" as="p" hint-placeholder-count="6" data-sc="for">
                <button onClick="p.onClick" style="">p.label</button>
              </div>
            </div>
          </div>
          <div style="display: flex; flex-direction: column; gap: 7px;">
            <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">توضیحات (نمایش عمومی در سایت)</label>
            <textarea rows="4" placeholder="مثلاً: بلاگر سبک زندگی که از سال ۱۴۰۳ پرونده‌های درمانی را به مخاطبانش معرفی می‌کند." style="border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 11px 13px; font-size: 13.5px; line-height: 2.1; resize: vertical; font-family: inherit;"></textarea>
            <span style="font-size: 11.5px; color: #9AA0A8;">این متن زیر نام پشتیبان در صفحه معرفی سایت دیده می‌شود.</span>
          </div>
          <div style="display: flex; flex-direction: column; gap: 7px;">
            <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">یادداشت داخلی (فقط برای کارشناسان)</label>
            <textarea rows="3" placeholder="سابقه همکاری، نحوه آشنایی، ملاحظات…" style="border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 11px 13px; font-size: 13.5px; line-height: 2.1; resize: vertical; font-family: inherit;"></textarea>
          </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 16px;">
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 16px;">
            <span style="font-size: 15px; font-weight: 800;">نحوه همکاری</span>
            <div style="display: flex; flex-direction: column; gap: 9px;">
              <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">الگوی مشارکت</label>
              <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                <div class="sc-for" list="snShareModes" as="m" hint-placeholder-count="4" data-sc="for">
                  <button onClick="m.onClick" style="">m.label</button>
                </div>
              </div>
            </div>
            <div style="display: flex; flex-direction: column; gap: 9px;">
              <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">گروه‌های مورد علاقه برای معرفی</label>
              <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                <div class="sc-for" list="snGroups" as="g" hint-placeholder-count="7" data-sc="for">
                  <button onClick="g.onClick" style="">g.label</button>
                </div>
              </div>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,150px),1fr)); gap: 12px;">
              <div style="display: flex; flex-direction: column; gap: 7px;">
                <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">کارشناس مسئول ارتباط</label>
                <select style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 12px; font-size: 13.5px; background: #fff; font-family: inherit;">
                  <option>نگار کیانی</option><option>م. صادقی</option><option>ز. رستمی</option>
                </select>
              </div>
              <div style="display: flex; flex-direction: column; gap: 7px;">
                <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">اعتبار تفاهم‌نامه</label>
                <select style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 12px; font-size: 13.5px; background: #fff; font-family: inherit;">
                  <option>شش ماه</option><option>یک سال</option><option>بدون سررسید</option>
                </select>
              </div>
            </div>
          </div>
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 12px;">
            <span style="font-size: 15px; font-weight: 800;">مدارک و لینک اختصاصی</span>
            <div style="border: 1.5px dashed #DDE0E4; border-radius: 14px; padding: 18px; display: flex; flex-direction: column; gap: 6px; align-items: center; text-align: center; background: #FBFBFC;">
              <span style="font-size: 18px; color: #C9CDD3;">⇪</span>
              <span style="font-size: 12.5px; font-weight: 800;">بارگذاری تفاهم‌نامه امضاشده</span>
              <span style="font-size: 11px; color: #9AA0A8;">PDF یا تصویر — تا ۵ مگابایت</span>
            </div>
            <div style="display: flex; align-items: center; gap: 11px; background: #FFF6F2; border: 1px solid #F7CDBB; border-radius: 14px; padding: 13px 15px;">
              <span style="color: #D8420F; font-weight: 800;">◎</span>
              <span style="font-size: 12.5px; color: #8A3A1C; line-height: 2;">با ثبت پشتیبان، یک لینک اختصاصی ساخته می‌شود تا همه کمک‌های ورودی از آن به‌نام این پشتیبان ثبت شود.</span>
            </div>
            <button onClick="snSave" style="height: 54px; border: 0; border-radius: 13px; background: #F4511E; color: #fff; font-size: 15px; font-weight: 800; cursor: pointer;">snSaveLabel</button>
          </div>
        </div>
      </div>
    </main>
  </div>
</div>