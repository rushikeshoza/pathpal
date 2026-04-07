@php declare(strict_types=1); @endphp
{{-- resources/views/frontend/profile/partials/sub-tabs.blade.php --}}
<nav class="profile__secondary-tabs" aria-label="Manage profile tabs" data-tab-group="secondary">
    <a href="javascript:void(0);"
       class="profile__secondary-tab {{ $activeSubTab === 'account-info' ? 'is-active' : '' }}"
       data-tab-target="account-info">Account Info</a>
    <a href="javascript:void(0);"
       class="profile__secondary-tab {{ $activeSubTab === 'profile-tab' ? 'is-active' : '' }}"
       data-tab-target="profile-tab">Profile</a>
    <a href="javascript:void(0);"
       class="profile__secondary-tab {{ $activeSubTab === 'my-bio' ? 'is-active' : '' }}"
       data-tab-target="my-bio">My Bio</a>
    <a href="javascript:void(0);"
       class="profile__secondary-tab {{ $activeSubTab === 'photos' ? 'is-active' : '' }}"
       data-tab-target="photos">Photos</a>
    <a href="javascript:void(0);"
       class="profile__secondary-tab {{ $activeSubTab === 'connection-preferences' ? 'is-active' : '' }}"
       data-tab-target="connection-preferences">Connection Preferences</a>
    <a href="javascript:void(0);"
       class="profile__secondary-tab {{ $activeSubTab === 'blocked-accounts' ? 'is-active' : '' }}"
       data-tab-target="blocked-accounts">Blocked Accounts</a>
</nav>
