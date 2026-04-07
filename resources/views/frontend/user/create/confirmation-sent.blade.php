@extends('frontend.layouts.main')

@section('title', 'Confirmation Sent')

@push('styles')
    @vite([
        'resources/scss/frontend/pages/signup-confirm-email.scss',
        'resources/scss/frontend/pages/account-type.scss',
        'resources/scss/frontend/pages/signin-popup.scss'
    ])
@endpush

@section('content')
<a href="#main-content" class="skip-link">Skip to main content</a>
<div class="signup signup--confirm-email">
  <div class="signup__container">
    <div class="signup__left">
      <div class="signup__logo">
        <a href="/" class="signup__logo-link">
          <picture>
            <source srcset="{{ Vite::asset('resources/images/logo-dark.svg') }}" type="image/svg">
            <img src="{{ Vite::asset('resources/images/logo-dark.svg') }}" alt="Pathpal" width="120" height="29">
          </picture>
        </a>
      </div>
      <a href="{{ route('frontend.login') }}" class="btn btn--back">
        <i class="icon-return-back-arrow"></i>
        Back
      </a>
      @include('frontend.partials.message', ['auto_dismiss' => true])
      <div class="signup__content signup__content--verify">
        <h1 class="signup__verify-title">
          Please confirm your email address
        </h1>
        <p class="signup__verify-description">
          We sent a confirmation email to
          <a href="mailto:{{ $email ?? session()->get('registered_email') }}">
            {{ $email ?? session()->get('registered_email') }}
          </a>
        </p>

        <button type="button" class="btn btn--secondary btn--full" id="goToEmailBtn"
          data-email="{{ $email ?? session()->get('registered_email') }}">
          Open Email App
        </button>

        <form method="POST" action="{{ route('frontend.email.verification.resend') }}">
            @csrf
            <input type="hidden" name="email" value="{{ $email ?? session()->get('registered_email') }}"/>
            <p class="signup__verify-resend">
                Remember to check your spam<br />
                folder or
                <button
                    type="submit"
                    id="resend-email-btn"
                    class="btn btn--link p-0 m-0 align-baseline"
                    style="color: inherit; text-decoration: underline;">
                    <span>click here to resend</span>
                </button>
            </p>
        </form>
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
          <a href="https://mail.google.com" target="_blank" class="btn btn--secondary-outline">
            <img src="{{ Vite::asset('resources/images/google-icon.png') }}" alt="Google" />
            Sign in with Google
          </a>
          <a href="https://outlook.live.com" target="_blank" class="btn btn--secondary-outline">
            <img src="{{ Vite::asset('resources/images/outlook.png') }}" alt="Outlook" />
            Sign in with Outlook
          </a>
          <a href="https://mail.yahoo.com" target="_blank" class="btn btn--secondary-outline">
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
