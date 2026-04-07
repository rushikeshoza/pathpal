@extends('admin.layouts.main')
@php
    $title = trans('common.view_title', ['module' => trans('coach.module_name')]);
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

    <div class="card border-0 shadow components-section">
        <div class="card-body">
            <a class="btn btn-primary" target="_self" href="{{ route('admin.coaches.index') }}" role="button">
                <i class="bi bi-arrow-left"></i>
            </a>
            @if (!empty($profileImageUrl))
                <div class="border rounded overflow-hidden my-4" style="width: 100px; height: 100px;">
                    <img
                        src="{{ $profileImageUrl }}"
                        alt="{{ $coach->coach_name }}"
                        class="w-100 h-100"
                        style="object-fit: cover;">
                </div>
            @else
                <div class="border rounded d-flex align-items-center justify-content-center text-muted"
                    style="width: 100px; height: 100px;">
                    No Image
                </div>
            @endif

            <table class="table table-centered table-nowrap mb-0 table-striped border-2
                table-bordered table-responsive">
                <caption hidden>
                    {{ trans('coach.module_name') }}
                </caption>
                <tbody>
                    <tr>
                        <th scope="row"><b>{{ trans('coach.name') }}:</b></th>
                        <td>{{ $coach->coach_name }}</td>
                    </tr>
                    <tr>
                        <th scope="row"><b>{{ trans('coach.bio') }}:</b></th>
                        <td>{{ $coach->bio ?: '-' }}</td>
                    </tr>
                    <tr>
                        <th scope="row"><b>{{ trans('speciality.module_name_plural') }}:</b></th>
                        <td>{{ $coach->specialities->pluck('name')->implode(', ') ?: '-' }}</td>
                    </tr>
                    <tr>
                        <th scope="row"><b>{{ trans('common.created_at') }}:</b></th>
                        <td>{{ $coach->created_at }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
