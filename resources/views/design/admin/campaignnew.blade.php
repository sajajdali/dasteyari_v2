<div class="dy-design-root">
<div style="display: grid; grid-template-columns: 262px minmax(0,1fr); min-height: 100vh;">
    @include('design.admin.sidebar')
    <main style="display: flex; flex-direction: column; min-width: 0;">
      <header style="min-height: 74px; background: #fff; border-bottom: 1px solid #EAECEF; display: flex; align-items: center; flex-wrap: wrap; gap: 16px; padding: 12px 26px; position: sticky; top: 0; z-index: 5;">
        <div onClick="goCampaigns" style="width: 38px; height: 38px; border: 1px solid #EDEEF1; border-radius: 11px; display: flex; align-items: center; justify-content: center; color: #5A6169; cursor: pointer;">→</div>
        <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
          <span style="font-size: 17px; font-weight: 800; letter-spacing: -.3px;">کمپین جدید</span>
          <span style="font-size: 12px; color: #9AA0A8;">cnStepLabel</span>
        </div>
        <div style="margin-inline-start: auto; display: flex; gap: 9px; flex-wrap: wrap;">
          <button style="height: 42px; padding: 0 15px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #5A6169; font-size: 13px; font-weight: 700; cursor: pointer;">ذخیره پیش‌نویس</button>
          <button onClick="cnPublish" style="height: 42px; padding: 0 16px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13px; font-weight: 800; cursor: pointer;">cnPublishLabel</button>
        </div>
      </header>

      <div style="padding: 20px 26px 40px; display: flex; flex-direction: column; gap: 16px;">
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
          <div class="sc-for" list="cnSteps" as="s" hint-placeholder-count="4" data-sc="for">
            <div onClick="s.onClick" style="">
              <span style="">s.n</span>
              <span style="">s.label</span>
            </div>
          </div>
        </div>

        
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,330px),1fr)); gap: 16px; align-items: start;">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 16px;">
              <span style="font-size: 15px; font-weight: 800;">مشخصات کمپین</span>
              <div style="display: flex; flex-direction: column; gap: 7px;">
                <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">عنوان کمپین</label>
                <input type="text" placeholder="مثلاً پویش جهیزیه مهر ۱۴۰۵" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13.5px;" />
              </div>
              <div style="display: flex; flex-direction: column; gap: 9px;">
                <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">نوع کمپین</label>
                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                  <div class="sc-for" list="cnKinds" as="k" hint-placeholder-count="4" data-sc="for">
                    <button onClick="k.onClick" style="">k.label</button>
                  </div>
                </div>
              </div>
              <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,150px),1fr)); gap: 12px;">
                <div style="display: flex; flex-direction: column; gap: 7px;">
                  <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">هدف مالی (تومان)</label>
                  <input type="text" value="cnGoalValue" onChange="cnOnGoal" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 14px; font-weight: 800;" />
                </div>
                <div style="display: flex; flex-direction: column; gap: 7px;">
                  <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">تاریخ شروع</label>
                  <input type="text" value="۱ شهریور ۱۴۰۵" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13.5px;" />
                </div>
                <div style="display: flex; flex-direction: column; gap: 7px;">
                  <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">تاریخ پایان</label>
                  <input type="text" value="۳۰ مهر ۱۴۰۵" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13.5px;" />
                </div>
                <div style="display: flex; flex-direction: column; gap: 7px;">
                  <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">کارشناس مسئول</label>
                  <select style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 12px; font-size: 13.5px; background: #fff;">
                    <option>نگار کیانی</option><option>م. صادقی</option><option>ز. رستمی</option>
                  </select>
                </div>
              </div>
              <div style="display: flex; flex-direction: column; gap: 7px;">
                <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">متن معرفی (نمایش در سایت)</label>
                <textarea rows="4" placeholder="چرا این کمپین لازم است و کمک‌ها چه چیزی را تغییر می‌دهد…" style="border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 11px 13px; font-size: 13.5px; line-height: 2.1; resize: vertical; font-family: inherit;"></textarea>
              </div>
            </div>
            <div style="display: flex; flex-direction: column; gap: 16px;">
              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 12px;">
                <span style="font-size: 15px; font-weight: 800;">تصویر کمپین</span>
                <div style="height: 170px; border-radius: 14px; overflow: hidden; position: relative; background: #F2F3F5; border: 1px solid #EAECEF;">
                  <image-slot id="cp-new-cover" shape="rect" fit="cover" placeholder="تصویر شاخص کمپین"></image-slot>
                </div>
                <span style="font-size: 11.5px; color: #9AA0A8; line-height: 2;">نسبت پیشنهادی ۱۶:۹ — در کارت کمپین سایت و بسته رسانه‌ای پشتیبانان استفاده می‌شود.</span>
              </div>
              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 12px;">
                <span style="font-size: 15px; font-weight: 800;">گروه‌های هدف</span>
                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                  <div class="sc-for" list="cnGroups" as="g" hint-placeholder-count="7" data-sc="for">
                    <button onClick="g.onClick" style="">g.label</button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        

        
          <div style="display: flex; flex-direction: column; gap: 14px;">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px; display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
              <span style="font-size: 14px; font-weight: 800;">انتخاب پرونده‌های تحت پوشش</span>
              <span style="margin-inline-start: auto; font-size: 12.5px; color: #8A9099;">cnPickedNote</span>
            </div>
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
              <div class="sc-for" list="cnCases" as="c" hint-placeholder-count="6" data-sc="for">
                <div onClick="c.onClick" style="">
                  <span style="">c.mark</span>
                  <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0; flex: 1 1 220px;">
                    <span style="font-size: 13.5px; font-weight: 800;">c.title</span>
                    <span style="font-size: 11.5px; color: #9AA0A8;">c.code — c.type — c.city — مهلت c.deadline</span>
                  </div>
                  <span style="font-size: 12.5px; color: #5A6169; white-space: nowrap;">مانده c.left</span>
                  <span style="font-size: 13.5px; font-weight: 800; white-space: nowrap;">c.goal</span>
                </div>
              </div>
            </div>
            <div style="background: #FFF6F2; border: 1px solid #F7CDBB; border-radius: 16px; padding: 16px; display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
              <span style="font-size: 13px; color: #8A3A1C; line-height: 2;">جمع مبلغ پرونده‌های انتخاب‌شده: <b>cnPickedSum</b></span>
              <span style="margin-inline-start: auto; font-size: 12.5px; color: #8A3A1C;">هدف مالی کمپین: cnGoalLabel</span>
            </div>
          </div>
        

        
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,320px),1fr)); gap: 16px; align-items: start;">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 14px;">
              <span style="font-size: 15px; font-weight: 800;">پشتیبانان و بلاگرهای همراه</span>
              <div class="sc-for" list="cnSupporters" as="s" hint-placeholder-count="5" data-sc="for">
                <div onClick="s.onClick" style="">
                  <span style="">s.mark</span>
                  <div style="flex: 0 0 34px; width: 34px; height: 34px; border-radius: 50%; background: #FEF1EC; color: #D8420F; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 800;">s.initials</div>
                  <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
                    <span style="font-size: 13px; font-weight: 800;">s.name</span>
                    <span style="font-size: 11px; color: #9AA0A8;">s.handle — دسترس s.reach</span>
                  </div>
                  <span style="margin-inline-start: auto; font-size: 12px; font-weight: 700; color: #12805A; white-space: nowrap;">s.rate</span>
                </div>
              </div>
            </div>
            <div style="display: flex; flex-direction: column; gap: 16px;">
              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 12px;">
                <span style="font-size: 15px; font-weight: 800;">کانال‌های اطلاع‌رسانی</span>
                <div class="sc-for" list="cnChannels" as="c" hint-placeholder-count="4" data-sc="for">
                  <div onClick="c.onClick" style="display: flex; align-items: center; gap: 12px; padding: 13px; border: 1px solid #F0F1F3; border-radius: 14px; cursor: pointer;">
                    <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
                      <span style="font-size: 13px; font-weight: 800;">c.title</span>
                      <span style="font-size: 11.5px; color: #9AA0A8;">c.note</span>
                    </div>
                    <span style=""><span style=""></span></span>
                  </div>
                </div>
              </div>
              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 10px;">
                <span style="font-size: 15px; font-weight: 800;">متن پیامک دعوت به کمپین</span>
                <textarea rows="3" value="cnSmsText" onChange="cnOnSms" style="border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 11px 13px; font-size: 13px; line-height: 2.1; resize: vertical; font-family: inherit;"></textarea>
                <span style="font-size: 11.5px; color: #9AA0A8;">cnSmsCount</span>
              </div>
            </div>
          </div>
        

        
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,300px),1fr)); gap: 16px; align-items: start;">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
              <div style="padding: 16px 20px; border-bottom: 1px solid #F0F1F3; font-size: 15px; font-weight: 800;">مرور نهایی</div>
              <div class="sc-for" list="cnReview" as="r" hint-placeholder-count="7" data-sc="for">
                <div style="">
                  <span style="font-size: 12.5px; color: #8A9099;">r.label</span>
                  <span style="margin-inline-start: auto; font-size: 13px; font-weight: 800; text-align: left;">r.value</span>
                </div>
              </div>
            </div>
            <div style="display: flex; flex-direction: column; gap: 16px;">
              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 12px;">
                <span style="font-size: 15px; font-weight: 800;">پیش‌بینی عملکرد</span>
                <div class="sc-for" list="cnForecast" as="f" hint-placeholder-count="3" data-sc="for">
                  <div style="display: flex; align-items: center; gap: 10px; padding: 12px 14px; background: #FAFAFB; border: 1px solid #EFF0F2; border-radius: 13px;">
                    <span style="font-size: 12.5px; color: #8A9099;">f.label</span>
                    <span style="margin-inline-start: auto; font-size: 13.5px; font-weight: 800;">f.value</span>
                  </div>
                </div>
                <span style="font-size: 11.5px; color: #9AA0A8; line-height: 2;">بر پایه میانگین نرخ تبدیل پشتیبانان انتخاب‌شده و عملکرد کمپین‌های مشابه.</span>
              </div>
              <div style="background: #F7FBF9; border: 1px solid #DFF0E7; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 9px;">
                <span style="font-size: 13.5px; font-weight: 800; color: #12805A;">با انتشار کمپین چه اتفاقی می‌افتد؟</span>
                <span style="font-size: 12.5px; color: #3F6B57; line-height: 2.1;">کمپین در سایت منتشر می‌شود، پرونده‌های انتخاب‌شده به آن متصل می‌شوند، بسته رسانه‌ای برای پشتیبانان ارسال می‌شود و کمک‌های ورودی از لینک هر پشتیبان به‌نام او ثبت می‌گردد.</span>
              </div>
            </div>
          </div>
        

        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
          <button onClick="cnBack" style="">→ گام قبل</button>
          <button onClick="cnNext" style="">cnNextLabel</button>
        </div>
      </div>
    </main>
  </div>
</div>