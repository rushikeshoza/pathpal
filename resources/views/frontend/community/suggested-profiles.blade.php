@extends('frontend.layouts.app', ['customLayout' => true])

@push('styles')
    @vite(['resources/scss/frontend/pages/home.scss'])
    @vite(['resources/scss/frontend/components/sidebar-connection.scss'])
    @vite(['resources/scss/frontend/pages/suggested-profiles.scss'])
@endpush

@section('title', 'Suggested Profiles')

@section('content')
    <div class="suggested-profiles">
        <div class="home__body">

            {{-- Desktop Sidebar + Mobile Filter --}}
            <x-frontend::community.sidebar />

            <main id="main-content" class="home__main suggested-profiles__main" role="main">
                <div class="home__main-top">
                    {{-- Search --}}
                    <div class="home__search-wrap">
                        <span class="home__search-label" aria-hidden="true"><i class="icon-Search"></i></span>
                        <input type="text" name="query" class="home__search" placeholder="Search"
                            aria-label="Search profiles" value="{{ request('query') }}" />
                        <button type="button" class="home__search-clear" aria-label="Clear search"
                            style="display: {{ request('query') ? 'flex' : 'none' }};">
                            <i class="icon-Close" aria-hidden="true"></i>
                        </button>
                    </div>

                    <div class="home__workshops-heading">
                        <h1 class="home__greeting-title">Suggested Profiles</h1>
                        <div class="home__workshops-heading-content">
                            <p class="home__greeting-subtitle">
                                Explore the suggested profiles that reflect what you’re
                                looking for.
                            </p>
                            <a href="{{ route('frontend.profile.index') }}"
                                class="btn btn--secondary-outline btn--xs home__filter-btn">
                                Filter Preferences
                            </a>
                        </div>
                    </div>
                </div>

                <x-frontend::community.mobile-filters />

                {{-- Always render the grid container so the search JS finds it --}}
                <div class="suggested-profiles__scroll" id="profiles-grid" aria-label="Suggested profiles">
                    @if(isset($missing_preferences) && $missing_preferences)
                        <x-frontend::community.empty-state
                            title="Please set your preferences first"
                            subtitle="Please set your preferences to view the suggested profiles."
                            buttonText="Set Your Preferences"
                            buttonLink="{{ route('frontend.profile.index') }}" />
                    @elseif($profiles->isEmpty())
                        <x-frontend::community.empty-state
                            title="There are no Suggested Profiles"
                            :subtitle="'No profiles match your preferences right now — ' .
                                      'try adjusting your filters or check back soon.'"
                            button-text="Filter Preferences"
                            button-link="{{ route('frontend.profile.index') }}" />
                    @else
                        @foreach($profiles as $profile)
                            <x-frontend::community.profile-card :profile="$profile" />
                        @endforeach
                    @endif
                </div>

                @if(method_exists($profiles, 'hasMorePages') && $profiles->hasMorePages())
                    <div id="infinite-scroll-trigger" data-next-page="{{ $profiles->currentPage() + 1 }}">
                        <div class="infinite-scroll-loader">
                            <div class="spinner"></div>
                            <span>Loading more profiles...</span>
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
