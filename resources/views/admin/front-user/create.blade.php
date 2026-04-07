@extends('admin.layouts.main')

@php
    $title = trans('common.create_title', ['module' => trans('user.module_name')]);
@endphp
@section('title')
    {{ $title }}
@endsection

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
        <div class="d-block mb-4 mb-md-0">
            <h2 class="h4">{{ $title }}</h2>
        </div>
    </div>

    <div class="card border-0 shadow components-section">
        <div class="card-body">
            @include('admin.layouts.partials.notification')
            <form method="post" action="{{ route('admin.users.store') }}">
                @csrf
                <div class="row mb-3">
                    <div class="col-6">
                        <label for="first_name">{{ trans('user.first_name') }}</label>
                        <input id="first_name" name="first_name" type="text" value="{{ old('first_name') }}"
                            class="form-control" placeholder="{{ trans('user.first_name') }}">
                    </div>

                    <div class="col-6">
                        <label for="last_name">{{ trans('user.last_name') }}</label>
                        <input id="last_name" name="last_name" type="text" value="{{ old('last_name') }}"
                            class="form-control" placeholder="{{ trans('user.last_name') }}">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-6">
                        <label for="email">{{ trans('user.email') }}</label>
                        <input type="email" value="{{ old('email') }}" name="email" class="form-control"
                            id="email" placeholder="{{ trans('user.email') }}" />
                    </div>

                    <div class="col-6">
                        <label for="mobile_number">{{ trans('user.mobile_number') }}</label>
                        <input type="tel" value="{{ old('mobile_number') }}" name="mobile_number" class="form-control"
                            id="mobile_number" placeholder="{{ trans('user.mobile_number') }}" />
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-6">
                        <label for="password">{{ trans('user.password') }}</label>
                        <div class="input-group">
                            <input id="password" name="password" type="password" value="" class="form-control"
                                placeholder="{{ trans('user.password') }}" />
                        </div>
                    </div>

                    <div class="col-6">
                        <label for="date_of_birth">{{ trans('user.date_of_birth') }}</label>
                        <div class="input-group">
                            <input id="date_of_birth" name="date_of_birth" type="date" pattern="\d{4}/\d{2}/\d{2}"
                                title="Enter a date in the format yyyy/mm/dd" class="form-control"
                                placeholder="{{ trans('user.date_of_birth') }}" value="{{ old('date_of_birth') }}" />
                        </div>
                    </div>

                    <div class="col-6">
                        <label for="status">{{ trans('common.status') }}</label>
                        <div class="input-group">
                            <select name="status" class="form-select" aria-label="select Status">
                                <option value="1" selected>{{ trans('common.active') }}</option>
                                <option value="0">{{ trans('common.inactive') }}</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="col-span-6 sm:col-full">
                    <a target="_self" href="{{ route('admin.users.index') }}">
                        <button class="btn btn-danger" type="button">{{ trans('common.cancel_action') }}</button>
                    </a>
                    <button class="btn btn-primary" type="submit">{{ trans('common.save_action') }}</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script type="module" src="{{ asset('vendor/jsvalidation/js/jsvalidation.min.js') }}"></script>
    {!! JsValidator::formRequest('App\Http\Requests\User\UserCreateRequest') !!}
@endpush
