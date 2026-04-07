<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @stack('head')
    <title>@yield('title'): {{env('APP_NAME')}}</title>
    @vite(['resources/scss/admin/volt.scss','resources/js/admin/admin.js'])
    @yield('css')
</head>
<body>
    @auth('admin')
        @include('admin.layouts.partials.nav')
        @include('admin.layouts.partials.sidenav')
    @endauth

    <main class="@auth('admin') content @endauth">
        @auth('admin')
            @include('admin.layouts.partials.topbar')
        @endauth
        @yield('content')
    </main>
    @stack('scripts')
</body>
</html>

