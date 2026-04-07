<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="My Pathpal - Find and plan your path." />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'My Pathpal')</title>
    @vite([
        'resources/js/frontend/app.js',
        'resources/scss/frontend/app.scss',
        'resources/scss/frontend/components/alert.scss'
        ])
    @stack('styles')
</head>

<body>
@auth
    {{-- Header only, no sidebar for full-width pages (Community, etc.) --}}
    <x-frontend::header :userName="auth()->user()?->name ?? 'Name'" :avatar="auth()->user()?->avatar ?? null" />
@endauth

    <main id="main-content" class="home__main" role="main">
        @yield('content')
    </main>

</body>

</html>
