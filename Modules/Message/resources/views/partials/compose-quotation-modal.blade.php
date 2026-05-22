@php
    $packages = $packages ?? [];
    $platforms = $platforms ?? [];
    $agreementText = $agreementText ?? null;
    $quotationStoreUrl = isset($conversation)
        ? route('portal.messages.quotations.store', $conversation)
        : '';
@endphp

<div
    id="upMessagesQuotationModal"
    class="up-messages-quotation-modal"
    data-up-quotation-modal
    data-quotation-store-url="{{ $quotationStoreUrl }}"
    data-app-name="{{ config('app.name', 'MyInfluence') }}"
    hidden
    aria-hidden="true"
>
    <div class="up-messages-quotation-backdrop" data-up-quotation-close tabindex="-1"></div>
    <div
        class="up-messages-quotation-dialog"
        role="dialog"
        aria-modal="true"
        aria-labelledby="upMessagesQuotationTitle"
    >
        <header class="up-messages-quotation-head">
            <h2 id="upMessagesQuotationTitle" class="up-messages-quotation-title">
                <i class="fa-solid fa-file-invoice" aria-hidden="true"></i>
                Quotation
            </h2>
            <button
                type="button"
                class="up-messages-quotation-close"
                data-up-quotation-close
                aria-label="Close quotation"
            >
                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
            </button>
        </header>

        <div class="up-messages-quotation-tabs" role="tablist" aria-label="Quotation type">
            <button
                type="button"
                class="up-messages-quotation-tab is-active"
                role="tab"
                id="upQuotationTabPackages"
                aria-selected="true"
                aria-controls="upQuotationPanelPackages"
                data-up-quotation-tab="packages"
            >
                <i class="fa-solid fa-box-open" aria-hidden="true"></i>
                Send My Packages
            </button>
            <button
                type="button"
                class="up-messages-quotation-tab"
                role="tab"
                id="upQuotationTabCustom"
                aria-selected="false"
                aria-controls="upQuotationPanelCustom"
                data-up-quotation-tab="custom"
            >
                <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                Custom Quotation
            </button>
        </div>

        <div class="up-messages-quotation-body">
            <div
                id="upQuotationPanelPackages"
                class="up-messages-quotation-panel is-active"
                role="tabpanel"
                aria-labelledby="upQuotationTabPackages"
                data-up-quotation-panel="packages"
            >
                <p class="up-messages-quotation-intro">
                    Select a package to send to the customer.
                </p>
                @if (count($packages) > 0)
                    <div class="up-messages-quotation-packages">
                        @foreach ($packages as $package)
                            @php
                                $pkgName = (string) ($package['name'] ?? 'Package');
                                $pkgDesc = trim((string) ($package['description'] ?? ''));
                                $pkgPrice = trim((string) ($package['price'] ?? ''));
                            @endphp
                            <article class="up-messages-package-card">
                                <div class="up-messages-package-card-body">
                                    <h3 class="up-messages-package-name">{{ $pkgName }}</h3>
                                    @if ($pkgDesc !== '')
                                        <p class="up-messages-package-desc">{{ $pkgDesc }}</p>
                                    @endif
                                    @if ($pkgPrice !== '')
                                        <p class="up-messages-package-price">{{ $pkgPrice }}</p>
                                    @endif
                                </div>
                                <button
                                    type="button"
                                    class="btn btn-gold up-messages-package-send"
                                    data-up-quotation-package-send
                                    data-package-name="{{ $pkgName }}"
                                    data-package-description="{{ $pkgDesc }}"
                                    data-package-price="{{ $pkgPrice }}"
                                >
                                    <i class="fa-solid fa-paper-plane" aria-hidden="true"></i>
                                    Send
                                </button>
                            </article>
                        @endforeach
                    </div>
                @else
                    <p class="up-messages-quotation-empty muted">No packages configured yet.</p>
                @endif
            </div>

            <div
                id="upQuotationPanelCustom"
                class="up-messages-quotation-panel"
                role="tabpanel"
                aria-labelledby="upQuotationTabCustom"
                data-up-quotation-panel="custom"
                hidden
            >
                <form
                    class="up-messages-quotation-form"
                    data-up-quotation-custom-form
                    method="post"
                    action="{{ $quotationStoreUrl }}"
                >
                    @csrf
                    <input type="hidden" name="type" value="custom" />
                    <div class="up-messages-qfield">
                        <label class="up-messages-qlabel" for="upQuotationCampaignName">Campaign name <span class="up-messages-qreq">*</span></label>
                        <input
                            type="text"
                            id="upQuotationCampaignName"
                            name="campaign_name"
                            class="up-messages-qinput"
                            maxlength="200"
                            required
                            autocomplete="off"
                        />
                    </div>

                    <div class="up-messages-qfield">
                        <label class="up-messages-qlabel" for="upQuotationDescription">Description <span class="up-messages-qopt">(optional)</span></label>
                        <textarea
                            id="upQuotationDescription"
                            name="description"
                            class="up-messages-qinput up-messages-qtextarea"
                            rows="3"
                            maxlength="2000"
                        ></textarea>
                    </div>

                    <div class="up-messages-qrow up-messages-qrow--4">
                        <div class="up-messages-qfield">
                            <label class="up-messages-qlabel" for="upQuotationRevisionCount">Revision count <span class="up-messages-qreq">*</span></label>
                            <input
                                type="number"
                                id="upQuotationRevisionCount"
                                name="revision_count"
                                class="up-messages-qinput"
                                min="0"
                                max="99"
                                step="1"
                                value="1"
                                required
                            />
                        </div>
                        <div class="up-messages-qfield">
                            <label class="up-messages-qlabel" for="upQuotationReelCount">Video reel count <span class="up-messages-qreq">*</span></label>
                            <input
                                type="number"
                                id="upQuotationReelCount"
                                name="reel_count"
                                class="up-messages-qinput"
                                min="0"
                                max="99"
                                step="1"
                                value="0"
                                required
                            />
                        </div>
                        <div class="up-messages-qfield">
                            <label class="up-messages-qlabel" for="upQuotationVideosCount">Videos count <span class="up-messages-qreq">*</span></label>
                            <input
                                type="number"
                                id="upQuotationVideosCount"
                                name="videos_count"
                                class="up-messages-qinput"
                                min="0"
                                max="99"
                                step="1"
                                value="0"
                                required
                            />
                        </div>
                        <div class="up-messages-qfield">
                            <label class="up-messages-qlabel" for="upQuotationMaxDuration">Maximum duration per video <span class="up-messages-qreq">*</span></label>
                            <input
                                type="text"
                                id="upQuotationMaxDuration"
                                name="max_video_duration"
                                class="up-messages-qinput"
                                placeholder="e.g. 60 sec, 3 min"
                                maxlength="32"
                                required
                            />
                        </div>
                    </div>

                    <div class="up-messages-qrow">
                        <div class="up-messages-qfield">
                            <label class="up-messages-qlabel" for="upQuotationDeliveryDate">Delivery date <span class="up-messages-qreq">*</span></label>
                            <input
                                type="date"
                                id="upQuotationDeliveryDate"
                                name="delivery_date"
                                class="up-messages-qinput"
                                required
                            />
                        </div>
                        <div class="up-messages-qfield">
                            <label class="up-messages-qlabel" for="upQuotationPrice">Price <span class="up-messages-qreq">*</span></label>
                            <input
                                type="text"
                                id="upQuotationPrice"
                                name="price"
                                class="up-messages-qinput"
                                placeholder="e.g. LKR 50,000"
                                maxlength="64"
                                required
                            />
                        </div>
                    </div>

                    <fieldset class="up-messages-qfield">
                        <legend class="up-messages-qlabel">Target audience platforms <span class="up-messages-qreq">*</span></legend>
                        <div class="up-messages-platform-grid">
                            @foreach ($platforms as $key => $meta)
                                <label class="up-messages-platform-check">
                                    <input
                                        type="checkbox"
                                        name="platforms[]"
                                        value="{{ $key }}"
                                        class="up-messages-platform-input"
                                    />
                                    <span class="up-messages-platform-ui">
                                        <i class="{{ $meta['icon'] ?? 'fa-solid fa-globe' }}" aria-hidden="true"></i>
                                        {{ $meta['label'] ?? ucfirst($key) }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>

                    <label class="up-messages-qcheck">
                        <input type="checkbox" name="customer_upload" value="1" class="up-messages-qcheck-input" />
                        <span>Customer can upload brand / campaign content for me to use</span>
                    </label>

                    <div class="up-messages-qfield">
                        <label class="up-messages-qlabel" for="upQuotationAudienceTags">Target audience category</label>
                        <p class="up-messages-qhint">Add tags (press Enter or comma).</p>
                        <div class="up-messages-tags" data-up-quotation-tags>
                            <div class="up-messages-tags-chips" data-up-quotation-tags-chips></div>
                            <input
                                type="text"
                                id="upQuotationAudienceTags"
                                class="up-messages-tags-input"
                                data-up-quotation-tags-input
                                placeholder="e.g. Gen Z, Beauty, Colombo"
                                maxlength="48"
                                autocomplete="off"
                            />
                        </div>
                    </div>

                    <div class="up-messages-agreement-block">
                        <p class="up-messages-qlabel">Influencer common agreement</p>
                        <div class="up-messages-agreement-scroll" tabindex="0" role="region" aria-label="Agreement text">
                            @if (filled($agreementText))
                                <pre class="up-messages-agreement-pre">{{ $agreementText }}</pre>
                            @else
                                <p class="up-messages-quotation-empty muted">Agreement text is not available.</p>
                            @endif
                        </div>
                        <label class="up-messages-qcheck up-messages-qcheck--agree">
                            <input
                                type="checkbox"
                                name="agreement_accepted"
                                value="1"
                                class="up-messages-qcheck-input"
                                data-up-quotation-agreement
                                required
                            />
                            <span>I agree to the Influencer common agreement above</span>
                        </label>
                    </div>

                    <p class="up-messages-quotation-form-error" data-up-quotation-form-error hidden role="alert"></p>

                    <div class="up-messages-quotation-form-actions">
                        <button type="button" class="btn btn-outline" data-up-quotation-close>Cancel</button>
                        <button type="submit" class="btn btn-gold">
                            <i class="fa-solid fa-paper-plane" aria-hidden="true"></i>
                            Send quotation
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
