@php
    /** @var \App\Models\User $authUser */
    $authUser = auth()->user();
    $infAgreementTrim = trim($influencerAgreementText ?? '');
    $platformProfiles = [
        'facebook' => ['label' => 'Facebook', 'icon' => 'fa-brands fa-facebook-f', 'accent' => 'accent-fb', 'placeholder' => 'https://facebook.com/your.page'],
        'instagram' => ['label' => 'Instagram', 'icon' => 'fa-brands fa-instagram', 'accent' => 'accent-ig', 'placeholder' => 'https://instagram.com/yourbrand'],
        'tiktok' => ['label' => 'TikTok', 'icon' => 'fa-brands fa-tiktok', 'accent' => 'accent-tt', 'placeholder' => 'https://tiktok.com/@yourname'],
        'youtube' => ['label' => 'YouTube', 'icon' => 'fa-brands fa-youtube', 'accent' => 'accent-yt', 'placeholder' => 'https://youtube.com/@yourchannel'],
        'twitter' => ['label' => 'X / Twitter', 'icon' => 'fa-brands fa-x-twitter', 'accent' => 'accent-x', 'placeholder' => 'https://x.com/yourhandle'],
        'linkedin' => ['label' => 'LinkedIn', 'icon' => 'fa-brands fa-linkedin-in', 'accent' => 'accent-li', 'placeholder' => 'https://linkedin.com/in/yourprofile'],
    ];
    $selectedPlatforms = old('influencer_platforms', $authUser->influencer_platforms ?? []);
    if (! is_array($selectedPlatforms)) {
        $selectedPlatforms = [];
    }
    $persistedLinks = $authUser->influencer_social_links ?? [];
    $socialDefaults = old('social_links', is_array($persistedLinks) ? $persistedLinks : []);

    $socialLinksFieldErrors = collect($errors->messages())->keys()->filter(
        fn ($k) => \Illuminate\Support\Str::startsWith((string) $k, 'social_links.')
    )->isNotEmpty();

    $categoryFieldErrors = collect($errors->messages())->keys()->filter(
        fn ($k) => str_starts_with((string) $k, 'influencer_categories')
    )->isNotEmpty();

    $rawCats = old('influencer_categories', $authUser->influencer_categories ?? []);
    if (! is_array($rawCats)) {
        $rawCats = [];
    }
    $categorySeed = [];
    $seenCat = [];
    foreach ($rawCats as $tag) {
        $n = trim((string) $tag);
        if ($n === '') {
            continue;
        }
        $k = mb_strtolower($n);
        if (isset($seenCat[$k])) {
            continue;
        }
        $seenCat[$k] = true;
        $categorySeed[] = $n;
    }

    $banksWizard = collect($banksForWizard ?? []);
    $selectedBankId = old('bank_id', $authUser->bank_id);
    if ($selectedBankId === null && $banksWizard->isNotEmpty() && filled($authUser->bank_name)) {
        $byName = $banksWizard->firstWhere('name', $authUser->bank_name);
        if ($byName !== null) {
            $selectedBankId = $byName['id'];
        }
    }

    $wizardHasTypeStep = $authUser->hasRole('influencer');
    $wizardStepAddr = $wizardHasTypeStep ? 1 : 0;
    $wizardStepSoc = $wizardHasTypeStep ? 2 : 1;
    $wizardStepBank = $wizardHasTypeStep ? 3 : 2;
    $wizardStepAgreement = $wizardHasTypeStep ? 4 : 3;
    $wizardStepCount = $wizardHasTypeStep ? 5 : 4;

    $infInitialStep = 0;
    if ($errors->has('agreement_accepted')) {
        $infInitialStep = $wizardStepAgreement;
    } elseif ($errors->hasAny(['bank_id', 'bank_branch', 'bank_account_number', 'bank_account_name'])) {
        $infInitialStep = $wizardStepBank;
    } elseif ($errors->has('influencer_platforms') || $socialLinksFieldErrors) {
        $infInitialStep = $wizardStepSoc;
    } elseif ($wizardHasTypeStep && (
        $errors->has('influencer_niche_types')
        || collect($errors->messages())->keys()->contains(
            fn ($k) => str_starts_with((string) $k, 'influencer_niche_types.')
        )
    )) {
        $infInitialStep = 0;
    } elseif ($errors->has('address') || $errors->has('city') || $errors->has('website') || $categoryFieldErrors) {
        $infInitialStep = $wizardStepAddr;
    }
