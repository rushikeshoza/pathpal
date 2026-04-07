@extends('frontend.layouts.profile')

@section('title', 'My Profile')

@push('scripts')
    @vite(['resources/js/frontend/my-profile.js'])
@endpush

@section('content')
    {{-- Breadcrumbs: Home -> My Profile -> Manage Profile --}}
    @include('frontend.partials.breadcrumb', [
        'items' => [
            ['label' => 'My Profile', 'url' => route('frontend.profile.index')],
            ['label' => 'Manage Profile']
        ]
    ])

    <section class="profile__panel"
             data-csrf="{{ csrf_token() }}"
             data-route-toggle-anonymity="{{ route('frontend.profile.toggle.anonymity') }}"
             data-route-update-phone="{{ route('frontend.profile.update.phone') }}"
             data-route-unblock-base="{{ url('/profile/unblock') }}">
        
        @include('frontend.partials.message', ['auto_dismiss' => true])

        {{-- Main Tabs --}}
        <nav class="profile__primary-tabs" aria-label="Profile sections" data-tab-group="primary">
            <a href="{{ route('frontend.profile.index', ['tab' => 'manage-profile']) }}"
               class="profile__primary-tab {{ $activeTab === 'manage-profile' ? 'is-active' : '' }}"
               data-tab-target="manage-profile">Manage Profile</a>
            <a href="{{ route('frontend.profile.index', ['tab' => 'manage-subscriptions']) }}"
               class="profile__primary-tab {{ $activeTab === 'manage-subscriptions' ? 'is-active' : '' }}"
               data-tab-target="manage-subscriptions">Manage Subscriptions</a>
        </nav>

        <div class="profile__tab-panel {{ $activeTab === 'manage-profile' ? 'is-active' : '' }}"
             data-tab-panel="manage-profile">
            {{-- Sub-tabs for Manage Profile --}}
            @include('frontend.profile.partials.sub-tabs', ['activeSubTab' => $activeSubTab])

            <div class="profile__tab-panel {{ $activeSubTab === 'account-info' ? 'is-active' : '' }}"
                 data-tab-panel="account-info">
                @include('frontend.profile.tabs.account-info')
            </div>

            <div class="profile__tab-panel {{ $activeSubTab === 'profile-tab' ? 'is-active' : '' }}"
                 data-tab-panel="profile-tab">
                @include('frontend.profile.tabs.profile-tab')
            </div>

            <div class="profile__tab-panel {{ $activeSubTab === 'blocked-accounts' ? 'is-active' : '' }}"
                 data-tab-panel="blocked-accounts">
                @include('frontend.profile.tabs.blocked-accounts')
            </div>

            <div class="profile__tab-panel {{ $activeSubTab === 'my-bio' ? 'is-active' : '' }}"
                 data-tab-panel="my-bio">
                @include('frontend.profile.tabs.my-bio')
            </div>

            <div class="profile__tab-panel {{ $activeSubTab === 'photos' ? 'is-active' : '' }}"
                 data-tab-panel="photos">
                <div class="profile__empty-state">Photos content goes here.</div>
            </div>

            <div class="profile__tab-panel {{ $activeSubTab === 'connection-preferences' ? 'is-active' : '' }}"
                 data-tab-panel="connection-preferences">
                <div class="profile__empty-state">Connection Preferences content goes here.</div>
            </div>
        </div>

        <div class="profile__tab-panel {{ $activeTab === 'manage-subscriptions' ? 'is-active' : '' }}"
             data-tab-panel="manage-subscriptions">
            <div class="profile__empty-state">Manage Subscriptions content goes here.</div>
        </div>
    </section>
@endsection

@section('modals')
    @include('frontend.profile.partials.account-modals')
    @include('frontend.profile.partials.profile-modals')
@endsection
