@extends('layouts.userpanel')

@section('title', 'Quotation '.$quotation->reference)

@push('styles')
    @php
        $invCssPath = public_path('css/quotation-invoice.css');
        $invCssVer = is_file($invCssPath) ? (string) filemtime($invCssPath) : '1';
    @endphp
    <link rel="stylesheet" href="{{ asset('css/quotation-invoice.css') }}?v={{ $invCssVer }}">
@endpush

@section('userpanel_content')
    <div class="userpanel-page up-quotation-invoice-page">
        @if (session('status'))
            <p class="up-quotation-flash" role="status">{{ session('status') }}</p>
        @endif

        @include('message::partials.quotation-invoice-body', [
            'quotation' => $quotation,
            'platformLabels' => $platformLabels,
            'showPaymentBadge' => true,
            'canPay' => $canPay ?? false,
        ])

        @if ($canPay ?? false)
            @include('payment::partials.quotation-pay-panel', [
                'quotation' => $quotation,
                'payout' => $payout ?? null,
                'payhereConfigured' => $payhereConfigured ?? false,
            ])
        @endif

        <div class="up-quotation-invoice-actions no-print">
            @if ($canPay ?? false)
                <form
                    method="post"
                    action="{{ route('portal.quotations.checkout', $quotation->uuid) }}"
                    class="up-quotation-pay-action-form"
                >
                    @csrf
                    <button type="submit" class="btn btn-gold up-quotation-pay-action">
                        <i class="fa-solid fa-credit-card" aria-hidden="true"></i>
                        Pay
                    </button>
                </form>
            @endif
            <a
                href="{{ route('portal.quotations.print', $quotation->uuid) }}"
                class="btn btn-outline"
                target="_blank"
                rel="noopener noreferrer"
            >
                <i class="fa-solid fa-file-pdf" aria-hidden="true"></i>
                Print PDF
            </a>
            <button type="button" class="btn btn-outline" data-up-quotation-print>
                <i class="fa-solid fa-print" aria-hidden="true"></i>
                Print
            </button>
            <a href="{{ route('portal.messages.show', $quotation->conversation_id) }}" class="btn btn-outline">
                <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                Back to chat
            </a>
        </div>
    </div>
@endsection

@push('scripts')
    @php
        $invJsPath = public_path('js/quotation-invoice.js');
        $invJsVer = is_file($invJsPath) ? (string) filemtime($invJsPath) : '1';
    @endphp
    <script src="{{ asset('js/quotation-invoice.js') }}?v={{ $invJsVer }}" defer></script>
@endpush
