@extends('admin.layouts.main')

@php
    $title = trans('common.create_title', ['module' => trans('workshop.module_name')]);
    $backStatus = (string) request()->get('status', 'upcoming');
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
        @include('admin.layouts.partials.notification', ['hideValidationErrors' => true])
        <form
            method="post"
            action="{{ route('admin.workshops.store') }}"
            enctype="multipart/form-data"
            data-workshop-form="1"
        >
            @csrf

            <h5 class="mb-3">{{ trans('workshop.section_details') }}</h5>
            <div class="row mb-3">
                <div class="col-6">
                    <label for="title">{{ trans('workshop.labels.title') }} <span class="text-danger">*</span></label>
                    <input id="title" name="title" type="text" maxlength="255" value="{{ old('title') }}"
                        class="form-control @error('title') is-invalid @enderror"
                        placeholder="{{ trans('workshop.labels.title') }}">
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-6">
                    <label for="category_id">
                        {{ trans('workshop.labels.category') }}
                        <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <select id="category_id" name="category_id"
                            class="form-select @error('category_id') is-invalid @enderror">
                            <option value="">{{ trans('common.list') }}</option>
                            @foreach ($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    @selected((int) old('category_id') === $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @error('category_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-12">
                    <label for="description">
                        {{ trans('workshop.labels.description') }}
                        <span class="text-danger">*</span>
                    </label>
                    <textarea
                        id="description"
                        name="description"
                        maxlength="2000"
                        class="form-control @error('description') is-invalid @enderror"
                        rows="4"
                        placeholder="{{ trans('workshop.labels.description') }}"
                    >{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-4">
                    <label for="workshop_fee">
                        {{ trans('workshop.labels.fee') }}
                        <span class="text-danger">*</span>
                    </label>
                    <input id="workshop_fee" name="workshop_fee" type="number" step="0.01"
                        value="{{ old('workshop_fee') }}"
                        class="form-control @error('workshop_fee') is-invalid @enderror"
                        placeholder="{{ trans('workshop.labels.fee') }}">
                    @error('workshop_fee')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-4">
                    <label for="max_capacity">
                        {{ trans('workshop.labels.capacity') }}
                        <span class="text-danger">*</span>
                    </label>
                    <input id="max_capacity" name="max_capacity" type="number"
                        min="1"
                        max="{{ (int) config('workshop.max_capacity', 1000) }}"
                        value="{{ old('max_capacity') }}"
                        class="form-control @error('max_capacity') is-invalid @enderror"
                        placeholder="{{ trans('workshop.labels.capacity') }}">
                    @error('max_capacity')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-4">
                    <label for="duration_minutes">
                        {{ trans('workshop.labels.duration') }}
                        <span class="text-danger">*</span>
                    </label>
                    <input id="duration_minutes" name="duration_minutes" type="number"
                        value="{{ old('duration_minutes') }}"
                        class="form-control @error('duration_minutes') is-invalid @enderror"
                        placeholder="{{ trans('workshop.labels.duration') }}">
                    @error('duration_minutes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-6">
                    <label for="workshop_image">
                        {{ trans('workshop.labels.image') }}
                        <span class="text-danger">*</span>
                    </label>
                    <input id="workshop_image" name="workshop_image" type="file"
                        class="form-control @error('workshop_image') is-invalid @enderror">
                    @error('workshop_image')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-6">
                    <label for="pre_recorded_video">{{ trans('workshop.labels.pre_recorded_video') }}</label>
                    <input id="pre_recorded_video" name="pre_recorded_video" type="file"
                        class="form-control @error('pre_recorded_video') is-invalid @enderror">
                    @error('pre_recorded_video')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <h5 class="mb-3 mt-4">{{ trans('workshop.section_coach') }}</h5>
            <div class="row mb-3">
                <div class="col-6">
                    <label for="coach_id">
                        {{ trans('workshop.labels.coach') }}
                        <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <select
                            class="form-select @error('coach_id') is-invalid @enderror"
                            name="coach_id"
                            id="coach_id"
                        >
                            <option value="">{{ trans('workshop.select_coach') }}</option>
                            @foreach ($coaches as $coach)
                                <option value="{{ $coach->id }}"
                                    data-bio="{{ e($coach->bio ?? '') }}"
                                    data-specialities="{{ e($coach->specialities->pluck('name')->implode(', ')) }}"
                                    @selected(old('coach_id') == $coach->id)>
                                    {{ $coach->full_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @error('coach_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-6">
                    <label for="coach_specialities">{{ trans('workshop.labels.coach_specialities') }}</label>
                    <input id="coach_specialities" name="coach_specialities" type="text" readonly
                        value="{{ old('coach_specialities') }}" class="form-control bg-light"
                        placeholder="{{ trans('workshop.labels.coach_specialities') }}">
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-12">
                    <label for="coach_bio">{{ trans('workshop.labels.coach_bio') }}</label>
                    <textarea
                        id="coach_bio"
                        name="coach_bio"
                        maxlength="1000"
                        readonly
                        class="form-control bg-light @error('coach_bio') is-invalid @enderror"
                        rows="3"
                        placeholder="{{ trans('workshop.labels.coach_bio') }}"
                    >{{ old('coach_bio') }}</textarea>
                    @error('coach_bio')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <h5 class="mb-3 mt-4">{{ trans('workshop.section_schedule') }}</h5>
            <div class="row mb-3">
                <div class="col-3">
                    <label for="timezone_id">
                        {{ trans('workshop.labels.timezone') }}
                        <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <select
                            class="form-select @error('timezone_id') is-invalid @enderror"
                            name="timezone_id"
                            id="timezone_id"
                        >
                            <option value="">{{ trans('workshop.select_timezone') }}</option>
                            @foreach ($timezones as $tz)
                                <option
                                    value="{{ $tz->id }}"
                                    data-tz-name="{{ $tz->name }}"
                                    @selected((int) old('timezone_id') === (int) $tz->id)
                                >
                                    {{ $tz->label }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @error('timezone_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-3">
                    <label for="workshop_date">
                        {{ trans('workshop.labels.date') }}
                        <span class="text-danger">*</span>
                    </label>
                    <input
                        id="workshop_date"
                        name="workshop_date"
                        type="date"
                        value="{{ old('workshop_date') }}"
                        class="form-control @error('workshop_date') is-invalid @enderror"
                    >
                    @error('workshop_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-3">
                    <label for="start_time">
                        {{ trans('workshop.labels.start_time') }}
                        <span class="text-danger">*</span>
                    </label>
                    <input
                        id="start_time"
                        name="start_time"
                        type="time"
                        value="{{ old('start_time') }}"
                        class="form-control @error('start_time') is-invalid @enderror"
                    >
                    @error('start_time')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-3">
                    <label for="end_time">
                        {{ trans('workshop.labels.end_time') }}
                        <span class="text-danger">*</span>
                    </label>
                    <input
                        id="end_time"
                        name="end_time"
                        type="time"
                        value="{{ old('end_time') }}"
                        class="form-control @error('end_time') is-invalid @enderror"
                    >
                    @error('end_time')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="col-12 mt-4">
                <button
                    class="btn btn-danger"
                    type="button"
                    id="cancel-btn"
                    data-href="{{ route('admin.workshops.index', ['status' => $backStatus]) }}"
                >
                    {{ trans('common.cancel_action') }}
                </button>
                <button class="btn btn-primary" type="submit" id="save-btn">
                    <span class="spinner-border spinner-border-sm me-2 d-none" aria-hidden="true"></span>
                    {{ trans('common.save_action') }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
@vite(['resources/js/admin/workshop.js'])
<script type="module" src="{{ asset('vendor/jsvalidation/js/jsvalidation.min.js') }}"></script>
{!! JsValidator::formRequest('App\Http\Requests\Workshop\WorkshopCreateRequest') !!}
@endpush
