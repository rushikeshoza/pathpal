@extends('admin.layouts.main')

@php
    $title = trans('common.edit_title', ['module' => trans('country.module_name'),])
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
            <form method="post" action="{{ route('admin.countries.update', ['countryUuid' => $country->uuid]) }}">
                @csrf
                <div class="row mb-3">
                    <div class="col-6">
                        <label for="title">{{ trans ('country.name') }}</label>
                        <input
                            id="name"
                            name="name"
                            type="text"
                            class="form-control"
                            value="{{ $country->name }}"
                            placeholder="{{ trans ('country.name') }}"
                        />
                    </div>

                    <div class="col-6">
                        <label for="code">{{ trans ('country.code') }}</label>
                        <input
                            id="code"
                            name="code"
                            type="text"
                            class="form-control"
                            value="{{ $country->code }}"
                            placeholder="{{ trans ('country.code') }}"
                        />
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-6">
                        <label for="status">{{ trans('common.status') }}</label>
                        <div class="input-group">
                            <select name="status" class="form-select" aria-label="select status">
                                <option value="1" {{ $country->status === '1' ? 'selected' : '' }}>
                                    {{ trans('common.active') }}
                                </option>

                                <option value="0" {{ $country->status === '0' ? 'selected' : '' }}>
                                    {{ trans('common.inactive') }}
                                </option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="col-span-6 sm:col-full">
                    <a target="_self" href="{{ route('admin.countries.index') }}">
                        <button class="btn btn-danger" type="button">{{ trans ('common.cancel_action') }}</button>
                    </a>
                    <button class="btn btn-primary" type="submit">{{ trans ('common.edit_action') }}</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script type="module" src="{{ asset('vendor/jsvalidation/js/jsvalidation.min.js')}}"></script>
    {!! JsValidator::formRequest('App\Http\Requests\Country\CountryUpdateRequest') !!}
@endpush
