<div class="dy-design-root">
<div style="background: #fff; border: 1px solid #EFF0F2; border-radius: 24px; padding: clamp(20px,3vw,30px); display: flex; flex-direction: column; gap: 18px;">
        <div style="display: flex; flex-direction: column; gap: 6px;">
          <span style="font-size: 12.5px; font-weight: 800; color: #D8420F;">گام ۲ از ۳ — شرایط و قوانین</span>
          <span style="font-size: 19px; font-weight: 800; letter-spacing: -.4px;">شرایط ثبت و بررسی درخواست</span>
          <span style="font-size: 13.5px; color: #6B7280; line-height: 2.1;">لطفاً متن زیر را تا پایان بخوانید. ثبت درخواست به‌معنای پذیرش این شرایط است.</span>
        </div>
        <div onScroll="onScrollTerms" style="max-height: 320px; overflow-y: auto; border: 1px solid #EFF0F2; border-radius: 18px; padding: 18px; background: #FAFAFB; display: flex; flex-direction: column; gap: 14px;">
          <div class="sc-for" list="terms" as="t" hint-placeholder-count="7" data-sc="for">
            <div style="display: flex; flex-direction: column; gap: 6px;">
              <span style="font-size: 13.5px; font-weight: 800;">t.title</span>
              <span style="font-size: 13px; color: #5A6169; line-height: 2.2;">t.body</span>
            </div>
          </div>
        </div>
        <label style="display: flex; gap: 11px; align-items: flex-start; background: #FFF6F2; border: 1px solid #F7CDBB; border-radius: 16px; padding: 14px 16px; cursor: pointer;">
          <input type="checkbox" checked="accepted" onChange="toggleAccept" style="margin-top: 5px;" />
          <span style="font-size: 13px; color: #8A3A1C; line-height: 2.1;">شرایط بالا را خوانده‌ام و می‌پذیرم. تأیید می‌کنم اطلاعاتی که ثبت می‌کنم درست است و در صورت خلاف واقع بودن، پرونده‌ام بسته می‌شود.</span>
        </label>
        <a href="قوانین و حریم خصوصی.dc.html" style="font-size: 12.5px; font-weight: 700;">مشاهده متن کامل قوانین و حریم خصوصی</a>
        <button onClick="next" style="">acceptBtnLabel</button>
      </div>
</div>