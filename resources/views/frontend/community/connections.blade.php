@extends('frontend.layouts.app', ['customLayout' => true])

@push('styles')
    @vite(['resources/scss/frontend/pages/home.scss'])
    @vite(['resources/scss/frontend/components/sidebar-connection.scss'])
    @vite(['resources/scss/frontend/components/connections.scss'])
    @vite(['resources/scss/frontend/pages/_connections-list.scss'])
@endpush

@section('title', 'New Connections')

@section('content')
<div class="home">
    <div class="home__body">

        {{-- Desktop Sidebar + Mobile Filter --}}
        <x-frontend::community.sidebar />

        <main id="main-content" class="home__main home__main--workshops" role="main">
            <div class="home__main-top">
                {{-- Search --}}
                <div class="home__search-wrap">
                    <span class="home__search-label" aria-hidden="true"><i class="icon-Search"></i></span>
                    <input type="text"
                           name="query"
                           class="home__search"
                           placeholder="Search"
                           aria-label="Search connections"
                           value="{{ request('query') }}" />
                    <button type="button" class="home__search-clear" aria-label="Clear search"
                            style="display: {{ request('query') ? 'flex' : 'none' }};">
                        <i class="icon-Close" aria-hidden="true"></i>
                    </button>
                </div>

                <div class="home__workshops-heading">
                    <h1 class="home__greeting-title">Recent Community Queue</h1>
                    <div class="home__workshops-heading-content">
                        <p class="home__greeting-subtitle">
                            Meaningful connections start here. Take the first step and start the conversation.
                        </p>
                    </div>
                </div>
            </div>

            <x-frontend::community.mobile-filters />

            {{-- Always render the list container so search JS can find it --}}
            <section class="likes" aria-labelledby="connections-heading">
                <h2 id="connections-heading" class="visually-hidden">Recent Community Queue</h2>
                <ul class="likes__list" id="profile-list-wrapper">
                    @if($profiles->isEmpty())
                        <li class="community-empty">
                        <div class="card card--type-5">
                            <h3 class="card__title">There are no New Connections</h3>
                            <p class="card__subtitle">
                                Tap the heart on profiles that resonate — every like opens
                                more chances for meaningful connections.
                            </p>
                            <a href="{{ route('frontend.community.suggested.profiles') }}"
                               class="btn btn--secondary card__cta">View Suggested Profiles</a>
                        </div>
                        </li>
                    @else
                        @include('frontend.community.partials.likes-list', [
                            'profiles' => $profiles,
                            'isConnection' => true,
                        ])
                    @endif
                </ul>
            </section>

            @if($profiles->hasMorePages())
                <div id="infinite-scroll-trigger" data-next-page="{{ $profiles->currentPage() + 1 }}">
                    <div class="infinite-scroll-loader">
                        <div class="spinner"></div>
                    </div>
                </div>
            @endif
        </main>

    </div>
</div>

{{-- Profile Detail Modal --}}
<div class="modal-overlay" id="profile-modal-overlay">
    <div class="modal-container">
        <div id="modal-content-area"></div>
    </div>
</div>

@endsection
