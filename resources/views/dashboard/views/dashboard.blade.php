            {{-- ============ VIEW: DASHBOARD ============ --}}
            <template x-if="view === 'dashboard'">
                <div class="view" :class="viewClass">

                    {{-- Empty state: no trial yet, or a trial with no readings yet --}}
                    <template x-if="!hasData">
                        <section class="card empty-state" aria-labelledby="empty-state-title">
                            <span class="empty-state-icon" aria-hidden="true">
                                <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2.7s-6 6.6-6 11.3a6 6 0 0 0 12 0c0-4.7-6-11.3-6-11.3z"/></svg>
                            </span>
                            <div class="empty-state-body">
                                <h2 id="empty-state-title" class="empty-state-title" x-text="activeTrial ? 'Waiting for the first reading' : 'No active trial'"></h2>
                                <p class="empty-state-text" x-text="emptyStateText"></p>
                            </div>
                            <div class="empty-state-actions">
                                <template x-if="!activeTrial">
                                    <button type="button" class="btn-primary btn" @click="openTrialPrompt()">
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
                                <div class="status-line">
                                    <span class="status-label" x-text="statusBaik ? 'Good' : 'Poor'"></span>
                                    <span class="status-summary" x-text="statusSummary"></span>
                                </div>
                                <div class="status-meta"><span x-text="sampleLabel"></span> · Trial <span x-text="curNoPad"></span> · <span x-text="cur?.tanggal"></span>, <span x-text="cur?.jam"></span> WIB · <span x-text="okCount"></span> of <span x-text="sensorList.length"></span> parameters normal</div>
                            </div>
                            <button type="button" class="btn-outline btn status-action" @click="openDetail(cur.no)">View trial details</button>
                        </section>
                    </template>

                    {{-- Sensor KPIs --}}
                    <template x-if="hasData">
                        <section id="sensor" class="card kpis" :class="{ 'is-syncing': sync === 'loading' }" aria-label="Latest sensor readings">
                            <template x-for="s in sensorCards" :key="s.key">
                                <article class="kpi" :class="{ 'is-bad': s.isBad }">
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
                                            <span class="spark-dot" aria-hidden="true" :style="{ left: s.dotLeft + '%', top: s.dotTop + '%', '--x': s.dotLeft }"></span>
                                        </div>
                                    </div>
                                </article>
                            </template>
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
                            <div class="cta-actions">
                                <a href="#grafik" class="btn-outline btn" @click.prevent="go('grafik', 'grafik', null)">View chart</a>
                                <a href="#riwayat-page" class="btn-soft btn" @click.prevent="go('riwayat', 'riwayat', null)">Open history
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg>
                                </a>
                            </div>
                        </section>
                    </template>
                </div>
            </template>
