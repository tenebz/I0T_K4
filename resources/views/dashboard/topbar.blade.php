    {{-- ============ TOP BAR ============ --}}
    <header class="topbar">
        <div class="topbar-lead" :class="{ mini: sidebarMini }">
            <a href="#" class="topbar-brand" @click.prevent="backToIntro()" aria-label="AquaSense — back to the opening screen">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M2.5 9c2.5 0 2.5 4.2 5 4.2S10 9 12 9s2.5 4.2 5 4.2S19.5 9 21.5 9" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    <path d="M2.5 15c2.5 0 2.5 4.2 5 4.2S10 15 12 15s2.5 4.2 5 4.2S19.5 15 21.5 15" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" opacity="0.5"/>
                </svg>
                <span>AquaSense</span>
            </a>
            <button type="button" class="icon-btn btn sidebar-toggle" :class="{ 'is-mini': sidebarMini }" @click="toggleSidebar()" :aria-label="sidebarMini ? 'Expand the menu' : 'Minimize the menu'" :title="sidebarMini ? 'Expand the menu' : 'Minimize the menu'">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M9 3v18"/><path class="chev" d="m16 9-3 3 3 3"/></svg>
            </button>
        </div>

        <div class="search" :class="{ 'search-home': view === 'dashboard' }">
            <label for="cari-percobaan" class="sr-only">Search trials</label>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
            <input id="cari-percobaan" type="search" :value="query" @input="onQuery($event.target.value)" placeholder="Search trials, dates, or evaluations" autocomplete="off">
        </div>

        <div class="spacer"></div>

        <div class="topbar-right">
            <template x-if="showPowerOff">
                <button type="button" class="chip chip-off" @click="bukaStatus()" title="Device status and settings"><span class="dot-ring" aria-hidden="true"></span><span><span class="chip-prefix">Device </span>off</span></button>
            </template>
            <template x-if="showOnline">
                <button type="button" class="chip chip-online" @click="bukaStatus()" title="Device status and settings"><span class="dot dot-ok" aria-hidden="true"></span><span><span class="chip-prefix">Device </span>online</span></button>
            </template>
            <template x-if="!online">
                <button type="button" class="chip chip-offline" @click="bukaStatus()" title="Device status and settings"><span class="dot dot-offline" aria-hidden="true"></span><span><span class="chip-prefix">Device </span>offline</span></button>
            </template>

            <div class="notif" @keydown.escape="notifOpen = false" @click.outside="notifOpen = false">
                <button type="button" class="icon-btn bell btn" @click="notifOpen = !notifOpen" :aria-expanded="notifOpen.toString()" aria-haspopup="true" :aria-label="bellAria">
                    <svg width="23" height="23" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a6 6 0 0 0-6 6v3.6l-1.7 3.1A1 1 0 0 0 5.2 16h13.6a1 1 0 0 0 .9-1.3L18 11.6V8a6 6 0 0 0-6-6zm-2.5 15.5a2.5 2.5 0 0 0 5 0z"/></svg>
                    <template x-if="unread > 0">
                        <span class="notif-count" aria-hidden="true" x-text="unread"></span>
                    </template>
                </button>
                <template x-if="notifOpen">
                    <div class="popover pop" role="region" aria-label="Notifications">
                        <div class="popover-head">
                            <span class="popover-title">Notifications</span>
                            <button type="button" class="link-btn" @click="notifRead = true">Mark all as read</button>
                        </div>
                        <template x-for="m in notifs" :key="m.id">
                            <button type="button" class="notif-item" :class="{ unread: !notifRead }" @click="openNotif(m)">
                                <span class="notif-icon" :class="m.kind" aria-hidden="true">
                                    <svg x-show="m.kind === 'bad'" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M12 6v8"/><path d="M12 18h.01"/></svg>
                                    <svg x-show="m.kind === 'warn'" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><circle cx="12" cy="12" r="8"/><path d="M12 8v4l2.5 2"/></svg>
                                    <svg x-show="m.kind === 'ok'" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                                </span>
                                <span style="min-width: 0">
                                    <span class="notif-title" x-text="m.title"></span>
                                    <span class="notif-sub" x-text="m.sub"></span>
                                </span>
                            </button>
                        </template>
                        <template x-if="notifs.length === 0">
                            <div class="notif-sub" style="padding: 16px 18px">No notifications yet.</div>
                        </template>
                        <a href="#riwayat-page" class="popover-foot" @click.prevent="go('riwayat', 'riwayat', null)">View all trials</a>
                    </div>
                </template>
            </div>
        </div>
    </header>
