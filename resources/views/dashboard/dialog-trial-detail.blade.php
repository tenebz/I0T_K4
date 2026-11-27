    {{-- ============ TRIAL DETAIL DIALOG ============ --}}
    <template x-if="trialDetail">
        <div class="overlay" @click.self="trialDetail = null">
            <div class="dialog" role="dialog" aria-modal="true" tabindex="-1" style="max-width: 900px">
                <div class="dialog-head">
                    <div>
                        <div class="dialog-eyebrow">Completed Trial</div>
                        <h2 class="dialog-title" x-text="trialDetail.name"></h2>
                    </div>
                    <div class="dialog-head-right">
                        <template x-if="trialStatus(trialDetail) === 'good'">
                            <span class="tag tag-ok xl">GOOD</span>
                        </template>
                        <template x-if="trialStatus(trialDetail) === 'poor'">
                            <span class="tag tag-bad xl">POOR</span>
                        </template>
                        <template x-if="trialStatus(trialDetail) === 'none'">
                            <span class="tag tag-muted xl">NO READINGS</span>
                        </template>
                        <button type="button" class="btn-close btn" aria-label="Close" @click="trialDetail = null"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg></button>
                    </div>
                </div>
                <div class="detail-eval" style="margin-top: 0">
                    <div class="detail-eval-label">Average Results</div>
                    <div class="detail-grid" style="padding: 12px 0">
                        <div class="detail-item" :class="{ bad: trialAvgClass('ph', trialDetail) === 'bad' }">
                            <div class="detail-item-head"><span class="detail-name">pH</span><span class="detail-status" :class="trialAvgClass('ph', trialDetail)" x-text="avgStatus('ph', trialDetail)"></span></div>
                            <div class="detail-val" x-text="avgTxt(trialDetail, 'ph', 1)"></div>
                        </div>
                        <div class="detail-item" :class="{ bad: trialAvgClass('tds', trialDetail) === 'bad' }">
                            <div class="detail-item-head"><span class="detail-name">TDS</span><span class="detail-status" :class="trialAvgClass('tds', trialDetail)" x-text="avgStatus('tds', trialDetail)"></span></div>
                            <div class="detail-val"><span x-text="avgTxt(trialDetail, 'tds', 0)"></span> ppm</div>
                        </div>
                        <div class="detail-item" :class="{ bad: trialAvgClass('kekeruhan', trialDetail) === 'bad' }">
                            <div class="detail-item-head"><span class="detail-name">Turbidity</span><span class="detail-status" :class="trialAvgClass('kekeruhan', trialDetail)" x-text="avgStatus('kekeruhan', trialDetail)"></span></div>
                            <div class="detail-val"><span x-text="avgTxt(trialDetail, 'kekeruhan', 1)"></span> NTU</div>
                        </div>
                        <div class="detail-item" :class="{ bad: trialAvgClass('suhu', trialDetail) === 'bad' }">
                            <div class="detail-item-head"><span class="detail-name">Temperature</span><span class="detail-status" :class="trialAvgClass('suhu', trialDetail)" x-text="avgStatus('suhu', trialDetail)"></span></div>
                            <div class="detail-val"><span x-text="avgTxt(trialDetail, 'suhu', 1)"></span> °C</div>
                        </div>
                    </div>
                </div>
                <div style="padding: 0 26px 12px">
                    <div class="stat-label" style="margin-bottom: 4px">Trial count: <strong x-text="trialDetail.jumlah_percobaan"></strong></div>
                    <div class="stat-label">Time range: <span x-text="trialDetail.started_at"></span> → <span x-text="trialDetail.ended_at"></span></div>
                </div>

                {{-- Trials recorded in this session --}}
                <template x-if="trialDetailLoading">
                    <div class="detail-loading" role="status">
                        <svg class="spin" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M21 12a9 9 0 1 1-6.2-8.55"/></svg>
                        <span>Loading readings…</span>
                    </div>
                </template>
                <template x-if="trialDetail.percobaan && trialDetail.percobaan.length > 0">
                    <div style="padding: 0 26px 16px">
                        <div class="detail-eval-label" style="margin-bottom: 10px">Trial History</div>
                        <div class="table-wrap" style="max-height: 320px; overflow-y: auto">
                            <table class="table marked">
                                <thead>
                                <tr>
                                    <th scope="col">No.</th>
                                    <th scope="col">Date &amp; Time</th>
                                    <th scope="col" class="num">pH</th>
                                    <th scope="col" class="num">TDS (ppm)</th>
                                    <th scope="col" class="num">Turbidity (NTU)</th>
                                    <th scope="col" class="num">Temperature (°C)</th>
                                    <th scope="col">Status</th>
                                </tr>
                                </thead>
                                <tbody>
                                <template x-for="p in trialPercobaanRows(trialDetail)" :key="p.no">
                                    <tr>
                                        <td x-text="'T' + p.noPad"></td>
                                        <td class="cell-date"><span style="color: inherit" x-text="p.tanggal"></span> <span x-text="'· ' + p.jam"></span></td>
                                        <td class="num"><span class="cell" :class="p.cells.ph.cls"><span x-text="p.cells.ph.val"></span><span class="cell-mark" x-text="p.cells.ph.mark"></span></span></td>
                                        <td class="num"><span class="cell" :class="p.cells.tds.cls"><span x-text="p.cells.tds.val"></span><span class="cell-mark" x-text="p.cells.tds.mark"></span></span></td>
                                        <td class="num"><span class="cell" :class="p.cells.kekeruhan.cls"><span x-text="p.cells.kekeruhan.val"></span><span class="cell-mark" x-text="p.cells.kekeruhan.mark"></span></span></td>
                                        <td class="num"><span class="cell" :class="p.cells.suhu.cls"><span x-text="p.cells.suhu.val"></span><span class="cell-mark" x-text="p.cells.suhu.mark"></span></span></td>
                                        <td style="white-space: nowrap">
                                            <template x-if="p.baik">
                                                <span class="tag tag-ok lg"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>Good</span>
                                            </template>
                                            <template x-if="!p.baik">
                                                <span class="tag tag-bad lg"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" aria-hidden="true"><path d="M12 6v8"/><path d="M12 18h.01"/></svg>Poor</span>
                                            </template>
                                        </td>
                                    </tr>
                                </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </template>
                <div class="dialog-foot">
                    <button type="button" class="btn-danger btn" @click="askDeleteTrial(trialDetail)"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/></svg><span>Delete trial</span></button>
                    <button type="button" class="btn-primary sm btn" @click="trialDetail = null">Close</button>
                </div>
            </div>
        </div>
    </template>
