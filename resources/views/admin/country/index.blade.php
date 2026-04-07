@extends('admin.layouts.main')
@php
    $title = trans('common.list_title', ['module' => trans('country.module_name_plural'),])
@endphp

@section('title')
    {{ $title }}
@endsection

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
    <div class="d-block mb-4 mb-md-0"><h2 class="h4">{{$title}}</h2></div>

    @can($permissionSlugs['countries']['create'])
        <div class="btn-toolbar mb-2 mb-md-0">
            <a
                href="{{ route('admin.countries.create') }}"
                class="btn btn-sm btn-gray-800 d-inline-flex align-items-center"
            >
                <i style="font-size: 20px;" class="bi-plus"></i>
                {{ trans('common.create_title', ['module' => trans('country.module_name'),]) }}
            </a>
        </div>
    @endcan
</div>

<div class="card border-0 shadow mb-4">
    <div class="card-body">
        @include('admin.layouts.partials.notification')
        <div class="table-responsive py-4">{!! $dataTable->table([], false) !!}</div>
    </div>
</div>

@include('admin.layouts.partials.delete-model')
@include('admin.layouts.partials.change-status')
@endsection

@push('scripts')
    @vite([
        'resources/js/admin/datatable.js',
        'resources/js/admin/delete.js',
        'resources/js/admin/change-status.js',
    ])
    {!! $dataTable->scripts() !!}
@endpush
