@extends('layouts.userpanel')

@section('title', 'Pay '.$quotation->reference)

@section('userpanel_content')
    <div class="userpanel-page up-payment-checkout-page">
        <p class="up-quotation-flash" role="status">Redirecting to PayHere secure checkout…</p>
        <p class="muted">Quotation <strong>{{ $quotation->reference }}</strong> · {{ $session->fields['amount'] ?? '' }} {{ $session->fields['currency'] ?? '' }}</p>

        @if ($session->useJavascriptSdk)
            <form id="upPayHereCheckoutForm" method="post" action="{{ $session->actionUrl }}" class="up-payment-checkout-fallback" hidden>
                @foreach ($session->fields as $name => $value)
                    <input type="hidden" name="{{ $name }}" value="{{ is_bool($value) ? ($value ? '1' : '0') : $value }}">
                @endforeach
                <button type="submit" class="btn btn-gold">Continue to PayHere</button>
            </form>
            <noscript>
                <form method="post" action="{{ $session->actionUrl }}">
                    @foreach ($session->fields as $name => $value)
                        <input type="hidden" name="{{ $name }}" value="{{ is_bool($value) ? ($value ? '1' : '0') : $value }}">
                    @endforeach
                    <button type="submit" class="btn btn-gold">Continue to PayHere</button>
                </form>
            </noscript>
        @else
            <form method="post" action="{{ $session->actionUrl }}" id="upPayHereCheckoutForm">
                @foreach ($session->fields as $name => $value)
                    <input type="hidden" name="{{ $name }}" value="{{ is_bool($value) ? ($value ? '1' : '0') : $value }}">
                @endforeach
                <button type="submit" class="btn btn-gold">Continue to PayHere</button>
            </form>
        @endif

        <p class="muted" style="margin-top: 1rem;">
            <a href="{{ route('portal.quotations.show', $quotation->uuid) }}">Back to invoice</a>
        </p>
    </div>
@endsection

@push('scripts')
    @if ($session->useJavascriptSdk && filled($session->sdkScriptUrl))
        <script src="{{ $session->sdkScriptUrl }}"></script>
        <script>
            (function () {
                var fields = @json($session->fields);
                var payment = Object.assign({ sandbox: @json((bool) config('payment.payhere.sandbox', true)) }, fields);

                function startPayHere() {
                    if (typeof payhere !== 'undefined' && typeof payhere.startPayment === 'function') {
                        payhere.onCompleted = function () {
                            window.location.href = payment.return_url;
                        };
                        payhere.onDismissed = function () {
                            window.location.href = payment.cancel_url;
                        };
                        payhere.onError = function () {
                            var form = document.getElementById('upPayHereCheckoutForm');
                            if (form) {
                                form.hidden = false;
                            }
                        };
                        payhere.startPayment(payment);
                        return;
                    }
                    var form = document.getElementById('upPayHereCheckoutForm');
                    if (form) {
                        form.hidden = false;
                    }
                }

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', startPayHere);
                } else {
                    startPayHere();
                }
            })();
        </script>
    @else
        <script>
            document.getElementById('upPayHereCheckoutForm')?.submit();
        </script>
    @endif
@endpush
