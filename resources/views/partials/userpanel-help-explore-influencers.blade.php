<div class="up-help-inner up-explore-help-panel">
    <p class="up-help-kicker">Discover</p>
    <h2 class="up-help-title">Filters</h2>

    @isset($categoryOptions)
        @include('partials.explore-panel-filters', [
            'search' => $search ?? '',
            'category' => $category ?? '',
            'sort' => $sort ?? 'name_asc',
            'categoryOptions' => $categoryOptions,
            'nicheOptions' => $nicheOptions ?? [],
            'selectedNicheTypes' => $selectedNicheTypes ?? [],
        ])

        <div class="up-explore-help-divider" aria-hidden="true"></div>
    @endisset

    <h3 class="up-explore-help-subtitle">Tips</h3>
    <ul class="up-help-list">
        <li>Use the top bar to search by name or city and pick a content category.</li>
        <li>Use creator types and order in this panel to narrow and sort results.</li>
    </ul>
</div>
