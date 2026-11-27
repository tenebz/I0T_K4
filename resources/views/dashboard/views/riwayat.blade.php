            {{-- ============ VIEW: HISTORY (trials of the active session) ============ --}}
            <template x-if="view === 'riwayat'">
                <div class="view" :class="viewClass">
                    <section id="riwayat-page" class="card eval" aria-label="Trial history">
                        <div class="section-head">
                            <div>
                                <h2 class="section-title sm">Trial list
                                    <template x-if="activeTrial">
                                        <span style="color: var(--body-muted)"> — <span x-text="activeTrial.name"></span></span>
                                    </template>
                                </h2>
                                <p class="section-sub">Click a row to open trial details. New trials are added when you sync.</p>
                            </div>
                            <div class="segmented" role="group" aria-label="Filter by status">
                                <template x-for="f in filters" :key="f.id">
                                    <button type="button" class="seg lg btn" :aria-pressed="(filter === f.id).toString()" @click="filter = f.id">
                                        <span x-text="f.label"></span><span class="seg-count" x-text="f.count"></span>
                                    </button>
                                </template>
                            </div>
                        </div>

                        <div class="stats">
                            <div class="stat"><div class="stat-label">Total trials</div><div class="stat-num" x-text="total"></div></div>
                            <div class="stat"><div class="stat-label ok"><span class="dot dot-ok" aria-hidden="true"></span>Good</div><div class="stat-num" x-text="baikCount"></div></div>
                            <div class="stat"><div class="stat-label bad"><span class="diamond" aria-hidden="true"></span>Poor</div><div class="stat-num" x-text="burukCount"></div></div>
                            <div class="stat">
                                <div class="stat-label">Eligibility / Pass rate</div>
                                <div class="stat-bar">
                                    <span class="stat-num" style="margin: 0"><span x-text="pct"></span>%</span>
                                    <span class="bar bar-grow" data-x0="0" data-x1="96" data-n="6" x-effect="replayDraw($el, chartRev)" role="img" :aria-label="'Pass rate ' + pct + ' percent'"><span :style="{ width: pct + '%' }"></span></span>
                                </div>
                            </div>
                        </div>

                        <template x-if="q">
                            <div class="search-note">
                                <span>Showing <span x-text="rows.length"></span> of <span x-text="total"></span> trials for "<span x-text="query"></span>"</span>
                                <button type="button" class="link-btn" @click="query = ''">Clear search</button>
                            </div>
                        </template>

                        <div class="table-wrap">
                            <table class="table marked" x-effect="lanjutkanBaris(rows.length)">
                                <thead>
                                <tr>
                                    <th scope="col">Trial No.</th>
                                    <th scope="col">Date &amp; Time</th>
                                    <template x-for="h in sensorHeaders" :key="h.key">
                                        <th scope="col" class="num" x-text="h.label"></th>
                                    </template>
                                    <th scope="col">Status</th>
                                    <th scope="col">Evaluation</th>
                                </tr>
                                </thead>
                                <tbody>
                                <template x-for="r in rowsTampil" :key="r.no">
                                    <tr @click="openDetail(r.no)">
                                        <td><button type="button" class="row-btn" :id="'btn-percobaan-' + r.no" :aria-label="'Open details for trial ' + r.no">Trial <span x-text="r.noPad"></span></button></td>
                                        <td class="cell-date"><span style="color: inherit" x-text="r.tanggal"></span> <span x-text="'· ' + r.jam"></span></td>
                                        <template x-for="h in sensorHeaders" :key="h.key">
                                            <td class="num"><span class="cell" :class="r.cells[h.key].cls"><span x-text="r.cells[h.key].val"></span><span class="cell-mark" x-text="r.cells[h.key].mark"></span></span></td>
                                        </template>
                                        <td style="white-space: nowrap">
                                            <template x-if="r.baik">
                                                <span class="tag tag-ok lg"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>Good</span>
                                            </template>
                                            <template x-if="!r.baik">
                                                <span class="tag tag-bad lg"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" aria-hidden="true"><path d="M12 6v8"/><path d="M12 18h.01"/></svg>Poor</span>
                                            </template>
                                        </td>
                                        <td class="cell-eval" x-text="r.ringkas"></td>
                                    </tr>
                                </template>
                                </tbody>
                            </table>
                            <template x-if="total === 0">
                                <div class="empty">
                                    <div class="empty-title">No trials recorded yet</div>
                                    <div class="empty-text" x-text="activeTrial ? 'Trials appear here once the device sends readings for “' + activeTrial.name + '” and you sync.' : 'Start a trial from the Dashboard; each reading the device sends becomes a row here.'"></div>
                                    <template x-if="!activeTrial">
                                        <button type="button" class="btn-outline sm btn" @click="openTrialPrompt()">Start a trial</button>
                                    </template>
                                    <template x-if="activeTrial">
                                        <button type="button" class="btn-outline sm btn" :class="{ 'is-loading': sync === 'loading' }" @click="doSync()" :disabled="syncDisabled" :aria-busy="(sync === 'loading').toString()" x-text="sync === 'loading' ? 'Syncing…' : 'Sync now'">Sync now</button>
                                    </template>
                                </div>
                            </template>
                            <template x-if="total > 0 && rows.length === 0">
                                <div class="empty">
                                    <div class="empty-title">No matching trials</div>
                                    <div class="empty-text">Try another keyword or change the status filter.</div>
                                    <button type="button" class="btn-outline sm btn" @click="clearAll()">Clear search &amp; filters</button>
                                </div>
                            </template>
                        </div>
                        <p class="footnote">Cell legend: <span class="key bad">↑ / ↓ out of range</span> · <span class="key warn">~ near limit</span> · A trial is Poor when any parameter is outside its safe range.</p>
                    </section>
                </div>
            </template>
