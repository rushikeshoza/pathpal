@extends('admin.layouts.main')

@php
    $title = trans('common.edit_title', ['module' => trans('state.module_name'),])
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
            <form method="post" action="{{ route('admin.states.update', ['stateUuid' => $state->uuid]) }}">
                @csrf
                <div class="row mb-3">
                    <div class="col-6">
                        <label for="country">{{ trans('state.country') }}</label>
                        <div class="input-group">
                            <select name="country_id" class="form-select" aria-label="select country">
                                @foreach ($countries as $country)
                                    <option
                                        value="{{ $country->id }}"
                                        {{ $country->id === $state->country_id ? "selected" : '' }}
                                    >
                                        {{ $country->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-6">
                        <label for="title">{{ trans ('state.name') }}</label>
                        <input
                            id="name"
                            name="name"
                            type="text"
                            class="form-control"
                            value="{{ $state->name }}"
                            placeholder="{{ trans ('state.name') }}"
                        />
                    </div>

                    <div class="col-6">
                        <label for="code">{{ trans ('state.code') }}</label>
                        <input
                            id="code"
                            name="code"
                            type="text"
                            class="form-control"
                            value="{{ $state->code }}"
                            placeholder="{{ trans ('state.code') }}"
                        />
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-6">
                        <label for="status">{{ trans('common.status') }}</label>
                        <div class="input-group">
                            <select name="status" class="form-select" aria-label="select status">
                                <option value="1" {{ $state->status === '1' ? 'selected' : '' }}>
                                    {{ trans('common.active') }}
                                </option>

                                <option value="0" {{ $state->status === '0' ? 'selected' : '' }}>
                                    {{ trans('common.inactive') }}
                                </option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="col-span-6 sm:col-full">
                    <a target="_self" href="{{ route('admin.states.index') }}">
                        <button class="btn btn-danger" type="button">{{ trans ('common.cancel_action') }}</button>
                    </a>
                    <button class="btn btn-primary" type="submit">{{ trans ('common.save_action') }}</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script type="module" src="{{ asset('vendor/jsvalidation/js/jsvalidation.min.js')}}"></script>
    {!! JsValidator::formRequest('App\Http\Requests\State\StateUpdateRequest') !!}
@endpush
