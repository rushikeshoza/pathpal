@extends('admin.layouts.main')
@php
    $title = trans('common.list_title', ['module' => trans('affirmation.module_name_plural')])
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
        @if ($errors->has('error'))
            <div class="alert alert-danger">{{ $errors->first('error') }}</div>
        @endif
        <p class="text-muted small">{{ trans('affirmation.system_pair_hint') }}</p>
        <div class="table-responsive py-4">
            {!! $dataTable->table([], false) !!}
        </div>
    </div>
</div>
@endsection
@push('scripts')
    @vite(['resources/js/admin/datatable.js'])
    {!! $dataTable->scripts() !!}
@endpush
