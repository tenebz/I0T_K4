    {{-- ============ SETTINGS: tema & ketebalan kartu/sidebar (tersimpan di browser) ============ --}}
    <template x-if="settingsOpen">
        <section id="settings-panel" class="settings-panel" :class="{ 'beside-sidebar': sidebarOpen, 'beside-mini': sidebarMini }" role="dialog" aria-labelledby="settings-title"
                 @keydown.escape.window="closeSettings(true)" @click.outside="if (!$event.target.closest('.settings-btn')) closeSettings(false)">
            <div class="settings-head">
                <h2 id="settings-title" class="settings-title">Display settings</h2>
                <button type="button" class="toast-close" @click="closeSettings(true)" aria-label="Close settings">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="settings-body">
                <div>
                    <div id="setting-theme-label" class="setting-label">Theme</div>
                    <div class="segmented geser" role="group" aria-labelledby="setting-theme-label"
                         :class="{ 'is-dragging': geserAktif === 'tema' }" :style="{ '--pos': themePos, '--n': themeOptions.length }"
                         @pointerdown="geserMulai($event, 'tema')" @pointermove="geserJalan($event)" @pointerup="geserSelesai(false)" @pointercancel="geserSelesai(true)" @click.capture="geserKlik($event)">
                        <span class="lensa" aria-hidden="true"></span>
                        <template x-for="(t, i) in themeOptions" :key="t.id">
                            <button type="button" class="seg btn" :class="{ near: Math.round(themePos) === i }" :aria-pressed="(prefs.theme === t.id).toString()" @click="setPref('theme', t.id)" x-text="t.label"></button>
                        </template>
                    </div>
                    <p class="setting-hint" x-text="systemThemeHint()"></p>
                </div>
                <div>
                    <label for="setting-card" class="setting-label"><span>Card opacity</span><span class="setting-value" x-text="prefs.card + '%'"></span></label>
                    <input id="setting-card" type="range" min="40" max="100" step="1" :value="prefs.card" @input="setPref('card', +$event.target.value)">
                </div>
                <div>
                    <label for="setting-sidebar" class="setting-label"><span>Sidebar opacity</span><span class="setting-value" x-text="prefs.sidebar + '%'"></span></label>
                    <input id="setting-sidebar" type="range" min="40" max="100" step="1" :value="prefs.sidebar" @input="setPref('sidebar', +$event.target.value)">
                    <p class="setting-hint">Lower values let more of the background show through. 100% is fully solid.</p>
                </div>
                <div class="settings-foot">
                    <span>Saved on this device</span>
                    <button type="button" class="link-btn" @click="resetPrefs()">Reset to default</button>
                </div>
            </div>
        </section>
    </template>
