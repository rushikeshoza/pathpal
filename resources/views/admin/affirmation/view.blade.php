@extends('admin.layouts.main')
@php
    $title = trans('common.view_title', ['module' => trans('affirmation.module_name')]);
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
            <a class="btn btn-primary" target="_self" href="{{ route('admin.affirmations.index') }}" role="button">
                <i class="bi bi-arrow-left"></i>
            </a>
            @can($permissionSlugs['affirmations']['update'])
                <a
                    class="btn btn-secondary ms-2"
                    href="{{ route('admin.affirmations.edit', ['type' => $routeType]) }}"
                >
                    {{ trans('common.edit_action') }}
                </a>
            @endcan
            @if (!empty($backgroundImageUrl))
                <div class="border rounded overflow-hidden my-4" style="width: 100px; height: 100px;">
                    <img
                        src="{{ $backgroundImageUrl }}"
                        alt="{{ $affirmation->title }}"
                        class="w-100 h-100"
                        style="object-fit: cover;"
                    >
                </div>
            @else
                <div
                    class="border rounded d-flex align-items-center justify-content-center text-muted my-4"
                    style="width: 100px; height: 100px;"
                >
                    No Image
                </div>
            @endif

            <table class="table table-centered table-nowrap mb-0
                table-striped border-2 table-bordered table-responsive">
                <caption hidden>
                    {{ trans('affirmation.module_name') }}
                </caption>
                <tbody>
                    <tr>
                        <th scope="row"><b>{{ trans('affirmation.type') }}:</b></th>
                        <td>{{ $affirmation->type ?: '-' }}</td>
                    </tr>
                    <tr>
                        <th scope="row"><b>{{ trans('affirmation.title') }}:</b></th>
                        <td>{{ $affirmation->title ?: '-' }}</td>
                    </tr>
                    <tr>
                        <th scope="row"><b>{{ trans('affirmation.description') }}:</b></th>
                        <td>{{ $affirmation->description ?: '-' }}</td>
                    </tr>
                    <tr>
                        <th scope="row"><b>{{ trans('coach.module_name') }}:</b></th>
                        <td>{{ $affirmation->coach?->coach_name ?: '-' }}</td>
                    </tr>
                    <tr>
                        <th scope="row"><b>{{ trans('affirmation.timezone') }}:</b></th>
                        <td>{{ $affirmation->timezone ?: '-' }}</td>
                    </tr>
                    <tr>
                        <th scope="row"><b>{{ trans('affirmation.is_active') }}:</b></th>
                        <td>
                            {{ $affirmation->is_active ? trans('common.active') : trans('common.inactive') }}
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><b>{{ trans('common.created_at') }}:</b></th>
                        <td>{{ $affirmation->created_at ?: '-' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
