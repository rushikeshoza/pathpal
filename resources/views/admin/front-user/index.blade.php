@extends('admin.layouts.main')
@php
    $title = trans('common.list_title', ['module' => trans('front-user.module_name_plural'),])
@endphp
@section('title')
    {{ $title }}
@endsection

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
        <div class="d-block mb-4 mb-md-0">
            <h2 class="h4">{{$title}}</h2>
        </div>
        <button id="export-btn" class="btn btn-primary">{{ trans('common.export') }}</button>
    </div>
    <div class="row g-3 align-items-end mb-4">

        {{-- Subscription Status --}}
        <div class="col-12 col-md-3">
            <label class="form-label" for="filter-subscription-status">{{ trans('user.subscription_status') }}</label>
            <select class="form-select" id="filter-subscription-status" name="filter-subscription-status">
                <option value="">{{ trans('front-user.all_option') }}</option>
                @foreach($subscriptionStatuses as $status)
                    <option value="{{ $status->value }}">{{ $status->value }}</option>
                @endforeach
            </select>
        </div>

        {{-- Location --}}
        {{-- Country --}}
        <div class="col-12 col-md-3">
            <label class="form-label" for="filter-country">{{ trans('user.country') }}</label>
            <select class="form-select" id="filter-country" name="filter-country">
                <option value="">{{ trans('front-user.all_option') }}</option>
                @foreach($countries as $country)
                    <option value="{{ $country->uuid }}">{{ $country->name }}</option>
                @endforeach
            </select>
        </div>

        {{-- State --}}
        <div class="col-12 col-md-3">
            <label class="form-label" for="filter-state">{{ trans('user.state') }}</label>
            <select class="form-select" id="filter-state" name="filter-state">
                <option value="">{{ trans('front-user.all_option') }}</option>
            </select>
        </div>

        {{-- City --}}
        <div class="col-12 col-md-3">
            <label class="form-label" for="filter-city">{{ trans('user.city') }}</label>
            <select class="form-select" id="filter-city" name="filter-city">
                <option value="">{{ trans('front-user.all_option') }}</option>
            </select>
        </div>

        {{-- Date of Registration --}}
        <div class="col-12 col-md-3">
            <label class="form-label" for="filter-registered-from">
                {{ trans('front-user.registration_date_from') }}</label>
            <input type="date" class="form-control" id="filter-registered-from" name="filter-registered-from">
        </div>

        <div class="col-12 col-md-3">
            <label class="form-label" for="filter-registered-to">{{ trans('front-user.registration_date_to') }}</label>
            <input type="date" class="form-control" id="filter-registered-to" name="filter-registered-to">
            <div
                id="filter-registration-date-error"
                class="invalid-feedback d-none"
                role="alert"
            ></div>
        </div>

        {{-- User Type --}}
        <div class="col-12 col-md-3">
            <label class="form-label" for="filter-user-type">{{ trans('front-user.user_type') }}</label>
            <select class="form-select" id="filter-user-type" name="filter-user-type">
                <option value="">{{ trans('front-user.all_option') }}</option>
                @foreach($userTypes as $type)
                    <option value="{{ $type->value }}">{{ $type->value }}</option>
                @endforeach
            </select>
        </div>

        {{-- Actions --}}
        <div class="col-12 col-md-2">
            <button type="button" class="btn btn-gray-800 w-100" id="filter-apply">
                {{ trans('common.apply_action') }}
            </button>
        </div>

        <div class="col-12 col-md-2">
            <button type="button" class="btn btn-gray-800 w-100" id="filter-reset">
                {{ trans('common.reset') }}
            </button>
        </div>
        <div class="table-responsive py-4">
            {!! $dataTable->table([], false) !!}
        </div>
    </div>


    @include('admin.layouts.partials.delete-model')
    @include('admin.layouts.partials.change-status')
    @include('admin.layouts.partials.confirm-action')
@endsection

@push('scripts')
    @vite([
        'resources/js/admin/datatable.js',
        'resources/js/admin/delete.js',
        'resources/js/admin/change-status.js',
    ])
    {!! $dataTable->scripts() !!}
    <div
        id="front-user-filter-config"
        hidden
        data-export-url="{{ route('admin.front-users.export') }}"
        data-get-states-url="{{ route('admin.front-users.get-states', ['countryId' => '__COUNTRY__']) }}"
        data-get-cities-url="{{ route('admin.front-users.get-cities', ['stateUuid' => '__STATE__']) }}"
        data-trans-all="{{ e(trans('front-user.all_option')) }}"
        data-trans-loading="{{ e(trans('front-user.loading_option')) }}"
        data-trans-date-range-invalid="{{ e(trans('front-user.registration_date_range_invalid')) }}"
    ></div>
    @vite('resources/js/admin/front-user-index.js')
@endpush
