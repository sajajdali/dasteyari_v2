<div class="dy-design-root">
<div style="display: grid; grid-template-columns: 262px 1fr; min-height: 100vh;">
    @include('design.admin.sidebar')

    <main style="display: flex; flex-direction: column; min-width: 0;">
      <header style="min-height: 74px; background: #fff; border-bottom: 1px solid #EAECEF; display: flex; align-items: center; flex-wrap: wrap; gap: 16px; padding: 12px 26px; position: sticky; top: 0; z-index: 5;">
        <div onClick="goDash" style="width: 38px; height: 38px; border: 1px solid #EDEEF1; border-radius: 11px; display: flex; align-items: center; justify-content: center; color: #5A6169; cursor: pointer;" style-hover="background:#F5F6F8">→</div>
        <div style="display: flex; flex-direction: column; gap: 2px;">
          <div style="font-size: 17px; font-weight: 800; letter-spacing: -.3px;">ثبت نیازمند جدید</div>
          <div style="font-size: 12px; color: #9AA0A8;">نیازمندان / پرونده جدید — کد پیش‌فرض DY-۲۵۳۱</div>
        </div>
        <div style="margin-inline-start: auto; display: flex; align-items: center; gap: 10px;">
          <span style="font-size: 12px; color: #9AA0A8;">آخرین ذخیره خودکار: ۲ دقیقه پیش</span>
          <button style="height: 42px; padding: 0 15px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #5A6169; font-size: 13.5px; font-weight: 700; cursor: pointer;" style-hover="background:#F5F6F8">ذخیره پیش‌نویس</button>
          <button style="height: 42px; padding: 0 17px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13.5px; font-weight: 700; cursor: pointer;" style-hover="background:#DE4514">ثبت پرونده</button>
        </div>
      </header>

      
        <div style="margin: 20px 26px 0; background: #FEF5F5; border: 2px solid #E8646A; border-radius: 20px; overflow: hidden;">
          <div style="padding: 16px 20px; display: flex; gap: 13px; flex-wrap: wrap; align-items: center; border-bottom: 1px solid #F5C9C9;">
            <div style="flex: 0 0 44px; width: 44px; height: 44px; border-radius: 14px; background: #C43034; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 19px; font-weight: 800;">!</div>
            <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0; flex: 1 1 240px;">
              <span style="font-size: 16px; font-weight: 800; color: #C43034; letter-spacing: -.3px;">stoppedTitle</span>
              <span style="font-size: 12.5px; color: #8C3236; line-height: 1.9;">stoppedNote</span>
            </div>
            <button onClick="goDonors" style="height: 42px; padding: 0 15px; border: 1.5px solid #F0D5C8; border-radius: 12px; background: #fff; color: #8C3236; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">دیدن همه در فهرست خیرین</button>
          </div>
          <div class="sc-for" list="stoppedDonors" as="d" hint-placeholder-count="3" data-sc="for">
            <div style="">
              <div style="flex: 0 0 40px; width: 40px; height: 40px; border-radius: 13px; background: #FDECEC; color: #C43034; display: flex; align-items: center; justify-content: center; font-size: 12.5px; font-weight: 800;">d.initials</div>
              <div style="display: flex; flex-direction: column; gap: 5px; min-width: 0; flex: 1 1 230px;">
                <div style="display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
                  <span style="font-size: 14px; font-weight: 800;">d.name</span>
                  <span style="">d.tag</span>
                  <span style="font-size: 11.5px; color: #9AA0A8;">d.when — d.reason</span>
                </div>
                <span style="font-size: 12.5px; color: #8C3236; line-height: 2;">d.impact</span>
                <div style="display: flex; gap: 7px; flex-wrap: wrap;">
                  <div class="sc-for" list="d.cases" as="c" hint-placeholder-count="3" data-sc="for">
                    <span style="font-size: 11px; font-weight: 700; background: #fff; border: 1px solid #F0D5C8; color: #8C3236; padding: 5px 10px; border-radius: 9px;">c.label</span>
                  </div>
                </div>
              </div>
              <div style="display: flex; flex-direction: column; gap: 5px; align-items: flex-end;">
                <span style="font-size: 15px; font-weight: 800; color: #C43034; white-space: nowrap;">d.amount</span>
                <span style="font-size: 11px; color: #9AA0A8; white-space: nowrap;">تعهد ماهانه بدون پوشش</span>
              </div>
              <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                <button onClick="d.onReassign" style="height: 40px; padding: 0 14px; border: 0; border-radius: 12px; background: #C43034; color: #fff; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">d.reassignLabel</button>
                <button onClick="d.onCall" style="height: 40px; padding: 0 14px; border: 1.5px solid #E3E6EA; border-radius: 12px; background: #fff; color: #23262B; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">d.callLabel</button>
              </div>
            </div>
          </div>
        </div>
      

      <div style="padding: 22px 26px 40px; display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,560px),1fr)); gap: 20px; align-items: start;">

        <div style="display: flex; flex-direction: column; gap: 20px; min-width: 0;">

          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 22px; display: flex; flex-direction: column; gap: 18px;">
            <div style="display: flex; flex-direction: column; gap: 3px;">
              <div style="font-size: 15.5px; font-weight: 800;">۱. مشخصات نیازمند</div>
              <div style="font-size: 12px; color: #9AA0A8;">اطلاعات هویتی فقط برای مدیران قابل مشاهده است</div>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(215px,1fr)); gap: 14px;">
              <label style="display: flex; flex-direction: column; gap: 8px;">
                <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">نام و نام خانوادگی *</span>
                <input type="text" placeholder="مثلاً زهرا نوری" style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; font-size: 13.5px; background: #FBFBFC;" style-focus="border-color:#F4511E;background:#fff" />
              </label>
              <label style="display: flex; flex-direction: column; gap: 8px;">
                <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">کد ملی *</span>
                <input type="text" placeholder="۱۰ رقم" style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; font-size: 13.5px; background: #FBFBFC;" style-focus="border-color:#F4511E;background:#fff" />
              </label>
              <label style="display: flex; flex-direction: column; gap: 8px;">
                <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">شماره موبایل *</span>
                <input type="text" placeholder="۰۹۱۲۰۰۰۰۰۰۰" style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; font-size: 13.5px; background: #FBFBFC;" style-focus="border-color:#F4511E;background:#fff" />
              </label>
              <label style="display: flex; flex-direction: column; gap: 8px;">
                <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">استان و شهر</span>
                <select style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 12px; font-size: 13.5px; background: #FBFBFC; color: #4E555E;">
                  <option>تهران — تهران</option>
                  <option>خراسان رضوی — مشهد</option>
                  <option>فارس — شیراز</option>
                  <option>خوزستان — اهواز</option>
                </select>
              </label>
              <label style="display: flex; flex-direction: column; gap: 8px;">
                <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">وضعیت تاهل</span>
                <select style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 12px; font-size: 13.5px; background: #FBFBFC; color: #4E555E;">
                  <option>مجرد</option><option>متاهل</option><option>سرپرست خانوار</option><option>بی‌سرپرست</option>
                </select>
              </label>
              <label style="display: flex; flex-direction: column; gap: 8px;">
                <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">افراد تحت تکفل</span>
                <input type="text" placeholder="۳" style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; font-size: 13.5px; background: #FBFBFC;" style-focus="border-color:#F4511E;background:#fff" />
              </label>
              <label style="display: flex; flex-direction: column; gap: 8px; grid-column: span 2;">
                <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">نشانی</span>
                <input type="text" placeholder="خیابان، کوچه، پلاک" style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; font-size: 13.5px; background: #FBFBFC;" style-focus="border-color:#F4511E;background:#fff" />
              </label>
              <label style="display: flex; flex-direction: column; gap: 8px;">
                <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">معرف / ارجاع‌دهنده</span>
                <input type="text" placeholder="مددکار، مسجد، بلاگر..." style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; font-size: 13.5px; background: #FBFBFC;" style-focus="border-color:#F4511E;background:#fff" />
              </label>
            </div>
          </div>

          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 22px; display: flex; flex-direction: column; gap: 18px;">
            <div style="display: flex; flex-direction: column; gap: 3px;">
              <div style="font-size: 15.5px; font-weight: 800;">۲. نیاز برای چه کاری است؟</div>
              <div style="font-size: 12px; color: #9AA0A8;">دسته‌بندی روی فیلترها، کمپین‌ها و گزارش‌ها اثر می‌گذارد</div>
            </div>
            <div style="display: grid; grid-template-columns: repeat(4,1fr); gap: 12px;">
              <div class="sc-for" list="needCards" as="c" hint-placeholder-count="8" data-sc="for">
                <div onClick="c.onClick" style="">
                  <div style="font-size: 18px;">c.icon</div>
                  <div style="font-size: 13.5px; font-weight: 700;">c.title</div>
                  <div style="font-size: 11.5px; opacity: .75; line-height: 1.7;">c.hint</div>
                </div>
              </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
              <label style="display: flex; flex-direction: column; gap: 8px;">
                <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">زیرعنوان نیاز (برای نمایش عمومی)</span>
                <input type="text" placeholder="مثلاً تامین جهیزیه برای یک عروس نیازمند" style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; font-size: 13.5px; background: #FBFBFC;" style-focus="border-color:#F4511E;background:#fff" />
              </label>
              <label style="display: flex; flex-direction: column; gap: 8px;">
                <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">فوریت</span>
                <select style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 12px; font-size: 13.5px; background: #FBFBFC; color: #4E555E;">
                  <option>عادی</option><option>فوری</option><option>بحرانی (نیاز به اقدام ۴۸ ساعته)</option>
                </select>
              </label>
            </div>
          </div>

          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 22px; display: flex; flex-direction: column; gap: 18px;">
            <div style="display: flex; flex-direction: column; gap: 3px;">
              <div style="font-size: 15.5px; font-weight: 800;">۳. الگوی تامین مبلغ</div>
              <div style="font-size: 12px; color: #9AA0A8;">یک‌باره، ماهانه یا بازه زمانی مشخص — بر اساس آن موعدها ساخته می‌شود</div>
            </div>
            <div style="display: grid; grid-template-columns: repeat(3,1fr); gap: 12px;">
              <div class="sc-for" list="planCards" as="c" hint-placeholder-count="3" data-sc="for">
                <div onClick="c.onClick" style="">
                  <div style="font-size: 13.5px; font-weight: 800;">c.title</div>
                  <div style="font-size: 11.5px; opacity: .75; line-height: 1.8;">c.hint</div>
                </div>
              </div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(215px,1fr)); gap: 14px;">
              <label style="display: flex; flex-direction: column; gap: 8px;">
                <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">amountLabel *</span>
                <div style="position: relative; display: flex;">
                  <input type="text" placeholder="۰" style="height: 46px; flex: 1; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; font-size: 13.5px; background: #FBFBFC;" style-focus="border-color:#F4511E;background:#fff" />
                  <span style="position: absolute; left: 12px; top: 0; height: 46px; display: flex; align-items: center; font-size: 12px; color: #A9AEB6;">تومان</span>
                </div>
              </label>
              <label style="display: flex; flex-direction: column; gap: 8px;">
                <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">حداقل مبلغ قابل قبول</span>
                <input type="text" placeholder="اختیاری" style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; font-size: 13.5px; background: #FBFBFC;" style-focus="border-color:#F4511E;background:#fff" />
              </label>
              <label style="display: flex; flex-direction: column; gap: 8px;">
                <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">مهلت تامین (آخرین تاریخ) *</span>
                <div style="display: flex; align-items: center; gap: 8px; height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; background: #FBFBFC; color: #4E555E; font-size: 13.5px; cursor: pointer;" style-hover="border-color:#DDE0E4">
                  <span style="color: #A9AEB6;">▤</span>۳۰ مرداد ۱۴۰۵
                </div>
              </label>
            </div>

            
              <div style="background: #FBFBFC; border: 1px solid #EFF0F2; border-radius: 16px; padding: 18px; display: flex; flex-direction: column; gap: 14px;">
                <div style="font-size: 13px; font-weight: 800;">تنظیمات پرداخت ماهانه</div>
                <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(215px,1fr)); gap: 14px;">
                  <label style="display: flex; flex-direction: column; gap: 8px;">
                    <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">روز پرداخت در هر ماه *</span>
                    <select style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 12px; font-size: 13.5px; background: #fff; color: #4E555E;">
                      <div class="sc-for" list="monthDays" as="d" hint-placeholder-count="31" data-sc="for">
                        <option>d هر ماه</option>
                      </div>
                    </select>
                  </label>
                  <label style="display: flex; flex-direction: column; gap: 8px;">
                    <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">تعداد ماه</span>
                    <input type="text" placeholder="۱۲" style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; font-size: 13.5px; background: #fff;" style-focus="border-color:#F4511E" />
                  </label>
                  <label style="display: flex; flex-direction: column; gap: 8px;">
                    <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">شروع از</span>
                    <div style="display: flex; align-items: center; gap: 8px; height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; background: #fff; color: #4E555E; font-size: 13.5px; cursor: pointer;"><span style="color: #A9AEB6;">▤</span>۱ شهریور ۱۴۰۵</div>
                  </label>
                </div>
                <label style="display: flex; align-items: center; gap: 9px; font-size: 12.5px; color: #5A6169; cursor: pointer;">
                  <span style="width: 17px; height: 17px; border-radius: 5px; border: 1.5px solid #F4511E; background: #F4511E; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 10px;">✓</span>
                  تمدید خودکار در پایان دوره و ارسال یادآور به خیر حامی
                </label>
              </div>
            

            
              <div style="background: #FBFBFC; border: 1px solid #EFF0F2; border-radius: 16px; padding: 18px; display: flex; flex-direction: column; gap: 14px;">
                <div style="font-size: 13px; font-weight: 800;">طول بازه تامین</div>
                <div style="display: flex; gap: 9px; flex-wrap: wrap;">
                  <div class="sc-for" list="rangeChips" as="c" hint-placeholder-count="5" data-sc="for">
                    <div onClick="c.onClick" style="">c.label</div>
                  </div>
                </div>
                <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(215px,1fr)); gap: 14px;">
                  <label style="display: flex; flex-direction: column; gap: 8px;">
                    <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">تعداد اقساط در بازه</span>
                    <input type="text" placeholder="۳" style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; font-size: 13.5px; background: #fff;" style-focus="border-color:#F4511E" />
                  </label>
                  <label style="display: flex; flex-direction: column; gap: 8px;">
                    <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">فاصله هر پرداخت (روز)</span>
                    <input type="text" placeholder="۱۰" style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; font-size: 13.5px; background: #fff;" style-focus="border-color:#F4511E" />
                  </label>
                  <label style="display: flex; flex-direction: column; gap: 8px;">
                    <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">شروع از</span>
                    <div style="display: flex; align-items: center; gap: 8px; height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; background: #fff; color: #4E555E; font-size: 13.5px; cursor: pointer;"><span style="color: #A9AEB6;">▤</span>۲۵ مرداد ۱۴۰۵</div>
                  </label>
                </div>
              </div>
            

            <div style="display: flex; align-items: center; gap: 10px; background: #FFF8F0; border: 1px solid #F7E2CE; border-radius: 14px; padding: 13px 15px;">
              <span style="color: #B26A00;">◔</span>
              <div style="font-size: 12.5px; color: #8A6529; line-height: 1.8;">scheduleNote</div>
            </div>
          </div>

          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 22px; display: flex; flex-direction: column; gap: 18px;">
            <div style="display: flex; flex-direction: column; gap: 3px;">
              <div style="font-size: 15.5px; font-weight: 800;">۴. تصاویر و ویدئوها</div>
              <div style="font-size: 12px; color: #9AA0A8;">چند فایل مجاز است — چهره افراد در صورت نیاز به‌صورت خودکار تار می‌شود</div>
            </div>
            <div>
              <div style="font-size: 12.5px; font-weight: 700; color: #4E555E; margin-bottom: 10px;">تصاویر (حداکثر ۱۰ فایل)</div>
              <div style="display: grid; grid-template-columns: repeat(5,1fr); gap: 12px;">
                <div style="aspect-ratio: 1; border: 1.5px dashed #DDE0E4; border-radius: 14px; background: #FBFBFC; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 6px; color: #8A9099; cursor: pointer;" style-hover="border-color:#F4511E;color:#D8420F;background:#FFF8F5">
                  <span style="font-size: 20px;">＋</span>
                  <span style="font-size: 11.5px; font-weight: 700;">افزودن عکس</span>
                </div>
                <div class="sc-for" list="photos" as="p" hint-placeholder-count="3" data-sc="for">
                  <div style="position: relative; aspect-ratio: 1; border: 1px solid #EAECEF; border-radius: 14px; background: #F2F3F5; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                    <span style="font-size: 11.5px; color: #9AA0A8;">p.name</span>
                    <span style="position: absolute; top: 7px; left: 7px; width: 22px; height: 22px; border-radius: 7px; background: rgba(27,30,35,.75); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 11px; cursor: pointer;">✕</span>
                    <span style="position: absolute; bottom: 7px; right: 7px; font-size: 10.5px; background: rgba(255,255,255,.92); padding: 2px 7px; border-radius: 6px; color: #5A6169;">p.tag</span>
                  </div>
                </div>
              </div>
            </div>
            <div>
              <div style="font-size: 12.5px; font-weight: 700; color: #4E555E; margin-bottom: 10px;">ویدئوها (فایل یا لینک — حداکثر ۵ مورد)</div>
              <div style="display: flex; flex-direction: column; gap: 10px;">
                <div class="sc-for" list="videos" as="v" hint-placeholder-count="2" data-sc="for">
                  <div style="display: flex; align-items: center; gap: 12px; border: 1px solid #EFF0F2; border-radius: 14px; padding: 12px 14px; background: #FBFBFC;">
                    <div style="width: 56px; height: 38px; border-radius: 9px; background: #23262B; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 12px;">▶</div>
                    <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
                      <div style="font-size: 13px; font-weight: 700;">v.name</div>
                      <div style="font-size: 11.5px; color: #9AA0A8;">v.meta</div>
                    </div>
                    <div style="margin-inline-start: auto; display: flex; gap: 8px;">
                      <span style="font-size: 12px; color: #5A6169; cursor: pointer;">جایگزینی</span>
                      <span style="font-size: 12px; color: #C43034; cursor: pointer;">حذف</span>
                    </div>
                  </div>
                </div>
                <div style="display: flex; gap: 10px;">
                  <div style="flex: 1; border: 1.5px dashed #DDE0E4; border-radius: 14px; padding: 14px; text-align: center; font-size: 12.5px; font-weight: 700; color: #8A9099; cursor: pointer;" style-hover="border-color:#F4511E;color:#D8420F">＋ بارگذاری ویدئو</div>
                  <input type="text" placeholder="یا چسباندن لینک آپارات / یوتیوب" style="flex: 1; height: auto; border: 1.5px solid #E7E9EC; border-radius: 14px; padding: 0 14px; font-size: 13px; background: #FBFBFC;" style-focus="border-color:#F4511E;background:#fff" />
                </div>
              </div>
            </div>
            <div>
              <div style="font-size: 12.5px; font-weight: 700; color: #4E555E; margin-bottom: 10px;">مدارک محرمانه (کارت ملی، حکم دادگاه، نسخه پزشک)</div>
              <div style="border: 1.5px dashed #DDE0E4; border-radius: 14px; padding: 16px; display: flex; align-items: center; gap: 12px; background: #FBFBFC;">
                <span style="font-size: 18px; color: #8A9099;">⇪</span>
                <div style="font-size: 12.5px; color: #8A9099; line-height: 1.8;">فایل را اینجا رها کنید — PDF یا تصویر تا ۱۰ مگابایت. این فایل‌ها هرگز عمومی نمایش داده نمی‌شوند.</div>
                <button style="margin-inline-start: auto; height: 36px; padding: 0 14px; border: 1px solid #E7E9EC; border-radius: 10px; background: #fff; font-size: 12.5px; font-weight: 700; color: #5A6169; cursor: pointer;" style-hover="background:#F5F6F8">انتخاب فایل</button>
              </div>
            </div>
          </div>

          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 22px; display: flex; flex-direction: column; gap: 16px;">
            <div style="display: flex; flex-direction: column; gap: 3px;">
              <div style="font-size: 15.5px; font-weight: 800;">۵. شرح کامل پرونده</div>
              <div style="font-size: 12px; color: #9AA0A8;">متنی که خیرین می‌بینند — صادق، مشخص و بدون اطلاعات هویتی حساس</div>
            </div>
            <div style="border: 1.5px solid #E7E9EC; border-radius: 14px; overflow: hidden;">
              <div style="display: flex; align-items: center; gap: 4px; padding: 9px 10px; background: #FBFBFC; border-bottom: 1px solid #EFF0F2; flex-wrap: wrap;">
                <div class="sc-for" list="editorTools" as="t" hint-placeholder-count="10" data-sc="for">
                  <div style="">t.label</div>
                </div>
              </div>
              <div contentEditable="true" style="min-height: 190px; padding: 16px; font-size: 13.5px; line-height: 2.1; color: #3A4048; outline: none;">
                <b>خلاصه وضعیت:</b> خانواده چهار نفره، سرپرست خانوار بیمار و بدون درآمد ثابت است.<br />
                <b>نیاز مشخص:</b> مبلغ اجاره‌بهای عقب‌افتاده و ودیعه سال جدید.<br />
                <b>بررسی میدانی:</b> گزارش مددکار پیوست شده و صحت مدارک تایید شده است.
              </div>
              <div style="display: flex; align-items: center; justify-content: space-between; padding: 9px 14px; background: #FBFBFC; border-top: 1px solid #EFF0F2; font-size: 11.5px; color: #9AA0A8;">
                <span>۲۴۸ کاراکتر — پیشنهاد: بین ۴۰۰ تا ۹۰۰ کاراکتر</span>
                <span style="cursor: pointer; color: #F4511E; font-weight: 700;">درج قالب آماده</span>
              </div>
            </div>
            <label style="display: flex; flex-direction: column; gap: 8px;">
              <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">یادداشت داخلی (فقط مدیران)</span>
              <input type="text" placeholder="مثلاً پیگیری با مددکار منطقه ۱۲" style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; font-size: 13.5px; background: #FBFBFC;" style-focus="border-color:#F4511E;background:#fff" />
            </label>
          </div>

          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 22px; display: flex; flex-direction: column; gap: 18px;">
            <div style="display: flex; flex-direction: column; gap: 3px;">
              <div style="font-size: 15.5px; font-weight: 800;">۶. انتشار</div>
              <div style="font-size: 12px; color: #9AA0A8;">وضعیت پرونده و ترتیب نمایش آن در سایت و اپ</div>
            </div>
            <div style="display: grid; grid-template-columns: repeat(4,1fr); gap: 12px;">
              <div class="sc-for" list="statusCards" as="s" hint-placeholder-count="4" data-sc="for">
                <div onClick="s.onClick" style="">
                  <div style="font-size: 13px; font-weight: 800;">s.title</div>
                  <div style="font-size: 11px; opacity: .75; line-height: 1.7;">s.hint</div>
                </div>
              </div>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(215px,1fr)); gap: 14px;">
              <label style="display: flex; flex-direction: column; gap: 8px;">
                <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">اولویت انتشار (A بالاترین → Z پایین‌ترین)</span>
                <select style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 12px; font-size: 13.5px; background: #FBFBFC; color: #4E555E;">
                  <div class="sc-for" list="priorities" as="p" hint-placeholder-count="26" data-sc="for">
                    <option>p</option>
                  </div>
                </select>
              </label>
              <label style="display: flex; flex-direction: column; gap: 8px;">
                <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">نام نمایش عمومی</span>
                <input type="text" placeholder="مثلاً «ز. ن» یا خانواده‌ای در قم" style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 14px; font-size: 13.5px; background: #FBFBFC;" style-focus="border-color:#F4511E;background:#fff" />
              </label>
              <label style="display: flex; flex-direction: column; gap: 8px;">
                <span style="font-size: 12.5px; font-weight: 700; color: #4E555E;">کمپین / پشتیبان مرتبط</span>
                <select style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 12px; font-size: 13.5px; background: #FBFBFC; color: #4E555E;">
                  <option>بدون کمپین</option>
                  <option>کمپین جهیزیه مرداد</option>
                  <option>سارا رستمی (@sara.life)</option>
                  <option>امیر تهرانی (@amirt)</option>
                </select>
              </label>
            </div>
            <div style="display: flex; flex-direction: column; gap: 11px;">
              <div class="sc-for" list="publishToggles" as="t" hint-placeholder-count="4" data-sc="for">
                <div onClick="t.onClick" style="display: flex; align-items: center; gap: 11px; cursor: pointer;">
                  <span style=""><span style=""></span></span>
                  <span style="font-size: 13px; color: #4E555E;">t.label</span>
                </div>
              </div>
            </div>
          </div>

          <div style="display: flex; align-items: center; gap: 12px; background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 16px 20px; position: sticky; bottom: 14px; box-shadow: 0 -6px 22px -18px rgba(20,22,26,.4);">
            <div style="font-size: 12.5px; color: #9AA0A8;">readiness</div>
            <div style="margin-inline-start: auto; display: flex; gap: 10px;">
              <button onClick="goDash" style="height: 44px; padding: 0 16px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #5A6169; font-size: 13.5px; font-weight: 700; cursor: pointer;" style-hover="background:#F5F6F8">انصراف</button>
              <button style="height: 44px; padding: 0 16px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #23262B; font-size: 13.5px; font-weight: 700; cursor: pointer;" style-hover="background:#F5F6F8">ذخیره پیش‌نویس</button>
              <button style="height: 44px; padding: 0 18px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13.5px; font-weight: 700; cursor: pointer; box-shadow: 0 10px 22px -14px rgba(244,81,30,.9);" style-hover="background:#DE4514">primaryAction</button>
            </div>
          </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 16px; position: sticky; top: 96px;">
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 13px;">
            <div style="font-size: 14px; font-weight: 800;">پیش‌نمایش کارت عمومی</div>
            <div style="border: 1px solid #EFF0F2; border-radius: 14px; overflow: hidden;">
              <div style="height: 104px; background: #F2F3F5; display: flex; align-items: center; justify-content: center; font-size: 11.5px; color: #A9AEB6;">عکس شاخص</div>
              <div style="padding: 13px; display: flex; flex-direction: column; gap: 9px;">
                <span style="font-size: 11px; font-weight: 700; background: #FEF1EC; color: #D8420F; padding: 3px 9px; border-radius: 20px; align-self: flex-start;">previewType</span>
                <div style="font-size: 13.5px; font-weight: 700; line-height: 1.7;">تامین نیاز خانواده‌ای در previewCity</div>
                <div style="height: 5px; background: #F2F3F5; border-radius: 5px; overflow: hidden;"><span style="display: block; height: 100%; width: 12%; background: #FFA51F;"></span></div>
                <div style="display: flex; justify-content: space-between; font-size: 11.5px; color: #9AA0A8;">
                  <span>previewPlan</span><span>۱۲٪ تامین شده</span>
                </div>
              </div>
            </div>
          </div>

          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 12px;">
            <div style="font-size: 14px; font-weight: 800;">چک‌لیست تکمیل پرونده</div>
            <div class="sc-for" list="checklist" as="c" hint-placeholder-count="5" data-sc="for">
              <div style="display: flex; align-items: center; gap: 10px;">
                <span style="">c.icon</span>
                <span style="font-size: 12.5px; color: #4E555E;">c.label</span>
                <span style="margin-inline-start: auto; font-size: 11.5px; color: #9AA0A8;">c.note</span>
              </div>
            </div>
          </div>

          <div style="background: #1B1E23; border-radius: 18px; padding: 18px; color: #fff; display: flex; flex-direction: column; gap: 9px;">
            <div style="font-size: 13.5px; font-weight: 800;">موعدهایی که ساخته می‌شود</div>
            <div style="font-size: 12px; color: rgba(255,255,255,.6); line-height: 2;">scheduleNote</div>
            <div style="font-size: 12px; color: #FFA51F; font-weight: 700; cursor: pointer;">پیش‌نمایش جدول موعدها ←</div>
          </div>
        </div>

      </div>
    </main>
  </div>
</div>