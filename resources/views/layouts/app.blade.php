<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'MyInfluence Client Meet Portal' }}</title>
    <script>
        try {
            if (localStorage.getItem('mi-theme') === 'light') {
                document.documentElement.setAttribute('data-theme', 'light');
            }
        } catch (e) {}
    </script>
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
</head>
<body>
    <header class="site-header">
        <div class="container nav-wrap">
            <a class="brand" href="{{ url('/') }}">
                <span class="brand-mark">IM</span>
                <span class="brand-text">MyInfluence</span>
            </a>
            <nav class="nav-links">
                <a href="{{ url('/') }}">Home</a>
                <a href="{{ url('/#about-us') }}">About Us</a>
                <a href="{{ url('/#blog') }}">Blog</a>
                <a href="{{ url('/#contact-us') }}">Contact Us</a>
                @auth
                    <a href="{{ url('/portal') }}">Client Portal</a>
                    <a href="{{ url('/meetings') }}">Meetings</a>
                    <a href="{{ url('/portal') }}" class="btn btn-gold nav-cta">Get Started</a>
                    <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-outline">Logout</button>
                    </form>
                @else
                    <a href="{{ route('register') }}" class="btn btn-gold nav-cta">Get Started</a>
                @endauth
            </nav>
        </div>
    </header>

    <main>
        @if (session('status'))
            <div class="container" style="padding-top: 1rem;">
                <p style="color: #caa24f;">{{ session('status') }}</p>
            </div>
        @endif
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container footer-wrap">
            <p>MyInfluence Platform and Client Meet Portal</p>
            <p>{{ now()->format('Y') }} &copy; All rights reserved.</p>
        </div>
    </footer>

    <script src="{{ asset('js/site.js') }}"></script>
</body>
</html>
