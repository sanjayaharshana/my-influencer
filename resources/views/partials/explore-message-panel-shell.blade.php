@if (auth()->user()?->hasRole('customer') && \Illuminate\Support\Facades\Route::has('portal.messages.panel'))
    <div
        id="upExploreMsgPanel"
        class="up-explore-msg-panel"
        hidden
        aria-hidden="true"
    >
        <button type="button" class="up-explore-msg-panel-backdrop" data-up-explore-msg-close tabindex="-1" aria-label="Close chat"></button>
        <div
            class="up-explore-msg-panel-sheet"
            role="dialog"
            aria-modal="true"
            aria-labelledby="upExploreMsgPanelTitle"
        >
            <div class="up-explore-msg-panel-loading" data-up-explore-msg-loading hidden>
                <i class="fa-solid fa-spinner fa-spin" aria-hidden="true"></i>
                <span>Loading chat…</span>
            </div>
            <div class="up-explore-msg-panel-body" data-up-explore-msg-body></div>
        </div>
    </div>
@endif
