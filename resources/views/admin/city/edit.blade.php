@extends('admin.layouts.main')

@php
    $title = trans('common.edit_title', ['module' => trans('city.module_name'),])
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
            <form method="post" action="{{ route('admin.cities.update', ['cityUuid' => $city->uuid]) }}">
                @csrf
                <div class="row mb-3">
                    <div class="col-6">
                        <label for="country">{{ trans('state.country') }}</label>
                        <div class="input-group">
                            <select
                                name="country_id"
                                id="country-select"
                                class="form-select"
                                aria-label="select country"
                            >
                                @foreach ($countries as $country)
                                    <option
                                        value="{{ $country->id }}"
                                        data-state-url="{{
                                            route('admin.states.get-states', ['countryUuid' => $country->uuid])
                                        }}"
                                        {{ $city->country_id === $country->id ? 'selected' : '' }}
                                    >
                                        {{ $country->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-6">
                        <label for="country">{{ trans('state.module_name') }}</label>
                        <div class="input-group">
                            <select id="state-select" name="state_id" class="form-select" aria-label="select state">
                                @foreach ($states as $state)
                                    <option
                                        value="{{ $state->id }}"
                                        {{ $city->state_id === $state->id ? 'selected' : '' }}
                                    >
                                        {{ $state->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-6">
                        <label for="title">{{ trans ('city.name') }}</label>
                        <input
                            id="name"
                            name="name"
                            type="text"
                            class="form-control"
                            value="{{ $city->name }}"
                            placeholder="{{ trans ('city.name') }}"
                        />
                    </div>

                    <div class="col-6">
                        <label for="code">{{ trans ('city.code') }}</label>
                        <input
                            id="code"
                            name="code"
                            type="text"
                            class="form-control"
                            value="{{ $city->code }}"
                            placeholder="{{ trans ('city.code') }}"
                        />
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-6">
                        <label for="status">{{ trans('common.status') }}</label>
                        <div class="input-group">
                            <select name="status" class="form-select" aria-label="select status">
                                <option value="1" selected>{{ trans('common.active') }}</option>
                                <option value="0">{{ trans('common.inactive') }}</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="col-span-6 sm:col-full">
                    <a target="_self" href="{{ route('admin.cities.index') }}">
                        <button class="btn btn-danger" type="button">{{ trans ('common.cancel_action') }}</button>
                    </a>
                    <button class="btn btn-primary" type="submit">{{ trans ('common.save_action') }}</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    @vite(['resources/js/admin/location.js'])
    <script type="module" src="{{ asset('vendor/jsvalidation/js/jsvalidation.min.js')}}"></script>
    {!! JsValidator::formRequest('App\Http\Requests\City\CityUpdateRequest') !!}
@endpush
