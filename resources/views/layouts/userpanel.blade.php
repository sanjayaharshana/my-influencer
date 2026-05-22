<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'User panel') — {{ config('app.name', 'MyInfluence') }}</title>
    <script>
        try {
            if (localStorage.getItem('mi-theme') === 'light') {
                document.documentElement.setAttribute('data-theme', 'light');
            }
        } catch (e) {}
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    @php
        $siteCssPath = public_path('css/site.css');
        $siteCssVer = is_file($siteCssPath) ? (string) filemtime($siteCssPath) : '1';
    @endphp
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ $siteCssVer }}">
    @stack('styles')
</head>
<body class="userpanel-body">
    @php
        $user = auth()->user();
        $initial = $user?->name ? \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($user->name, 0, 1)) : '?';
    @endphp

    <div class="userpanel-shell">
        <aside class="userpanel-sidebar" aria-label="User panel navigation">
            <div class="userpanel-sidebar-inner">
                <a href="{{ url('/') }}" class="userpanel-sidebar-brand">
                    <span class="brand-mark" aria-hidden="true">IM</span>
                    <span class="userpanel-sidebar-brand-text">MyInfluence</span>
                </a>

                <p class="userpanel-nav-label">Menu</p>
                <nav class="userpanel-nav">
                    <a
                        href="{{ url('/portal') }}"
                        class="userpanel-nav-link {{ request()->is('portal') ? 'is-active' : '' }}"
                        @if (request()->is('portal')) aria-current="page" @endif
                    >
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M4 10.5L12 4L20 10.5V19C20 19.5523 19.5523 20 19 20H5C4.44772 20 4 19.5523 4 19V10.5Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                            <path d="M9 20V12H15V20" stroke="currentColor" stroke-width="1.5" />
                        </svg>
                        Dashboard
                    </a>
                    @if (auth()->user()?->hasRole('customer') && \Illuminate\Support\Facades\Route::has('portal.explore-influencers.index'))
                        <a
                            href="{{ route('portal.explore-influencers.index') }}"
                            class="userpanel-nav-link {{ request()->routeIs('portal.explore-influencers.*') ? 'is-active' : '' }}"
                            @if (request()->routeIs('portal.explore-influencers.*')) aria-current="page" @endif
                        >
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M12 3L14.4 8.1L20 8.8L16 12.7L17 18.3L12 15.5L7 18.3L8 12.7L4 8.8L9.6 8.1L12 3Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                                <circle cx="17" cy="17" r="4" stroke="currentColor" stroke-width="1.5" />
                                <path d="M19.5 19.5L21.5 21.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                            </svg>
                            Explore Influencers
                        </a>
                    @endif
                    @if (
                        \Illuminate\Support\Facades\Route::has('portal.messages.index')
                        && (auth()->user()?->hasRole('customer') || auth()->user()?->hasRole('influencer'))
                    )
                        <a
                            href="{{ route('portal.messages.index') }}"
                            class="userpanel-nav-link {{ request()->routeIs('portal.messages.*') ? 'is-active' : '' }}"
                            @if (request()->routeIs('portal.messages.*')) aria-current="page" @endif
                        >
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M21 5.5L12 11.5L3 5.5" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                                <path d="M3 5.5H21V18.5H3V5.5Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                            </svg>
                            Messages
                            @if (($messageUnreadCount ?? 0) > 0)
                                <span class="userpanel-nav-badge" aria-hidden="true">{{ $messageUnreadCount > 9 ? '9+' : $messageUnreadCount }}</span>
                            @endif
                        </a>
                    @endif
                    @if (
                        \Illuminate\Support\Facades\Route::has('portal.payments.index')
                        && (auth()->user()?->hasRole('customer') || auth()->user()?->hasRole('influencer'))
                    )
                        <a
                            href="{{ route('portal.payments.index') }}"
                            class="userpanel-nav-link {{ request()->routeIs('portal.payments.*') ? 'is-active' : '' }}"
                            @if (request()->routeIs('portal.payments.*')) aria-current="page" @endif
                        >
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M12 2V22M17 5H9.5C8.57174 5 7.6815 5.36875 7.02513 6.02513C6.36875 6.6815 6 7.57174 6 8.5C6 9.42826 6.36875 10.3185 7.02513 10.9749C7.6815 11.6313 8.57174 12 9.5 12H14.5C15.4283 12 16.3185 12.3687 16.9749 13.0251C17.6313 13.6815 18 14.5717 18 15.5C18 16.4283 17.6313 17.3185 16.9749 17.9749C16.3185 18.6313 15.4283 19 14.5 19H6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            Payments
                        </a>
                    @endif
                    <a
                        href="{{ route('tasks.index') }}"
                        class="userpanel-nav-link {{ request()->is('tasks') || request()->is('tasks/*') ? 'is-active' : '' }}"
                        @if (request()->is('tasks') || request()->is('tasks/*')) aria-current="page" @endif
                    >
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M9 11L12 14L22 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M21 12V19C21 19.5304 20.7893 20.0391 20.4142 20.4142C20.0391 20.7893 19.5304 21 19 21H5C4.46957 21 3.96086 20.7893 3.58579 20.4142C3.21071 20.0391 3 19.5304 3 19V5C3 4.46957 3.21071 3.96086 3.58579 3.58579C3.96086 3.21071 4.46957 3 5 3H16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        Tasks
                    </a>
                    <a
                        href="{{ url('/meetings') }}"
                        class="userpanel-nav-link {{ request()->is('meetings') ? 'is-active' : '' }}"
                        @if (request()->is('meetings')) aria-current="page" @endif
                    >
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="16" rx="2" stroke="currentColor" stroke-width="1.5" />
                            <path d="M3 10H21" stroke="currentColor" stroke-width="1.5" />
                            <path d="M8 15H10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                        </svg>
                        Meetings
                    </a>
                    @if (\Illuminate\Support\Facades\Route::has('notifications.index'))
                        <a
                            href="{{ route('notifications.index') }}"
                            class="userpanel-nav-link {{ request()->routeIs('notifications.*') ? 'is-active' : '' }}"
                            @if (request()->routeIs('notifications.*')) aria-current="page" @endif
                        >
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M14.25 21H9.75C9.53478 21 9.32931 21.0895 9.17686 21.2396C9.02442 21.3897 9.00101 21.5795 9.11292 21.7516C10.0695 23.2975 13.9545 23.2975 14.8871 21.7516C14.9935 21.5795 14.9756 21.3897 14.8131 21.2396C14.6506 21.0895 14.4457 21 14.25 21Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M17.8346 8.83449C17.8346 6.97438 17.0865 5.22638 15.7755 4.06999C13.9575 2.51999 10.9575 2.59499 9.23949 4.06999C7.89802 5.23733 7.13995 7.03631 7.13995 9.07499C7.13995 10.9744 7.08995 12.9744 5.97495 14.9744C9.97495 16.9744 14 16.9744 18 14.9744C16.9744 13.9744 16.8346 11.9744 16.8346 10.9744" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                            </svg>
                            Notifications
                            @if (($notificationUnreadCount ?? 0) > 0)
                                <span class="userpanel-nav-badge" aria-hidden="true">{{ $notificationUnreadCount > 9 ? '9+' : $notificationUnreadCount }}</span>
                            @endif
                        </a>
                    @endif
                </nav>

            </div>
        </aside>

        <div class="userpanel-stage">

            <header class="userpanel-topbar">
                <span class="userpanel-topbar-label">@yield('title', 'Dashboard')</span>

                <div class="up-navbar-right">
                    @hasSection('topbar_right')
                        <div class="userpanel-topbar-tools">
                            @yield('topbar_right')
                        </div>
                    @endif
                    @if (\Illuminate\Support\Facades\Route::has('portal.influencer-profile.show') && auth()->user()?->hasRole('influencer'))
                        <a
                            href="{{ route('portal.influencer-profile.show') }}"
                            class="up-topbar-profile-btn"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            <i class="fa-solid fa-id-card" aria-hidden="true"></i>
                            <span class="up-topbar-profile-btn-label">View my profile</span>
                        </a>
                    @endif
                    @if (\Illuminate\Support\Facades\Route::has('notifications.index'))
                        @include('notification::partials.topbar-drawer')
                    @endif
                    <div class="up-profile-wrap" id="upProfileWrap">
                        <button
                            type="button"
                            class="up-profile-btn"
                            id="upProfileBtn"
                            aria-haspopup="true"
                            aria-expanded="false"
                            aria-controls="upProfileDropdown"
                        >
                            <span class="up-profile-avatar" aria-hidden="true">{{ $initial }}</span>
                            <span class="up-profile-name">{{ $user?->name ?? 'Member' }}</span>
                            <svg class="up-profile-chevron" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M6 9L12 15L18 9" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>

                        <div class="up-profile-dropdown" id="upProfileDropdown" role="menu" aria-hidden="true">
                            <div class="up-dropdown-header">
                                <span class="up-dropdown-avatar" aria-hidden="true">{{ $initial }}</span>
                                <div class="up-dropdown-meta">
                                    <strong>{{ $user?->name ?? 'Member' }}</strong>
                                    <span>{{ $user?->email ?? '' }}</span>
                                </div>
                            </div>
                            <div class="up-dropdown-divider"></div>
                            <a href="{{ url('/portal') }}" class="up-dropdown-item" role="menuitem">
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 10.5L12 4L20 10.5V19C20 19.5523 19.5523 20 19 20H5C4.44772 20 4 19.5523 4 19V10.5Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M9 20V12H15V20" stroke="currentColor" stroke-width="1.5"/></svg>
                                Dashboard
                            </a>
                            @if (auth()->user()?->hasRole('customer') && \Illuminate\Support\Facades\Route::has('portal.explore-influencers.index'))
                                <a href="{{ route('portal.explore-influencers.index') }}" class="up-dropdown-item" role="menuitem">
                                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3L14.4 8.1L20 8.8L16 12.7L17 18.3L12 15.5L7 18.3L8 12.7L4 8.8L9.6 8.1L12 3Z" stroke="currentColor" stroke-width="1.5"/></svg>
                                    Explore Influencers
                                </a>
                            @endif
                            @if (
                                \Illuminate\Support\Facades\Route::has('portal.messages.index')
                                && (auth()->user()?->hasRole('customer') || auth()->user()?->hasRole('influencer'))
                            )
                                <a href="{{ route('portal.messages.index') }}" class="up-dropdown-item" role="menuitem">
                                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M21 5.5L12 11.5L3 5.5" stroke="currentColor" stroke-width="1.5"/><path d="M3 5.5H21V18.5H3V5.5Z" stroke="currentColor" stroke-width="1.5"/></svg>
                                    Messages
                                </a>
                            @endif
                            <a href="{{ route('tasks.index') }}" class="up-dropdown-item" role="menuitem">
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M9 11L12 14L22 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M21 12V19C21 19.5523 20.5523 21 20 21H5C4.44772 21 4 20.5523 4 20V5C4 4.44772 4.44772 4 5 4H16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                                Tasks
                            </a>
                            <a href="{{ url('/meetings') }}" class="up-dropdown-item" role="menuitem">
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M3 10H21" stroke="currentColor" stroke-width="1.5"/></svg>
                                Meetings
                            </a>
                            <div class="up-dropdown-divider"></div>
                            <div class="up-theme-switch-row" role="group" aria-labelledby="upThemeSwitchLabel">
                                <span id="upThemeSwitchLabel" class="up-theme-switch-heading">Appearance</span>
                                <div class="up-theme-switch-controls">
                                    <span class="up-theme-switch-caption" id="upThemeCaptionDark">Dark</span>
                                    <button
                                        type="button"
                                        id="upThemeSwitch"
                                        class="up-theme-switch"
                                        role="switch"
                                        aria-checked="false"
                                        aria-labelledby="upThemeSwitchLabel"
                                        aria-describedby="upThemeCaptionDark upThemeCaptionLight"
                                    >
                                        <span class="up-theme-switch-track" aria-hidden="true">
                                            <span class="up-theme-switch-thumb"></span>
                                        </span>
                                    </button>
                                    <span class="up-theme-switch-caption" id="upThemeCaptionLight">Light</span>
                                </div>
                            </div>
                            <div class="up-dropdown-divider"></div>
                            <form method="POST" action="{{ route('logout') }}" role="none">
                                @csrf
                                <button type="submit" class="up-dropdown-item up-dropdown-logout" role="menuitem">
                                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M15 3H19C19.5523 3 20 3.44772 20 4V20C20 20.5523 19.5523 21 19 21H15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M10 17L15 12L10 7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M15 12H3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <div class="userpanel-stage-body">
                <div class="userpanel-workspace">
                    @if (session('status'))
                        <div class="userpanel-flash" role="status">
                            {{ session('status') }}
                        </div>
                    @endif

                    <main class="userpanel-main">
                        @yield('userpanel_content')
                    </main>
                </div>

                <aside class="userpanel-help" aria-label="Help and tips">
                    @hasSection('help_tips')
                        @yield('help_tips')
                    @else
                        @include('partials.userpanel-help-default')
                    @endif
                </aside>
            </div>

            {{-- Influencer overlays: outside userpanel-main scroll area --}}
            @yield('portal_overlays')
        </div>
    </div>

    <script src="{{ asset('js/site.js') }}"></script>
    <script>
        (() => {
            const profileBtn = document.getElementById('upProfileBtn');
            const profileDropdown = document.getElementById('upProfileDropdown');
            const profileWrap = document.getElementById('upProfileWrap');
            const notifBtn = document.getElementById('upNotifBtn');
            const notifDropdown = document.getElementById('upNotifDropdown');
            const notifWrap = document.getElementById('upNotifWrap');

            const closeProfile = () => {
                if (!profileDropdown || !profileBtn) return;
                profileDropdown.classList.remove('is-open');
                profileBtn.setAttribute('aria-expanded', 'false');
                profileDropdown.setAttribute('aria-hidden', 'true');
            };

            const openProfile = () => {
                if (!profileDropdown || !profileBtn) return;
                profileDropdown.classList.add('is-open');
                profileBtn.setAttribute('aria-expanded', 'true');
                profileDropdown.setAttribute('aria-hidden', 'false');
            };

            const closeNotif = () => {
                if (!notifDropdown || !notifBtn) return;
                notifDropdown.classList.remove('is-open');
                notifBtn.setAttribute('aria-expanded', 'false');
                notifDropdown.setAttribute('aria-hidden', 'true');
            };

            const openNotif = () => {
                if (!notifDropdown || !notifBtn) return;
                notifDropdown.classList.add('is-open');
                notifBtn.setAttribute('aria-expanded', 'true');
                notifDropdown.setAttribute('aria-hidden', 'false');
            };

            if (profileBtn && profileDropdown && profileWrap) {
                profileBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    if (profileDropdown.classList.contains('is-open')) {
                        closeProfile();
                    } else {
                        closeNotif();
                        openProfile();
                    }
                });
            }

            if (notifBtn && notifDropdown && notifWrap) {
                notifBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    if (notifDropdown.classList.contains('is-open')) {
                        closeNotif();
                    } else {
                        closeProfile();
                        openNotif();
                    }
                });
            }

            document.addEventListener('click', (e) => {
                if (profileWrap && !profileWrap.contains(e.target)) closeProfile();
                if (notifWrap && !notifWrap.contains(e.target)) closeNotif();
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    closeProfile();
                    closeNotif();
                }
            });

            const themeSwitch = document.getElementById('upThemeSwitch');
            const captionDark = document.getElementById('upThemeCaptionDark');
            const captionLight = document.getElementById('upThemeCaptionLight');

            const applyTheme = (mode) => {
                try {
                    if (mode === 'light') {
                        document.documentElement.setAttribute('data-theme', 'light');
                        localStorage.setItem('mi-theme', 'light');
                    } else {
                        document.documentElement.removeAttribute('data-theme');
                        localStorage.setItem('mi-theme', 'dark');
                    }
                } catch (err) {}
                const isLight = document.documentElement.getAttribute('data-theme') === 'light';
                themeSwitch?.setAttribute('aria-checked', isLight ? 'true' : 'false');
                themeSwitch?.classList.toggle('is-light', isLight);
                captionDark?.classList.toggle('is-active-caption', !isLight);
                captionLight?.classList.toggle('is-active-caption', isLight);

                window.dispatchEvent(new CustomEvent('mi-theme-changed'));
            };

            themeSwitch?.addEventListener('click', (e) => {
                e.stopPropagation();
                const next = document.documentElement.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
                applyTheme(next);
            });
            applyTheme(localStorage.getItem('mi-theme') === 'light' ? 'light' : 'dark');
        })();
    </script>
    @stack('scripts')
</body>
</html>
