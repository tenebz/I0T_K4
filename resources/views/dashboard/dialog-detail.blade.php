    {{-- ============ DIALOG DETAIL ============ --}}
    <template x-if="d">
        <div class="overlay" @keydown="dialogKey($event)" @click.self="closeDetail()">
            <div id="dialog-detail" class="dialog" role="dialog" aria-modal="true" aria-labelledby="judul-detail" tabindex="-1">
                <div class="dialog-head">
                    <div>
                        <div class="dialog-eyebrow"><span x-text="sampleLabel"></span> · <span x-text="d.tanggal"></span>, <span x-text="d.jam"></span> WIB</div>
                        <h2 id="judul-detail" class="dialog-title">Trial <span x-text="d.noPad"></span></h2>
                    </div>
                    <div class="dialog-head-right">
                        <template x-if="d.baik">
                            <span class="tag tag-ok xl"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>GOOD</span>
                        </template>
                        <template x-if="!d.baik">
                            <span class="tag tag-bad xl"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" aria-hidden="true"><path d="M12 6v8"/><path d="M12 18h.01"/></svg>POOR</span>
                        </template>
                        <button type="button" class="btn-close btn" aria-label="Close details" @click="closeDetail()"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg></button>
                    </div>
                </div>
                <div class="detail-grid">
                    <template x-for="x in d.rows" :key="x.key">
                        <div class="detail-item" :class="{ bad: x.lv === 'bad' }">
                            <div class="detail-item-head"><span class="detail-name" x-text="x.nama"></span><span class="detail-status" :class="x.lv" x-text="x.status"></span></div>
                            <div class="detail-val" x-text="x.val"></div>
                            <div class="detail-range">Normal <span x-text="x.range"></span></div>
                        </div>
                    </template>
                </div>
                <div class="detail-eval">
                    <div class="detail-eval-label">Automatic evaluation</div>
                    <div class="detail-eval-text" x-text="d.evaluasi"></div>
                </div>
                <div class="dialog-foot">
                    <div class="pager">
                        <button type="button" class="btn-outline btn" @click="stepDetail(-1)" :disabled="d.noPrev">‹ Previous</button>
                        <button type="button" class="btn-outline btn" @click="stepDetail(1)" :disabled="d.noNext">Next ›</button>
                    </div>
                    <button type="button" class="btn-primary sm btn" @click="closeDetail()">Close</button>
                </div>
            </div>
        </div>
    </template>
