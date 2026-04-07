@extends('frontend.layouts.main')

@push('styles')
    @vite(['resources/scss/frontend/pages/account-type.scss'])
    @vite(['resources/scss/frontend/pages/signup-confirm-email.scss'])
    @vite(['resources/scss/frontend/pages/confirm-email.scss'])
@endpush

@section('title', 'Check your email')

@section('content')
<a href="#main-content" class="skip-link">Skip to main content</a>
<div class="signup signup--confirm-email">
  <div class="signup__container">
    <div class="signup__left">
      <div class="signup__logo">
        <a href="{{ route('frontend.home') }}" class="signup__logo-link">
          <picture>
            <source srcset="{{ Vite::asset('resources/images/logo-dark.svg') }}" type="image/svg">
            <img src="{{ Vite::asset('resources/images/logo-dark.svg') }}" alt="Pathpal" width="120" height="29">
          </picture>
        </a>
      </div>
      <a href="{{ route('frontend.password.request') }}" class="btn btn--back mt-26">
        <i class="icon-return-back-arrow"></i>
        Back
      </a>
      @include('frontend.partials.message', ['auto_dismiss' => true])
      <div class="signup__content signup__content--verify">
        <h1 class="signup__verify-title">Check your email</h1>
        <p class="signup__verify-description">
          We have sent a password reset to the email address entered.
        </p>

        <button type="button" class="btn btn--secondary btn--full" id="goToEmailBtn"
          data-email="{{ $email??session()->get('registered_email') }}">
          Open Email App
        </button>

        <p class="signup__verify-resend">
          Did not receive an email? Check your spam <br /> folder or
          <a href="{{ route('frontend.password.request') }}">try another email address</a>
        </p>
      </div>
    </div>
    @include('frontend.home.signup-right', ['image' => 'resources/images/confirm-email.png'])
  </div>
</div>
@endsection

@section('modals')
<div
    class="workshop-review-overlay workshop-review-overlay--signup"
    id="signinPopupOverlay"
  >
    <div
      class="workshop-review-modal"
      role="dialog"
      aria-modal="true"
      aria-labelledby="workshop-review-title"
      aria-describedby="workshop-review-subtitle"
    >
      <div class="workshop-review-modal__body">
        <span class="workshop-review-modal__close" id="close-email-btn">
          <i class="icon-Close"></i>
        </span>
        <h2 class="workshop-review-modal__title" id="workshop-review-title">
          Sign in to your account
        </h2>
        <p
          class="workshop-review-modal__subtitle"
          id="workshop-review-subtitle"
        >
          Select from below options to sign in to your account
        </p>
        <div class="workshop-review-modal__buttons">
          <a href="https://mail.google.com" targe="_blank" type="button" class="btn btn--secondary-outline">
            <img src="{{ Vite::asset('resources/images/google-icon.png') }}" alt="Google" />
            Sign in with Google
          </a>
          <a href="https://outlook.live.com" targe="_blank" type="button" class="btn btn--secondary-outline">
            <img src="{{ Vite::asset('resources/images/outlook.png') }}" alt="Outlook" />
            Sign in with Outlook
          </a>
          <a href="https://mail.yahoo.com" targe="_blank" type="button" class="btn btn--secondary-outline">
            <img src="{{ Vite::asset('resources/images/yahoo.png') }}" alt="Yahoo" />
            Sign in with Yahoo
          </a>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/frontend/verification-sent.js') }}"></script>
@endpush