@endphp

<div
    id="upInfWizard"
    class="up-inf-wizard-overlay"
    role="presentation"
    aria-hidden="true"
    data-initial-step="{{ $infInitialStep }}"
>
    <div class="up-inf-wizard-modal" role="dialog" aria-modal="true" aria-labelledby="upInfWizardTitle">
        <div class="up-inf-wizard-header">
            <div class="up-inf-wizard-intro">
                <p class="up-inf-wizard-kicker">One-time setup</p>
                <h2 id="upInfWizardTitle" class="up-inf-wizard-title">Complete your influencer profile</h2>
                <p class="up-inf-wizard-lead">
                    Complete all {{ $wizardHasTypeStep ? 'five' : 'four' }} steps, including the agreement, to unlock your dashboard.
                </p>
            </div>
            <div class="up-inf-steps" aria-hidden="true">
                @for ($wi = 0; $wi < $wizardStepCount; $wi++)
                    @if ($wi > 0)
                        <span class="up-inf-step-line"></span>
                    @endif
                    <span class="up-inf-step-dot {{ $wi === 0 ? 'is-active' : '' }}" data-step-dot="{{ $wi }}">{{ $wi + 1 }}</span>
                @endfor
            </div>
        </div>

        <form
            method="POST"
            action="{{ route('portal.influencer-profile.update') }}"
            id="upInfWizardForm"
            class="up-inf-wizard-form"
            novalidate
            data-require-influencer-type="{{ $wizardHasTypeStep ? '1' : '0' }}"
            data-has-type-step="{{ $wizardHasTypeStep ? '1' : '0' }}"
        >
            @csrf

            <div class="up-inf-wizard-body">
                @if ($wizardHasTypeStep)
                    <div class="up-inf-pane is-active" data-step="0">
                        @include('partials.influencer-niche-types-fields', [
                            'selected' => old('influencer_niche_types', $authUser->influencer_niche_types ?? []),
                            'nicheInstanceId' => 'wizard',
                        ])
                    </div>
                @endif

                <div class="up-inf-pane {{ $wizardHasTypeStep ? '' : 'is-active' }}" data-step="{{ $wizardStepAddr }}">
                    <label class="up-inf-label" for="inf_address">Address</label>
                    <textarea
                        id="inf_address"
                        name="address"
                        class="up-inf-input up-inf-textarea @error('address') is-invalid @enderror"
                        rows="3"
                        required
                        placeholder="Street, building, area, postal code"
                    >{{ old('address', $authUser->address) }}</textarea>
                    @error('address')
                        <p class="up-inf-error">{{ $message }}</p>
                    @enderror

                    <label class="up-inf-label up-inf-label-spaced" for="inf_city">City</label>
                    <input
                        type="text"
                        id="inf_city"
                        name="city"
                        class="up-inf-input @error('city') is-invalid @enderror"
                        value="{{ old('city', $authUser->city) }}"
                        required
                        maxlength="128"
                        autocomplete="address-level2"
                        placeholder="e.g. Colombo"
                    />
                    @error('city')
                        <p class="up-inf-error">{{ $message }}</p>
                    @enderror

                    <label class="up-inf-label up-inf-label-spaced" for="inf_website">Website or portfolio URL <span class="up-inf-optional">(optional)</span></label>
                    <input
                        type="text"
                        id="inf_website"
                        name="website"
                        inputmode="url"
                        class="up-inf-input @error('website') is-invalid @enderror"
                        value="{{ old('website', $authUser->website) }}"
                        placeholder="https://"
                    />
                    @error('website')
                        <p class="up-inf-error">{{ $message }}</p>
                    @enderror

                    <p class="up-inf-label up-inf-label-spaced up-inf-tags-label-wrap">
                        <span class="up-inf-tags-label">Content categories</span>
                    </p>
                    <p class="up-inf-tag-hint">
                        Type a niche, then press <kbd class="up-inf-kbd">Enter</kbd> or comma. Tags look like mentions —
                        <span class="up-inf-tag-chip up-inf-tag-chip--sample" aria-hidden="true"><span class="up-inf-tag-at">@</span>Lifestyle</span>
                    </p>
                    <div
                        id="infCategoryTags"
                        class="up-inf-tag-field @if ($categoryFieldErrors) is-invalid @endif"
                        data-max-tags="25"
                        data-max-length="48"
                        data-initial-tags='@json($categorySeed)'
                    >
                        <div id="infTagChips" class="up-inf-tag-chips" role="list" aria-label="Selected content categories"></div>
                        <label for="inf_categories_input" class="visually-hidden">Add a category tag</label>
                        <div class="up-inf-tag-input-shell">
                            <span class="up-inf-tag-input-prefix" aria-hidden="true">@</span>
                            <input
                                type="text"
                                id="inf_categories_input"
                                class="up-inf-tag-input"
                                autocomplete="off"
                                maxlength="48"
                                placeholder="Fashion, Gaming, Fitness…"
                            />
                        </div>
                        <div id="infTagHiddens" class="up-inf-tag-hiddens"></div>
                    </div>

                    @error('influencer_categories')
                        <p class="up-inf-error">{{ $message }}</p>
                    @enderror
                    @foreach ($errors->getMessages() as $errKey => $errMsgs)
                        @if (\Illuminate\Support\Str::startsWith((string) $errKey, 'influencer_categories.'))
                            @foreach ($errMsgs as $errMsg)
                                <p class="up-inf-error">{{ $errMsg }}</p>
                            @endforeach
                        @endif
                    @endforeach
                </div>

                <div class="up-inf-pane" data-step="{{ $wizardStepSoc }}">
                    <div class="up-soc-head">
                        <p class="up-soc-head-kicker"><i class="fa-solid fa-share-nodes" aria-hidden="true"></i> Social presence</p>
                        <p class="up-soc-head-lead">Enable the networks you use and add each public profile URL.</p>
                    </div>
                    <fieldset class="up-soc-fieldset">
                        <legend class="visually-hidden">Platforms and profile links</legend>
                        <div class="up-soc-grid">
                            @foreach ($platformProfiles as $key => $meta)
                                @php
                                    $checked = in_array($key, $selectedPlatforms, true);
                                    $savedUrl = (string) ($socialDefaults[$key] ?? '');
                                @endphp
                                <div class="up-soc-card {{ $meta['accent'] }} @error('social_links.' . $key) is-invalid-card @enderror">
                                    <div class="up-soc-card-brand">
                                        <span class="up-soc-icon-ring" aria-hidden="true">
                                            <i class="{{ $meta['icon'] }}"></i>
                                        </span>
                                        <div class="up-soc-brand-text">
                                            <span class="up-soc-brand-name">{{ $meta['label'] }}</span>
                                            <span class="up-soc-brand-hint">{{ $checked ? 'Link required' : 'Toggle to use' }}</span>
                                        </div>
                                        <label class="up-soc-toggle">
                                            <input
                                                type="checkbox"
                                                name="influencer_platforms[]"
                                                value="{{ $key }}"
                                                class="up-soc-checkbox"
                                                autocomplete="off"
                                                @checked($checked)
                                            />
                                            <span class="up-soc-toggle-ui" aria-hidden="true"></span>
                                            <span class="visually-hidden">Include {{ $meta['label'] }}</span>
                                        </label>
                                    </div>
                                    <div class="up-soc-url-block">
                                        <label class="visually-hidden" for="soc-url-{{ $key }}">{{ $meta['label'] }} profile URL</label>
                                        <div class="up-soc-url-shell">
                                            <span class="up-soc-url-addon" aria-hidden="true"><i class="fa-solid fa-link"></i></span>
                                            <input
                                                id="soc-url-{{ $key }}"
                                                type="url"
                                                name="social_links[{{ $key }}]"
                                                class="up-soc-url-input @error('social_links.' . $key) is-invalid @enderror"
                                                inputmode="url"
                                                maxlength="2048"
                                                placeholder="{{ $meta['placeholder'] }}"
                                                value="{{ old('social_links.' . $key, $savedUrl) }}"
                                                @if (! $checked) disabled @endif
                                            />
                                        </div>
                                        @error('social_links.' . $key)
                                            <p class="up-soc-field-error">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        @error('influencer_platforms')
                            <p class="up-soc-field-error up-soc-global-error">{{ $message }}</p>
                        @enderror
                    </fieldset>
                </div>

                <div class="up-inf-pane" data-step="{{ $wizardStepBank }}">
                    <p class="up-inf-hint">Payouts use this account — match your bank records exactly.</p>

                    <label class="up-inf-label" id="infBankLabel" for="infBankTrigger">Bank</label>
                    @if ($banksWizard->isEmpty())
                        <p class="up-inf-error">Bank list is not available yet. Run <code class="up-inf-code">php artisan db:seed --class=BanksSeeder</code> once, then reload.</p>
                    @else
                        <div
                            id="infBankPicker"
                            class="up-inf-bank-picker @error('bank_id') is-invalid @enderror"
                            data-placeholder="{{ __('Select your bank') }}"
                        >
                            <input type="hidden" name="bank_id" id="inf_bank_id" value="{{ $selectedBankId }}" autocomplete="off" />
                            <button
                                type="button"
                                id="infBankTrigger"
                                class="up-inf-bank-trigger"
                                aria-haspopup="listbox"
                                aria-expanded="false"
                                aria-controls="infBankMenu"
                                aria-labelledby="infBankLabel infBankTrigger"
                            >
                                <span class="up-inf-bank-trigger-logo is-empty" aria-hidden="true">
                                    <img class="up-inf-bank-trigger-img" alt="" width="32" height="32" hidden decoding="async" />
                                </span>
                                <span class="up-inf-bank-trigger-text">{{ __('Select your bank') }}</span>
                                <span class="up-inf-bank-trigger-chevron" aria-hidden="true">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </span>
                            </button>
                            <div id="infBankMenu" class="up-inf-bank-menu" hidden role="listbox" aria-labelledby="infBankLabel">
                                @foreach ($banksWizard as $bank)
                                    <button
                                        type="button"
                                        role="option"
                                        class="up-inf-bank-option {{ (int) $selectedBankId === (int) $bank['id'] ? 'is-selected' : '' }}"
                                        data-bank-id="{{ $bank['id'] }}"
                                        data-bank-logo="{{ $bank['logo'] }}"
                                        tabindex="-1"
                                        aria-selected="{{ (int) $selectedBankId === (int) $bank['id'] ? 'true' : 'false' }}"
                                        aria-label="{{ $bank['name'] }}"
                                    >
                                        <span class="up-inf-bank-option-logo">
                                            <img src="{{ $bank['logo'] }}" alt="" width="32" height="32" loading="lazy" />
                                        </span>
                                        <span class="up-inf-bank-option-name">{{ $bank['name'] }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    @error('bank_id')
                        <p class="up-inf-error">{{ $message }}</p>
                    @enderror

                    <label class="up-inf-label up-inf-label-spaced" for="inf_branch">Branch</label>
                    <input
                        type="text"
                        id="inf_branch"
                        name="bank_branch"
                        class="up-inf-input @error('bank_branch') is-invalid @enderror"
                        value="{{ old('bank_branch', $authUser->bank_branch) }}"
                        required
                    />
                    @error('bank_branch')
                        <p class="up-inf-error">{{ $message }}</p>
                    @enderror

                    <label class="up-inf-label up-inf-label-spaced" for="inf_acc_num">Account number</label>
                    <input
                        type="text"
                        id="inf_acc_num"
                        name="bank_account_number"
                        class="up-inf-input @error('bank_account_number') is-invalid @enderror"
                        value="{{ old('bank_account_number', $authUser->bank_account_number) }}"
                        autocomplete="off"
                        required
                    />
                    @error('bank_account_number')
                        <p class="up-inf-error">{{ $message }}</p>
                    @enderror

                    <label class="up-inf-label up-inf-label-spaced" for="inf_acc_name">Account name</label>
                    <input
                        type="text"
                        id="inf_acc_name"
                        name="bank_account_name"
                        class="up-inf-input @error('bank_account_name') is-invalid @enderror"
                        value="{{ old('bank_account_name', $authUser->bank_account_name) }}"
                        autocomplete="name"
                        required
                    />
                    @error('bank_account_name')
                        <p class="up-inf-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="up-inf-pane" data-step="{{ $wizardStepAgreement }}">
                    <div class="up-inf-agreement-head">
                        <p class="up-inf-agreement-kicker"><i class="fa-solid fa-file-contract" aria-hidden="true"></i> Agreement</p>
                        <p class="up-inf-agreement-lead">Read the terms below, then confirm to save your profile and close this window.</p>
                    </div>
                    <div class="up-inf-agreement-scroll" tabindex="0" role="region" aria-label="Agreement text">
                        @if ($infAgreementTrim !== '')
                            <pre class="up-inf-agreement-pre">{{ $influencerAgreementText }}</pre>
                        @else
                            <p class="up-inf-error up-inf-agreement-missing">
                                Agreement file was not found. Add a text file at
                                <code class="up-inf-code">public/agreements/influencer-profile.txt</code>
                                then reload this page.
                            </p>
                        @endif
                    </div>
                    <label class="up-inf-agreement-check @error('agreement_accepted') is-invalid @enderror" for="inf_agreement">
                        <input
                            type="checkbox"
                            name="agreement_accepted"
                            id="inf_agreement"
                            value="1"
                            @checked(old('agreement_accepted'))
                        />
                        <span class="up-inf-agreement-check-text">I have read and accept the agreement above.</span>
                    </label>
                    @error('agreement_accepted')
                        <p class="up-inf-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="up-inf-wizard-footer">
                <button type="button" class="btn btn-outline up-inf-back" id="upInfWizardBack" disabled>Back</button>
                <button type="button" class="btn btn-gold up-inf-wizard-primary" id="upInfWizardPrimary">Continue</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
    <script>
        (() => {
            const root = document.getElementById('upInfWizard');
            const form = document.getElementById('upInfWizardForm');
            const btnPrimary = document.getElementById('upInfWizardPrimary');
            const btnBack = document.getElementById('upInfWizardBack');
            if (!root || !form || !btnPrimary || !btnBack) return;

            const panes = Array.from(root.querySelectorAll('.up-inf-pane'));
            const dots = Array.from(root.querySelectorAll('.up-inf-step-dot'));
            let step = 0;

            const lastStepIndex = panes.length - 1;

            const setStep = (n) => {
                step = Math.max(0, Math.min(lastStepIndex, n));
                panes.forEach((el, i) => {
                    el.classList.toggle('is-active', i === step);
                });
                dots.forEach((el) => {
                    const i = parseInt(el.getAttribute('data-step-dot'), 10);
                    el.classList.toggle('is-active', i <= step);
                });
                btnBack.disabled = step === 0;

                const isFinal = step >= lastStepIndex;
                btnPrimary.type = isFinal ? 'submit' : 'button';
                btnPrimary.classList.toggle('up-inf-primary-is-submit', isFinal);
                btnPrimary.textContent = isFinal ? 'Accept & save' : 'Continue';
            };

            const hasTypeStep = String(form.getAttribute('data-has-type-step') || '0') === '1';
            const ST = hasTypeStep
                ? { TYPE: 0, ADDR: 1, SOC: 2, BANK: 3, AGR: 4 }
                : { TYPE: -1, ADDR: 0, SOC: 1, BANK: 2, AGR: 3 };

            const open = () => {
                root.classList.add('is-open');
                root.setAttribute('aria-hidden', 'false');
                document.body.classList.add('up-inf-wizard-lock');
                const first = root.querySelector(
                    '.up-inf-pane.is-active input[name="influencer_niche_types[]"], .up-inf-pane.is-active input.up-inf-tag-input, .up-inf-pane.is-active input#inf_agreement, .up-inf-pane.is-active input:not(.up-soc-checkbox):not([disabled]):not(.up-inf-tag-input):not([name="influencer_niche_types[]"]), .up-inf-pane.is-active textarea'
                );
                if (first) setTimeout(() => first.focus(), 50);
            };

            /** Social step: toggle URL inputs; disabled clears from submit for unchecked rows. */
            const syncSocCards = () => {
                form.querySelectorAll('.up-soc-card').forEach((card) => {
                    const cb = card.querySelector('.up-soc-checkbox');
                    const inp = card.querySelector('.up-soc-url-input');
                    const hint = card.querySelector('.up-soc-brand-hint');
                    if (!cb || !inp) return;
                    const on = cb.checked;
                    inp.disabled = !on;
                    if (!on) {
                        inp.required = false;
                        inp.removeAttribute('aria-required');
                        if (hint) hint.textContent = 'Toggle to use';
                        card.classList.remove('is-soc-on');
                        return;
                    }
                    inp.required = true;
                    inp.setAttribute('aria-required', 'true');
                    card.classList.add('is-soc-on');
                    if (hint) hint.textContent = 'Link required';
                });
            };

            form.querySelectorAll('.up-soc-checkbox').forEach((cb) =>
                cb.addEventListener('change', () => {
                    syncSocCards();
                    if (!cb.checked) {
                        const inp = cb.closest('.up-soc-card')?.querySelector('.up-soc-url-input');
                        if (inp) inp.value = '';
                    }
                })
            );
            syncSocCards();

            const initCategoryTags = () => {
                const shell = document.getElementById('infCategoryTags');
                const chipsEl = document.getElementById('infTagChips');
                const hiddensEl = document.getElementById('infTagHiddens');
                const tagInput = document.getElementById('inf_categories_input');
                if (!shell || !chipsEl || !hiddensEl || !tagInput) return;

                const maxTags = Math.min(99, parseInt(String(shell.getAttribute('data-max-tags') || '25'), 10) || 25);
                const maxLen = parseInt(String(shell.getAttribute('data-max-length') || '48'), 10) || 48;

                const norm = (s) =>
                    String(s || '')
                        .replace(/^@+/u, '')
                        .trim()
                        .replace(/\s+/g, ' ');

                let tags = [];
                try {
                    const raw = shell.getAttribute('data-initial-tags');
                    const parsed = raw ? JSON.parse(raw) : [];
                    if (Array.isArray(parsed)) {
                        tags = parsed.map((t) => norm(t)).filter(Boolean);
                    }
                } catch {
                    tags = [];
                }

                const lowerSet = () => new Set(tags.map((t) => t.toLowerCase()));

                const syncHiddens = () => {
                    hiddensEl.innerHTML = '';
                    tags.forEach((t) => {
                        const hi = document.createElement('input');
                        hi.type = 'hidden';
                        hi.name = 'influencer_categories[]';
                        hi.value = t;
                        hiddensEl.appendChild(hi);
                    });
                };

                const renderChips = () => {
                    chipsEl.innerHTML = '';
                    tags.forEach((t) => {
                        const row = document.createElement('span');
                        row.className = 'up-inf-tag-chip';
                        row.setAttribute('role', 'listitem');
                        row.innerHTML =
                            '<span class="up-inf-tag-at" aria-hidden="true">@</span>' +
                            '<span class="up-inf-tag-text"></span>' +
                            '<button type="button" class="up-inf-tag-remove" aria-label="Remove category">&times;</button>';
                        row.querySelector('.up-inf-tag-text').textContent = t;
                        row.querySelector('.up-inf-tag-remove').addEventListener('click', () => {
                            tags = tags.filter((x) => x !== t);
                            renderChips();
                            syncHiddens();
                            tagInput.focus();
                        });
                        chipsEl.appendChild(row);
                    });
                };

                const tryAdd = (raw) => {
                    let t = norm(raw);
                    if (!t.length) return;
                    if (t.length > maxLen) t = t.slice(0, maxLen);
                    const lows = lowerSet();
                    if (lows.has(t.toLowerCase())) return;
                    if (tags.length >= maxTags) return;
                    tags.push(t);
                    renderChips();
                    syncHiddens();
                };

                tags = tags.slice(0, maxTags);
                const seen = new Set();
                tags = tags.filter((t) => {
                    const k = t.toLowerCase();
                    if (seen.has(k)) return false;
                    seen.add(k);
                    return true;
                });

                renderChips();
                syncHiddens();

                tagInput.setAttribute('maxlength', String(maxLen));

                tagInput.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter' || e.key === ',') {
                        e.preventDefault();
                        tryAdd(tagInput.value);
                        tagInput.value = '';
                        return;
                    }
                    if (e.key === 'Backspace' && !tagInput.value) {
                        if (!tags.length) return;
                        e.preventDefault();
                        tags.pop();
                        renderChips();
                        syncHiddens();
                    }
                });

                tagInput.addEventListener('blur', () => {
                    const v = tagInput.value.trim();
                    if (!v) return;
                    tryAdd(tagInput.value);
                    tagInput.value = '';
                });

                shell.addEventListener('click', () => tagInput.focus());
            };

            initCategoryTags();

            const initBankPicker = () => {
                const picker = document.getElementById('infBankPicker');
                const hidden = document.getElementById('inf_bank_id');
                const trigger = document.getElementById('infBankTrigger');
                const menu = document.getElementById('infBankMenu');
                if (!picker || !hidden || !trigger || !menu) return;

                const placeholder = picker.getAttribute('data-placeholder') || 'Select';
                /** @type {HTMLImageElement | null} */
                const triggerImg = picker.querySelector('.up-inf-bank-trigger-img');
                const triggerText = picker.querySelector('.up-inf-bank-trigger-text');
                const triggerLogoWrap = picker.querySelector('.up-inf-bank-trigger-logo');

                const findOpt = (id) => {
                    const v = String(id ?? '').trim();
                    if (!v) return null;
                    for (const btn of menu.querySelectorAll('.up-inf-bank-option')) {
                        if (btn.getAttribute('data-bank-id') === v) {
                            return btn;
                        }
                    }
                    return null;
                };

                const renderSelection = () => {
                    const id = String(hidden.value || '').trim();
                    const opt = id === '' ? null : findOpt(id);
                    menu.querySelectorAll('.up-inf-bank-option').forEach((btn) => {
                        const oid = btn.getAttribute('data-bank-id');
                        const sel = id !== '' && oid === id;
                        btn.classList.toggle('is-selected', sel);
                        btn.setAttribute('aria-selected', sel ? 'true' : 'false');
                    });

                    let labelText = placeholder;
                    let logoUrl = '';
                    if (opt) {
                        labelText =
                            opt.querySelector('.up-inf-bank-option-name')?.textContent?.trim() || placeholder;
                        logoUrl = opt.getAttribute('data-bank-logo') || '';
                    }
                    if (triggerText) {
                        triggerText.textContent = labelText;
                    }
                    if (triggerImg) {
                        if (logoUrl) {
                            triggerImg.src = logoUrl;
                            triggerImg.alt = '';
                            triggerImg.hidden = false;
                        } else {
                            triggerImg.removeAttribute('src');
                            triggerImg.alt = '';
                            triggerImg.hidden = true;
                        }
                    }
                    if (triggerLogoWrap) {
                        triggerLogoWrap.classList.toggle('is-empty', !logoUrl);
                    }
                };

                const closeMenu = () => {
                    menu.hidden = true;
                    trigger.setAttribute('aria-expanded', 'false');
                    picker.classList.remove('is-open');
                    window.removeEventListener('scroll', positionMenu, true);
                    window.removeEventListener('resize', positionMenu);
                };

                const positionMenu = () => {
                    if (menu.hidden) return;
                    const r = trigger.getBoundingClientRect();
                    const vw = window.innerWidth;
                    const mw = Math.min(r.width, vw - 16);
                    const left = Math.min(Math.max(8, r.left), vw - mw - 8);
                    menu.style.position = 'fixed';
                    menu.style.left = `${left}px`;
                    menu.style.top = `${r.bottom + 4}px`;
                    menu.style.width = `${mw}px`;
                    menu.style.zIndex = '100060';
                    menu.style.maxHeight = `${Math.max(140, window.innerHeight - r.bottom - 16)}px`;
                };

                const openMenu = () => {
                    menu.hidden = false;
                    picker.classList.add('is-open');
                    trigger.setAttribute('aria-expanded', 'true');
                    positionMenu();
                    window.addEventListener('scroll', positionMenu, true);
                    window.addEventListener('resize', positionMenu);
                };

                const toggleMenu = () => {
                    if (menu.hidden) openMenu();
                    else closeMenu();
                };

                trigger.addEventListener('click', (e) => {
                    e.stopPropagation();
                    toggleMenu();
                    if (!menu.hidden) {
                        const id = String(hidden.value || '').trim();
                        const sel = id === '' ? null : findOpt(id);
                        /** @type {HTMLElement | undefined} */
                        const firstOpt = menu.querySelector('.up-inf-bank-option') || undefined;
                        (sel ?? firstOpt)?.focus?.();
                    }
                });

                menu.addEventListener('click', (e) => {
                    const btn = e.target.closest('.up-inf-bank-option');
                    if (!btn || !menu.contains(btn)) return;
                    e.preventDefault();
                    const nid = btn.getAttribute('data-bank-id');
                    if (!nid) return;
                    hidden.value = nid;
                    renderSelection();
                    closeMenu();
                    trigger.focus();
                });

                document.addEventListener('click', (e) => {
                    if (!picker.classList.contains('is-open')) return;
                    if (picker.contains(/** @type {Node} */ (e.target))) return;
                    closeMenu();
                });

                root.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape' && picker.classList.contains('is-open')) {
                        closeMenu();
                        trigger.focus();
                    }
                });

                renderSelection();
            };

            initBankPicker();

            const validateBankPane = () => {
                const picker = document.getElementById('infBankPicker');
                if (picker) {
                    const hid = document.getElementById('inf_bank_id');
                    if (!hid || String(hid.value || '').trim() === '') {
                        alert('Please select your bank.');
                        document.getElementById('infBankTrigger')?.focus();
                        return false;
                    }
                }
                const branch = form.querySelector('[name="bank_branch"]');
                if (!branch || !String(branch.value).trim()) {
                    alert('Please enter your branch.');
                    branch?.focus();
                    return false;
                }
                const accNum = form.querySelector('[name="bank_account_number"]');
                if (!accNum || !String(accNum.value).trim()) {
                    alert('Please enter your account number.');
                    accNum?.focus();
                    return false;
                }
                const accName = form.querySelector('[name="bank_account_name"]');
                if (!accName || !String(accName.value).trim()) {
                    alert('Please enter the account holder name.');
                    accName?.focus();
                    return false;
                }
                return true;
            };

            form.addEventListener('submit', (e) => {
                const agr = document.getElementById('inf_agreement');
                if (!agr?.checked) {
                    e.preventDefault();
                    alert('Please read and accept the agreement to save your profile.');
                    setStep(lastStepIndex);
                    setTimeout(() => agr?.focus(), 80);
                    return;
                }

                if (!validateBankPane()) {
                    e.preventDefault();
                    setStep(ST.BANK);
                    return;
                }
            });

            btnPrimary.addEventListener('click', () => {
                if (btnPrimary.type === 'submit') {
                    return;
                }
                const requireType = String(form.getAttribute('data-require-influencer-type') || '0') === '1';

                if (step === ST.TYPE) {
                    if (requireType) {
                        const nicheCount = form.querySelectorAll('input[name="influencer_niche_types[]"]:checked').length;
                        if (nicheCount < 1) {
                            alert('Select at least one creator type.');
                            form.querySelector('.up-inf-niche-scroll')?.focus();
                            return;
                        }
                    }
                } else if (step === ST.ADDR) {
                    const addr = form.querySelector('[name="address"]');
                    if (!addr || !String(addr.value).trim()) {
                        alert('Please enter your address.');
                        addr?.focus();
                        return;
                    }
                    const city = form.querySelector('[name="city"]');
                    if (!city || !String(city.value).trim()) {
                        alert('Please enter your city.');
                        city?.focus();
                        return;
                    }
                    const tagCount = form.querySelectorAll('input[name="influencer_categories[]"]').length;
                    if (tagCount === 0) {
                        alert('Add at least one content category (@ tag).');
                        document.getElementById('inf_categories_input')?.focus();
                        return;
                    }
                } else if (step === ST.SOC) {
                    const boxes = Array.from(form.querySelectorAll('.up-soc-checkbox:checked'));
                    if (boxes.length === 0) {
                        alert('Please select at least one social platform.');
                        return;
                    }
                    for (const cb of boxes) {
                        const card = cb.closest('.up-soc-card');
                        const inp = card?.querySelector('.up-soc-url-input');
                        const raw = inp ? String(inp.value).trim() : '';
                        if (!raw) {
                            alert('Add a profile URL for every selected network.');
                            inp?.focus();
                            return;
                        }
                        try {
                            new URL(raw);
                        } catch {
                            alert('Each link must start with https:// — check ' + raw);
                            inp?.focus();
                            return;
                        }
                        if (!/^https:/i.test(raw)) {
                            alert('Use HTTPS profile links only (starting with https://).');
                            inp?.focus();
                            return;
                        }
                    }
                } else if (step === ST.BANK) {
                    if (!validateBankPane()) {
                        return;
                    }
                }
                setStep(step + 1);
            });

            btnBack.addEventListener('click', () => setStep(step - 1));

            const initial = parseInt(String(root.getAttribute('data-initial-step') || '0'), 10);
            setStep(Number.isNaN(initial) ? 0 : initial);
            open();
        })();
    </script>
@endpush
