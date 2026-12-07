    {{-- ============ DOCK (HP/tablet): bar bawah kaca cair, ketuk atau geser lensanya ============ --}}
    <nav class="dock" aria-label="Bottom menu" :class="{ 'is-dragging': geserAktif === 'dock' }" :style="{ '--pos': dockPos, '--n': navs.length }"
         @pointerdown="geserMulai($event, 'dock')" @pointermove="geserJalan($event)" @pointerup="geserSelesai(false)" @pointercancel="geserSelesai(true)" @click.capture="geserKlik($event)" @dragstart.prevent>
        <span class="lensa" aria-hidden="true"></span>
        <template x-for="(n, i) in navs" :key="n.id">
            <button type="button" class="dock-item" :class="{ near: Math.round(dockPos) === i }" :aria-current="n.active ? 'page' : 'false'" @click="pickNav(n)">
                <svg x-show="n.icon === 'dash'" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 11 9-8 9 8"/><path d="M5 10v10a1 1 0 0 0 1 1h4v-6h4v6h4a1 1 0 0 0 1-1V10"/></svg>
                <svg x-show="n.icon === 'chart'" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3v18h18"/><path d="m7 15 4-5 3 3 5-7"/></svg>
                <svg x-show="n.icon === 'history'" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/><path d="M12 7v5l3 2"/></svg>
                <svg x-show="n.icon === 'table'" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 4h6a1 1 0 0 1 1 1v1H8V5a1 1 0 0 1 1-1z"/><path d="M8 5H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><path d="m9 14 2 2 4-4"/></svg>
                <svg x-show="n.icon === 'sync'" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a9 9 0 0 1-15.5 6.2"/><path d="M3 12A9 9 0 0 1 18.5 5.8"/><path d="M18.5 2v4h-4"/><path d="M5.5 22v-4h4"/></svg>
                <span x-text="n.pendek || n.label"></span>
                <template x-if="n.badge">
                    <span class="dock-badge" x-text="n.badge" :aria-label="n.badge + ' poor trials'"></span>
                </template>
            </button>
        </template>
    </nav>
