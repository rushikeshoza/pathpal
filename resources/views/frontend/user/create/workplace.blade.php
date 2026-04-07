@extends('frontend.layouts.main')

@push('styles')
    @vite(['resources/scss/frontend/pages/account-type.scss'])
    @vite(['resources/scss/frontend/pages/signup-workplace.scss'])
@endpush

@section('title', 'Sign Up - Workplace')
@section('content')
<div class="signup signup--workplace">
    <div class="signup__container">
        <div class="signup__left login__left">
            <div class="signup__logo">
                <a href="{{ route('frontend.home') }}" class="signup__logo-link">
                    <picture>
                        <source srcset="{{ Vite::asset('resources/images/logo-dark.svg') }}"
                        type="image/svg">
                        <img src="{{ Vite::asset('resources/images/logo-dark.svg') }}"
                        alt="Pathpal" width="120" height="29">
                    </picture>
                </a>
            </div>
            <a href="{{ route('frontend.home') }}" class="btn btn--back">
                <i class="icon-return-back-arrow"></i>
                Back
            </a>

            @error('email')
                @if ($message == trans('user.email_id_not_associated_with_selected_workplace'))
                    <div class="alert alert--warning">
                        <div class="alert__icon">
                            <i class="icon-Warning"></i>
                        </div>
                        <div class="alert__content">
                            {{ $message }}
                        </div>
                        <button class="alert__close">
                            <i class="icon-Close"></i>
                        </button>
                    </div>
                @endif
            @enderror

            <div class="signup__content login__content">
                <h1 class="login__title">Create your account</h1>
                <p class="login__description">Sign up with your workplace access.</p>

                <form id="workplace-signup-form"
                class="login__form"
                action="{{ route('frontend.user.store', $userType) }}"
                method="POST">
                    @csrf
                    <div class="field">
                        <label class="label" for="workplace">Select your workplace</label>
                        <div class="select">
                            <select id="workplace" name="workplace_id" required>
                                <option value="" selected disabled>Workplace Name</option>
                                @foreach($workplaces as $workplace)
                                    <option value="{{ $workplace->id }}"
                                        {{ old('workplace_id') == $workplace->id ? 'selected' : '' }}
                                        >
                                        {{ $workplace->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('workplace_id')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="signup__anonymous">
                        <span class="signup__anonymous-text">
                            Remain anonymous to co-workers
                        </span>
                        <label class="toggle">
                            <input type="checkbox"
                            name="is_anonymous"
                            value="1" {{ old('is_anonymous', '1') == '1' ? 'checked' : '' }}
                            >
                            <span class="toggle-slider"></span>
                        </label>
                    </div>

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
                        <label class="signup__label" for="email">Company email</label>
                        <input
                            class="signup__input @error('email') input-error @enderror"
                            type="email"
                            id="email"
                            placeholder="name@company.com"
                            name="email"
                            value="{{ old('email') }}"
                            required
                        >
                        @error('email')
                            @if ($message != trans('user.email_id_not_associated_with_selected_workplace'))
                                <span class="text-danger">{{ $message }}</span>
                            @endif
                        @enderror
                    </div>

                    <div class="field">
                        <label class="label" for="password">Password</label>
                        <div class="login__password">
                            <input
                                class="signup__input signup__input--password @error('password') input-error @enderror"
                                type="password"
                                id="password"
                                placeholder="Password"
                                name="password"
                                required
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
                                class="signup__input signup__input--password
                                @error('confirm_password') input-error @enderror"
                                type="password"
                                id="confirm_password"
                                placeholder="Confirm Password"
                                name="confirm_password"
                                required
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
