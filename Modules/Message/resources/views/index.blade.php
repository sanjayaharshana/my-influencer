@extends('layouts.userpanel')

@section('title', 'Messages')

@push('styles')
    @php
        $msgCssPath = public_path('css/messages.css');
        $msgCssVer = is_file($msgCssPath) ? (string) filemtime($msgCssPath) : '1';
    @endphp
    <link rel="stylesheet" href="{{ asset('css/messages.css') }}?v={{ $msgCssVer }}">
@endpush

@section('userpanel_content')
    <div class="userpanel-page up-messages up-messages-inbox">
        <header class="up-messages-head">
            <div>
                <h1 class="up-messages-title">Messages</h1>
                <p class="up-messages-lead">
                    @if ($isCustomerViewer)
                        Your conversations with creators.
                    @else
                        Messages from customers.
                    @endif
                </p>
            </div>
            @if ($isCustomerViewer && \Illuminate\Support\Facades\Route::has('portal.explore-influencers.index'))
                <a href="{{ route('portal.explore-influencers.index') }}" class="btn btn-outline up-messages-explore-link">
                    <i class="fa-solid fa-compass" aria-hidden="true"></i>
                    Explore Influencers
                </a>
            @endif
        </header>

        <div class="up-messages-thread-list" role="list">
            @forelse ($conversations as $conversation)
                @include('message::partials.thread-list-item', ['conversation' => $conversation])
            @empty
                <div class="up-messages-empty">
                    <i class="fa-solid fa-comments" aria-hidden="true"></i>
                    <p>No conversations yet.</p>
                    <p class="up-messages-empty-hint">
                        @if ($isCustomerViewer)
                            Contact a creator from Explore Influencers to start messaging.
                        @else
                            When a customer contacts you, the conversation will appear here.
                        @endif
                    </p>
                </div>
            @endforelse
        </div>
    </div>
@endsection

@section('help_tips')
    @include('message::partials.help-conversation-list', [
        'conversations' => $conversations,
        'activeConversationId' => null,
        'isCustomerViewer' => $isCustomerViewer,
    ])
@endsection
