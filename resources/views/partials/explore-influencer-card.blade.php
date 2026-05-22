@php
    /** @var \App\Models\User $influencer */
    $avatarUrl = $influencer->profilePhotoPublicUrl();
    $coverUrl = $influencer->coverPhotoPublicUrl();
    $categories = is_array($influencer->influencer_categories ?? null) ? $influencer->influencer_categories : [];
    $catList = array_values(array_filter(array_map(fn ($t) => trim((string) $t), $categories)));
    $catPreview = array_slice($catList, 0, 2);
    $nicheLabels = $influencer->influencerNicheTypeLabels();
    $nichePreview = array_slice($nicheLabels, 0, 1);
    $initials = collect(preg_split('/\s+/', trim((string) $influencer->name)))
        ->filter()
        ->take(2)
        ->map(fn ($w) => mb_strtoupper(mb_substr((string) $w, 0, 1)))
        ->implode('');
    if ($initials === '') {
        $initials = '?';
    }
@endphp

<li class="up-explore-grid-item">
    <article class="up-explore-card">
        <a href="{{ route('portal.explore-influencers.show', $influencer) }}" class="up-explore-card-main">
            <div class="up-explore-card-media">
                <div
                    class="up-explore-card-cover @if ($coverUrl) has-image @endif"
                    @if ($coverUrl) style="background-image: url({{ json_encode($coverUrl) }});" @endif
                >
                    <div class="up-explore-card-cover-fade" aria-hidden="true"></div>
                </div>
                <div class="up-explore-card-avatar">
                    @if ($avatarUrl)
                        <img src="{{ $avatarUrl }}" alt="" width="52" height="52" decoding="async" />
                    @else
                        <span class="up-explore-card-avatar-fallback" aria-hidden="true">{{ $initials }}</span>
                    @endif
                </div>
            </div>

            <div class="up-explore-card-content">
                <h2 class="up-explore-card-name">{{ $influencer->name }}</h2>
                @if (filled(trim((string) ($influencer->city ?? ''))))
                    <p class="up-explore-card-meta">
                        <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                        {{ $influencer->city }}
                    </p>
                @endif

                @if (count($nichePreview) > 0)
                    <ul class="up-explore-card-tags" aria-label="Creator types">
                        @foreach ($nichePreview as $lbl)
                            <li><span class="up-explore-card-tag">{{ $lbl }}</span></li>
                        @endforeach
                    </ul>
                @endif

                @if (count($catPreview) > 0)
                    <ul class="up-explore-card-tags up-explore-card-tags--muted" aria-label="Content categories">
                        @foreach ($catPreview as $c)
                            <li><span class="up-explore-card-tag"><span class="up-explore-card-at" aria-hidden="true">@</span>{{ $c }}</span></li>
                        @endforeach
                        @if (count($catList) > 2)
                            <li><span class="up-explore-card-tag up-explore-card-tag--more">+{{ count($catList) - 2 }}</span></li>
                        @endif
                    </ul>
                @endif
            </div>
        </a>

        <div class="up-explore-card-actions">
            <a href="{{ route('portal.explore-influencers.show', $influencer) }}" class="up-explore-card-btn up-explore-card-btn--view">
                <span class="up-explore-card-btn-label">View profile</span>
                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            </a>
            @include('partials.explore-contact-button', ['influencer' => $influencer, 'variant' => 'card'])
        </div>
    </article>
</li>
