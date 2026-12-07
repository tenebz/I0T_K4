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
                                </div>
                                <div class="controls">
                                    <div class="segmented geser geser-filter geser-sensor" x-show="single" role="group" aria-label="Select sensor"
                                         :class="{ 'is-dragging': geserAktif === 'sensor' }" :style="{ '--pos': sensorPos, '--n': sensorList.length }"
                                         @pointerdown="geserMulai($event, 'sensor')" @pointermove="geserJalan($event)" @pointerup="geserSelesai(false)" @pointercancel="geserSelesai(true)" @click.capture="geserKlik($event)">
                                        <span class="lensa" aria-hidden="true"></span>
                                        <template x-for="(s, i) in sensorList" :key="s.key">
                                            <button type="button" class="seg btn" :class="{ near: Math.round(sensorPos) === i }" :aria-pressed="(Math.round(sensorPos) === i).toString()" @click="pilihSensor(s.key)" x-text="s.nama"></button>
                                        </template>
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
                            @include('dashboard.chart-grid')
                        </section>
                    </template>

                </div>
            </template>
