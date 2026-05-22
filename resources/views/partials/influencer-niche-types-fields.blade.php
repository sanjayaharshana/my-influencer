@php
    /** @var list<string>|array<int, string> $selected */
    $selected = $selected ?? [];
    $selectedSet = [];
    foreach ($selected as $s) {
        $k = trim((string) $s);
        if ($k !== '') {
            $selectedSet[$k] = true;
        }
    }
    $msgBag = isset($errorBag) ? $errors->getBag($errorBag) : $errors->getBag('default');
    $nicheErr =
        $msgBag->has('influencer_niche_types')
        || collect($msgBag->getMessages())->keys()->contains(
            fn ($k) => str_starts_with((string) $k, 'influencer_niche_types.')
        );
    $nicheInstanceId = preg_replace('/[^a-zA-Z0-9_-]+/', '', (string) ($nicheInstanceId ?? 'main'));
@endphp

@pushOnce('scripts', 'mi-influencer-niche-search')
    <script>
        (function () {
            function norm(s) {
                return (s || '').toLowerCase().trim();
            }

            function applyNicheSearch(root) {
                var input = root.querySelector('[data-up-niche-search-input]');
                if (!input) return;
                var q = norm(input.value);
                var parts = q ? q.split(/\s+/).filter(function (x) { return x.length; }) : [];
                var labels = root.querySelectorAll('[data-up-niche-filter]');
                var emptyEl = root.querySelector('[data-up-niche-search-empty]');

                labels.forEach(function (el) {
                    var hay = norm(el.getAttribute('data-up-niche-filter'));
                    var show =
                        parts.length === 0 ||
                        parts.every(function (p) {
                            return hay.indexOf(p) !== -1;
                        });
                    el.classList.toggle('up-inf-niche-item--hidden', !show);
                });

                root.querySelectorAll('.up-inf-niche-group').forEach(function (g) {
                    var visible = g.querySelector('[data-up-niche-filter]:not(.up-inf-niche-item--hidden)');
                    g.classList.toggle('up-inf-niche-group--hidden', !visible);
                });

                if (emptyEl) {
                    var any = root.querySelector('[data-up-niche-filter]:not(.up-inf-niche-item--hidden)');
                    emptyEl.hidden = parts.length === 0 || !!any;
                }
            }

            function bind(root) {
                var input = root.querySelector('[data-up-niche-search-input]');
                if (!input || input.getAttribute('data-mi-niche-search-bound') === '1') return;
                input.setAttribute('data-mi-niche-search-bound', '1');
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

<fieldset class="up-inf-niche-fieldset {{ $nicheErr ? 'is-invalid-fieldset' : '' }}">
    <legend class="up-inf-niche-legend" id="upInfNicheLegend_{{ $nicheInstanceId }}">Creator types</legend>
    <p class="up-inf-niche-hint" id="upInfNicheHint_{{ $nicheInstanceId }}">Tap a token to select or deselect (you can pick several across groups).</p>
    <div class="up-inf-niche-list" data-up-niche-search-root="{{ $nicheInstanceId }}">
        <div class="up-inf-niche-search-wrap">
            <label class="up-inf-niche-search-label visually-hidden" for="upInfNicheSearch_{{ $nicheInstanceId }}">Search creator types</label>
            <div class="up-inf-niche-search-inner">
                <span class="up-inf-niche-search-icon" aria-hidden="true"><i class="fa-solid fa-magnifying-glass"></i></span>
                <input
                    type="search"
                    id="upInfNicheSearch_{{ $nicheInstanceId }}"
                    class="up-inf-input up-inf-niche-search-input"
                    placeholder="Search types…"
                    autocomplete="off"
                    data-up-niche-search-input
                    inputmode="search"
                    aria-controls="upInfNicheScroll_{{ $nicheInstanceId }}"
                />
            </div>
        </div>
        <p class="up-inf-niche-search-empty" data-up-niche-search-empty hidden>No types match that search.</p>
    <div class="up-inf-niche-scroll" id="upInfNicheScroll_{{ $nicheInstanceId }}" tabindex="-1" role="group" aria-labelledby="upInfNicheLegend_{{ $nicheInstanceId }}">
        @foreach (\App\Support\InfluencerNiches::groups() as $groupKey => $group)
            <div class="up-inf-niche-group">
                <h3 class="up-inf-niche-group-title">{{ $group['label'] }}</h3>
                <div class="up-inf-niche-cards">
                    @foreach ($group['items'] as $item)
                        @php
                            $slug = $item['slug'];
                            $imgRel = $item['image'] ?? ($group['image'] ?? ('images/influencer-niches/groups/'.$groupKey.'.svg'));
                            $hue = abs(crc32($slug)) % 320;
                            $filterHaystack = \Illuminate\Support\Str::lower($item['label'].' '.$slug);
                        @endphp
                        <label
                            class="up-inf-niche-card up-inf-niche-card--token"
                            data-up-niche-filter="{{ e($filterHaystack) }}"
                        >
                            <input
                                type="checkbox"
                                name="influencer_niche_types[]"
                                value="{{ $slug }}"
                                class="up-inf-niche-checkbox visually-hidden"
                                @checked(! empty($selectedSet[$slug]))
                            />
                            <span class="up-inf-niche-card-inner">
                                <span class="up-inf-niche-card-media" aria-hidden="true">
                                    <img
                                        src="{{ asset($imgRel) }}"
                                        alt=""
                                        class="up-inf-niche-card-img"
                                        loading="lazy"
                                        decoding="async"
                                        width="64"
                                        height="64"
                                        style="--nh: {{ $hue }}"
                                    />
                                </span>
                                <span class="up-inf-niche-card-title">{{ $item['label'] }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
    </div>
    @if ($msgBag->has('influencer_niche_types'))
        <p class="up-inf-error">{{ $msgBag->first('influencer_niche_types') }}</p>
    @endif
    @foreach ($msgBag->getMessages() as $errKey => $errMsgs)
        @if (\Illuminate\Support\Str::startsWith((string) $errKey, 'influencer_niche_types.'))
            @foreach ($errMsgs as $errMsg)
                <p class="up-inf-error">{{ $errMsg }}</p>
            @endforeach
        @endif
    @endforeach
</fieldset>
