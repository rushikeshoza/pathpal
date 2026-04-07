@extends('admin.layouts.main')
@php
    $title = trans('common.edit_title', ['module' => trans('workplace.module_name')]);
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

            <form
                method="post"
                action="{{ route('admin.workplaces.update', ['workplaceUuid' => $workplace['uuid']]) }}"
                data-workplace-form="1"
            >
                @csrf
                @method('PUT')

                <div class="row mb-3">
                    <div class="col-12">
                        <label for="name">{{ trans('workplace.fields.name') }}</label>
                        <input
                            id="name"
                            name="name"
                            type="text"
                            maxlength="255"
                            value="{{ old('name', (string) ($workplace['name'] ?? '')) }}"
                            class="form-control @error('name') is-invalid @enderror"
                            placeholder="{{ trans('workplace.fields.name') }}"
                        >
                        @error('name')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-12">
                        <label for="address">{{ trans('workplace.fields.address') }}</label>
                        <textarea
                            id="address"
                            name="address"
                            class="form-control"
                            rows="4"
                            placeholder="{{ trans('workplace.fields.address') }}"
                        >{{ old('address', (string) ($workplace['address'] ?? '')) }}</textarea>
                    </div>
                </div>

                <div class="col-span-6 sm:col-full">
                    <a target="_self" href="{{ route('admin.workplaces.index') }}">
                        <button
                            class="btn btn-danger"
                            type="button"
                            id="cancel-btn"
                        >
                            {{ trans('common.cancel_action') }}
                        </button>
                    </a>
                    <button class="btn btn-primary" type="submit" id="save-btn">
                        <span
                            class="spinner-border spinner-border-sm me-2 d-none"
                            aria-hidden="true"
                        ></span>
                        {{ trans('common.save_action') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    @vite(['resources/js/admin/workplace.js'])
    <script type="module" src="{{ asset('vendor/jsvalidation/js/jsvalidation.min.js') }}"></script>
    {!! JsValidator::formRequest('App\\Http\\Requests\\Workplace\\WorkplaceRequest') !!}
@endpush

