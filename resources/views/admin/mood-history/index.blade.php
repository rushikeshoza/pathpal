@extends('admin.layouts.main')

@php
    $title = trans('common.list_title', ['module' => trans('mood-history.module_name')]);
    $filters = [
        'workplace_id' => (string) request('workplace_id', ''),
        'mood' => (string) request('mood', ''),
        'start_date' => (string) request('start_date', ''),
        'end_date' => (string) request('end_date', ''),
    ];
@endphp

@section('title')
    {{ $title }}
@endsection

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
        <div class="d-block mb-4 mb-md-0">
            <h2 class="h4">{{ $title }}</h2>
            <p class="text-muted small mb-0">
                {{ trans('mood-history.module_name') }}
                ({{ trans('mood-history.subtitle_workplace_only') }})
            </p>
        </div>
        <button
            type="button"
            id="mood-history-export-btn"
            class="btn btn-primary"
        >
            {{ trans('common.export') }}
        </button>
    </div>

    <div
        id="mood-history-page-config"
        hidden
        data-export-url="{{ route('admin.mood-history.export') }}"
    ></div>

    @include('admin.layouts.partials.notification')

    <div class="card border-0 shadow mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.mood-history.index') }}">
                <div class="row g-3 align-items-end">
                    <div class="col-12 col-md-3">
                        <label for="filter-workplace" class="form-label">
                            {{ trans('mood-history.filters.workplace') }}
                        </label>
                        <select
                            id="filter-workplace"
                            name="workplace_id"
                            class="form-select"
                        >
                            <option value="">{{ trans('mood-history.filters.all') }}</option>
                            @foreach (($workplaces ?? []) as $id => $name)
                                <option value="{{ $id }}" @selected($filters['workplace_id'] === (string) $id)>
                                    {{ $name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-3">
                        <label for="filter-mood" class="form-label">
                            {{ trans('mood-history.filters.mood') }}
                        </label>
                        <select
                            id="filter-mood"
                            name="mood"
                            class="form-select"
                        >
                            <option value="">{{ trans('mood-history.filters.all') }}</option>
                            @foreach (($moods ?? []) as $moodItem)
                                @php
                                    $moodValue = $moodItem instanceof \App\Enums\MoodEnum ? $moodItem->value : '';
                                    $moodLabel = $moodItem instanceof \App\Enums\MoodEnum ? $moodItem->label() : '';
                                @endphp
                                @if ($moodValue !== '')
                                    <option value="{{ $moodValue }}" @selected($filters['mood'] === $moodValue)>
                                        {{ $moodLabel }}
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-2">
                        <label for="filter-start-date" class="form-label">
                            {{ trans('mood-history.filters.start_date') }}
                        </label>
                        <input
                            id="filter-start-date"
                            name="start_date"
                            type="date"
                            class="form-control"
                            value="{{ $filters['start_date'] }}"
                        >
                    </div>

                    <div class="col-12 col-md-2">
                        <label for="filter-end-date" class="form-label">
                            {{ trans('mood-history.filters.end_date') }}
                        </label>
                        <input
                            id="filter-end-date"
                            name="end_date"
                            type="date"
                            class="form-control"
                            value="{{ $filters['end_date'] }}"
                        >
                    </div>

                    <div class="col-12 col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-gray-800 w-100">
                            {{ trans('mood-history.filters.apply') }}
                        </button>
                        <a href="{{ route('admin.mood-history.index') }}" class="btn btn-gray-300 w-100">
                            {{ trans('mood-history.filters.reset') }}
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow components-section">
        <div class="card-body">
            {!! $dataTable->table([], false) !!}
        </div>
    </div>
@endsection

@push('scripts')
    @vite(['resources/js/admin/datatable.js', 'resources/js/admin/mood-history-index.js'])
    {!! $dataTable->scripts() !!}
@endpush

