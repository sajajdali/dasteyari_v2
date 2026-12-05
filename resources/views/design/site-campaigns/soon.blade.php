<div class="dy-design-root">
<div style="display: flex; flex-direction: column; gap: 15px;">
              <div style="background: #15181D; color: #fff; border-radius: 20px; padding: 18px; display: flex; flex-direction: column; gap: 13px;">
                <div style="display: flex; gap: 9px; align-items: center; flex-wrap: wrap;">
                  <span style="font-size: 11.5px; font-weight: 800; background: rgba(255,122,69,.16); color: #FF9166; padding: 5px 11px; border-radius: 20px;">به‌زودی</span>
                  <span style="font-size: 12px; color: rgba(255,255,255,.6);">cdStart</span>
                </div>
                <span style="font-size: 14.5px; font-weight: 800;">تا آغاز مشارکت باقی مانده</span>
                <div style="display: grid; grid-template-columns: repeat(4,minmax(0,1fr)); gap: 8px;">
                  <div class="sc-for" list="cdUnits" as="u" hint-placeholder-count="4" data-sc="for">
                    <div style="background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.12); border-radius: 14px; padding: 12px 6px; display: flex; flex-direction: column; gap: 4px; align-items: center;">
                      <span style="font-size: 22px; font-weight: 800; letter-spacing: -.5px; font-variant-numeric: tabular-nums;">u.value</span>
                      <span style="font-size: 10.5px; color: rgba(255,255,255,.55);">u.label</span>
                    </div>
                  </div>
                </div>
                <button onClick="cdRemind" style="">cdRemindLabel</button>
              </div>

              <div style="position: relative; border-radius: 18px; overflow: hidden; border: 1.5px dashed #DDE0E4;">
                <div style="padding: 16px; display: flex; flex-direction: column; gap: 10px; opacity: .4; pointer-events: none; filter: grayscale(1);">
                  <span style="font-size: 14px; font-weight: 800;">۱ — کمک شما به کدام پرونده برسد؟</span>
                  <div class="sc-for" list="cdGhostCases" as="g" hint-placeholder-count="3" data-sc="for">
                    <div style="display: flex; flex-direction: column; gap: 8px; padding: 13px 14px; border: 1.5px solid #EAECEF; border-radius: 16px; background: #fff;">
                      <div style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
                        <span style="flex: 0 0 20px; width: 20px; height: 20px; border-radius: 50%; border: 1.5px solid #DDE0E4;"></span>
                        <span style="font-size: 13.5px; font-weight: 800;">g.needy</span>
                        <span style="margin-inline-start: auto; font-size: 11.5px; font-weight: 800; color: #C43034;">g.need نیاز</span>
                      </div>
                      <div style="height: 6px; background: #F2F3F5; border-radius: 6px;"></div>
                    </div>
                  </div>
                  <div style="height: 50px; border-radius: 14px; background: #EFF0F2;"></div>
                  <div style="height: 54px; border-radius: 15px; background: #DDE0E4;"></div>
                </div>
                <div style="position: absolute; inset: 0; display: flex; flex-direction: column; gap: 7px; align-items: center; justify-content: center; text-align: center; padding: 18px; background: rgba(255,255,255,.72); backdrop-filter: blur(1.5px);">
                  <span style="font-size: 22px;">🔒</span>
                  <span style="font-size: 13.5px; font-weight: 800; color: #23262B;">این کمپین هنوز شروع نشده است</span>
                  <span style="font-size: 11.5px; color: #787F88; line-height: 1.95; text-wrap: pretty; max-width: 34ch;">cdNote</span>
                </div>
              </div>

              <a href="پروندهها.dc.html" style="height: 48px; border-radius: 13px; border: 1.5px solid #E7E9EC; background: #fff; color: #23262B; font-size: 13px; font-weight: 800; display: flex; align-items: center; justify-content: center;">تا آن زمان، پرونده‌های باز را ببینید ←</a>
            </div>
</div>