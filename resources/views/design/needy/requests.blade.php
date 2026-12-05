<div class="dy-design-root">
<div style="display: flex; flex-direction: column; gap: 16px;">
        <div style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
          <span style="font-size: 17px; font-weight: 800; letter-spacing: -.4px;">درخواست‌های من</span>
          <div style="margin-inline-start: auto; display: flex; gap: 7px; flex-wrap: wrap;">
            <div class="sc-for" list="reqFilters" as="f" hint-placeholder-count="4" data-sc="for">
              <button onClick="f.onClick" style="">f.label</button>
            </div>
          </div>
        </div>
        <div class="sc-for" list="requests" as="r" hint-placeholder-count="4" data-sc="for">
          <div style="background: #fff; border: 1px solid #EFF0F2; border-radius: 22px; overflow: hidden;">
            <div style="padding: 18px 20px; display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-start;">
              <div style="display: flex; flex-direction: column; gap: 6px; min-width: 0; flex: 1 1 240px;">
                <div style="display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
                  <span style="">r.status</span>
                  <span style="font-size: 11.5px; color: #8A9099;">r.code — r.type</span>
                </div>
                <span style="font-size: 15px; font-weight: 800; line-height: 1.8;">r.title</span>
                <span style="font-size: 12px; color: #9AA0A8;">ثبت r.created — r.note</span>
              </div>
              <div style="display: flex; flex-direction: column; gap: 5px; align-items: flex-end; min-width: 0;">
                <span style="font-size: 16px; font-weight: 800; white-space: nowrap;">r.goal</span>
                <span style="font-size: 11.5px; color: #9AA0A8; white-space: nowrap;">مبلغ درخواست</span>
              </div>
            </div>
            
              <div style="padding: 0 20px 16px; display: flex; flex-direction: column; gap: 8px;">
                <div style="height: 9px; background: #F2F3F5; border-radius: 6px; overflow: hidden;"><span style=""></span></div>
                <div style="display: flex; justify-content: space-between; gap: 10px; flex-wrap: wrap; font-size: 12.5px; color: #8A9099;">
                  <span style="white-space: nowrap;"><b style="color: #191C21;">r.raised</b> جمع‌آوری‌شده (r.pctLabel)</span>
                  <span style="white-space: nowrap;">r.donorsLabel</span>
                </div>
              </div>
            
            <div style="padding: 14px 20px; border-top: 1px solid #F5F6F8; display: flex; gap: 9px; flex-wrap: wrap; align-items: center; background: #FBFBFC;">
              <span style="font-size: 12px; color: #8A9099;">r.stageNote</span>
              <button onClick="r.onToggle" style="margin-inline-start: auto; height: 40px; padding: 0 14px; border: 1.5px solid #E3E6EA; border-radius: 12px; background: #fff; color: #23262B; font-size: 12.5px; font-weight: 700; cursor: pointer;">r.toggleLabel</button>
            </div>
            
              <div style="margin: 0 20px 18px; background: #FEF5F5; border: 1px solid #F5C9C9; border-radius: 18px; padding: 16px 18px; display: flex; flex-direction: column; gap: 10px;">
                <span style="font-size: 13.5px; font-weight: 800; color: #C43034;">دلیل رد درخواست</span>
                <span style="font-size: 13px; color: #8C3236; line-height: 2.1;">r.rejectReason</span>
                <span style="font-size: 12.5px; color: #8C3236; line-height: 2.1;">r.rejectNext</span>
                <div style="display: flex; gap: 9px; flex-wrap: wrap; padding-top: 2px;">
                  <button onClick="r.onTicket" style="height: 44px; padding: 0 15px; border: 0; border-radius: 12px; background: #C43034; color: #fff; font-size: 12.5px; font-weight: 800; cursor: pointer;">درخواست بازبینی با تیکت</button>
                  <a href="ثبت درخواست کمک.dc.html" style="height: 44px; padding: 0 15px; border: 1.5px solid #F0D5C8; border-radius: 12px; background: #fff; color: #8C3236; display: flex; align-items: center; font-size: 12.5px; font-weight: 800;">ثبت درخواست جدید</a>
                </div>
              </div>
            
            
              <div style="padding: 18px 20px; border-top: 1px solid #F0F1F3; display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,240px),1fr)); gap: 20px;">
                <div style="display: flex; flex-direction: column; gap: 12px;">
                  <span style="font-size: 13.5px; font-weight: 800;">مراحل پرونده</span>
                  <div class="sc-for" list="r.track" as="t" hint-placeholder-count="4" data-sc="for">
                    <div style="display: flex; gap: 11px; align-items: flex-start;">
                      <span style=""></span>
                      <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
                        <span style="">t.title</span>
                        <span style="font-size: 11.5px; color: #9AA0A8;">t.when</span>
                      </div>
                    </div>
                  </div>
                </div>
                <div style="display: flex; flex-direction: column; gap: 12px;">
                  <span style="font-size: 13.5px; font-weight: 800;">کمک‌های این پرونده</span>
                  <div class="sc-for" list="r.donations" as="d" hint-placeholder-count="3" data-sc="for">
                    <div style="display: flex; align-items: center; gap: 11px; padding: 11px 12px; border: 1px solid #F0F1F3; border-radius: 14px;">
                      <div style="flex: 0 0 32px; width: 32px; height: 32px; border-radius: 10px; background: #F7FBF9; color: #12805A; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 800;">✓</div>
                      <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
                        <span style="font-size: 12.5px; font-weight: 700;">d.by</span>
                        <span style="font-size: 11px; color: #9AA0A8;">d.when</span>
                      </div>
                      <span style="margin-inline-start: auto; font-size: 13px; font-weight: 800; white-space: nowrap;">d.amount</span>
                    </div>
                  </div>
                  <div style="display: flex; align-items: center; gap: 10px; padding: 12px 14px; background: #15181D; color: #fff; border-radius: 14px;">
                    <span style="font-size: 12.5px; font-weight: 800;">جمع کمک این پرونده</span>
                    <span style="margin-inline-start: auto; font-size: 14px; font-weight: 800; white-space: nowrap;">r.raised</span>
                  </div>
                  <button onClick="r.onTicket" style="height: 44px; border: 1.5px solid #E3E6EA; border-radius: 12px; background: #fff; color: #23262B; font-size: 12.5px; font-weight: 700; cursor: pointer;">ثبت تیکت درباره این پرونده</button>
                </div>
              </div>
            
          </div>
        </div>
      </div>
</div>