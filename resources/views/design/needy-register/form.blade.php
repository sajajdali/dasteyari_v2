<div class="dy-design-root">
<div style="display: flex; flex-direction: column; gap: 16px;">
        <div style="background: #fff; border: 1px solid #EFF0F2; border-radius: 24px; padding: clamp(20px,3vw,30px); display: flex; flex-direction: column; gap: 18px;">
          <div style="display: flex; flex-direction: column; gap: 6px;">
            <span style="font-size: 12.5px; font-weight: 800; color: #D8420F;">گام ۳ از ۳ — فرم درخواست</span>
            <span style="font-size: 19px; font-weight: 800; letter-spacing: -.4px;">اطلاعات درخواست</span>
          </div>
          <div style="display: flex; flex-direction: column; gap: 9px;">
            <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">نوع کمک مورد نیاز</label>
            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
              <div class="sc-for" list="typeChips" as="t" hint-placeholder-count="7" data-sc="for">
                <button onClick="t.onClick" style="">t.label</button>
              </div>
            </div>
          </div>
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,170px),1fr)); gap: 12px;">
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">مبلغ مورد نیاز (تومان)</label>
              <input type="text" value="amountValue" onChange="onAmount" style="height: 52px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 14px; font-size: 15px; font-weight: 800;" />
            </div>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">فوریت</label>
              <select style="height: 52px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 12px; font-size: 14px; background: #fff;">
                <option>فوری (کمتر از ۱۰ روز)</option>
                <option>معمولی (یک تا دو ماه)</option>
                <option>نیاز ماهانه و مستمر</option>
              </select>
            </div>
          </div>
          <div style="display: flex; flex-direction: column; gap: 7px;">
            <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">نشانی محل زندگی</label>
            <input type="text" placeholder="استان، شهر، محله، خیابان و پلاک" style="height: 52px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 14px; font-size: 14px;" />
          </div>
          <div style="display: flex; flex-direction: column; gap: 12px; border-top: 1px solid #F0F1F3; padding-top: 18px;">
            <div style="display: flex; flex-direction: column; gap: 5px;">
              <span style="font-size: 15px; font-weight: 800;">پرسش‌های schemaTitle</span>
              <span style="font-size: 12px; color: #9AA0A8; line-height: 2;">schemaNote</span>
            </div>
            <div class="sc-for" list="schemaQuestions" as="q" hint-placeholder-count="6" data-sc="for">
              <div style="display: flex; flex-direction: column; gap: 7px;">
                <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">q.label <span style="">q.reqMark</span></label>
                
                  <input type="q.inputType" placeholder="q.placeholder" style="height: 52px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 14px; font-size: 14px; font-family: inherit;" />
                
                
                  <textarea rows="4" placeholder="q.placeholder" style="border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 12px 14px; font-size: 14px; line-height: 2.1; resize: vertical; font-family: inherit;"></textarea>
                
                
                  <select style="height: 52px; border: 1.5px solid #E3E6EA; border-radius: 13px; padding: 0 12px; font-size: 14px; background: #fff; font-family: inherit;">
                    <div class="sc-for" list="q.options" as="o" hint-placeholder-count="3" data-sc="for">
                      <option value="o.value">o.value</option>
                    </div>
                  </select>
                
                
                  <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                    <div class="sc-for" list="q.choiceOptions" as="o" hint-placeholder-count="3" data-sc="for">
                      <div onClick="o.onClick" style="">o.mark o.value</div>
                    </div>
                  </div>
                
                
                  <span style="font-size: 11.5px; color: #9AA0A8; line-height: 1.9;">q.hint</span>
                
              </div>
            </div>
          </div>

          <div style="display: flex; flex-direction: column; gap: 12px; border-top: 1px solid #F0F1F3; padding-top: 18px;">
            <div style="display: flex; flex-direction: column; gap: 5px;">
              <span style="font-size: 15px; font-weight: 800;">مدارک لازم برای schemaTitle</span>
              <span style="font-size: 12px; color: #9AA0A8; line-height: 2;">حجم هر فایل تا ۵ مگابایت. مدارک اجباری تا زمان بارگذاری، مانع بررسی پرونده می‌شوند.</span>
            </div>
            <div class="sc-for" list="schemaDocs" as="d" hint-placeholder-count="4" data-sc="for">
              <div style="border: 1.5px dashed #DDE0E4; border-radius: 16px; padding: 15px; display: flex; flex-direction: column; gap: 9px; background: #FBFBFC;">
                <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                  <span style="flex: 0 0 34px; width: 34px; height: 34px; border-radius: 11px; background: #fff; border: 1px solid #EAECEF; display: flex; align-items: center; justify-content: center; font-size: 15px; color: #8A9099;">d.icon</span>
                  <span style="font-size: 13.5px; font-weight: 800; min-width: 0;">d.label</span>
                  <span style="">d.reqLabel</span>
                  <span style="margin-inline-start: auto; font-size: 11.5px; color: #9AA0A8; white-space: nowrap;">d.limit</span>
                </div>
                
                  <span style="font-size: 11.5px; color: #9AA0A8; line-height: 1.9;">d.hint</span>
                
                <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,120px),1fr)); gap: 9px;">
                  <div class="sc-for" list="d.slots" as="s" hint-placeholder-count="2" data-sc="for">
                    <image-slot id="s.slotId" shape="rounded" radius="12" placeholder="s.label" style="width: 100%; height: 96px;"></image-slot>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <label style="display: flex; gap: 11px; align-items: flex-start; font-size: 12.5px; color: #4B5158; line-height: 2.1;">
            <input type="checkbox" style="margin-top: 5px;" />
            <span>اجازه می‌دهم کارشناس مجمع برای بازدید میدانی با من تماس بگیرد و به محل زندگی مراجعه کند.</span>
          </label>
          <button onClick="next" style="height: 56px; border: 0; border-radius: 14px; background: #F4511E; color: #fff; font-size: 15.5px; font-weight: 800; cursor: pointer;">ثبت نهایی درخواست</button>
        </div>
      </div>
</div>