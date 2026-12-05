<div class="dy-design-root">
<div style="display: grid; grid-template-columns: 262px minmax(0,1fr); min-height: 100vh;">
    @include('design.admin.sidebar')
    <main style="display: flex; flex-direction: column; min-width: 0;">
      <header style="min-height: 74px; background: #fff; border-bottom: 1px solid #EAECEF; display: flex; align-items: center; flex-wrap: wrap; gap: 14px; padding: 12px 26px; position: sticky; top: 0; z-index: 5;">
        <div onClick="idBack" style="flex: 0 0 38px; width: 38px; height: 38px; border: 1px solid #EDEEF1; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #5A6169; cursor: pointer;">→</div>
        <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
          <div style="display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
            <span style="font-size: 18px; font-weight: 800; letter-spacing: -.4px;">idName</span>
            <span style="">idStatus</span>
            <span style="font-size: 12.5px; color: #9AA0A8;">idCode — idType — idCity</span>
          </div>
          <span style="font-size: 12.5px; color: #8A9099;">idMeta</span>
        </div>
        <div style="margin-inline-start: auto; display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
          <span style="font-size: 11.5px; font-weight: 800; color: #8A9099; white-space: nowrap;">idStepNote</span>
          <button onClick="idSms" style="height: 42px; padding: 0 14px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #23262B; font-size: 13px; font-weight: 700; white-space: nowrap; cursor: pointer; font-family: inherit;" style-hover="background:#F5F6F8">✆ پیامک</button>
          <button onClick="idToggleEdit" style="">idEditLabel</button>
          <button onClick="idReject" style="">idRejectLabel</button>
          <button onClick="idVerify" style="">idVerifyLabel</button>
          <button onClick="idApprove" style="">idApproveLabel</button>
        </div>
      </header>

      <div style="padding: 22px 26px 40px; display: flex; flex-direction: column; gap: 18px;">
        
          <div style="background: #FEF5F5; border: 1.5px solid #F5C9C9; border-radius: 16px; padding: 16px 18px; display: flex; flex-direction: column; gap: 7px;">
            <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
              <span style="font-size: 16px; color: #C43034;">⊘</span>
              <span style="font-size: 13.5px; font-weight: 800; color: #8E2226;">این درخواست رد شده است — دلیل: idRejectedReason</span>
            </div>
            <span style="font-size: 12.5px; color: #8E2226; line-height: 2; text-wrap: pretty;">idRejectedNote</span>
            <button onClick="idUnreject" style="align-self: flex-start; height: 40px; padding: 0 15px; border: 1.5px solid #F0C9C9; border-radius: 11px; background: #fff; color: #8E2226; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit;">بازگردانی از حالت رد</button>
          </div>
        
        
          <div style="background: #FFF6F2; border: 1.5px solid #F7CDBB; border-radius: 16px; padding: 14px 17px; display: flex; gap: 11px; flex-wrap: wrap; align-items: center;">
            <span style="font-size: 16px; color: #D8420F;">✎</span>
            <span style="font-size: 12.5px; color: #8A3A1C; line-height: 2; min-width: 0; flex: 1 1 240px;">حالت ویرایش مدیر فعال است — هر تغییری در لاگ فعالیت‌ها با نام شما ثبت می‌شود و به کاربر اطلاع داده نمی‌شود.</span>
          </div>
        

        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
          <div class="sc-for" list="idTabs" as="t" hint-placeholder-count="5" data-sc="for">
            <button onClick="t.onClick" style="">t.label</button>
          </div>
        </div>

        
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,320px),1fr)); gap: 16px; align-items: start;">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 13px;">
              <span style="font-size: 14px; font-weight: 800;">اطلاعات ثبت‌شده توسط کاربر</span>
              
                <div style="display: flex; flex-direction: column; gap: 11px;">
                  <label style="display: flex; flex-direction: column; gap: 6px;">
                    <span style="font-size: 12px; font-weight: 700; color: #4E555E;">نام و نام خانوادگی</span>
                    <input type="text" value="idName" onChange="onIdName" style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 13px; font-size: 13.5px; font-family: inherit;" />
                  </label>
                  <label style="display: flex; flex-direction: column; gap: 6px;">
                    <span style="font-size: 12px; font-weight: 700; color: #4E555E;">نوع کمک</span>
                    <input type="text" value="idType" onChange="onIdType" style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 13px; font-size: 13.5px; font-family: inherit;" />
                  </label>
                  <label style="display: flex; flex-direction: column; gap: 6px;">
                    <span style="font-size: 12px; font-weight: 700; color: #4E555E;">شهر</span>
                    <input type="text" value="idCity" onChange="onIdCity" style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 13px; font-size: 13.5px; font-family: inherit;" />
                  </label>
                  <label style="display: flex; flex-direction: column; gap: 6px;">
                    <span style="font-size: 12px; font-weight: 700; color: #4E555E;">مبلغ درخواستی</span>
                    <input type="text" value="idAmount" onChange="onIdAmount" style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 13px; font-size: 13.5px; font-family: inherit;" />
                  </label>
                  <label style="display: flex; flex-direction: column; gap: 6px;">
                    <span style="font-size: 12px; font-weight: 700; color: #4E555E;">شرح درخواست</span>
                    <textarea rows="4" value="idSummary" onChange="onIdSummary" style="border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 11px 13px; font-size: 13px; line-height: 2.1; resize: vertical; font-family: inherit;"></textarea>
                  </label>
                </div>
              
              
                <div style="display: flex; flex-direction: column; gap: 11px;">
                  <div style="display: flex; gap: 10px; align-items: center; padding: 11px 13px; background: #FAFAFB; border: 1px solid #EFF0F2; border-radius: 12px;">
                    <span style="font-size: 12px; color: #8A9099;">نوع کمک</span>
                    <span style="margin-inline-start: auto; font-size: 12.5px; font-weight: 800;">idType</span>
                  </div>
                  <div style="display: flex; gap: 10px; align-items: center; padding: 11px 13px; background: #FAFAFB; border: 1px solid #EFF0F2; border-radius: 12px;">
                    <span style="font-size: 12px; color: #8A9099;">شهر</span>
                    <span style="margin-inline-start: auto; font-size: 12.5px; font-weight: 800;">idCity</span>
                  </div>
                  <div style="display: flex; gap: 10px; align-items: center; padding: 11px 13px; background: #FAFAFB; border: 1px solid #EFF0F2; border-radius: 12px;">
                    <span style="font-size: 12px; color: #8A9099;">مبلغ درخواستی</span>
                    <span style="margin-inline-start: auto; font-size: 12.5px; font-weight: 800;">idAmount</span>
                  </div>
                  <span style="font-size: 13px; color: #4B5158; line-height: 2.1; text-wrap: pretty;">idSummary</span>
                </div>
              
            </div>

            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 12px;">
              <span style="font-size: 14px; font-weight: 800;">اطلاعات خانوار</span>
              <div class="sc-for" list="idFacts" as="f" hint-placeholder-count="5" data-sc="for">
                <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                  <span style="font-size: 12px; color: #8A9099; min-width: 0; flex: 1 1 100px;">f.label</span>
                  
                    <input type="text" value="f.value" onChange="f.onChange" style="flex: 1 1 130px; height: 42px; border: 1.5px solid #E7E9EC; border-radius: 11px; padding: 0 12px; font-size: 12.5px; font-weight: 700; font-family: inherit;" />
                  
                  
                    <span style="font-size: 12.5px; font-weight: 800;">f.value</span>
                  
                </div>
              </div>
            </div>
          </div>
        

        
          <div style="display: flex; flex-direction: column; gap: 16px;">
            <div class="sc-for" list="idVisits" as="v" hint-placeholder-count="1" data-sc="for">
              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
                <div style="padding: 16px 18px; border-bottom: 1px solid #F0F1F3; display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
                  <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0; flex: 1 1 200px;">
                    <span style="font-size: 14.5px; font-weight: 800;">گزارش بازدید میدانی</span>
                    <span style="font-size: 11.5px; color: #9AA0A8;">v.by — v.role — v.when</span>
                  </div>
                  <span style="">v.verdict</span>
                </div>
                <div style="padding: 18px; display: flex; flex-direction: column; gap: 14px;">
                  <span style="font-size: 12.5px; color: #8A9099;">نشانی بازدید: v.place</span>
                  <span style="font-size: 13px; color: #3A4048; line-height: 2.2; text-wrap: pretty;">v.body</span>
                  <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,150px),1fr)); gap: 10px;">
                    <div class="sc-for" list="v.photos" as="p" hint-placeholder-count="4" data-sc="for">
                      <div style="display: flex; flex-direction: column; gap: 6px;">
                        <image-slot id="p.slotId" shape="rounded" radius="12" placeholder="p.label" style="width: 100%; height: 120px;"></image-slot>
                        <span style="font-size: 11px; color: #9AA0A8;">p.label</span>
                      </div>
                    </div>
                  </div>
                  <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,180px),1fr)); gap: 10px; border-top: 1px solid #F2F3F5; padding-top: 14px;">
                    <div style="display: flex; flex-direction: column; gap: 5px; padding: 13px 15px; background: #F7FBF9; border: 1px solid #DFF0E7; border-radius: 14px;">
                      <span style="font-size: 11.5px; color: #12805A;">مبلغ پیشنهادی کارشناس</span>
                      <span style="font-size: 17px; font-weight: 800; color: #12805A;">v.amountSug</span>
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 5px; padding: 13px 15px; background: #FFF6F2; border: 1px solid #F7CDBB; border-radius: 14px;">
                      <span style="font-size: 11.5px; color: #8A3A1C;">اولویت پیشنهادی</span>
                      <span style="font-size: 17px; font-weight: 800; color: #D8420F;">v.prioritySug</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            
              <div style="background: #FEF5F5; border: 1.5px solid #F5C9C9; border-radius: 18px; padding: 22px; display: flex; flex-direction: column; gap: 8px; align-items: center; text-align: center;">
                <span style="font-size: 14px; font-weight: 800; color: #C43034;">هنوز گزارش بازدیدی ثبت نشده است</span>
                <span style="font-size: 12.5px; color: #8C3236; line-height: 2;">تأیید نهایی این درخواست تا ثبت گزارش بازدید امکان‌پذیر نیست.</span>
              </div>
            

            
              <div style="background: #fff; border: 2px solid #F4511E; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 13px;">
                <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
                  <span style="font-size: 14.5px; font-weight: 800;">ثبت گزارش بازدید جدید</span>
                  <div onClick="idCloseVisitForm" style="margin-inline-start: auto; flex: 0 0 32px; width: 32px; height: 32px; border: 1px solid #EDEEF1; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #6B7280; cursor: pointer;">✕</div>
                </div>
                <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,190px),1fr)); gap: 11px;">
                  <label style="display: flex; flex-direction: column; gap: 6px;">
                    <span style="font-size: 12px; font-weight: 700; color: #4E555E;">کارشناس بازدیدکننده</span>
                    <input type="text" value="vfBy" onChange="onVfBy" style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 13px; font-size: 13px; font-family: inherit;" />
                  </label>
                  <label style="display: flex; flex-direction: column; gap: 6px;">
                    <span style="font-size: 12px; font-weight: 700; color: #4E555E;">تاریخ و ساعت بازدید</span>
                    <input type="text" value="vfWhen" onChange="onVfWhen" placeholder="مثلاً ۲ شهریور ۱۴۰۵ — ۱۶:۳۰" style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 13px; font-size: 13px; font-family: inherit;" />
                  </label>
                  <label style="display: flex; flex-direction: column; gap: 6px;">
                    <span style="font-size: 12px; font-weight: 700; color: #4E555E;">نشانی محل بازدید</span>
                    <input type="text" value="vfPlace" onChange="onVfPlace" placeholder="شهر، محله، کوچه" style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 13px; font-size: 13px; font-family: inherit;" />
                  </label>
                  <label style="display: flex; flex-direction: column; gap: 6px;">
                    <span style="font-size: 12px; font-weight: 700; color: #4E555E;">مبلغ پیشنهادی کارشناس</span>
                    <input type="text" value="vfAmount" onChange="onVfAmount" placeholder="مثلاً ۷۰٫۰۰۰٫۰۰۰" style="height: 46px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 13px; font-size: 13px; font-family: inherit;" />
                  </label>
                </div>
                <label style="display: flex; flex-direction: column; gap: 6px;">
                  <span style="font-size: 12px; font-weight: 700; color: #4E555E;">شرح کامل بازدید</span>
                  <textarea rows="5" value="vfBody" onChange="onVfBody" placeholder="وضعیت مسکن، اعضای حاضر، صحت اظهارات، تأیید همسایگان یا نهاد محلی، برآورد کارشناسی…" style="border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 11px 13px; font-size: 13px; line-height: 2.1; resize: vertical; font-family: inherit;"></textarea>
                </label>
                <div style="display: flex; flex-direction: column; gap: 8px;">
                  <span style="font-size: 12px; font-weight: 700; color: #4E555E;">عکس‌های بازدید</span>
                  <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,140px),1fr)); gap: 10px;">
                    <div class="sc-for" list="vfPhotoSlots" as="p" hint-placeholder-count="4" data-sc="for">
                      <image-slot id="p.slotId" shape="rounded" radius="12" placeholder="p.label" style="width: 100%; height: 110px;"></image-slot>
                    </div>
                  </div>
                </div>
                <div style="display: flex; flex-direction: column; gap: 8px;">
                  <span style="font-size: 12px; font-weight: 700; color: #4E555E;">نتیجه بازدید</span>
                  <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                    <div class="sc-for" list="vfVerdicts" as="v" hint-placeholder-count="4" data-sc="for">
                      <button onClick="v.onClick" style="">v.label</button>
                    </div>
                  </div>
                </div>
                <div style="display: flex; flex-direction: column; gap: 8px;">
                  <span style="font-size: 12px; font-weight: 700; color: #4E555E;">اولویت پیشنهادی انتشار</span>
                  <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                    <div class="sc-for" list="vfPriorities" as="p" hint-placeholder-count="3" data-sc="for">
                      <button onClick="p.onClick" style="">p.label</button>
                    </div>
                  </div>
                </div>
                <button onClick="vfSave" style="">vfSaveLabel</button>
              </div>
            

            <button onClick="idOpenVisitForm" style="align-self: flex-start; height: 48px; padding: 0 18px; border: 1.5px dashed #E3E6EA; border-radius: 13px; background: #fff; color: #23262B; font-size: 13px; font-weight: 800; cursor: pointer; font-family: inherit;">+ ثبت گزارش بازدید</button>
          </div>
        

        
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
            <div style="padding: 15px 18px; border-bottom: 1px solid #F0F1F3; display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
              <span style="font-size: 14px; font-weight: 800;">مدارک بارگذاری‌شده</span>
              <button onClick="idAskDocs" style="margin-inline-start: auto; height: 40px; padding: 0 14px; border: 1.5px solid #F0D5C8; border-radius: 12px; background: #FFF6F2; color: #8A3A1C; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">درخواست مدرک جدید از کاربر</button>
            </div>
            <div class="sc-for" list="idDocs" as="d" hint-placeholder-count="3" data-sc="for">
              <div style="padding: 13px 18px; border-bottom: 1px solid #F4F5F7; display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
                <span style="">d.mark</span>
                <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0; flex: 1 1 180px;">
                  <span style="font-size: 13px; font-weight: 700;">d.title</span>
                  <span style="font-size: 11.5px; color: #9AA0A8;">d.meta</span>
                </div>
                <span style="">d.status</span>
                <span style="font-size: 12px; font-weight: 700; color: #F4511E; cursor: pointer; white-space: nowrap;">مشاهده</span>
              </div>
            </div>
          </div>
        

        
          <div style="display: flex; flex-direction: column; gap: 14px;">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px; display: flex; flex-direction: column; gap: 12px;">
              <span style="font-size: 14px; font-weight: 800;">ثبت پیام برای مدیران یا کاربر</span>
              <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                <div class="sc-for" list="idNoteKinds" as="k" hint-placeholder-count="2" data-sc="for">
                  <button onClick="k.onClick" style="">k.label</button>
                </div>
              </div>
              <textarea rows="3" value="idNoteValue" onChange="onIdNote" placeholder="متن پیام… (یادداشت داخلی فقط برای مدیران و کارشناسان دیده می‌شود)" style="border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 12px 14px; font-size: 13.5px; line-height: 2.1; resize: vertical; font-family: inherit;"></textarea>
              <button onClick="idSaveNote" style="">idSaveNoteLabel</button>
            </div>
            <div class="sc-for" list="idNotes" as="n" hint-placeholder-count="2" data-sc="for">
              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 16px; padding: 15px 17px; display: flex; flex-direction: column; gap: 8px;">
                <div style="display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
                  <span style="font-size: 13px; font-weight: 800;">n.who</span>
                  <span style="">n.kindLabel</span>
                  <span style="font-size: 11.5px; color: #9AA0A8; margin-inline-start: auto;">n.when</span>
                </div>
                <span style="font-size: 13px; color: #4B5158; line-height: 2.1; text-wrap: pretty;">n.text</span>
              </div>
            </div>
          </div>
        

        
          <div style="display: flex; flex-direction: column; gap: 12px;">
            <div class="sc-for" list="idTickets" as="t" hint-placeholder-count="1" data-sc="for">
              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 16px; padding: 16px 18px; display: flex; flex-direction: column; gap: 9px;">
                <div style="display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
                  <span style="font-size: 11.5px; font-weight: 800; color: #8A9099;">t.code</span>
                  <span style="font-size: 13.5px; font-weight: 800; min-width: 0; flex: 1 1 180px;">t.subject</span>
                  <span style="">t.state</span>
                  <span style="font-size: 11.5px; color: #9AA0A8;">t.when</span>
                </div>
                <span style="font-size: 12.5px; color: #5A6169; line-height: 2.1;">t.last</span>
                <button style="align-self: flex-start; height: 40px; padding: 0 14px; border: 1.5px solid #E3E6EA; border-radius: 12px; background: #fff; color: #23262B; font-size: 12px; font-weight: 800; cursor: pointer; font-family: inherit;">مشاهده و پاسخ در کارتابل تیکت‌ها</button>
              </div>
            </div>
            
              <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 30px; text-align: center; font-size: 13px; color: #9AA0A8;">این کاربر برای این درخواست تیکتی ثبت نکرده است.</div>
            
          </div>
        
      </div>
    </main>
  </div>

  
    <div style="position: fixed; inset: 0; z-index: 93; display: flex; align-items: center; justify-content: center; padding: 20px;">
      <div onClick="idPubClose" style="position: absolute; inset: 0; background: rgba(15,17,20,.64);"></div>
      <div style="position: relative; width: min(660px,100%); max-height: 100%; overflow-y: auto; background: #fff; border-radius: 22px;">
        <div style="padding: 18px 22px; border-bottom: 1px solid #EFF0F2; display: flex; align-items: center; gap: 12px; position: sticky; top: 0; background: #fff; z-index: 2;">
          <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
            <span style="font-size: 11.5px; font-weight: 800; color: #D8420F;">idCode — idName</span>
            <span style="font-size: 17px; font-weight: 800; letter-spacing: -.4px;">تنظیمات انتشار پرونده</span>
          </div>
          <div onClick="idPubClose" style="margin-inline-start: auto; flex: 0 0 34px; width: 34px; height: 34px; border: 1px solid #EDEEF1; border-radius: 11px; display: flex; align-items: center; justify-content: center; color: #6B7280; cursor: pointer;">✕</div>
        </div>
        <div style="padding: 20px 22px 26px; display: flex; flex-direction: column; gap: 16px;">
          <div style="display: flex; flex-direction: column; gap: 9px;">
            <span style="font-size: 13px; font-weight: 800; color: #4B5158;">۱ — اولویت انتشار</span>
            <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,180px),1fr)); gap: 9px;">
              <div class="sc-for" list="pubPriorities" as="p" hint-placeholder-count="3" data-sc="for">
                <div onClick="p.onClick" style="">
                  <span style="font-size: 13px; font-weight: 800;">p.label</span>
                  <span style="font-size: 11.5px; color: #8A9099; line-height: 1.8;">p.note</span>
                </div>
              </div>
            </div>
          </div>

          <div style="display: flex; flex-direction: column; gap: 9px; border-top: 1px solid #F2F3F5; padding-top: 14px;">
            <span style="font-size: 13px; font-weight: 800; color: #4B5158;">۲ — زمان انتشار</span>
            <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,180px),1fr)); gap: 9px;">
              <div class="sc-for" list="pubWhens" as="w" hint-placeholder-count="4" data-sc="for">
                <div onClick="w.onClick" style="">
                  <span style="font-size: 13px; font-weight: 800;">w.label</span>
                  <span style="font-size: 11.5px; color: #8A9099; line-height: 1.8;">w.note</span>
                </div>
              </div>
            </div>
            
              <input type="text" value="pubCustomValue" onChange="onPubCustom" placeholder="مثلاً ۵ شهریور ۱۴۰۵ — ۱۴:۰۰" style="height: 48px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13px; font-family: inherit;" />
            
          </div>

          <div style="display: flex; flex-direction: column; gap: 9px; border-top: 1px solid #F2F3F5; padding-top: 14px;">
            <span style="font-size: 13px; font-weight: 800; color: #4B5158;">۳ — جایگاه در صف نمایش</span>
            <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,200px),1fr)); gap: 9px;">
              <div class="sc-for" list="pubSlots" as="s" hint-placeholder-count="4" data-sc="for">
                <div onClick="s.onClick" style="">
                  <span style="font-size: 13px; font-weight: 800;">s.label</span>
                  <span style="font-size: 11.5px; color: #8A9099; line-height: 1.8;">s.note</span>
                </div>
              </div>
            </div>
          </div>

          <div style="display: flex; flex-direction: column; gap: 9px; border-top: 1px solid #F2F3F5; padding-top: 14px;">
            <span style="font-size: 13px; font-weight: 800; color: #4B5158;">۴ — جایگاه دقیق در صف فعلی</span>
            <span style="font-size: 12px; color: #12805A; font-weight: 700; line-height: 2;">pubQueueNote</span>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <div class="sc-for" list="pubQueueRows" as="q" hint-placeholder-count="5" data-sc="for">
                <div style="">
                  <span style="">q.pos</span>
                  <div style="display: flex; flex-direction: column; gap: 2px; min-width: 0;">
                    <span style="">q.name q.tagLabel</span>
                    <span style="font-size: 11px; color: #9AA0A8;">q.code — q.type</span>
                  </div>
                  <span style="">q.prLabel</span>
                </div>
              </div>
            </div>
          </div>

          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,190px),1fr)); gap: 11px; border-top: 1px solid #F2F3F5; padding-top: 14px;">
            <label style="display: flex; flex-direction: column; gap: 6px;">
              <span style="font-size: 12px; font-weight: 700; color: #4E555E;">مبلغ نهایی پرونده</span>
              <input type="text" value="pubAmountValue" onChange="onPubAmount" style="height: 48px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 13px; font-size: 13.5px; font-weight: 700; font-family: inherit;" />
            </label>
            <label style="display: flex; flex-direction: column; gap: 6px;">
              <span style="font-size: 12px; font-weight: 700; color: #4E555E;">مهلت تأمین مبلغ</span>
              <input type="text" value="pubDeadlineValue" onChange="onPubDeadline" placeholder="مثلاً ۳۰ شهریور ۱۴۰۵" style="height: 48px; border: 1.5px solid #E7E9EC; border-radius: 12px; padding: 0 13px; font-size: 13.5px; font-family: inherit;" />
            </label>
          </div>

          <div onClick="pubToggleNotify" style="">
            <span style="">✓</span>
            <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
              <span style="font-size: 13px; font-weight: 800;">اطلاع‌رسانی به خیرین مرتبط پس از انتشار</span>
              <span style="font-size: 11.5px; color: #8A9099; line-height: 1.8;">پیامک و اعلان پنل برای خیرین همان دسته‌بندی</span>
            </div>
          </div>

          <div style="background: #15181D; border-radius: 16px; padding: 16px; display: flex; flex-direction: column; gap: 9px;">
            <span style="font-size: 12px; font-weight: 800; color: rgba(255,255,255,.5);">خلاصه انتشار</span>
            <div class="sc-for" list="pubSummary" as="s" hint-placeholder-count="6" data-sc="for">
              <div style="display: flex; gap: 10px; align-items: center;">
                <span style="font-size: 12px; color: rgba(255,255,255,.55);">s.label</span>
                <span style="margin-inline-start: auto; font-size: 12.5px; font-weight: 800; color: #fff; text-align: left;">s.value</span>
              </div>
            </div>
          </div>

          <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <button onClick="pubConfirm" style="flex: 1 1 200px; height: 54px; border: 0; border-radius: 14px; background: #12805A; color: #fff; font-size: 15px; font-weight: 800; cursor: pointer; font-family: inherit;">pubConfirmLabel</button>
            <button onClick="idPubClose" style="height: 54px; padding: 0 18px; border: 1.5px solid #E3E6EA; border-radius: 14px; background: #fff; color: #5A6169; font-size: 13.5px; font-weight: 700; cursor: pointer; font-family: inherit;">انصراف</button>
          </div>
        </div>
      </div>
    </div>
</div>