@extends('admin.layouts.main')
@php
    $title = trans('common.list_title', ['module' => trans('coach.module_name_plural'),])
@endphp
@section('title')
    {{ $title }}
@endsection
@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
    <div class="d-block mb-4 mb-md-0">
        <h2 class="h4">{{$title}}</h2>
    </div>
    @can($permissionSlugs['coaches']['create'])
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('admin.coaches.create') }}"
            class="btn btn-sm btn-gray-800 d-inline-flex align-items-center">
                <i style="font-size: 20px;" class="bi-plus"></i>
                {{ trans('common.create_title', ['module' => trans('coach.module_name'),]) }}
            </a>
        </div>
    @endcan
</div>
<div class="card border-0 shadow mb-4">
    <div class="card-body">
        @include('admin.layouts.partials.notification')
        <div class="row g-3 align-items-end mb-4">
            <div class="col-12 col-md-4">
                <label class="form-label" for="filter-speciality">{{ trans('speciality.module_name_plural') }}</label>
                <select class="form-select" id="filter-speciality">
                    <option value="">{{ trans('common.list') }}</option>
                    @foreach ($specialities as $speciality)
                        <option value="{{ $speciality->id }}">{{ $speciality->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-2">
                <button type="button" class="btn btn-gray-800 w-100" id="filter-reset">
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
                const reload = () => table.ajax.reload();

                table.on('preXhr.dt', function (e, settings, data) {
                    data.speciality_id = $('#filter-speciality').val();
                });

                $('#filter-speciality').on('change', reload);
                $('#filter-reset').on('click', function () {
                    $('#filter-speciality').val('');
                    reload();
                });
            };

            const waitForTable = () => {
                const table = window.LaravelDataTables && window.LaravelDataTables['coaches-table'];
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
