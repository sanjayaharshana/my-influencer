@php
    $search = $search ?? '';
    $category = $category ?? '';
    $sort = $sort ?? 'name_asc';
    $nicheOptions = $nicheOptions ?? [];
    $selectedNicheTypes = $selectedNicheTypes ?? [];
    $selectedNicheSet = [];
    foreach ($selectedNicheTypes as $slug) {
        $k = trim((string) $slug);
        if ($k !== '') {
            $selectedNicheSet[$k] = true;
        }
    }
    $hasPanelFilters = count($selectedNicheSet) > 0 || $sort !== 'name_asc';
@endphp

<form
    method="get"
    action="{{ route('portal.explore-influencers.index') }}"
    class="up-explore-panel-filters"
>
    @if ($search !== '')
        <input type="hidden" name="q" value="{{ $search }}">
    @endif
    @if ($category !== '')
        <input type="hidden" name="category" value="{{ $category }}">
    @endif

    <div class="up-explore-panel-field">
        <label class="up-explore-panel-label" for="upExplorePanelSort">
            <i class="fa-solid fa-arrow-down-wide-short" aria-hidden="true"></i>
            Order by
        </label>
        <div class="up-explore-panel-input-wrap">
            <select id="upExplorePanelSort" name="sort" class="up-explore-panel-select">
                <option value="name_asc" @selected($sort === 'name_asc')>Name (A → Z)</option>
                <option value="name_desc" @selected($sort === 'name_desc')>Name (Z → A)</option>
                <option value="city_asc" @selected($sort === 'city_asc')>City (A → Z)</option>
                <option value="city_desc" @selected($sort === 'city_desc')>City (Z → A)</option>
            </select>
        </div>
    </div>

    <fieldset class="up-explore-panel-field up-explore-panel-field--niches">
        <legend class="up-explore-panel-label">
            <i class="fa-solid fa-tags" aria-hidden="true"></i>
            Creator types
        </legend>
        @if (count($nicheOptions) === 0)
            <p class="up-explore-panel-hint">No creator types listed yet.</p>
        @else
            <div class="up-explore-panel-niche-search-wrap">
                <label class="visually-hidden" for="upExplorePanelNicheSearch">Filter creator types</label>
                <input
                    type="search"
                    id="upExplorePanelNicheSearch"
                    class="up-explore-panel-input up-explore-panel-niche-search"
                    placeholder="Find a type…"
                    autocomplete="off"
                    data-up-niche-search-input
                />
            </div>
            <div class="up-explore-panel-niche-list" data-up-niche-search-root>
                @foreach ($nicheOptions as $opt)
                    @php
                        $slug = $opt['slug'];
                        $lbl = $opt['label'];
                        $hay = Str::lower($lbl.' '.$slug);
                    @endphp
                    <label
                        class="up-explore-panel-niche-item"
                        data-up-niche-filter="{{ $hay }}"
                    >
                        <input
                            type="checkbox"
                            name="niche_types[]"
                            value="{{ $slug }}"
                            @checked(isset($selectedNicheSet[$slug]))
                        />
                        <span>{{ $lbl }}</span>
                    </label>
                @endforeach
                <p class="up-explore-panel-niche-empty" data-up-niche-search-empty hidden>No types match.</p>
            </div>
        @endif
    </fieldset>

    <div class="up-explore-panel-actions">
        <button type="submit" class="up-explore-panel-btn up-explore-panel-btn--submit">
            <i class="fa-solid fa-filter" aria-hidden="true"></i>
            Apply filters
        </button>
        @if ($hasPanelFilters)
            <a href="{{ route('portal.explore-influencers.index') }}" class="up-explore-panel-btn up-explore-panel-btn--clear">
                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                Clear all
            </a>
        @endif
    </div>
</form>

@pushOnce('scripts', 'mi-explore-panel-niche-search')
    <script>
        (function () {
            function norm(s) {
                return (s || '').toLowerCase().trim();
            }

            function applyNicheSearch(root) {
                var input = root.closest('.up-explore-panel-filters')?.querySelector('[data-up-niche-search-input]');
                if (!input) return;
                var q = norm(input.value);
                var parts = q ? q.split(/\s+/).filter(function (x) { return x.length; }) : [];
                var emptyEl = root.querySelector('[data-up-niche-search-empty]');

                root.querySelectorAll('[data-up-niche-filter]').forEach(function (el) {
                    var hay = norm(el.getAttribute('data-up-niche-filter'));
                    var show =
                        parts.length === 0 ||
                        parts.every(function (p) {
                            return hay.indexOf(p) !== -1;
                        });
                    el.classList.toggle('up-explore-panel-niche-item--hidden', !show);
                });

                if (emptyEl) {
                    var any = root.querySelector('[data-up-niche-filter]:not(.up-explore-panel-niche-item--hidden)');
                    emptyEl.hidden = parts.length === 0 || !!any;
                }
            }

            function bind(root) {
                var form = root.closest('.up-explore-panel-filters');
                var input = form?.querySelector('[data-up-niche-search-input]');
                if (!input || input.getAttribute('data-mi-explore-niche-bound') === '1') return;
                input.setAttribute('data-mi-explore-niche-bound', '1');
                var run = function () {
                    applyNicheSearch(root);
                };
                input.addEventListener('input', run);
                input.addEventListener('search', run);
                run();
            }

            function init() {
                document.querySelectorAll('[data-up-niche-search-root]').forEach(bind);
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', init);
            } else {
                init();
            }
        })();
    </script>
@endPushOnce
