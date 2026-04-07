<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="My Pathpal - Find and plan your path." />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="login-url" content="{{ route('frontend.login') }}">
    @php
        $appName = config('app.name');
        $pageTitle = trim($__env->yieldContent('title'));
    @endphp
    <title>{{ $appName }}{{ $pageTitle !== '' ? ': ' . $pageTitle : '' }}</title>

    @vite([
        'resources/scss/frontend/app.scss',
        'resources/scss/frontend/pages/home.scss',
        'resources/scss/frontend/pages/my-profile.scss',
        'resources/scss/frontend/components/alert.scss',
        'resources/scss/frontend/pages/signin-popup.scss',
        'resources/js/frontend/app.js',
        'resources/js/frontend/my-profile.js',
        'resources/js/frontend/my-profile-tabs.js',
        'resources/js/frontend/custom-select.js',
        'resources/js/frontend/profile-edit-modal.js',
        'resources/js/frontend/profile-widgets.js',
        'resources/js/frontend/unblock-user-modal.js',
    ])

    @stack('styles')
</head>
<body>
    @auth
        <x-frontend::header :userName="auth()->user()?->name ?? 'Name'" :avatar="auth()->user()?->avatar ?? null" />
    @endauth

    <div class="profile">
        @include('frontend.partials.profile-aside')
        <main class="profile__main">
            @yield('content')
        </main>
    </div>

    @yield('modals')
    @auth('web')
        @include('frontend.partials.account-modals')
    @endauth
    @stack('scripts')
</body>
</html>
