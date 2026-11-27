            {{-- ============ VIEW: EVALUATION (completed trial sessions) ============ --}}
            <template x-if="view === 'evaluasi'">
                <div class="view" :class="viewClass">
                    <section id="evaluasi-page" class="card eval" aria-label="Trial history by sample">
                        <div class="section-head">
                            <div>
                                <h2 class="section-title sm">Drinking Water Trial History</h2>
                                <p class="section-sub">Each completed trial is shown with its average sensor readings.</p>
                            </div>
                            <button type="button" class="btn-outline btn btn-refresh" :class="{ 'is-loading': historyLoading }" @click="refreshHistory()" :disabled="historyLoading" :aria-busy="historyLoading.toString()">
                                <svg class="refresh-icon" :class="{ spin: historyLoading }" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a9 9 0 1 1-2.64-6.36"/><path d="M21 3v6h-6"/></svg>
                                <span x-text="historyLoading ? 'Refreshing…' : 'Refresh'">Refresh</span>
                            </button>
                        </div>

                        <template x-if="completedTrials.length === 0">
                            <div class="empty" style="border-top: none">
                                <div class="empty-title">No completed trials yet</div>
                                <div class="empty-text">Trials appear here after you use "End This Trial".</div>
                            </div>
                        </template>

                        <template x-if="completedTrials.length > 0">
                            <div class="table-wrap">
                                <table class="table">
                                    <thead>
                                    <tr>
                                        <th scope="col">Trial Name</th>
                                        <th scope="col">Time Range</th>
                                        <th scope="col" class="num">Trial Count</th>
                                        <th scope="col" class="num">Avg. pH</th>
                                        <th scope="col" class="num">Avg. TDS (ppm)</th>
                                        <th scope="col" class="num">Avg. Turbidity (NTU)</th>
                                        <th scope="col" class="num">Avg. Temperature (°C)</th>
                                        <th scope="col">Status</th>
                                        <th scope="col" class="col-actions"><span class="sr-only">Actions</span></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <template x-for="t in completedTrials" :key="t.id">
                                        <tr @click="openTrialDetail(t)">
                                            <td><button type="button" class="row-btn" x-text="t.name"></button></td>
                                            <td class="cell-date">
                                                <span style="color: inherit" x-text="t.started_at"></span>
                                                <span> → <span x-text="t.ended_at"></span></span>
                                            </td>
                                            <td class="num"><strong x-text="t.jumlah_percobaan"></strong></td>
                                            <td class="num"><span class="cell" :class="trialAvgClass('ph', t)" x-text="avgTxt(t, 'ph', 1)"></span></td>
                                            <td class="num"><span class="cell" :class="trialAvgClass('tds', t)" x-text="avgTxt(t, 'tds', 0)"></span></td>
                                            <td class="num"><span class="cell" :class="trialAvgClass('kekeruhan', t)" x-text="avgTxt(t, 'kekeruhan', 1)"></span></td>
                                            <td class="num"><span class="cell" :class="trialAvgClass('suhu', t)" x-text="avgTxt(t, 'suhu', 1)"></span></td>
                                            <td>
                                                <template x-if="trialStatus(t) === 'good'">
                                                    <span class="tag tag-ok lg"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>Good</span>
                                                </template>
                                                <template x-if="trialStatus(t) === 'poor'">
                                                    <span class="tag tag-bad lg"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" aria-hidden="true"><path d="M12 6v8"/><path d="M12 18h.01"/></svg>Poor</span>
                                                </template>
                                                <template x-if="trialStatus(t) === 'none'">
                                                    <span class="tag tag-muted lg">No readings</span>
                                                </template>
                                            </td>
                                            <td class="col-actions">
                                                <button type="button" class="btn-delete btn" @click.stop="askDeleteTrial(t)" :aria-label="'Delete trial ' + t.name"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/></svg></button>
                                            </td>
                                        </tr>
                                    </template>
                                    </tbody>
                                </table>
                            </div>
                        </template>
                    </section>
                </div>
            </template>
