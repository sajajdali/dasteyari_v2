<div class="dy-design-root">
<div style="display: grid; grid-template-columns: 262px minmax(0,1fr); min-height: 100vh;">
    @include('design.admin.sidebar')
    <main style="display: flex; flex-direction: column; min-width: 0;">
      <header style="min-height: 74px; background: #fff; border-bottom: 1px solid #EAECEF; display: flex; align-items: center; flex-wrap: wrap; gap: 16px; padding: 12px 26px; position: sticky; top: 0; z-index: 5;">
        <div onClick="goCampaigns" style="width: 38px; height: 38px; border: 1px solid #EDEEF1; border-radius: 11px; display: flex; align-items: center; justify-content: center; color: #5A6169; cursor: pointer;" style-hover="background:#F5F6F8">→</div>
        <div style="display: flex; flex-direction: column; gap: 2px;">
          <div style="font-size: 17px; font-weight: 800; letter-spacing: -.3px;">cp.title</div>
          <div style="font-size: 12px; color: #9AA0A8;">cp.id — cp.cat — مسئول cp.owner</div>
        </div>
        <div style="margin-inline-start: auto; display: flex; gap: 10px; flex-wrap: wrap;">
          <button style="height: 42px; padding: 0 14px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #23262B; font-size: 13px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#F5F6F8">گزارش کمپین</button>
          <button style="height: 42px; padding: 0 14px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #23262B; font-size: 13px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#F5F6F8">ویرایش</button>
          <button onClick="cpOpenPay" style="height: 42px; padding: 0 14px; border: 1.5px solid #BFE3D0; border-radius: 12px; background: #F7FBF9; color: #0F6B4C; font-size: 13px; font-weight: 800; white-space: nowrap; cursor: pointer; font-family: inherit;" style-hover="background:#EAF7F1">⊕ ثبت پرداخت دستی</button>
          <button onClick="cpOpenAddCase" style="height: 42px; padding: 0 16px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13px; font-weight: 700; white-space: nowrap; cursor: pointer; font-family: inherit;" style-hover="background:#DE4514">+ افزودن پرونده</button>
        </div>
      </header>

      <div style="padding: 22px 26px 40px; display: flex; flex-direction: column; gap: 18px;">
        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 22px; display: flex; flex-direction: column; gap: 18px;">
          <div style="display: flex; gap: 14px; flex-wrap: wrap; align-items: center;">
            <span style="">cpStateNow</span>
            <span style="font-size: 12.5px; color: #787F88;">cp.start تا cpEndNow</span>
            <span style="font-size: 12.5px; color: #B26A00; font-weight: 700;">cp.daysLeft روز باقی‌مانده</span>
          </div>
          <div style="display: flex; gap: 26px; flex-wrap: wrap;">
            <div style="display: flex; flex-direction: column; gap: 5px;">
              <span style="font-size: 11.5px; color: #9AA0A8;">جذب‌شده</span>
              <span style="font-size: 24px; font-weight: 800; color: #12805A;">cp.raised</span>
            </div>
            <div style="display: flex; flex-direction: column; gap: 5px;">
              <span style="font-size: 11.5px; color: #9AA0A8;">هدف</span>
              <span style="font-size: 24px; font-weight: 800;">cp.goal</span>
            </div>
            <div style="display: flex; flex-direction: column; gap: 5px;">
              <span style="font-size: 11.5px; color: #9AA0A8;">مانده تا هدف</span>
              <span style="font-size: 24px; font-weight: 800; color: #C43034;">cp.left</span>
            </div>
            <div style="display: flex; flex-direction: column; gap: 5px;">
              <span style="font-size: 11.5px; color: #9AA0A8;">خیرین</span>
              <span style="font-size: 24px; font-weight: 800;">cp.donors</span>
            </div>
            <div style="display: flex; flex-direction: column; gap: 5px;">
              <span style="font-size: 11.5px; color: #9AA0A8;">میانگین هر خیر</span>
              <span style="font-size: 24px; font-weight: 800;">cp.avg</span>
            </div>
          </div>
          <div style="display: flex; flex-direction: column; gap: 8px;">
            <div style="height: 10px; background: #F2F3F5; border-radius: 8px; overflow: hidden;"><span style=""></span></div>
            <div style="display: flex; justify-content: space-between; font-size: 12px; color: #9AA0A8;">
              <span>cp.pctLabel تحقق هدف</span>
              <span>cp.cases پرونده تحت پوشش</span>
            </div>
          </div>
          <div style="display: flex; gap: 6px; align-items: flex-end; height: 70px; padding-top: 6px; border-top: 1px solid #F2F3F5;">
            <div class="sc-for" list="cp.bars" as="b" hint-placeholder-count="12" data-sc="for">
              <span style=""></span>
            </div>
          </div>
          <span style="font-size: 11.5px; color: #9AA0A8;">روند جذب روزانه — ۱۲ روز اخیر</span>
        </div>

        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
          <div class="sc-for" list="cpTabs" as="t" hint-placeholder-count="3" data-sc="for">
            <div onClick="t.onClick" style="">t.label</div>
          </div>
        </div>

        
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
            <div style="padding: 17px 20px; border-bottom: 1px solid #F0F1F3; font-size: 15px; font-weight: 800;">پرونده‌های این کمپین</div>
            <div style="display: flex; align-items: center; gap: 14px; padding: 11px 20px; background: #FBFBFC; border-bottom: 1px solid #F0F1F3; font-size: 11.5px; color: #9AA0A8; font-weight: 700;">
              <span style="flex: 1 1 180px; min-width: 0;">نیازمند</span>
              <span style="flex: 0 0 120px;">مبلغ مورد نیاز</span>
              <span style="flex: 0 0 120px;">جذب‌شده</span>
              <span style="flex: 0 0 150px;">پیشرفت</span>
              <span style="flex: 0 0 100px;"></span>
            </div>
            <div class="sc-for" list="cp.caseRows" as="r" hint-placeholder-count="5" data-sc="for">
              <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 14px; padding: 14px 20px; border-bottom: 1px solid #F4F5F7;" style-hover="background:#FCFCFD">
                <div style="flex: 1 1 180px; min-width: 0; display: flex; flex-direction: column; gap: 4px;">
                  <span style="font-size: 13.5px; font-weight: 700;">r.needy</span>
                  <span style="font-size: 11.5px; color: #9AA0A8;">r.code</span>
                </div>
                <span style="flex: 0 0 120px; font-size: 13px; font-weight: 700;">r.need</span>
                <span style="flex: 0 0 120px; font-size: 13px; font-weight: 800; color: #12805A;">r.got</span>
                <div style="flex: 0 0 150px; display: flex; flex-direction: column; gap: 5px;">
                  <div style="height: 5px; background: #F2F3F5; border-radius: 5px; overflow: hidden;"><span style=""></span></div>
                  <span style="font-size: 11px; color: #9AA0A8;">r.pctLabel</span>
                </div>
                <span style="flex: 0 0 100px; font-size: 12.5px; font-weight: 700; color: #F4511E; cursor: pointer;">پروفایل ←</span>
              </div>
            </div>
            <div class="sc-for" list="cpExtraCases" as="r" hint-placeholder-count="1" data-sc="for">
              <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 14px; padding: 14px 20px; border-bottom: 1px solid #F4F5F7; background: #FBFAFF;">
                <div style="flex: 1 1 180px; min-width: 0; display: flex; flex-direction: column; gap: 4px;">
                  <span style="font-size: 13.5px; font-weight: 700;">r.needy</span>
                  <span style="font-size: 11.5px; color: #9AA0A8;">r.code</span>
                </div>
                <span style="flex: 0 0 120px; font-size: 13px; font-weight: 700;">r.need</span>
                <span style="flex: 0 0 120px; font-size: 13px; font-weight: 800; color: #12805A;">r.got</span>
                <div style="flex: 0 0 150px; display: flex; flex-direction: column; gap: 5px;">
                  <div style="height: 5px; background: #F2F3F5; border-radius: 5px; overflow: hidden;"><span style=""></span></div>
                  <span style="font-size: 11px; color: #9AA0A8;">r.pctLabel</span>
                </div>
                <span style="flex: 1 1 100%; font-size: 11.5px; font-weight: 800; color: #4B45A8; background: #F5F4FF; border: 1px solid #D5D2F5; border-radius: 11px; padding: 9px 11px; line-height: 1.9;">r.addedLine</span>
              </div>
            </div>
            <div style="padding: 14px 20px; display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
              <button onClick="cpOpenAddCase" style="height: 38px; padding: 0 14px; border: 1.5px dashed #E3E6EA; border-radius: 11px; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit;" style-hover="border-color:#F4511E;color:#D8420F">+ افزودن پرونده به این کمپین</button>
              <span style="font-size: 11.5px; color: #9AA0A8; line-height: 1.9;">هر افزودن با نام مدیر و زمان ثبت می‌شود؛ پرونده‌های بعد از شروع کمپین جداگانه برچسب می‌خورند.</span>
            </div>
          </div>
        

        
          <div style="display: flex; flex-direction: column; gap: 16px;">
            <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,170px),1fr)); gap: 12px;">
              <div class="sc-for" list="cpDStats" as="s" hint-placeholder-count="4" data-sc="for">
                <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 16px; padding: 16px 17px; display: flex; flex-direction: column; gap: 5px;">
                  <span style="font-size: 20px; font-weight: 800; letter-spacing: -.4px;">s.value</span>
                  <span style="font-size: 11.5px; color: #787F88; line-height: 1.8;">s.label</span>
                </div>
              </div>
            </div>

            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
              <div style="padding: 16px 20px; border-bottom: 1px solid #F0F1F3; display: flex; gap: 11px; flex-wrap: wrap; align-items: center;">
                <span style="font-size: 15px; font-weight: 800;">خیرینی که در این کمپین کمک کرده‌اند</span>
                <div style="display: flex; align-items: center; gap: 9px; height: 38px; background: #F5F6F8; border: 1px solid #EDEEF1; border-radius: 11px; padding: 0 12px; flex: 1 1 200px; min-width: 0;">
                  <span style="color: #A9AEB6; font-size: 13px;">⌕</span>
                  <input type="text" value="cpDq" onChange="cpDOnQuery" placeholder="نام خیر، پرونده یا روش پرداخت…" style="border: 0; background: transparent; flex: 1; font-size: 12.5px; font-family: inherit; min-width: 0;" />
                </div>
                <div class="sc-for" list="cpDSorts" as="s" hint-placeholder-count="2" data-sc="for">
                  <div onClick="s.onClick" style="">s.label</div>
                </div>
              </div>
              <div style="display: flex; align-items: center; gap: 14px; padding: 11px 20px; background: #FBFBFC; border-bottom: 1px solid #F0F1F3; font-size: 11.5px; color: #9AA0A8; font-weight: 700;">
                <span style="flex: 0 0 28px;">#</span>
                <span style="flex: 1 1 170px; min-width: 0;">خیر</span>
                <span style="flex: 0 0 130px;">مجموع کمک</span>
                <span style="flex: 0 0 100px;">تعداد</span>
                <span style="flex: 0 0 130px;">آخرین پرداخت</span>
                <span style="flex: 0 0 110px;">روش</span>
                <span style="flex: 0 0 150px;"></span>
              </div>
              <div class="sc-for" list="cpDRows" as="x" hint-placeholder-count="5" data-sc="for">
                <div style="display: flex; align-items: center; gap: 14px; flex-wrap: wrap; padding: 14px 20px; border-bottom: 1px solid #F4F5F7;">
                  <span style="flex: 0 0 28px; font-size: 12px; color: #9AA0A8; font-weight: 800;">x.n</span>
                  <div style="flex: 1 1 170px; min-width: 0; display: flex; flex-direction: column; gap: 5px;">
                    <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
                      <span onClick="x.onOpen" style="font-size: 13.5px; font-weight: 800; cursor: pointer; text-decoration: underline; text-underline-offset: 3px;">x.name</span>
                      <span style="">x.kind</span>
                      
                        <span style="font-size: 11px; font-weight: 800; background: #F2F3F5; color: #787F88; padding: 4px 9px; border-radius: 20px;">نمایش عمومی: ناشناس</span>
                      
                    </div>
                    <span style="font-size: 11.5px; color: #9AA0A8; line-height: 1.8;">تخصیص به: x.cases</span>
                  </div>
                  <span style="flex: 0 0 130px; font-size: 14px; font-weight: 800; color: #12805A;">x.total</span>
                  <span style="flex: 0 0 100px; font-size: 12.5px; color: #5A6169;">x.count</span>
                  <span style="flex: 0 0 130px; font-size: 12px; color: #5A6169;">x.last</span>
                  <span style="flex: 0 0 110px; font-size: 12px; color: #787F88;">x.way</span>
                  <div style="flex: 0 0 150px; display: flex; gap: 8px; flex-wrap: wrap;">
                    <button onClick="x.onOpen" style="height: 32px; padding: 0 11px; border: 1px solid #EDEEF1; border-radius: 9px; background: #fff; color: #5A6169; font-size: 11.5px; font-weight: 700; cursor: pointer; font-family: inherit; white-space: nowrap;" style-hover="background:#F5F6F8">پروفایل</button>
                    <button onClick="x.onSms" style="height: 32px; padding: 0 11px; border: 1px solid #EDEEF1; border-radius: 9px; background: #fff; color: #5A6169; font-size: 11.5px; font-weight: 700; cursor: pointer; font-family: inherit; white-space: nowrap;" style-hover="border-color:#F4511E;color:#D8420F">✉ پیامک</button>
                  </div>
                </div>
              </div>
              
                <div style="padding: 26px 20px; text-align: center; font-size: 13px; color: #9AA0A8;">cpDNoneNote</div>
              
            </div>
          </div>
        

        
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
            <div style="padding: 17px 20px; border-bottom: 1px solid #F0F1F3; display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
              <span style="font-size: 15px; font-weight: 800;">آخرین تراکنش‌های کمپین</span>
              <button onClick="cpOpenPay" style="margin-inline-start: auto; height: 38px; padding: 0 14px; border: 1.5px solid #BFE3D0; border-radius: 11px; background: #F7FBF9; color: #0F6B4C; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit;" style-hover="background:#EAF7F1">⊕ ثبت پرداخت دستی</button>
            </div>
            
              <div style="background: #F7FBF9; border-bottom: 1px solid #DFF0E7; padding: 8px 0;">
                <div class="sc-for" list="cpManualPays" as="p" hint-placeholder-count="1" data-sc="for">
                  <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 14px; padding: 12px 20px;">
                    <span style="flex: 0 0 120px; font-size: 12.5px; color: #5A6169;">p.date</span>
                    <span style="flex: 1 1 150px; min-width: 0; font-size: 13.5px; font-weight: 700;">p.donor</span>
                    <div style="flex: 0 0 170px; display: flex; flex-direction: column; gap: 3px; min-width: 0;">
                      
                        <span onClick="p.onOpenReq" style="font-size: 12.5px; font-weight: 700; cursor: pointer; text-decoration: underline; text-underline-offset: 3px;">p.needy</span>
                        <span onClick="p.onOpenCase" style="font-size: 11px; font-weight: 800; color: #F4511E; cursor: pointer; direction: ltr;">p.code</span>
                      
                      
                        <span style="font-size: 12px; color: #9AA0A8;">p.needy</span>
                      
                    </div>
                    <span style="flex: 0 0 120px; font-size: 13px; font-weight: 800; color: #0F6B4C;">p.amount</span>
                    <span style="flex: 0 0 140px; font-size: 12px; color: #5A6169;">p.way</span>
                    <span style="flex: 0 0 100px; font-size: 11.5px; color: #9AA0A8;">p.ref</span>
                    <span style="flex: 1 1 100%; font-size: 11.5px; font-weight: 800; color: #0F6B4C;">p.by</span>
                  </div>
                </div>
              </div>
            
            <div style="display: flex; align-items: center; gap: 14px; padding: 11px 20px; background: #FBFBFC; border-bottom: 1px solid #F0F1F3; font-size: 11.5px; color: #9AA0A8; font-weight: 700;">
              <span style="flex: 0 0 120px;">تاریخ</span>
              <span style="flex: 1 1 150px; min-width: 0;">خیر</span>
              <span style="flex: 0 0 170px;">نیازمند / پرونده</span>
              <span style="flex: 0 0 120px;">مبلغ</span>
              <span style="flex: 0 0 120px;">روش</span>
            </div>
            <div class="sc-for" list="cp.txRows" as="t" hint-placeholder-count="5" data-sc="for">
              <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 14px; padding: 14px 20px; border-bottom: 1px solid #F4F5F7;">
                <span style="flex: 0 0 120px; font-size: 12.5px; color: #5A6169;">t.date</span>
                <span style="flex: 1 1 150px; min-width: 0; font-size: 13.5px; font-weight: 700;">t.donor</span>
                <div style="flex: 0 0 170px; min-width: 0; display: flex; flex-direction: column; gap: 3px;">
                  
                    <span onClick="t.onOpenReq" style="font-size: 12.5px; font-weight: 700; cursor: pointer; text-decoration: underline; text-underline-offset: 3px;">t.needy</span>
                    <span onClick="t.onOpenCase" style="font-size: 11px; font-weight: 800; color: #F4511E; cursor: pointer; direction: ltr;">t.code</span>
                  
                  
                    <span style="font-size: 12px; color: #9AA0A8;">t.needy</span>
                  
                </div>
                <span style="flex: 0 0 120px; font-size: 13px; font-weight: 800;">t.amount</span>
                <span style="flex: 0 0 120px; font-size: 12px; color: #5A6169;">t.way</span>
              </div>
            </div>
          </div>
        

        
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,380px),1fr)); gap: 20px; align-items: start;">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 22px; display: flex; flex-direction: column; gap: 16px;">
              <div style="font-size: 15px; font-weight: 800;">سهم کانال‌های جذب</div>
              <div class="sc-for" list="cp.channels" as="ch" hint-placeholder-count="3" data-sc="for">
                <div style="display: flex; align-items: center; gap: 11px;">
                  <span style="font-size: 12px; color: #5A6169; flex: 0 0 110px;">ch.label</span>
                  <span style="flex: 1; height: 7px; background: #F2F3F5; border-radius: 6px; overflow: hidden; display: block;"><span style=""></span></span>
                  <span style="font-size: 12px; font-weight: 700; flex: 0 0 40px;">ch.pctLabel</span>
                </div>
              </div>
            </div>
            <div style="display: flex; flex-direction: column; gap: 20px;">
              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 12px;">
                <div style="font-size: 15px; font-weight: 800;">پشتیبانان کمپین</div>
                <div style="font-size: 13px; color: #3A4048; line-height: 2;">cp.supporters</div>
                <div style="display: flex; gap: 9px; flex-wrap: wrap;">
                  <button style="height: 38px; padding: 0 14px; border: 1px solid #EDEEF1; border-radius: 11px; background: #fff; color: #23262B; font-size: 12.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#F5F6F8">افزودن پشتیبان</button>
                  <button style="height: 38px; padding: 0 14px; border: 1px solid #EDEEF1; border-radius: 11px; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#F5F6F8">بسته محتوایی</button>
                </div>
              </div>
              <div style="background: #1B1E23; border-radius: 18px; padding: 20px; color: #fff; display: flex; flex-direction: column; gap: 12px;">
                <div style="font-size: 14px; font-weight: 800;">اقدامات کمپین</div>
                <div style="font-size: 12px; color: rgba(255,255,255,.6); line-height: 2;">توقف موقت، تمدید مهلت یا بستن کمپین و انتقال مانده به صندوق عمومی.</div>
                <div style="display: flex; gap: 9px; flex-wrap: wrap;">
                  <button onClick="cpActExtend" style="height: 38px; padding: 0 14px; border: 1px solid rgba(255,255,255,.18); border-radius: 11px; background: transparent; color: #fff; font-size: 12.5px; font-weight: 700; white-space: nowrap; cursor: pointer; font-family: inherit;">تمدید مهلت</button>
                  
                    <button onClick="cpActResume" style="height: 38px; padding: 0 14px; border: 0; border-radius: 11px; background: #12805A; color: #fff; font-size: 12.5px; font-weight: 700; white-space: nowrap; cursor: pointer; font-family: inherit;">از سرگیری کمپین</button>
                  
                  
                    <button onClick="cpActPause" style="height: 38px; padding: 0 14px; border: 1px solid rgba(255,255,255,.18); border-radius: 11px; background: transparent; color: #fff; font-size: 12.5px; font-weight: 700; white-space: nowrap; cursor: pointer; font-family: inherit;">توقف موقت</button>
                    <button onClick="cpActClose" style="height: 38px; padding: 0 14px; border: 0; border-radius: 11px; background: #E5484D; color: #fff; font-size: 12.5px; font-weight: 700; white-space: nowrap; cursor: pointer; font-family: inherit;">بستن کمپین</button>
                  
                </div>
                <span style="font-size: 11.5px; color: rgba(255,255,255,.5); line-height: 1.9;">برای هر اقدام، انتخاب دلیل از فهرست تنظیمات و توضیح مکتوب الزامی است و به نام مدیر ثبت می‌شود.</span>
              </div>

              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
                <div style="padding: 17px 20px; border-bottom: 1px solid #F0F1F3; display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
                  <span style="font-size: 15px; font-weight: 800;">گزارش اقدامات روی این کمپین</span>
                  <span style="font-size: 11.5px; font-weight: 800; background: #F5F6F8; color: #5A6169; padding: 4px 10px; border-radius: 20px;">cpLogCount</span>
                </div>
                
                  <div class="sc-for" list="cpLogs" as="l" hint-placeholder-count="2" data-sc="for">
                    <div style="padding: 14px 20px; border-bottom: 1px solid #F4F5F7; display: flex; flex-direction: column; gap: 6px;">
                      <div style="display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
                        <span style="">l.badge</span>
                        <span style="font-size: 13px; font-weight: 800; min-width: 0;">l.action</span>
                      </div>
                      
                        <span style="font-size: 12px; color: #5A6169; line-height: 1.9;">l.reason</span>
                      
                      
                        <span style="font-size: 11.5px; color: #787F88; line-height: 1.95; text-wrap: pretty;">l.desc</span>
                      
                      <span style="font-size: 11.5px; color: #9AA0A8;">ثبت توسط l.who — l.when</span>
                    </div>
                  </div>
                
                <div style="padding: 14px 20px; font-size: 11.5px; color: #9AA0A8; line-height: 1.9;">هر تمدید، توقف، بستن، افزودن پرونده و پرداخت دستی با نام مدیر و زمان دقیق در همین فهرست می‌ماند و قابل حذف نیست.</div>
              </div>
            </div>
          </div>
        
      </div>
    </main>
  </div>
</div>