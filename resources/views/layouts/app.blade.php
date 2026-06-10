<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('messages.app_name') }}</title>
    <link rel="stylesheet" href="{{ asset('app.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar">
            <div class="brand">{{ __('messages.app_name') }}</div>
            @auth
                <nav>
                    <a class="nav-link active" href="{{ route('appointments.index') }}">{{ __('messages.appointments') }}</a>
                </nav>
            @endauth
        </aside>

        <div class="main">
            <header class="topbar">
                <div>
                    <strong>{{ __('messages.dashboard') }}</strong>
                    @auth <span class="muted">{{ auth()->user()->name }}</span> @endauth
                </div>
                <div class="topbar-actions">
                    <a href="{{ route('locale.switch', 'fr') }}">FR</a>
                    <a href="{{ route('locale.switch', 'en') }}">EN</a>
                    @auth
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="link-button">{{ __('messages.logout') }}</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}">{{ __('messages.login') }}</a>
                        <a href="{{ route('register') }}">{{ __('messages.register') }}</a>
                    @endauth
                </div>
            </header>

            <main class="content">
                @if (session('success'))
                    <div class="alert">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert error">{{ $errors->first() }}</div>
                @endif

                @yield('content')
            </main>

            <footer class="footer">{{ __('messages.footer') }}</footer>
        </div>
    </div>
    <script src="{{ asset('app.js') }}"></script>
</body>
</html>
