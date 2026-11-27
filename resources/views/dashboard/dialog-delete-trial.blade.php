    {{-- ============ DELETE TRIAL CONFIRMATION ============ --}}
    <template x-if="trialToDelete">
        <div class="overlay overlay-top" @click.self="cancelDeleteTrial()" @keydown.escape.stop="cancelDeleteTrial()">
            <div class="dialog dialog-confirm" role="alertdialog" aria-modal="true" aria-labelledby="judul-hapus" aria-describedby="teks-hapus" tabindex="-1">
                <div class="confirm-body">
                    <span class="confirm-icon" aria-hidden="true"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/></svg></span>
                    <h2 id="judul-hapus" class="dialog-title">Delete “<span x-text="trialToDelete.name"></span>”?</h2>
                    <p id="teks-hapus" class="confirm-text" x-text="trialToDelete.jumlah_percobaan > 0
                        ? 'This permanently removes the trial and its ' + trialToDelete.jumlah_percobaan + (trialToDelete.jumlah_percobaan === 1 ? ' reading' : ' readings') + ' from Evaluation. This cannot be undone.'
                        : 'This permanently removes the trial from Evaluation. This cannot be undone.'"></p>
                </div>
                <div class="dialog-foot">
                    <button type="button" id="btn-batal-hapus" class="btn-outline btn" @click="cancelDeleteTrial()" :disabled="deletingTrial">Cancel</button>
                    <button type="button" class="btn-danger solid btn" :class="{ 'is-loading': deletingTrial }" @click="confirmDeleteTrial()" :disabled="deletingTrial" :aria-busy="deletingTrial.toString()">
                        <svg x-show="deletingTrial" class="spin" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M21 12a9 9 0 1 1-6.2-8.55"/></svg>
                        <span x-text="deletingTrial ? 'Deleting…' : 'Delete trial'">Delete trial</span>
                    </button>
                </div>
            </div>
        </div>
    </template>
