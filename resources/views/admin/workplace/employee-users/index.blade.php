@extends('admin.layouts.main')

@php
    $title = trans('workplace.employee_management_title');
    $initialWorkplaceFilterId = $initialWorkplaceFilterId ?? null;
    $contextWorkplace = $contextWorkplace ?? null;
    $contextTotalEmployees = $contextTotalEmployees ?? null;
    $workplaceEmployeeFilterLocked =
        $contextWorkplace !== null
        && auth()->guard('admin')->check()
        && !auth()->guard('admin')->user()->can('users-list');
    $breadcrumbHomeIconPath = 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10'
        . 'a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6';
@endphp

@section('title')
    {{ $title }}
@endsection

@section('content')
    <div
        id="workplace-employee-users-page-config"
        class="d-none"
        @if ($workplaceEmployeeFilterLocked && $initialWorkplaceFilterId !== null)
            data-locked-workplace-id="{{ (int) $initialWorkplaceFilterId }}"
        @endif
        @if ($contextWorkplace !== null)
            data-route-context-workplace-id="{{ (int) ($contextWorkplace['id'] ?? 0) }}"
        @endif
        data-workplace-filter-locked="{{ $workplaceEmployeeFilterLocked ? '1' : '0' }}"
    ></div>
    @if ($contextWorkplace !== null)
        <div class="py-4">
            <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.dashboard') }}">
                            <svg class="icon icon-xxs" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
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
                        <a href="{{ route('admin.workplaces.index') }}">
                            {{ trans('workplace.module_name_plural') }}
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $title }}</li>
                </ol>
            </nav>
        </div>
    @endif

    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
        <div class="d-block mb-4 mb-md-0">
            <h2 class="h4">
                {{ $title }}
                @if ($contextWorkplace !== null)
                    <span id="workplace-employee-heading-context">
                        — {{ $contextWorkplace['name'] ?? '-' }}
                    </span>
                @endif
            </h2>
            @if ($contextWorkplace !== null && $contextTotalEmployees !== null)
                <div
                    id="workplace-employee-total-meta"
                    class="small text-gray-600 mt-1"
                >
                    {{ trans('workplace.employee_fields.total_employees') }}: {{ $contextTotalEmployees }}
                </div>
            @endif
        </div>

        <div class="btn-toolbar mb-2 mb-md-0 d-flex gap-2">
            @if ($contextWorkplace !== null)
                <a
                    href="{{ route('admin.workplaces.index') }}"
                    class="btn btn-sm btn-gray-800 d-inline-flex align-items-center"
                >
                    <i class="bi bi-arrow-left me-2"></i>
                    {{ trans('common.list') }}
                </a>
            @endif
            @can('users-create')
                <a
                    href="{{ route('admin.workplace-employee-users.create') }}"
                    class="btn btn-sm btn-gray-800 d-inline-flex align-items-center"
                >
                    <i style="font-size: 20px;" class="bi-plus"></i>
                    Add Employee
                </a>
            @endcan
        </div>
    </div>

    <div class="card border-0 shadow mb-4">
        <div class="card-body">
            @include('admin.layouts.partials.notification')

            <div class="row g-3 align-items-end mb-4">
                <div class="col-12 col-md-4">
                    <label class="form-label" for="filter-workplace-employee-workplace">
                        {{ trans('workplace.employee_list_filters.workplace') }}
                    </label>
                    <select
                        class="form-select"
                        id="filter-workplace-employee-workplace"
                        @if ($workplaceEmployeeFilterLocked)
                            disabled
                            aria-disabled="true"
                            title="{{
                                trans('workplace.employee_messages.workplace_filter_locked_from_context')
                            }}"
                        @endif
                    >
                        <option value="">{{ trans('common.list') }}</option>
                        @foreach ($filterWorkplaces as $workplace)
                            <option
                                value="{{ $workplace->id }}"
                                @selected(
                                    $initialWorkplaceFilterId !== null
                                    && (int) $workplace->id === (int) $initialWorkplaceFilterId
                                )
                            >
                                {{ $workplace->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label" for="filter-workplace-employee-subscription">
                        {{ trans('workplace.employee_list_filters.subscription') }}
                    </label>
                    <select class="form-select" id="filter-workplace-employee-subscription">
                        <option value="">{{ trans('common.list') }}</option>
                        @foreach (\App\Enums\WorkplaceEmployeeSubscriptionFilterEnum::cases() as $case)
                            <option value="{{ $case->value }}">
                                {{ trans('workplace.employee_list_filters.subscription_' . $case->name) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-2">
                    <button
                        class="btn btn-gray-800 w-100"
                        id="filter-workplace-employee-reset"
                        type="button"
                    >
                        {{ trans('common.reset') }}
                    </button>
                </div>
            </div>

            <div class="table-responsive py-4">
                {!! $dataTable->table([], false) !!}
            </div>
        </div>
    </div>

    @include('admin.layouts.partials.delete-model')

    @can('workplaces-reassign-employees')
        @include('admin.workplace.employee-users.reassign-workplace-modal')
    @endcan
@endsection

@push('scripts')
    @vite([
        'resources/js/admin/datatable.js',
        'resources/js/admin/delete.js',
        'resources/js/admin/workplace-employee-users.js',
    ])
    {!! $dataTable->scripts() !!}
@endpush
