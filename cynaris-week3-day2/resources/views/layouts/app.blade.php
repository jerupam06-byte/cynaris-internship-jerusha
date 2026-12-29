<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('meta_description', 'Cynaris Internship Week 3 Day 2 — Laravel Basics demonstration featuring routing, controllers, Blade templating, and validated forms.')">
    <title>@yield('title', 'Home') | {{ config('app.name', 'Cynaris Laravel Portal') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @yield('styles')
</head>
<body>
    <a class="skip-link" href="#main-content">Skip to main content</a>

    @include('partials.navbar')

    <main id="main-content" class="site-main" tabindex="-1">
        <div class="container">
            @include('partials.flash')
        </div>

        @yield('content')
    </main>

    @include('partials.footer')

    <script src="{{ asset('js/app.js') }}" defer></script>
    @yield('scripts')
</body>
</html>
