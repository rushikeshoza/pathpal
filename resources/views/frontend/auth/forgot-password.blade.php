@extends('frontend.layouts.main')

@push('styles')
    @vite(['resources/scss/frontend/pages/account-type.scss'])
    @vite(['resources/scss/frontend/pages/signup-confirm-email.scss'])
    @vite(['resources/scss/frontend/pages/forgot-password.scss'])
@endpush

@section('title', 'Forgot Password')

@section('content')
<a href="#main-content" class="skip-link">Skip to main content</a>
<div class="signup signup--confirm-email signup--forgot-password">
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

      <div class="signup__content">
        <h1 class="signup__verify-title">Forgot password</h1>
        <p class="signup__verify-description">
          Enter the email associated with your account and we’ll send an email to reset your password.
        </p>

        <form id="forgot-password-form" class="login__form" method="POST"
          action="{{ route('frontend.password.email') }}">
          @csrf
          <div class="field">
            <label class="label" for="email">Email</label>
            <input
              class="signup__input"
              type="email"
              name="email"
              id="email"
              placeholder="name@email.com"
              value="{{ old('email') }}"
              required
              autofocus
            >
            @error('email')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <button type="submit" class="btn btn--secondary btn--full">
            Reset Password
          </button>
        </form>
      </div>
    </div>
    @include('frontend.home.signup-right', ['image' => 'resources/images/confirm-email.png'])
  </div>
</div>
@endsection
