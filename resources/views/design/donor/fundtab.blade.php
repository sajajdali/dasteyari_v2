<div class="dy-design-root">
<div style="display: flex; flex-direction: column; gap: 16px;">

        <div style="background: #15181D; color: #fff; border-radius: 22px; padding: clamp(20px,3vw,32px); display: flex; flex-direction: column; gap: 16px;">
          <div style="display: flex; align-items: center; gap: 10px; align-self: flex-start; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.14); padding: 7px 14px; border-radius: 30px;">
            <span style="width: 7px; height: 7px; border-radius: 50%; background: #4ED08A;"></span>
            <span style="font-size: 12px; color: rgba(255,255,255,.8); font-weight: 700;">جدا از کمک‌های پرونده‌ای</span>
          </div>
          <span style="font-size: clamp(19px,2.8vw,26px); font-weight: 800; letter-spacing: -.6px; line-height: 1.6;">کمک شما به پرونده‌ها دست‌نخورده می‌ماند؛ اداره مجمع هزینه‌ی جداگانه‌ای دارد</span>
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,280px),1fr)); gap: clamp(16px,3vw,32px);">
          <p style="margin: 0; font-size: 14px; color: rgba(255,255,255,.72); line-height: 2.2; text-wrap: pretty;">سیاست دست یاری از روز اول یک اصل ساده داشته است: از کمکی که برای یک پرونده می‌دهید، حتی یک ریال برای هزینه‌های خودمان برنمی‌داریم. مبلغی که برای درمان یک بیمار یا اجاره‌بهای یک خانواده می‌پردازید، تمام و کمال به همان مورد می‌رسد و رسید آن در پنل شما ثبت می‌شود.</p>
          <p style="margin: 0; font-size: 14px; color: rgba(255,255,255,.72); line-height: 2.2; text-wrap: pretty;">اما راستی‌آزمایی هر پرونده، بازدید میدانی، پیگیری تا لحظه تحویل و نگهداری این سامانه، خودش هزینه دارد. این هزینه‌ها از یک صندوق مستقل تأمین می‌شود که فقط از حامیان اداری، وقف اختصاصی و کمک‌های داوطلبانه‌ی خیرینی مثل شما پر می‌شود. اگر این صندوق خالی بماند، سرعت و دقت بررسی پرونده‌ها کم می‌شود — نه اینکه از سهم نیازمندان برداشت شود.</p>
          </div>
          <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="شفافیت مالی.dc.html" style="height: 48px; padding: 0 18px; border-radius: 13px; border: 1.5px solid rgba(255,255,255,.22); color: #fff; display: flex; align-items: center; font-size: 13.5px; font-weight: 700;">گزارش حسابرسی صندوق</a>
          </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,180px),1fr)); gap: 12px;">
          <div class="sc-for" list="fundStats" as="s" hint-placeholder-count="4" data-sc="for">
            <div style="">
              <span style="font-size: 11.5px; color: #8A9099;">s.label</span>
              <span style="">s.value</span>
              <span style="font-size: 11.5px; color: #9AA0A8;">s.note</span>
            </div>
          </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,300px),1fr)); gap: 16px; align-items: start;">
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 14px;">
            <div style="display: flex; flex-direction: column; gap: 5px;">
              <span style="font-size: 16px; font-weight: 800;">هزینه‌های جاری صندوق شامل چیست؟</span>
              <span style="font-size: 12px; color: #9AA0A8;">سهم هر ردیف از هزینه ماه گذشته — بر پایه صورت‌های مالی</span>
            </div>
            <div class="sc-for" list="fundCosts" as="c" hint-placeholder-count="6" data-sc="for">
              <div style="display: flex; gap: 12px; align-items: flex-start; padding: 13px 14px; border: 1px solid #F0F1F3; border-radius: 15px;">
                <div style="display: flex; flex-direction: column; gap: 4px; min-width: 0; flex: 1 1 180px;">
                  <span style="font-size: 13.5px; font-weight: 800;">c.title</span>
                  <span style="font-size: 12px; color: #6B7280; line-height: 2;">c.note</span>
                </div>
                <span style="font-size: 13px; font-weight: 800; color: #D8420F; white-space: nowrap;">c.share</span>
              </div>
            </div>
            <div style="display: flex; gap: 10px; align-items: flex-start; background: #F7FBF9; border: 1px solid #DFF0E7; border-radius: 14px; padding: 13px 15px;">
              <span style="color: #12805A; font-weight: 800;">✓</span>
              <span style="font-size: 12px; color: #3F6B57; line-height: 2;">هیچ‌یک از این ردیف‌ها از کمک‌های پرونده‌ای تأمین نمی‌شود. تفکیک این دو حساب در گزارش حسابرسی مستقل قابل بررسی است.</span>
            </div>
          </div>

          <div style="display: flex; flex-direction: column; gap: 16px;">
            <div style="background: #FFF6F2; border: 1px solid #F7CDBB; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 14px;">
              <div style="display: flex; flex-direction: column; gap: 5px;">
                <span style="font-size: 16px; font-weight: 800; color: #8A3A1C;">حمایت از هزینه‌های اداره مجمع</span>
                <span style="font-size: 12px; color: #8A3A1C;">اختیاری، قابل لغو در هر زمان، جدا از کمک به پرونده‌ها</span>
              </div>
              <div style="display: flex; gap: 7px; background: #fff; padding: 5px; border-radius: 13px;">
                <div class="sc-for" list="fundModes" as="m" hint-placeholder-count="2" data-sc="for">
                  <button onClick="m.onClick" style="">m.label</button>
                </div>
              </div>
              <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                <div class="sc-for" list="fundAmounts" as="a" hint-placeholder-count="4" data-sc="for">
                  <button onClick="a.onClick" style="">a.label</button>
                </div>
              </div>
              <div style="display: flex; flex-direction: column; gap: 7px;">
                <label style="font-size: 12.5px; font-weight: 700; color: #8A3A1C;">مبلغ (تومان)</label>
                <input type="text" value="fundAmountValue" onChange="onFundAmount" style="height: 54px; border: 1.5px solid #F0D5C8; border-radius: 13px; padding: 0 14px; font-size: 17px; font-weight: 800; background: #fff; font-family: inherit;" />
              </div>
              <span style="font-size: 12.5px; color: #8A3A1C; line-height: 2;">fundImpact</span>
              <button style="height: 54px; border: 0; border-radius: 14px; background: #F4511E; color: #fff; font-size: 15px; font-weight: 800; cursor: pointer;">پرداخت به صندوق اداره مجمع</button>
              <span style="font-size: 11.5px; color: #8A3A1C; line-height: 2;">این مبلغ در گزارش شما با عنوان «حمایت از هزینه‌های اداری» ثبت می‌شود و با کمک‌های پرونده‌ای شما مخلوط نمی‌شود.</span>
            </div>

            <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 12px;">
              <span style="font-size: 15px; font-weight: 800;">حمایت‌های اداری من</span>
              <div class="sc-for" list="fundMyHistory" as="h" hint-placeholder-count="3" data-sc="for">
                <div style="display: flex; align-items: center; gap: 12px; padding: 12px; border: 1px solid #F0F1F3; border-radius: 14px;">
                  <div style="flex: 0 0 32px; width: 32px; height: 32px; border-radius: 10px; background: #F7FBF9; color: #12805A; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 800;">✓</div>
                  <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
                    <span style="font-size: 12.5px; font-weight: 800;">h.title</span>
                    <span style="font-size: 11px; color: #9AA0A8;">h.when</span>
                  </div>
                  <span style="margin-inline-start: auto; font-size: 13px; font-weight: 800; white-space: nowrap;">h.amount</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; gap: 12px;">
          <span style="font-size: 15px; font-weight: 800;">تعهد ما به شما</span>
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,240px),1fr)); gap: 12px;">
            <div class="sc-for" list="fundPrinciples" as="p" hint-placeholder-count="4" data-sc="for">
              <div style="display: flex; gap: 11px; align-items: flex-start; background: #FAFAFB; border: 1px solid #EFF0F2; border-radius: 15px; padding: 14px 15px;">
                <span style="color: #12805A; font-weight: 800;">✓</span>
                <span style="font-size: 12.5px; color: #4B5158; line-height: 2.1;">p</span>
              </div>
            </div>
          </div>
        </div>
      </div>
</div>