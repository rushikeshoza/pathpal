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
    <title>{{ $appName }}{{ $pageTitle !== '' ? ': '.$pageTitle : '' }}</title>

    @vite([
        'resources/js/frontend/app.js',
        'resources/scss/frontend/app.scss',
        'resources/scss/frontend/pages/signin-popup.scss',
        'resources/scss/frontend/components/alert.scss'
    ])

    {{-- Page-specific styles can be pushed from a view with @push('styles') --}}
    @stack('styles')
</head>

<body>
    @auth
    @if(!isset($noHeader) || !$noHeader)
    {{-- Header component: accepts optional props --}}
    <x-frontend::header :userName="auth()->user()?->name ?? 'Name'" :avatar="auth()->user()?->avatar ?? null" />
    @endif
    @endauth

    @if(isset($customLayout) && $customLayout)
    @yield('content')
    @else
    <div class="home {{ (isset($noSidebar) && $noSidebar) ? 'home--no-sidebar' : '' }}">
        <div class="home__body">
            @auth
            @unless(isset($noSidebar) && $noSidebar)
            <x-frontend::sidebar />
            @endunless
            @endauth

            <main id="main-content" class="home__main @yield('main_classes')" role="main">
                @yield('content')
            </main>
        </div>
    </div>
    @endif
    @yield('modals')
    @auth('web')
        @include('frontend.partials.account-modals')
    @endauth
    {{-- Page-specific scripts can be pushed from views with @push('scripts') --}}
    @stack('scripts')
</body>

</html>
