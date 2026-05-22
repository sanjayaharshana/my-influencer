@php
    /** @var \App\Models\User $influencer */
    $influencer = $entry['user'] ?? $influencer ?? null;
    $sharedCategory = $entry['sharedCategory'] ?? ($sharedCategory ?? '');
    $avatarUrl = $influencer->profilePhotoPublicUrl();
    $initials = collect(preg_split('/\s+/', trim((string) $influencer->name)))
        ->filter()
        ->take(2)
        ->map(fn ($w) => mb_strtoupper(mb_substr((string) $w, 0, 1)))
        ->implode('');
    if ($initials === '') {
        $initials = '?';
    }
@endphp

<li class="up-explore-related-item-wrap">
    <a
        href="{{ route('portal.explore-influencers.show', $influencer) }}"
        class="up-explore-related-item"
    >
        <span class="up-explore-related-avatar" aria-hidden="true">
            @if ($avatarUrl)
                <img src="{{ $avatarUrl }}" alt="" width="40" height="40" decoding="async" />
            @else
                <span class="up-explore-related-avatar-fallback">{{ $initials }}</span>
            @endif
        </span>
        <span class="up-explore-related-body">
            <span class="up-explore-related-name">{{ $influencer->name }}</span>
            @if (filled(trim((string) ($influencer->city ?? ''))))
                <span class="up-explore-related-meta">
                    <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                    {{ $influencer->city }}
                </span>
            @endif
            @if ($sharedCategory !== '')
                <span class="up-explore-related-cat">
                    <span class="up-explore-related-cat-at" aria-hidden="true">@</span>{{ $sharedCategory }}
                </span>
            @endif
        </span>
        <i class="fa-solid fa-chevron-right up-explore-related-chevron" aria-hidden="true"></i>
    </a>
</li>
