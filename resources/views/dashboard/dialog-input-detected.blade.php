    {{-- ============ INPUT DETECTED MODAL ============ --}}
    <template x-if="showInputDetected && entered">
        <div class="overlay" @click.self.prevent @keydown.escape="dismissTrialPrompt()">
            <div class="dialog" role="dialog" aria-modal="true" aria-labelledby="judul-input-detected" tabindex="-1" style="width: 480px">
                <div class="dialog-head" style="border-bottom: none; padding-bottom: 0">
                    <div style="width: 100%; text-align: center">
                        <div style="margin: 0 auto 16px; width: 72px; height: 72px; border-radius: 22px; background: var(--primary-soft); color: var(--primary); display: flex; align-items: center; justify-content: center">
                            <svg width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2.7s-6 6.6-6 11.3a6 6 0 0 0 12 0c0-4.7-6-11.3-6-11.3z"/></svg>
                        </div>
                        <template x-if="!trialPromptManual">
                            <div class="chip chip-online" style="margin-bottom: 12px"><span class="dot dot-ok" aria-hidden="true"></span>Input Detected</div>
                        </template>
                        <h2 id="judul-input-detected" class="dialog-title" style="font-size: 20px" x-text="trialPromptManual ? 'Start a new trial' : 'IoT sensor detected water'">IoT sensor detected water</h2>
                        <p class="page-sub" style="margin-top: 8px">Enter a trial name to start a new trial session.</p>
                    </div>
                </div>
                <div style="padding: 16px 26px 22px">
                    <label for="trial-name-input" style="font-size: 14px; font-weight: 700; color: var(--text-2); display: block; margin-bottom: 6px">Trial Name</label>
                    <input id="trial-name-input" type="text" x-model="trialNameInput" placeholder="e.g. Morning Drinking Water Test" @keydown.enter="submitTrialName()"
                        style="width: 100%; height: 44px; padding: 0 14px; border: 1px solid var(--input-line); border-radius: 10px; font-size: 15px; color: var(--text); background: var(--bg)">
                    <template x-if="trialNameError">
                        <p style="color: var(--bad); font-size: 13px; margin: 6px 0 0" x-text="trialNameError"></p>
                    </template>
                    <button type="button" class="btn-primary btn" style="width: 100%; margin-top: 14px; justify-content: center" :class="{ 'is-loading': trialStarting }" :aria-busy="trialStarting.toString()" @click="submitTrialName()" :disabled="trialStarting">
                        <template x-if="trialStarting">
                            <span style="display: contents">
                                <svg class="spin" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M21 12a9 9 0 1 1-6.2-8.55"/></svg>
                                <span>Starting…</span>
                            </span>
                        </template>
                        <template x-if="!trialStarting">
                            <span>Start Trial</span>
                        </template>
                    </button>
                    <button type="button" class="btn-outline btn" style="width: 100%; margin-top: 10px" @click="dismissTrialPrompt()" :disabled="trialStarting">Not now</button>
                </div>
            </div>
        </div>
    </template>
