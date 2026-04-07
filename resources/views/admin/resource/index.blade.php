@extends('admin.layouts.main')
@php
    $title = trans('common.list_title', ['module' => trans('resources.module_name_plural')])
@endphp
@section('title')
    {{ $title }}
@endsection
@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
    <div class="d-block mb-4 mb-md-0">
        <h2 class="h4">{{$title}}</h2>
    </div>
    @can($permissionSlugs['resources']['create'])
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('admin.resources.create') }}"
            class="btn btn-sm btn-gray-800 d-inline-flex align-items-center">
                <i style="font-size: 20px;" class="bi-plus"></i>
                {{ trans('common.create_title', ['module' => trans('resources.module_name')]) }}
            </a>
        </div>
    @endcan
</div>
<div class="card border-0 shadow mb-4">
    <div class="card-body">
        @include('admin.layouts.partials.notification')
        <div class="row g-3 align-items-end mb-4">
            <div class="col-12 col-md-4">
                <label class="form-label" for="filter-category">{{ trans('resources.category') }}</label>
                <select class="form-select" id="filter-category">
                    <option value="">{{ trans('common.list') }}</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label" for="filter-resource-type">{{ trans('resources.resource_type') }}</label>
                <select class="form-select" id="filter-resource-type">
                    <option value="">{{ trans('common.list') }}</option>
                    @foreach ($resourceTypes as $typeValue => $typeLabel)
                        <option value="{{ $typeValue }}">{{ $typeLabel }}</option>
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
                    data.category_id = $('#filter-category').val();
                    data.resource_type = $('#filter-resource-type').val();
                });

                $('#filter-category, #filter-resource-type').on('change', reload);
                $('#filter-reset').on('click', function () {
                    $('#filter-category').val('');
                    $('#filter-resource-type').val('');
                    reload();
                });
            };

            const waitForTable = () => {
                const table = window.LaravelDataTables && window.LaravelDataTables['resources-table'];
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
