@extends('admin.layouts.main')

@php
    $title = trans('templates.edit_title');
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

            <p class="text-muted small">{{ trans('templates.system_defined_hint') }}</p>

            <form
                method="post"
                action="{{ route('admin.templates.update', ['templateUuid' => $template->uuid]) }}"
            >
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="template-subject">
                        {{ trans('templates.field_subject') }}
                        <span class="text-danger">*</span>
                    </label>
                    <input
                        id="template-subject"
                        name="subject"
                        type="text"
                        class="form-control @error('subject') is-invalid @enderror"
                        value="{{ old('subject', $template->subject) }}"
                        required
                        maxlength="500"
                    >
                    @error('subject')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="template-body">
                        {{ trans('templates.field_body') }}
                        <span class="text-danger">*</span>
                    </label>
                    <textarea
                        id="template-body"
                        name="body"
                        class="form-control ckeditor @error('body') is-invalid @enderror"
                        rows="16"
                        required
                    >{{ old('body', $template->body) }}</textarea>
                    @error('body')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('admin.templates.index') }}" class="btn btn-gray-300">
                        {{ trans('common.cancel_action') }}
                    </a>
                    <button type="submit" class="btn btn-primary">
                        {{ trans('common.save_action') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    @vite(['resources/js/admin/ckeditor.js'])
    <script>
        (function () {
            const form = document.querySelector('form[action*="templates/update"]');
            if (!form) {
                return;
            }

            form.addEventListener('submit', function () {
                if (typeof window.syncCkeditorToTextarea === 'function') {
                    window.syncCkeditorToTextarea();
                }
            });
        })();
    </script>
@endpush
