    {{-- ============ OPENING SCREEN ============ --}}
    <template x-if="!introGone">
        <section class="intro" :class="{ 'is-ready': introReady, 'is-leaving': introLeaving }" aria-labelledby="intro-title" @keydown.enter.window="if (document.activeElement === document.body) enterDashboard()">
            <header class="intro-nav lm-reveal" style="--d: 150ms; --from: translateY(calc(-0.75 * var(--u)))">
                {{-- Logo di layar pembuka hanya identitas, bukan tautan (tidak mengarah ke mana pun) --}}
                <div class="intro-brand">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M2.5 9c2.5 0 2.5 4.2 5 4.2S10 9 12 9s2.5 4.2 5 4.2S19.5 9 21.5 9" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                        <path d="M2.5 15c2.5 0 2.5 4.2 5 4.2S10 15 12 15s2.5 4.2 5 4.2S19.5 15 21.5 15" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" opacity="0.5"/>
                    </svg>
                    <span>AquaSense</span>
                </div>
                <nav class="intro-links" aria-label="Dashboard shortcuts">
                    <a href="#ringkasan" @click.prevent="enterDashboard('dashboard', 'ringkasan')">Dashboard</a>
                    <a href="#riwayat" @click.prevent="enterDashboard('riwayat', 'riwayat')">History</a>
                    <a href="#evaluasi" @click.prevent="enterDashboard('evaluasi', 'evaluasi')">Evaluation</a>
                </nav>
            </header>

            <div class="intro-col">
                <h1 id="intro-title" class="intro-title" x-init="splitWords($el, 480, 85)">Integrated Real Time Water Quality System</h1>
                <p class="intro-sub" x-init="splitWords($el, 1150, 22)">pH, TDS, turbidity, and temperature from IoT sensors, evaluated automatically on every trial.</p>

                <div class="intro-cta lm-reveal" style="--d: 1450ms">
                    <button type="button" class="pill pill-lg" x-ref="introEnter" :class="{ 'is-loading': introLeaving }" :aria-busy="introLeaving.toString()" @click="enterDashboard()">
                        <span x-text="introLeaving ? 'Opening…' : 'Go to Dashboard'">Go to Dashboard</span>
                        <svg x-show="!introLeaving" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg>
                        <svg x-show="introLeaving" class="spin" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M21 12a9 9 0 1 1-6.2-8.55"/></svg>
                    </button>
                </div>
            </div>

            <footer class="intro-foot lm-reveal" style="--d: 1650ms">
                © 2026 AquaSense - Made with ❤️ by Erkham, faishal, Najwa, Ratri, Pebri, Sultan, Iim, Galih, Via
            </footer>
        </section>
    </template>
