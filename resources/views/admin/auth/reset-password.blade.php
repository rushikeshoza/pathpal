@extends('admin.layouts.main')

@php
    $title = trans('passwords.reset_password.heading');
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
                            <h1 class="mb-0 h3">{{ trans ('passwords.reset_password.heading') }}</h1>
                        </div>

                        <form  action="{{ route('admin.login') }}" class="mt-4">
                            @csrf
                            <div class="form-group mb-4">
                                <label for="email">{{ trans ('passwords.reset_password.email') }}</label>
                                <div class="input-group">
                                    <span class="input-group-text" id="basic-addon1">
                                        <i class="bi bi-envelope-fill"></i>
                                    </span>
                                    <input type="email" class="form-control" placeholder="example@company.com"
                                    name="email" id="email" autofocus
                                    placeholder="{{ trans ('passwords.login.email_placeholder') }}" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="form-group mb-4">
                                    <label for="password">
                                        {{ trans ('passwords.reset_password.confirm_password') }}
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text" id="basic-addon2">
                                            <i class="bi bi-lock-fill"></i>
                                        </span>
                                        <input type="password" placeholder="Password" class="form-control"
                                        id="password" required>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-top mb-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="" id="remember">
                                        <label class="form-check-label mb-0" for="remember">
                                            Remember me
                                        </label>
                                    </div>
                                    <div><a href="./forgot-password.html" class="small text-right">
                                    Lost password?</a></div>
                                </div>

                                <button type="submit" class="btn btn-gray-800">
                                    {{ trans ('passwords.reset_password.change') }}
                                </button>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-gray-800">Sign in</button>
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
{!! JsValidator::formRequest('App\Http\Requests\Auth\ResetPasswordRequest') !!}
@endpush
