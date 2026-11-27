            {{-- ============ VIEW: REAL-TIME CHART (dipindah dari Dashboard; data tetap tersimpan di History & Evaluation) ============ --}}
            <template x-if="view === 'grafik'">
                <div class="view" :class="viewClass">

                    {{-- Empty chart: same frame as the real-time chart, with guidance --}}
                    <template x-if="!hasData">
                        <section class="card chart-card chart-empty" aria-label="Real-time chart, no data yet">
                            <div class="section-head">
                                <div>
                                    <h2 class="section-title"><span x-text="sampleLabel"></span> Readings</h2>
                                    <p class="section-sub">Each trial will be plotted here, from the first reading to the latest.</p>
                                </div>
                            </div>
                            <div class="chart-empty-plot">
                                <svg class="chart-empty-wave" viewBox="0 0 400 60" preserveAspectRatio="none" aria-hidden="true"><path d="M0 30c33 0 33-16 66-16s33 16 67 16 33-16 66-16 33 16 67 16 33-16 67-16 33 16 67 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-dasharray="6 8"/></svg>
                                <div class="chart-empty-text">
                                    <strong>No data to chart yet</strong>
                                    <span x-text="activeTrial ? 'Sync after the device sends its first reading.' : 'Start a trial, then sync to fetch readings from the device.'"></span>
                                </div>
                            </div>
                        </section>
                    </template>

                    {{-- Real-time chart of the active trial --}}
                    <template x-if="hasData">
                        <section id="riwayat-chart" class="card chart-card" :class="{ 'is-syncing': sync === 'loading' }" :aria-busy="(sync === 'loading').toString()" :aria-label="sampleLabel + ' real-time chart'">
                            <div class="section-head">
                                <div>
                                    <h2 class="section-title"><span x-text="sampleLabel"></span> Readings</h2>
                                    <p class="section-sub">Each trial of the active session, from the first reading to the latest. Hover or focus a point for details.</p>
                                </div>
                                <div class="controls">
                                    <div class="select-wrap" :style="{ visibility: single ? 'visible' : 'hidden' }">
                                        <label for="pilih-sensor" class="sr-only">Select sensor</label>
                                        <select id="pilih-sensor" x-model="sensorKey" @change="hover = null">
                                            @foreach ($awal['sensor'] as $kunci => $sensor)
                                                <option value="{{ $kunci }}">{{ $sensor['nama'] }}</option>
                                            @endforeach
                                        </select>
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                                    </div>
                                    <div class="segmented" role="group" aria-label="Chart view mode">
                                        <button type="button" class="seg btn" :aria-pressed="single.toString()" @click="mode = 'single'; hover = null">Single sensor</button>
                                        <button type="button" class="seg btn" :aria-pressed="(!single).toString()" @click="mode = 'all'; hover = null">All (2×2)</button>
                                    </div>
                                </div>
                            </div>
                            <div class="legend">
                                <span class="legend-item"><span class="lg-band" aria-hidden="true"></span>Normal range</span>
                                <span class="legend-item"><span class="lg-dot" aria-hidden="true"></span>Normal</span>
                                <span class="legend-item"><span class="lg-dot warn" aria-hidden="true"></span>Near limit</span>
                                <span class="legend-item"><span class="lg-diamond" aria-hidden="true"></span>Out of range (↑ / ↓)</span>
                            </div>
                            <div class="charts" :class="{ all: !single }">
                                <template x-for="c in charts" :key="c.id">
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
                                                    <div class="pt-label" aria-hidden="true" :class="[p.lv, { minor: p.minor }]" :style="{ left: p.left + '%', top: p.top + '%', '--x': p.left }" x-text="p.label"></div>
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
                                                    <div class="x-label" :style="{ left: x.left + '%', '--x': x.left }"><span class="x-long" x-text="x.label"></span><span class="x-short" aria-hidden="true" x-text="x.short"></span></div>
                                                </template>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </section>
                    </template>

                </div>
            </template>
