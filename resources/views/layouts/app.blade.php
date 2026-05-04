<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <title>{{ __('messages.app_name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="/">{{ __('messages.app_name') }}</a>

        <div class="navbar-nav me-auto">
            <a class="nav-link text-white" href="{{ route('owners.index') }}">
                {{ __('messages.owners') }}
            </a>
        </div>

        <div class="navbar-nav me-3">
            <a class="nav-link text-white" href="{{ route('lang.switch', 'en') }}">EN</a>
            <a class="nav-link text-white" href="{{ route('lang.switch', 'ru') }}">RU</a>
        </div>

        <div class="navbar-nav">
            @guest
                <a class="nav-link text-white" href="{{ route('login') }}">{{ __('messages.login') }}</a>
                <a class="nav-link text-white" href="{{ route('register') }}">{{ __('messages.register') }}</a>
                <a class="nav-link text-white" href="{{ route('owners.index') }}">{{ __('messages.continue_as_guest') }}</a>
            @endguest

                @auth
                    <span class="nav-link text-white">
        {{ auth()->user()->name }} ({{ auth()->user()->role }})
    </span>

                    <form action="{{ route('logout') }}" method="POST" class="d-inline m-0 p-0">
                        @csrf
                        <button type="submit" class="nav-link btn btn-link text-white p-0 border-0 align-baseline" style="text-decoration: none;">
                            {{ __('messages.logout') }}
                        </button>
                    </form>
                @endauth
        </div>
    </div>
</nav>

@yield('content')

</body>
</html>
