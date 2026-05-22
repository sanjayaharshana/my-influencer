@php
    $search = $search ?? '';
    $category = $category ?? '';
    $sort = $sort ?? 'name_asc';
    $selectedNicheTypes = $selectedNicheTypes ?? [];
    $categoryOptions = $categoryOptions ?? [];
    $hasTopbarFilters = $search !== '' || $category !== '';
    $clearUrl = route('portal.explore-influencers.index', array_filter([
        'sort' => $sort !== 'name_asc' ? $sort : null,
        'niche_types' => count($selectedNicheTypes) > 0 ? $selectedNicheTypes : null,
    ]));
@endphp

<form
    method="get"
    action="{{ route('portal.explore-influencers.index') }}"
    class="up-topbar-explore-filters"
    role="search"
>
    @if ($sort !== 'name_asc')
        <input type="hidden" name="sort" value="{{ $sort }}">
    @endif
    @foreach ($selectedNicheTypes as $slug)
        @if (trim((string) $slug) !== '')
            <input type="hidden" name="niche_types[]" value="{{ $slug }}">
        @endif
    @endforeach

    <div class="up-topbar-explore-field up-topbar-explore-field--search">
        <span class="up-topbar-explore-field-icon" aria-hidden="true">
            <i class="fa-solid fa-magnifying-glass"></i>
        </span>
        <label class="visually-hidden" for="upExploreTopbarQ">Search influencers</label>
        <input
            type="search"
            id="upExploreTopbarQ"
            name="q"
            class="up-topbar-explore-input"
            value="{{ $search }}"
            placeholder="Name or city…"
            autocomplete="off"
        />
    </div>

    <div class="up-topbar-explore-field up-topbar-explore-field--category">
        <span class="up-topbar-explore-field-icon" aria-hidden="true">
            <i class="fa-solid fa-at"></i>
        </span>
        <label class="visually-hidden" for="upExploreTopbarCategory">Content category</label>
        <select id="upExploreTopbarCategory" name="category" class="up-topbar-explore-select">
            <option value="">All categories</option>
            @foreach ($categoryOptions as $opt)
                <option value="{{ $opt }}" @selected($category === $opt)>{{ $opt }}</option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="up-topbar-explore-btn up-topbar-explore-btn--submit" title="Apply search">
        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
        <span>Search</span>
    </button>

    @if ($hasTopbarFilters)
        <a
            href="{{ $clearUrl }}"
            class="up-topbar-explore-btn up-topbar-explore-btn--clear"
            title="Clear search and category"
            aria-label="Clear search and category"
        >
            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
        </a>
    @endif
</form>
