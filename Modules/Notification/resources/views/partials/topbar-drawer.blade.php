<div class="up-notif-wrap" id="upNotifWrap">
    <button
        type="button"
        class="up-notif-btn"
        id="upNotifBtn"
        aria-haspopup="true"
        aria-expanded="false"
        aria-controls="upNotifDropdown"
        title="Notifications"
        @if (($notificationUnreadCount ?? 0) > 0)
            aria-label="Notifications, {{ $notificationUnreadCount }} unread"
        @else
            aria-label="Notifications"
        @endif
    >
        <span class="up-notif-icon" aria-hidden="true"><i class="fa-solid fa-bell"></i></span>
        @if (($notificationUnreadCount ?? 0) > 0)
            <span class="up-notif-badge" aria-hidden="true">{{ $notificationUnreadCount > 9 ? '9+' : $notificationUnreadCount }}</span>
        @endif
    </button>

    <div class="up-notif-dropdown" id="upNotifDropdown" role="menu" aria-hidden="true">
        <div class="up-notif-dropdown-head">
            <span class="up-notif-dropdown-title">Notifications</span>
            @if (($notificationUnreadCount ?? 0) > 0)
                <form method="POST" action="{{ route('notifications.read-all') }}" class="up-notif-inline-form">
                    @csrf
                    <button type="submit" class="up-notif-muted-link">Mark all read</button>
                </form>
            @endif
        </div>

        @if (($notificationDrawerItems ?? collect())->isEmpty())
            <p class="up-notif-drawer-empty">No notifications.</p>
        @else
            <ul class="up-notif-drawer-list" role="presentation">
                @foreach ($notificationDrawerItems as $n)
                    @php
                        $p = $n->data ?? [];
                        $lt = $p['title'] ?? 'Notification';
                        $lb = $p['body'] ?? '';
                        $actionUrl = $p['action_url'] ?? null;
                        $read = $n->read_at !== null;
                    @endphp
                    <li role="presentation">
                        @if ($actionUrl)
                            <a href="{{ $actionUrl }}" class="up-notif-drawer-item up-notif-drawer-link{{ $read ? ' is-read' : '' }}" role="menuitem">
                                <span class="up-notif-drawer-item-text">
                                    <span class="up-notif-drawer-title">{{ \Illuminate\Support\Str::limit($lt, 64) }}</span>
                                    @if ($lb !== '')
                                        <span class="up-notif-drawer-body">{{ \Illuminate\Support\Str::limit($lb, 90) }}</span>
                                    @endif
                                    <span class="up-notif-drawer-time">{{ $n->created_at->diffForHumans() }}</span>
                                </span>
                            </a>
                        @else
                            <div class="up-notif-drawer-item{{ $read ? ' is-read' : '' }}" role="group">
                                <div class="up-notif-drawer-item-text">
                                    <span class="up-notif-drawer-title">{{ \Illuminate\Support\Str::limit($lt, 64) }}</span>
                                    @if ($lb !== '')
                                        <span class="up-notif-drawer-body">{{ \Illuminate\Support\Str::limit($lb, 90) }}</span>
                                    @endif
                                    <span class="up-notif-drawer-time">{{ $n->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif

        <div class="up-notif-dropdown-footer">
            <a href="{{ route('notifications.index') }}" class="up-notif-see-all">View all</a>
        </div>
    </div>
</div>
