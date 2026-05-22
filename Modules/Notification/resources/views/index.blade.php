@extends('layouts.userpanel')

@section('title', 'Notifications')

@section('userpanel_content')
    <div class="userpanel-page up-notifications">
        <header class="section-head up-notify-head">
            <div>
                <h1 style="margin: 0;">Notifications</h1>
                <p class="muted" style="margin: 0.35rem 0 0; font-size: 0.85rem;">
                    Alerts and updates for your workspace.
                </p>
            </div>
            @if (($notificationUnreadCount ?? 0) > 0)
                <form method="POST" action="{{ route('notifications.read-all') }}" class="up-notify-clear-form">
                    @csrf
                    <button type="submit" class="btn btn-outline up-notify-clear">
                        Mark all read
                    </button>
                </form>
            @endif
        </header>

        <div class="up-notify-list" role="feed" aria-busy="false">
            @forelse ($notifications as $notification)
                @php
                    $payload = $notification->data ?? [];
                    $title = $payload['title'] ?? __('Notification');
                    $body = $payload['body'] ?? '';
                    $actionUrl = $payload['action_url'] ?? null;
                    $read = $notification->read_at !== null;
                @endphp
                <article
                    class="up-notify-card{{ $read ? ' is-read' : '' }}"
                    aria-label="{{ $read ? '' : 'Unread. ' }} {{ $title }}"
                >
                    <div class="up-notify-card-body">
                        <h2 class="up-notify-card-title">{{ $title }}</h2>
                        @if ($body !== '')
                            <p class="up-notify-card-text">{{ $body }}</p>
                        @endif
                        <time class="up-notify-card-time" datetime="{{ $notification->created_at->toAtomString() }}">
                            {{ $notification->created_at->diffForHumans() }}
                        </time>
                    </div>
                    <div class="up-notify-card-actions">
                        @if ($actionUrl)
                            <a href="{{ $actionUrl }}" class="btn btn-outline up-notify-open">Open</a>
                        @endif
                        @if (! $read)
                            <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-outline">Mark read</button>
                            </form>
                        @endif
                    </div>
                </article>
            @empty
                <p class="up-notify-empty muted">You're all caught up — no notifications yet.</p>
            @endforelse
        </div>

        @if ($notifications instanceof \Illuminate\Pagination\AbstractPaginator && $notifications->hasPages())
            <nav class="up-notify-page" aria-label="Notification pages">
                {!! $notifications->links('pagination::simple-bootstrap-5') !!}
            </nav>
        @endif
    </div>
@endsection
