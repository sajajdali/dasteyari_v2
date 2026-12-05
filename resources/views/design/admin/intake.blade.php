<div class="dy-design-root">
<div style="display: grid; grid-template-columns: 262px minmax(0,1fr); min-height: 100vh;">
    @include('design.admin.sidebar')
    <main style="display: flex; flex-direction: column; min-width: 0;">
      <header style="min-height: 74px; background: #fff; border-bottom: 1px solid #EAECEF; display: flex; align-items: center; flex-wrap: wrap; gap: 16px; padding: 12px 26px; position: sticky; top: 0; z-index: 5;">
        <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
          <span style="font-size: 18px; font-weight: 800; letter-spacing: -.4px;">درخواست‌های ثبت‌شده کاربران</span>
          <span style="font-size: 12.5px; color: #8A9099;">درخواست‌هایی که مددجویان از سایت ثبت کرده‌اند — بررسی، درخواست مدرک، تأیید یا رد</span>
        </div>
        <div style="margin-inline-start: auto; display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
          <div style="position: relative; display: flex;">
            <input type="text" value="inq" onChange="onIntakeSearch" placeholder="نام، کد پرونده یا شهر…" style="height: 44px; width: min(280px,60vw); border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 38px 0 12px; font-size: 13px;" />
            <span style="position: absolute; right: 13px; top: 0; height: 44px; display: flex; align-items: center; color: #A9AEB6;">⌕</span>
          </div>
        </div>
      </header>

      <div style="padding: 22px 26px; display: flex; flex-direction: column; gap: 16px;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,180px),1fr)); gap: 12px;">
          <div class="sc-for" list="intakeStats" as="s" hint-placeholder-count="4" data-sc="for">
            <div style="">
              <span style="font-size: 11.5px; color: #8A9099;">s.label</span>
              <span style="">s.value</span>
              <span style="font-size: 11.5px; color: #9AA0A8;">s.note</span>
            </div>
          </div>
        </div>

        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
          <div class="sc-for" list="intakeFilters" as="f" hint-placeholder-count="5" data-sc="for">
            <button onClick="f.onClick" style="">f.label <span style="">f.count</span></button>
          </div>
        </div>

        <div class="sc-for" list="intakeRows" as="r" hint-placeholder-count="5" data-sc="for">
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
            <div style="padding: 16px 18px; display: flex; gap: 14px; flex-wrap: wrap; align-items: flex-start;">
              <div style="flex: 0 0 44px; width: 44px; height: 44px; border-radius: 14px; background: #FEF1EC; color: #D8420F; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 800;">r.initials</div>
              <div style="display: flex; flex-direction: column; gap: 5px; min-width: 0; flex: 1 1 260px;">
                <div style="display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
                  <span style="font-size: 15px; font-weight: 800;">r.name</span>
                  <span style="">r.status</span>
                  <span style="font-size: 11.5px; color: #9AA0A8;">r.code — r.type — r.city</span>
                </div>
                <span style="font-size: 13px; color: #5A6169; line-height: 2; text-wrap: pretty;">r.summary</span>
                <span style="font-size: 11.5px; color: #9AA0A8;">ثبت r.created — کارشناس: r.agent — r.age</span>
              </div>
              <div style="display: flex; flex-direction: column; gap: 4px; align-items: flex-end;">
                <span style="font-size: 15px; font-weight: 800; white-space: nowrap;">r.amount</span>
                <span style="font-size: 11px; color: #9AA0A8;">مبلغ درخواستی</span>
              </div>
            </div>
            <div style="padding: 12px 18px; background: #FBFBFC; border-top: 1px solid #F2F3F5; display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
              <span style="font-size: 12px; color: #8A9099;">r.docNote</span>
              <div style="margin-inline-start: auto; display: flex; gap: 8px; flex-wrap: wrap;">
                <button onClick="r.onDetail" style="height: 40px; padding: 0 14px; border: 0; border-radius: 11px; background: #23262B; color: #fff; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">صفحه کامل درخواست →</button>
                <button onClick="r.onAsk" style="height: 40px; padding: 0 14px; border: 1.5px solid #F0D5C8; border-radius: 11px; background: #FFF6F2; color: #8A3A1C; font-size: 12.5px; font-weight: 800; cursor: pointer;">درخواست مدرک از کاربر</button>
                <button onClick="r.onSms" style="height: 40px; padding: 0 14px; border: 1.5px solid #E3E6EA; border-radius: 11px; background: #fff; color: #23262B; font-size: 12.5px; font-weight: 800; cursor: pointer; white-space: nowrap; font-family: inherit;" style-hover="background:#F5F6F8">✆ ارسال پیامک</button>
                <button onClick="r.onToggle" style="height: 40px; padding: 0 14px; border: 1.5px solid #E3E6EA; border-radius: 11px; background: #fff; color: #23262B; font-size: 12.5px; font-weight: 700; cursor: pointer;">r.toggleLabel</button>
                <button onClick="r.onApprove" style="">r.approveLabel</button>
                <button onClick="r.onReject" style="height: 40px; padding: 0 14px; border: 1.5px solid #F5C9C9; border-radius: 11px; background: #fff; color: #C43034; font-size: 12.5px; font-weight: 800; cursor: pointer;">r.rejectLabel</button>
              </div>
            </div>
            <div style="">
              <span>r.stageMark</span>
              <span>r.stageLabel</span>
              <span style="margin-inline-start: auto; font-size: 11.5px; font-weight: 700; opacity: .85;">r.queueDetail</span>
            </div>
            
              <div style="padding: 18px; border-top: 1px solid #F0F1F3; display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,250px),1fr)); gap: 20px;">
                <div style="display: flex; flex-direction: column; gap: 11px;">
                  <span style="font-size: 13.5px; font-weight: 800;">مدارک بارگذاری‌شده</span>
                  <div class="sc-for" list="r.docs" as="d" hint-placeholder-count="4" data-sc="for">
                    <div style="display: flex; align-items: center; gap: 11px; padding: 11px 12px; border: 1px solid #F0F1F3; border-radius: 13px;">
                      <div style="">d.icon</div>
                      <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
                        <span style="font-size: 12.5px; font-weight: 700;">d.title</span>
                        <span style="font-size: 11px; color: #9AA0A8;">d.meta</span>
                      </div>
                      <span style="">d.status</span>
                    </div>
                  </div>
                </div>
                <div style="display: flex; flex-direction: column; gap: 11px;">
                  <span style="font-size: 13.5px; font-weight: 800;">اطلاعات خانوار</span>
                  <div class="sc-for" list="r.facts" as="f" hint-placeholder-count="5" data-sc="for">
                    <div style="display: flex; gap: 10px; align-items: center; padding: 10px 12px; background: #FAFAFB; border: 1px solid #EFF0F2; border-radius: 12px;">
                      <span style="font-size: 12px; color: #8A9099;">f.label</span>
                      <span style="margin-inline-start: auto; font-size: 12.5px; font-weight: 800;">f.value</span>
                    </div>
                  </div>
                </div>
              </div>
            
          </div>
        </div>

        <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center; padding-top: 2px;">
          <span style="font-size: 12.5px; color: #8A9099;">inPageInfo</span>
          <div style="margin-inline-start: auto; display: flex; gap: 7px; flex-wrap: wrap; align-items: center;">
            <button onClick="inPrev" style="min-width: 36px; height: 36px; border-radius: 11px; border: 1px solid #EDEEF1; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; cursor: pointer;">‹</button>
            <div class="sc-for" list="inPageBtns" as="p" hint-placeholder-count="2" data-sc="for">
              <button onClick="p.onClick" style="">p.label</button>
            </div>
            <button onClick="inNext" style="min-width: 36px; height: 36px; border-radius: 11px; border: 1px solid #EDEEF1; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; cursor: pointer;">›</button>
          </div>
        </div>
      </div>
    </main>
  </div>
</div>