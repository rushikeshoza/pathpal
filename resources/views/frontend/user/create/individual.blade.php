@extends('frontend.layouts.main')

@push('styles')
    @vite(['resources/scss/frontend/pages/account-type.scss'])
    @vite(['resources/scss/frontend/pages/signup-workplace.scss'])
@endpush

@section('title', 'Sign Up - Individual')
@section('content')
<a href="#main-content" class="skip-link">Skip to main content</a>
<div class="signup signup--workplace signup--individual">
  <div class="signup__container">
    <div class="signup__left login__left">
      <div class="signup__logo">
        <a href="/" class="signup__logo-link">
          <picture>
            <source srcset="{{ Vite::asset('resources/images/logo-dark.svg') }}" type="image/svg">
            <img src="{{ Vite::asset('resources/images/logo-dark.svg') }}" alt="Pathpal" width="120" height="29">
          </picture>
        </a>
      </div>
      <a href="{{ route('frontend.home') }}" class="btn btn--back">
        <i class="icon-return-back-arrow"></i>
        Back
      </a>
      <div class="signup__content login__content">
        <h1 class="login__title">Create your account</h1>
        <p class="login__description">Start your 14 day FREE trial</p>
        <div class="google-login">
          <a href="{{ route('frontend.auth.google.redirect', $userType) }}" class="login__google-link">
            <img src="{{ Vite::asset('resources/images/google-icon.png') }}" alt="Google">
            <span>Sign up with Google</span>
          </a>
        </div>
        <div class="login__divider">
          <span class="login__divider-text">or</span>
        </div>
        <form id="individual-signup-form" class="login__form"
              action="{{ route('frontend.user.store', $userType) }}" method="post">
          @csrf
          <div class="field">
            <label class="label">Name</label>
            <div class="field__inner">
              <div class="field__inner-item">
                <input
                  class="signup__input @error('first_name') input-error @enderror"
                  type="text"
                  placeholder="First name"
                  name="first_name"
                  value="{{ old('first_name') }}"
                  required
                >
                @error('first_name')
                  <span class="text-danger">{{ $message }}</span>
                @enderror
              </div>
              <div class="field__inner-item">
                <input
                  class="signup__input @error('last_name') input-error @enderror"
                  type="text"
                  placeholder="Last name"
                  name="last_name"
                  value="{{ old('last_name') }}"
                  required
                >
                @error('last_name')
                  <span class="text-danger">{{ $message }}</span>
                @enderror
              </div>
            </div>
          </div>
          <div class="field">
            <label class="signup__label" for="email">Email</label>
            <input
              class="signup__input"
              type="email"
              id="email"
              placeholder="name@email.com"
              name="email"
              value="{{ old('email') }}"
            >
            @error('email')
              <span class="text-danger">{{ $message }}</span>
            @enderror
          </div>
          <div class="field">
            <label class="label" for="password">Password</label>
            <div class="login__password">
              <input
                class="signup__input signup__input--password"
                type="password"
                id="password"
                placeholder="Password"
                name="password"
              >
              <span class="login__password-toggle">
                <i class="icon-Visible"></i>
              </span>
            </div>
            @error('password')
              <span class="text-danger">{{ $message }}</span>
            @enderror
          </div>

          <div class="field">
            <label class="label" for="confirm_password">Confirm Password</label>
            <div class="login__password">
              <input
                class="signup__input signup__input--password"
                type="password"
                id="confirm_password"
                placeholder="Confirm Password"
                name="confirm_password"
              >
              <span class="login__password-toggle">
                <i class="icon-Visible"></i>
              </span>
            </div>
            @error('confirm_password')
              <span class="text-danger">{{ $message }}</span>
            @enderror
          </div>

          <button class="btn btn--primary btn--full" type="submit">
            Continue
          </button>
        </form>
        <p class="signup__login">
          Already have an account?
          <a href="{{ route('frontend.login') }}" class="signup__login-link">Log In Here</a>
        </p>
      </div>
    </div>
    @include('frontend.home.signup-right')
  </div>
</div>
@endsection
