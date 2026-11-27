    {{-- ============ TOAST ============ --}}
    <div class="toasts" aria-live="polite" aria-atomic="true">
        <template x-if="toast && toast.kind === 'success'">
            <div class="toast">
                <span class="toast-icon ok" aria-hidden="true"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>
                <div class="toast-body"><div class="toast-title" x-text="toast.title"></div><div class="toast-msg" x-text="toast.msg"></div></div>
                <button type="button" class="toast-close" aria-label="Dismiss notification" @click="closeToast()"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg></button>
            </div>
        </template>
        <template x-if="toast && toast.kind === 'info'">
            <div class="toast">
                <span class="toast-icon info" aria-hidden="true"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><path d="M12 3v8"/><path d="M6.3 6.3a8 8 0 1 0 11.4 0"/></svg></span>
                <div class="toast-body">
                    <div class="toast-title" x-text="toast.title"></div>
                    <div class="toast-msg" x-text="toast.msg"></div>
                    <button type="button" class="btn-primary xs btn" @click="togglePower()">Turn on again</button>
                </div>
                <button type="button" class="toast-close" aria-label="Dismiss notification" @click="closeToast()"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg></button>
            </div>
        </template>
        <template x-if="toast && toast.kind === 'error'">
            <div class="toast err">
                <span class="toast-icon err" aria-hidden="true"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M12 6v8"/><path d="M12 18h.01"/></svg></span>
                <div class="toast-body">
                    <div class="toast-title" x-text="toast.title"></div>
                    <div class="toast-msg" x-text="toast.msg"></div>
                    <button type="button" class="btn-retry btn" @click="toastRetry()">Try again</button>
                </div>
                <button type="button" class="toast-close" aria-label="Dismiss notification" @click="closeToast()"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg></button>
            </div>
        </template>
    </div>
