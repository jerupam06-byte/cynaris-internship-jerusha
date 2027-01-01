<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Cynaris Journal') — Laravel Blog CRUD</title>
    <meta name="description" content="@yield('description', 'A clean, responsive Laravel Blog CRUD application featuring Form Request validation, Eloquent ORM pagination, and CSRF protection.')">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <a class="skip-link" href="#main-content">Skip to content</a>

    @include('partials.navbar')

    <main id="main-content" class="main-content">
        <div class="container">
            @include('partials.flash')
            @yield('content')
        </div>
    </main>

    @include('partials.footer')
    @include('partials.delete-modal')

    <script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
