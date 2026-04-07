@extends('admin.layouts.main')
@php
    $title = 'Transactions List';
@endphp

@section('title', $title)

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
        <div class="d-block mb-4 mb-md-0">
            <h2 class="h4">{{ $title }}</h2>
        </div>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="javascript:void(0)" id="export-csv" class="btn btn-sm btn-gray-800 d-inline-flex align-items-center">
                <svg class="icon icon-xs me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1
                                                      1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                    </path>
                </svg>
                Export CSV
            </a>
        </div>
    </div>

    <div class="card border-0 shadow mb-4">
        <div class="card-body">
            <div class="row g-3 mb-4 align-items-end">
                <div class="col-12 col-md-3">
                    <label for="filter-user" class="form-label">User</label>
                    <select id="filter-user" class="form-select">
                        <option value="">All Users</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->first_name }} {{ $user->last_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-3">
                    <label for="filter-plan" class="form-label">Plan Type</label>
                    <select id="filter-plan" class="form-select">
                        <option value="">All Plans</option>
                        @foreach($plans as $plan)
                            <option value="{{ $plan->slug }}">{{ $plan->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-2">
                    <label for="filter-status" class="form-label">Status</label>
                    <select id="filter-status" class="form-select">
                        <option value="">All Statuses</option>
                        @foreach($statuses as $status)
                            <option value="{{ $status->value }}">{{ $status->value }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-2">
                    <label for="filter-type" class="form-label">Transaction Type</label>
                    <select id="filter-type" class="form-select">
                        <option value="">All Types</option>
                        @foreach($paymentTypes as $type)
                            <option value="{{ $type->value }}">{{ $type->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-2">
                    <label for="filter-date-from" class="form-label">From Date</label>
                    <input type="date" id="filter-date-from" class="form-control">
                </div>
                <div class="col-12 col-md-2">
                    <label for="filter-date-to" class="form-label">To Date</label>
                    <input type="date" id="filter-date-to" class="form-control">
                    <div id="date-error" class="text-danger small mt-1" style="display: none;">Invalid Date range</div>
                </div>
                <div class="col-12 col-md-2">
                    <button id="filter-reset" class="btn btn-gray-500 w-100">Reset</button>
                </div>
            </div>

            @include('admin.layouts.partials.notification')
            <div class="table-responsive py-4">
                {!! $dataTable->table([], false) !!}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @vite(['resources/js/admin/datatable.js'])
    {!! $dataTable->scripts() !!}
    <script type="module">
        $(document).ready(function () {
            const table = window.LaravelDataTables["transactions-table"];

            // Reload table on filter change
            $('.form-select, .form-control').on('change', function () {
                const dateFrom = $('#filter-date-from').val();
                const dateTo = $('#filter-date-to').val();

                if (dateFrom && dateTo && dateFrom > dateTo) {
                    $('#date-error').show();
                    return;
                }

                $('#date-error').hide();
                table.draw();
            });

            // Reset filters
            $('#filter-reset').on('click', function () {
                $('.form-select').val('');
                $('.form-control').val('');
                table.draw();
            });

            // Export CSV
            $('#export-csv').on('click', function () {
                const params = {
                    user_id: $('#filter-user').val(),
                    plan_type: $('#filter-plan').val(),
                    status: $('#filter-status').val(),
                    transaction_type: $('#filter-type').val(),
                    date_from: $('#filter-date-from').val(),
                    date_to: $('#filter-date-to').val()
                };

                const queryString = $.param(params);
                window.location.href = "{{ route('admin.transactions.export') }}?" + queryString;
            });
        });
    </script>
@endpush
@php @endphp
