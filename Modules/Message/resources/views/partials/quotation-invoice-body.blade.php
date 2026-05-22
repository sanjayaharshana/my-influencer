@php
    $showPaymentBadge = $showPaymentBadge ?? true;
@endphp

<div class="up-quotation-invoice" id="upQuotationInvoicePrint">
    <header class="up-quotation-invoice-head">
        <div>
            <p class="up-quotation-invoice-kicker">Campaign quotation / invoice</p>
            <h1 class="up-quotation-invoice-title">{{ $quotation->reference }}</h1>
            <p class="up-quotation-invoice-meta">
                Issued {{ $quotation->created_at->format('M j, Y g:i A') }}
                · {{ $quotation->isPackage() ? 'Package' : 'Custom quotation' }}
                @if ($showPaymentBadge)
                    ·
                    @if ($quotation->isPaid())
                        <span class="up-quotation-status up-quotation-status--paid">Paid</span>
                    @else
                        <span class="up-quotation-status up-quotation-status--pending">Payment pending</span>
                    @endif
                @endif
            </p>
        </div>
        <div class="up-quotation-invoice-parties">
            <div>
                <span class="up-quotation-invoice-label">From</span>
                <strong>{{ $quotation->influencer->name }}</strong>
            </div>
            <div>
                <span class="up-quotation-invoice-label">To</span>
                <strong>{{ $quotation->customer->name }}</strong>
            </div>
        </div>
    </header>

    <section class="up-quotation-invoice-block">
        <h2>Campaign</h2>
        <dl class="up-quotation-invoice-dl">
            <div>
                <dt>Name</dt>
                <dd>{{ $quotation->campaign_name ?? $quotation->package_name ?? '—' }}</dd>
            </div>
            @if (filled(trim((string) ($quotation->description ?? ''))))
                <div>
                    <dt>Description</dt>
                    <dd>{{ $quotation->description }}</dd>
                </div>
            @endif
            @if ($quotation->isCustom())
                <div>
                    <dt>Revision count</dt>
                    <dd>{{ $quotation->revision_count }}</dd>
                </div>
                <div>
                    <dt>Video reel count</dt>
                    <dd>{{ $quotation->reel_count }}</dd>
                </div>
                <div>
                    <dt>Videos count</dt>
                    <dd>{{ $quotation->videos_count }}</dd>
                </div>
                @if (filled(trim((string) ($quotation->max_video_duration ?? ''))))
                    <div>
                        <dt>Maximum duration per video</dt>
                        <dd>{{ $quotation->max_video_duration }}</dd>
                    </div>
                @endif
            @endif
            @if ($quotation->delivery_date)
                <div>
                    <dt>Delivery date</dt>
                    <dd>{{ $quotation->delivery_date->format('M j, Y') }}</dd>
                </div>
            @endif
        </dl>
    </section>

    @if ($quotation->isCustom())
        <section class="up-quotation-invoice-block">
            <h2>Audience &amp; platforms</h2>
            <dl class="up-quotation-invoice-dl">
                <div>
                    <dt>Platforms</dt>
                    <dd>
                        @if (count($platformLabels) > 0)
                            {{ implode(', ', $platformLabels) }}
                        @else
                            —
                        @endif
                    </dd>
                </div>
                <div>
                    <dt>Customer can upload content</dt>
                    <dd>{{ $quotation->customer_can_upload ? 'Yes' : 'No' }}</dd>
                </div>
                @if (is_array($quotation->audience_tags) && count($quotation->audience_tags) > 0)
                    <div>
                        <dt>Target audience categories</dt>
                        <dd>
                            <ul class="up-quotation-invoice-tags">
                                @foreach ($quotation->audience_tags as $tag)
                                    <li>{{ $tag }}</li>
                                @endforeach
                            </ul>
                        </dd>
                    </div>
                @endif
            </dl>
        </section>
    @endif

    <section class="up-quotation-invoice-total">
        <div class="up-quotation-invoice-total-main">
            <span>Total price</span>
            <strong>{{ $quotation->price ?? '—' }}</strong>
        </div>
        @if ($canPay ?? false)
            <form
                method="post"
                action="{{ route('portal.quotations.checkout', $quotation->uuid) }}"
                class="up-quotation-pay-cta-form"
            >
                @csrf
                <button type="submit" class="btn btn-gold up-quotation-pay-cta">
                    <i class="fa-solid fa-credit-card" aria-hidden="true"></i>
                    Pay
                </button>
            </form>
        @endif
    </section>

    @if ($quotation->isPaid() && $quotation->paid_at)
        <p class="up-quotation-invoice-foot muted">
            Paid on {{ $quotation->paid_at->format('M j, Y g:i A') }}.
        </p>
    @elseif ($quotation->agreement_accepted_at)
        <p class="up-quotation-invoice-foot muted">
            Influencer confirmed the common agreement on
            {{ $quotation->agreement_accepted_at->format('M j, Y g:i A') }}.
        </p>
    @endif
</div>
