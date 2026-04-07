@extends('frontend.layouts.main')

@push('styles')
    @vite(['resources/scss/frontend/pages/login-page.scss'])
    @vite(['resources/scss/frontend/pages/account-type.scss'])
@endpush

@section('title', 'Login')

@section('content')
<a href="#main-content" class="skip-link">Skip to main content</a>
<div class="signup">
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

      @include('frontend.partials.message', ['auto_dismiss' => true])

      <div class="signup__content login__content">
        <h1 class="login__title">Hi, Welcome back</h1>
        <div class="google-login">
          <a href="{{ route('frontend.auth.google.redirect', ['userType' => 'login']) }}" class="login__google-link">
            <img src="{{ Vite::asset('resources/images/google-icon.png') }}" alt="Google">
            <span>Log In with Google</span>
          </a>
        </div>
        <div class="login__divider">
          <span class="login__divider-text">or</span>
        </div>
        <form id="login-form" class="login__form" method="POST" action="{{ route('frontend.login.submit') }}">
          @csrf
          <div class="field">
            <label class="login__label" for="email">Email</label>
            <input class="login__input" type="email" name="email" id="email" placeholder="name@email.com"
              value="{{ Cookie::get('remember_email') ?? old('email') }}"
              required autofocus>
            @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          <div class="field">
            <label class="login__label" for="password">Password</label>
            <div class="login__password">
              <input class="login__input login__input--password" type="password" id="password" name="password"
                placeholder="Password" value="{{ Cookie::get('remember_password') ?? old('password') }}">
              <span class="login__password-toggle">
                <i class="icon-Visible"></i>
              </span>
            </div>
            @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          <div class="login__options">
            <label class="checkbox">
              <input id="remember_me" type="checkbox" name="remember" {{ (old('remember') ||
                Cookie::get('remember_ui_preference') === 'true') ? 'checked' : '' }}>
              <span class="checkbox__box">
                <i class="icon-check-mark"></i>
              </span>
              Remember me
            </label>
            <a href="{{ route('frontend.password.request') }}" class="login__forgot">
              Forgot Password?
            </a>
          </div>
          <button type="submit" class="btn btn--secondary btn--full">
            Log In
          </button>
        </form>
        <p class="signup__login">
          Don’t have an account?
          <a href="/" class="signup__login-link">Sign Up Now</a>
        </p>
      </div>
    </div>
    @include('frontend.home.signup-right')
  </div>
</div>
@endsection
