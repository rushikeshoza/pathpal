@extends('admin.layouts.main')

@section('title')
    {{ trans('reported-user.module_name') }}
@endsection

@section('content')
    @php
        $reportedUser = $report->reportedUser;
        $reporter = $report->reporter;

        $reportedUserName = $reportedUser
            ? trim((string) $reportedUser->first_name . ' ' . (string) $reportedUser->last_name)
            : '';
        $reporterName = $reporter
            ? trim((string) $reporter->first_name . ' ' . (string) $reporter->last_name)
            : '';
    @endphp

    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
        <div class="d-block mb-4 mb-md-0">
            <h2 class="h4">{{ trans('reported-user.module_name') }}</h2>
        </div>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('admin.reported-users.index') }}" class="btn btn-sm btn-gray-800">
                {{ trans('common.list') }}
            </a>
        </div>
    </div>

    <div class="card border-0 shadow">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="fw-bold mb-1">{{ trans('reported-user.reported_user') }}</div>
                    <div>
                        {{ $reportedUserName !== '' ? $reportedUserName : ($reportedUser->email ?? '-') }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="fw-bold mb-1">{{ trans('reported-user.reporter_name') }}</div>
                    <div>
                        {{ $reporterName !== '' ? $reporterName : ($reporter->email ?? '-') }}
                    </div>
                </div>

                <div class="col-12">
                    <div class="fw-bold mb-1">{{ trans('reported-user.issue_description') }}</div>
                    <div class="text-break">
                        {{ $report->comments ?? '-' }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

