@extends('admin.layouts.main')

@php
    $title = trans('workplace.csv_import.result.title');
    $workplaceUuid = (string) ($workplace['uuid'] ?? '');
    $isPending = in_array($report->status, ['pending', 'processing'], true);
    $breadcrumbHomeIconPath = 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10'
        . 'a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6';
@endphp

@section('title')
    {{ $title }}
@endsection

@if ($isPending)
    @push('head')
        <meta http-equiv="refresh" content="3">
    @endpush
@endif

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
            <div class="col-9">
                <h2 class="h4 mb-1">{{ $title }}</h2>
                <p class="text-muted small mb-0">{{ $workplace['name'] ?? '-' }}</p>
            </div>
            <div class="btn-toolbar mb-2 mb-md-0">
                <a
                    class="btn btn-sm btn-gray-800 me-2"
                    href="{{ route('admin.workplaces.employees', ['workplaceUuid' => $workplaceUuid]) }}"
                >
                    {{ trans('workplace.csv_import.actions.view_employees') }}
                </a>
                <a class="btn btn-sm btn-outline-gray-600" href="{{ route('admin.workplaces.index') }}">
                    {{ trans('workplace.csv_import.actions.back_to_workplaces') }}
                </a>
            </div>
        </div>

        <div class="card border-0 shadow mb-4">
            <div class="card-body">
                @include('admin.layouts.partials.notification')

                @if ($isPending)
                    <div class="alert alert-info mb-0">
                        @if ($report->status === 'processing' && $report->chunksTotal > 0)
                            {{ trans('workplace.csv_import.result.processing', [
                                'done' => $report->chunksDone,
                                'total' => $report->chunksTotal,
                            ]) }}
                        @else
                            {{ trans('workplace.csv_import.result.pending') }}
                        @endif
                    </div>
                @elseif ($report->status === 'failed')
                    <div class="alert alert-danger">
                        <strong>{{ trans('workplace.csv_import.result.failure') }}</strong>
                        @if ($report->failureMessage !== null && $report->failureMessage !== '')
                            <p class="mb-0 mt-2">{{ $report->failureMessage }}</p>
                        @endif
                    </div>
                @else
                    <p class="mb-3">
                        {{ trans('workplace.csv_import.result.imported_count', ['count' => $report->importedCount]) }}
                    </p>

                    @if ($report->skippedDuplicateEmails !== [])
                        <h3 class="h6">{{ trans('workplace.csv_import.result.skipped_duplicates') }}</h3>
                        <ul class="small">
                            @foreach ($report->skippedDuplicateEmails as $email)
                                <li>{{ $email }}</li>
                            @endforeach
                        </ul>
                    @endif

                    @if ($report->invalidRows !== [])
                        <h3 class="h6 mt-3">{{ trans('workplace.csv_import.result.invalid_rows') }}</h3>
                        <ul class="small">
                            @foreach ($report->invalidRows as $row)
                                <li>
                                    {{ trans('workplace.csv_import.result.line', ['line' => $row['line'] ?? 0]) }}:
                                    {{ $row['value'] ?? '' }}
                                    —
                                    {{ $row['detail'] ?? trans(
                                        'workplace.csv_import.reasons.' . ($row['reason'] ?? 'invalid_email'),
                                    ) }}
                                </li>
                            @endforeach
                        </ul>
                    @endif
                @endif
            </div>
        </div>
    </div>
@endsection
