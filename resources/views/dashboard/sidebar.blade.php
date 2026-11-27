        {{-- ============ SIDEBAR (kolom di laptop, laci di HP/tablet) ============ --}}
        <template x-if="sidebarOpen">
            <div class="drawer-backdrop" aria-hidden="true" @click="sidebarOpen = false" @keydown.escape.window="if (!isWide()) sidebarOpen = false"></div>
        </template>
        <template x-if="sidebarOpen">
            <nav class="sidebar" :class="{ mini: sidebarMini }" aria-label="Main menu">
                <template x-for="n in navs" :key="n.id">
                    <div class="nav-wrap">
                        <span x-show="n.active" class="nav-indicator" aria-hidden="true"></span>
                        <a class="nav" :class="{ active: n.active }" :href="'#' + n.id" :title="sidebarMini ? n.label : null" @click.prevent="pickNav(n)" :aria-current="n.active ? 'page' : 'false'">
                            <svg x-show="n.icon === 'dash'" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 12l4-3"/><path d="M7 15h10"/></svg>
                            <svg x-show="n.icon === 'chart'" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3v18h18"/><path d="m7 15 4-5 3 3 5-7"/></svg>
                            <svg x-show="n.icon === 'history'" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/><path d="M12 7v5l3 2"/></svg>
                            <svg x-show="n.icon === 'table'" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 4h6a1 1 0 0 1 1 1v1H8V5a1 1 0 0 1 1-1z"/><path d="M8 5H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><path d="m9 14 2 2 4-4"/></svg>
                            <svg x-show="n.icon === 'sync'" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a9 9 0 0 1-15.5 6.2"/><path d="M3 12A9 9 0 0 1 18.5 5.8"/><path d="M18.5 2v4h-4"/><path d="M5.5 22v-4h4"/></svg>
                            <span class="nav-label" x-text="n.label"></span>
                            <template x-if="n.badge">
                                <span class="nav-badge" x-text="n.badge" :aria-label="n.badge + ' poor trials'"></span>
                            </template>
                        </a>
                    </div>
                </template>

                <div class="sidebar-foot">
                    <section class="device-box" aria-label="Status perangkat">
                        <h2><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="5" width="14" height="14" rx="2"/><rect x="9" y="9" width="6" height="6" rx="1"/><path d="M9 2v3M15 2v3M9 19v3M15 19v3M2 9h3M2 15h3M19 9h3M19 15h3"/></svg>Status perangkat</h2>
                        <ul>
                            <li><span class="dot" :class="serverOk ? 'dot-ok' : 'dot-offline'" aria-hidden="true"></span><span>Server: <strong x-text="serverOk ? 'Terhubung' : 'Terputus'"></strong></span></li>
                            <li><span class="dot" :class="showOnline ? 'dot-ok' : 'dot-offline'" aria-hidden="true"></span><span>ESP32: <strong x-text="deviceStatus"></strong></span></li>
                        </ul>
                        <p>Sample: <strong x-text="activeTrial ? activeTrial.name : '—'" :title="activeTrial ? activeTrial.name : 'No active trial'"></strong></p>
                        <template x-if="!online || !cur">
                            <p x-text="'Menunggu telemetri dari ' + device.nama + '.'"></p>
                        </template>
                        <p class="device-last">Data terakhir: <strong x-text="dataTerakhir"></strong></p>
                    </section>
                    <button type="button" class="nav settings-btn" x-ref="settingsBtn" @click="toggleSettings()" :aria-expanded="settingsOpen.toString()" aria-controls="settings-panel">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .34 1.87l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.7 1.7 0 0 0-1.87-.34 1.7 1.7 0 0 0-1.04 1.56V21a2 2 0 1 1-4 0v-.09a1.7 1.7 0 0 0-1.1-1.56 1.7 1.7 0 0 0-1.87.34l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.7 1.7 0 0 0 .34-1.87 1.7 1.7 0 0 0-1.56-1.04H3a2 2 0 1 1 0-4h.09a1.7 1.7 0 0 0 1.56-1.1 1.7 1.7 0 0 0-.34-1.87l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.7 1.7 0 0 0 1.87.34H9a1.7 1.7 0 0 0 1-1.56V3a2 2 0 1 1 4 0v.09a1.7 1.7 0 0 0 1 1.56 1.7 1.7 0 0 0 1.87-.34l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.7 1.7 0 0 0-.34 1.87V9a1.7 1.7 0 0 0 1.56 1H21a2 2 0 1 1 0 4h-.09a1.7 1.7 0 0 0-1.56 1z"/></svg>
                        <span class="nav-label">Settings</span>
                    </button>
                </div>
            </nav>
        </template>
