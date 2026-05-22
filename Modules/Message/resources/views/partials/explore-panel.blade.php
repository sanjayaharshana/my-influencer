@php
    /** @var \Modules\Message\Models\Conversation $conversation */
    /** @var \App\Models\User $counterpart */
    $avatarUrl = $counterpart->profilePhotoPublicUrl();
    $initials = collect(preg_split('/\s+/', trim((string) $counterpart->name)))
        ->filter()
        ->take(2)
        ->map(fn ($w) => mb_strtoupper(mb_substr((string) $w, 0, 1)))
        ->implode('');
    if ($initials === '') {
        $initials = '?';
    }
@endphp

<div class="up-explore-msg-panel-inner" data-conversation-id="{{ $conversation->id }}">
    <header class="up-explore-msg-panel-head">
        <div class="up-explore-msg-panel-peer">
            <span class="up-explore-msg-panel-avatar" aria-hidden="true">
                @if ($avatarUrl)
                    <img src="{{ $avatarUrl }}" alt="" width="40" height="40" decoding="async" />
                @else
                    <span class="up-explore-msg-panel-avatar-fallback">{{ $initials }}</span>
                @endif
            </span>
            <div>
                <h2 class="up-explore-msg-panel-name" id="upExploreMsgPanelTitle">{{ $counterpart->name }}</h2>
                @if (filled(trim((string) ($counterpart->city ?? ''))))
                    <p class="up-explore-msg-panel-meta">
                        <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                        {{ $counterpart->city }}
                    </p>
                @endif
            </div>
        </div>
        <div class="up-explore-msg-panel-head-actions">
            @if (\Illuminate\Support\Facades\Route::has('portal.explore-influencers.show'))
                <a
                    href="{{ route('portal.explore-influencers.show', $counterpart) }}"
                    class="up-explore-msg-panel-profile-link"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    Profile
                </a>
            @endif
            <button type="button" class="up-explore-msg-panel-close" data-up-explore-msg-close aria-label="Close chat">
                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
            </button>
        </div>
    </header>

    <div class="up-explore-msg-panel-scroll" data-up-explore-msg-scroll role="log" aria-live="polite">
        @forelse ($messages as $message)
            @include('message::partials.bubble', ['message' => $message])
        @empty
            <p class="up-explore-msg-panel-empty" data-up-explore-msg-empty>No messages yet. Say hello below.</p>
        @endforelse
    </div>

    <form
        method="post"
        action="{{ route('portal.messages.store', $conversation) }}"
        class="up-explore-msg-panel-compose"
        data-up-explore-msg-form
    >
        @csrf
        <label class="visually-hidden" for="upExploreMsgPanelBody">Message</label>
        <textarea
            id="upExploreMsgPanelBody"
            name="body"
            class="up-explore-msg-panel-input"
            rows="2"
            placeholder="Write your message…"
            required
            maxlength="5000"
        ></textarea>
        <p class="up-explore-msg-panel-error" data-up-explore-msg-error hidden role="alert"></p>
        <button type="submit" class="btn btn-gold up-explore-msg-panel-send">
            <i class="fa-solid fa-paper-plane" aria-hidden="true"></i>
            Send
        </button>
    </form>
</div>
