<div class="dy-design-root">
<div style="display: grid; grid-template-columns: 262px minmax(0,1fr); min-height: 100vh;">
    @include('design.admin.sidebar')
    <main style="display: flex; flex-direction: column; min-width: 0;">
      <header style="min-height: 74px; background: #fff; border-bottom: 1px solid #EAECEF; display: flex; align-items: center; flex-wrap: wrap; gap: 16px; padding: 12px 26px; position: sticky; top: 0; z-index: 5;">
        <div style="display: flex; flex-direction: column; gap: 2px;">
          <div style="font-size: 17px; font-weight: 800; letter-spacing: -.3px;">تعیین تکلیف و جایگزینی خیر</div>
          <div style="font-size: 12px; color: #9AA0A8;">rsHeadNote</div>
        </div>
        <div style="margin-inline-start: auto; display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
          <button onClick="goDash" style="height: 42px; padding: 0 15px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #5A6169; font-size: 13.5px; font-weight: 700; cursor: pointer; font-family: inherit;" style-hover="background:#F5F6F8">داشبورد</button>
          <button onClick="goDonors" style="height: 42px; padding: 0 15px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #5A6169; font-size: 13.5px; font-weight: 700; cursor: pointer; font-family: inherit;" style-hover="background:#F5F6F8">فهرست خیرین</button>
        </div>
      </header>

      <div style="padding: 22px 26px 40px; display: flex; flex-direction: column; gap: 18px;">

        <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,190px),1fr)); gap: 12px;">
          <div class="sc-for" list="rsStats" as="s" hint-placeholder-count="4" data-sc="for">
            <div style="">
              <span style="">s.num</span>
              <span style="font-size: 12.5px; font-weight: 700; line-height: 1.8;">s.label</span>
              <span style="font-size: 11px; opacity: .7; line-height: 1.8;">s.note</span>
            </div>
          </div>
        </div>

        
          <div style="background: #FEF5F5; border: 1.5px solid #F5C9C9; border-radius: 20px; overflow: hidden;">
            <div style="padding: 16px 20px; display: flex; gap: 12px; flex-wrap: wrap; align-items: center; border-bottom: 1px solid #F5D9D9;">
              <span style="font-size: 15px; font-weight: 800; color: #A2262A;">☎ موعد پیگیری رسیده — rsDueCount پرونده</span>
              <span style="font-size: 12px; color: #8C4B4E; line-height: 1.9; flex: 1 1 240px; min-width: 0; text-wrap: pretty;">مهلتی که به خیر پیشین داده شده تمام شده است؛ پیش از تصمیم نهایی می‌توانید یک تماس دیگر بگیرید و نتیجه را ثبت کنید.</span>
              <button onClick="rsDueShow" style="height: 38px; padding: 0 14px; border: 1px solid #E7A8A8; border-radius: 11px; background: #fff; color: #C43034; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;" style-hover="background:#FDECEC">فقط همین‌ها را نشان بده</button>
            </div>
            <div class="sc-for" list="rsDueRows" as="d" hint-placeholder-count="2" data-sc="for">
              <div style="padding: 15px 20px; display: flex; gap: 14px; flex-wrap: wrap; align-items: flex-start; border-bottom: 1px solid #F7E3E3; background: #fff;">
                <div style="display: flex; flex-direction: column; gap: 7px; flex: 1 1 300px; min-width: 0;">
                  <div style="display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
                    <span onClick="d.onOpenReq" style="font-size: 14.5px; font-weight: 800; cursor: pointer; text-decoration: underline; text-underline-offset: 3px;">d.name</span>
                    <span onClick="d.onOpenCase" style="font-size: 11.5px; font-weight: 800; color: #F4511E; cursor: pointer; direction: ltr;">d.code</span>
                    <span style="">d.badge</span>
                  </div>
                  <span style="font-size: 12px; color: #5A6169; line-height: 1.9;">d.type — d.amount — خیر پیشین: d.prevDonor</span>
                  <span style="font-size: 12px; color: #4B45A8; font-weight: 700; line-height: 1.9;">d.lastLine</span>
                  <span style="font-size: 11.5px; color: #8A9099;">d.countLine</span>
                  
                    <span style="font-size: 11.5px; font-weight: 800; color: #C43034; background: #FDECEC; border: 1px solid #F5C9C9; border-radius: 11px; padding: 9px 11px; line-height: 1.9; text-wrap: pretty;">d.warn</span>
                  
                </div>
                <div style="display: flex; flex-direction: column; gap: 8px; flex: 0 1 220px; min-width: 0;">
                  <button onClick="d.onFollow" style="height: 42px; padding: 0 15px; border: 1.5px solid #D5D2F5; border-radius: 12px; background: #F5F4FF; color: #4B45A8; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">☎ تماس مجدد و ثبت پیگیری</button>
                  <button onClick="d.onFollowOk" style="height: 42px; padding: 0 15px; border: 0; border-radius: 12px; background: #12805A; color: #fff; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">✓ خیر ادامه داد</button>
                  <button onClick="d.onFollowFailed" style="height: 42px; padding: 0 15px; border: 1.5px solid #F5C9C9; border-radius: 12px; background: #fff; color: #C43034; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">مهلت تمام شد — بازگشت به صف</button>
                </div>
              </div>
            </div>
          </div>
        

        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 15px 18px; display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
          <div style="display: flex; align-items: center; gap: 9px; height: 44px; background: #F5F6F8; border: 1px solid #EDEEF1; border-radius: 12px; padding: 0 13px; flex: 1 1 260px; min-width: 0;">
            <span style="color: #A9AEB6; font-size: 14px;">⌕</span>
            <input type="text" value="rsQuery" onChange="rsOnQuery" placeholder="نام نیازمند، کد پرونده، شهر یا خیر پیشین…" style="border: 0; background: transparent; flex: 1; font-size: 13.5px; font-family: inherit; min-width: 0;" />
          </div>
          <div style="display: flex; gap: 7px; flex-wrap: wrap;">
            <div class="sc-for" list="rsFilters" as="f" hint-placeholder-count="5" data-sc="for">
              <button onClick="f.onClick" style="">f.label</button>
            </div>
          </div>
        </div>

        <div class="sc-for" list="rsRows" as="r" hint-placeholder-count="4" data-sc="for">
          <div style="">
            <div style="padding: 16px 20px; display: flex; gap: 14px; flex-wrap: wrap; align-items: flex-start;">
              <div style="display: flex; flex-direction: column; gap: 9px; min-width: 0; flex: 1 1 320px;">
                <div style="display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
                  <span onClick="r.onOpenCase" style="font-size: 15.5px; font-weight: 800; cursor: pointer; text-decoration: underline; text-underline-offset: 4px;">r.name</span>
                  <span onClick="r.onOpenReq" style="font-size: 11.5px; font-weight: 800; color: #F4511E; cursor: pointer; direction: ltr;">r.code</span>
                  
                    <span style="">r.dueBadge</span>
                  
                  <span style="">r.prLabel</span>
                  <span style="">
                    <span style="width: 18px; height: 18px; border-radius: 50%; background: rgba(0,0,0,.08); display: flex; align-items: center; justify-content: center; font-size: 10px;">r.stageNum</span>
                    r.stageLabel
                  </span>
                </div>
                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                  <span style="font-size: 11.5px; font-weight: 700; background: #FBFBFC; border: 1px solid #EFF0F2; color: #5A6169; padding: 5px 10px; border-radius: 9px; white-space: nowrap;">r.type</span>
                  <span style="font-size: 11.5px; font-weight: 700; background: #FBFBFC; border: 1px solid #EFF0F2; color: #5A6169; padding: 5px 10px; border-radius: 9px; white-space: nowrap;">r.amount</span>
                  <span style="font-size: 11.5px; font-weight: 700; background: #FBFBFC; border: 1px solid #EFF0F2; color: #5A6169; padding: 5px 10px; border-radius: 9px; white-space: nowrap;">r.city</span>
                </div>
                <div style="display: flex; flex-direction: column; gap: 5px; background: #FBFBFC; border: 1px solid #EFF0F2; border-radius: 13px; padding: 12px 13px;">
                  <span style="font-size: 12px; font-weight: 700; color: #8E2226; line-height: 1.9;">r.prevLine</span>
                  <span style="font-size: 12px; color: #6B7280; line-height: 1.9;">r.endLine</span>
                  <span style="font-size: 11.5px; color: #9AA0A8; line-height: 1.9;">r.auditLine</span>
                  <span style="font-size: 11.5px; color: #5A6169; line-height: 1.9;">r.paidSoFar — r.urgency</span>
                </div>
                
                  <span style="font-size: 12px; font-weight: 700; color: #12805A; line-height: 1.9; background: #EAF7F1; border: 1px solid #C9E9DA; border-radius: 11px; padding: 10px 12px;">r.assignedLine</span>
                
                
                  <span style="font-size: 12px; font-weight: 700; color: #144A9C; line-height: 1.9; background: #EAF2FE; border: 1px solid #C9DDF8; border-radius: 11px; padding: 10px 12px;">پرونده در سایت منتشر شد و در فهرست عمومی قابل مشاهده است. با ثبت اولین کمک، خیر جدید متصل می‌شود.</span>
                
                
                  <div style="display: flex; flex-direction: column; gap: 9px; background: #F5F4FF; border: 1px solid #D5D2F5; border-radius: 13px; padding: 12px 13px;">
                    <div style="display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
                      <span style="font-size: 12.5px; font-weight: 800; color: #4B45A8;">سابقه پیگیری با خیر پیشین</span>
                      <span style="font-size: 11px; font-weight: 800; background: #fff; border: 1px solid #D5D2F5; color: #4B45A8; padding: 4px 9px; border-radius: 20px;">r.fuCount پیگیری</span>
                    </div>
                    
                      <span style="font-size: 11.5px; font-weight: 800; color: #C43034; background: #FDECEC; border: 1px solid #F5C9C9; border-radius: 11px; padding: 9px 11px; line-height: 1.9; text-wrap: pretty;">r.fuRepeatWarn</span>
                    
                    <div class="sc-for" list="r.fuList" as="f" hint-placeholder-count="2" data-sc="for">
                      <div style="">
                        <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
                          <span style="font-size: 11px; font-weight: 800; color: #4B45A8; background: #F5F4FF; border-radius: 7px; padding: 3px 7px;">f.num</span>
                          <span style="font-size: 12.5px; font-weight: 800;">f.result</span>
                          <span style="font-size: 11.5px; font-weight: 700; color: #5A6169; background: #FBFBFC; border: 1px solid #EFF0F2; border-radius: 8px; padding: 3px 8px;">مهلت f.days</span>
                          <span style="font-size: 11.5px; color: #8A9099;">f.due</span>
                        </div>
                        <span style="font-size: 11px; color: #9AA0A8; line-height: 1.9;">ثبت توسط f.who — f.when</span>
                        
                          <span style="font-size: 11.5px; color: #5A5680; line-height: 1.95; text-wrap: pretty;">f.note</span>
                        
                      </div>
                    </div>
                  </div>
                
                
                  <div style="display: flex; flex-direction: column; gap: 6px; background: #F5F6F8; border: 1px solid #EDEEF1; border-radius: 11px; padding: 10px 12px;">
                    <span style="font-size: 12px; font-weight: 700; color: #5A6169; line-height: 1.9;">r.doneLine</span>
                    
                      <span style="font-size: 11.5px; color: #8A9099; line-height: 1.95; text-wrap: pretty;">r.doneDesc</span>
                    
                  </div>
                
              </div>

              <div style="display: flex; flex-direction: column; gap: 8px; flex: 0 1 230px; min-width: 0;">
                
                  <button onClick="r.onFollow" style="height: 44px; padding: 0 15px; border: 1.5px solid #D5D2F5; border-radius: 12px; background: #F5F4FF; color: #4B45A8; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">☎ پیگیری با خیر</button>
                  <button onClick="r.onPublish" style="height: 44px; padding: 0 15px; border: 1.5px solid #C9DDF8; border-radius: 12px; background: #fff; color: #144A9C; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">↗ انتشار در سایت</button>
                  <button onClick="r.onPickDonor" style="height: 44px; padding: 0 15px; border: 0; border-radius: 12px; background: #15181D; color: #fff; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">⇄ انتخاب خیر جدید</button>
                
                
                  <button onClick="r.onFollowOk" style="height: 44px; padding: 0 15px; border: 0; border-radius: 12px; background: #12805A; color: #fff; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">✓ خیر ادامه داد</button>
                  <button onClick="r.onFollowFailed" style="height: 44px; padding: 0 15px; border: 1.5px solid #F5C9C9; border-radius: 12px; background: #fff; color: #C43034; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">مهلت تمام شد — بازگشت به صف</button>
                  <button onClick="r.onFollow" style="height: 40px; padding: 0 14px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #5A6169; font-size: 12px; font-weight: 700; cursor: pointer; font-family: inherit; white-space: nowrap;">ثبت پیگیری جدید</button>
                
                
                  <button onClick="r.onPickDonor" style="height: 44px; padding: 0 15px; border: 1.5px solid #E3E6EA; border-radius: 12px; background: #fff; color: #23262B; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">⇄ انتخاب دستی خیر</button>
                
                
                  <button onClick="r.onPickDonor" style="height: 44px; padding: 0 15px; border: 1.5px solid #E3E6EA; border-radius: 12px; background: #fff; color: #23262B; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">تغییر خیر انتخابی</button>
                
                
                  <button onClick="r.onFinish" style="height: 40px; padding: 0 14px; border: 1px solid #C9E9DA; border-radius: 12px; background: #EAF7F1; color: #12805A; font-size: 12px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">✓ بستن تعیین تکلیف</button>
                
                
                  <button onClick="r.onReopen" style="height: 40px; padding: 0 14px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #5A6169; font-size: 12px; font-weight: 700; cursor: pointer; font-family: inherit; white-space: nowrap;">بازگشایی پرونده</button>
                
              </div>
            </div>
          </div>
        </div>

        
          <div style="background: #fff; border: 1.5px dashed #E3E6EA; border-radius: 18px; padding: 40px 20px; display: flex; flex-direction: column; gap: 8px; align-items: center; text-align: center;">
            <span style="font-size: 26px; color: #C9CDD3;">⇄</span>
            <span style="font-size: 14.5px; font-weight: 800;">موردی با این فیلترها پیدا نشد</span>
            <span style="font-size: 12.5px; color: #9AA0A8; line-height: 1.9;">فیلتر دیگری انتخاب کنید یا عبارت جست‌وجو را تغییر دهید.</span>
          </div>
        

        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
          <div style="padding: 16px 20px; border-bottom: 1px solid #F0F1F3; display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
            <span style="font-size: 15px; font-weight: 800;">سابقه کامل اقدامات</span>
            <span style="font-size: 12px; color: #9AA0A8; line-height: 1.9;">هر اقدام با نام و نقش مدیرِ انجام‌دهنده و زمان دقیق ثبت می‌شود و قابل حذف نیست.</span>
          </div>
          <div style="padding: 16px 20px; display: flex; flex-direction: column; gap: 9px;">
            <div class="sc-for" list="raLog" as="l" hint-placeholder-count="3" data-sc="for">
              <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center; background: #FBFBFC; border: 1px solid #EFF0F2; border-radius: 13px; padding: 12px 14px;">
                <span style="font-size: 12.5px; font-weight: 800; min-width: 0;">l.needy</span>
                <span style="font-size: 11.5px; font-weight: 700; background: #fff; border: 1px solid #EFF0F2; color: #5A6169; padding: 4px 9px; border-radius: 8px; white-space: nowrap;">l.action</span>
                
                  <span style="font-size: 11.5px; font-weight: 700; color: #12805A; white-space: nowrap;">l.donor</span>
                
                <span style="font-size: 11.5px; color: #787F88; margin-inline-start: auto; white-space: nowrap;">l.who</span>
                <span style="font-size: 11px; color: #B6BBC2; white-space: nowrap;">l.when</span>
                
                  <span style="flex: 1 1 100%; font-size: 11.5px; color: #5A6169; line-height: 1.9;">l.reason</span>
                
                
                  <span style="flex: 1 1 100%; font-size: 11.5px; color: #8A9099; line-height: 1.95; text-wrap: pretty;">l.desc</span>
                
              </div>
            </div>
            
              <span style="font-size: 12.5px; color: #9AA0A8; padding: 14px 0; text-align: center;">هنوز اقدامی ثبت نشده است.</span>
            
          </div>
        </div>
      </div>
    </main>
  </div>
</div>