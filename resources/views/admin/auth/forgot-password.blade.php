@extends('admin.layouts.main')

@php
    $title = trans('passwords.reset_password.forgot_password');
@endphp
@section('title')
    {{ $title }}
@endsection

@section('content')
    <section class="vh-lg-100 mt-5 mt-lg-0 bg-soft d-flex align-items-center">
        <div class="container">
            <div class="row justify-content-center form-bg-image">
                <p class="text-center"><a href="{{ route('admin.loginView') }}"
                    class="d-flex align-items-center justify-content-center">
                    <i class="bi bi-arrow-left"></i>&nbsp;
                    {{ trans ('passwords.reset_password.login') }}
                    </a>
                </p>
                <div class="col-12 d-flex align-items-center justify-content-center">
                    <div class="signin-inner my-3 my-lg-0 bg-white shadow border-0 rounded p-4 p-lg-5 w-100 fmxw-500">
                        @include('admin.layouts.partials.notification')
                        <h1 class="h3">{{ trans ('passwords.reset_password.heading') }}</h1>
                        <p class="mb-4">{{ trans ('passwords.reset_password.help_text') }}</p>
                        <form method="post" action="{{ route('admin.forgot-password-send') }}">
                            @csrf
                            <div class="mb-4">
                                <label for="email">{{ trans ('passwords.reset_password.email') }}</label>
                                <div class="input-group">
                                    <input type="email" class="form-control" name="email" id="email"
                                    placeholder="{{ trans ('passwords.reset_password.email_placeholder') }}"
                                    required autofocus>
                                </div>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-gray-800">
                                    {{ trans ('passwords.reset_password.send_reset_link') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
