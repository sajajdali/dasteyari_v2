<div class="dy-design-root">
<div style="display: grid; grid-template-columns: 262px 1fr; min-height: 100vh;">

    @include('design.admin.sidebar')

    <main style="display: flex; flex-direction: column; min-width: 0;">
      <header style="min-height: 74px; background: #fff; border-bottom: 1px solid #EAECEF; display: flex; align-items: center; flex-wrap: wrap; gap: 18px; padding: 12px 26px; position: sticky; top: 0; z-index: 5;">
        <div style="display: flex; flex-direction: column; gap: 2px;">
          <div style="font-size: 17px; font-weight: 800; letter-spacing: -.3px;">داشبورد</div>
          <div style="font-size: 12px; color: #9AA0A8;">پنجشنبه ۲۲ مرداد ۱۴۰۵</div>
        </div>
        <div style="flex: 1; max-width: 380px; margin-inline-start: 16px; display: flex; align-items: center; gap: 9px; height: 42px; background: #F5F6F8; border: 1px solid #EDEEF1; border-radius: 12px; padding: 0 13px;">
          <span style="color: #A9AEB6; font-size: 14px;">⌕</span>
          <input type="text" placeholder="جست‌وجوی نیازمند، خیر، کد پرونده..." style="border: 0; background: transparent; flex: 1; font-size: 13.5px;" />
        </div>
        <div style="margin-inline-start: auto; display: flex; align-items: center; flex-wrap: wrap; gap: 12px;">
          <button onClick="goNew" style="height: 42px; padding: 0 16px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13.5px; font-weight: 700; cursor: pointer;" style-hover="background:#DE4514">+ ثبت نیازمند جدید</button>
          
            <div onClick="closeOverlays" style="position: fixed; inset: 0; z-index: 30;"></div>
          
          <div style="position: relative; z-index: 41;">
            <div onClick="toggleNotif" style="position: relative; width: 42px; height: 42px; border-radius: 12px; border: 1px solid #EDEEF1; display: flex; align-items: center; justify-content: center; color: #5A6169; cursor: pointer;" style-hover="background:#F5F6F8">
              🔔
              <span style="position: absolute; top: -6px; left: -6px; min-width: 19px; height: 19px; padding: 0 5px; border-radius: 20px; background: #E5484D; border: 2px solid #fff; color: #fff; font-size: 10.5px; font-weight: 800; display: flex; align-items: center; justify-content: center;">notifCount</span>
            </div>
            
              <div style="position: absolute; top: 54px; left: 0; z-index: 40; width: min(400px,88vw); background: #fff; border: 1px solid #E3E6EA; border-radius: 18px; box-shadow: 0 26px 55px -24px rgba(20,22,26,.4); overflow: hidden;">
                <div style="padding: 15px 16px; border-bottom: 1px solid #F0F1F3; display: flex; align-items: center; gap: 10px;">
                  <span style="font-size: 14.5px; font-weight: 800;">اعلان‌ها</span>
                  <span style="font-size: 11.5px; background: #FDECEC; color: #C43034; padding: 3px 9px; border-radius: 20px; font-weight: 700;">notifCount خوانده‌نشده</span>
                  <span onClick="closeNotif" style="margin-inline-start: auto; font-size: 12px; color: #F4511E; font-weight: 700; cursor: pointer;">خواندن همه</span>
                </div>
                <div style="max-height: 420px; overflow-y: auto;">
                  <div class="sc-for" list="notifs" as="n" hint-placeholder-count="6" data-sc="for">
                    <div onClick="n.onClick" style="">
                      <div style="">n.icon</div>
                      <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
                        <span style="font-size: 13px; font-weight: 700; line-height: 1.6;">n.title</span>
                        <span style="font-size: 11.5px; color: #787F88; line-height: 1.8;">n.text</span>
                        <span style="font-size: 11px; color: #B6BBC2;">n.when</span>
                      </div>
                      <span style=""></span>
                    </div>
                  </div>
                </div>
                <div onClick="goNotifs" style="padding: 13px 16px; text-align: center; font-size: 12.5px; color: #F4511E; font-weight: 700; cursor: pointer;">همه اعلان‌ها ←</div>
              </div>
            
          </div>
          <div style="position: relative; z-index: 41; padding-inline-start: 12px; border-inline-start: 1px solid #EDEEF1;">
            <div onClick="toggleUserMenu" style="display: flex; align-items: center; gap: 10px; padding: 5px 8px; border-radius: 12px; cursor: pointer; transition: background .12s;" style-hover="background:#F5F6F8">
              <div style="width: 38px; height: 38px; border-radius: 50%; background: #FEF1EC; color: #D8420F; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 800;">ز ر</div>
              <div style="display: flex; flex-direction: column; gap: 2px;">
                <div style="font-size: 13.5px; font-weight: 700;">زهرا رستمی</div>
                <div style="font-size: 11.5px; color: #9AA0A8;">مدیر کل</div>
              </div>
              <span style="font-size: 10px; color: #9AA0A8; margin-inline-start: 4px;">▼</span>
            </div>
            
              <div style="position: absolute; top: 56px; left: 0; z-index: 40; width: 270px; background: #fff; border: 1px solid #E3E6EA; border-radius: 18px; box-shadow: 0 26px 55px -24px rgba(20,22,26,.4); overflow: hidden; padding: 6px 0;">
                <div style="padding: 14px 16px; border-bottom: 1px solid #F0F1F3; display: flex; flex-direction: column; gap: 3px;">
                  <span style="font-size: 13.5px; font-weight: 800;">زهرا رستمی</span>
                  <span style="font-size: 11.5px; color: #9AA0A8;">z.rostami@dastyari.org — دسترسی کامل</span>
                </div>
                <div class="sc-for" list="userMenuItems" as="i" hint-placeholder-count="5" data-sc="for">
                  <div onClick="i.onClick" style="" style-hover="background:#F5F6F8">
                    <div style="">i.icon</div>
                    <div style="display: flex; flex-direction: column; gap: 2px; min-width: 0;">
                      <span style="font-size: 13px; font-weight: 700;">i.label</span>
                      <span style="font-size: 11px; color: #9AA0A8;">i.note</span>
                    </div>
                  </div>
                </div>
                <div onClick="goLogin" style="display: flex; align-items: center; gap: 11px; padding: 11px 14px; margin-top: 6px; border-top: 1px solid #F0F1F3; color: #C43034; cursor: pointer;" style-hover="background:#FDECEC">
                  <div style="flex: 0 0 34px; width: 34px; height: 34px; border-radius: 11px; background: #FDECEC; color: #C43034; display: flex; align-items: center; justify-content: center; font-size: 14px;">⏻</div>
                  <span style="font-size: 13px; font-weight: 700;">خروج از حساب</span>
                </div>
              </div>
            
          </div>
        </div>
      </header>

      <div data-dash-scroll style="padding: 24px 26px 40px; display: flex; flex-direction: column; gap: 20px;">

        <div style="position: sticky; top: 76px; z-index: 4; margin: -8px -6px 0; padding: 8px 6px; background: linear-gradient(#F7F8FA 72%,rgba(247,248,250,0)); display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
          <div class="sc-for" list="dashJump" as="j" hint-placeholder-count="2" data-sc="for">
            <button onClick="j.onClick" style="">j.label</button>
          </div>
        </div>

        <div id="dash-work" style="background: #fff; border: 1px solid #EAECEF; border-radius: 20px; overflow: hidden;">
          <div style="padding: 17px 20px; border-bottom: 1px solid #F0F1F3; display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
            <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
              <span style="font-size: 16px; font-weight: 800; letter-spacing: -.3px;">میز کار من</span>
              <span style="font-size: 12px; color: #9AA0A8;">deskOwner — deskSummary</span>
            </div>
            <div style="margin-inline-start: auto; display: flex; gap: 8px; flex-wrap: wrap;">
              <div class="sc-for" list="deskTabs" as="t" hint-placeholder-count="5" data-sc="for">
                <button onClick="t.onClick" style="">
                  t.label
                  
                    <span style="">t.count</span>
                  
                </button>
              </div>
            </div>
          </div>

          
            <div style="padding: 18px 20px; display: flex; flex-direction: column; gap: 10px;">
              <div class="sc-for" list="deskTodo" as="t" hint-placeholder-count="6" data-sc="for">
                <div style="">
                  <div style="">t.icon</div>
                  <div style="display: flex; flex-direction: column; gap: 5px; min-width: 0; flex: 1 1 260px;">
                    <span style="">t.label</span>
                    <span style="font-size: 11.5px; color: #8A9099; line-height: 1.9;">t.note</span>
                  </div>
                  <button onClick="t.go" style="height: 38px; padding: 0 13px; border: 1.5px solid #E3E6EA; border-radius: 11px; background: #fff; color: #23262B; font-size: 12px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">t.goLabel</button>
                  <div onClick="t.onToggle" style="">t.checkIcon</div>
                </div>
              </div>
            </div>
          

          
            <div style="padding: 18px 20px; display: flex; flex-direction: column; gap: 11px;">
              <span style="font-size: 12.5px; font-weight: 700; color: #8A9099;">deskRefsCount</span>
              <div class="sc-for" list="deskRefsOpen" as="r" hint-placeholder-count="3" data-sc="for">
                <div style="background: #F5F4FF; border: 1.5px solid #D5D2F5; border-radius: 15px; padding: 15px 17px; display: flex; flex-direction: column; gap: 10px;">
                  <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
                    <span style="font-size: 11px; font-weight: 800; background: #fff; border: 1px solid #D5D2F5; color: #4B45A8; padding: 4px 9px; border-radius: 8px;">r.kind</span>
                    <span style="font-size: 14px; font-weight: 800; min-width: 0;">r.target</span>
                    <span style="">r.prLabel</span>
                  </div>
                  <span style="font-size: 12px; font-weight: 700; color: #4B45A8; line-height: 1.9;">⇉ r.line</span>
                  <span style="font-size: 12.5px; color: #4B5158; line-height: 2.1; text-wrap: pretty;">r.note</span>
                  <button onClick="r.onDone" style="align-self: flex-start; height: 40px; padding: 0 15px; border: 0; border-radius: 12px; background: #4B45A8; color: #fff; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit;">✓ انجام شد و بستن ارجاع</button>
                </div>
              </div>
              
                <span style="font-size: 13px; color: #9AA0A8; line-height: 2;">ارجاع بازی برای شما نیست — همه کارهای ارجاع‌شده بسته شده‌اند.</span>
              
              
                <div style="border-top: 1px solid #F2F3F5; padding-top: 12px; display: flex; flex-direction: column; gap: 7px;">
                  <span style="font-size: 12.5px; font-weight: 800; color: #5A6169;">ارجاع‌های بسته‌شده</span>
                  <div class="sc-for" list="deskRefsDone" as="d" hint-placeholder-count="1" data-sc="for">
                    <span style="font-size: 12px; color: #9AA0A8; line-height: 2;">✓ d.target — از d.from — d.when</span>
                  </div>
                </div>
              
            </div>
          

          
            <div style="padding: 18px 20px; display: flex; flex-direction: column; gap: 10px;">
              <div class="sc-for" list="deskMsgs" as="m" hint-placeholder-count="2" data-sc="for">
                <div style="background: #FBFBFC; border: 1px solid #EFF0F2; border-radius: 14px; padding: 14px 16px; display: flex; flex-direction: column; gap: 7px;">
                  <div style="display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
                    <span style="font-size: 12.5px; font-weight: 800;">m.from</span>
                    <span style="font-size: 11px; font-weight: 800; background: #F1F2F4; color: #7A828B; padding: 4px 9px; border-radius: 8px;">پیام مدیریت</span>
                    <span style="font-size: 11.5px; color: #9AA0A8; margin-inline-start: auto;">m.when</span>
                  </div>
                  <span style="font-size: 12.5px; color: #4B5158; line-height: 2.1; text-wrap: pretty;">m.text</span>
                </div>
              </div>
            </div>
          

        
          <div style="background: #FFFBF6; border-top: 1.5px solid #F3D9BD;">
            <div style="padding: 17px 20px; display: flex; gap: 13px; flex-wrap: wrap; align-items: flex-start;">
              <div style="flex: 0 0 44px; width: 44px; height: 44px; border-radius: 14px; background: #FEF3E7; color: #8A4B08; display: flex; align-items: center; justify-content: center; font-size: 19px;">⇄</div>
              <div style="display: flex; flex-direction: column; gap: 5px; min-width: 0; flex: 1 1 300px;">
                <span style="font-size: 16px; font-weight: 800; letter-spacing: -.3px; color: #7A4207;">تعیین تکلیف و جایگزینی خیر</span>
                <span style="font-size: 12px; color: #8A6440; line-height: 2; text-wrap: pretty;">raNote</span>
              </div>
              <span style="font-size: 11.5px; font-weight: 800; background: #fff; border: 1px solid #F3D9BD; color: #7A4207; padding: 6px 12px; border-radius: 20px; white-space: nowrap;">raCount</span>
            </div>

            <div class="sc-for" list="raItems" as="r" hint-placeholder-count="3" data-sc="for">
              <div style="">
                <div style="display: flex; flex-direction: column; gap: 9px; min-width: 0; flex: 1 1 320px;">
                  <div style="display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
                    <span style="font-size: 15px; font-weight: 800;">r.name</span>
                    <span style="font-size: 11.5px; color: #9AA0A8; direction: ltr;">r.code</span>
                    <span style="">r.prLabel</span>
                    <span style="">
                      <span style="width: 18px; height: 18px; border-radius: 50%; background: rgba(0,0,0,.08); display: flex; align-items: center; justify-content: center; font-size: 10px;">r.stageNum</span>
                      r.stageLabel
                    </span>
                  </div>
                  <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                    <span style="font-size: 11.5px; font-weight: 700; background: #fff; border: 1px solid #EFF0F2; color: #5A6169; padding: 5px 10px; border-radius: 9px;">r.type</span>
                    <span style="font-size: 11.5px; font-weight: 700; background: #fff; border: 1px solid #EFF0F2; color: #5A6169; padding: 5px 10px; border-radius: 9px;">r.amount</span>
                    <span style="font-size: 11.5px; font-weight: 700; background: #fff; border: 1px solid #EFF0F2; color: #5A6169; padding: 5px 10px; border-radius: 9px;">r.city</span>
                  </div>
                  <div style="display: flex; flex-direction: column; gap: 5px; background: #fff; border: 1px solid #F0E4D6; border-radius: 13px; padding: 12px 13px;">
                    <span style="font-size: 12px; font-weight: 700; color: #8E2226; line-height: 1.9;">r.prevLine</span>
                    <span style="font-size: 12px; color: #6B7280; line-height: 1.9;">r.endLine</span>
                    <span style="font-size: 11.5px; color: #9AA0A8; line-height: 1.9;">r.auditLine</span>
                    <span style="font-size: 11.5px; color: #5A6169; line-height: 1.9;">r.paidSoFar — r.urgency</span>
                  </div>
                  
                    <span style="font-size: 12px; font-weight: 700; color: #12805A; line-height: 1.9; background: #EAF7F1; border: 1px solid #C9E9DA; border-radius: 11px; padding: 10px 12px;">r.assignedLine</span>
                  
                  
                    <span style="font-size: 12px; font-weight: 700; color: #144A9C; line-height: 1.9; background: #EAF2FE; border: 1px solid #C9DDF8; border-radius: 11px; padding: 10px 12px;">پرونده در سایت منتشر شد و در فهرست عمومی پرونده‌ها قابل مشاهده است. با ثبت اولین کمک، خیر جدید به پرونده متصل می‌شود.</span>
                  
                  
                    <div style="display: flex; flex-direction: column; gap: 6px; background: #F5F4FF; border: 1px solid #D5D2F5; border-radius: 11px; padding: 11px 13px;">
                      <span style="font-size: 12px; font-weight: 800; color: #4B45A8; line-height: 1.9;">r.followLine</span>
                      <span style="font-size: 11.5px; color: #5A5680; line-height: 1.95; text-wrap: pretty;">r.followNote</span>
                    </div>
                  
                </div>

                <div style="display: flex; flex-direction: column; gap: 8px; flex: 0 1 220px; min-width: 0;">
                  
                    <button onClick="r.onFollow" style="height: 44px; padding: 0 15px; border: 1.5px solid #D5D2F5; border-radius: 12px; background: #F5F4FF; color: #4B45A8; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">☎ پیگیری با خیر</button>
                    <button onClick="r.onPublish" style="height: 44px; padding: 0 15px; border: 1.5px solid #C9DDF8; border-radius: 12px; background: #fff; color: #144A9C; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">↗ انتشار در سایت</button>
                    <button onClick="r.onPickDonor" style="height: 44px; padding: 0 15px; border: 0; border-radius: 12px; background: #15181D; color: #fff; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">⇄ انتخاب خیر جدید</button>
                  
                  
                    <button onClick="r.onFollowOk" style="height: 44px; padding: 0 15px; border: 0; border-radius: 12px; background: #12805A; color: #fff; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">✓ خیر ادامه داد</button>
                    <button onClick="r.onFollowFailed" style="height: 44px; padding: 0 15px; border: 1.5px solid #F5C9C9; border-radius: 12px; background: #fff; color: #C43034; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">مهلت تمام شد — بازگشت به صف</button>
                    <button onClick="r.onFollow" style="height: 40px; padding: 0 14px; border: 1px solid #EDEEF1; border-radius: 12px; background: #fff; color: #5A6169; font-size: 12px; font-weight: 700; cursor: pointer; font-family: inherit; white-space: nowrap;">ثبت پیگیری جدید</button>
                  
                  
                    <button onClick="r.onPickDonor" style="height: 44px; padding: 0 15px; border: 1.5px solid #E3E6EA; border-radius: 12px; background: #fff; color: #23262B; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">⇄ انتخاب دستی خیر</button>
                  
                  
                    <button onClick="r.onPickDonor" style="height: 44px; padding: 0 15px; border: 1.5px solid #E3E6EA; border-radius: 12px; background: #fff; color: #23262B; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">تغییر خیر انتخابی</button>
                  
                  <button onClick="r.onFinish" style="height: 40px; padding: 0 14px; border: 1px solid #C9E9DA; border-radius: 12px; background: #EAF7F1; color: #12805A; font-size: 12px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">✓ بستن تعیین تکلیف</button>
                </div>
              </div>
            </div>

            
              <div style="border-top: 1.5px solid #F3D9BD; background: #fff; padding: 16px 20px; display: flex; flex-direction: column; gap: 10px;">
                <span style="font-size: 13px; font-weight: 800; color: #5A6169;">سابقه اقدامات — ثبت‌شده به نام مدیر</span>
                <div class="sc-for" list="raLog" as="l" hint-placeholder-count="2" data-sc="for">
                  <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center; background: #FBFBFC; border: 1px solid #EFF0F2; border-radius: 12px; padding: 11px 13px;">
                    <span style="font-size: 12.5px; font-weight: 800; min-width: 0;">l.needy</span>
                    <span style="font-size: 11.5px; font-weight: 700; background: #fff; border: 1px solid #EFF0F2; color: #5A6169; padding: 4px 9px; border-radius: 8px; white-space: nowrap;">l.action</span>
                    
                      <span style="font-size: 11.5px; font-weight: 700; color: #12805A; white-space: nowrap;">l.donor</span>
                    
                    <span style="font-size: 11.5px; color: #787F88; margin-inline-start: auto; white-space: nowrap;">l.who</span>
                    <span style="font-size: 11px; color: #B6BBC2; white-space: nowrap;">l.when</span>
                    
                      <span style="flex: 1 1 100%; font-size: 11.5px; color: #5A6169; line-height: 1.9;">l.reason</span>
                    
                    
                      <span style="flex: 1 1 100%; font-size: 11.5px; color: #8A9099; line-height: 1.95; text-wrap: pretty;">l.desc</span>
                    
                  </div>
                </div>
              </div>
            
          </div>
        

        
          <div style="position: fixed; inset: 0; z-index: 96; display: flex; align-items: center; justify-content: center; padding: clamp(12px,3vw,28px); background: rgba(11,13,16,.6);">
            <div style="width: min(660px,100%); max-height: calc(100vh - 48px); background: #fff; border-radius: 24px; display: flex; flex-direction: column; overflow: hidden; box-shadow: 0 40px 90px -30px rgba(0,0,0,.55);">
              <div style="padding: 18px 22px; border-bottom: 1px solid #F0F1F3; display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
                <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
                  <span style="font-size: 16.5px; font-weight: 800; letter-spacing: -.3px;">raFuTitle</span>
                  <span style="font-size: 12px; color: #9AA0A8;">raFuSub</span>
                </div>
                <span onClick="raFuClose" style="margin-inline-start: auto; width: 36px; height: 36px; border-radius: 11px; border: 1px solid #EDEEF1; display: flex; align-items: center; justify-content: center; font-size: 13px; color: #5A6169; cursor: pointer;">✕</span>
              </div>
              <div style="padding: 16px 22px 22px; display: flex; flex-direction: column; gap: 20px; overflow-y: auto;">
                <span style="font-size: 11.5px; font-weight: 700; color: #4B45A8; background: #F5F4FF; border: 1px solid #D5D2F5; border-radius: 11px; padding: 10px 12px; line-height: 1.9;">raFuAdminNote</span>

                <div style="display: flex; flex-direction: column; gap: 10px;">
                  <span style="font-size: 12.5px; font-weight: 800; color: #5A6169; border-inline-start: 3px solid #4B45A8; padding-inline-start: 9px;">۱. نتیجه تماس با خیر</span>
                  <div style="display: flex; flex-direction: column; gap: 7px;">
                    <div class="sc-for" list="raFuResults" as="r" hint-placeholder-count="4" data-sc="for">
                      <button onClick="r.onClick" style="">r.label</button>
                    </div>
                  </div>
                </div>

                <div style="display: flex; flex-direction: column; gap: 10px;">
                  <span style="font-size: 12.5px; font-weight: 800; color: #5A6169; border-inline-start: 3px solid #4B45A8; padding-inline-start: 9px;">۲. چند روز فرصت می‌دهیم؟</span>
                  <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                    <div class="sc-for" list="raFuDays" as="d" hint-placeholder-count="4" data-sc="for">
                      <button onClick="d.onClick" style="">d.label</button>
                    </div>
                  </div>
                  <span style="font-size: 11.5px; color: #8A9099; line-height: 1.95;">raFuDueNote</span>
                </div>

                <div style="display: flex; flex-direction: column; gap: 8px;">
                  <span style="font-size: 12.5px; font-weight: 800; color: #5A6169; border-inline-start: 3px solid #4B45A8; padding-inline-start: 9px;">۳. گزارش تماس</span>
                  <textarea rows="3" value="raFuNote" onChange="raFuOnNote" placeholder="مثلاً: ساعت ۱۰ تماس گرفتم، گفت حقوق مرداد با تاخیر واریز شده و تا پنجشنبه پرداخت را انجام می‌دهد." style=""></textarea>
                  <span style="font-size: 11px; color: #9AA0A8;">raFuNoteCount</span>
                </div>

                <button onClick="raFuSubmit" style="">raFuBtnLabel</button>
              </div>
            </div>
          </div>
        

        
          <div style="position: fixed; inset: 0; z-index: 95; display: flex; align-items: center; justify-content: center; padding: clamp(12px,3vw,28px); background: rgba(11,13,16,.6);">
            <div style="width: min(700px,100%); max-height: calc(100vh - 48px); background: #fff; border-radius: 24px; display: flex; flex-direction: column; overflow: hidden; box-shadow: 0 40px 90px -30px rgba(0,0,0,.55);">
              <div style="padding: 18px 22px; border-bottom: 1px solid #F0F1F3; display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
                <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
                  <span style="font-size: 16.5px; font-weight: 800; letter-spacing: -.3px;">raPubTitle</span>
                  <span style="font-size: 12px; color: #9AA0A8;">raPubSub</span>
                </div>
                <span onClick="raPubClose" style="margin-inline-start: auto; width: 36px; height: 36px; border-radius: 11px; border: 1px solid #EDEEF1; display: flex; align-items: center; justify-content: center; font-size: 13px; color: #5A6169; cursor: pointer;">✕</span>
              </div>
              <div style="padding: 16px 22px 22px; display: flex; flex-direction: column; gap: 20px; overflow-y: auto;">
                <span style="font-size: 11.5px; font-weight: 700; color: #8A4B08; background: #FEF3E7; border: 1px solid #F3D9BD; border-radius: 11px; padding: 10px 12px; line-height: 1.9;">raPubAdminNote</span>

                <div style="display: flex; flex-direction: column; gap: 10px;">
                  <span style="font-size: 12.5px; font-weight: 800; color: #5A6169; border-inline-start: 3px solid #F4511E; padding-inline-start: 9px;">۱. دلیل انتشار عمومی</span>
                  <div style="display: flex; flex-direction: column; gap: 7px;">
                    <div class="sc-for" list="raPubReasons" as="r" hint-placeholder-count="5" data-sc="for">
                      <button onClick="r.onClick" style="">r.label</button>
                    </div>
                  </div>
                </div>

                <div style="display: flex; flex-direction: column; gap: 10px;">
                  <span style="font-size: 12.5px; font-weight: 800; color: #5A6169; border-inline-start: 3px solid #F4511E; padding-inline-start: 9px;">۲. پرونده کجای صف قرار بگیرد؟</span>
                  <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,240px),1fr)); gap: 9px;">
                    <div class="sc-for" list="raPubSlots" as="s" hint-placeholder-count="4" data-sc="for">
                      <div onClick="s.onClick" style="">
                        <span style="">s.label</span>
                        <span style="">s.note</span>
                      </div>
                    </div>
                  </div>
                </div>

                <div style="display: flex; flex-direction: column; gap: 8px;">
                  <span style="font-size: 12.5px; font-weight: 800; color: #5A6169; border-inline-start: 3px solid #F4511E; padding-inline-start: 9px;">۳. توضیح مدیر برای این انتشار</span>
                  <textarea rows="3" value="raPubDesc" onChange="raPubOnDesc" placeholder="مثلاً: پس از قطع همکاری خیر پیشین و بررسی فهرست خیرین، موردی با ظرفیت کافی یافت نشد؛ پرونده برای مشارکت عمومی منتشر می‌شود." style=""></textarea>
                  <span style="font-size: 11px; color: #9AA0A8;">raPubDescCount</span>
                </div>

                <div onClick="raPubToggleConfirm" style="display: flex; gap: 11px; align-items: flex-start; background: #FBFBFC; border: 1.5px solid #EFF0F2; border-radius: 14px; padding: 14px; cursor: pointer;">
                  <div style="">raPubConfirmIcon</div>
                  <span style="font-size: 12.5px; color: #3A4048; line-height: 2; text-wrap: pretty;">تایید می‌کنم مدارک پرونده بازبینی شده، اطلاعات هویتی نیازمند در متن عمومی درج نمی‌شود و انتشار با اطلاع او انجام می‌گیرد.</span>
                </div>

                <button onClick="raPubSubmit" style="">raPubBtnLabel</button>
              </div>
            </div>
          </div>
        

        
          <div style="position: fixed; inset: 0; z-index: 90; display: flex; align-items: center; justify-content: center; padding: clamp(12px,3vw,28px); background: rgba(11,13,16,.6);">
            <div style="width: min(680px,100%); max-height: calc(100vh - 48px); background: #fff; border-radius: 24px; display: flex; flex-direction: column; overflow: hidden; box-shadow: 0 40px 90px -30px rgba(0,0,0,.55);">
              <div style="padding: 18px 22px; border-bottom: 1px solid #F0F1F3; display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
                <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
                  <span style="font-size: 16.5px; font-weight: 800; letter-spacing: -.3px;">raPickTitle</span>
                  <span style="font-size: 12px; color: #9AA0A8;">raPickSub</span>
                </div>
                <span onClick="raClosePick" style="margin-inline-start: auto; width: 36px; height: 36px; border-radius: 11px; border: 1px solid #EDEEF1; display: flex; align-items: center; justify-content: center; font-size: 13px; color: #5A6169; cursor: pointer;">✕</span>
              </div>
              <div style="padding: 14px 22px 0; display: flex; flex-direction: column; gap: 10px;">
                <span style="font-size: 11.5px; font-weight: 700; color: #8A4B08; background: #FEF3E7; border: 1px solid #F3D9BD; border-radius: 11px; padding: 10px 12px; line-height: 1.9;">raAdminNote</span>
                <div style="display: flex; align-items: center; gap: 9px; height: 46px; background: #F5F6F8; border: 1px solid #EDEEF1; border-radius: 13px; padding: 0 13px;">
                  <span style="color: #A9AEB6; font-size: 14px;">⌕</span>
                  <input type="text" value="raQuery" onChange="raOnQuery" placeholder="جست‌وجوی نام خیر یا شهر…" style="border: 0; background: transparent; flex: 1; font-size: 13.5px; font-family: inherit; min-width: 0;" />
                </div>
              </div>
              <div style="padding: 14px 22px 22px; display: flex; flex-direction: column; gap: 9px; overflow-y: auto;">
                <div class="sc-for" list="raCands" as="d" hint-placeholder-count="5" data-sc="for">
                  <div style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center; border: 1.5px solid #EFF0F2; border-radius: 15px; padding: 13px 14px;">
                    <div style="flex: 0 0 42px; width: 42px; height: 42px; border-radius: 13px; background: #FEF1EC; color: #D8420F; display: flex; align-items: center; justify-content: center; font-size: 12.5px; font-weight: 800;">d.initials</div>
                    <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0; flex: 1 1 200px;">
                      <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
                        <span style="font-size: 13.5px; font-weight: 800;">d.name</span>
                        
                          <span style="font-size: 10.5px; font-weight: 800; background: #EAF7F1; color: #12805A; padding: 3px 8px; border-radius: 20px;">d.tag</span>
                        
                      </div>
                      <span style="font-size: 11.5px; color: #787F88; line-height: 1.8;">d.city — d.capacity</span>
                      <span style="font-size: 11.5px; color: #9AA0A8; line-height: 1.8;">d.history</span>
                    </div>
                    <button onClick="d.onSelect" style="height: 42px; padding: 0 16px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">انتخاب و ثبت</button>
                  </div>
                </div>
                
                  <span style="font-size: 12.5px; color: #9AA0A8; text-align: center; padding: 20px;">خیری با این جست‌وجو پیدا نشد.</span>
                
              </div>
            </div>
          </div>
        

        
          <div style="background: #FEF5F5; border-top: 1.5px solid #F5C9C9;">
            <div style="padding: 16px 20px; border-bottom: 1px solid #F5C9C9; display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
              <span style="font-size: 19px; color: #C43034;">⛔</span>
              <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0;">
                <span style="font-size: 15.5px; font-weight: 800; color: #8E2226;">پایان همکاری — نیازمند تعیین تکلیف</span>
                <span style="font-size: 12px; color: #8C3236; line-height: 1.9;">endedNote</span>
              </div>
              <span style="font-size: 11.5px; font-weight: 800; background: #fff; border: 1px solid #F0C9C9; color: #8E2226; padding: 5px 11px; border-radius: 20px; margin-inline-start: auto; white-space: nowrap;">endedCount</span>
            </div>
            <div class="sc-for" list="endedPending" as="e" hint-placeholder-count="1" data-sc="for">
              <div style="padding: 15px 20px; border-bottom: 1px solid #F5C9C9; display: flex; gap: 13px; flex-wrap: wrap; align-items: center;">
                <div style="display: flex; flex-direction: column; gap: 6px; min-width: 0; flex: 1 1 250px;">
                  <div style="display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
                    <span style="font-size: 14.5px; font-weight: 800;">e.name</span>
                    <span style="font-size: 11px; font-weight: 800; background: #fff; border: 1px solid #F0C9C9; color: #8E2226; padding: 4px 9px; border-radius: 8px;">e.type</span>
                  </div>
                  <span style="font-size: 12px; font-weight: 700; color: #8E2226; line-height: 1.9;">e.line</span>
                  <span style="font-size: 12px; color: #8C3236; line-height: 1.9;">دلیل: e.reason</span>
                  <span style="font-size: 12px; color: #5A6169; line-height: 2; text-wrap: pretty;">e.note</span>
                </div>
                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                  <button onClick="e.onOpen" style="height: 40px; padding: 0 14px; border: 1.5px solid #E3E6EA; border-radius: 12px; background: #fff; color: #23262B; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">دیدن پرونده</button>
                  <button onClick="e.onResolve" style="height: 40px; padding: 0 14px; border: 0; border-radius: 12px; background: #12805A; color: #fff; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">✓ تعیین تکلیف شد</button>
                </div>
              </div>
            </div>
          </div>
        

        
          <div style="background: #FEF5F5; border-top: 1.5px solid #F5C9C9;">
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
                    <span onClick="d.onOpenProfile" style="font-size: 14px; font-weight: 800; cursor: pointer; text-decoration: underline; text-decoration-color: #E8A0A3; text-underline-offset: 4px;">d.name</span>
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
                  <button onClick="d.onOpenProfile" style="height: 40px; padding: 0 14px; border: 1.5px solid #E3E6EA; border-radius: 12px; background: #fff; color: #23262B; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">ورود به پرونده ←</button>
                  <button onClick="d.onResolve" style="height: 40px; padding: 0 14px; border: 0; border-radius: 12px; background: #12805A; color: #fff; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">✓ تعیین تکلیف</button>
                  <button onClick="d.onReassign" style="height: 40px; padding: 0 14px; border: 0; border-radius: 12px; background: #C43034; color: #fff; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">d.reassignLabel</button>
                  <button onClick="d.onCall" style="height: 40px; padding: 0 14px; border: 1.5px solid #E3E6EA; border-radius: 12px; background: #fff; color: #23262B; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">d.callLabel</button>
                </div>
              </div>
            </div>
          </div>
        
        </div>

        
          <div style="background: #FFF8EC; border: 1.5px solid #F0D49A; border-radius: 20px; overflow: hidden;">
            <div style="padding: 16px 20px; border-bottom: 1px solid #F0D49A; display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
              <span style="font-size: 19px; color: #A2600C;">♡</span>
              <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0; flex: 1 1 240px;">
                <span style="font-size: 15.5px; font-weight: 800; color: #8A5200;">پرونده‌های بدون حامی — نیازمند جذب خیر جدید</span>
                <span style="font-size: 12px; color: #8A5200; line-height: 1.9;">orphanNote</span>
              </div>
              <span style="font-size: 11.5px; font-weight: 800; background: #fff; border: 1px solid #F0D49A; color: #8A5200; padding: 5px 11px; border-radius: 20px; white-space: nowrap;">orphanCount</span>
              <button onClick="goOrphans" style="height: 40px; padding: 0 14px; border: 1.5px solid #F0D49A; border-radius: 12px; background: #fff; color: #8A5200; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">دیدن همه پرونده‌های بدون حامی ←</button>
            </div>
            <div class="sc-for" list="orphanRows" as="o" hint-placeholder-count="2" data-sc="for">
              <div style="padding: 15px 20px; border-bottom: 1px solid #F5E7C8; display: flex; gap: 13px; flex-wrap: wrap; align-items: center;">
                <div style="display: flex; flex-direction: column; gap: 5px; min-width: 0; flex: 1 1 250px;">
                  <div style="display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
                    <span style="font-size: 14px; font-weight: 800;">o.label</span>
                    <span style="font-size: 11px; font-weight: 800; background: #fff; border: 1px solid #F0D49A; color: #8A5200; padding: 4px 9px; border-radius: 8px;">بدون سرپرست مالی</span>
                  </div>
                  <span style="font-size: 12px; color: #8A5200; line-height: 1.9;">o.line</span>
                  <span style="font-size: 11.5px; color: #5A6169; line-height: 1.9;">o.reason</span>
                </div>
                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                  <button onClick="o.onPublish" style="height: 40px; padding: 0 14px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">بردن به صف جذب حامی</button>
                  <button onClick="o.onPlaced" style="height: 40px; padding: 0 14px; border: 1.5px solid #E3E6EA; border-radius: 12px; background: #fff; color: #23262B; font-size: 12.5px; font-weight: 800; cursor: pointer; font-family: inherit; white-space: nowrap;">✓ حامی پیدا شد</button>
                </div>
              </div>
            </div>
          </div>
        

        <div id="dash-stats" style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap; padding-top: 4px;">
          <span style="font-size: 15px; font-weight: 800; letter-spacing: -.3px;">آمار و صندوق</span>
          <span style="font-size: 12px; color: #9AA0A8;">وضعیت لحظه‌ای جذب، پرداخت و پرونده‌ها</span>
        </div>

        <div style="display: grid; grid-template-columns: repeat(4,1fr); gap: 16px;">
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 14px;">
            <div style="display: flex; align-items: center; justify-content: space-between;">
              <span style="font-size: 13px; color: #787F88; font-weight: 600;">کمک‌های مرداد</span>
              <span style="font-size: 11.5px; color: #1E9E6A; background: #EAF7F1; padding: 3px 8px; border-radius: 20px; font-weight: 700;">▲ ۱۲٪</span>
            </div>
            <div style="font-size: 27px; font-weight: 800; letter-spacing: -.5px;">۸۹۴٫۳ م<span style="font-size: 13px; font-weight: 500; color: #9AA0A8;"> تومان</span></div>
            <div style="height: 6px; border-radius: 6px; background: #F2F3F5; overflow: hidden;"><span style="display: block; height: 100%; width: 74%; background: #F4511E;"></span></div>
            <div style="font-size: 11.5px; color: #9AA0A8;">۷۴٪ از هدف ماه (۱٫۲ میلیارد)</div>
          </div>
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 14px;">
            <div style="display: flex; align-items: center; justify-content: space-between;">
              <span style="font-size: 13px; color: #787F88; font-weight: 600;">تراز صندوق</span>
              <span style="font-size: 11.5px; color: #9AA0A8;">لحظه‌ای</span>
            </div>
            <div style="font-size: 27px; font-weight: 800; letter-spacing: -.5px;">۴۱۲٫۵ م<span style="font-size: 13px; font-weight: 500; color: #9AA0A8;"> تومان</span></div>
            <div style="display: flex; gap: 6px; align-items: flex-end; height: 34px;">
              <span style="flex: 1; height: 40%; background: #F2F3F5; border-radius: 4px;"></span>
              <span style="flex: 1; height: 62%; background: #F2F3F5; border-radius: 4px;"></span>
              <span style="flex: 1; height: 48%; background: #F2F3F5; border-radius: 4px;"></span>
              <span style="flex: 1; height: 78%; background: #FFD9C7; border-radius: 4px;"></span>
              <span style="flex: 1; height: 58%; background: #F2F3F5; border-radius: 4px;"></span>
              <span style="flex: 1; height: 92%; background: #F4511E; border-radius: 4px;"></span>
            </div>
            <div style="font-size: 11.5px; color: #9AA0A8;">پس از کسر تعهدهای هفته آینده: ۹۴٫۵ م</div>
          </div>
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 14px;">
            <div style="display: flex; align-items: center; justify-content: space-between;">
              <span style="font-size: 13px; color: #787F88; font-weight: 600;">نیازمندان فعال</span>
              <span style="font-size: 11.5px; color: #787F88; background: #F5F6F8; padding: 3px 8px; border-radius: 20px; font-weight: 700;">۳۸۲ ماهانه</span>
            </div>
            <div style="font-size: 27px; font-weight: 800; letter-spacing: -.5px;">۱٫۲۴۰<span style="font-size: 13px; font-weight: 500; color: #9AA0A8;"> پرونده</span></div>
            <div style="display: flex; gap: 5px; flex-wrap: wrap;">
              <span style="font-size: 11.5px; background: #F5F6F8; color: #5A6169; padding: 4px 9px; border-radius: 8px;">زندانی ۲۱۴</span>
              <span style="font-size: 11.5px; background: #F5F6F8; color: #5A6169; padding: 4px 9px; border-radius: 8px;">جهیزیه ۱۸۶</span>
              <span style="font-size: 11.5px; background: #F5F6F8; color: #5A6169; padding: 4px 9px; border-radius: 8px;">معلول ۲۹۷</span>
              <span style="font-size: 11.5px; background: #F5F6F8; color: #5A6169; padding: 4px 9px; border-radius: 8px;">مسکن ۲۴۳</span>
            </div>
          </div>
          <div style="background: #fff; border: 1px solid #F2C9C9; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 14px;">
            <div style="display: flex; align-items: center; justify-content: space-between;">
              <span style="font-size: 13px; color: #C43034; font-weight: 700;">پرداخت عقب‌افتاده</span>
              <span onClick="goOverdue" style="font-size: 11.5px; color: #fff; background: #E5484D; padding: 3px 8px; border-radius: 20px; font-weight: 700; cursor: pointer;">پیگیری ←</span>
            </div>
            <div style="font-size: 27px; font-weight: 800; letter-spacing: -.5px; color: #C43034;">۱۸<span style="font-size: 13px; font-weight: 500; color: #C9868A;"> پرونده</span></div>
            <div style="font-size: 12.5px; color: #7A8088; line-height: 1.8;">مجموع بدهی معوق: <b style="color: #23262B;">۷۳٫۴ م تومان</b><br />قدیمی‌ترین تاخیر: ۱۹ روز</div>
          </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,540px),1fr)); gap: 20px; align-items: start;">

          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
            <div style="padding: 18px 20px; display: flex; align-items: center; gap: 14px; border-bottom: 1px solid #F0F1F3;">
              <div style="display: flex; flex-direction: column; gap: 3px;">
                <div style="font-size: 15.5px; font-weight: 800;">کارِ امروز — موعد پرداخت‌ها</div>
                <div style="font-size: 12px; color: #9AA0A8;">پرونده‌هایی که باید تسویه شوند</div>
              </div>
              <div style="margin-inline-start: auto; display: flex; gap: 4px; background: #F5F6F8; padding: 4px; border-radius: 12px;">
                <div class="sc-for" list="tabs" as="t" hint-placeholder-count="3" data-sc="for">
                  <button onClick="t.onClick" style="">t.label</button>
                </div>
              </div>
            </div>
            <div style="display: flex; flex-direction: column;">
              <div class="sc-for" list="dueRows" as="r" hint-placeholder-count="4" data-sc="for">
                <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 14px; padding: 15px 20px; border-bottom: 1px solid #F4F5F7;" style-hover="background:#FCFCFD">
                  <div style="flex: 0 0 40px; width: 40px; height: 40px; border-radius: 12px; background: #F5F6F8; color: #5A6169; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 800;">r.initials</div>
                  <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0; flex: 1 1 150px;">
                    <div style="font-size: 14px; font-weight: 700;">r.name</div>
                    <div style="font-size: 11.5px; color: #9AA0A8;">کد r.code — r.city</div>
                  </div>
                  <span style="font-size: 11.5px; background: #F5F6F8; color: #5A6169; padding: 5px 10px; border-radius: 8px;">r.type</span>
                  <span style="font-size: 11.5px; color: #787F88;">r.plan</span>
                  <div style="margin-inline-start: auto; display: flex; align-items: center; flex-wrap: wrap; gap: 14px;">
                    <div style="display: flex; flex-direction: column; gap: 3px; align-items: flex-end;">
                      <div style="font-size: 14px; font-weight: 800;">r.amount<span style="font-size: 11px; font-weight: 500; color: #9AA0A8;"> تومان</span></div>
                      <div style="font-size: 11.5px; color: r.statusColor; font-weight: 700;">r.status</div>
                    </div>
                    <button style="height: 34px; padding: 0 14px; border: 0; border-radius: 10px; background: #23262B; color: #fff; font-size: 12.5px; font-weight: 700; white-space: nowrap; cursor: pointer;" style-hover="background:#000">پرداخت</button>
                    <button style="height: 34px; width: 34px; border: 1px solid #EDEEF1; border-radius: 10px; background: #fff; color: #8A9099; font-size: 14px; cursor: pointer;" style-hover="background:#F5F6F8">⋯</button>
                  </div>
                </div>
              </div>
            </div>
            <div style="padding: 14px 20px; display: flex; align-items: center; justify-content: space-between; font-size: 12.5px; color: #9AA0A8;">
              <span>نمایش dueCount از dueTotal پرونده</span>
              <span style="color: #F4511E; font-weight: 700; cursor: pointer;">مشاهده همه پرداخت‌ها ←</span>
            </div>
          </div>

          <div style="display: flex; flex-direction: column; gap: 20px;">
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px 20px; display: flex; flex-direction: column; gap: 14px;">
              <div style="display: flex; align-items: center; gap: 10px;">
                <div style="font-size: 15px; font-weight: 800;">در انتظار تایید</div>
                <span style="font-size: 11.5px; background: #FFF4E5; color: #B26A00; padding: 3px 9px; border-radius: 20px; font-weight: 700;">۶ پرونده جدید</span>
              </div>
              <div style="display: flex; flex-direction: column; gap: 10px;">
                <div class="sc-for" list="pending" as="p" hint-placeholder-count="3" data-sc="for">
                  <div style="display: flex; align-items: center; gap: 11px; padding: 11px; border: 1px solid #F0F1F3; border-radius: 14px;" style-hover="border-color:#E3E6EA;background:#FCFCFD">
                    <div style="width: 36px; height: 36px; border-radius: 11px; background: #FEF1EC; color: #D8420F; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 800;">p.initials</div>
                    <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
                      <div style="font-size: 13.5px; font-weight: 700;">p.name</div>
                      <div style="font-size: 11.5px; color: #9AA0A8;">p.type — درخواست p.amount</div>
                    </div>
                    <div style="margin-inline-start: auto; display: flex; gap: 6px;">
                      <button style="height: 30px; padding: 0 11px; border: 0; border-radius: 9px; background: #EAF7F1; color: #12805A; font-size: 12px; font-weight: 700; cursor: pointer;" style-hover="background:#D8F0E5">تایید</button>
                      <button style="height: 30px; padding: 0 11px; border: 1px solid #EDEEF1; border-radius: 9px; background: #fff; color: #8A9099; font-size: 12px; cursor: pointer;" style-hover="background:#F5F6F8">بررسی</button>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            
            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 18px 20px; display: flex; flex-direction: column; gap: 14px;">
              <div style="display: flex; align-items: center; justify-content: space-between;">
                <div style="font-size: 15px; font-weight: 800;">پشتیبانان برتر ماه</div>
                <span style="font-size: 12px; color: #F4511E; font-weight: 700; cursor: pointer;">همه</span>
              </div>
              <div style="display: flex; flex-direction: column; gap: 13px;">
                <div class="sc-for" list="supporters" as="s" hint-placeholder-count="3" data-sc="for">
                  <div style="display: flex; align-items: center; gap: 11px;">
                    <div style="width: 36px; height: 36px; border-radius: 50%; background: #1B1E23; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 800;">s.initials</div>
                    <div style="display: flex; flex-direction: column; gap: 3px;">
                      <div style="font-size: 13.5px; font-weight: 700;">s.name</div>
                      <div style="font-size: 11.5px; color: #9AA0A8;">s.handle — s.reach فالوور</div>
                    </div>
                    <div style="margin-inline-start: auto; display: flex; flex-direction: column; gap: 3px; align-items: flex-end;">
                      <div style="font-size: 13.5px; font-weight: 800; color: #1E9E6A;">s.raised</div>
                      <div style="font-size: 11px; color: #9AA0A8;">s.campaigns کمپین</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            
          </div>
        </div>

        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
          <div style="padding: 18px 20px; display: flex; align-items: center; gap: 14px; flex-wrap: wrap; border-bottom: 1px solid #F0F1F3;">
            <div style="display: flex; flex-direction: column; gap: 3px;">
              <div style="font-size: 15.5px; font-weight: 800;">تقویم خیرین — چه کسی باید کمک کند</div>
              <div style="font-size: 12px; color: #9AA0A8;">تعهدهای پرداخت خیرین در بازه هفت روز قبل و بعد</div>
            </div>
            <div style="margin-inline-start: auto; display: flex; align-items: center; gap: 8px; position: relative;">
              <button onClick="togglePicker" style="height: 34px; padding: 0 13px; border: 1px solid #EDEEF1; border-radius: 10px; background: #fff; color: #23262B; font-size: 12.5px; font-weight: 700; cursor: pointer; display: flex; align-items: center; gap: 7px;" style-hover="background:#F5F6F8">▤ انتخاب تاریخ</button>
              
                <div style="position: absolute; top: 42px; left: 0; z-index: 20; width: 286px; background: #fff; border: 1px solid #E3E6EA; border-radius: 16px; box-shadow: 0 22px 45px -20px rgba(20,22,26,.35); padding: 14px;">
                  <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px;">
                    <div style="font-size: 13.5px; font-weight: 800;">pickerLabel</div>
                    <div style="display: flex; gap: 6px;">
                      <button onClick="dayReset" style="height: 28px; padding: 0 10px; border: 1px solid #EDEEF1; border-radius: 8px; background: #fff; font-size: 11.5px; font-weight: 700; color: #5A6169; cursor: pointer;" style-hover="background:#F5F6F8">فردا</button>
                      <button onClick="togglePicker" style="width: 28px; height: 28px; border: 1px solid #EDEEF1; border-radius: 8px; background: #fff; font-size: 12px; color: #8A9099; cursor: pointer;" style-hover="background:#F5F6F8">✕</button>
                    </div>
                  </div>
                  <div style="display: grid; grid-template-columns: repeat(7,1fr); gap: 4px; margin-bottom: 5px;">
                    <div class="sc-for" list="pickerWeekdays" as="w" hint-placeholder-count="7" data-sc="for">
                      <div style="height: 22px; display: flex; align-items: center; justify-content: center; font-size: 11px; color: #A9AEB6; font-weight: 700;">w</div>
                    </div>
                  </div>
                  <div style="display: grid; grid-template-columns: repeat(7,1fr); gap: 4px;">
                    <div class="sc-for" list="pickerCells" as="c" hint-placeholder-count="36" data-sc="for">
                      <div onClick="c.onClick" style="">c.label<span style=""></span></div>
                    </div>
                  </div>
                  <div style="display: flex; align-items: center; gap: 14px; margin-top: 12px; padding-top: 10px; border-top: 1px solid #F0F1F3; font-size: 11px; color: #9AA0A8;">
                    <span style="display: flex; align-items: center; gap: 5px;"><span style="width: 6px; height: 6px; border-radius: 50%; background: #E5484D;"></span>مانده دارد</span>
                    <span style="display: flex; align-items: center; gap: 5px;"><span style="width: 6px; height: 6px; border-radius: 50%; background: #4ED08A;"></span>تسویه شده</span>
                  </div>
                </div>
              
              <button onClick="dayPrev" style="width: 34px; height: 34px; border: 1px solid #EDEEF1; border-radius: 10px; background: #fff; color: #5A6169; font-size: 13px; cursor: pointer;" style-hover="background:#F5F6F8">→</button>
              <button onClick="dayNext" style="width: 34px; height: 34px; border: 1px solid #EDEEF1; border-radius: 10px; background: #fff; color: #5A6169; font-size: 13px; cursor: pointer;" style-hover="background:#F5F6F8">←</button>
              <button onClick="dayReset" style="height: 34px; padding: 0 13px; border: 1px solid #EDEEF1; border-radius: 10px; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; cursor: pointer;" style-hover="background:#F5F6F8">فردا</button>
            </div>
          </div>

          <div style="display: flex; gap: 8px; padding: 16px 20px; overflow-x: auto; background: #FBFBFC; border-bottom: 1px solid #F0F1F3;">
            <div class="sc-for" list="days" as="d" hint-placeholder-count="8" data-sc="for">
              <div onClick="d.onClick" style="">
                <div style="font-size: 11.5px; opacity: .7;">d.weekday</div>
                <div style="font-size: 17px; font-weight: 800; letter-spacing: -.3px;">d.num</div>
                <div style="font-size: 11px; opacity: .75;">d.tag</div>
                <div style="display: flex; gap: 3px; margin-top: 2px;">
                  <span style=""></span>
                  <span style=""></span>
                </div>
              </div>
            </div>
          </div>

          <div style="display: flex; align-items: center; gap: 22px; padding: 15px 20px; border-bottom: 1px solid #F0F1F3; flex-wrap: wrap;">
            <div style="font-size: 14px; font-weight: 800;">dayTitle</div>
            <div style="font-size: 12.5px; color: #787F88;">تعهد: <b style="color: #23262B;">dayCount خیر</b></div>
            <div style="font-size: 12.5px; color: #787F88;">جمع: <b style="color: #23262B;">daySum تومان</b></div>
            <div style="font-size: 12.5px; color: #12805A;">پرداخت‌شده: <b>dayPaid</b></div>
            <div style="font-size: 12.5px; color: #C43034;">مانده: <b>dayOpen</b></div>
            <div style="margin-inline-start: auto; display: flex; gap: 8px;">
              <button style="height: 34px; padding: 0 13px; border: 0; border-radius: 10px; background: #FEF1EC; color: #D8420F; font-size: 12.5px; font-weight: 700; cursor: pointer;" style-hover="background:#FCE3D9">پیامک گروهی به مانده‌ها</button>
              <button style="height: 34px; padding: 0 13px; border: 1px solid #EDEEF1; border-radius: 10px; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; cursor: pointer;" style-hover="background:#F5F6F8">خروجی تماس</button>
            </div>
          </div>

          <div style="display: flex; flex-direction: column;">
            <div class="sc-for" list="pledges" as="p" hint-placeholder-count="5" data-sc="for">
              <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 14px; padding: 15px 20px; border-bottom: 1px solid #F4F5F7;" style-hover="background:#FCFCFD">
                <div style="flex: 0 0 40px; width: 40px; height: 40px; border-radius: 50%; background: #F5F6F8; color: #5A6169; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 800;">p.initials</div>
                <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0; flex: 1 1 150px;">
                  <div style="font-size: 14px; font-weight: 700;">p.name</div>
                  <div style="font-size: 11.5px; color: #9AA0A8;">p.phone — p.mode</div>
                </div>
                <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0; flex: 1 1 150px;">
                  <div style="font-size: 12.5px; color: #5A6169;">برای: p.target</div>
                  <div style="font-size: 11.5px; color: #9AA0A8;">p.targetType</div>
                </div>
                <span style="">p.status</span>
                <div style="margin-inline-start: auto; display: flex; align-items: center; flex-wrap: wrap; gap: 12px;">
                  <div style="font-size: 14px; font-weight: 800;">p.amount<span style="font-size: 11px; font-weight: 500; color: #9AA0A8;"> تومان</span></div>
                  <div style="display: flex; gap: 6px;">
                    <button style="height: 34px; padding: 0 13px; border: 1px solid #EDEEF1; border-radius: 10px; background: #fff; color: #23262B; font-size: 12.5px; font-weight: 700; cursor: pointer; display: flex; align-items: center; gap: 6px;" style-hover="background:#F5F6F8">☎ تماس</button>
                    <button style="height: 34px; padding: 0 13px; border: 1px solid #EDEEF1; border-radius: 10px; background: #fff; color: #23262B; font-size: 12.5px; font-weight: 700; cursor: pointer; display: flex; align-items: center; gap: 6px;" style-hover="background:#F5F6F8">✉ پیامک</button>
                    <button style="">p.action</button>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div style="padding: 14px 20px; display: flex; align-items: center; gap: 14px; flex-wrap: wrap; font-size: 12.5px; color: #9AA0A8;">
            <span>pageInfo</span>
            <div style="margin-inline-start: auto; display: flex; align-items: center; gap: 6px;">
              <button onClick="pagePrev" style="min-width: 34px; height: 34px; border: 1px solid #EDEEF1; border-radius: 10px; background: #fff; color: #5A6169; font-size: 12.5px; cursor: pointer;" style-hover="background:#F5F6F8">→</button>
              <div class="sc-for" list="pageBtns" as="b" hint-placeholder-count="3" data-sc="for">
                <button onClick="b.onClick" style="">b.label</button>
              </div>
              <button onClick="pageNext" style="min-width: 34px; height: 34px; border: 1px solid #EDEEF1; border-radius: 10px; background: #fff; color: #5A6169; font-size: 12.5px; cursor: pointer;" style-hover="background:#F5F6F8">←</button>
            </div>
            <span style="color: #F4511E; font-weight: 700; cursor: pointer; margin-inline-start: 8px;">مدیریت تعهدهای خیرین ←</span>
          </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; align-items: start;">
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
            <div style="padding: 18px 20px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #F0F1F3;">
              <div style="font-size: 15px; font-weight: 800;">آخرین نیازمندان ثبت‌شده</div>
              <span style="font-size: 12px; color: #F4511E; font-weight: 700; cursor: pointer;">لیست کامل ←</span>
            </div>
            <div class="sc-for" list="needy" as="n" hint-placeholder-count="4" data-sc="for">
              <div style="display: flex; align-items: center; gap: 12px; padding: 14px 20px; border-bottom: 1px solid #F4F5F7;" style-hover="background:#FCFCFD">
                <div style="width: 36px; height: 36px; border-radius: 11px; background: #F5F6F8; color: #5A6169; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 800;">n.initials</div>
                <div style="display: flex; flex-direction: column; gap: 3px;">
                  <div style="font-size: 13.5px; font-weight: 700;">n.name</div>
                  <div style="font-size: 11.5px; color: #9AA0A8;">n.type — n.plan</div>
                </div>
                <div style="margin-inline-start: auto; display: flex; align-items: center; flex-wrap: wrap; gap: 12px;">
                  <div style="width: 120px; display: flex; flex-direction: column; gap: 5px;">
                    <div style="height: 5px; background: #F2F3F5; border-radius: 5px; overflow: hidden;"><span style="display: block; height: 100%; width: n.pct; background: #FFA51F;"></span></div>
                    <div style="font-size: 11px; color: #9AA0A8;">n.progress</div>
                  </div>
                  <span style="font-size: 12px; color: #F4511E; font-weight: 700; cursor: pointer;">پروفایل</span>
                </div>
              </div>
            </div>
          </div>

          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
            <div style="padding: 18px 20px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #F0F1F3;">
              <div style="font-size: 15px; font-weight: 800;">خیرین فعال هفته</div>
              <span style="font-size: 12px; color: #F4511E; font-weight: 700; cursor: pointer;">لیست کامل ←</span>
            </div>
            <div class="sc-for" list="donors" as="d" hint-placeholder-count="4" data-sc="for">
              <div style="display: flex; align-items: center; gap: 12px; padding: 14px 20px; border-bottom: 1px solid #F4F5F7;" style-hover="background:#FCFCFD">
                <div style="width: 36px; height: 36px; border-radius: 50%; background: #FEF1EC; color: #D8420F; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 800;">d.initials</div>
                <div style="display: flex; flex-direction: column; gap: 3px;">
                  <div style="font-size: 13.5px; font-weight: 700;">d.name</div>
                  <div style="font-size: 11.5px; color: #9AA0A8;">d.mode — d.since</div>
                </div>
                <div style="margin-inline-start: auto; display: flex; flex-direction: column; gap: 3px; align-items: flex-end;">
                  <div style="font-size: 13.5px; font-weight: 800;">d.amount</div>
                  <div style="font-size: 11px; color: #9AA0A8;">d.count پرداخت</div>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </main>

    <div onClick="goLogin" style="position: fixed; bottom: 22px; left: 22px; z-index: 40; display: flex; align-items: center; gap: 8px; height: 42px; padding: 0 16px; border-radius: 22px; background: #1B1E23; color: #fff; font-size: 12.5px; font-weight: 700; cursor: pointer; box-shadow: 0 14px 30px -14px rgba(0,0,0,.6);" style-hover="background:#000">⏻ نمایش صفحه ورود</div>
  </div>
</div>