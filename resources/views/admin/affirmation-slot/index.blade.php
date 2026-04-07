@extends('admin.layouts.main')

@php
    $title = trans('common.list_title', ['module' => trans('affirmationSlot.module_name_plural')]);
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

    <div class="card border-0 shadow mb-4">
        <div class="card-body">
            @include('admin.layouts.partials.notification')
            <div class="row g-3 align-items-end mb-4">
                <div class="col-12 col-md-4">
                    <label class="form-label" for="filter-affirmation-type">{{ trans('affirmation.type') }}</label>
                    <select class="form-select" id="filter-affirmation-type">
                        <option value="">{{ trans('common.list') }}</option>
                        <option value="morning">MORNING</option>
                        <option value="evening">EVENING</option>
                    </select>
                </div>
                <div class="col-12 col-md-2">
                    <button type="button" class="btn btn-gray-800 w-100" id="filter-affirmation-reset">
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
@endsection

@push('scripts')
    @vite(['resources/js/admin/datatable.js', 'resources/js/admin/delete.js'])
    {!! $dataTable->scripts() !!}
    <script type="text/javascript">
        (function () {
            const bindFilters = (table) => {
    const reload = () => table.ajax.reload(null, false);

    table.on('preXhr.dt', function (e, settings, data) {
        data.affirmation_type = document.getElementById('filter-affirmation-type').value;
    });

    document.getElementById('filter-affirmation-type').addEventListener('change', reload);

    document.getElementById('filter-affirmation-reset').addEventListener('click', function () {
        document.getElementById('filter-affirmation-type').value = '';
        reload();
    });
};

            const waitForTable = () => {
                const table = window.LaravelDataTables && window.LaravelDataTables['affirmation-slots-table'];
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
