<div class="dy-design-root">
<div style="display: grid; grid-template-columns: 262px minmax(0,1fr); min-height: 100vh;">
    @include('design.admin.sidebar')
    <main style="display: flex; flex-direction: column; min-width: 0;">
      <header style="min-height: 74px; background: #fff; border-bottom: 1px solid #EAECEF; display: flex; align-items: center; flex-wrap: wrap; gap: 16px; padding: 12px 26px; position: sticky; top: 0; z-index: 5;">
        <div onClick="goSettings" style="width: 38px; height: 38px; border: 1px solid #EDEEF1; border-radius: 11px; display: flex; align-items: center; justify-content: center; color: #5A6169; cursor: pointer;" style-hover="background:#F5F6F8">→</div>
        <div style="flex: 0 0 40px; width: 40px; height: 40px; border-radius: 12px; background: #FEF1EC; color: #D8420F; display: flex; align-items: center; justify-content: center; font-size: 16px;">setIcon</div>
        <div style="display: flex; flex-direction: column; gap: 2px; min-width: 0;">
          <div style="font-size: 17px; font-weight: 800; letter-spacing: -.3px;">setTitle</div>
          <div style="font-size: 12px; color: #9AA0A8;">تنظیمات / setTitle</div>
        </div>
        <div style="margin-inline-start: auto; display: flex; gap: 10px; flex-wrap: wrap;">
          <button style="height: 42px; padding: 0 15px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #5A6169; font-size: 13.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#F5F6F8">بازگردانی پیش‌فرض</button>
          <button style="height: 42px; padding: 0 16px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#DE4514">ذخیره تغییرات</button>
        </div>
      </header>

      <div data-no-filter-collapse style="padding: 22px 26px 40px; display: flex; flex-direction: column; gap: 18px;">
        <div style="font-size: 13px; color: #787F88; line-height: 1.9;">setDesc</div>

        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
          <div class="sc-for" list="setTabs" as="t" hint-placeholder-count="4" data-sc="for">
            <div onClick="t.onClick" style="">t.label</div>
          </div>
        </div>

        
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,260px),1fr)); gap: 16px; align-items: start;">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 10px;">
              <span style="font-size: 15px; font-weight: 800;">گروه‌های پاسخ</span>
              <div class="sc-for" list="qrGroups" as="g" hint-placeholder-count="4" data-sc="for">
                <div onClick="g.onClick" style="">
                  <span style="font-size: 13.5px; font-weight: 800; min-width: 0; flex: 1 1 90px;">g.label</span>
                  <span style="font-size: 11px; font-weight: 800; color: #8A9099; white-space: nowrap;">g.count</span>
                  <button onClick="g.onDelete" style="flex: 0 0 30px; width: 30px; height: 30px; border-radius: 9px; border: 1px solid #F5C9C9; background: #fff; color: #C43034; font-size: 11px; font-weight: 800; cursor: pointer; font-family: inherit;">✕</button>
                </div>
              </div>
              <div style="display: flex; gap: 8px; flex-wrap: wrap; padding-top: 6px; border-top: 1px solid #F4F5F7;">
                <input type="text" value="qrNewGroupValue" onChange="onQrNewGroup" placeholder="گروه جدید…" style="flex: 1 1 120px; height: 44px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 12px; font-size: 13px; font-family: inherit;" />
                <button onClick="addQrGroup" style="height: 44px; padding: 0 14px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit;">+ گروه</button>
              </div>
              <button onClick="resetQr" style="height: 40px; border: 1px solid #EDEEF1; border-radius: 11px; background: #fff; color: #5A6169; font-size: 12px; font-weight: 700; cursor: pointer; font-family: inherit;">بازگردانی به پیش‌فرض</button>
            </div>

            <div style="display: flex; flex-direction: column; gap: 14px; grid-column: span 2; min-width: 0;">
              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
                <div style="padding: 16px 20px; border-bottom: 1px solid #F0F1F3; display: flex; flex-direction: column; gap: 4px;">
                  <span style="font-size: 15px; font-weight: 800;">پاسخ‌های گروه «qrGroupTitle»</span>
                  <span style="font-size: 12px; color: #9AA0A8; line-height: 1.9;">با فلش‌ها ترتیب نمایش را تعیین کنید؛ پاسخ غیرفعال در صفحه تیکت‌ها دیده نمی‌شود.</span>
                </div>
                <div class="sc-for" list="qrItems" as="i" hint-placeholder-count="3" data-sc="for">
                  <div style="padding: 13px 20px; border-bottom: 1px solid #F4F5F7; display: flex; align-items: center; gap: 11px; flex-wrap: wrap;">
                    <span style="flex: 0 0 26px; width: 26px; height: 26px; border-radius: 8px; background: #F5F6F8; color: #8A9099; display: flex; align-items: center; justify-content: center; font-size: 11.5px; font-weight: 800;">i.num</span>
                    <span style="">i.text</span>
                    <div style="margin-inline-start: auto; display: flex; gap: 7px; align-items: center;">
                      <button onClick="i.onToggle" style=""><span>i.toggleIcon</span>i.toggleLabel</button>
                      <button onClick="i.onUp" style="">↑</button>
                      <button onClick="i.onDown" style="">↓</button>
                      <button onClick="i.onDelete" style="width: 34px; height: 34px; border-radius: 10px; border: 1px solid #F5C9C9; background: #fff; color: #C43034; font-size: 12px; font-weight: 800; cursor: pointer; font-family: inherit;">✕</button>
                    </div>
                  </div>
                </div>
                <div style="padding: 16px 20px; display: flex; gap: 9px; flex-wrap: wrap;">
                  <input type="text" value="qrNewValue" onChange="onQrNew" placeholder="متن پاسخ آماده جدید…" style="flex: 1 1 220px; height: 46px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13px; font-family: inherit;" />
                  <button onClick="addQrItem" style="height: 46px; padding: 0 18px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13px; font-weight: 800; cursor: pointer; font-family: inherit;">+ افزودن پاسخ</button>
                </div>
              </div>
              <div style="background: #FFF6F2; border: 1px solid #F7CDBB; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 10px;">
                <span style="font-size: 13.5px; font-weight: 800; color: #8A3A1C;">پیش‌نمایش در صفحه تیکت‌ها</span>
                <div style="display: flex; gap: 7px; flex-wrap: wrap;">
                  <div class="sc-for" list="qrPreview" as="p" hint-placeholder-count="3" data-sc="for">
                    <span style="font-size: 12px; font-weight: 700; background: #fff; border: 1px solid #F0D5C8; color: #8A3A1C; padding: 7px 12px; border-radius: 10px;">p.label</span>
                  </div>
                </div>
                <span style="font-size: 11.5px; color: #8A3A1C;">qrPreviewNote</span>
              </div>
            </div>
          </div>
        

        
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,280px),1fr)); gap: 16px; align-items: start;">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 11px;">
              <span style="font-size: 15px; font-weight: 800;">نقش‌های سامانه</span>
              <div class="sc-for" list="rlItems" as="r" hint-placeholder-count="6" data-sc="for">
                <div onClick="r.onClick" style="">
                  <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0; flex: 1 1 120px;">
                    <span style="font-size: 13.5px; font-weight: 800;">r.name</span>
                    <span style="font-size: 11px; color: #9AA0A8;">r.meta</span>
                  </div>
                  <span style="font-size: 10.5px; color: #A9AEB6; white-space: nowrap;">r.lockLabel</span>
                  <button onClick="r.onDelete" style="">✕</button>
                </div>
              </div>
              <div style="display: flex; gap: 9px; flex-wrap: wrap; padding-top: 6px; border-top: 1px solid #F4F5F7;">
                <input type="text" value="rlNewValue" onChange="rlOnNew" placeholder="نام نقش جدید…" style="flex: 1 1 150px; height: 46px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13.5px; font-family: inherit;" />
                <button onClick="rlAdd" style="height: 46px; padding: 0 16px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13px; font-weight: 800; cursor: pointer;">+ افزودن نقش</button>
              </div>
              <button onClick="rlReset" style="height: 42px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #5A6169; font-size: 12px; font-weight: 700; cursor: pointer;">بازگردانی نقش‌ها به پیش‌فرض</button>
            </div>

            <div style="display: flex; flex-direction: column; gap: 14px; grid-column: span 2; min-width: 0;">
              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 14px;">
                <div style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
                  <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
                    <span style="font-size: 16px; font-weight: 800;">دسترسی پیش‌فرض نقش «rlSelName»</span>
                    <span style="font-size: 11.5px; color: #9AA0A8;">rlSelSummary</span>
                  </div>
                </div>
                
                  <div style="display: flex; gap: 10px; align-items: flex-start; background: #F5F6F8; border: 1px solid #EAECEF; border-radius: 14px; padding: 13px 15px;">
                    <span style="color: #7A828B; font-weight: 800;">⚿</span>
                    <span style="font-size: 12px; color: #5A6169; line-height: 2;">نقش «مدیر کل» پیش‌فرض سامانه است و دسترسی آن قابل تغییر نیست.</span>
                  </div>
                
                <div style="border: 1px solid #EFF0F2; border-radius: 16px; overflow: hidden;">
                  <div data-perm-head style="display: grid; grid-template-columns: minmax(120px,1.6fr) repeat(4,minmax(52px,1fr)); gap: 8px; align-items: center; padding: 12px 16px; background: #FAFAFB; border-bottom: 1px solid #EFF0F2;">
                    <span style="font-size: 12px; font-weight: 800; color: #5A6169;">بخش — انتخاب ستونی</span>
                    <div class="sc-for" list="rlActionHeads" as="a" hint-placeholder-count="4" data-sc="for">
                      <div onClick="a.onClick" style=""><span>a.mark</span>a.label</div>
                    </div>
                  </div>
                  <div class="sc-for" list="rlPermRows" as="r" hint-placeholder-count="13" data-sc="for">
                    <div data-perm-row style="">
                      <span style="font-size: 12.5px; font-weight: 700; min-width: 0;">r.label</span>
                      <div class="sc-for" list="r.cells" as="c" hint-placeholder-count="4" data-sc="for">
                        <div onClick="c.onClick" style="">c.mark</div>
                      </div>
                    </div>
                  </div>
                </div>
                <span style="font-size: 11.5px; color: #9AA0A8; line-height: 2;">موقع افزودن کاربر، همین مجموعه دسترسی به او داده می‌شود و بعد از آن در صفحه «کاربران پرسنل» قابل تغییر است.</span>
                <button onClick="rlSave" style="height: 52px; border: 0; border-radius: 14px; background: #F4511E; color: #fff; font-size: 14.5px; font-weight: 800; cursor: pointer;">rlSaveLabel</button>
              </div>
            </div>
          </div>
        

        
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,340px),1fr)); gap: 20px; align-items: start;">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
              <div style="padding: 17px 20px; border-bottom: 1px solid #F0F1F3; display: flex; flex-direction: column; gap: 5px;">
                <span style="font-size: 15px; font-weight: 800;">spListTitle</span>
                <span style="font-size: 12px; color: #9AA0A8; line-height: 1.9;">spListNote</span>
              </div>
              <div class="sc-for" list="spListItems" as="i" hint-placeholder-count="5" data-sc="for">
                <div style="padding: 13px 20px; border-bottom: 1px solid #F4F5F7; display: flex; align-items: center; gap: 11px; flex-wrap: wrap;">
                  <span style="flex: 0 0 26px; width: 26px; height: 26px; border-radius: 8px; background: #F5F6F8; color: #8A9099; display: flex; align-items: center; justify-content: center; font-size: 11.5px; font-weight: 800;">i.num</span>
                  <span style="">i.label</span>
                  <div style="margin-inline-start: auto; display: flex; gap: 7px; align-items: center;">
                    <button onClick="i.onToggle" style=""><span>i.toggleIcon</span>i.toggleLabel</button>
                    <button onClick="i.onUp" style="">↑</button>
                    <button onClick="i.onDown" style="">↓</button>
                    <button onClick="i.onDelete" style="width: 34px; height: 34px; border-radius: 10px; border: 1px solid #F5C9C9; background: #fff; color: #C43034; font-size: 12px; font-weight: 800; cursor: pointer;">✕</button>
                  </div>
                </div>
              </div>
              <div style="padding: 16px 20px; display: flex; gap: 9px; flex-wrap: wrap;">
                <input type="text" value="spNewValue" onChange="onSpNew" placeholder="افزودن گزینه جدید…" style="flex: 1 1 180px; height: 46px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13.5px; font-family: inherit;" />
                <button onClick="addSpItem" style="height: 46px; padding: 0 18px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13px; font-weight: 800; cursor: pointer;">+ افزودن</button>
              </div>
            </div>
            <div style="display: flex; flex-direction: column; gap: 16px;">
              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 12px;">
                <span style="font-size: 15px; font-weight: 800;">راهنما</span>
                <span style="font-size: 12.5px; color: #5A6169; line-height: 2.1;">هر چهار فهرست این کارت (نوع همکاری، بسترهای انتشار، الگوی مشارکت و گروه‌های مورد علاقه برای معرفی) مستقیماً در فرم «افزودن پشتیبان و بلاگر» نمایش داده می‌شود. با فلش‌ها ترتیب نمایش را تعیین کنید — گزینه اول به‌عنوان پیش‌فرض انتخاب می‌شود.</span>
                <span style="font-size: 12.5px; color: #5A6169; line-height: 2.1;">حذف یک گزینه روی پشتیبانانی که پیش‌تر با آن ثبت شده‌اند تأثیری ندارد؛ فقط از فرم‌های جدید حذف می‌شود.</span>
                <button onClick="resetSpList" style="align-self: flex-start; height: 44px; padding: 0 15px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; cursor: pointer;">بازگردانی هر چهار فهرست به پیش‌فرض</button>
              </div>
              <div style="background: #FFF6F2; border: 1px solid #F7CDBB; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 9px;">
                <span style="font-size: 13.5px; font-weight: 800; color: #8A3A1C;">پیش‌نمایش در فرم افزودن پشتیبان</span>
                <div style="display: flex; gap: 7px; flex-wrap: wrap;">
                  <div class="sc-for" list="spPreviewItems" as="i" hint-placeholder-count="5" data-sc="for">
                    <span style="font-size: 12px; font-weight: 700; background: #fff; border: 1px solid #F0D5C8; color: #8A3A1C; padding: 7px 12px; border-radius: 10px;">i.label</span>
                  </div>
                </div>
                <span style="font-size: 11.5px; color: #8A3A1C;">spPreviewNote</span>
              </div>
            </div>
          </div>
        

        
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,420px),1fr)); gap: 20px; align-items: start;">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
              <div style="padding: 17px 20px; border-bottom: 1px solid #F0F1F3; display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                <div style="font-size: 15px; font-weight: 800;">قالب پیامک هر رویداد</div>
                <span style="margin-inline-start: auto; font-size: 12px; color: #F4511E; font-weight: 700; cursor: pointer;">+ رویداد جدید</span>
              </div>
              <div class="sc-for" list="smsRows" as="s" hint-placeholder-count="6" data-sc="for">
                <div style="padding: 16px 20px; border-bottom: 1px solid #F4F5F7; display: flex; flex-direction: column; gap: 10px;">
                  <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                    <span style="font-size: 13.5px; font-weight: 700;">s.event</span>
                    <span style="">به s.to</span>
                    <span style="margin-inline-start: auto;"><span style=""></span></span>
                  </div>
                  <div style="font-size: 12.5px; color: #5A6169; line-height: 2; background: #FBFBFC; border: 1px solid #EFF0F2; border-radius: 12px; padding: 12px 14px; text-wrap: pretty;">s.text</div>
                  <div style="display: flex; gap: 9px; flex-wrap: wrap;">
                    <button style="height: 32px; padding: 0 12px; border: 1px solid #EDEEF1; border-radius: 9px; background: #fff; color: #23262B; font-size: 12px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#F5F6F8">ویرایش متن</button>
                    <button style="height: 32px; padding: 0 12px; border: 1px solid #EDEEF1; border-radius: 9px; background: #fff; color: #5A6169; font-size: 12px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#F5F6F8">ارسال آزمایشی</button>
                  </div>
                </div>
              </div>
            </div>

            <div style="display: flex; flex-direction: column; gap: 20px;">
              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 14px;">
                <div style="font-size: 15px; font-weight: 800;">متغیرهای قابل استفاده</div>
                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                  <div class="sc-for" list="smsVars" as="v" hint-placeholder-count="6" data-sc="for">
                    <span style="font-size: 12px; background: #F5F6F8; color: #5A6169; padding: 7px 12px; border-radius: 9px; cursor: pointer;" style-hover="background:#EDEEF1">v</span>
                  </div>
                </div>
                <div style="font-size: 12px; color: #9AA0A8; line-height: 1.9;">این متغیرها هنگام ارسال با داده واقعی جایگزین می‌شوند.</div>
              </div>

              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 14px;">
                <div style="font-size: 15px; font-weight: 800;">تنظیمات ارسال</div>
                <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(180px,1fr)); gap: 14px;">
                  <label style="display: flex; flex-direction: column; gap: 8px;">
                    <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">سرشماره</span>
                    <input type="text" value="۱۰۰۰۸۸۸۰" style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; font-size: 13.5px; background: #FBFBFC;" style-focus="border-color:#F4511E;background:#fff" />
                  </label>
                  <label style="display: flex; flex-direction: column; gap: 8px;">
                    <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">پنل پیامکی</span>
                    <select style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 12px; font-size: 13.5px; background: #FBFBFC; color: #4E555E;"><option>کاوه‌نگار</option><option>ملی پیامک</option><option>فراز اس‌ام‌اس</option></select>
                  </label>
                  <label style="display: flex; flex-direction: column; gap: 8px;">
                    <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">ساعت مجاز ارسال</span>
                    <input type="text" value="۰۹:۰۰ تا ۲۱:۰۰" style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; font-size: 13.5px; background: #FBFBFC;" style-focus="border-color:#F4511E;background:#fff" />
                  </label>
                  <label style="display: flex; flex-direction: column; gap: 8px;">
                    <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">سقف پیامک روزانه</span>
                    <input type="text" value="۲٫۰۰۰" style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; font-size: 13.5px; background: #FBFBFC;" style-focus="border-color:#F4511E;background:#fff" />
                  </label>
                </div>
                <div style="display: flex; align-items: center; gap: 10px; background: #FFF8F0; border: 1px solid #F7E2CE; border-radius: 14px; padding: 13px 15px;">
                  <span style="color: #B26A00;">◔</span>
                  <div style="font-size: 12.5px; color: #8A6529; line-height: 1.8;">اعتبار پنل: ۱۸٫۴۰۰ پیامک — برای ۹ روز آینده کافی است.</div>
                </div>
              </div>
            </div>
          </div>
        

        
          <div style="font-size: 0;"></div>
        

        
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,280px),1fr)); gap: 16px; align-items: start;">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 10px;">
              <span style="font-size: 15px; font-weight: 800;">بخش‌های پنل</span>
              <span style="font-size: 12px; color: #9AA0A8; line-height: 1.9;">برای هر بخش متن‌های آماده جداگانه تعریف می‌شود.</span>
              <div class="sc-for" list="sqGroups" as="g" hint-placeholder-count="4" data-sc="for">
                <div onClick="g.onClick" style="">
                  <span style="font-size: 13.5px; font-weight: 800; min-width: 0; flex: 1 1 100px; line-height: 1.8;">g.label</span>
                  <span style="font-size: 11px; font-weight: 800; color: #8A9099; white-space: nowrap;">g.count</span>
                </div>
              </div>
              <button onClick="sqReset" style="height: 42px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #5A6169; font-size: 12px; font-weight: 700; cursor: pointer; font-family: inherit;">بازگردانی همه گروه‌ها به پیش‌فرض</button>
            </div>

            <div style="display: flex; flex-direction: column; gap: 14px; grid-column: span 2; min-width: 0;">
              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
                <div style="padding: 16px 20px; border-bottom: 1px solid #F0F1F3; display: flex; flex-direction: column; gap: 5px;">
                  <span style="font-size: 15px; font-weight: 800;">sqTitle</span>
                  <span style="font-size: 12px; color: #9AA0A8; line-height: 1.9;">sqWhere — sqSide</span>
                </div>
                <div class="sc-for" list="sqItems" as="i" hint-placeholder-count="5" data-sc="for">
                  <div style="padding: 13px 20px; border-bottom: 1px solid #F4F5F7; display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                    <span style="flex: 0 0 26px; width: 26px; height: 26px; border-radius: 8px; background: #F5F6F8; color: #8A9099; display: flex; align-items: center; justify-content: center; font-size: 11.5px; font-weight: 800;">i.num</span>
                    <input type="text" value="i.value" onChange="i.onText" style="" />
                    <div style="margin-inline-start: auto; display: flex; gap: 7px; align-items: center;">
                      <button onClick="i.onToggle" style="">i.toggleLabel</button>
                      <button onClick="i.onUp" style="">↑</button>
                      <button onClick="i.onDown" style="">↓</button>
                      <button onClick="i.onDelete" style="width: 34px; height: 34px; border-radius: 10px; border: 1px solid #F5C9C9; background: #fff; color: #C43034; font-size: 12px; font-weight: 800; cursor: pointer; font-family: inherit;">✕</button>
                    </div>
                  </div>
                </div>
                <div style="padding: 16px 20px; display: flex; gap: 9px; flex-wrap: wrap;">
                  <input type="text" value="sqNewValue" onChange="onSqNew" placeholder="متن پیامک آماده جدید — مثلاً: پرونده شما به‌روز شد…" style="flex: 1 1 240px; height: 46px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13px; font-family: inherit;" />
                  <button onClick="sqAdd" style="height: 46px; padding: 0 18px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13px; font-weight: 800; cursor: pointer; font-family: inherit;">+ افزودن متن</button>
                </div>
              </div>
              <div style="background: #FFF6F2; border: 1px solid #F7CDBB; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 10px;">
                <span style="font-size: 13.5px; font-weight: 800; color: #8A3A1C;">پیش‌نمایش پنجره ارسال پیامک</span>
                <div style="display: flex; flex-direction: column; gap: 7px;">
                  <div class="sc-for" list="sqPreview" as="p" hint-placeholder-count="3" data-sc="for">
                    <span style="font-size: 12px; font-weight: 700; background: #fff; border: 1px solid #F0D5C8; color: #8A3A1C; padding: 9px 12px; border-radius: 11px; line-height: 1.9;">p.label</span>
                  </div>
                </div>
                <span style="font-size: 11.5px; color: #8A3A1C; line-height: 1.9;">sqPreviewNote متغیرهایی مثل {نام} و {مبلغ} هنگام ارسال با داده پرونده پر می‌شوند.</span>
              </div>
            </div>
          </div>
        

        
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,320px),1fr)); gap: 20px; align-items: start;">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
              <div style="padding: 17px 20px; border-bottom: 1px solid #F0F1F3; display: flex; flex-direction: column; gap: 5px;">
                <span style="font-size: 15px; font-weight: 800;">دلایل تعیین تکلیف خیر متوقف‌شده</span>
                <span style="font-size: 12px; color: #9AA0A8; line-height: 1.9;">srSetCountNote</span>
              </div>
              <div class="sc-for" list="srItems" as="i" hint-placeholder-count="7" data-sc="for">
                <div style="padding: 13px 20px; border-bottom: 1px solid #F4F5F7; display: flex; align-items: center; gap: 11px; flex-wrap: wrap;">
                  <span style="flex: 0 0 26px; width: 26px; height: 26px; border-radius: 8px; background: #F7FBF9; color: #12805A; display: flex; align-items: center; justify-content: center; font-size: 11.5px; font-weight: 800;">i.num</span>
                  <span style="">i.label</span>
                  <div style="margin-inline-start: auto; display: flex; gap: 7px; align-items: center;">
                    <button onClick="i.onToggle" style="">i.toggleIcon i.toggleLabel</button>
                    <button onClick="i.onUp" style="">↑</button>
                    <button onClick="i.onDown" style="">↓</button>
                    <button onClick="i.onDelete" style="width: 34px; height: 34px; border-radius: 10px; border: 1px solid #F5C9C9; background: #fff; color: #C43034; font-size: 12px; font-weight: 800; cursor: pointer; font-family: inherit;">✕</button>
                  </div>
                </div>
              </div>
              <div style="padding: 16px 20px; display: flex; gap: 9px; flex-wrap: wrap;">
                <input type="text" value="srNewValue" onChange="srOnNew" placeholder="گزینه تعیین تکلیف جدید…" style="flex: 1 1 200px; height: 46px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13px; font-family: inherit;" />
                <button onClick="srAddItem" style="height: 46px; padding: 0 18px; border: 0; border-radius: 12px; background: #12805A; color: #fff; font-size: 13px; font-weight: 800; cursor: pointer; font-family: inherit;">+ افزودن</button>
              </div>
            </div>
            <div style="display: flex; flex-direction: column; gap: 16px;">
              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 12px;">
                <span style="font-size: 15px; font-weight: 800;">این فهرست کجا دیده می‌شود؟</span>
                <span style="font-size: 12.5px; color: #5A6169; line-height: 2.1; text-wrap: pretty;">در داشبورد و فهرست خیرین، وقتی مدیر روی «تعیین تکلیف» یک خیر متوقف‌شده می‌زند. مدیر باید یکی از گزینه‌های فعال را انتخاب کند و توضیح بنویسد؛ نام مدیر و زمان ثبت می‌شود و پرونده خیر از داشبورد حذف می‌گردد.</span>
                <button onClick="srResetList" style="height: 42px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #5A6169; font-size: 12px; font-weight: 700; cursor: pointer; font-family: inherit;">بازگردانی فهرست به پیش‌فرض</button>
              </div>
              <div style="background: #F7FBF9; border: 1px solid #BFE3D0; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 10px;">
                <span style="font-size: 13.5px; font-weight: 800; color: #0F6B4C;">پیش‌نمایش فرم تعیین تکلیف</span>
                <div style="display: flex; flex-direction: column; gap: 7px;">
                  <div class="sc-for" list="srPreviewItems" as="p" hint-placeholder-count="5" data-sc="for">
                    <span style="font-size: 12px; font-weight: 700; background: #fff; border: 1px solid #BFE3D0; color: #0F6B4C; padding: 9px 12px; border-radius: 11px; line-height: 1.9;">p.label</span>
                  </div>
                </div>
                <span style="font-size: 11.5px; color: #0F6B4C; line-height: 1.9;">اگر پرونده‌های آن خیر به حامی جدید سپرده نشوند، به فهرست «پرونده‌های بدون حامی» داشبورد می‌روند تا خیر جدید پیدا شود.</span>
              </div>
            </div>
          </div>
        

        
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,320px),1fr)); gap: 20px; align-items: start;">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
              <div style="padding: 17px 20px; border-bottom: 1px solid #F0F1F3; display: flex; flex-direction: column; gap: 5px;">
                <span style="font-size: 15px; font-weight: 800;">دلایل پایان همکاری پشتیبان</span>
                <span style="font-size: 12px; color: #9AA0A8; line-height: 1.9;">peSetCountNote</span>
              </div>
              <div class="sc-for" list="peItems" as="i" hint-placeholder-count="7" data-sc="for">
                <div style="padding: 13px 20px; border-bottom: 1px solid #F4F5F7; display: flex; align-items: center; gap: 11px; flex-wrap: wrap;">
                  <span style="flex: 0 0 26px; width: 26px; height: 26px; border-radius: 8px; background: #FEF5F5; color: #C43034; display: flex; align-items: center; justify-content: center; font-size: 11.5px; font-weight: 800;">i.num</span>
                  <span style="">i.label</span>
                  <div style="margin-inline-start: auto; display: flex; gap: 7px; align-items: center;">
                    <button onClick="i.onToggle" style="">i.toggleIcon i.toggleLabel</button>
                    <button onClick="i.onUp" style="">↑</button>
                    <button onClick="i.onDown" style="">↓</button>
                    <button onClick="i.onDelete" style="width: 34px; height: 34px; border-radius: 10px; border: 1px solid #F5C9C9; background: #fff; color: #C43034; font-size: 12px; font-weight: 800; cursor: pointer; font-family: inherit;">✕</button>
                  </div>
                </div>
              </div>
              <div style="padding: 16px 20px; display: flex; gap: 9px; flex-wrap: wrap;">
                <input type="text" value="peNewValue" onChange="peOnNew" placeholder="دلیل پایان همکاری جدید…" style="flex: 1 1 200px; height: 46px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13px; font-family: inherit;" />
                <button onClick="peAddItem" style="height: 46px; padding: 0 18px; border: 0; border-radius: 12px; background: #C43034; color: #fff; font-size: 13px; font-weight: 800; cursor: pointer; font-family: inherit;">+ افزودن</button>
              </div>
            </div>
            <div style="display: flex; flex-direction: column; gap: 16px;">
              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 12px;">
                <span style="font-size: 15px; font-weight: 800;">این فهرست کجا دیده می‌شود؟</span>
                <span style="font-size: 12.5px; color: #5A6169; line-height: 2.1; text-wrap: pretty;">در پروفایل هر پشتیبان یا بلاگر، تب تنظیمات ← پایان همکاری. مدیر باید یکی از دلایل فعال را انتخاب کند و توضیح دقیق (حداقل ۲۵ نویسه) بنویسد؛ نام مدیر و زمان دقیق ثبت می‌شود.</span>
                <button onClick="peResetList" style="height: 42px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #5A6169; font-size: 12px; font-weight: 700; cursor: pointer; font-family: inherit;">بازگردانی فهرست به پیش‌فرض</button>
              </div>
              <div style="background: #FEF5F5; border: 1px solid #F5C9C9; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 10px;">
                <span style="font-size: 13.5px; font-weight: 800; color: #8E2226;">پیش‌نمایش فرم پایان همکاری</span>
                <div style="display: flex; flex-direction: column; gap: 7px;">
                  <div class="sc-for" list="pePreviewItems" as="p" hint-placeholder-count="5" data-sc="for">
                    <span style="font-size: 12px; font-weight: 700; background: #fff; border: 1px solid #F0C9C9; color: #8E2226; padding: 9px 12px; border-radius: 11px; line-height: 1.9;">p.label</span>
                  </div>
                </div>
                <span style="font-size: 11.5px; color: #8C3236; line-height: 1.9;">پشتیبان با همکاری پایان‌یافته در فهرست پشتیبانان با برچسب قرمز دیده می‌شود و در پروفایلش باکس قرمز دلیل نمایش داده می‌شود.</span>
              </div>
            </div>
          </div>
        

        
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,320px),1fr)); gap: 20px; align-items: start;">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
              <div style="padding: 17px 20px; border-bottom: 1px solid #F0F1F3; display: flex; flex-direction: column; gap: 5px;">
                <span style="font-size: 15px; font-weight: 800;">دلایل جابه‌جایی در صف</span>
                <span style="font-size: 12px; color: #9AA0A8; line-height: 1.9;">mvSetCountNote</span>
              </div>
              <div class="sc-for" list="mvItems" as="i" hint-placeholder-count="7" data-sc="for">
                <div style="padding: 13px 20px; border-bottom: 1px solid #F4F5F7; display: flex; align-items: center; gap: 11px; flex-wrap: wrap;">
                  <span style="flex: 0 0 26px; width: 26px; height: 26px; border-radius: 8px; background: #FEF1EC; color: #D8420F; display: flex; align-items: center; justify-content: center; font-size: 11.5px; font-weight: 800;">i.num</span>
                  <span style="">i.label</span>
                  <div style="margin-inline-start: auto; display: flex; gap: 7px; align-items: center;">
                    <button onClick="i.onToggle" style="">i.toggleIcon i.toggleLabel</button>
                    <button onClick="i.onUp" style="">↑</button>
                    <button onClick="i.onDown" style="">↓</button>
                    <button onClick="i.onDelete" style="width: 34px; height: 34px; border-radius: 10px; border: 1px solid #F5C9C9; background: #fff; color: #C43034; font-size: 12px; font-weight: 800; cursor: pointer; font-family: inherit;">✕</button>
                  </div>
                </div>
              </div>
              <div style="padding: 16px 20px; display: flex; gap: 9px; flex-wrap: wrap;">
                <input type="text" value="mvNewValue" onChange="mvOnNew" placeholder="دلیل جابه‌جایی جدید…" style="flex: 1 1 200px; height: 46px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13px; font-family: inherit;" />
                <button onClick="mvAddItem" style="height: 46px; padding: 0 18px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13px; font-weight: 800; cursor: pointer; font-family: inherit;">+ افزودن</button>
              </div>
            </div>
            <div style="display: flex; flex-direction: column; gap: 16px;">
              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 12px;">
                <span style="font-size: 15px; font-weight: 800;">این فهرست کجا دیده می‌شود؟</span>
                <span style="font-size: 12.5px; color: #5A6169; line-height: 2.1; text-wrap: pretty;">در صفحه «صف فعال‌سازی»، هر بار که مدیر پرونده‌ای را با فلش بالا/پایین جابه‌جا کند باید یکی از این دلایل را انتخاب کند و توضیح بنویسد؛ نام مدیر، ردیف قبلی و جدید و زمان در تاریخچه صف ثبت می‌شود.</span>
                <button onClick="mvResetList" style="height: 42px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #5A6169; font-size: 12px; font-weight: 700; cursor: pointer; font-family: inherit;">بازگردانی فهرست به پیش‌فرض</button>
              </div>
              <div style="background: #FFF6F2; border: 1px solid #F7CDBB; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 10px;">
                <span style="font-size: 13.5px; font-weight: 800; color: #8A3A1C;">پیش‌نمایش فرم جابه‌جایی</span>
                <div style="display: flex; flex-direction: column; gap: 7px;">
                  <div class="sc-for" list="mvPreviewItems" as="p" hint-placeholder-count="5" data-sc="for">
                    <span style="font-size: 12px; font-weight: 700; background: #fff; border: 1px solid #F0D5C8; color: #8A3A1C; padding: 9px 12px; border-radius: 11px; line-height: 1.9;">p.label</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        

        
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,320px),1fr)); gap: 20px; align-items: start;">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
              <div style="padding: 17px 20px; border-bottom: 1px solid #F0F1F3; display: flex; flex-direction: column; gap: 5px;">
                <span style="font-size: 15px; font-weight: 800;">دلایل انتشار فوری</span>
                <span style="font-size: 12px; color: #9AA0A8; line-height: 1.9;">rsSetCountNote</span>
              </div>
              <div class="sc-for" list="rsItems" as="i" hint-placeholder-count="6" data-sc="for">
                <div style="padding: 13px 20px; border-bottom: 1px solid #F4F5F7; display: flex; align-items: center; gap: 11px; flex-wrap: wrap;">
                  <span style="flex: 0 0 26px; width: 26px; height: 26px; border-radius: 8px; background: #FEF1EC; color: #D8420F; display: flex; align-items: center; justify-content: center; font-size: 11.5px; font-weight: 800;">i.num</span>
                  <span style="">i.label</span>
                  <div style="margin-inline-start: auto; display: flex; gap: 7px; align-items: center;">
                    <button onClick="i.onToggle" style="">i.toggleIcon i.toggleLabel</button>
                    <button onClick="i.onUp" style="">↑</button>
                    <button onClick="i.onDown" style="">↓</button>
                    <button onClick="i.onDelete" style="width: 34px; height: 34px; border-radius: 10px; border: 1px solid #F5C9C9; background: #fff; color: #C43034; font-size: 12px; font-weight: 800; cursor: pointer; font-family: inherit;">✕</button>
                  </div>
                </div>
              </div>
              <div style="padding: 16px 20px; display: flex; gap: 9px; flex-wrap: wrap;">
                <input type="text" value="rsNewValue" onChange="rsOnNew" placeholder="دلیل انتشار فوری جدید…" style="flex: 1 1 200px; height: 46px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13px; font-family: inherit;" />
                <button onClick="rsAddItem" style="height: 46px; padding: 0 18px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13px; font-weight: 800; cursor: pointer; font-family: inherit;">+ افزودن</button>
              </div>
            </div>
            <div style="display: flex; flex-direction: column; gap: 16px;">
              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 12px;">
                <span style="font-size: 15px; font-weight: 800;">این فهرست کجا دیده می‌شود؟</span>
                <span style="font-size: 12.5px; color: #5A6169; line-height: 2.1; text-wrap: pretty;">در صفحه «صف فعال‌سازی»، وقتی مدیر روی «انتشار فوری» یک پرونده می‌زند، باید یکی از دلایل فعال این فهرست را انتخاب کند و توضیح بنویسد؛ نام مدیر و زمان ثبت می‌شود.</span>
                <button onClick="rsResetList" style="height: 42px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #5A6169; font-size: 12px; font-weight: 700; cursor: pointer; font-family: inherit;">بازگردانی فهرست به پیش‌فرض</button>
              </div>
              <div style="background: #FFF6F2; border: 1px solid #F7CDBB; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 10px;">
                <span style="font-size: 13.5px; font-weight: 800; color: #8A3A1C;">پیش‌نمایش فرم انتشار فوری</span>
                <div style="display: flex; flex-direction: column; gap: 7px;">
                  <div class="sc-for" list="rsPreviewItems" as="p" hint-placeholder-count="5" data-sc="for">
                    <span style="font-size: 12px; font-weight: 700; background: #fff; border: 1px solid #F0D5C8; color: #8A3A1C; padding: 9px 12px; border-radius: 11px; line-height: 1.9;">p.label</span>
                  </div>
                </div>
                <span style="font-size: 11.5px; color: #8A3A1C; line-height: 1.9;">انتشار فوری ظرفیت را موقتاً از حد مجاز بالاتر می‌برد؛ ثبت دلیل برای حسابرسی الزامی است.</span>
              </div>
            </div>
          </div>
        

        
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,320px),1fr)); gap: 20px; align-items: start;">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
              <div style="padding: 17px 20px; border-bottom: 1px solid #F0F1F3; display: flex; flex-direction: column; gap: 5px;">
                <span style="font-size: 15px; font-weight: 800;">دلایل بستن دسترسی خیر</span>
                <span style="font-size: 12px; color: #9AA0A8; line-height: 1.9;">dbSetCountNote</span>
              </div>
              <div class="sc-for" list="dbItems" as="i" hint-placeholder-count="7" data-sc="for">
                <div style="padding: 13px 20px; border-bottom: 1px solid #F4F5F7; display: flex; align-items: center; gap: 11px; flex-wrap: wrap;">
                  <span style="flex: 0 0 26px; width: 26px; height: 26px; border-radius: 8px; background: #FEF5F5; color: #C43034; display: flex; align-items: center; justify-content: center; font-size: 11.5px; font-weight: 800;">i.num</span>
                  <span style="">i.label</span>
                  <div style="margin-inline-start: auto; display: flex; gap: 7px; align-items: center;">
                    <button onClick="i.onToggle" style="">i.toggleIcon i.toggleLabel</button>
                    <button onClick="i.onUp" style="">↑</button>
                    <button onClick="i.onDown" style="">↓</button>
                    <button onClick="i.onDelete" style="width: 34px; height: 34px; border-radius: 10px; border: 1px solid #F5C9C9; background: #fff; color: #C43034; font-size: 12px; font-weight: 800; cursor: pointer; font-family: inherit;">✕</button>
                  </div>
                </div>
              </div>
              <div style="padding: 16px 20px; display: flex; gap: 9px; flex-wrap: wrap;">
                <input type="text" value="dbNewValue" onChange="dbOnNew" placeholder="دلیل بستن دسترسی جدید…" style="flex: 1 1 200px; height: 46px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13px; font-family: inherit;" />
                <button onClick="dbAddItem" style="height: 46px; padding: 0 18px; border: 0; border-radius: 12px; background: #C43034; color: #fff; font-size: 13px; font-weight: 800; cursor: pointer; font-family: inherit;">+ افزودن</button>
              </div>
            </div>
            <div style="display: flex; flex-direction: column; gap: 16px;">
              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 12px;">
                <span style="font-size: 15px; font-weight: 800;">این فهرست کجا دیده می‌شود؟</span>
                <span style="font-size: 12.5px; color: #5A6169; line-height: 2.1; text-wrap: pretty;">در پروفایل هر خیر، بخش «اقدامات مدیریتی» ← پایان حمایت و بستن دسترسی. مدیر باید یکی از دلایل فعال را انتخاب کند و توضیح دقیق (حداقل ۲۵ نویسه) بنویسد؛ نام مدیر و زمان دقیق ثبت می‌شود.</span>
                <button onClick="dbResetList" style="height: 42px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #5A6169; font-size: 12px; font-weight: 700; cursor: pointer; font-family: inherit;">بازگردانی فهرست به پیش‌فرض</button>
              </div>
              <div style="background: #FEF5F5; border: 1px solid #F5C9C9; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 10px;">
                <span style="font-size: 13.5px; font-weight: 800; color: #8E2226;">پیش‌نمایش فرم بستن دسترسی</span>
                <div style="display: flex; flex-direction: column; gap: 7px;">
                  <div class="sc-for" list="dbPreviewItems" as="p" hint-placeholder-count="5" data-sc="for">
                    <span style="font-size: 12px; font-weight: 700; background: #fff; border: 1px solid #F0C9C9; color: #8E2226; padding: 9px 12px; border-radius: 11px; line-height: 1.9;">p.label</span>
                  </div>
                </div>
                <span style="font-size: 11.5px; color: #8C3236; line-height: 1.9;">خیر با دسترسی بسته در فهرست خیرین با برچسب قرمز دیده می‌شود و در پروفایلش باکس قرمز دلیل نمایش داده می‌شود.</span>
              </div>
            </div>
          </div>
        

        
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,320px),1fr)); gap: 20px; align-items: start;">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
              <div style="padding: 17px 20px; border-bottom: 1px solid #F0F1F3; display: flex; flex-direction: column; gap: 5px;">
                <span style="font-size: 15px; font-weight: 800;">دلایل اقدام روی کمپین</span>
                <span style="font-size: 12px; color: #9AA0A8; line-height: 1.9;">cmpSetCountNote</span>
              </div>
              <div class="sc-for" list="cmpItems" as="i" hint-placeholder-count="8" data-sc="for">
                <div style="padding: 13px 20px; border-bottom: 1px solid #F4F5F7; display: flex; align-items: center; gap: 11px; flex-wrap: wrap;">
                  <span style="flex: 0 0 26px; width: 26px; height: 26px; border-radius: 8px; background: #FFF6F2; color: #D8420F; display: flex; align-items: center; justify-content: center; font-size: 11.5px; font-weight: 800;">i.num</span>
                  <span style="">i.label</span>
                  <div style="margin-inline-start: auto; display: flex; gap: 7px; align-items: center;">
                    <button onClick="i.onToggle" style="">i.toggleIcon i.toggleLabel</button>
                    <button onClick="i.onUp" style="">↑</button>
                    <button onClick="i.onDown" style="">↓</button>
                    <button onClick="i.onDelete" style="width: 34px; height: 34px; border-radius: 10px; border: 1px solid #F5C9C9; background: #fff; color: #C43034; font-size: 12px; font-weight: 800; cursor: pointer; font-family: inherit;">✕</button>
                  </div>
                </div>
              </div>
              <div style="padding: 16px 20px; display: flex; gap: 9px; flex-wrap: wrap;">
                <input type="text" value="cmpNewValue" onChange="cmpOnNew" placeholder="دلیل جدید اقدام روی کمپین…" style="flex: 1 1 200px; height: 46px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13px; font-family: inherit;" />
                <button onClick="cmpAdd" style="height: 46px; padding: 0 18px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13px; font-weight: 800; cursor: pointer; font-family: inherit;">+ افزودن</button>
              </div>
            </div>
            <div style="display: flex; flex-direction: column; gap: 16px;">
              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 12px;">
                <span style="font-size: 15px; font-weight: 800;">این فهرست کجا دیده می‌شود؟</span>
                <span style="font-size: 12.5px; color: #5A6169; line-height: 2.1; text-wrap: pretty;">در صفحه هر کمپین، بخش «اقدامات کمپین» — تمدید مهلت، توقف موقت، از سرگیری و بستن کمپین. مدیر باید یکی از دلایل فعال را انتخاب کند و توضیح مکتوب (حداقل ۱۵ نویسه) بنویسد؛ نام و نقش مدیر و زمان دقیق در «گزارش اقدامات روی این کمپین» ثبت می‌شود.</span>
                <button onClick="cmpResetList" style="height: 42px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #5A6169; font-size: 12px; font-weight: 700; cursor: pointer; font-family: inherit;">بازگردانی فهرست به پیش‌فرض</button>
              </div>
              <div style="background: #FFF6F2; border: 1px solid #F7CDBB; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 10px;">
                <span style="font-size: 13.5px; font-weight: 800; color: #8A3A1C;">پیش‌نمایش فرم اقدام</span>
                <div style="display: flex; flex-direction: column; gap: 7px;">
                  <div class="sc-for" list="cmpPreviewItems" as="p" hint-placeholder-count="6" data-sc="for">
                    <span style="font-size: 12px; font-weight: 700; background: #fff; border: 1px solid #F7DCCB; color: #8A3A1C; padding: 9px 12px; border-radius: 11px; line-height: 1.9;">p.label</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        

        
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,320px),1fr)); gap: 20px; align-items: start;">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
              <div style="padding: 17px 20px; border-bottom: 1px solid #F0F1F3; display: flex; flex-direction: column; gap: 5px;">
                <span style="font-size: 15px; font-weight: 800;">دلایل توقف درخواست</span>
                <span style="font-size: 12px; color: #9AA0A8; line-height: 1.9;">htSetCountNote</span>
              </div>
              <div class="sc-for" list="htItems" as="i" hint-placeholder-count="7" data-sc="for">
                <div style="padding: 13px 20px; border-bottom: 1px solid #F4F5F7; display: flex; align-items: center; gap: 11px; flex-wrap: wrap;">
                  <span style="flex: 0 0 26px; width: 26px; height: 26px; border-radius: 8px; background: #FEF5F5; color: #C43034; display: flex; align-items: center; justify-content: center; font-size: 11.5px; font-weight: 800;">i.num</span>
                  <span style="">i.label</span>
                  <div style="margin-inline-start: auto; display: flex; gap: 7px; align-items: center;">
                    <button onClick="i.onToggle" style="">i.toggleIcon i.toggleLabel</button>
                    <button onClick="i.onUp" style="">↑</button>
                    <button onClick="i.onDown" style="">↓</button>
                    <button onClick="i.onDelete" style="width: 34px; height: 34px; border-radius: 10px; border: 1px solid #F5C9C9; background: #fff; color: #C43034; font-size: 12px; font-weight: 800; cursor: pointer; font-family: inherit;">✕</button>
                  </div>
                </div>
              </div>
              <div style="padding: 16px 20px; display: flex; gap: 9px; flex-wrap: wrap;">
                <input type="text" value="htNewValue" onChange="htOnNew" placeholder="دلیل توقف جدید…" style="flex: 1 1 200px; height: 46px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13px; font-family: inherit;" />
                <button onClick="htAdd" style="height: 46px; padding: 0 18px; border: 0; border-radius: 12px; background: #C43034; color: #fff; font-size: 13px; font-weight: 800; cursor: pointer; font-family: inherit;">+ افزودن</button>
              </div>
            </div>
            <div style="display: flex; flex-direction: column; gap: 16px;">
              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 12px;">
                <span style="font-size: 15px; font-weight: 800;">این فهرست کجا دیده می‌شود؟</span>
                <span style="font-size: 12.5px; color: #5A6169; line-height: 2.1; text-wrap: pretty;">در صفحه کامل هر درخواست، وقتی مدیر روی «متوقف کردن درخواست» می‌زند، باید یکی از دلایل فعال این فهرست را انتخاب کند و توضیح کامل بنویسد. ترتیب بالا همان ترتیب نمایش است و دلایل غیرفعال در فرم دیده نمی‌شوند.</span>
                <button onClick="htResetList" style="height: 42px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #5A6169; font-size: 12px; font-weight: 700; cursor: pointer; font-family: inherit;">بازگردانی فهرست به پیش‌فرض</button>
              </div>
              <div style="background: #FEF5F5; border: 1px solid #F5C9C9; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 10px;">
                <span style="font-size: 13.5px; font-weight: 800; color: #8E2226;">پیش‌نمایش فرم توقف</span>
                <div style="display: flex; flex-direction: column; gap: 7px;">
                  <div class="sc-for" list="htPreviewItems" as="p" hint-placeholder-count="5" data-sc="for">
                    <span style="font-size: 12px; font-weight: 700; background: #fff; border: 1px solid #F0C9C9; color: #8E2226; padding: 9px 12px; border-radius: 11px; line-height: 1.9;">p.label</span>
                  </div>
                </div>
                <span style="font-size: 11.5px; color: #8C3236; line-height: 1.9;">توقف هر درخواست با نام مدیر، زمان دقیق، دلیل و توضیح کامل در تاریخچه پرونده ثبت می‌شود.</span>
              </div>
            </div>
          </div>
        

        
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,320px),1fr)); gap: 20px; align-items: start;">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
              <div style="padding: 17px 20px; border-bottom: 1px solid #F0F1F3; display: flex; flex-direction: column; gap: 5px;">
                <span style="font-size: 15px; font-weight: 800;">دلایل بستن تعیین تکلیف</span>
                <span style="font-size: 12px; color: #9AA0A8; line-height: 1.9;">rclSetCountNote</span>
              </div>
              <div class="sc-for" list="rclItems" as="i" hint-placeholder-count="8" data-sc="for">
                <div style="padding: 13px 20px; border-bottom: 1px solid #F4F5F7; display: flex; align-items: center; gap: 11px; flex-wrap: wrap;">
                  <span style="flex: 0 0 26px; width: 26px; height: 26px; border-radius: 8px; background: #EAF7F1; color: #12805A; display: flex; align-items: center; justify-content: center; font-size: 11.5px; font-weight: 800;">i.num</span>
                  <span style="">i.label</span>
                  <div style="margin-inline-start: auto; display: flex; gap: 7px; align-items: center;">
                    <button onClick="i.onToggle" style="">i.toggleIcon i.toggleLabel</button>
                    <button onClick="i.onUp" style="">↑</button>
                    <button onClick="i.onDown" style="">↓</button>
                    <button onClick="i.onDelete" style="width: 34px; height: 34px; border-radius: 10px; border: 1px solid #F5C9C9; background: #fff; color: #C43034; font-size: 12px; font-weight: 800; cursor: pointer; font-family: inherit;">✕</button>
                  </div>
                </div>
              </div>
              <div style="padding: 16px 20px; display: flex; gap: 9px; flex-wrap: wrap;">
                <input type="text" value="rclNewValue" onChange="rclOnNew" placeholder="دلیل بستن جدید…" style="flex: 1 1 200px; height: 46px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13px; font-family: inherit;" />
                <button onClick="rclAdd" style="height: 46px; padding: 0 18px; border: 0; border-radius: 12px; background: #12805A; color: #fff; font-size: 13px; font-weight: 800; cursor: pointer; font-family: inherit;">+ افزودن</button>
              </div>
            </div>
            <div style="display: flex; flex-direction: column; gap: 16px;">
              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 12px;">
                <span style="font-size: 15px; font-weight: 800;">این فهرست کجا دیده می‌شود؟</span>
                <span style="font-size: 12.5px; color: #5A6169; line-height: 2.1; text-wrap: pretty;">در صفحه «تعیین تکلیف و جایگزینی»، وقتی مدیر روی «بستن تعیین تکلیف» می‌زند، باید یکی از دلایل فعال این فهرست را انتخاب کند و توضیح مکتوب بنویسد. بستن بدون دلیل و توضیح امکان‌پذیر نیست.</span>
                <button onClick="rclResetList" style="height: 42px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #5A6169; font-size: 12px; font-weight: 700; cursor: pointer; font-family: inherit;">بازگردانی فهرست به پیش‌فرض</button>
              </div>
              <div style="background: #F7FBF9; border: 1px solid #BFE3D0; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 10px;">
                <span style="font-size: 13.5px; font-weight: 800; color: #0F6B4C;">پیش‌نمایش فرم بستن</span>
                <div style="display: flex; flex-direction: column; gap: 7px;">
                  <div class="sc-for" list="rclPreviewItems" as="p" hint-placeholder-count="6" data-sc="for">
                    <span style="font-size: 12px; font-weight: 700; background: #fff; border: 1px solid #C9E9DA; color: #0F6B4C; padding: 9px 12px; border-radius: 11px; line-height: 1.9;">p.label</span>
                  </div>
                </div>
                <span style="font-size: 11.5px; color: #2F6B54; line-height: 1.9;">هر بستن با نام و نقش مدیر، زمان دقیق، دلیل انتخابی و توضیح کامل در «سابقه کامل اقدامات» ثبت می‌شود و قابل حذف نیست.</span>
              </div>
            </div>
          </div>
        

        
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,320px),1fr)); gap: 20px; align-items: start;">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
              <div style="padding: 17px 20px; border-bottom: 1px solid #F0F1F3; display: flex; flex-direction: column; gap: 5px;">
                <span style="font-size: 15px; font-weight: 800;">دلایل رد درخواست</span>
                <span style="font-size: 12px; color: #9AA0A8; line-height: 1.9;">rjCountNote</span>
              </div>
              <div class="sc-for" list="rjItems" as="i" hint-placeholder-count="8" data-sc="for">
                <div style="padding: 13px 20px; border-bottom: 1px solid #F4F5F7; display: flex; align-items: center; gap: 11px; flex-wrap: wrap;">
                  <span style="flex: 0 0 26px; width: 26px; height: 26px; border-radius: 8px; background: #FEF5F5; color: #C43034; display: flex; align-items: center; justify-content: center; font-size: 11.5px; font-weight: 800;">i.num</span>
                  <span style="font-size: 13.5px; font-weight: 700; min-width: 0; flex: 1 1 160px; line-height: 1.9;">i.label</span>
                  <div style="margin-inline-start: auto; display: flex; gap: 7px; align-items: center;">
                    <button onClick="i.onUp" style="">↑</button>
                    <button onClick="i.onDown" style="">↓</button>
                    <button onClick="i.onDelete" style="width: 34px; height: 34px; border-radius: 10px; border: 1px solid #F5C9C9; background: #fff; color: #C43034; font-size: 12px; font-weight: 800; cursor: pointer; font-family: inherit;">✕</button>
                  </div>
                </div>
              </div>
              <div style="padding: 16px 20px; display: flex; gap: 9px; flex-wrap: wrap;">
                <input type="text" value="rjNewValue" onChange="rjOnNew" placeholder="دلیل رد جدید…" style="flex: 1 1 200px; height: 46px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13.5px; font-family: inherit;" />
                <button onClick="rjAdd" style="height: 46px; padding: 0 18px; border: 0; border-radius: 12px; background: #C43034; color: #fff; font-size: 13px; font-weight: 800; cursor: pointer; font-family: inherit;">+ افزودن دلیل</button>
              </div>
            </div>
            <div style="display: flex; flex-direction: column; gap: 16px;">
              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 12px;">
                <span style="font-size: 15px; font-weight: 800;">این فهرست کجا دیده می‌شود؟</span>
                <span style="font-size: 12.5px; color: #5A6169; line-height: 2.1; text-wrap: pretty;">در صفحه «درخواست‌های کاربران»، وقتی مدیر روی رد درخواست بزند دو مسیر می‌بیند: برگشت برای تکمیل مدارک، یا رد کامل. برای رد کامل باید یکی از همین دلایل را انتخاب کند و دست‌کم ۲۰ نویسه توضیح مکتوب بنویسد؛ دلیل و توضیح برای کاربر ارسال و در تاریخچه پرونده ثبت می‌شود.</span>
                <button onClick="rjReset" style="height: 42px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #5A6169; font-size: 12px; font-weight: 700; cursor: pointer; font-family: inherit;">بازگردانی به فهرست پیش‌فرض</button>
              </div>
              <div style="background: #FEF5F5; border: 1px solid #F5C9C9; border-radius: 18px; padding: 18px; display: flex; gap: 11px; align-items: flex-start;">
                <span style="color: #C43034; font-weight: 800;">⊘</span>
                <span style="font-size: 12px; color: #8E2226; line-height: 2;">حذف یک دلیل، پرونده‌های ردشده قبلی را تغییر نمی‌دهد؛ دلیل ثبت‌شده در تاریخچه آن‌ها باقی می‌ماند.</span>
              </div>
            </div>
          </div>
        

        
          <div class="om-set-2col" style="display: grid; grid-template-columns: minmax(0,1fr) minmax(0,320px); gap: 16px; align-items: start;">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 18px; min-width: 0;">
              <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
                  <span style="font-size: 15px; font-weight: 800;">دلایل انصراف از حمایت</span>
                  <span style="font-size: 12px; color: #9AA0A8; line-height: 1.9;">وقتی خیر در پنل خود «دیگر قصد حمایت ندارم» را می‌زند، باید یکی از این گزینه‌ها را انتخاب کند.</span>
                </div>
                <span style="margin-inline-start: auto; font-size: 11.5px; font-weight: 800; background: #F5F6F8; color: #5A6169; padding: 6px 12px; border-radius: 20px; white-space: nowrap;">wsCount</span>
              </div>

              <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,230px),1fr)); gap: 12px;">
                <label style="display: flex; flex-direction: column; gap: 6px;">
                  <span style="font-size: 11.5px; font-weight: 700; color: #787F88;">عنوان صفحه انصراف</span>
                  <input type="text" value="wsTitle" onChange="wsOnTitle" style="" />
                </label>
                <label style="display: flex; flex-direction: column; gap: 6px; grid-column: 1/-1;">
                  <span style="font-size: 11.5px; font-weight: 700; color: #787F88;">متن راهنما زیر عنوان</span>
                  <textarea rows="2" value="wsNote" onChange="wsOnNote" style=""></textarea>
                </label>
              </div>

              <div style="display: flex; flex-direction: column; gap: 9px;">
                <span style="font-size: 12.5px; font-weight: 800; color: #5A6169; border-inline-start: 3px solid #F4511E; padding-inline-start: 9px;">گزینه‌های انتخابی</span>
                <div class="sc-for" list="wsRows" as="r" hint-placeholder-count="6" data-sc="for">
                  <div style="">
                    <div style="display: flex; flex-direction: column; gap: 3px;">
                      <button onClick="r.up" style="width: 28px; height: 24px; border: 1px solid #EDEEF1; border-radius: 8px; background: #fff; color: #5A6169; font-size: 10px; cursor: pointer; font-family: inherit;">▲</button>
                      <button onClick="r.down" style="width: 28px; height: 24px; border: 1px solid #EDEEF1; border-radius: 8px; background: #fff; color: #5A6169; font-size: 10px; cursor: pointer; font-family: inherit;">▼</button>
                    </div>
                    <input type="text" value="r.label" onChange="r.onLabel" style="flex: 1 1 200px; min-width: 0; height: 42px; border: 1.5px solid #E3E6EA; border-radius: 11px; padding: 0 11px; font-size: 13px; font-weight: 700; font-family: inherit;" />
                    <input type="text" value="r.followUp" onChange="r.onFollowUp" placeholder="اقدام پیشنهادی مجمع…" style="flex: 1 1 160px; min-width: 0; height: 42px; border: 1px solid #EDEEF1; border-radius: 11px; padding: 0 11px; font-size: 12px; color: #5A6169; font-family: inherit;" />
                    <button onClick="r.toggle" style="">r.toggleLabel</button>
                    <button onClick="r.remove" style="flex: 0 0 32px; width: 32px; height: 32px; border-radius: 9px; border: 1px solid #F5C9C9; background: #fff; color: #C43034; font-size: 11px; font-weight: 800; cursor: pointer; font-family: inherit;">✕</button>
                  </div>
                </div>
                <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center; background: #FAFAFB; border: 1.5px dashed #E3E6EA; border-radius: 14px; padding: 12px;">
                  <input type="text" value="wsNew" onChange="wsOnNew" placeholder="متن گزینه جدید…" style="flex: 1 1 220px; height: 44px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 12px; font-size: 13px; font-weight: 700; font-family: inherit;" />
                  <button onClick="wsAdd" style="height: 44px; padding: 0 16px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13px; font-weight: 800; cursor: pointer; font-family: inherit;">+ افزودن گزینه</button>
                  <button onClick="wsReset" style="height: 44px; padding: 0 14px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; cursor: pointer; font-family: inherit;">بازگردانی</button>
                </div>
              </div>
            </div>

            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 12px; min-width: 0;">
              <span style="font-size: 15px; font-weight: 800;">پیش‌نمایش در پنل خیر</span>
              <span style="font-size: 13.5px; font-weight: 800;">wsTitle</span>
              <span style="font-size: 11.5px; color: #9AA0A8; line-height: 1.95;">wsNote</span>
              <div class="sc-for" list="wsRows" as="r" hint-placeholder-count="6" data-sc="for">
                <span style="font-size: 12.5px; font-weight: 700; color: #3A4048; border: 1.5px solid #EFF0F2; border-radius: 12px; padding: 11px 12px; line-height: 1.8;">r.label</span>
              </div>
              <span style="font-size: 11.5px; color: #8A9099; line-height: 1.95; background: #FEF3E7; border: 1px solid #F3D9BD; border-radius: 11px; padding: 10px 12px;">پس از ثبت انصراف، پرونده در پنل خیر رنگ متفاوت می‌گیرد و تا تایید مدیر در پنل او می‌ماند؛ سپس به صف «تعیین تکلیف و جایگزینی» منتقل می‌شود.</span>
            </div>
          </div>
        

        
          <div class="om-set-2col" style="display: grid; grid-template-columns: minmax(0,1fr) minmax(0,360px); gap: 16px; align-items: start;">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 18px; min-width: 0;">
              <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
                  <span style="font-size: 15px; font-weight: 800;">اطلاعیه سایت</span>
                  <span style="font-size: 12px; color: #9AA0A8; line-height: 1.9;">وقتی فعال باشد، در همه صفحات سایت دیده می‌شود و در صفحه اصلی می‌تواند تمام‌صفحه باشد.</span>
                </div>
                <button onClick="nvToggleActive" style="">nvActiveLabel</button>
              </div>

              <div style="display: flex; flex-direction: column; gap: 9px;">
                <span style="font-size: 12.5px; font-weight: 800; color: #5A6169; border-inline-start: 3px solid #F4511E; padding-inline-start: 9px;">نحوه نمایش</span>
                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                  <div class="sc-for" list="nvModes" as="m" hint-placeholder-count="2" data-sc="for">
                    <button onClick="m.onClick" style="">m.label</button>
                  </div>
                </div>
                <span style="font-size: 11.5px; color: #9AA0A8; line-height: 1.9;">nvModeNote</span>
              </div>

              <div style="display: flex; flex-direction: column; gap: 9px;">
                <span style="font-size: 12.5px; font-weight: 800; color: #5A6169; border-inline-start: 3px solid #F4511E; padding-inline-start: 9px;">شدت پیام</span>
                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                  <div class="sc-for" list="nvTones" as="t" hint-placeholder-count="3" data-sc="for">
                    <button onClick="t.onClick" style="">t.label</button>
                  </div>
                </div>
              </div>

              <div style="display: flex; flex-direction: column; gap: 12px;">
                <span style="font-size: 12.5px; font-weight: 800; color: #5A6169; border-inline-start: 3px solid #F4511E; padding-inline-start: 9px;">متن اطلاعیه</span>
                <label style="display: flex; flex-direction: column; gap: 6px;">
                  <span style="font-size: 11.5px; font-weight: 700; color: #787F88;">عنوان</span>
                  <input type="text" value="nvTitle" onChange="nvOnTitle" style="" />
                </label>
                <label style="display: flex; flex-direction: column; gap: 6px;">
                  <span style="font-size: 11.5px; font-weight: 700; color: #787F88;">متن توضیح</span>
                  <textarea rows="3" value="nvText" onChange="nvOnText" style=""></textarea>
                </label>
              </div>

              <div style="display: flex; flex-direction: column; gap: 12px;">
                <span style="font-size: 12.5px; font-weight: 800; color: #5A6169; border-inline-start: 3px solid #F4511E; padding-inline-start: 9px;">بازه عدم دسترسی</span>
                <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,150px),1fr)); gap: 12px;">
                  <label style="display: flex; flex-direction: column; gap: 6px;">
                    <span style="font-size: 11.5px; font-weight: 700; color: #787F88;">از ساعت</span>
                    <input type="text" value="nvFrom" onChange="nvOnFrom" placeholder="۲۳:۰۰" style="" />
                  </label>
                  <label style="display: flex; flex-direction: column; gap: 6px;">
                    <span style="font-size: 11.5px; font-weight: 700; color: #787F88;">تا ساعت</span>
                    <input type="text" value="nvTo" onChange="nvOnTo" placeholder="۰۲:۰۰" style="" />
                  </label>
                  <label style="display: flex; flex-direction: column; gap: 6px;">
                    <span style="font-size: 11.5px; font-weight: 700; color: #787F88;">توضیح تاریخ</span>
                    <input type="text" value="nvDateNote" onChange="nvOnDateNote" placeholder="امشب، ۵ شهریور" style="" />
                  </label>
                </div>
                <span style="font-size: 11.5px; color: #9AA0A8; line-height: 1.9;">اگر ساعت‌ها را خالی بگذارید، بخش بازه زمانی نمایش داده نمی‌شود.</span>
              </div>

              <div style="display: flex; flex-direction: column; gap: 12px;">
                <span style="font-size: 12.5px; font-weight: 800; color: #5A6169; border-inline-start: 3px solid #F4511E; padding-inline-start: 9px;">دکمه و رفتار</span>
                <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,200px),1fr)); gap: 12px;">
                  <label style="display: flex; flex-direction: column; gap: 6px;">
                    <span style="font-size: 11.5px; font-weight: 700; color: #787F88;">متن دکمه (اختیاری)</span>
                    <input type="text" value="nvCta" onChange="nvOnCta" style="" />
                  </label>
                  <label style="display: flex; flex-direction: column; gap: 6px;">
                    <span style="font-size: 11.5px; font-weight: 700; color: #787F88;">لینک دکمه</span>
                    <div style="display: flex; gap: 8px;">
                      <input type="text" dir="ltr" value="nvCtaLink" onChange="nvOnCtaLink" style="" />
                      <select onChange="nvOnPickPage" style="flex: 0 1 120px; min-width: 0; height: 44px; border: 1px solid #EDEEF1; border-radius: 11px; background: #fff; padding: 0 9px; font-size: 11.5px; color: #5A6169; font-family: inherit;">
                        <div class="sc-for" list="ctPageOptions" as="o" hint-placeholder-count="13" data-sc="for">
                          <option value="o.value">o.label</option>
                        </div>
                      </select>
                    </div>
                  </label>
                </div>
                <button onClick="nvToggleDismiss" style="">nvDismissLabel</button>
              </div>

              <button onClick="nvReset" style="align-self: flex-start; height: 42px; padding: 0 15px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; cursor: pointer; font-family: inherit;">بازگردانی به پیش‌فرض</button>
            </div>

            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 14px; min-width: 0;">
              <span style="font-size: 15px; font-weight: 800;">پیش‌نمایش</span>
              <span style="font-size: 11.5px; color: #9AA0A8;">نوار اطلاعیه بالای همه صفحات</span>
              <div style="">
                <span style="">nvBarIcon</span>
                <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
                  <span style="font-size: 12.5px; font-weight: 800;">nvTitle</span>
                  <span style="font-size: 11.5px; line-height: 1.9; opacity: .85;">nvText</span>
                  
                    <span style="font-size: 11.5px; font-weight: 800;">nvWindowLabel</span>
                  
                </div>
              </div>
              <span style="font-size: 11.5px; color: #9AA0A8;">حالت تمام‌صفحه در صفحه اصلی</span>
              <div style="background: #15181D; border-radius: 16px; padding: 16px; display: flex; align-items: center; justify-content: center;">
                <div style="width: 100%; background: #fff; border-radius: 16px; padding: 16px; display: flex; flex-direction: column; gap: 9px; align-items: center; text-align: center;">
                  <span style="">nvBarIcon</span>
                  <span style="font-size: 13.5px; font-weight: 800; line-height: 1.6;">nvTitle</span>
                  <span style="font-size: 11.5px; color: #5A6169; line-height: 1.95;">nvText</span>
                  
                    <span style="font-size: 15px; font-weight: 800; color: #D8420F; direction: ltr;">nvFrom — nvTo</span>
                  
                </div>
              </div>
              <span style="font-size: 11.5px; color: #9AA0A8; line-height: 1.9;">nvStatusNote</span>
              <a href="سایت دست یاری.dc.html" style="height: 44px; border: 1.5px solid #E3E6EA; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 12.5px; font-weight: 800; color: #23262B; text-decoration: none;">دیدن روی سایت ↗</a>
            </div>
          </div>
        

        
          <div class="om-set-2col" style="display: grid; grid-template-columns: minmax(0,300px) minmax(0,1fr); gap: 16px; align-items: start;">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden; min-width: 0;">
              <div style="padding: 15px 18px; border-bottom: 1px solid #F0F1F3; display: flex; flex-direction: column; gap: 4px;">
                <span style="font-size: 14.5px; font-weight: 800;">فهرست صفحات</span>
                <span style="font-size: 11.5px; color: #9AA0A8;">یک صفحه را انتخاب کنید تا همه اطلاعاتش را ویرایش کنید.</span>
              </div>
              <div style="padding: 10px; display: flex; flex-direction: column; gap: 6px; max-height: 520px; overflow-y: auto;">
                <div class="sc-for" list="pgList" as="p" hint-placeholder-count="10" data-sc="for">
                  <div onClick="p.onSelect" style="">
                    <span style=""></span>
                    <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0; flex: 1;">
                      <span style="">p.name</span>
                      <span style="font-size: 11px; color: #9AA0A8; direction: ltr; text-align: right;">p.slug</span>
                    </div>
                    
                      <span style="font-size: 10.5px; font-weight: 800; background: #F2F3F5; color: #9AA0A8; padding: 3px 8px; border-radius: 20px;">غیرفعال</span>
                    
                  </div>
                </div>
              </div>
            </div>

            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden; min-width: 0;">
              <div style="padding: 15px 20px; border-bottom: 1px solid #F0F1F3; display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
                  <span style="font-size: 11.5px; font-weight: 800; color: #D8420F;">ویرایش صفحه</span>
                  <span style="font-size: 16px; font-weight: 800; letter-spacing: -.3px;">pgName</span>
                </div>
                <span style="font-size: 11.5px; color: #9AA0A8; direction: ltr;">pgFile</span>
                <button onClick="pgToggleActive" style="">pgActiveLabel</button>
              </div>
              <div style="padding: 18px 20px 22px; display: flex; flex-direction: column; gap: 20px;">

                <div style="display: flex; flex-direction: column; gap: 12px;">
                  <span style="font-size: 12.5px; font-weight: 800; color: #5A6169;">معرفی صفحه</span>
                  <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,220px),1fr)); gap: 12px;">
                    <label style="display: flex; flex-direction: column; gap: 6px;">
                      <span style="font-size: 11.5px; font-weight: 700; color: #787F88;">نام نمایشی در پنل</span>
                      <input type="text" value="pgName" onChange="pgOnName" style="" />
                    </label>
                    <label style="display: flex; flex-direction: column; gap: 6px;">
                      <span style="font-size: 11.5px; font-weight: 700; color: #787F88;">آدرس (Slug)</span>
                      <input type="text" dir="ltr" value="pgSlug" onChange="pgOnSlug" style="" />
                    </label>
                  </div>
                </div>

                <div style="display: flex; flex-direction: column; gap: 12px;">
                  <span style="font-size: 12.5px; font-weight: 800; color: #5A6169;">محتوای بالای صفحه</span>
                  <label style="display: flex; flex-direction: column; gap: 6px;">
                    <span style="font-size: 11.5px; font-weight: 700; color: #787F88;">تیتر اصلی (H1)</span>
                    <input type="text" value="pgH1" onChange="pgOnH1" placeholder="بدون تیتر ثابت" style="" />
                  </label>
                  <label style="display: flex; flex-direction: column; gap: 6px;">
                    <span style="font-size: 11.5px; font-weight: 700; color: #787F88;">زیرتیتر</span>
                    <textarea rows="2" value="pgSub" onChange="pgOnSub" style=""></textarea>
                  </label>
                  <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,220px),1fr)); gap: 12px;">
                    <label style="display: flex; flex-direction: column; gap: 6px;">
                      <span style="font-size: 11.5px; font-weight: 700; color: #787F88;">متن دکمه اقدام</span>
                      <input type="text" value="pgCta" onChange="pgOnCta" placeholder="بدون دکمه" style="" />
                    </label>
                    <label style="display: flex; flex-direction: column; gap: 6px;">
                      <span style="font-size: 11.5px; font-weight: 700; color: #787F88;">لینک دکمه</span>
                      <div style="display: flex; gap: 8px;">
                        <input type="text" dir="ltr" value="pgCtaLink" onChange="pgOnCtaLink" style="" />
                        <select onChange="pgOnPickCtaPage" style="flex: 0 1 130px; min-width: 0; height: 44px; border: 1px solid #EDEEF1; border-radius: 11px; background: #fff; padding: 0 9px; font-size: 11.5px; color: #5A6169; font-family: inherit;">
                          <div class="sc-for" list="pgPageOptions" as="o" hint-placeholder-count="13" data-sc="for">
                            <option value="o.value">o.label</option>
                          </div>
                        </select>
                      </div>
                    </label>
                  </div>
                </div>

                <div style="display: flex; flex-direction: column; gap: 12px;">
                  <span style="font-size: 12.5px; font-weight: 800; color: #5A6169;">سئو و اشتراک‌گذاری</span>
                  <label style="display: flex; flex-direction: column; gap: 6px;">
                    <span style="font-size: 11.5px; font-weight: 700; color: #787F88;">عنوان مرورگر (Title)</span>
                    <input type="text" value="pgTitle" onChange="pgOnTitle" style="" />
                    <span style="">pgTitleLen نویسه — مطلوب ۳۰ تا ۶۰</span>
                  </label>
                  <label style="display: flex; flex-direction: column; gap: 6px;">
                    <span style="font-size: 11.5px; font-weight: 700; color: #787F88;">توضیح متا (Description)</span>
                    <textarea rows="3" value="pgDesc" onChange="pgOnDesc" style=""></textarea>
                    <span style="">pgDescLen نویسه — مطلوب ۷۰ تا ۱۶۰</span>
                  </label>
                  <label style="display: flex; flex-direction: column; gap: 6px;">
                    <span style="font-size: 11.5px; font-weight: 700; color: #787F88;">کلمات کلیدی (با کاما جدا کنید)</span>
                    <input type="text" value="pgKeywords" onChange="pgOnKeywords" style="" />
                  </label>
                  <div style="display: flex; gap: 9px; flex-wrap: wrap;">
                    <button onClick="pgToggleNoindex" style="">pgNoindexLabel</button>
                    <button onClick="pgToggleSitemap" style="">pgSitemapLabel</button>
                  </div>
                </div>

                <div style="display: flex; flex-direction: column; gap: 9px; background: #FBFBFC; border: 1px solid #EFF0F2; border-radius: 16px; padding: 14px;">
                  <span style="font-size: 11.5px; font-weight: 800; color: #5A6169;">پیش‌نمایش نتیجه جست‌وجو</span>
                  <span style="font-size: 12px; color: #12805A; direction: ltr; text-align: right;">pgPreviewUrl</span>
                  <span style="font-size: 16px; font-weight: 700; color: #1A56C4; line-height: 1.7;">pgTitle</span>
                  <span style="font-size: 12.5px; color: #5A6169; line-height: 1.95;">pgDesc</span>
                </div>

                <div style="display: flex; gap: 9px; flex-wrap: wrap;">
                  <a href="pgFile" style="height: 44px; padding: 0 15px; border: 1.5px solid #E3E6EA; border-radius: 12px; background: #fff; color: #23262B; font-size: 12.5px; font-weight: 800; display: flex; align-items: center; text-decoration: none;">دیدن صفحه ↗</a>
                  <button onClick="pgResetOne" style="height: 44px; padding: 0 15px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; cursor: pointer; font-family: inherit;">بازگردانی این صفحه</button>
                  <button onClick="pgResetAll" style="height: 44px; padding: 0 15px; border: 1px solid #F5C9C9; border-radius: 12px; background: #fff; color: #C43034; font-size: 12.5px; font-weight: 700; cursor: pointer; font-family: inherit;">بازگردانی همه صفحات</button>
                </div>
              </div>
            </div>
          </div>
        

        
          <div class="om-set-2col" style="display: grid; grid-template-columns: minmax(0,300px) minmax(0,1fr); gap: 16px; align-items: start;">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden; min-width: 0;">
              <div style="padding: 15px 18px; border-bottom: 1px solid #F0F1F3; display: flex; flex-direction: column; gap: 4px;">
                <span style="font-size: 14.5px; font-weight: 800;">صفحه را انتخاب کنید</span>
                <span style="font-size: 11.5px; color: #9AA0A8; line-height: 1.9;">همه متن‌های ثابت هر صفحه — برچسب، تیتر، توضیح، دکمه‌ها و پیام‌ها.</span>
              </div>
              <div style="padding: 10px; display: flex; flex-direction: column; gap: 6px; max-height: 520px; overflow-y: auto;">
                <div class="sc-for" list="ctList" as="p" hint-placeholder-count="10" data-sc="for">
                  <div onClick="p.onSelect" style="">
                    <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0; flex: 1;">
                      <span style="">p.name</span>
                      <span style="">p.count متن قابل ویرایش</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden; min-width: 0;">
              <div style="padding: 15px 20px; border-bottom: 1px solid #F0F1F3; display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
                  <span style="font-size: 11.5px; font-weight: 800; color: #D8420F;">متن‌های صفحه</span>
                  <span style="font-size: 16px; font-weight: 800; letter-spacing: -.3px;">ctPageName</span>
                </div>
                <button onClick="ctReset" style="margin-inline-start: auto; height: 40px; padding: 0 14px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; cursor: pointer; font-family: inherit;">بازگردانی متن‌های این صفحه</button>
              </div>
              <div style="padding: 18px 20px 22px; display: flex; flex-direction: column; gap: 20px;">
                <div class="sc-for" list="ctSections" as="sec" hint-placeholder-count="5" data-sc="for">
                  <div style="display: flex; flex-direction: column; gap: 12px;">
                    <span style="font-size: 12.5px; font-weight: 800; color: #5A6169; border-inline-start: 3px solid #F4511E; padding-inline-start: 9px;">sec.section</span>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,230px),1fr)); gap: 12px;">
                      <div class="sc-for" list="sec.fields" as="f" hint-placeholder-count="5" data-sc="for">
                        <label style="">
                          <span style="font-size: 11.5px; font-weight: 700; color: #787F88;">f.label</span>
                          
                            <textarea rows="3" value="f.value" onChange="f.onChange" style=""></textarea>
                          
                          
                            <div style="display: flex; gap: 8px;">
                              <input type="text" dir="ltr" value="f.value" onChange="f.onChange" style="" />
                              <select onChange="f.onPickPage" style="flex: 0 1 120px; min-width: 0; height: 44px; border: 1px solid #EDEEF1; border-radius: 11px; background: #fff; padding: 0 9px; font-size: 11.5px; color: #5A6169; font-family: inherit;">
                                <div class="sc-for" list="ctPageOptions" as="o" hint-placeholder-count="13" data-sc="for">
                                  <option value="o.value">o.label</option>
                                </div>
                              </select>
                            </div>
                          
                          
                            <input type="text" value="f.value" onChange="f.onChange" style="" />
                          
                        </label>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        

        
          <div class="om-set-2col" style="display: grid; grid-template-columns: minmax(0,1fr) minmax(0,320px); gap: 16px; align-items: start;">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 16px; min-width: 0;">
              <div style="display: flex; flex-direction: column; gap: 4px;">
                <span style="font-size: 15px; font-weight: 800;">لوگو، فاویکن و تصاویر برند</span>
                <span style="font-size: 12px; color: #9AA0A8; line-height: 1.9;">مسیر فایل یا آدرس تصویر را وارد کنید؛ همه صفحات و فوتر از همینجا می‌خوانند.</span>
              </div>
              <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,230px),1fr)); gap: 12px;">
                <div class="sc-for" list="brFields" as="f" hint-placeholder-count="9" data-sc="for">
                  <label style="display: flex; flex-direction: column; gap: 6px;">
                    <span style="font-size: 11.5px; font-weight: 700; color: #787F88;">f.label</span>
                    <input type="text" dir="f.dir" value="f.value" onChange="f.onChange" style="" />
                  </label>
                </div>
              </div>
              <button onClick="brReset" style="align-self: flex-start; height: 42px; padding: 0 15px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; cursor: pointer; font-family: inherit;">بازگردانی به پیش‌فرض</button>
            </div>

            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 16px; min-width: 0; grid-column: 1/-1;">
              <div style="display: flex; flex-direction: column; gap: 4px;">
                <span style="font-size: 15px; font-weight: 800;">نوار بالا و دکمه‌های هدر</span>
                <span style="font-size: 12px; color: #9AA0A8; line-height: 1.9;">این متن‌ها و لینک‌ها در هدر همه صفحات سایت نمایش داده می‌شوند.</span>
              </div>
              <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,230px),1fr)); gap: 12px;">
                <div class="sc-for" list="hdFields" as="f" hint-placeholder-count="11" data-sc="for">
                  <label style="display: flex; flex-direction: column; gap: 6px;">
                    <span style="font-size: 11.5px; font-weight: 700; color: #787F88;">f.label</span>
                    
                      <div style="display: flex; gap: 8px;">
                        <input type="text" dir="ltr" value="f.value" onChange="f.onChange" style="" />
                        <select onChange="f.onPickPage" style="flex: 0 1 120px; min-width: 0; height: 44px; border: 1px solid #EDEEF1; border-radius: 11px; background: #fff; padding: 0 9px; font-size: 11.5px; color: #5A6169; font-family: inherit;">
                          <div class="sc-for" list="ctPageOptions" as="o" hint-placeholder-count="13" data-sc="for">
                            <option value="o.value">o.label</option>
                          </div>
                        </select>
                      </div>
                    
                    
                      <input type="text" value="f.value" onChange="f.onChange" style="" />
                    
                  </label>
                </div>
              </div>
              <button onClick="hdReset" style="align-self: flex-start; height: 42px; padding: 0 15px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; cursor: pointer; font-family: inherit;">بازگردانی هدر</button>
            </div>

            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 14px; min-width: 0;">
              <span style="font-size: 15px; font-weight: 800;">پیش‌نمایش</span>
              <div style="display: flex; flex-direction: column; gap: 7px;">
                <span style="font-size: 11.5px; color: #9AA0A8;">لوگوی روشن (هدر)</span>
                <div style="background: #F7F8F9; border: 1px solid #EFF0F2; border-radius: 14px; padding: 14px; display: flex; align-items: center; justify-content: center; min-height: 84px;">
                  <div style=""></div>
                </div>
              </div>
              <div style="display: flex; flex-direction: column; gap: 7px;">
                <span style="font-size: 11.5px; color: #9AA0A8;">لوگوی تیره (فوتر)</span>
                <div style="background: #15181D; border-radius: 14px; padding: 14px; display: flex; align-items: center; justify-content: center; min-height: 84px;">
                  <div style=""></div>
                </div>
              </div>
              <div style="display: flex; align-items: center; gap: 11px; background: #FBFBFC; border: 1px solid #EFF0F2; border-radius: 13px; padding: 11px 12px;">
                <div style=""></div>
                <span style="font-size: 12.5px; font-weight: 700; min-width: 0;">brSiteName</span>
                <span style="margin-inline-start: auto; font-size: 11px; color: #9AA0A8;">فاویکن در تب مرورگر</span>
              </div>
            </div>
          </div>
        

        
          <div class="om-set-2col" style="display: grid; grid-template-columns: minmax(0,1fr) minmax(0,320px); gap: 16px; align-items: start;">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 18px; min-width: 0;">
              <div style="display: flex; flex-direction: column; gap: 4px;">
                <span style="font-size: 15px; font-weight: 800;">فوتر سایت</span>
                <span style="font-size: 12px; color: #9AA0A8; line-height: 1.9;">متن معرفی، ستون‌ها و لینک‌ها و نوار پایینی — در همه صفحات سایت.</span>
              </div>

              <div style="display: flex; flex-direction: column; gap: 12px;">
                <span style="font-size: 12.5px; font-weight: 800; color: #5A6169; border-inline-start: 3px solid #F4511E; padding-inline-start: 9px;">متن‌های عمومی</span>
                <label style="display: flex; flex-direction: column; gap: 6px;">
                  <span style="font-size: 11.5px; font-weight: 700; color: #787F88;">متن معرفی کنار لوگو</span>
                  <textarea rows="2" value="ftIntro" onChange="onFtIntro" style=""></textarea>
                </label>
                <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,230px),1fr)); gap: 12px;">
                  <label style="display: flex; flex-direction: column; gap: 6px;">
                    <span style="font-size: 11.5px; font-weight: 700; color: #787F88;">متن مجوز و شماره ثبت</span>
                    <input type="text" value="ftLegal" onChange="onFtLegal" style="" />
                  </label>
                  <label style="display: flex; flex-direction: column; gap: 6px;">
                    <span style="font-size: 11.5px; font-weight: 700; color: #787F88;">متن کپی‌رایت</span>
                    <input type="text" value="ftCopyright" onChange="onFtCopyright" style="" />
                  </label>
                  <label style="display: flex; flex-direction: column; gap: 6px;">
                    <span style="font-size: 11.5px; font-weight: 700; color: #787F88;">نشانی در نوار پایین</span>
                    <input type="text" value="ftAddress" onChange="onFtAddress" style="" />
                  </label>
                </div>
              </div>

              <div style="display: flex; flex-direction: column; gap: 12px;">
                <span style="font-size: 12.5px; font-weight: 800; color: #5A6169; border-inline-start: 3px solid #F4511E; padding-inline-start: 9px;">ستون‌های لینک</span>
                <div class="sc-for" list="ftColumns" as="c" hint-placeholder-count="3" data-sc="for">
                  <div style="">
                    <div style="display: flex; gap: 9px; align-items: center; flex-wrap: wrap;">
                      <div style="display: flex; flex-direction: column; gap: 3px;">
                        <button onClick="c.up" style="width: 28px; height: 24px; border: 1px solid #EDEEF1; border-radius: 8px; background: #fff; color: #5A6169; font-size: 10px; cursor: pointer; font-family: inherit;">▲</button>
                        <button onClick="c.down" style="width: 28px; height: 24px; border: 1px solid #EDEEF1; border-radius: 8px; background: #fff; color: #5A6169; font-size: 10px; cursor: pointer; font-family: inherit;">▼</button>
                      </div>
                      <input type="text" value="c.title" onChange="c.onTitle" placeholder="عنوان ستون…" style="flex: 1 1 160px; min-width: 0; height: 42px; border: 1.5px solid #E3E6EA; border-radius: 11px; padding: 0 11px; font-size: 13px; font-weight: 800; font-family: inherit;" />
                      <button onClick="c.toggle" style="">c.toggleLabel</button>
                      <button onClick="c.remove" style="flex: 0 0 32px; width: 32px; height: 32px; border-radius: 9px; border: 1px solid #F5C9C9; background: #fff; color: #C43034; font-size: 11px; font-weight: 800; cursor: pointer; font-family: inherit;">✕</button>
                    </div>
                    <div class="sc-for" list="c.links" as="l" hint-placeholder-count="4" data-sc="for">
                      <div style="">
                        <span style="color: #C9CDD3; font-size: 12px;">↳</span>
                        <div style="display: flex; flex-direction: column; gap: 3px;">
                          <button onClick="l.up" style="width: 26px; height: 22px; border: 1px solid #EDEEF1; border-radius: 7px; background: #fff; color: #5A6169; font-size: 9px; cursor: pointer; font-family: inherit;">▲</button>
                          <button onClick="l.down" style="width: 26px; height: 22px; border: 1px solid #EDEEF1; border-radius: 7px; background: #fff; color: #5A6169; font-size: 9px; cursor: pointer; font-family: inherit;">▼</button>
                        </div>
                        <input type="text" value="l.label" onChange="l.onLabel" style="flex: 1 1 140px; min-width: 0; height: 38px; border: 1.5px solid #E3E6EA; border-radius: 10px; padding: 0 10px; font-size: 12.5px; font-weight: 700; font-family: inherit;" />
                        <input type="text" dir="ltr" value="l.link" onChange="l.onLink" style="flex: 1 1 140px; min-width: 0; height: 38px; border: 1px solid #EDEEF1; border-radius: 10px; padding: 0 10px; font-size: 11.5px; color: #5A6169; text-align: right; font-family: inherit;" />
                        <select onChange="l.onPickPage" style="flex: 0 1 120px; min-width: 0; height: 38px; border: 1px solid #EDEEF1; border-radius: 10px; background: #fff; padding: 0 9px; font-size: 11.5px; color: #5A6169; font-family: inherit;">
                          <div class="sc-for" list="ctPageOptions" as="o" hint-placeholder-count="13" data-sc="for">
                            <option value="o.value">o.label</option>
                          </div>
                        </select>
                        <button onClick="l.toggle" style="">l.toggleLabel</button>
                        <button onClick="l.remove" style="flex: 0 0 28px; width: 28px; height: 28px; border-radius: 8px; border: 1px solid #F5C9C9; background: #fff; color: #C43034; font-size: 10px; font-weight: 800; cursor: pointer; font-family: inherit;">✕</button>
                      </div>
                    </div>
                    <div style="display: flex; gap: 7px; flex-wrap: wrap; align-items: center; padding-inline-start: 22px;">
                      <input type="text" value="c.newLabel" onChange="c.onNewLabel" placeholder="عنوان لینک جدید…" style="flex: 1 1 140px; min-width: 0; height: 38px; border: 1px dashed #DDE0E4; border-radius: 10px; padding: 0 10px; font-size: 12px; font-family: inherit;" />
                      <input type="text" dir="ltr" value="c.newLink" onChange="c.onNewLink" placeholder="لینک…" style="flex: 1 1 140px; min-width: 0; height: 38px; border: 1px dashed #DDE0E4; border-radius: 10px; padding: 0 10px; font-size: 11.5px; text-align: right; font-family: inherit;" />
                      <button onClick="c.addLink" style="height: 38px; padding: 0 12px; border: 1px solid #E3E6EA; border-radius: 10px; background: #fff; color: #23262B; font-size: 12px; font-weight: 800; cursor: pointer; font-family: inherit;">+ لینک</button>
                    </div>
                  </div>
                </div>
                <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center; background: #FAFAFB; border: 1.5px dashed #E3E6EA; border-radius: 14px; padding: 12px;">
                  <input type="text" value="ftNewCol" onChange="onFtNewCol" placeholder="عنوان ستون جدید…" style="flex: 1 1 200px; height: 44px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 12px; font-size: 13px; font-weight: 700; font-family: inherit;" />
                  <button onClick="ftAddCol" style="height: 44px; padding: 0 16px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13px; font-weight: 800; cursor: pointer; font-family: inherit;">+ افزودن ستون</button>
                  <button onClick="ftReset" style="height: 44px; padding: 0 14px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; cursor: pointer; font-family: inherit;">بازگردانی فوتر</button>
                </div>
              </div>
            </div>

            <div style="background: #15181D; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 14px; min-width: 0;">
              <span style="font-size: 14px; font-weight: 800; color: #fff;">پیش‌نمایش فوتر</span>
              <div style=""></div>
              <span style="font-size: 11.5px; color: rgba(255,255,255,.6); line-height: 2;">ftIntro</span>
              <div class="sc-for" list="ftPreview" as="c" hint-placeholder-count="3" data-sc="for">
                <div style="display: flex; flex-direction: column; gap: 6px;">
                  <span style="font-size: 12.5px; font-weight: 800; color: #fff;">c.title</span>
                  <div class="sc-for" list="c.links" as="l" hint-placeholder-count="4" data-sc="for">
                    <span style="font-size: 11.5px; color: rgba(255,255,255,.55);">l.label</span>
                  </div>
                </div>
              </div>
              <span style="font-size: 11px; color: rgba(255,255,255,.4); border-top: 1px solid rgba(255,255,255,.1); padding-top: 11px;">ftCopyright</span>
            </div>
          </div>
        

        
          <div class="om-set-2col" style="display: grid; grid-template-columns: minmax(0,1fr) minmax(0,320px); gap: 16px; align-items: start;">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 16px; min-width: 0;">
              <div style="display: flex; flex-direction: column; gap: 4px;">
                <span style="font-size: 15px; font-weight: 800;">اطلاعات کلی سایت</span>
                <span style="font-size: 12px; color: #9AA0A8; line-height: 1.9;">این مقادیر در همه صفحات و فوتر به کار می‌روند و جایی که صفحه مقدار خالی دارد جایگزین می‌شوند.</span>
              </div>
              <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,220px),1fr)); gap: 12px;">
                <div class="sc-for" list="seoFields" as="f" hint-placeholder-count="10" data-sc="for">
                  <label style="display: flex; flex-direction: column; gap: 6px;">
                    <span style="font-size: 11.5px; font-weight: 700; color: #787F88;">f.label</span>
                    <input type="text" value="f.value" onChange="f.onChange" style="" />
                  </label>
                </div>
              </div>
              <label style="display: flex; flex-direction: column; gap: 6px;">
                <span style="font-size: 11.5px; font-weight: 700; color: #787F88;">توضیح پیش‌فرض متا</span>
                <textarea rows="3" value="seoDesc" onChange="onSeoDesc" style=""></textarea>
              </label>
              <label style="display: flex; flex-direction: column; gap: 6px;">
                <span style="font-size: 11.5px; font-weight: 700; color: #787F88;">متن پایین فوتر</span>
                <input type="text" value="seoFooter" onChange="onSeoFooter" style="" />
              </label>
              <button onClick="pgResetAll" style="align-self: flex-start; height: 42px; padding: 0 15px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; cursor: pointer; font-family: inherit;">بازگردانی به پیش‌فرض</button>
            </div>

            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 12px; min-width: 0;">
              <span style="font-size: 15px; font-weight: 800;">وضعیت سئوی صفحات</span>
              <div class="sc-for" list="seoAudit" as="a" hint-placeholder-count="10" data-sc="for">
                <div style="display: flex; align-items: center; gap: 10px; background: #FBFBFC; border: 1px solid #EFF0F2; border-radius: 13px; padding: 10px 12px;">
                  <span style="">a.badge</span>
                  <span style="font-size: 12.5px; font-weight: 700; min-width: 0;">a.name</span>
                  <span style="margin-inline-start: auto; font-size: 11px; color: #9AA0A8; white-space: nowrap;">a.note</span>
                </div>
              </div>
            </div>
          </div>
        

        
          <div class="om-set-2col" style="display: grid; grid-template-columns: minmax(0,1fr) minmax(0,320px); gap: 16px; align-items: start;">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden; min-width: 0;">
              <div style="padding: 16px 20px; border-bottom: 1px solid #F0F1F3; display: flex; flex-direction: column; gap: 4px;">
                <span style="font-size: 15px; font-weight: 800;">گروه‌های کمک</span>
                <span style="font-size: 12px; color: #9AA0A8; line-height: 1.9;">همین فهرست و همین ترتیب، در سایت، فرم درخواست کمک، پنل خیرین و فیلتر پرونده‌ها نمایش داده می‌شود.</span>
              </div>
              <div style="padding: 12px 14px; display: flex; flex-direction: column; gap: 8px;">
                <div class="sc-for" list="gsRows" as="g" hint-placeholder-count="7" data-sc="for">
                  <div style="">
                    <div style="display: flex; flex-direction: column; gap: 3px;">
                      <button onClick="g.up" style="width: 28px; height: 24px; border: 1px solid #EDEEF1; border-radius: 8px; background: #fff; color: #5A6169; font-size: 10px; cursor: pointer; font-family: inherit;">▲</button>
                      <button onClick="g.down" style="width: 28px; height: 24px; border: 1px solid #EDEEF1; border-radius: 8px; background: #fff; color: #5A6169; font-size: 10px; cursor: pointer; font-family: inherit;">▼</button>
                    </div>
                    <button onClick="g.pickIcon" style="">g.icon</button>
                    <div style="display: flex; flex-direction: column; gap: 6px; flex: 1 1 220px; min-width: 0;">
                      <input type="text" value="g.title" onChange="g.onTitle" style="height: 40px; border: 1.5px solid #E3E6EA; border-radius: 11px; padding: 0 11px; font-size: 13px; font-weight: 800; font-family: inherit;" />
                      <input type="text" value="g.desc" onChange="g.onDesc" placeholder="توضیح کوتاه گروه…" style="height: 36px; border: 1px solid #EDEEF1; border-radius: 10px; padding: 0 11px; font-size: 12px; color: #5A6169; font-family: inherit;" />
                    </div>
                    <span style="font-size: 11px; color: #9AA0A8; white-space: nowrap;">g.usage</span>
                    <button onClick="g.openForm" style="height: 32px; padding: 0 11px; border: 1.5px solid #E3E6EA; border-radius: 9px; background: #fff; color: #23262B; font-size: 11.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">g.formLabel</button>
                    <button onClick="g.toggle" style="">g.toggleLabel</button>
                    <button onClick="g.remove" style="flex: 0 0 32px; width: 32px; height: 32px; border-radius: 9px; border: 1px solid #F5C9C9; background: #fff; color: #C43034; font-size: 11px; font-weight: 800; cursor: pointer; font-family: inherit;">✕</button>
                  </div>
                </div>

                <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center; background: #FAFAFB; border: 1.5px dashed #E3E6EA; border-radius: 14px; padding: 12px;">
                  <button onClick="gsPickNewIcon" style="">gsNewIcon</button>
                  <input type="text" value="gsNewTitle" onChange="onGsNewTitle" placeholder="عنوان گروه جدید…" style="flex: 1 1 180px; height: 44px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 12px; font-size: 13px; font-weight: 700; font-family: inherit;" />
                  <input type="text" value="gsNewDesc" onChange="onGsNewDesc" placeholder="توضیح کوتاه (اختیاری)…" style="flex: 1 1 200px; height: 44px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 12px; font-size: 12.5px; font-family: inherit;" />
                  <button onClick="gsAdd" style="height: 44px; padding: 0 16px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13px; font-weight: 800; cursor: pointer; font-family: inherit;">+ افزودن گروه</button>
                </div>
                <button onClick="gsReset" style="align-self: flex-start; height: 38px; padding: 0 13px; border: 1px solid #EDEEF1; border-radius: 11px; background: #fff; color: #5A6169; font-size: 12px; font-weight: 700; cursor: pointer; font-family: inherit;">بازگردانی به پیش‌فرض</button>
              </div>
            </div>

            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 12px; min-width: 0;">
              <span style="font-size: 15px; font-weight: 800;">پیش‌نمایش سایت</span>
              <span style="font-size: 12px; color: #9AA0A8; line-height: 1.9;">gsNote</span>
              <div style="display: flex; flex-direction: column; gap: 7px;">
                <div class="sc-for" list="gsPreview" as="p" hint-placeholder-count="6" data-sc="for">
                  <div style="display: flex; align-items: center; gap: 10px; background: #FAFAFB; border: 1px solid #EFF0F2; border-radius: 13px; padding: 10px 12px;">
                    <span style="flex: 0 0 32px; width: 32px; height: 32px; border-radius: 10px; background: #FEF1EC; color: #D8420F; display: flex; align-items: center; justify-content: center; font-size: 15px;">p.icon</span>
                    <span style="font-size: 13px; font-weight: 800; min-width: 0;">p.title</span>
                    <span style="margin-inline-start: auto; font-size: 11px; color: #9AA0A8;">p.pos</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        

        
          <div data-no-filter-collapse style="position: fixed; inset: 0; z-index: 130; background: rgba(11,13,16,.55); display: flex; align-items: center; justify-content: center; padding: 16px;">
            <div style="width: 100%; max-width: 560px; max-height: 88vh; overflow-y: auto; background: #fff; border-radius: 22px; box-shadow: 0 34px 80px -26px rgba(0,0,0,.55); display: flex; flex-direction: column; gap: 15px; padding: 22px;">
              <div style="display: flex; align-items: flex-start; gap: 12px;">
                <span style="flex: 0 0 42px; width: 42px; height: 42px; border-radius: 13px; background: #FDECEC; color: #C43034; display: flex; align-items: center; justify-content: center; font-size: 19px;">⚠</span>
                <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
                  <span style="font-size: 17px; font-weight: 800; letter-spacing: -.3px;">حذف گروه «gdTitle»</span>
                  <span style="font-size: 12px; color: #9AA0A8; line-height: 1.9;">این عمل بازگشت‌پذیر نیست و همه داده‌های وابسته به این گروه حذف می‌شود.</span>
                </div>
              </div>

              <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,150px),1fr)); gap: 10px;">
                <div class="sc-for" list="gdStats" as="s" hint-placeholder-count="4" data-sc="for">
                  <div style="">
                    <span style="font-size: 11.5px; color: #8A9099;">s.label</span>
                    <span style="">s.value</span>
                    <span style="font-size: 11px; color: #9AA0A8; line-height: 1.8;">s.note</span>
                  </div>
                </div>
              </div>

              <div style="background: #FEF5F5; border: 1px solid #F5C9C9; border-radius: 16px; padding: 14px 16px; display: flex; flex-direction: column; gap: 8px;">
                <span style="font-size: 12.5px; font-weight: 800; color: #8C3236;">با حذف این گروه چه اتفاقی می‌افتد؟</span>
                <div class="sc-for" list="gdEffects" as="e" hint-placeholder-count="5" data-sc="for">
                  <span style="font-size: 12px; color: #8C3236; line-height: 2;">— e.text</span>
                </div>
              </div>

              <div style="display: flex; flex-direction: column; gap: 8px;">
                <span style="font-size: 12.5px; font-weight: 700; color: #4B5158; line-height: 2;">اگر تأیید می‌کنید، عبارت <span style="font-weight: 800; color: #C43034;">gdTitle</span> را تایپ کنید:</span>
                <input type="text" value="gdTyped" onChange="gdOnType" placeholder="gdTitle" style="" />
                
                  <span style="font-size: 11.5px; color: #C43034; font-weight: 700;">عبارت وارد‌شده با نام گروه یکسان نیست.</span>
                
              </div>

              <div style="display: flex; gap: 9px; flex-wrap: wrap;">
                <button onClick="gdConfirm" style="">gdConfirmLabel</button>
                <button onClick="gdCancel" style="flex: 1 1 130px; height: 48px; border: 1.5px solid #E3E6EA; border-radius: 13px; background: #fff; color: #23262B; font-size: 13.5px; font-weight: 800; cursor: pointer; font-family: inherit;">انصراف</button>
              </div>
              <button onClick="gdDisable" style="height: 44px; border: 1px solid #EDEEF1; border-radius: 12px; background: #FBFBFC; color: #5A6169; font-size: 12.5px; font-weight: 700; cursor: pointer; font-family: inherit;">به‌جای حذف، این گروه را غیرفعال کن (داده‌ها حفظ می‌شود)</button>
            </div>
          </div>
        

        
          <div data-no-filter-collapse style="position: fixed; inset: 0; z-index: 120; background: #F7F8FA; display: flex; flex-direction: column;">
            <div style="background: #fff; border-bottom: 1px solid #EAECEF; padding: 12px 20px; display: flex; align-items: center; gap: 12px; flex-wrap: wrap; flex: 0 0 auto;">
              <div onClick="fbClose" style="flex: 0 0 38px; width: 38px; height: 38px; border: 1px solid #EDEEF1; border-radius: 11px; display: flex; align-items: center; justify-content: center; color: #5A6169; cursor: pointer; font-size: 15px;">→</div>
              <div style="flex: 0 0 40px; width: 40px; height: 40px; border-radius: 12px; background: #FEF1EC; color: #D8420F; display: flex; align-items: center; justify-content: center; font-size: 17px;">fbIcon</div>
              <div style="display: flex; flex-direction: column; gap: 2px; min-width: 0;">
                <span style="font-size: 16px; font-weight: 800; letter-spacing: -.3px;">فرم درخواست — fbTitle</span>
                <span style="font-size: 11.5px; color: #9AA0A8;">fbSummary</span>
              </div>
              <div style="margin-inline-start: auto; display: flex; gap: 9px; flex-wrap: wrap;">
                <button onClick="fbReset" style="height: 40px; padding: 0 13px; border: 1px solid #EDEEF1; border-radius: 11px; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; cursor: pointer; font-family: inherit; white-space: nowrap;">بازگردانی این فرم</button>
                <button onClick="fbClose" style="height: 40px; padding: 0 15px; border: 0; border-radius: 11px; background: #15181D; color: #fff; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">پایان ویرایش</button>
              </div>
            </div>

            <div style="flex: 1 1 auto; overflow-y: auto; padding: 18px 20px 60px; display: flex; flex-direction: column; gap: 16px;">

              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 16px 18px; display: flex; flex-direction: column; gap: 10px;">
                <span style="font-size: 12px; font-weight: 800; color: #5A6169;">یادداشت بالای فرم (برای نیازمند نمایش داده می‌شود)</span>
                <input type="text" value="fbNote" onChange="fbOnNote" placeholder="مثلاً: مدارک درمانی باید حداکثر ۳ ماه اخیر باشد." style="height: 44px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 12px; font-size: 13px; font-family: inherit;" />
              </div>

              <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                <div class="sc-for" list="fbTabs" as="t" hint-placeholder-count="2" data-sc="for">
                  <button onClick="t.onClick" style="">t.label</button>
                </div>
              </div>

              <div class="sc-for" list="fbItems" as="it" hint-placeholder-count="5" data-sc="for">
                <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 15px 17px; display: flex; flex-direction: column; gap: 12px;">
                  <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
                    <span style="flex: 0 0 30px; width: 30px; height: 30px; border-radius: 9px; background: #F5F6F8; color: #5A6169; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 800;">it.num</span>
                    <input type="text" value="it.label" onChange="it.onLabel" placeholder="عنوان فیلد…" style="flex: 1 1 220px; min-width: 0; height: 44px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 12px; font-size: 13.5px; font-weight: 700; font-family: inherit;" />
                    <div style="display: flex; gap: 6px; flex: 0 0 auto;">
                      <button onClick="it.up" style="width: 34px; height: 44px; border: 1px solid #EDEEF1; border-radius: 11px; background: #fff; color: #5A6169; font-size: 11px; cursor: pointer; font-family: inherit;">▲</button>
                      <button onClick="it.down" style="width: 34px; height: 44px; border: 1px solid #EDEEF1; border-radius: 11px; background: #fff; color: #5A6169; font-size: 11px; cursor: pointer; font-family: inherit;">▼</button>
                      <button onClick="it.remove" style="width: 34px; height: 44px; border: 1px solid #F5C9C9; border-radius: 11px; background: #fff; color: #C43034; font-size: 12px; font-weight: 800; cursor: pointer; font-family: inherit;">✕</button>
                    </div>
                  </div>

                  <div style="display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
                    <select value="it.type" onChange="it.onType" style="height: 42px; flex: 1 1 180px; min-width: 0; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 11px; font-size: 12.5px; font-weight: 700; background: #fff; color: #23262B; font-family: inherit;">
                      <div class="sc-for" list="it.typeOptions" as="o" hint-placeholder-count="8" data-sc="for">
                        <option value="o.id">o.label</option>
                      </div>
                    </select>
                    <button onClick="it.toggleReq" style="">it.reqLabel</button>
                    
                      <div style="display: flex; align-items: center; gap: 8px; flex: 0 0 auto;">
                        <span style="font-size: 11.5px; color: #9AA0A8; font-weight: 700;">تعداد فایل</span>
                        <button onClick="it.less" style="width: 34px; height: 42px; border: 1px solid #EDEEF1; border-radius: 11px; background: #fff; color: #5A6169; font-size: 14px; cursor: pointer; font-family: inherit;">−</button>
                        <span style="min-width: 26px; text-align: center; font-size: 13px; font-weight: 800;">it.max</span>
                        <button onClick="it.more" style="width: 34px; height: 42px; border: 1px solid #EDEEF1; border-radius: 11px; background: #fff; color: #5A6169; font-size: 14px; cursor: pointer; font-family: inherit;">+</button>
                      </div>
                    
                  </div>

                  <input type="text" value="it.hint" onChange="it.onHint" placeholder="راهنمای زیر فیلد (اختیاری)…" style="height: 40px; border: 1px solid #EDEEF1; border-radius: 11px; padding: 0 11px; font-size: 12px; color: #5A6169; font-family: inherit;" />

                  
                    <div style="background: #FBFBFC; border: 1px solid #EFF0F2; border-radius: 14px; padding: 12px; display: flex; flex-direction: column; gap: 9px;">
                      <span style="font-size: 11.5px; font-weight: 800; color: #5A6169;">گزینه‌ها</span>
                      <div class="sc-for" list="it.options" as="o" hint-placeholder-count="3" data-sc="for">
                        <div style="display: flex; gap: 8px; align-items: center;">
                          <input type="text" value="o.value" onChange="o.onChange" style="flex: 1 1 160px; min-width: 0; height: 40px; border: 1px solid #E3E6EA; border-radius: 11px; padding: 0 11px; font-size: 12.5px; font-family: inherit;" />
                          <button onClick="o.remove" style="flex: 0 0 34px; width: 34px; height: 40px; border: 1px solid #EDEEF1; border-radius: 10px; background: #fff; color: #8A9099; font-size: 11px; cursor: pointer; font-family: inherit;">✕</button>
                        </div>
                      </div>
                      <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                        <input type="text" value="it.newOption" onChange="it.onNewOption" placeholder="گزینه جدید…" style="flex: 1 1 160px; min-width: 0; height: 42px; border: 1.5px solid #E3E6EA; border-radius: 11px; padding: 0 11px; font-size: 12.5px; font-family: inherit;" />
                        <button onClick="it.addOption" style="height: 42px; padding: 0 14px; border: 0; border-radius: 11px; background: #15181D; color: #fff; font-size: 12px; font-weight: 800; cursor: pointer; font-family: inherit;">+ افزودن گزینه</button>
                      </div>
                    </div>
                  
                </div>
              </div>

              <div style="background: #FAFAFB; border: 1.5px dashed #E3E6EA; border-radius: 18px; padding: 14px; display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
                <input type="text" value="fbNewLabel" onChange="fbOnNewLabel" placeholder="fbNewPlaceholder" style="flex: 1 1 220px; min-width: 0; height: 46px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 12px; font-size: 13px; font-weight: 700; font-family: inherit;" />
                <select value="fbNewType" onChange="fbOnNewType" style="height: 46px; flex: 1 1 170px; min-width: 0; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 11px; font-size: 12.5px; font-weight: 700; background: #fff; color: #23262B; font-family: inherit;">
                  <div class="sc-for" list="fbNewTypeOptions" as="o" hint-placeholder-count="8" data-sc="for">
                    <option value="o.id">o.label</option>
                  </div>
                </select>
                <button onClick="fbAdd" style="height: 46px; padding: 0 16px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13px; font-weight: 800; cursor: pointer; font-family: inherit;">fbAddLabel</button>
              </div>

              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 16px 18px; display: flex; flex-direction: column; gap: 11px;">
                <span style="font-size: 13.5px; font-weight: 800;">پیش‌نمایش آنچه نیازمند می‌بیند</span>
                <span style="font-size: 11.5px; color: #9AA0A8; line-height: 1.9;">fbPreviewNote</span>
                <div class="sc-for" list="fbPreview" as="p" hint-placeholder-count="5" data-sc="for">
                  <div style="display: flex; flex-direction: column; gap: 5px; background: #FBFBFC; border: 1px solid #EFF0F2; border-radius: 13px; padding: 11px 13px;">
                    <span style="font-size: 12.5px; font-weight: 800; color: #3A4048;">p.label</span>
                    <span style="font-size: 11px; color: #9AA0A8;">p.meta</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        

        
          <div class="om-set-2col" style="display: grid; grid-template-columns: minmax(0,1fr) minmax(0,320px); gap: 16px; align-items: start;">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden; min-width: 0;">
              <div style="padding: 16px 20px; border-bottom: 1px solid #F0F1F3; display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
                  <span style="font-size: 15px; font-weight: 800;">منوی mnPanelLabel</span>
                  <span style="font-size: 12px; color: #9AA0A8; line-height: 1.9;">با ▲▼ جابه‌جا کنید، لینک و عنوان را بنویسید، زیرمنو اضافه کنید و موارد غیرفعال از منو حذف می‌شوند.</span>
                </div>
                <button onClick="mnReset" style="margin-inline-start: auto; height: 38px; padding: 0 13px; border: 1px solid #EDEEF1; border-radius: 11px; background: #fff; color: #5A6169; font-size: 12px; font-weight: 700; cursor: pointer; font-family: inherit;">بازگردانی منوی این پنل</button>
              </div>
              <div style="padding: 12px 14px; display: flex; flex-direction: column; gap: 10px;">
                <div class="sc-for" list="mnItems" as="m" hint-placeholder-count="6" data-sc="for">
                  <div style="">
                    <div style="display: flex; gap: 9px; align-items: center; flex-wrap: wrap;">
                      <div style="display: flex; flex-direction: column; gap: 3px;">
                        <button onClick="m.up" style="width: 28px; height: 24px; border: 1px solid #EDEEF1; border-radius: 8px; background: #fff; color: #5A6169; font-size: 10px; cursor: pointer; font-family: inherit;">▲</button>
                        <button onClick="m.down" style="width: 28px; height: 24px; border: 1px solid #EDEEF1; border-radius: 8px; background: #fff; color: #5A6169; font-size: 10px; cursor: pointer; font-family: inherit;">▼</button>
                      </div>
                      <button onClick="m.pickIcon" style="">m.icon</button>
                      <input type="text" value="m.label" onChange="m.onLabel" style="flex: 1 1 160px; min-width: 0; height: 40px; border: 1.5px solid #E3E6EA; border-radius: 11px; padding: 0 11px; font-size: 13px; font-weight: 800; font-family: inherit;" />
                      <input type="text" value="m.link" onChange="m.onLink" placeholder="لینک یا #انگر…" style="flex: 1 1 180px; min-width: 0; height: 40px; border: 1px solid #EDEEF1; border-radius: 11px; padding: 0 11px; font-size: 12px; color: #5A6169; direction: ltr; text-align: right; font-family: inherit;" />
                      <select onChange="m.onPickPage" style="flex: 0 1 150px; min-width: 0; height: 40px; border: 1px solid #EDEEF1; border-radius: 11px; background: #fff; padding: 0 10px; font-size: 12px; color: #5A6169; font-family: inherit;">
                        <div class="sc-for" list="m.pageOptions" as="p" hint-placeholder-count="13" data-sc="for">
                          <option value="p.value">p.label</option>
                        </div>
                      </select>
                      <button onClick="m.toggle" style="">m.toggleLabel</button>
                      <button onClick="m.remove" style="flex: 0 0 32px; width: 32px; height: 32px; border-radius: 9px; border: 1px solid #F5C9C9; background: #fff; color: #C43034; font-size: 11px; font-weight: 800; cursor: pointer; font-family: inherit;">✕</button>
                    </div>

                    <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center; padding-inline-start: 22px;">
                      <button onClick="m.groupsToggle" style="">m.groupsToggleLabel</button>
                      <div class="sc-for" list="m.groupChildren" as="g" hint-placeholder-count="0" data-sc="for">
                        <span style="font-size: 11.5px; font-weight: 700; background: #F5F6F8; color: #5A6169; padding: 5px 10px; border-radius: 20px;">g.label</span>
                      </div>
                    </div>

                    <div class="sc-for" list="m.children" as="s" hint-placeholder-count="2" data-sc="for">
                      <div style="">
                        <span style="color: #C9CDD3; font-size: 12px;">↳</span>
                        <div style="display: flex; flex-direction: column; gap: 3px;">
                          <button onClick="s.up" style="width: 26px; height: 22px; border: 1px solid #EDEEF1; border-radius: 7px; background: #fff; color: #5A6169; font-size: 9px; cursor: pointer; font-family: inherit;">▲</button>
                          <button onClick="s.down" style="width: 26px; height: 22px; border: 1px solid #EDEEF1; border-radius: 7px; background: #fff; color: #5A6169; font-size: 9px; cursor: pointer; font-family: inherit;">▼</button>
                        </div>
                        <input type="text" value="s.label" onChange="s.onLabel" style="flex: 1 1 140px; min-width: 0; height: 36px; border: 1.5px solid #E3E6EA; border-radius: 10px; padding: 0 10px; font-size: 12.5px; font-weight: 700; font-family: inherit;" />
                        <input type="text" value="s.link" onChange="s.onLink" placeholder="لینک…" style="flex: 1 1 150px; min-width: 0; height: 36px; border: 1px solid #EDEEF1; border-radius: 10px; padding: 0 10px; font-size: 11.5px; color: #5A6169; direction: ltr; text-align: right; font-family: inherit;" />
                        <select onChange="s.onPickPage" style="flex: 0 1 140px; min-width: 0; height: 36px; border: 1px solid #EDEEF1; border-radius: 10px; background: #fff; padding: 0 9px; font-size: 11.5px; color: #5A6169; font-family: inherit;">
                          <div class="sc-for" list="s.pageOptions" as="p" hint-placeholder-count="13" data-sc="for">
                            <option value="p.value">p.label</option>
                          </div>
                        </select>
                        <button onClick="s.toggle" style="">s.toggleLabel</button>
                        <button onClick="s.remove" style="flex: 0 0 28px; width: 28px; height: 28px; border-radius: 8px; border: 1px solid #F5C9C9; background: #fff; color: #C43034; font-size: 10px; font-weight: 800; cursor: pointer; font-family: inherit;">✕</button>
                      </div>
                    </div>

                    <div style="display: flex; gap: 7px; flex-wrap: wrap; align-items: center; padding-inline-start: 22px;">
                      <input type="text" value="m.newChildLabel" onChange="m.onNewChildLabel" placeholder="عنوان زیرمنو…" style="flex: 1 1 140px; min-width: 0; height: 38px; border: 1px dashed #DDE0E4; border-radius: 10px; padding: 0 10px; font-size: 12px; font-family: inherit;" />
                      <input type="text" value="m.newChildLink" onChange="m.onNewChildLink" placeholder="لینک زیرمنو…" style="flex: 1 1 150px; min-width: 0; height: 38px; border: 1px dashed #DDE0E4; border-radius: 10px; padding: 0 10px; font-size: 11.5px; direction: ltr; text-align: right; font-family: inherit;" />
                      <button onClick="m.addChild" style="height: 38px; padding: 0 12px; border: 1px solid #E3E6EA; border-radius: 10px; background: #fff; color: #23262B; font-size: 12px; font-weight: 800; cursor: pointer; font-family: inherit;">+ زیرمنو</button>
                    </div>
                  </div>
                </div>

                <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center; background: #FAFAFB; border: 1.5px dashed #E3E6EA; border-radius: 14px; padding: 12px;">
                  <button onClick="mnPickNewIcon" style="">mnNewIcon</button>
                  <input type="text" value="mnNewLabel" onChange="onMnNewLabel" placeholder="عنوان منوی جدید…" style="flex: 1 1 170px; height: 44px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 12px; font-size: 13px; font-weight: 700; font-family: inherit;" />
                  <input type="text" value="mnNewLink" onChange="onMnNewLink" placeholder="لینک…" style="flex: 1 1 170px; height: 44px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 12px; font-size: 12.5px; direction: ltr; text-align: right; font-family: inherit;" />
                  <button onClick="mnAdd" style="height: 44px; padding: 0 16px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13px; font-weight: 800; cursor: pointer; font-family: inherit;">+ افزودن منو</button>
                </div>
              </div>
            </div>

            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 12px; min-width: 0;">
              <span style="font-size: 15px; font-weight: 800;">پیش‌نمایش منو</span>
              <span style="font-size: 12px; color: #9AA0A8; line-height: 1.9;">mnNote</span>
              <div style="background: #15181D; border-radius: 16px; padding: 12px; display: flex; flex-direction: column; gap: 5px;">
                <div class="sc-for" list="mnPreview" as="p" hint-placeholder-count="5" data-sc="for">
                  <div style="display: flex; flex-direction: column; gap: 4px;">
                    <div style="display: flex; align-items: center; gap: 9px; padding: 9px 11px; border-radius: 11px; background: rgba(255,255,255,.06);">
                      <span style="color: #FF8A55; font-size: 14px;">p.icon</span>
                      <span style="font-size: 12.5px; font-weight: 700; color: #fff;">p.label</span>
                    </div>
                    <div class="sc-for" list="p.children" as="s" hint-placeholder-count="0" data-sc="for">
                      <div style="margin-inline-start: 22px; padding: 7px 10px; font-size: 11.5px; color: rgba(255,255,255,.6);">• s.label</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        

        
          <div style="position: fixed; inset: 0; z-index: 110; display: flex; align-items: center; justify-content: center; padding: 16px;">
            <div onClick="ipClose" style="position: absolute; inset: 0; background: rgba(15,17,20,.62);"></div>
            <div style="position: relative; width: min(720px,100%); max-height: 86vh; overflow-y: auto; background: #fff; border-radius: 22px; display: flex; flex-direction: column;">
              <div style="padding: 18px 22px; border-bottom: 1px solid #EFF0F2; display: flex; align-items: center; gap: 12px; position: sticky; top: 0; background: #fff; z-index: 2;">
                <div style="display: flex; flex-direction: column; gap: 3px;">
                  <span style="font-size: 11.5px; font-weight: 800; color: #D8420F;">پکیج آیکن</span>
                  <span style="font-size: 17px; font-weight: 800;">انتخاب آیکن — ipCount آیکن</span>
                </div>
                <div onClick="ipClose" style="margin-inline-start: auto; width: 34px; height: 34px; border: 1px solid #EDEEF1; border-radius: 11px; display: flex; align-items: center; justify-content: center; color: #8A9099; cursor: pointer;">✕</div>
              </div>
              <div style="padding: 18px 22px 24px; display: flex; flex-direction: column; gap: 16px;">
                <div class="sc-for" list="ipCats" as="c" hint-placeholder-count="10" data-sc="for">
                  <div style="display: flex; flex-direction: column; gap: 8px;">
                    <span style="font-size: 12.5px; font-weight: 800; color: #5A6169;">c.cat</span>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(52px,1fr)); gap: 7px;">
                      <div class="sc-for" list="c.items" as="i" hint-placeholder-count="16" data-sc="for">
                        <button onClick="i.onPick" style="">i.glyph</button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        

        
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,360px),1fr)); gap: 16px; align-items: start;">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 22px; display: flex; flex-direction: column; gap: 16px;">
              <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                <div style="font-size: 15px; font-weight: 800;">ظرفیت انتشار همزمان</div>
                
                  <span style="font-size: 11.5px; font-weight: 800; background: #F7FBF9; border: 1px solid #BFE3D0; color: #0F6B4C; padding: 4px 10px; border-radius: 20px;">ذخیره شد</span>
                
              </div>
              <div style="font-size: 12.5px; color: #787F88; line-height: 1.9; text-wrap: pretty;">حداکثر تعداد پرونده‌ای که همزمان روی سایت منتشر می‌ماند. پرونده‌های بعدی در صف منتظر می‌مانند.</div>
              <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                <div onClick="capMinus" style="width: 46px; height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; background: #fff; display: flex; align-items: center; justify-content: center; font-size: 18px; color: #5A6169; cursor: pointer;" style-hover="border-color:#F4511E;color:#D8420F">−</div>
                <input type="number" value="capInput" onChange="capOnInput" onBlur="capOnBlur" style="width: 110px; height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; font-size: 16px; font-weight: 800; text-align: center; background: #FBFBFC; font-family: inherit;" style-focus="border-color:#F4511E;background:#fff" />
                <div onClick="capPlus" style="width: 46px; height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; background: #fff; display: flex; align-items: center; justify-content: center; font-size: 18px; color: #5A6169; cursor: pointer;" style-hover="border-color:#F4511E;color:#D8420F">+</div>
                <span style="font-size: 12.5px; color: #9AA0A8;">پرونده فعال</span>
              </div>
              <div style="display: flex; flex-direction: column; gap: 9px;">
                <span style="font-size: 12px; font-weight: 700; color: #4E555E;">مقدارهای پرکاربرد</span>
                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                  <div class="sc-for" list="capChips" as="c" hint-placeholder-count="6" data-sc="for">
                    <div onClick="c.onClick" style="">c.label</div>
                  </div>
                </div>
              </div>
              <div style="display: flex; gap: 9px; flex-wrap: wrap; padding-top: 4px;">
                <button onClick="capReset" style="height: 40px; padding: 0 16px; border: 1px solid #EDEEF1; border-radius: 11px; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; white-space: nowrap; cursor: pointer; font-family: inherit;" style-hover="background:#F5F6F8">بازگردانی به ۶۰</button>
              </div>
            </div>

            <div style="display: flex; flex-direction: column; gap: 16px;">
              <div style="background: #F7FBF9; border: 1.5px solid #BFE3D0; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 12px;">
                <div style="font-size: 14px; font-weight: 800; color: #0F6B4C;">وضعیت فعلی با این ظرفیت</div>
                <div style="display: flex; gap: 18px; flex-wrap: wrap;">
                  <div style="display: flex; flex-direction: column; gap: 3px;">
                    <span style="font-size: 19px; font-weight: 800;">capUsedLabel</span>
                    <span style="font-size: 11.5px; color: #5A6169;">پرونده فعال</span>
                  </div>
                  <div style="display: flex; flex-direction: column; gap: 3px;">
                    <span style="font-size: 19px; font-weight: 800;">capTotalLabel</span>
                    <span style="font-size: 11.5px; color: #5A6169;">سقف ظرفیت</span>
                  </div>
                  <div style="display: flex; flex-direction: column; gap: 3px;">
                    <span style="font-size: 19px; font-weight: 800; color: #12805A;">capFreeLabel</span>
                    <span style="font-size: 11.5px; color: #5A6169;">جای خالی</span>
                  </div>
                </div>
                
                  <div style="background: #fff; border: 1px solid #F5C4C6; border-radius: 12px; padding: 11px 13px; font-size: 12px; color: #B4292E; line-height: 1.9; text-wrap: pretty;">capOverLabel</div>
                
              </div>
              <div class="sc-for" list="capSwitches" as="s" hint-placeholder-count="2" data-sc="for">
                <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px; display: flex; gap: 13px; align-items: center; flex-wrap: wrap;">
                  <div style="display: flex; flex-direction: column; gap: 5px; flex: 1 1 200px; min-width: 0;">
                    <span style="font-size: 13.5px; font-weight: 800;">s.title</span>
                    <span style="font-size: 12px; color: #787F88; line-height: 1.9; text-wrap: pretty;">s.desc</span>
                  </div>
                  <div style="display: flex; align-items: center; gap: 9px;">
                    <span style="font-size: 11.5px; font-weight: 700; color: #8A9099;">s.stateLabel</span>
                    <div onClick="s.onToggle" style=""><span style=""></span></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        

        
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,360px),1fr)); gap: 16px; align-items: start;">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 22px; display: flex; flex-direction: column; gap: 18px;">
              <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                <div style="font-size: 15px; font-weight: 800;">هشدار پرونده‌های بدون حامی</div>
                
                  <span style="font-size: 11.5px; font-weight: 800; background: #F7FBF9; border: 1px solid #BFE3D0; color: #0F6B4C; padding: 4px 10px; border-radius: 20px;">ذخیره شد</span>
                
              </div>
              <div style="font-size: 12.5px; color: #787F88; line-height: 1.9; text-wrap: pretty;">تعیین می‌کند چند روز پس از ثبت درخواست، پرونده‌ای که هیچ خیری حمایتش نکرده «بی‌حامی» شمرده شود و از چند پرونده به بالا هشدار در صفحهٔ نیازمندان نمایش داده شود.</div>

              <div style="display: flex; flex-direction: column; gap: 10px;">
                <span style="font-size: 12.5px; font-weight: 800; color: #4E555E;">طول روز بدون حمایت</span>
                <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                  <div onClick="stDaysMinus" style="width: 46px; height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; background: #fff; display: flex; align-items: center; justify-content: center; font-size: 18px; color: #5A6169; cursor: pointer;" style-hover="border-color:#F4511E;color:#D8420F">−</div>
                  <input type="number" value="stDaysInput" onChange="stOnDays" onBlur="stOnDaysBlur" style="width: 110px; height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; font-size: 16px; font-weight: 800; text-align: center; background: #FBFBFC; font-family: inherit;" style-focus="border-color:#F4511E;background:#fff" />
                  <div onClick="stDaysPlus" style="width: 46px; height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; background: #fff; display: flex; align-items: center; justify-content: center; font-size: 18px; color: #5A6169; cursor: pointer;" style-hover="border-color:#F4511E;color:#D8420F">+</div>
                  <span style="font-size: 12.5px; color: #9AA0A8;">روز از تاریخ ثبت درخواست</span>
                </div>
                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                  <div class="sc-for" list="stDayChips" as="c" hint-placeholder-count="6" data-sc="for">
                    <div onClick="c.onClick" style="">c.label</div>
                  </div>
                </div>
              </div>

              <div style="display: flex; flex-direction: column; gap: 10px; border-top: 1px solid #F2F3F5; padding-top: 16px;">
                <span style="font-size: 12.5px; font-weight: 800; color: #4E555E;">حداقل تعداد پرونده برای نمایش هشدار</span>
                <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                  <div onClick="stMinMinus" style="width: 46px; height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; background: #fff; display: flex; align-items: center; justify-content: center; font-size: 18px; color: #5A6169; cursor: pointer;" style-hover="border-color:#F4511E;color:#D8420F">−</div>
                  <input type="number" value="stMinInput" onChange="stOnMin" onBlur="stOnMinBlur" style="width: 110px; height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; font-size: 16px; font-weight: 800; text-align: center; background: #FBFBFC; font-family: inherit;" style-focus="border-color:#F4511E;background:#fff" />
                  <div onClick="stMinPlus" style="width: 46px; height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; background: #fff; display: flex; align-items: center; justify-content: center; font-size: 18px; color: #5A6169; cursor: pointer;" style-hover="border-color:#F4511E;color:#D8420F">+</div>
                  <span style="font-size: 12.5px; color: #9AA0A8;">پرونده</span>
                </div>
              </div>

              <div style="display: flex; gap: 9px; flex-wrap: wrap; padding-top: 4px;">
                <button onClick="stReset" style="height: 40px; padding: 0 16px; border: 1px solid #EDEEF1; border-radius: 11px; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; white-space: nowrap; cursor: pointer; font-family: inherit;" style-hover="background:#F5F6F8">بازگردانی به ۵۰ روز / ۱ پرونده</button>
                <button onClick="stGoList" style="height: 40px; padding: 0 16px; border: 0; border-radius: 11px; background: #F4511E; color: #fff; font-size: 12.5px; font-weight: 700; white-space: nowrap; cursor: pointer; font-family: inherit;" style-hover="background:#DE4514">دیدن این پرونده‌ها در نیازمندان ←</button>
              </div>
            </div>

            <div style="display: flex; flex-direction: column; gap: 16px;">
              <div style="background: #FFF8EE; border: 1.5px solid #F3D9A8; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 12px;">
                <div style="font-size: 14px; font-weight: 800; color: #8A6420;">پیش‌نمایش هشدار در صفحهٔ نیازمندان</div>
                <div style="background: #fff; border: 1px solid #F0E0C0; border-radius: 12px; padding: 12px 14px; font-size: 12.5px; font-weight: 800; color: #B26A00; line-height: 1.9; text-wrap: pretty;">stPreview</div>
                <div style="display: flex; gap: 18px; flex-wrap: wrap;">
                  <div style="display: flex; flex-direction: column; gap: 3px;">
                    <span style="font-size: 19px; font-weight: 800;">stMatchCount</span>
                    <span style="font-size: 11.5px; color: #5A6169;">پرونده مشمول</span>
                  </div>
                  <div style="display: flex; flex-direction: column; gap: 3px;">
                    <span style="font-size: 19px; font-weight: 800;">stDaysLabel</span>
                    <span style="font-size: 11.5px; color: #5A6169;">آستانه روز</span>
                  </div>
                  <div style="display: flex; flex-direction: column; gap: 3px;">
                    <span style="font-size: 19px; font-weight: 800;">stMinLabel</span>
                    <span style="font-size: 11.5px; color: #5A6169;">حداقل تعداد</span>
                  </div>
                </div>
                <span style="font-size: 12px; color: #8A6420; line-height: 1.9; text-wrap: pretty;">stStateNote</span>
              </div>

              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
                <div style="padding: 16px 20px; border-bottom: 1px solid #F0F1F3; font-size: 14px; font-weight: 800;">پرونده‌های مشمول با تنظیم فعلی</div>
                <div class="sc-for" list="stCases" as="c" hint-placeholder-count="2" data-sc="for">
                  <div onClick="c.onOpen" style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap; padding: 13px 20px; border-bottom: 1px solid #F4F5F7; cursor: pointer;" style-hover="background:#FCFCFD">
                    <div style="display: flex; flex-direction: column; gap: 4px; flex: 1 1 160px; min-width: 0;">
                      <span style="font-size: 13.5px; font-weight: 700;">c.name</span>
                      <span style="font-size: 11.5px; color: #9AA0A8;">c.code — c.city</span>
                    </div>
                    <span style="font-size: 11.5px; font-weight: 800; background: #FDECEC; color: #C43034; padding: 5px 10px; border-radius: 8px; white-space: nowrap;">c.age</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        

        
        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 22px; display: flex; flex-direction: column; gap: 16px;">
          <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
            <div style="font-size: 15px; font-weight: 800;">setTabIndexLabel</div>
            <span style="font-size: 11.5px; background: #F5F6F8; color: #5A6169; padding: 4px 10px; border-radius: 20px; font-weight: 700;">بخش انتخاب‌شده</span>
          </div>
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(215px,1fr)); gap: 14px;">
            <label style="display: flex; flex-direction: column; gap: 8px;">
              <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">عنوان</span>
              <input type="text" placeholder="عنوان این تنظیم" style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; font-size: 13.5px; background: #FBFBFC;" style-focus="border-color:#F4511E;background:#fff" />
            </label>
            <label style="display: flex; flex-direction: column; gap: 8px;">
              <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">مقدار</span>
              <input type="text" placeholder="مقدار" style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; font-size: 13.5px; background: #FBFBFC;" style-focus="border-color:#F4511E;background:#fff" />
            </label>
            <label style="display: flex; flex-direction: column; gap: 8px;">
              <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">وضعیت</span>
              <select style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 12px; font-size: 13.5px; background: #FBFBFC; color: #4E555E;"><option>فعال</option><option>غیرفعال</option></select>
            </label>
          </div>
          <div style="font-size: 12.5px; color: #9AA0A8; line-height: 1.9;">این بخش برای افزودن تنظیمات جدید همین دسته آماده است؛ هر مورد جدید به‌صورت یک ردیف در همین تب اضافه می‌شود.</div>
          <button style="align-self: flex-start; height: 40px; padding: 0 16px; border: 1px solid #EDEEF1; border-radius: 11px; background: #fff; color: #23262B; font-size: 12.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#F5F6F8">+ افزودن مورد جدید</button>
        </div>
        
      </div>
    </main>
  </div>
</div>