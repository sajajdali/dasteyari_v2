<div class="dy-design-root">
<div style="display: flex; flex-direction: column; gap: 16px;">

        <div style="background: #15181D; color: #fff; border-radius: 24px; padding: clamp(20px,3vw,30px); display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,220px),1fr)); gap: clamp(16px,3vw,28px); align-items: center;">
          <div style="display: flex; flex-direction: column; gap: 10px;">
            <span style="font-size: 12.5px; color: rgba(255,255,255,.55);">سلام فاطمه،</span>
            <span style="font-size: clamp(19px,2.8vw,26px); font-weight: 800; letter-spacing: -.6px; line-height: 1.6;">یک پرونده شما در حال جمع‌آوری کمک است</span>
            <span style="font-size: 13.5px; color: rgba(255,255,255,.65); line-height: 2.1;">پرونده DY-۲۵۲۹ تا امروز ۲۱٪ تکمیل شده. هر تغییری در وضعیت پرونده‌ها پیامک می‌شود و همین‌جا هم قابل دیدن است.</span>
          </div>
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,130px),1fr)); gap: 10px;">
            <div class="sc-for" list="heroStats" as="s" hint-placeholder-count="4" data-sc="for">
              <div style="background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.13); border-radius: 16px; padding: 14px 16px; display: flex; flex-direction: column; gap: 5px;">
                <span style="font-size: 17px; font-weight: 800; white-space: nowrap;">s.num</span>
                <span style="font-size: 11.5px; color: rgba(255,255,255,.55);">s.label</span>
              </div>
            </div>
          </div>
        </div>

        <div style="background: #FEF5F5; border: 2px solid #E8646A; border-radius: 24px; padding: clamp(18px,3vw,26px); display: flex; flex-direction: column; gap: 16px;">
          <div style="display: flex; gap: 13px; align-items: flex-start; flex-wrap: wrap;">
            <div style="flex: 0 0 46px; width: 46px; height: 46px; border-radius: 15px; background: #C43034; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 20px; font-weight: 800;">!</div>
            <div style="display: flex; flex-direction: column; gap: 6px; min-width: 0; flex: 1 1 240px;">
              <span style="font-size: clamp(16px,2.4vw,20px); font-weight: 800; color: #C43034; letter-spacing: -.4px;">کارشناس از شما مدرک خواسته — پرونده متوقف است</span>
              <span style="font-size: 13px; color: #8C3236; line-height: 2.1;">تا زمانی که موارد زیر را ارسال نکنید، بررسی پرونده DY-۲۶۰۴ ادامه پیدا نمی‌کند. مهلت ارسال: <b>۵ روز</b> (تا ۴ شهریور ۱۴۰۵).</span>
            </div>
          </div>
          <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center; background: #fff; border: 1px solid #F5C9C9; border-radius: 14px; padding: 12px 15px;">
            <span style="font-size: 12.5px; font-weight: 800; color: #C43034; white-space: nowrap;">needProgress</span>
            <span style="font-size: 11.5px; color: #8C3236; margin-inline-start: auto; line-height: 1.9;">هر مورد را جدا ثبت کنید؛ نیازی نیست همه را یک‌جا بفرستید.</span>
          </div>

          <div style="display: flex; flex-direction: column; gap: 12px;">
            <div class="sc-for" list="needItems" as="n" hint-placeholder-count="4" data-sc="for">
              <div style="background: #fff; border: 1px solid #F5C9C9; border-radius: 18px; padding: 15px 16px; display: flex; flex-direction: column; gap: 12px;">
                <div style="display: flex; gap: 12px; align-items: flex-start; flex-wrap: wrap;">
                  <div style="flex: 0 0 32px; width: 32px; height: 32px; border-radius: 10px; background: #FDECEC; color: #C43034; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 800;">n.n</div>
                  <div style="display: flex; flex-direction: column; gap: 5px; min-width: 0; flex: 1 1 200px;">
                    <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
                      <span style="font-size: 13.5px; font-weight: 800;">n.title</span>
                      <span style="">n.reqChip</span>
                      <span style="font-size: 10.5px; font-weight: 700; background: #F5F6F8; color: #7A828B; padding: 4px 9px; border-radius: 8px; white-space: nowrap;">n.typeChip</span>
                    </div>
                    <span style="font-size: 12.5px; color: #6B7280; line-height: 2;">n.note</span>
                    <span style="font-size: 11.5px; color: #9AA0A8;">خواسته‌شده توسط n.by — n.when</span>
                  </div>
                </div>

                
                  <div onClick="n.onPick" style="border: 1.5px dashed #F0D5C8; border-radius: 14px; background: #FFFAF8; padding: 18px; display: flex; flex-direction: column; gap: 6px; align-items: center; text-align: center; cursor: pointer;">
                    <span style="font-size: 18px; color: #D8420F;">⇪</span>
                    <span style="font-size: 12.5px; font-weight: 700; color: #8A3A1C;">n.slotHint</span>
                    
                      <span style="font-size: 11.5px; font-weight: 800; color: #12805A; white-space: nowrap;">n.shotsLabel</span>
                    
                  </div>
                

                
                  <input type="text" value="n.textValue" onChange="n.onText" placeholder="n.placeholder" style="height: 50px; border: 1.5px solid #E7E9EC; border-radius: 13px; padding: 0 14px; font-size: 13.5px; font-family: inherit;" />
                

                
                  <textarea rows="3" value="n.textValue" onChange="n.onText" placeholder="n.placeholder" style="border: 1.5px solid #E7E9EC; border-radius: 13px; padding: 12px 14px; font-size: 13.5px; line-height: 2.1; resize: vertical; font-family: inherit;"></textarea>
                

                <div style="display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
                  
                    <button onClick="n.onClear" style="height: 46px; padding: 0 14px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #8A9099; font-size: 12px; font-weight: 700; cursor: pointer; font-family: inherit;">حذف انتخاب</button>
                  
                  <button onClick="n.onUpload" style="">n.btnLabel</button>
                </div>
              </div>
            </div>
          </div>
          <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
            <span style="font-size: 12px; color: #8C3236; line-height: 2;">اگر امکان ارسال ندارید، تیکت بزنید تا کارشناس راه دیگری پیشنهاد کند.</span>
            <button onClick="goTickets" style="margin-inline-start: auto; height: 46px; padding: 0 16px; border: 1.5px solid #F0D5C8; border-radius: 13px; background: #fff; color: #8C3236; font-size: 13px; font-weight: 800; cursor: pointer;">ثبت تیکت</button>
          </div>
        </div>

        <div class="sc-for" list="alerts" as="a" hint-placeholder-count="2" data-sc="for">
          <div style="">
            <div style="">a.icon</div>
            <div style="display: flex; flex-direction: column; gap: 5px; min-width: 0;">
              <span style="font-size: 14px; font-weight: 800;">a.title</span>
              <span style="font-size: 12.5px; line-height: 2;">a.body</span>
            </div>
            <button onClick="a.onClick" style="">a.cta</button>
          </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,300px),1fr)); gap: 16px;">
          <div style="background: #fff; border: 1px solid #EFF0F2; border-radius: 22px; padding: 20px; display: flex; flex-direction: column; gap: 16px;">
            <div style="display: flex; align-items: center; gap: 10px;">
              <span style="font-size: 15px; font-weight: 800;">پرونده در حال جمع‌آوری</span>
              <span style="margin-inline-start: auto; font-size: 11px; font-weight: 800; background: #FFF4E5; color: #A2600C; padding: 5px 10px; border-radius: 20px;">در جریان</span>
            </div>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <span style="font-size: 14.5px; font-weight: 800; line-height: 1.8;">هزینه شیمی‌درمانی — چهار دوره باقی‌مانده</span>
              <span style="font-size: 11.5px; color: #8A9099;">DY-۲۵۲۹ — تأیید ۹ مرداد ۱۴۰۵ — مهلت ۱۴ روز</span>
            </div>
            <div style="display: flex; flex-direction: column; gap: 8px;">
              <div style="height: 10px; background: #F2F3F5; border-radius: 7px; overflow: hidden;"><span style="display: block; height: 100%; width: 21%; background: #F4511E; border-radius: 7px;"></span></div>
              <div style="display: flex; justify-content: space-between; gap: 10px; flex-wrap: wrap; font-size: 12.5px; color: #8A9099;">
                <span style="white-space: nowrap;"><b style="color: #191C21; font-size: 14px;">۲۹ میلیون</b> از ۱۴۰ میلیون</span>
                <span style="white-space: nowrap;">مانده ۱۱۱ میلیون</span>
              </div>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,110px),1fr)); gap: 9px;">
              <div class="sc-for" list="activeFacts" as="f" hint-placeholder-count="3" data-sc="for">
                <div style="background: #FAFAFB; border: 1px solid #EFF0F2; border-radius: 14px; padding: 12px; display: flex; flex-direction: column; gap: 4px;">
                  <span style="font-size: 13.5px; font-weight: 800;">f.value</span>
                  <span style="font-size: 11px; color: #9AA0A8;">f.label</span>
                </div>
              </div>
            </div>
            <button onClick="goRequests" style="height: 48px; border: 1.5px solid #E3E6EA; border-radius: 13px; background: #fff; color: #23262B; font-size: 13.5px; font-weight: 700; cursor: pointer;">مشاهده جزئیات و کمک‌های این پرونده</button>
          </div>

          <div style="background: #fff; border: 1px solid #EFF0F2; border-radius: 22px; padding: 20px; display: flex; flex-direction: column; gap: 14px;">
            <div style="display: flex; align-items: center; gap: 10px;">
              <span style="font-size: 15px; font-weight: 800;">آخرین کمک‌های دریافتی</span>
              <button onClick="goPayments" style="margin-inline-start: auto; height: 32px; padding: 0 11px; border: 1px solid #E3E6EA; border-radius: 10px; background: #fff; color: #6B7280; font-size: 11.5px; font-weight: 700; cursor: pointer;">همه</button>
            </div>
            <div class="sc-for" list="recentPayments" as="p" hint-placeholder-count="4" data-sc="for">
              <div style="display: flex; align-items: center; gap: 12px; padding: 12px; border: 1px solid #F0F1F3; border-radius: 15px;">
                <div style="">p.icon</div>
                <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
                  <span style="font-size: 13px; font-weight: 800;">p.title</span>
                  <span style="font-size: 11px; color: #9AA0A8;">p.meta</span>
                </div>
                <span style="margin-inline-start: auto; font-size: 13.5px; font-weight: 800; color: #12805A; white-space: nowrap;">p.amount</span>
              </div>
            </div>
          </div>
        </div>
      </div>
</div>