<div class="dy-design-root">
<div style="display: grid; grid-template-columns: 262px minmax(0,1fr); min-height: 100vh;">
    @include('design.admin.sidebar')
    <main style="display: flex; flex-direction: column; min-width: 0;">
      <header style="min-height: 74px; background: #fff; border-bottom: 1px solid #EAECEF; display: flex; align-items: center; flex-wrap: wrap; gap: 16px; padding: 12px 26px; position: sticky; top: 0; z-index: 5;">
        <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
          <span style="font-size: 18px; font-weight: 800; letter-spacing: -.4px;">اخبار و مقالات</span>
          <span style="font-size: 12.5px; color: #8A9099;">مطالب سایت — خبر، روایت پرونده، مقاله آموزشی و گزارش مالی</span>
        </div>
        <div style="margin-inline-start: auto; display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
          <button onClick="goNewsNew" style="height: 44px; padding: 0 16px; border: 0; border-radius: 12px; background: #F4511E; color: #fff; font-size: 13.5px; font-weight: 800; cursor: pointer; white-space: nowrap;">+ مطلب جدید</button>
        </div>
      </header>

      <div style="padding: 22px 26px 40px; display: flex; flex-direction: column; gap: 16px;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,180px),1fr)); gap: 12px;">
          <div class="sc-for" list="nwStats" as="s" hint-placeholder-count="4" data-sc="for">
            <div style="">
              <span style="font-size: 11.5px; color: #8A9099;">s.label</span>
              <span style="">s.value</span>
              <span style="font-size: 11.5px; color: #9AA0A8;">s.note</span>
            </div>
          </div>
        </div>

        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; padding: 15px 18px; display: flex; flex-direction: column; gap: 12px;">
          <div style="display: flex; align-items: center; gap: 9px; height: 44px; background: #F5F6F8; border: 1px solid #EDEEF1; border-radius: 12px; padding: 0 13px; min-width: 0;">
            <span style="color: #A9AEB6; font-size: 14px;">⌕</span>
            <input type="text" value="nwq" onChange="onNwSearch" placeholder="عنوان یا نویسنده…" style="border: 0; background: transparent; flex: 1; font-size: 13.5px; font-family: inherit; min-width: 0;" />
          </div>
          <div style="display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
            <span style="font-size: 11.5px; font-weight: 700; color: #9AA0A8; flex: 0 0 auto;">دسته:</span>
            <select value="nwCat" onChange="onNwCat" style="height: 42px; flex: 1 1 200px; min-width: 0; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 12px; font-size: 13px; background: #fff; font-weight: 700; color: #23262B; font-family: inherit;">
              <div class="sc-for" list="nwCats" as="c" hint-placeholder-count="6" data-sc="for">
                <option value="c">c</option>
              </div>
            </select>
          </div>
          <div style="display: flex; gap: 8px; flex-wrap: wrap;">
            <div class="sc-for" list="nwFilters" as="f" hint-placeholder-count="5" data-sc="for">
              <button onClick="f.onClick" style="">f.label <span style="">f.count</span></button>
            </div>
          </div>
        </div>

        <div style="background: #fff; border: 1px solid #EAECEF; border-radius: 18px; overflow: hidden;">
          <div class="sc-for" list="nwRows" as="n" hint-placeholder-count="4" data-sc="for">
            <div style="">
              <div data-news-thumb style="flex: 0 0 118px; width: 118px; height: 78px; border-radius: 13px; overflow: hidden; position: relative; background: #F2F3F5; border: 1px solid #EAECEF;">
                <image-slot id="n.slotId" shape="rect" fit="cover"></image-slot>
              </div>
              <div style="display: flex; flex-direction: column; gap: 6px; min-width: 0; flex: 1 1 240px;">
                <div style="display: flex; gap: 9px; flex-wrap: wrap; align-items: center;">
                  <span style="">n.status</span>
                  <span style="font-size: 11.5px; color: #9AA0A8;">n.cat — n.author — n.date</span>
                </div>
                <span style="font-size: 14.5px; font-weight: 800; line-height: 1.8;">n.title</span>
                <span style="font-size: 12.5px; color: #5A6169; line-height: 2; text-wrap: pretty;">n.excerpt</span>
                <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                  <div class="sc-for" list="n.tags" as="t" hint-placeholder-count="2" data-sc="for">
                    <span style="font-size: 11px; font-weight: 700; background: #F5F6F8; color: #6B7280; padding: 4px 9px; border-radius: 8px;">#t.label</span>
                  </div>
                </div>
              </div>
              <div data-news-actions style="display: flex; flex-direction: column; gap: 8px; align-items: flex-end;">
                <span style="font-size: 11.5px; color: #9AA0A8; white-space: nowrap;">بازدید n.views</span>
                <div style="display: flex; gap: 7px; flex-wrap: wrap;">
                  <button onClick="n.onPin" style="">n.pinLabel</button>
                  <button onClick="n.onEdit" style="height: 38px; padding: 0 13px; border: 1.5px solid #E3E6EA; border-radius: 11px; background: #fff; color: #23262B; font-size: 12px; font-weight: 700; cursor: pointer;">ویرایش</button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
          <span style="font-size: 12.5px; color: #8A9099;">nwPageInfo</span>
          <div style="margin-inline-start: auto; display: flex; gap: 7px; flex-wrap: wrap; align-items: center;">
            <button onClick="nwPrev" style="min-width: 36px; height: 36px; border-radius: 11px; border: 1px solid #EDEEF1; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; cursor: pointer;">‹</button>
            <div class="sc-for" list="nwPageBtns" as="p" hint-placeholder-count="2" data-sc="for">
              <button onClick="p.onClick" style="">p.label</button>
            </div>
            <button onClick="nwNext" style="min-width: 36px; height: 36px; border-radius: 11px; border: 1px solid #EDEEF1; background: #fff; color: #5A6169; font-size: 12.5px; font-weight: 700; cursor: pointer;">›</button>
          </div>
        </div>
      </div>
    </main>
  </div>

  
    <div style="position: fixed; inset: 0; z-index: 90; display: flex; align-items: center; justify-content: center; padding: 20px;">
      <div onClick="nwCloseEdit" style="position: absolute; inset: 0; background: rgba(15,17,20,.62);"></div>
      <div style="position: relative; width: min(620px,100%); max-height: 100%; overflow-y: auto; background: #fff; border-radius: 22px; box-shadow: 0 40px 80px -30px rgba(0,0,0,.6);">
        <div style="padding: 18px 22px; border-bottom: 1px solid #EFF0F2; display: flex; align-items: center; gap: 12px; position: sticky; top: 0; background: #fff; z-index: 2;">
          <span style="font-size: 17px; font-weight: 800; letter-spacing: -.4px;">ویرایش مطلب</span>
          <div onClick="nwCloseEdit" style="margin-inline-start: auto; flex: 0 0 34px; width: 34px; height: 34px; border: 1px solid #EDEEF1; border-radius: 11px; display: flex; align-items: center; justify-content: center; color: #6B7280; cursor: pointer;">✕</div>
        </div>
        <div style="padding: 20px 22px 26px; display: flex; flex-direction: column; gap: 14px;">
          <div style="height: 150px; border-radius: 14px; overflow: hidden; position: relative; background: #F2F3F5; border: 1px solid #EAECEF;">
            <image-slot id="news-edit-cover" shape="rect" fit="cover" placeholder="تصویر شاخص مطلب"></image-slot>
          </div>
          <div style="display: flex; flex-direction: column; gap: 7px;">
            <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">عنوان</label>
            <input type="text" value="nwEditTitle" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13.5px; font-weight: 700; font-family: inherit;" />
          </div>
          <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,150px),1fr)); gap: 12px;">
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">دسته</label>
              <select value="nwEditCat" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 12px; font-size: 13.5px; background: #fff; font-family: inherit;">
                <div class="sc-for" list="nwCatOptions" as="c" hint-placeholder-count="5" data-sc="for">
                  <option value="c">c</option>
                </div>
              </select>
            </div>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">وضعیت انتشار</label>
              <select style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 12px; font-size: 13.5px; background: #fff; font-family: inherit;">
                <div class="sc-for" list="nwEditStatusOptions" as="s" hint-placeholder-count="4" data-sc="for">
                  <option value="s">s</option>
                </div>
              </select>
            </div>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">تاریخ انتشار</label>
              <input type="text" value="۳ شهریور ۱۴۰۵" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13.5px; font-family: inherit;" />
            </div>
            <div style="display: flex; flex-direction: column; gap: 7px;">
              <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">پرونده مرتبط (اختیاری)</label>
              <input type="text" placeholder="مثلاً DY-۲۵۲۹" style="height: 50px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13.5px; font-family: inherit;" />
            </div>
          </div>
          <div style="display: flex; flex-direction: column; gap: 7px;">
            <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">خلاصه (نمایش در کارت سایت)</label>
            <textarea rows="2" value="nwEditExcerpt" style="border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 11px 13px; font-size: 13px; line-height: 2.1; resize: vertical; font-family: inherit;"></textarea>
          </div>
          <div style="display: flex; flex-direction: column; gap: 7px;">
            <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">متن کامل</label>
            <textarea rows="6" placeholder="متن مطلب…" style="border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 11px 13px; font-size: 13px; line-height: 2.2; resize: vertical; font-family: inherit;"></textarea>
          </div>
          <div style="display: flex; flex-direction: column; gap: 7px;">
            <label style="font-size: 12.5px; font-weight: 700; color: #4B5158;">برچسب‌ها (با کاما جدا کنید)</label>
            <input type="text" placeholder="شفافیت, گزارش" style="height: 48px; border: 1.5px solid #E3E6EA; border-radius: 12px; padding: 0 13px; font-size: 13px; font-family: inherit;" />
          </div>
          <button onClick="nwSave" style="height: 54px; border: 0; border-radius: 14px; background: #F4511E; color: #fff; font-size: 15px; font-weight: 800; cursor: pointer;">nwSaveLabel</button>
        </div>
      </div>
    </div>
</div>