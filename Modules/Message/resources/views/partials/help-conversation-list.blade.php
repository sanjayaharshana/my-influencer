@php
    $conversations = $conversations ?? collect();
    $activeConversationId = $activeConversationId ?? null;
    $isCustomerViewer = $isCustomerViewer ?? auth()->user()?->hasRole('customer');
@endphp

<div class="up-help-inner up-messages-help-panel">
    <p class="up-help-kicker">Messages</p>
    <h2 class="up-help-title">Conversations</h2>

    @if ($conversations->isEmpty())
        <p class="up-messages-help-empty">No conversations yet.</p>
        @if ($isCustomerViewer && \Illuminate\Support\Facades\Route::has('portal.explore-influencers.index'))
            <p class="up-messages-help-foot">
                <a href="{{ route('portal.explore-influencers.index') }}">Explore Influencers</a>
            </p>
        @endif
    @else
        <div class="up-messages-help-list" role="list">
            @foreach ($conversations as $conversation)
                @include('message::partials.thread-list-item', [
                    'conversation' => $conversation,
                    'activeConversationId' => $activeConversationId,
                    'variant' => 'sidebar',
                ])
            @endforeach
        </div>
    @endif
</div>
