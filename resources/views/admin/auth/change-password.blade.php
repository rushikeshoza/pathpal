@extends('admin.layouts.main')

@php
    $title = trans('passwords.change_password.title');
@endphp
@section('title')
    {{ $title }}
@endsection

@section('content')
    @include('admin.layouts.partials.notification')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
        <div class="d-block mb-4 mb-md-0">
            <h2 class="h4">{{$title}}</h2>
        </div>
    </div>

    <div class="card border-0 shadow components-section">
        <div class="card-body">
            <form method="post" action="{{ route('admin.admin-users.store') }}">
                @csrf
                <div class="row">
                    <div class="col-4 mb-3">
                        <label for="old_password">{{ trans ('passwords.change_password.current_password') }}</label>
                        <div class="input-group">
                            <input
                                type="password"
                                id="old_password"
                                name="old_password"
                                class="form-control"
                                placeholder="{{ trans ('passwords.change_password.current_password') }}"
                            />
                        </div>
                    </div>

                    <div class="col-4 mb-3">
                        <label for="new_password">{{ trans ('passwords.change_password.new_password') }}</label>
                        <div class="input-group">
                            <input
                                type="password"
                                id="new_password"
                                name="new_password"
                                class="form-control"
                                placeholder="{{ trans ('passwords.change_password.new_password') }}"
                            />
                        </div>
                    </div>

                    <div class="col-4 mb-3">
                        <label for="confirm_password">
                            {{ trans ('passwords.change_password.confirm_new_password') }}
                        </label>
                        <div class="input-group">
                            <input
                                type="password"
                                class="form-control"
                                id="confirm_password"
                                name="confirm_password"
                                placeholder="{{ trans ('passwords.change_password.confirm_new_password') }}"
                            />
                        </div>
                    </div>

                    <div class="col-span-6 sm:col-full">
                        <button class="btn btn-primary" type="submit">
                            {{ trans ('common.save_action') }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script type="module" src="{{ asset('vendor/jsvalidation/js/jsvalidation.min.js')}}"></script>
{!! JsValidator::formRequest('App\Http\Requests\Auth\ChangePasswordRequest') !!}
@endpush
