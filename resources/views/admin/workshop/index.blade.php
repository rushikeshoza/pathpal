@extends('admin.layouts.main')
@php
    $title = trans('workshop.list_title');
    $bookingStatuses = \App\Enums\WorkshopBookingStatusEnum::cases();
    $selectedCoachFilterId = (string) ($selectedCoachId ?? request('coach_id', ''));
@endphp

@section('title')
    {{ $title }}
@endsection

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
        <div class="d-block mb-4 mb-md-0">
            <h2 class="h4">{{$title}}</h2>
        </div>
        @can($permissionSlugs['workshops']['create'])
            <div class="btn-toolbar mb-2 mb-md-0">
                <a href="{{ route('admin.workshops.create', ['status' => $status]) }}"
                    class="btn btn-sm btn-gray-800 d-inline-flex align-items-center">
                    <i style="font-size: 20px;" class="bi-plus"></i>
                    {{ trans('common.create_title', ['module' => trans('workshop.module_name')]) }}
                </a>
            </div>
        @endcan
    </div>

    <div class="card border-0 shadow mb-4">
        <div class="card-body">
            @include('admin.layouts.partials.notification')

            <ul class="nav nav-tabs mb-4">
                <li class="nav-item">
                    <a class="nav-link @if ($status === 'upcoming') active @endif"
                        href="{{ route('admin.workshops.index', ['status' => 'upcoming']) }}">
                        {{ trans('workshop.tabs.upcoming') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link @if ($status === 'past') active @endif"
                        href="{{ route('admin.workshops.index', ['status' => 'past']) }}">
                        {{ trans('workshop.tabs.past') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link @if ($status === 'archived') active @endif"
                        href="{{ route('admin.workshops.index', ['status' => 'archived']) }}">
                        {{ trans('workshop.tabs.archived') }}
                    </a>
                </li>
            </ul>

            <div class="row g-3 align-items-end mb-4">
                <div class="col-12 col-md-3">
                    <label for="filter-category" class="form-label">{{ trans('workshop.labels.category') }}</label>
                    <select class="form-select" id="filter-category">
                        <option value="">{{ trans('common.list') }}</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-3">
                    <label for="filter-coach" class="form-label">{{ trans('workshop.labels.coach') }}</label>
                    <select class="form-select" id="filter-coach">
                        <option value="">{{ trans('common.list') }}</option>
                        @foreach ($coaches as $coach)
                            <option value="{{ $coach->id }}" @selected($selectedCoachFilterId === (string) $coach->id)>
                                {{ $coach->full_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-2">
                    <label for="filter-status" class="form-label">{{ trans('workshop.labels.booking_status') }}</label>
                    <select class="form-select" id="filter-status">
                        <option value="">{{ trans('common.list') }}</option>
                        @foreach ($bookingStatuses as $bookingStatus)
                            <option value="{{ $bookingStatus->value }}">{{ $bookingStatus->value }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-2">
                    <label for="filter-date" class="form-label">{{ trans('workshop.labels.date') }}</label>
                    <input type="date" class="form-control" id="filter-date">
                </div>
                <div class="col-12 col-md-2">
                    <button type="button" class="btn btn-gray-800 w-100" id="filter-reset">
                        {{ trans('common.reset') ?? 'Reset' }}
                    </button>
                </div>
            </div>


            <div class="table-responsive py-4">
                {!! $dataTable->table([], false) !!}
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    @vite(['resources/js/admin/datatable.js', 'resources/js/admin/workshop.js'])
    {!! $dataTable->scripts() !!}
    <script type="text/javascript">
        (function () {
            const bindFilters = (table) => {
                const reload = () => table.ajax.reload();

                table.on('preXhr.dt', function (e, settings, data) {
                    data.category_id = $('#filter-category').val();
                    data.coach_id = $('#filter-coach').val();
                    data.booking_status = $('#filter-status').val();
                    data.workshop_date = $('#filter-date').val();
                });

                $('#filter-category, #filter-coach, #filter-status, #filter-date').on('change', reload);

                $('#filter-reset').on('click', function () {
                    $('#filter-category').val('');
                    $('#filter-coach').val('');
                    $('#filter-status').val('');
                    $('#filter-date').val('');
                    reload();
                });
            };

            const waitForTable = () => {
                const table = window.LaravelDataTables && window.LaravelDataTables['workshops-table'];
                if (table) {
                    bindFilters(table);
                    return;
                }
                setTimeout(waitForTable, 100);
            };

            waitForTable();
        })();
    </script>
@endpush
