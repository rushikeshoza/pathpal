@extends('frontend.layouts.main')

@push('styles')
    @vite(['resources/scss/frontend/pages/account-type.scss'])
    @vite(['resources/scss/frontend/pages/signup-confirm-email.scss'])
    @vite(['resources/scss/frontend/pages/forgot-password.scss'])
@endpush

@section('title', 'Reset Password')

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
        <h1 class="signup__verify-title">Reset password</h1>
        <p class="signup__verify-description">
          Please make sure your new password must be different from previously used passwords.
        </p>

        <form id="reset-password-form" class="login__form" method="POST"
          action="{{ route('frontend.password.reset.submit') }}">
          @csrf
          <input type="hidden" name="token" value="{{ $token }}">
          <input type="hidden" name="email" value="{{ $email }}">

          <div class="field">
            <label class="label" for="password">New Password</label>
            <div class="login__password">
              <input
                class="signup__input signup__input--password"
                type="password"
                id="password"
                name="password"
                placeholder="Password"
                required
              >
              <span class="login__password-toggle">
                <i class="icon-Visible"></i>
              </span>
            </div>
            @error('password')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="field">
            <label class="label" for="confirm-password">Retype Password</label>
            <div class="login__password">
              <input
                class="signup__input signup__input--password"
                type="password"
                id="confirm-password"
                name="password_confirmation"
                placeholder="Password"
                required
              >
              <span class="login__password-toggle">
                <i class="icon-Visible"></i>
              </span>
            </div>
            @error('password_confirmation')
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
