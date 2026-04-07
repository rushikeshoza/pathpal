@extends('admin.layouts.main')

@php
    $title = trans('common.edit_title', ['module' => trans('affirmation.module_name')]);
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
            <p class="text-muted small">{{ trans('affirmation.edit_type_locked', ['type' => $affirmation->type]) }}</p>
            <form
                method="post"
                action="{{ route('admin.affirmations.update', ['type' => $routeType]) }}"
                enctype="multipart/form-data"
            >
                @csrf
                @method('PATCH')
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="title">{{ trans('affirmation.title') }}</label>
                        <input
                            id="title"
                            name="title"
                            type="text"
                            value="{{ old('title', $affirmation->title) }}"
                            class="form-control"
                        >
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <label for="description" class="form-label">{{ trans('affirmation.description') }}</label>
                        <textarea
                            id="description"
                            name="description"
                            class="form-control"
                            rows="5"
                        >{{ old('description', $affirmation->description) }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label d-block">
                            {{ trans('affirmation.background_image') }}
                        </label>
                        <div class="d-flex align-items-center gap-3">
                            @if (!empty($backgroundImageUrl))
                                <div class="border rounded overflow-hidden" style="width: 120px; height: 120px;">
                                    <img
                                        src="{{ $backgroundImageUrl }}"
                                        alt="{{ $affirmation->title }}"
                                        class="w-100 h-100"
                                        style="object-fit: cover;"
                                    >
                                </div>
                            @else
                                <div
                                    class="border rounded d-flex align-items-center justify-content-center text-muted"
                                    style="width: 120px; height: 120px;"
                                >
                                    No Image
                                </div>
                            @endif
                            <div class="flex-grow-1">
                                <input
                                    id="background_image"
                                    name="background_image"
                                    type="file"
                                    class="form-control"
                                    accept="image/*"
                                >
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="coach_id">{{ trans('coach.module_name') }}</label>
                        <select class="form-select" id="coach_id" name="coach_id">
                            <option value="">{{ trans('common.list') }}</option>
                            @foreach ($coaches as $coach)
                                <option
                                    value="{{ $coach->id }}"
                                    @selected((string) old('coach_id', $affirmation->coach_id) === (string) $coach->id)
                                >
                                    {{ $coach->coach_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="timezone">{{ trans('affirmation.timezone') }}</label>
                        <select
                            id="timezone"
                            name="timezone"
                            class="form-select js-searchable-timezone"
                        >
                            <option value="">{{ trans('workshop.select_timezone') }}</option>
                            @foreach ($timezones as $tz)
                                <option
                                    value="{{ $tz->name }}"
                                    @selected((string) old('timezone', $affirmation->timezone) === (string) $tz->name)
                                >
                                    {{ $tz->label }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <p class="text-muted small">{{ trans('affirmation.toggle_on_list_hint') }}</p>

                <div class="col-span-6 sm:col-full">
                    <a target="_self" href="{{ route('admin.affirmations.index') }}">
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
    {!! JsValidator::formRequest('App\Http\Requests\Affirmation\AffirmationUpdateRequest') !!}

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const $ = window.jQuery || window.$;
            if (!$ || typeof $.fn?.select2 !== 'function') {
                return;
            }

            $('.js-searchable-timezone').select2({
                width: '100%',
                placeholder: @json(trans('workshop.select_timezone')),
                allowClear: true,
            });
        });
    </script>
@endpush
