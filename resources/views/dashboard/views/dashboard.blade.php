            {{-- ============ VIEW: DASHBOARD ============ --}}
            <template x-if="view === 'dashboard'">
                <div class="view view-dash" :class="viewClass">

                    {{-- Empty state: no trial yet, or a trial with no readings yet --}}
                    <template x-if="!hasData">
                        <section class="card empty-state" :class="{ 'only-desktop': !activeTrial }" aria-labelledby="empty-state-title">
                            <span class="empty-state-icon" aria-hidden="true">
                                <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2.7s-6 6.6-6 11.3a6 6 0 0 0 12 0c0-4.7-6-11.3-6-11.3z"/></svg>
                            </span>
                            <div class="empty-state-body">
                                <h2 id="empty-state-title" class="empty-state-title" x-text="activeTrial ? 'Waiting for the first reading' : 'No active trial'"></h2>
                                <p class="empty-state-text" x-text="emptyStateText"></p>
                            </div>
                            <div class="empty-state-actions">
                                <template x-if="!activeTrial">
                                    <button type="button" class="btn-primary btn only-desktop" @click="openTrialPrompt()">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                                        <span>Start a trial</span>
                                    </button>
                                </template>
                                <template x-if="activeTrial">
                                    <button type="button" class="btn-primary btn btn-sync" :class="{ 'is-loading': sync === 'loading' }" @click="doSync()" :disabled="syncDisabled" :aria-busy="(sync === 'loading').toString()">
                                        <svg class="sync-icon" :class="{ spin: sync === 'loading' }" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a9 9 0 1 1-2.64-6.36"/><path d="M21 3v6h-6"/></svg>
                                        <span x-text="sync === 'loading' ? 'Syncing…' : 'Sync now'">Sync now</span>
                                    </button>
                                </template>
                            </div>
                        </section>
                    </template>

                    {{-- Empty sensor cards: every sensor, its unit and safe range, no value yet --}}
                    <template x-if="!hasData">
                        <section class="card kpis" aria-label="Sensors waiting for data">
                            <template x-for="s in sensorPlaceholders" :key="s.key">
                                <article class="kpi is-empty">
                                    <h3 class="kpi-name" x-text="s.nama"></h3>
                                    <div class="kpi-value">
                                        <span class="kpi-num" aria-label="No value yet">—</span>
                                        <span class="kpi-unit" x-text="s.satuan"></span>
                                    </div>
                                    <div class="kpi-range">No reading yet · normal <span x-text="s.rangeTxt"></span></div>
                                    <div class="kpi-foot">
                                        <span class="kpi-delta">Trend appears after 2 trials</span>
                                    </div>
                                </article>
                            </template>
                        </section>
                    </template>

                    {{-- Status --}}
                    <template x-if="hasData">
                        <section class="card status" :class="{ 'is-bad': !statusBaik }" aria-label="Water quality status">
                            <div class="status-main">
                                <div class="status-eyebrow">Water status</div>
                                <div class="status-line">
                                    <span class="status-label" x-text="statusBaik ? 'Good' : 'Poor'"></span>
                                    <span class="status-summary" x-text="statusSummary"></span>
                                </div>
                                <div class="status-meta">Trial <span x-text="curNoPad"></span> · <span x-text="cur?.tanggal"></span>, <span x-text="cur?.jam"></span> WIB</div>
                            </div>
                            <button type="button" class="btn-outline btn status-action" @click="openDetail(cur.no)">View trial details</button>
                        </section>
                    </template>

                    {{-- Sensor KPIs --}}
                    <template x-if="hasData">
                        <section id="sensor" class="card kpis" :class="{ 'is-syncing': sync === 'loading' }" aria-label="Latest sensor readings">
                            <template x-for="s in sensorCards" :key="s.key">
                                <article class="kpi" :class="{ 'is-bad': s.isBad }">
                                    <span class="kpi-icon" aria-hidden="true">
                                        <template x-if="s.key === 'ph'"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 2v7.527a2 2 0 0 1-.211.896L4.72 20.55a1 1 0 0 0 .9 1.45h12.76a1 1 0 0 0 .9-1.45l-5.069-10.127A2 2 0 0 1 14 9.527V2"/><path d="M8.5 2h7"/><path d="M7 16h10"/></svg></template>
                                        <template x-if="s.key === 'tds'"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 6c.6.5 1.2 1 2.5 1C7 7 7 5 9.5 5c2.6 0 2.4 2 5 2 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1"/><path d="M2 12c.6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 2.6 0 2.4 2 5 2 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1"/><path d="M2 18c.6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 2.6 0 2.4 2 5 2 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1"/></svg></template>
                                        <template x-if="s.key === 'kekeruhan'"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.5 19H9a7 7 0 1 1 6.71-9h1.79a4.5 4.5 0 1 1 0 9Z"/></svg></template>
                                        <template x-if="s.key === 'suhu'"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 4v10.54a4 4 0 1 1-4 0V4a2 2 0 0 1 4 0Z"/></svg></template>
                                    </span>
                                    <h3 class="kpi-name" x-text="s.nama"></h3>
                                    <div class="kpi-value">
                                        <span class="kpi-num" x-countup="entered ? s.valTxt : null"></span>
                                        <span class="kpi-unit" x-text="s.satuan"></span>
                                    </div>
                                    <div class="kpi-range">
                                        <template x-if="s.isBad"><strong>Out of range ·</strong></template>
                                        <span x-text="(s.isBad ? 'normal ' : 'Normal ') + s.rangeTxt"></span>
                                    </div>
                                    <div class="kpi-foot">
                                        <span class="kpi-delta"><span x-text="s.deltaTxt"></span> <span x-text="s.deltaWord"></span></span>
                                        <div class="spark" role="img" :aria-label="s.sparkAria" :data-x0="s.sparkX0" :data-x1="s.dotLeft" :data-n="s.sparkN" x-effect="replayDraw($el, chartRev)">
                                            <svg viewBox="0 0 100 40" preserveAspectRatio="none" aria-hidden="true">
                                                <polyline class="spark-line" :points="s.spark" fill="none" stroke-width="2" vector-effect="non-scaling-stroke" stroke-linejoin="round" stroke-linecap="round"/>
                                            </svg>
                                            <span class="spark-dot" aria-hidden="true" x-show="!s.isEmpty" :style="{ left: s.dotLeft + '%', top: s.dotTop + '%', '--x': s.dotLeft }"></span>
                                        </div>
                                    </div>
                                </article>
                            </template>
                        </section>
                    </template>

                    {{-- DHT11: suhu ruang & kelembapan, pembanding suhu air. Tidak ikut menilai kualitas air. --}}
                    <template x-if="hasData && ambien">
                        <section id="ambien" class="card kpis kpis-ambien" aria-label="Room conditions (DHT11)">
                            <article class="kpi" :class="{ 'is-empty': ambien.ruangTxt === '—' }">
                                <h3 class="kpi-name">Room temperature</h3>
                                <div class="kpi-value">
                                    <span class="kpi-num" x-text="ambien.ruangTxt"></span>
                                    <span class="kpi-unit">°C</span>
                                </div>
                                <div class="kpi-range" x-text="ambien.adaDht ? (ambien.rentangAir ? 'Water normal ' + ambien.rentangAir : 'DHT11') : 'DHT11 not reporting'"></div>
                            </article>
                            <article class="kpi" :class="{ 'is-empty': ambien.lembapTxt === '—' }">
                                <h3 class="kpi-name">Humidity</h3>
                                <div class="kpi-value">
                                    <span class="kpi-num" x-text="ambien.lembapTxt"></span>
                                    <span class="kpi-unit">%</span>
                                </div>
                                <div class="kpi-range" x-text="ambien.adaDht ? 'DHT11 · accuracy ±5 %' : 'DHT11 not reporting'"></div>
                            </article>
                            <article class="kpi" :class="{ 'is-empty': ambien.selisihTxt === '—', 'is-bad': ambien.selisihBad }">
                                <h3 class="kpi-name">Water vs room</h3>
                                <div class="kpi-value">
                                    <span class="kpi-num" x-text="ambien.selisihTxt"></span>
                                    <span class="kpi-unit">°C</span>
                                </div>
                                <div class="kpi-range" x-text="ambien.selisihNote"></div>
                            </article>
                        </section>
                    </template>

                    {{-- Grafik sensor (laptop): mengisi sisa tinggi layar --}}
                    <template x-if="!hasData">
                        <section class="card chart-card chart-empty dash-chart only-desktop" aria-label="Sensor chart, no data yet">
                            <div class="chart-empty-plot">
                                <svg class="chart-empty-wave" viewBox="0 0 400 60" preserveAspectRatio="none" aria-hidden="true"><path d="M0 30c33 0 33-16 66-16s33 16 67 16 33-16 66-16 33 16 67 16 33-16 67-16 33 16 67 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-dasharray="6 8"/></svg>
                                <div class="chart-empty-text">
                                    <strong>No data to chart yet</strong>
                                    <span x-text="activeTrial ? 'Sync after the device sends its first reading.' : 'Readings are plotted here once a trial has data.'"></span>
                                </div>
                            </div>
                        </section>
                    </template>
                    <template x-if="hasData">
                        <section class="card chart-card dash-chart only-desktop" :class="{ 'is-syncing': sync === 'loading' }" :aria-label="sampleLabel + ' sensor chart'">
                            <div class="section-head">
                                <h2 class="section-title"><span x-text="sampleLabel"></span> Readings</h2>
                                <div class="segmented geser geser-filter geser-sensor" role="group" aria-label="Select sensor"
                                         :class="{ 'is-dragging': geserAktif === 'sensor' }" :style="{ '--pos': sensorPos, '--n': sensorList.length }"
                                         @pointerdown="geserMulai($event, 'sensor')" @pointermove="geserJalan($event)" @pointerup="geserSelesai(false)" @pointercancel="geserSelesai(true)" @click.capture="geserKlik($event)">
                                        <span class="lensa" aria-hidden="true"></span>
                                        <template x-for="(s, i) in sensorList" :key="s.key">
                                            <button type="button" class="seg btn" :class="{ near: Math.round(sensorPos) === i }" :aria-pressed="(Math.round(sensorPos) === i).toString()" @click="pilihSensor(s.key)" x-text="s.nama"></button>
                                        </template>
                                    </div>
                            </div>
                            @include('dashboard.chart-grid', ['sumber' => 'dashCharts', 'semua' => 'false'])
                        </section>
                    </template>

                    {{-- History & evaluation call to action --}}
                    <template x-if="hasData">
                        <section class="card cta" aria-label="Evaluation summary">
                            <div class="cta-stats">
                                <span class="cta-title">Evaluation of <span x-text="total"></span> trials</span>
                                <span class="cta-stat ok"><span class="dot dot-ok" aria-hidden="true"></span><span x-text="baikCount"></span> good</span>
                                <span class="cta-stat bad"><span class="diamond" aria-hidden="true"></span><span x-text="burukCount"></span> poor</span>
                                <span class="sync-info">Pass rate <span x-text="pct"></span>%</span>
                            </div>
                            <div class="cta-actions only-desktop">
                                <a href="#grafik" class="btn-outline btn" @click.prevent="go('grafik', 'grafik', null)">View chart</a>
                                <a href="#riwayat-page" class="btn-soft btn" @click.prevent="go('riwayat', 'riwayat', null)">Open history
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg>
                                </a>
                            </div>
                        </section>
                    </template>
                </div>
            </template>
