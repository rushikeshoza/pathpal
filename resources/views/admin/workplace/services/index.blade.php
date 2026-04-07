@extends('admin.layouts.main')
@php
    $title = 'My Services';
@endphp

@section('title')
    {{ $title }}
@endsection

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
        <div class="d-block mb-4 mb-md-0">
            <h2 class="h4">{{ $title }}</h2>
            <p class="text-muted mb-0">{{ $workplace['name'] }}</p>
        </div>

        <div class="btn-toolbar mb-2 mb-md-0">
            <a
                href="{{ route('admin.workplaces.my-services.create', ['workplaceUuid' => $workplace['uuid']]) }}"
                class="btn btn-sm btn-gray-800 d-inline-flex align-items-center"
            >
                <i style="font-size: 20px;" class="bi-plus"></i>
                Add Service
            </a>
        </div>
    </div>

    <div class="card border-0 shadow mb-4">
        <div class="card-body">
            @include('admin.layouts.partials.notification')
            <div class="table-responsive py-4">
                {!! $dataTable->table([], false) !!}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @vite([
        'resources/js/admin/datatable.js',
    ])
    {!! $dataTable->scripts() !!}
@endpush

