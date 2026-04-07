@extends('admin.layouts.main')

@php
    $title = trans('affirmationSlot.generate_title');
@endphp

@section('title')
    {{ $title }}
@endsection

@section('content')
    <div class="mb-3">
        <a
            href="{{ route('admin.affirmations.index') }}"
            class="text-decoration-none small"
        >
            ← {{ trans('affirmation.module_name_plural') }}
        </a>
    </div>
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
        <div class="d-block mb-4 mb-md-0">
            <h2 class="h4">{{ $title }}</h2>
            <p class="text-muted small mb-0">{{ trans('affirmationSlot.generate_help') }}</p>
        </div>
    </div>

    <div
        id="affirmation-generate-alert"
        class="alert d-none mb-3"
        role="alert"
    ></div>

    <div id="step-form" class="card border-0 shadow components-section">
        <div class="card-body">
            @include('admin.layouts.partials.notification')
            <form
                id="affirmation-slot-generate-form"
                method="post"
                action="#"
                data-preview-url="{{ route('admin.affirmation-slots.preview') }}"
                data-save-url="{{ route('admin.affirmation-slots.save-generated') }}"
                data-csrf="{{ csrf_token() }}"
            >
                @csrf
                <div class="alert alert-info mb-3" role="status">
                    {{ trans('affirmationSlot.generate_will_replace') }}
                </div>
                <div class="row mb-3">
                    <div class="col-12 mb-3">
                        <span class="text-muted d-block small">
                            {{ trans('affirmation.module_name') }}
                        </span>
                        <p class="mb-0 fw-semibold">
                            {{ $affirmation->type }} — {{ $affirmation->title }}
                        </p>
                        <input
                            type="hidden"
                            name="affirmation_id"
                            id="affirmation_id"
                            value="{{ $affirmation->id }}"
                        >
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="start_date">
                            {{ trans('affirmationSlot.start_date') }}
                            <span class="text-danger">*</span>
                        </label>
                        <input
                            id="start_date"
                            name="start_date"
                            type="date"
                            class="form-control"
                            required
                        >
                    </div>
                    <div class="col-md-6">
                        <label for="end_date">
                            {{ trans('affirmationSlot.end_date') }}
                            <span class="text-danger">*</span>
                        </label>
                        <input
                            id="end_date"
                            name="end_date"
                            type="date"
                            class="form-control"
                            required
                        >
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="daily_start_time">
                            {{ trans('affirmationSlot.daily_start_time') }}
                            <span class="text-danger">*</span>
                        </label>
                        <input
                            id="daily_start_time"
                            name="daily_start_time"
                            type="time"
                            step="60"
                            class="form-control"
                            required
                        >
                    </div>
                    <div class="col-md-4">
                        <label for="daily_end_time">
                            {{ trans('affirmationSlot.daily_end_time') }}
                            <span class="text-danger">*</span>
                        </label>
                        <input
                            id="daily_end_time"
                            name="daily_end_time"
                            type="time"
                            step="60"
                            class="form-control"
                            required
                        >
                    </div>
                    <div class="col-md-4">
                        <label for="duration_minutes">
                            {{ trans('affirmationSlot.duration_minutes') }}
                            <span class="text-danger">*</span>
                        </label>
                        <select
                            id="duration_minutes"
                            name="duration_minutes"
                            class="form-select"
                            required
                        >
                            @foreach ([15, 30, 45, 60] as $minutes)
                                <option
                                    value="{{ $minutes }}"
                                    @selected($minutes === 30)
                                >
                                    {{ trans('affirmationSlot.duration_minutes_option', ['minutes' => $minutes]) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-12">
                        <div class="form-check">
                            <input
                                class="form-check-input"
                                type="checkbox"
                                id="delete_existing"
                                name="delete_existing"
                                value="1"
                                checked
                            >
                            <label class="form-check-label" for="delete_existing">
                                {{ trans('affirmationSlot.delete_existing') }}
                            </label>
                            <p class="text-muted small mb-0">
                                {{ trans('affirmationSlot.delete_existing_help') }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2 flex-wrap">
                    <button
                        type="submit"
                        class="btn btn-gray-800"
                        id="btn-generate-slots"
                    >
                        {{ trans('affirmationSlot.generate_action') }}
                    </button>
                    <a
                        href="{{ route('admin.affirmations.index') }}"
                        class="btn btn-outline-gray-600"
                    >
                        {{ trans('common.cancel_action') }}
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div id="step-preview" class="card border-0 shadow components-section d-none">
        <div class="card-body">
            <p id="preview-summary" class="fw-semibold mb-2"></p>
            <p
                id="preview-more-note"
                class="text-muted small d-none mb-2"
            ></p>
            <div
                class="table-responsive mb-3"
                style="max-height: min(75vh, 42rem); overflow-y: auto;"
            >
                <table class="table table-sm align-middle">
                    <thead class="position-sticky top-0 bg-white">
                        <tr>
                            <th scope="col">{{ trans('affirmationSlot.preview_col_number') }}</th>
                            <th scope="col">{{ trans('affirmationSlot.preview_col_time') }}</th>
                            <th scope="col">{{ trans('affirmationSlot.slot_type') }}</th>
                            <th scope="col">{{ trans('affirmationSlot.preview_col_config') }}</th>
                        </tr>
                    </thead>
                    <tbody id="preview-tbody"></tbody>
                </table>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <button type="button" class="btn btn-gray-800" id="btn-save-slots">
                    {{ trans('affirmationSlot.save_slots') }}
                </button>
                <button type="button" class="btn btn-outline-gray-600" id="btn-regenerate">
                    {{ trans('affirmationSlot.regenerate') }}
                </button>
                <a
                    href="{{ route('admin.affirmations.index') }}"
                    class="btn btn-outline-gray-600"
                >
                    {{ trans('common.cancel_action') }}
                </a>
            </div>
        </div>
    </div>

    <script>
        window.__affirmationGenerateStrings = {
            previewSummary: @json(trans('affirmationSlot.preview_summary')),
            previewVideoLabel: @json(trans('affirmationSlot.preview_video_file_label')),
            previewVideoHint: @json(trans('affirmationSlot.preview_video_file_hint')),
            slotTypePreRecorded: @json(trans('affirmationSlot.slot_type_pre_recorded')),
            slotTypeLive: @json(trans('affirmationSlot.slot_type_live')),
            liveZoomOnSave: @json(trans('affirmationSlot.slot_live_zoom_on_save')),
            emptyPreview: @json(trans('affirmationSlot.empty_preview')),
            validationVideoFileRequired: @json(trans('affirmationSlot.validation_video_file_required')),
            validationVideoFileInvalidType: @json(trans('affirmationSlot.save_video_required')),
            validationVideoFileTooLarge: @json(trans('affirmationSlot.validation_video_file_too_large')),
        };
    </script>
@endsection

@push('scripts')
    @vite(['resources/js/admin/affirmation-slot-generate.js'])
@endpush
