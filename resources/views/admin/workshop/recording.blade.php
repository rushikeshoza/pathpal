@extends('admin.layouts.main')
@php
    $title = trans('workshop.section_recording');
    $tz = $workshop->timezone ?? config('app.timezone');
    $start = $workshop->start_time?->copy()->setTimezone($tz);
    $end = $workshop->end_time?->copy()->setTimezone($tz);
@endphp

@php
    $backStatus = (string) request()->get('status', 'upcoming');
@endphp

@section('title')
    {{ $title }}
@endsection

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
    <div class="d-block mb-4 mb-md-0">
        <h2 class="h4">{{ $title }}</h2>
        <p class="text-muted mb-0">{{ $workshop->title }}</p>
    </div>
</div>

<div class="card border-0 shadow mb-4">
    <div class="card-body">
        @include('admin.layouts.partials.notification')

        <div class="mb-4">
            <h6 class="text-muted mb-2">{{ trans('workshop.section_schedule') }}</h6>
            <p class="mb-1">
                <strong>{{ trans('workshop.labels.date') }}:</strong>
                {{ $start?->format('M d, Y') ?? '-' }}
            </p>
            <p class="mb-1">
                <strong>{{ trans('workshop.labels.time') }}:</strong>
                {{ $start?->format('g:i A') ?? '-' }} - {{ $end?->format('g:i A') ?? '-' }}
            </p>
            <p class="mb-0">
                <strong>{{ trans('workshop.labels.timezone') }}:</strong>
                {{ $tz }}
            </p>
        </div>

        @if (! empty($recordingUrl))
            <div class="alert alert-light border mb-4">
                <strong>{{ trans('workshop.labels.recording_file') }}:</strong>
                <a class="ms-1 d-block" href="{{ $recordingUrl }}" target="_blank" rel="noopener">
                    {{ trans('workshop.links.view_recording') ?? 'View Recording' }}
                </a>
            </div>
        @endif

        <h5 class="mb-2">{{ trans('workshop.section_recording') }}</h5>
        @if ($canUpload)
            <p class="text-muted mb-3">{{ trans('workshop.messages.recording_upload_hint') }}</p>

            <form
                method="post"
                action="{{ route('admin.workshops.upload-recording', $workshop->id) }}"
                enctype="multipart/form-data"
                data-recording-upload-form="1"
                data-upload-in-progress-message="{{ trans('workshop.messages.recording_upload_in_progress') }}"
                data-upload-failed-message="{{ trans('workshop.messages.recording_upload_failed_generic') }}"
                data-initiate-url="{{ route('admin.workshops.upload-recording.initiate', $workshop->id) }}"
                data-complete-url="{{ route('admin.workshops.upload-recording.complete', $workshop->id) }}"
                data-success-redirect-url="{{ route(
                    'admin.workshops.recording',
                    ['workshopId' => $workshop->id, 'status' => $backStatus]
                ) }}"
            >
                @csrf
                <div class="row g-3 align-items-end">
                    <div class="col-12 col-md-6">
                        <label for="recording_file" class="form-label">
                            {{ trans('workshop.labels.recording_file') }} <span class="text-danger">*</span>
                        </label>
                        <input id="recording_file" name="recording_file" type="file"
                            class="form-control @error('recording_file') is-invalid @enderror" required>
                        @error('recording_file')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <small class="text-muted d-block mt-1">
                            {{ trans('workshop.labels.recording_supported_formats') }}
                        </small>
                    </div>
                    <div class="col-12 col-md-3">
                        <button type="submit" class="btn btn-gray-800 w-100" id="recording-upload-btn">
                            {{ trans('workshop.actions.upload_recording') }}
                        </button>
                    </div>
                    <div class="col-12 col-md-3 mt-3 mt-md-0">
                        <a
                            href="{{ route('admin.workshops.index', ['status' => $backStatus]) }}"
                            class="btn btn-outline-secondary w-100"
                        >
                            {{ trans('common.list') }}
                        </a>
                    </div>
                </div>
            </form>

            <div class="mt-3 d-none" id="recording-upload-progress-wrapper">
                <div class="alert alert-warning mb-2" id="recording-upload-message">
                    {{ trans('workshop.messages.recording_upload_in_progress') }}
                </div>
                <progress
                    id="recording-upload-progress-bar"
                    class="w-100"
                    max="100"
                    value="0"
                    style="height: 1.25rem;"
                    aria-label="{{ trans('workshop.labels.recording_upload_progress') }}"
                ></progress>
            </div>
        @else
            <div class="alert alert-success mb-0">
                {{ trans('workshop.messages.recording_already_uploaded') }}
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
@vite(['resources/js/admin/workshop.js'])
<script type="module" src="{{ asset('vendor/jsvalidation/js/jsvalidation.min.js') }}"></script>
{!! JsValidator::formRequest('App\Http\Requests\Workshop\WorkshopRecordingUploadRequest') !!}
@endpush

