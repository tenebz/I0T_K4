{{-- Kisi grafik: dipakai halaman Real-time Chart dan Dashboard (sumber = daftar grafiknya). --}}
                            <div class="charts" :class="{ all: {{ $semua ?? '!single' }} }">
                                <template x-for="c in {{ $sumber ?? 'charts' }}" :key="c.id">
                                    <div class="chart" :data-x0="c.x0" :data-x1="c.x1" :data-n="c.points.length" x-effect="replayDraw($el, chartRev)">
                                        <div class="chart-head">
                                            <h3 class="chart-title" x-text="c.title"></h3>
                                            <span class="chart-range">Normal <span x-text="c.rangeTxt"></span></span>
                                        </div>
                                        <div class="chart-row">
                                            <div class="y-axis" :style="{ height: c.h + 'px' }">
                                                <template x-for="t in c.ticks" :key="t.v">
                                                    <div class="y-tick" :style="{ top: t.top + '%' }" x-text="t.label"></div>
                                                </template>
                                            </div>
                                            <div class="plot" :style="{ height: c.h + 'px' }" @mouseleave="hover = null">
                                                <template x-for="t in c.ticks" :key="t.v">
                                                    <div class="gridline" aria-hidden="true" :style="{ top: t.top + '%' }"></div>
                                                </template>
                                                <div class="band" aria-hidden="true" :style="{ top: c.band.top + '%', height: c.band.height + '%' }"></div>
                                                <svg viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
                                                    <defs>
                                                        <linearGradient :id="c.gradId" x1="0" y1="0" x2="0" y2="1">
                                                            <stop offset="0" class="chart-area-stop" style="stop-opacity: 0.14"/>
                                                            <stop offset="1" class="chart-area-stop" style="stop-opacity: 0"/>
                                                        </linearGradient>
                                                    </defs>
                                                    <polygon class="chart-area" :points="c.area" :fill="'url(#' + c.gradId + ')'"/>
                                                    <polyline class="chart-line" :points="c.line" fill="none" stroke-width="2.5" vector-effect="non-scaling-stroke" stroke-linejoin="round" stroke-linecap="round"/>
                                                </svg>
                                                <template x-for="p in c.points" :key="p.id">
                                                    <div class="pt-label" aria-hidden="true" :class="[p.lv, p.minor ? 'minor' : '', p.dense ? 'dense' : '', parseFloat(p.top) < 16 ? 'below' : '']" :style="{ left: p.left + '%', top: p.top + '%', '--x': p.left }" x-text="p.label"></div>
                                                </template>
                                                <template x-for="p in c.points" :key="p.id">
                                                    <button type="button" class="pt" :aria-label="p.aria" :style="{ left: p.left + '%', top: p.top + '%', '--x': p.left }"
                                                            @mouseenter="hover = p.id" @focus="hover = p.id" @blur="hover = null">
                                                        <span x-show="p.lv === 'bad'" class="pt-diamond"></span>
                                                        <span x-show="p.lv !== 'bad'" class="pt-dot" :class="{ warn: p.lv === 'warn' }"></span>
                                                    </button>
                                                </template>
                                                <template x-if="c.tip">
                                                    <div class="tooltip" role="status" :style="{ left: c.tip.left + '%', top: c.tip.top + '%', transform: 'translate(' + c.tip.shift + ', calc(-100% - 40px))' }">
                                                        <div class="tooltip-head"><span x-text="c.tip.title"></span> · <span x-text="c.tip.date"></span></div>
                                                        <div class="tooltip-row"><span x-text="c.tip.sensor"></span><span x-text="c.tip.val"></span></div>
                                                        <div class="tooltip-status" :class="c.tip.cls" x-text="c.tip.status"></div>
                                                    </div>
                                                </template>
                                            </div>
                                        </div>
                                        <div class="chart-row">
                                            <div class="x-gutter"></div>
                                            <div class="x-axis">
                                                <template x-for="x in c.xlabels" :key="x.no">
                                                    <div class="x-label" :class="x.minor ? 'xminor' : ''" :style="{ left: x.left + '%', '--x': x.left }"><span class="x-long" x-text="x.label"></span><span class="x-short" aria-hidden="true" x-text="x.short"></span></div>
                                                </template>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>
