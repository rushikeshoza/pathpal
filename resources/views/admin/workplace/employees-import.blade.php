@extends('admin.layouts.main')

@php
    $title = trans('workplace.csv_import.title');
    $workplaceUuid = (string) ($workplace['uuid'] ?? '');
    $breadcrumbHomeIconPath = 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10'
        . 'a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6';
    $employeesImportPageConfig = [
        'strings' => [
            'queued_notice' => trans('workplace.csv_import.messages.import_progress_email_notice'),
            'poll_failed' => trans('workplace.csv_import.ajax.poll_failed'),
            'dismiss_aria' => trans('workplace.csv_import.ajax.dismiss_alert'),
            'file_required' => trans('workplace.csv_import.validation.file_required'),
        ],
    ];
@endphp

@section('title')
    {{ $title }}
@endsection

@section('content')
    <div class="py-4">
        <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
            <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard') }}">
                        <svg
                            class="icon icon-xxs"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="{{ $breadcrumbHomeIconPath }}"
                            >
                            </path>
                        </svg>
                    </a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.workplaces.index') }}">{{ trans('workplace.module_name_plural') }}</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">{{ $title }}</li>
            </ol>
        </nav>

        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
            <div>
                <h2 class="h4 mb-1">{{ $title }}</h2>
                @php
                    $workplaceName = trim((string) ($workplace['name'] ?? ''));
                @endphp
                <p class="text-muted small mb-0">
                    <span
                        class="d-inline-block text-truncate align-middle"
                        style="max-width: 420px;"
                        title="{{ $workplaceName !== '' ? $workplaceName : '-' }}"
                    >
                        {{ $workplaceName !== '' ? $workplaceName : '-' }}
                    </span>
                </p>
            </div>
            <div class="btn-toolbar mb-2 mb-md-0">
                <a
                    class="btn btn-sm btn-outline-gray-600 me-2"
                    href="{{ route('admin.workplaces.employees.import.sample', ['workplaceUuid' => $workplaceUuid]) }}"
                >
                    {{ trans('workplace.csv_import.actions.download_sample') }}
                </a>
                <a
                    class="btn btn-sm btn-gray-800"
                    href="{{ route('admin.workplaces.employees', ['workplaceUuid' => $workplaceUuid]) }}"
                >
                    {{ trans('workplace.csv_import.actions.view_employees') }}
                </a>
            </div>
        </div>

        <div class="card border-0 shadow mb-4">
            <div class="card-body">
                @include('admin.layouts.partials.notification', ['hideValidationErrors' => true])

                <p class="mb-2">{{ trans('workplace.csv_import.intro') }}</p>
                <p class="small text-muted mb-4">{{ trans('workplace.csv_import.help.max_size') }}</p>

                <div id="csv-import-result-panel" class="d-none mb-3" aria-live="polite"></div>

                <form
                    id="workplace-employees-csv-import-form"
                    method="post"
                    action="{{ route('admin.workplaces.employees.import.store', ['workplaceUuid' => $workplaceUuid]) }}"
                    enctype="multipart/form-data"
                    novalidate
                >
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="csv_file">
                            {{ trans('workplace.csv_import.fields.csv_file') }}
                        </label>
                        <input
                            class="form-control @error('csv_file') is-invalid @enderror"
                            type="file"
                            name="csv_file"
                            id="csv_file"
                            accept=".csv,text/csv,text/plain"
                        >
                        @error('csv_file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button class="btn btn-primary" type="submit" id="csv-import-submit">
                        {{ trans('workplace.csv_import.actions.submit') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script
        id="workplace-employees-import-config"
        type="application/json"
    >@json($employeesImportPageConfig)</script>
    @vite(['resources/js/admin/workplace-employees-import.js'])
@endpush
