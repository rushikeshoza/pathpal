@extends('frontend.layouts.main')

@push('styles')
    @vite(['resources/scss/frontend/pages/account-type.scss'])
@endpush

@section('content')
<a href="#main-content" class="skip-link">Skip to main content</a>
<div class="signup">
  <div class="signup__container">
    <div class="signup__top signup__top--mobile">
      <div class="signup__logo">
        <a href="/" class="signup__logo-link">
          <picture>
            <source srcset="{{ Vite::asset('resources/images/logo.svg') }}" type="image/svg">
            <img src="{{ Vite::asset('resources/images/logo.svg') }}" alt="Pathpal" width="120" height="32">
          </picture>
        </a>
      </div>

      <h2 class="signup__tagline">
        Evergreen wellness.
      </h2>

      <div class="signup__illustration">
        <picture>
          <source srcset="{{ Vite::asset('resources/images/evergreen-wellness-mobile.svg') }}" type="image/png">
          <img src="{{ Vite::asset('resources/images/evergreen-wellness-mobile.svg') }}" alt="Evergreen wellness">
        </picture>
      </div>
    </div>
    <div class="signup__left">
      <div class="signup__logo">
        <a href="/" class="signup__logo-link">
          <picture>
            <source srcset="{{ Vite::asset('resources/images/logo-dark.svg') }}" type="image/svg">
            <img src="{{ Vite::asset('resources/images/logo-dark.svg') }}" alt="Pathpal" width="120" height="29">
          </picture>
        </a>
      </div>
      <div class="signup__content">
        <h1 class="signup__title">Welcome to Pathpal</h1>
        <p class="signup__subtitle">
          Choose whether you're joining through your workplace or on your own.
        </p>
        <div class="signup__options">
          <a href="{{ route('frontend.signup', $userWorkplace) }}" class="signup__card signup__card--work">
            <span class="signup__icon">
              <i class="icon-Workplace"></i>
            </span>
            <div class="signup__card-text">
              <h3 class="signup__card-title">Workplace Account</h3>
              <p class="signup__card-desc">
                Sign up with your organization's access
              </p>
              <i class="icon-forward-arrow"></i>
            </div>
          </a>
          <a href="{{ route('frontend.signup', $userIndividual) }}" class="signup__card signup__card--individual">
            <span class="signup__icon">
              <i class="icon-Individual"></i>
            </span>
            <div class="signup__card-text">
              <h3 class="signup__card-title">Individual Account</h3>
              <p class="signup__card-desc">
                Sign up with individual access
              </p>
              <i class="icon-forward-arrow"></i>
            </div>
          </a>
        </div>
        <p class="signup__login">
          Already have an account?
          <a href="{{ route('frontend.login') }}" class="signup__login-link">Log In Here</a>
        </p>
      </div>
      <div class="signup__social signup__social--mobile">
        <a href="https://www.youtube.com/@mypathpal" target="_blank" class="signup__social-link">
            <i class="icon-youtube"></i>
        </a>
        <a href="https://www.instagram.com/pathpal_community/" target="_blank" class="signup__social-link">
            <i class="icon-instagram"></i>
        </a>
        <a href="https://www.linkedin.com/company/mypathpal/" target="_blank" class="signup__social-link">
            <i class="icon-linked-in"></i>
        </a>
        <a href="https://www.pathpalgriefsummit.com" target="_blank" class="signup__social-link">
            <i class="icon-flower"></i>
        </a>
      </div>
      <div class="signup__terms-container">
        <a href="{{ route('frontend.terms.conditions') }}" class="signup__terms">Terms & Conditions</a>
      </div>
    </div>
    @include('frontend.home.signup-right')
  </div>
</div>
@endsection
