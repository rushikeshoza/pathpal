@extends('admin.layouts.main')
@php
    $title = trans('workshop.actions.view_bookings');
@endphp

@section('title')
    {{ $title }}
@endsection

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
    <div class="d-block mb-4 mb-md-0">
        <h2 class="h4">{{$title}}</h2>
        <p class="text-muted mb-0">{{ $workshop->title }}</p>
    </div>
</div>

<div class="card border-0 shadow mb-4">
    <div class="card-body">
        @include('admin.layouts.partials.notification')
        <div class="table-responsive">
            <table class="table table-centered table-nowrap mb-0 table-striped border-2 table-bordered">
                <tbody>
                    <tr>
                        <th>{{ trans('workshop.labels.coach') }}</th>
                        <td>{{ $workshop->coach?->coach_name ?? 'Not Available' }}</td>
                    </tr>
                    <tr>
                        <th>{{ trans('workshop.labels.participants') }}</th>
                        <td>{{ $workshop->participant_count ?? 0 }} / {{ $workshop->max_capacity ?? 0 }}</td>
                    </tr>
                    <tr>
                        <th>{{ trans('workshop.labels.state') }}</th>
                        <td>{{ $workshopState }}</td>
                    </tr>
                    @if ($workshopState !== \App\Enums\WorkshopStateEnum::Upcoming->value)
                        <tr>
                            <th>{{ trans('workshop.labels.average_rating') }}</th>
                            <td>
                                {{ $workshop->average_rating !== null
                                    ? number_format((float) $workshop->average_rating, 1, '.', '')
                                    : '-'
                                }}
                                <span class="text-muted">
                                    ({{ (int) ($workshop->reviews_count ?? 0) }}
                                    {{ trans('workshop.labels.reviews_count') }})
                                </span>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <hr class="my-4">

        <div class="table-responsive py-4">
            {!! $dataTable->table([], false) !!}
        </div>

        <div class="mt-3 d-flex gap-2">
            <a href="{{ route('admin.workshops.bookings.index') }}" class="btn btn-gray-800">
                {{ trans('workshop.labels.booking_management') }}
            </a>
            <a href="{{ route('admin.workshops.index') }}" class="btn btn-outline-secondary">
                {{ trans('common.list') }}
            </a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    @vite(['resources/js/admin/datatable.js'])
    {!! $dataTable->scripts() !!}
@endpush
