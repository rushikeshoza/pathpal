@extends('admin.layouts.main')

@php
    $title = trans('passwords.login.title');
@endphp
@section('title')
    {{ $title }}
@endsection

@section('content')
    <section class="vh-lg-100 mt-5 mt-lg-0 bg-soft d-flex align-items-center">
        <div class="container">
            <div class="row justify-content-center form-bg-image"
            data-background-lg="../../assets/img/illustrations/signin.svg">
                <div class="col-12 d-flex align-items-center justify-content-center">
                    <div class="bg-white shadow border-0 rounded border-light p-4 p-lg-5 w-100 fmxw-500">
                        <div class="text-center text-md-center mb-4 mt-md-0">
                            <h1 class="mb-0 h3">{{ trans ('passwords.login.sign_in_text') }}</h1>
                        </div>

                        <form  action="{{ route('admin.login') }}" method="post" class="mt-4">
                            @csrf
                            @include('admin.layouts.partials.notification')
                            <div class="form-group mb-4">
                                <label for="email">{{ trans ('passwords.login.email') }}</label>
                                <div class="input-group">
                                    <span class="input-group-text" id="basic-addon1">
                                        <i style="font-size: 20px;" class="bi bi-envelope"></i>
                                    </span>
                                    <input
                                        required
                                        autofocus
                                        id="email"
                                        type="email"
                                        name="email"
                                        class="form-control"
                                        value="{{ Cookie::get('admin_remember_email') ?? old('email') }}"
                                        placeholder="{{ trans ('passwords.login.email_placeholder') }}"
                                    />
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="form-group mb-4">
                                    <label for="password">{{ trans ('passwords.login.password') }}</label>
                                    <div class="input-group">
                                        <span class="input-group-text" id="basic-addon2">
                                            <i style="font-size: 20px;" class="bi bi-lock-fill"></i>
                                        </span>
                                        <input
                                            required
                                            id="password"
                                            type="password"
                                            name="password"
                                            class="form-control"
                                            placeholder="{{ trans ('passwords.login.password') }}"
                                            value="{{ Cookie::get('admin_remember_password') ?? old('password') }}"
                                        >
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-top mb-4">
                                    <div class="form-check">
                                        <input
                                            id="remember"
                                            name="remember"
                                            type="checkbox"
                                            value="1"
                                            class="form-check-input"
                                            @checked(old('remember') || Cookie::get('admin_remember_ui_preference') === 'true')
                                        >
                                        <label class="form-check-label mb-0" for="remember">
                                            {{ trans ('passwords.login.remember_me') }}
                                        </label>
                                    </div>

                                    <div>
                                        <a href="{{ route('admin.forgot-password') }}" class="small text-right">
                                            {{ trans ('passwords.login.lost_password') }}
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-gray-800">
                                    {{ trans ('passwords.login.button_text') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script type="module" src="{{ asset('vendor/jsvalidation/js/jsvalidation.min.js')}}"></script>
{!! JsValidator::formRequest('App\Http\Requests\Auth\LoginRequest') !!}
@endpush
