            <div id="ringkasan" class="page-head">
                <div>
                    <h1 id="judul-view" class="page-title" :class="{ 'title-home': view === 'dashboard' }" tabindex="-1" x-text="viewTitle"></h1>
                </div>
                <div class="head-actions">
                    <span class="sync-info">Last sync: <strong x-text="lastSync"></strong></span>
                    {{-- Sync dropdown button --}}
                    <div class="sync-dropdown" @click.outside="syncDropdownOpen = false" style="position: relative">
                        <button type="button" class="btn-primary btn btn-sync" :class="{ 'is-loading': sync === 'loading' }" @click="syncDropdownOpen = !syncDropdownOpen" :disabled="syncDisabled" :aria-busy="(sync === 'loading').toString()" :aria-expanded="syncDropdownOpen.toString()" aria-haspopup="menu" style="gap: 6px">
                            <svg class="sync-icon" :class="{ spin: sync === 'loading' }" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a9 9 0 1 1-2.64-6.36"/><path d="M21 3v6h-6"/></svg>
                            <span x-text="sync === 'loading' ? 'Syncing…' : 'Sync'">Sync</span>
                            <svg class="chev" :class="{ open: syncDropdownOpen }" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                        </button>
                        <template x-if="syncDropdownOpen">
                            <div class="popover pop" style="right: 0; top: 52px; width: 220px; z-index: 20" role="menu">
                                <button type="button" class="notif-item" role="menuitem" @click="doSync(); syncDropdownOpen = false" :disabled="sync === 'loading'">
                                    <span class="notif-icon ok" aria-hidden="true" style="width: 32px; height: 32px">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 1 1-2.64-6.36"/><path d="M21 3v6h-6"/></svg>
                                    </span>
                                    <span style="min-width: 0">
                                        <span class="notif-title">Sync now</span>
                                        <span class="notif-sub">Fetch the latest readings</span>
                                    </span>
                                </button>
                                <template x-if="!activeTrial">
                                    <button type="button" class="notif-item only-phone" role="menuitem" @click="syncDropdownOpen = false; openTrialPrompt()">
                                        <span class="notif-icon ok" aria-hidden="true" style="width: 32px; height: 32px">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                                        </span>
                                        <span style="min-width: 0">
                                            <span class="notif-title">Start a trial</span>
                                            <span class="notif-sub">Name a sample and begin recording</span>
                                        </span>
                                    </button>
                                </template>
                                <template x-if="activeTrial">
                                    <button type="button" class="notif-item" role="menuitem" @click="endTrial(); syncDropdownOpen = false">
                                        <span class="notif-icon bad" aria-hidden="true" style="width: 32px; height: 32px">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
                                        </span>
                                        <span style="min-width: 0">
                                            <span class="notif-title">End This Trial</span>
                                            <span class="notif-sub">Close the active trial</span>
                                        </span>
                                    </button>
                                </template>
                            </div>
                        </template>
                    </div>
                </div>
            </div>


            {{-- Device powered-off banner --}}
            <template x-if="showPowerOff">
                <div class="banner banner-plain" role="status">
                    <span class="banner-icon" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M12 3v8"/><path d="M6.3 6.3a8 8 0 1 0 11.4 0"/></svg></span>
                    <div class="banner-body">
                        <div class="banner-title">Device is turned off. Sensors are not reading data.</div>
                        <div class="banner-text" x-text="hasData ? 'Values below are the last reading (' + lastSync + '). Sync becomes available again once the device is on.' : 'Turn the device on to start reading water samples. Sync becomes available once it is on.'"></div>
                    </div>
                    <button type="button" class="btn-primary sm btn" @click="togglePower()">Turn on device</button>
                </div>
            </template>
