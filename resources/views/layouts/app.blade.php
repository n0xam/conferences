<!DOCTYPE html>
<html lang="lt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | {{ __('app.application_name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="navbar">
        <section class="navbar-section">
            <a class="navbar-brand mr-2" href="{{ route('home') }}">{{ __('app.application_name') }}</a>
        </section>
        <section class="navbar-section">
            @guest
                <a class="btn btn-link" href="{{ route('login') }}">{{ __('app.login') }}</a>
            @else
                <span class="mr-2">{{ Auth::user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-link" type="submit">{{ __('app.logout') }}</button>
                </form>
            @endguest
        </section>
    </header>

    <main class="container grid-lg">
        @if (session('success'))
            <div class="toast toast-success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>
