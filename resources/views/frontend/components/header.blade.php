@props(['userName' => 'Name', 'avatar' => null, 'isWorkplaceUser' => false, 'workplaceServices' => collect()])

@php
use App\Enums\WorkplaceServiceTypeEnum;
$currentRouteName = Route::currentRouteName();
$user = auth()->user();
$avatarUrl = $user ? $user->avatar_url : asset('assets/images/workshop-card.jpg');
@endphp

<a href="#main-content" class="skip-link">Skip to main content</a>
<header class="header" role="banner">
  <div class="header__inner">
    <button type="button" class="header__menu-btn" id="headerMenuBtn" aria-label="Open menu" aria-expanded="false"
      aria-controls="headerMobilePanel">
      <span class="header__menu-btn-bars" aria-hidden="true">
        <span class="header__menu-btn-bar"></span>
        <span class="header__menu-btn-bar"></span>
        <span class="header__menu-btn-bar"></span>
      </span>
      <span class="header__menu-btn-close" aria-hidden="true">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
          stroke-linecap="round" stroke-linejoin="round">
          <path d="M18 6L6 18M6 6l12 12" />
        </svg>
      </span>
    </button>
    <a href="{{ route('frontend.home') }}" class="header__logo" aria-label="Pathpal home">
      <img src="{{ asset('assets/images/logo.svg') }}" alt="Pathpal" class="header__logo-icon" width="120" height="32">
    </a>
    <nav class="header__nav" aria-label="Main navigation">
      <ul class="header__nav-list">
        <li><a href="{{ route('frontend.home') }}"
            class="header__nav-link {{ $currentRouteName === 'frontend.home' ? 'header__nav-link--active' : '' }}"><span
              class="header__nav-link-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2">
                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                <polyline points="9 22 9 12 15 12 15 22" />
              </svg></span> Home</a></li>
        <li><a href="{{ route('frontend.workshops.index') }}"
            class="header__nav-link {{
              request()->routeIs('frontend.workshops.*')
                ? 'header__nav-link--active'
                : ''
            }}"><span
              class="header__nav-link-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2">
                <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z" />
                <circle cx="12" cy="13" r="4" />
              </svg></span> Workshops</a></li>
        <li><a href="{{ route('frontend.community.suggested.profiles') }}"
            class="header__nav-link
                   {{ str_contains($currentRouteName, 'community') ? 'header__nav-link--active' : '' }}">
            <span class="header__nav-link-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2">
                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
              </svg></span> Community <span class="header__nav-link-chevron" aria-hidden="true"><svg viewBox="0 0 10 10"
                fill="none" stroke="currentColor" stroke-width="2">
                <path d="M2 3l3 3 3-3" />
              </svg></span></a></li>
        <li><a href="#" class="header__nav-link"><span class="header__nav-link-icon" aria-hidden="true"><svg
                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                <polyline points="14 2 14 8 20 8" />
                <line x1="16" y1="13" x2="8" y2="13" />
                <line x1="16" y1="17" x2="8" y2="17" />
                <polyline points="10 9 9 9 8 9" />
              </svg></span> Resources <span class="header__nav-link-badge">5</span> <span
              class="header__nav-link-chevron" aria-hidden="true"><svg viewBox="0 0 10 10" fill="none"
                stroke="currentColor" stroke-width="2">
                <path d="M2 3l3 3 3-3" />
              </svg></span> <svg class="header__nav-link-external" viewBox="0 0 12 12" fill="none" stroke="currentColor"
              stroke-width="1.5" aria-hidden="true">
              <path d="M7 2h3v3M6 6l4-4M9 6v3a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h3" />
            </svg></a></li>
      </ul>
    </nav>
    <div class="header__utils">
      @if ($isWorkplaceUser)
        <div class="header__services">
          <button type="button" class="btn btn--white header__services-btn" aria-haspopup="true" aria-expanded="false">
            My Services
            <svg
              class="header__services-chevron"
              viewBox="0 0 10 10"
              fill="none"
              stroke="currentColor"
              stroke-width="2"
              aria-hidden="true"
            >
              <path d="M2 3l3 3 3-3" />
            </svg>
          </button>
          <div class="header__services-dropdown">
            <div class="header__services-section">
              <span class="header__services-title">My Services</span>
              @forelse ($workplaceServices as $wService)
                @if ($wService->serviceType === WorkplaceServiceTypeEnum::URL->value)
                  <a
                    href="{{ $wService->serviceUrl }}"
                    target="_blank"
                    class="header__services-link"
                  >
                    {{ $wService->title }}
                  </a>
                @elseif ($wService->serviceType === WorkplaceServiceTypeEnum::CSV->value)
                  <a href="{{ $wService->csvPath }}" class="header__services-link">{{ $wService->title }}</a>
                @elseif ($wService->serviceType === WorkplaceServiceTypeEnum::CONTENT->value)
                  <a
                    href="{{ route('frontend.get.started', $wService->uuid) }}"
                    class="header__services-link"
                  >
                    {{ $wService->title }}
                  </a>
                @endif
              @empty
                <span class="header__services-empty">No services currently listed by your organization.</span>
              @endforelse
            </div>
          </div>
        </div>
      @endif

      <button type="button" class="header__icon-btn header__icon-btn--search" aria-label="Search"><svg
          class="header__icon-btn-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
          stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <circle cx="11" cy="11" r="8" />
          <path d="m21 21-4.35-4.35" />
        </svg></button>
      <div class="header__settings">
        <button type="button" class="header__icon-btn header__settings-btn" aria-label="Settings">
          <svg class="header__icon-btn-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="3" />
            <path
              d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78
                 l1.42-1.42M18.36 5.64l1.42-1.42" />
          </svg>
        </button>

        <div class="header__settings-dropdown">
          <div class="header__settings-section">
            <span class="header__settings-title">Settings</span>
            <a href="#" class="header__settings-link">Notifications</a>
            <a href="{{ route('frontend.help.center') }}" class="header__settings-link">Help Centre</a>
            <a href="{{ route('frontend.privacy.policy') }}" class="header__settings-link">Privacy Policy</a>
            <a href="{{ route('frontend.terms.conditions') }}" class="header__settings-link">Terms & Conditions</a>
          </div>

          <div class="header__settings-divider"></div>

          <div class="header__settings-section">
            <span class="header__settings-title">Account</span>
            <a href="javascript:void(0);" class="header__settings-link">Close Account</a>
            <a
              href="javascript:void(0);"
              class="header__settings-link"
              data-account-action="logout"
            >Log out</a>
          </div>
        </div>
      </div>
      <button type="button" class="header__icon-btn" aria-label="Notifications"><svg class="header__icon-btn-svg"
          viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
          stroke-linejoin="round" aria-hidden="true">
          <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" />
          <path d="M13.73 21a2 2 0 0 1-3.46 0" />
        </svg></button>
      <a href="#" class="header__avatar-link" aria-label="Your profile"><img src="{{ $avatarUrl }}" alt=""
          class="header__avatar" width="40" height="40"></a>
    </div>
  </div>
</header>
<!-- Mobile nav panel (full width, opens below header; reuses header for close via hamburger) -->
<div class="header-mobile-panel" id="headerMobilePanel" aria-hidden="true">
  <div class="header-mobile-panel__body">
    <div class="header-mobile-panel__avatar-wrap">
      <div class="header-mobile-panel__avatar" aria-hidden="true">{{ strtoupper(substr($userName, 0, 2)) }}</div>
    </div>
    <div class="header-mobile-panel__nav-slot" id="headerMobileNavSlot"></div>
    <div class="header-mobile-panel__divider"></div>
    <div class="header-mobile-panel__services-slot" id="headerMobileServicesSlot"></div>
    <div class="header-mobile-panel__divider"></div>
    <div class="header-mobile-panel__account-slot">
      <div class="header__settings-section">
        <span class="header__settings-title">Account</span>
        <a href="javascript:void(0);" class="header__settings-link">Close Account</a>
        <a
          href="javascript:void(0);"
          class="header__settings-link"
          data-account-action="logout"
        >Log out</a>
      </div>
    </div>
  </div>
</div>
