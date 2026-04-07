<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="login-url" content="{{ route('frontend.login') }}">
    @php
        $appName = config('app.name');
        $pageTitle = trim($__env->yieldContent('title'));
    @endphp
    <title>{{ $appName }}{{ $pageTitle !== '' ? ': '.$pageTitle : '' }}</title>
    @vite([
        'resources/scss/frontend/app.scss',
        'resources/js/frontend/app.js',
        'resources/scss/frontend/pages/signin-popup.scss',
        'resources/scss/frontend/components/alert.scss'
    ])
    @stack('styles')
</head>
<body class="frontend">
    <main class="frontend-shell">
        @yield('content')
    </main>
    @yield('modals')
    @auth('web')
        @include('frontend.partials.account-modals')
    @endauth
    @stack('scripts')
</body>
</html>
