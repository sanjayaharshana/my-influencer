@extends('layouts.userpanel')

@section('title', $profileUser->name)

@push('styles')
    @php
        $exploreCssPath = public_path('css/explore-influencers.css');
        $exploreCssVer = is_file($exploreCssPath) ? (string) filemtime($exploreCssPath) : '1';
    @endphp
    <link rel="stylesheet" href="{{ asset('css/explore-influencers.css') }}?v={{ $exploreCssVer }}">
@endpush

@php
    /** @var \App\Models\User $profileUser */
    $platformLabels = [
        'facebook' => 'Facebook',
        'instagram' => 'Instagram',
        'tiktok' => 'TikTok',
        'youtube' => 'YouTube',
        'twitter' => 'X / Twitter',
        'linkedin' => 'LinkedIn',
    ];
    $platformIcons = [
        'facebook' => 'fa-brands fa-facebook-f',
        'instagram' => 'fa-brands fa-instagram',
        'tiktok' => 'fa-brands fa-tiktok',
        'youtube' => 'fa-brands fa-youtube',
        'twitter' => 'fa-brands fa-x-twitter',
        'linkedin' => 'fa-brands fa-linkedin-in',
    ];
    $platforms = is_array($profileUser->influencer_platforms ?? null) ? $profileUser->influencer_platforms : [];
    $links = is_array($profileUser->influencer_social_links ?? null) ? $profileUser->influencer_social_links : [];
    $categories = is_array($profileUser->influencer_categories ?? null) ? $profileUser->influencer_categories : [];
    $coverUrl = $profileUser->coverPhotoPublicUrl();
    $avatarUrl = $profileUser->profilePhotoPublicUrl();
    $initials = collect(preg_split('/\s+/', trim((string) $profileUser->name)))
        ->filter()
        ->take(2)
        ->map(fn ($w) => mb_strtoupper(mb_substr((string) $w, 0, 1)))
        ->implode('');
    if ($initials === '') {
        $initials = '?';
    }
    $catList = array_values(array_filter(array_map(fn ($t) => trim((string) $t), $categories)));
    $nicheLabels = $profileUser->influencerNicheTypeLabels();
    $website = filled($profileUser->website ?? null) ? (string) $profileUser->website : null;
@endphp

@section('userpanel_content')
    <div class="userpanel-page up-explore-show up-explore-page">
        <nav class="up-explore-back" aria-label="Breadcrumb">
            <a href="{{ route('portal.explore-influencers.index') }}">
                <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                Back to Explore Influencers
            </a>
        </nav>

        <article class="up-explore-profile">
            <header class="up-explore-profile-hero">
                <div
                    class="up-explore-profile-cover @if ($coverUrl) has-image @endif"
                    @if ($coverUrl) style="background-image: url({{ json_encode($coverUrl) }});" @endif
                >
                    <div class="up-explore-profile-cover-shade" aria-hidden="true"></div>
                </div>
                <div class="up-explore-profile-identity">
                    <div class="up-explore-profile-avatar">
                        @if ($avatarUrl)
                            <img src="{{ $avatarUrl }}" alt="" width="112" height="112" decoding="async" />
                        @else
                            <span class="up-explore-profile-avatar-fallback" aria-hidden="true">{{ $initials }}</span>
                        @endif
                    </div>
                    <div class="up-explore-profile-identity-text">
                        <p class="up-explore-profile-kicker">Creator profile</p>
                        <h1 class="up-explore-profile-name">{{ $profileUser->name }}</h1>
                        @if (filled(trim((string) ($profileUser->city ?? ''))))
                            <p class="up-explore-show-city">
                                <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                                {{ $profileUser->city }}
                            </p>
                        @endif
                    </div>
                    <div class="up-explore-profile-actions">
                        @include('partials.explore-contact-button', ['profileUser' => $profileUser, 'variant' => 'profile'])
                    </div>
                </div>
            </header>

            <div class="up-explore-profile-body">
                <section class="up-explore-profile-card" aria-labelledby="upExploreLoc">
                    <h2 id="upExploreLoc" class="up-explore-profile-card-title">Location &amp; web</h2>
                    <dl class="up-explore-profile-dl">
                        <div>
                            <dt>City</dt>
                            <dd>{{ filled(trim((string) ($profileUser->city ?? ''))) ? $profileUser->city : '—' }}</dd>
                        </div>
                        <div>
                            <dt>Website</dt>
                            <dd>
                                @if ($website)
                                    <a href="{{ $website }}" class="up-explore-profile-link" target="_blank" rel="noopener noreferrer">{{ $website }}</a>
                                @else
                                    —
                                @endif
                            </dd>
                        </div>
                    </dl>
                </section>

                <section class="up-explore-profile-card" aria-labelledby="upExploreTypes">
                    <h2 id="upExploreTypes" class="up-explore-profile-card-title">Creator types</h2>
                    @if (count($nicheLabels) === 0)
                        <p class="up-explore-profile-empty">—</p>
                    @else
                        <ul class="up-explore-profile-tags">
                            @foreach ($nicheLabels as $lbl)
                                <li><span class="up-explore-profile-tag">{{ $lbl }}</span></li>
                            @endforeach
                        </ul>
                    @endif
                </section>

                <section class="up-explore-profile-card" aria-labelledby="upExploreCat">
                    <h2 id="upExploreCat" class="up-explore-profile-card-title">Content categories</h2>
                    @if (count($catList) === 0)
                        <p class="up-explore-profile-empty">No categories listed.</p>
                    @else
                        <ul class="up-explore-profile-tags">
                            @foreach ($catList as $c)
                                <li><span class="up-explore-profile-tag up-explore-profile-tag--cat"><span aria-hidden="true">@</span>{{ $c }}</span></li>
                            @endforeach
                        </ul>
                    @endif
                </section>

                <section class="up-explore-profile-card" aria-labelledby="upExploreSocial">
                    <h2 id="upExploreSocial" class="up-explore-profile-card-title">Social presence</h2>
                    @php
                        $platformRows = [];
                        foreach ($platforms as $key) {
                            $keyStr = is_string($key) ? $key : (string) $key;
                            if (trim($keyStr) === '') {
                                continue;
                            }
                            $platformRows[] = [
                                'key' => $keyStr,
                                'url' => trim((string) ($links[$keyStr] ?? '')),
                            ];
                        }
                    @endphp
                    @if (count($platformRows) === 0)
                        <p class="up-explore-profile-empty">No platforms listed.</p>
                    @else
                        <ul class="up-explore-profile-social">
                            @foreach ($platformRows as $row)
                                <li class="up-explore-profile-social-item">
                                    <span class="up-explore-profile-social-icon" aria-hidden="true">
                                        <i class="{{ $platformIcons[$row['key']] ?? 'fa-solid fa-link' }}"></i>
                                    </span>
                                    <div class="up-explore-profile-social-body">
                                        <span class="up-explore-profile-social-name">{{ $platformLabels[$row['key']] ?? ucfirst($row['key']) }}</span>
                                        @if ($row['url'] !== '')
                                            <a href="{{ $row['url'] }}" class="up-explore-profile-link" target="_blank" rel="noopener noreferrer">{{ $row['url'] }}</a>
                                        @else
                                            <span class="up-explore-profile-muted">No URL listed</span>
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>
            </div>
        </article>
    </div>
@endsection

@section('help_tips')
    @include('partials.userpanel-help-explore-influencer-show', [
        'profileUser' => $profileUser,
        'relatedProfiles' => $relatedProfiles,
    ])
@endsection
