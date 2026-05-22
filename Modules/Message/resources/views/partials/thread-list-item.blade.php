@php
    /** @var \Modules\Message\Models\Conversation $conversation */
    $variant = $variant ?? 'default';
    $activeConversationId = $activeConversationId ?? null;
    $isActive = $activeConversationId !== null && (int) $activeConversationId === (int) $conversation->id;
    $viewer = auth()->user();
    $peer = $conversation->counterpartFor($viewer);
    $latest = $conversation->latestMessage;
    $unread = $conversation->unreadCountFor($viewer);
    $avatarUrl = $peer->profilePhotoPublicUrl();
    $initials = collect(preg_split('/\s+/', trim((string) $peer->name)))
        ->filter()
        ->take(2)
        ->map(fn ($w) => mb_strtoupper(mb_substr((string) $w, 0, 1)))
        ->implode('');
    if ($initials === '') {
        $initials = '?';
    }
    $preview = $latest
        ? \Illuminate\Support\Str::limit($latest->listPreviewText(), 72)
        : ($viewer?->hasRole('customer') ? 'No messages yet — start the conversation' : 'No messages yet');
@endphp

<a
    href="{{ route('portal.messages.show', $conversation) }}"
    class="up-messages-thread-item{{ $variant === 'sidebar' ? ' up-messages-thread-item--sidebar' : '' }}{{ $isActive ? ' is-active' : '' }}{{ $unread > 0 ? ' has-unread' : '' }}"
    role="listitem"
    @if ($isActive) aria-current="page" @endif
>
    <span class="up-messages-thread-item-avatar" aria-hidden="true">
        @if ($avatarUrl)
            <img src="{{ $avatarUrl }}" alt="" width="{{ $variant === 'sidebar' ? 36 : 48 }}" height="{{ $variant === 'sidebar' ? 36 : 48 }}" decoding="async" />
        @else
            <span class="up-messages-thread-item-avatar-fallback">{{ $initials }}</span>
        @endif
        @if ($unread > 0)
            <span class="up-messages-thread-item-badge" aria-label="{{ $unread }} unread">{{ $unread > 9 ? '9+' : $unread }}</span>
        @endif
    </span>
    <span class="up-messages-thread-item-body">
        <span class="up-messages-thread-item-top">
            <span class="up-messages-thread-item-name">{{ $peer->name }}</span>
            @if ($conversation->last_message_at)
                <time class="up-messages-thread-item-time" datetime="{{ $conversation->last_message_at->toAtomString() }}">
                    {{ $conversation->last_message_at->diffForHumans(null, true) }}
                </time>
            @endif
        </span>
        <span class="up-messages-thread-item-preview">{{ $preview }}</span>
    </span>
    <i class="fa-solid fa-chevron-right up-messages-thread-item-chevron" aria-hidden="true"></i>
</a>
