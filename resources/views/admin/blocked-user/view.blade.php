@extends('admin.layouts.main')

@section('title')
    {{ trans('blocked-user.module_name') }}
@endsection

@section('content')
    @php
        $blockedUser = $block->blockedUser;
        $blocker = $block->blocker;

        $blockedUserName = $blockedUser
            ? trim((string) $blockedUser->first_name . ' ' . (string) $blockedUser->last_name)
            : '';
        $blockerName = $blocker
            ? trim((string) $blocker->first_name . ' ' . (string) $blocker->last_name)
            : '';
    @endphp

    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
        <div class="d-block mb-4 mb-md-0">
            <h2 class="h4">{{ trans('blocked-user.module_name') }}</h2>
        </div>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('admin.blocked-users.index') }}" class="btn btn-sm btn-gray-800">
                {{ trans('common.list') }}
            </a>
        </div>
    </div>

    <div class="card border-0 shadow">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="fw-bold mb-1">{{ trans('blocked-user.blocked_user') }}</div>
                    <div>
                        {{ $blockedUserName !== '' ? $blockedUserName : ($blockedUser->email ?? '-') }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="fw-bold mb-1">{{ trans('blocked-user.blocked_by') }}</div>
                    <div>
                        {{ $blockerName !== '' ? $blockerName : ($blocker->email ?? '-') }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="fw-bold mb-1">{{ trans('common.status') }}</div>
                    <div>
                        <span class="badge bg-danger">{{ trans('blocked-user.status_blocked') }}</span>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="fw-bold mb-1">{{ trans('common.created_at') }}</div>
                    <div>
                        {{ $block->created_at ? $block->created_at->format('Y-m-d H:i:s') : '-' }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
