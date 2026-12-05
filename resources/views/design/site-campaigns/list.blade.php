<div class="dy-design-root">
<div style="background: #15181D; color: #fff;">
      <div style="max-width: 1240px; margin-inline: auto; padding: clamp(30px,6vw,64px) clamp(14px,3vw,24px); display: grid; grid-template-columns: 1.3fr 1fr; gap: clamp(20px,4vw,48px); align-items: center;">
        <div style="display: flex; flex-direction: column; gap: 16px; min-width: 0;">
          <span style="font-size: 12.5px; font-weight: 800; color: #FF7A45; letter-spacing: .4px;">کمپین‌های دست یاری</span>
          <h1 style="margin: 0; font-size: clamp(28px,4.4vw,46px); font-weight: 800; line-height: 1.35; letter-spacing: -1px;">با هم، یک پویش را تا آخر می‌بریم</h1>
          <p style="margin: 0; font-size: clamp(14px,1.6vw,16px); line-height: 2.1; color: rgba(255,255,255,.66); text-wrap: pretty; max-width: 56ch;">هر کمپین مجموعه‌ای از پرونده‌های واقعی است با هدف مالی، مهلت مشخص و گزارش عمومی. سهم شما هر مبلغی باشد، در همان لحظه روی نوار پیشرفت کمپین می‌نشیند و در گزارش شفافیت ثبت می‌شود.</p>
          <div style="display: flex; gap: 22px; flex-wrap: wrap; padding-top: 6px;">
            <div style="display: flex; flex-direction: column; gap: 3px;">
              <span style="font-size: 26px; font-weight: 800;">hActive</span>
              <span style="font-size: 12px; color: rgba(255,255,255,.55);">کمپین در حال اجرا</span>
            </div>
            <div style="display: flex; flex-direction: column; gap: 3px;">
              <span style="font-size: 26px; font-weight: 800; color: #8FE3B8;">hRaised</span>
              <span style="font-size: 12px; color: rgba(255,255,255,.55);">جذب‌شده در کمپین‌ها</span>
            </div>
            <div style="display: flex; flex-direction: column; gap: 3px;">
              <span style="font-size: 26px; font-weight: 800;">hDonors</span>
              <span style="font-size: 12px; color: rgba(255,255,255,.55);">مشارکت‌کننده</span>
            </div>
            <div style="display: flex; flex-direction: column; gap: 3px;">
              <span style="font-size: 26px; font-weight: 800;">hCases</span>
              <span style="font-size: 12px; color: rgba(255,255,255,.55);">پرونده تحت پوشش</span>
            </div>
          </div>
        </div>
        <div style="border-radius: 26px; overflow: hidden; min-height: 280px; background: #22262D;">
          <image-slot id="cmp-hero" style="width: 100%; height: 280px;" placeholder="عکس شاخص کمپین‌ها"></image-slot>
        </div>
      </div>
    </div>

    <div style="max-width: 1240px; margin-inline: auto; padding: clamp(22px,4vw,42px) clamp(14px,3vw,24px); display: flex; flex-direction: column; gap: 22px;">
      <div style="display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
        <span style="font-size: 13px; font-weight: 800; color: #5A6169;">نمایش:</span>
        <div class="sc-for" list="filters" as="f" hint-placeholder-count="4" data-sc="for">
          <button onClick="f.onClick" style="">f.label</button>
        </div>
      </div>

      <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,330px),1fr)); gap: 20px;">
        <div class="sc-for" list="cards" as="c" hint-placeholder-count="4" data-sc="for">
          <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 24px; overflow: hidden; display: flex; flex-direction: column;" style-hover="border-color:#F7CDBB">
            <div style="position: relative;">
              <image-slot id="c.slotId" style="width: 100%; height: 180px;" placeholder="عکس کمپین"></image-slot>
              <span style="">c.state</span>
            </div>
            <div style="padding: 20px; display: flex; flex-direction: column; gap: 13px; flex: 1;">
              <div style="display: flex; flex-direction: column; gap: 6px;">
                <span style="font-size: 11.5px; font-weight: 800; color: #D8420F;">c.cat</span>
                <span style="font-size: 17px; font-weight: 800; letter-spacing: -.3px; line-height: 1.7;">c.title</span>
              </div>
              <span style="font-size: 12.5px; color: #787F88; line-height: 2; text-wrap: pretty;">c.short</span>
              <div style="display: flex; flex-direction: column; gap: 7px; margin-top: auto;">
                <div style="height: 9px; background: #F2F3F5; border-radius: 8px; overflow: hidden;"><span style=""></span></div>
                <div style="display: flex; justify-content: space-between; font-size: 12px;">
                  <span style="font-weight: 800; color: #12805A;">c.raised جذب‌شده</span>
                  <span style="color: #9AA0A8;">هدف c.goal</span>
                </div>
              </div>
              <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center; font-size: 11.5px; color: #787F88;">
                <span style="font-weight: 800; color: #23262B;">c.pctLabel</span>
                <span>c.donors مشارکت</span>
                <span>c.cases پرونده</span>
                <span style="margin-inline-start: auto; font-weight: 800; color: #B26A00;">c.timeLabel</span>
              </div>
              <button onClick="c.onOpen" style="height: 46px; border: 0; border-radius: 14px; background: #F4511E; color: #fff; font-size: 13.5px; font-weight: 800; cursor: pointer;" style-hover="background:#DE4514">مشاهده و مشارکت ←</button>
            </div>
          </div>
        </div>
      </div>
    </div>
</div>