@extends('admin.layouts.main')
@php
    $title = trans('common.edit_title', ['module' => trans('workshop.module_name')]);
    $tz = $workshop->timezoneRef?->name ?? $workshop->timezone ?? config('app.timezone');
    $start = $workshop->start_time?->copy()->setTimezone($tz);
    $end = $workshop->end_time?->copy()->setTimezone($tz);
    $backStatus = (string) request()->get('status', 'upcoming');
@endphp

@section('title')
    {{ $title }}
@endsection

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
        <div class="d-block mb-4 mb-md-0">
            <h2 class="h4">{{$title}}</h2>
            <p class="text-muted mb-0">{{ $workshop->title }}</p>
        </div>
    </div>

    <div class="card border-0 shadow mb-4">
        <div class="card-body">
        @include('admin.layouts.partials.notification', ['hideValidationErrors' => true])

        @if ($canShowRating)
            <div class="alert alert-light border mb-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <strong>{{ trans('workshop.labels.average_rating') }}:</strong>
                        {{ $workshop->average_rating !== null
                            ? number_format((float) $workshop->average_rating, 1, '.', '')
                            : '-'
                        }}
                    </div>
                    <div class="text-muted">
                        ({{ (int) ($workshop->reviews_count ?? 0) }}
                        {{ trans('workshop.labels.reviews_count') }})
                    </div>
                </div>
            </div>
        @endif

        <form
            method="post"
            action="{{ route('admin.workshops.update', $workshop->id) }}"
            enctype="multipart/form-data"
            data-workshop-form="1"
        >
            @csrf
            @method('PUT')

            <h5 class="mb-3">{{ trans('workshop.section_details') }}</h5>
            <div class="row mb-3">
                <div class="col-6">
                    <label for="title">{{ trans('workshop.labels.title') }} <span class="text-danger">*</span></label>
                    <input id="title" name="title" type="text" maxlength="255"
                        value="{{ old('title', $workshop->title) }}"
                        class="form-control @error('title') is-invalid @enderror"
                        placeholder="{{ trans('workshop.labels.title') }}">
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-6">
                    <label for="category_id">
                        {{ trans('workshop.labels.category') }} <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <select id="category_id" name="category_id"
                            class="form-select @error('category_id') is-invalid @enderror">
                            <option value="">{{ trans('common.list') }}</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    @selected((int) old('category_id', $workshop->category_id) === $category->id)>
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
                        {{ trans('workshop.labels.description') }} <span class="text-danger">*</span>
                    </label>
                    <textarea
                        id="description"
                        name="description"
                        maxlength="2000"
                        class="form-control @error('description') is-invalid @enderror"
                        rows="4"
                        placeholder="{{ trans('workshop.labels.description') }}"
                    >{{ old('description', $workshop->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-4">
                    <label for="workshop_fee">
                        {{ trans('workshop.labels.fee') }} <span class="text-danger">*</span>
                    </label>
                    <input id="workshop_fee" name="workshop_fee" type="number" step="0.01"
                        value="{{ old('workshop_fee', $workshop->workshop_fee) }}"
                        class="form-control @error('workshop_fee') is-invalid @enderror"
                        placeholder="{{ trans('workshop.labels.fee') }}">
                    @error('workshop_fee')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-4">
                    <label for="max_capacity">
                        {{ trans('workshop.labels.capacity') }} <span class="text-danger">*</span>
                    </label>
                    <input id="max_capacity" name="max_capacity" type="number"
                        min="1"
                        max="{{ (int) config('workshop.max_capacity', 1000) }}"
                        value="{{ old('max_capacity', $workshop->max_capacity) }}"
                        class="form-control @error('max_capacity') is-invalid @enderror"
                        placeholder="{{ trans('workshop.labels.capacity') }}">
                    @error('max_capacity')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-4">
                    <label for="duration_minutes">
                        {{ trans('workshop.labels.duration') }} <span class="text-danger">*</span>
                    </label>
                    <input id="duration_minutes" name="duration_minutes" type="number"
                        value="{{ old('duration_minutes', $workshop->duration_minutes) }}"
                        class="form-control @error('duration_minutes') is-invalid @enderror"
                        placeholder="{{ trans('workshop.labels.duration') }}">
                    @error('duration_minutes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-6">
                    <label for="workshop_image">{{ trans('workshop.labels.image') }}</label>
                    <input id="workshop_image" name="workshop_image" type="file"
                        class="form-control @error('workshop_image') is-invalid @enderror">
                    @error('workshop_image')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                    @if (! empty($imageUrl))
                        <div class="mt-2">
                            <img
                                src="{{ $imageUrl }}"
                                alt="{{ $workshop->title }}"
                                class="img-thumbnail"
                                style="max-width: 220px;"
                            >
                            <div class="mt-1">
                                <a class="small d-block" href="{{ $imageUrl }}" target="_blank" rel="noopener">
                                    {{ trans('workshop.links.view_image') ?? 'View Image' }}
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
                <div class="col-6">
                    <label for="pre_recorded_video">{{ trans('workshop.labels.pre_recorded_video') }}</label>
                    <input id="pre_recorded_video" name="pre_recorded_video" type="file"
                        class="form-control @error('pre_recorded_video') is-invalid @enderror">
                    @error('pre_recorded_video')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                    @if (! empty($videoUrl))
                        <div class="mt-2">
                            <a class="small d-block" href="{{ $videoUrl }}" target="_blank" rel="noopener">
                                {{ trans('workshop.links.view_video') ?? 'View Video' }}
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <h5 class="mb-3 mt-4">{{ trans('workshop.section_coach') }}</h5>
            <div class="row mb-3">
                <div class="col-6">
                    <label for="coach_id">
                        {{ trans('workshop.labels.coach') }} <span class="text-danger">*</span>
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
                                    @selected((int) old('coach_id', $workshop->coach_id) === $coach->id)>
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
                    <label for="timezone_id">{{ trans('workshop.labels.timezone') }} <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <select
                            class="form-select @error('timezone_id') is-invalid @enderror"
                            name="timezone_id"
                            id="timezone_id"
                        >
                            <option value="">{{ trans('workshop.select_timezone') }}</option>
                            @foreach ($timezones as $zone)
                                <option
                                    value="{{ $zone->id }}"
                                    data-tz-name="{{ $zone->name }}"
                                    @selected(
                                        (int) old('timezone_id', (int) ($workshop->timezone_id ?? 0))
                                            === (int) $zone->id
                                    )
                                >
                                    {{ $zone->label }}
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
                        {{ trans('workshop.labels.date') }} <span class="text-danger">*</span>
                    </label>
                    <input
                        id="workshop_date"
                        name="workshop_date"
                        type="date"
                        value="{{ old('workshop_date', $start?->format('Y-m-d')) }}"
                        class="form-control @error('workshop_date') is-invalid @enderror"
                    >
                    @error('workshop_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-3">
                    <label for="start_time">
                        {{ trans('workshop.labels.start_time') }} <span class="text-danger">*</span>
                    </label>
                    <input
                        id="start_time"
                        name="start_time"
                        type="time"
                        value="{{ old('start_time', $start?->format('H:i')) }}"
                        class="form-control @error('start_time') is-invalid @enderror"
                    >
                    @error('start_time')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-3">
                    <label for="end_time">
                        {{ trans('workshop.labels.end_time') }} <span class="text-danger">*</span>
                    </label>
                    <input
                        id="end_time"
                        name="end_time"
                        type="time"
                        value="{{ old('end_time', $end?->format('H:i')) }}"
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
{!! JsValidator::formRequest('App\Http\Requests\Workshop\WorkshopUpdateRequest') !!}
@endpush
