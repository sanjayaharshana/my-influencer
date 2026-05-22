@php
    use Modules\Payment\Support\PayoutDetails;

    $payout = $payout ?? PayoutDetails::fromUser($quotation->influencer);
    $payhereConfigured = $payhereConfigured ?? (
        filled(config('payment.payhere.merchant_id'))
        && filled(config('payment.payhere.merchant_secret'))
    );
@endphp

<section class="up-quotation-pay-panel" id="upQuotationPayPanel">
    <h2 class="up-quotation-pay-title">
        <i class="fa-solid fa-credit-card" aria-hidden="true"></i>
        Pay this quotation
    </h2>

    @if ($payhereConfigured)
        <p class="up-quotation-pay-lead">
            Pay <strong>{{ $quotation->price }}</strong> securely with PayHere (cards, mobile wallets &amp; more).
        </p>
        <form
            method="post"
            action="{{ route('portal.quotations.checkout', $quotation->uuid) }}"
            class="up-quotation-pay-form"
        >
            @csrf
            <button type="submit" class="btn btn-gold up-quotation-pay-submit">
                <i class="fa-solid fa-lock" aria-hidden="true"></i>
                Pay with PayHere
            </button>
        </form>
    @else
        <p class="up-quotation-pay-note muted">
            Online payment is not configured yet. Use bank transfer below or contact support.
        </p>
    @endif

    <details class="up-quotation-pay-bank-transfer">
        <summary>Pay by bank transfer instead</summary>
        <p class="up-quotation-pay-lead">
            Transfer <strong>{{ $quotation->price }}</strong> and include reference
            <strong>{{ $quotation->reference }}</strong> in your payment note.
        </p>
        @if ($payout->hasBankAccount())
            <dl class="up-quotation-pay-bank">
                <div>
                    <dt>Bank</dt>
                    <dd>{{ $payout->bankName }}</dd>
                </div>
                @if (filled($payout->branch))
                    <div>
                        <dt>Branch</dt>
                        <dd>{{ $payout->branch }}</dd>
                    </div>
                @endif
                <div>
                    <dt>Account name</dt>
                    <dd>{{ $payout->accountName }}</dd>
                </div>
                <div>
                    <dt>Account number</dt>
                    <dd>{{ $payout->accountNumber }}</dd>
                </div>
            </dl>
        @else
            <p class="up-quotation-pay-note muted">
                Bank details are not on file. Please confirm payment details with the influencer in chat before paying.
            </p>
        @endif
        <form
            method="post"
            action="{{ route('portal.quotations.pay', $quotation->uuid) }}"
            class="up-quotation-pay-form"
            onsubmit="return confirm('Confirm that you have completed payment for {{ $quotation->reference }}?');"
        >
            @csrf
            <button type="submit" class="btn btn-outline up-quotation-pay-submit">
                <i class="fa-solid fa-building-columns" aria-hidden="true"></i>
                I have paid (bank transfer)
            </button>
        </form>
    </details>
</section>
