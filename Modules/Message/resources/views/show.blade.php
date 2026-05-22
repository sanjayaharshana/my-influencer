@extends('layouts.userpanel')

@section('title', 'Chat with '.$counterpart->name)

@push('styles')
    @php
        $msgCssPath = public_path('css/messages.css');
        $msgCssVer = is_file($msgCssPath) ? (string) filemtime($msgCssPath) : '1';
    @endphp
    <link rel="stylesheet" href="{{ asset('css/messages.css') }}?v={{ $msgCssVer }}">
@endpush

@php
    $avatarUrl = $counterpart->profilePhotoPublicUrl();
    $initials = collect(preg_split('/\s+/', trim((string) $counterpart->name)))
        ->filter()
        ->take(2)
        ->map(fn ($w) => mb_strtoupper(mb_substr((string) $w, 0, 1)))
        ->implode('');
    if ($initials === '') {
        $initials = '?';
    }
@endphp

@section('userpanel_content')
    <div class="userpanel-page up-messages up-messages-thread">
        <div class="up-messages-thread-body">
            <nav class="up-messages-back" aria-label="Breadcrumb">
                <a href="{{ route('portal.messages.index') }}">
                    <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                    Back to Messages
                </a>
            </nav>

            <header class="up-messages-thread-head">
                <div class="up-messages-thread-peer">
                    <span class="up-messages-thread-avatar" aria-hidden="true">
                        @if ($avatarUrl)
                            <img src="{{ $avatarUrl }}" alt="" width="36" height="36" decoding="async" />
                        @else
                            <span class="up-messages-thread-avatar-fallback">{{ $initials }}</span>
                        @endif
                    </span>
                    <div>
                        <h1 class="up-messages-thread-name">{{ $counterpart->name }}</h1>
                        @if (filled(trim((string) ($counterpart->city ?? ''))))
                            <p class="up-messages-thread-meta">
                                <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                                {{ $counterpart->city }}
                            </p>
                        @endif
                    </div>
                </div>
                @if ($isCustomerViewer && $counterpart->isDiscoverableInfluencer() && \Illuminate\Support\Facades\Route::has('portal.explore-influencers.show'))
                    <a
                        href="{{ route('portal.explore-influencers.show', $counterpart) }}"
                        class="btn btn-outline up-messages-profile-link"
                    >
                        View profile
                    </a>
                @endif
            </header>

            <div class="up-messages-scroll" role="log" aria-live="polite" aria-relevant="additions" data-up-messages-scroll>
                @forelse ($messages as $message)
                    @include('message::partials.bubble', ['message' => $message])
                @empty
                    <p class="up-messages-thread-empty">No messages yet. Say hello below.</p>
                @endforelse
            </div>
        </div>

        <form
            method="post"
            action="{{ route('portal.messages.store', $conversation) }}"
            class="up-messages-compose up-messages-compose--dock"
            enctype="multipart/form-data"
            data-up-messages-form
        >
            @csrf
            @if ($showMessageSuggestions ?? false)
                @include('message::partials.compose-suggestions', [
                    'suggestions' => $messageSuggestions ?? [],
                ])
            @endif
            <label class="visually-hidden" for="upMessageBody">Message</label>
            <div class="up-messages-compose-bar">
                @include('message::partials.compose-voice', ['maxVoiceSeconds' => $maxVoiceSeconds ?? 120])
                <textarea
                    id="upMessageBody"
                    name="body"
                    class="up-messages-input @error('body') is-invalid @enderror"
                    rows="2"
                    placeholder="Write your message…"
                    maxlength="5000"
                >{{ old('body') }}</textarea>
                @if ($isInfluencerViewer ?? false)
                    @include('message::partials.compose-quotation-button', [
                        'questions' => $influencerQuestions ?? [],
                    ])
                @endif
                <button type="submit" class="btn btn-gold up-messages-send" data-up-text-send>
                    <i class="fa-solid fa-paper-plane" aria-hidden="true"></i>
                    <span>Send</span>
                </button>
            </div>
            @error('body')
                <p class="up-messages-error" role="alert">{{ $message }}</p>
            @enderror
            @error('audio')
                <p class="up-messages-error" role="alert">{{ $message }}</p>
            @enderror
        </form>
    </div>
@endsection

@if ($isInfluencerViewer ?? false)
    @section('portal_overlays')
        @include('message::partials.compose-quotation-modal', [
            'conversation' => $conversation,
            'packages' => $influencerPackages ?? [],
            'platforms' => $quotationPlatforms ?? [],
            'agreementText' => $influencerAgreementText ?? null,
        ])
    @endsection
@endif

@push('scripts')
    @php
        $voiceJsPath = public_path('js/message-voice.js');
        $voiceJsVer = is_file($voiceJsPath) ? (string) filemtime($voiceJsPath) : '1';
        $voicePlayerJsPath = public_path('js/message-voice-player.js');
        $voicePlayerJsVer = is_file($voicePlayerJsPath) ? (string) filemtime($voicePlayerJsPath) : '1';
        $quotationJsPath = public_path('js/message-quotation.js');
        $quotationJsVer = is_file($quotationJsPath) ? (string) filemtime($quotationJsPath) : '1';
    @endphp
    <script src="{{ asset('js/message-voice.js') }}?v={{ $voiceJsVer }}" defer></script>
    <script src="{{ asset('js/message-voice-player.js') }}?v={{ $voicePlayerJsVer }}" defer></script>
    <script src="{{ asset('js/message-quotation.js') }}?v={{ $quotationJsVer }}" defer></script>
    <script>
        (function () {
            var scroll = document.querySelector('[data-up-messages-scroll]');
            if (scroll) scroll.scrollTop = scroll.scrollHeight;

            document.querySelectorAll('[data-up-msg-suggestion]').forEach(function (chip) {
                chip.addEventListener('click', function () {
                    var text = chip.getAttribute('data-suggestion-text') || chip.textContent || '';
                    var input = document.getElementById('upMessageBody');
                    if (!input) return;
                    input.value = text.trim();
                    input.focus();
                    input.setSelectionRange(input.value.length, input.value.length);
                });
            });
        })();
    </script>
@endpush

@section('help_tips')
    @include('message::partials.help-conversation-list', [
        'conversations' => $conversations,
        'activeConversationId' => $conversation->id,
        'isCustomerViewer' => $isCustomerViewer,
    ])
@endsection
