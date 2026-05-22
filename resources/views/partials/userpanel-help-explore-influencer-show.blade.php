@php
    $relatedProfiles = $relatedProfiles ?? [];
    $profileUser = $profileUser ?? null;
    $catList = [];
    if ($profileUser) {
        $raw = is_array($profileUser->influencer_categories ?? null) ? $profileUser->influencer_categories : [];
        $catList = array_values(array_filter(array_map(fn ($t) => trim((string) $t), $raw)));
    }
    $browseCategory = $catList[0] ?? null;
@endphp

<div class="up-help-inner up-explore-help-panel up-explore-help-panel--show">
    <p class="up-help-kicker">Discover</p>
    <h2 class="up-help-title">Related creators</h2>
    <p class="up-explore-related-intro">
        Other profiles in the same content {{ Str::plural('category', count($catList)) }} as {{ $profileUser?->name ?? 'this creator' }}.
    </p>

    @if (count($relatedProfiles) === 0)
        <p class="up-explore-panel-hint">No related profiles to show yet.</p>
    @else
        <ul class="up-explore-related-list">
            @foreach ($relatedProfiles as $entry)
                @include('partials.explore-related-profile-item', ['entry' => $entry])
            @endforeach
        </ul>
    @endif

    @if ($browseCategory !== null && \Illuminate\Support\Facades\Route::has('portal.explore-influencers.index'))
        <p class="up-explore-related-foot">
            <a href="{{ route('portal.explore-influencers.index', ['category' => $browseCategory]) }}">
                Browse all in <span aria-hidden="true">@</span>{{ $browseCategory }}
                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            </a>
        </p>
    @endif
</div>
