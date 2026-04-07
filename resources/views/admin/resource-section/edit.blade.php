@extends('admin.layouts.main')
@php
    $title = trans('common.edit_title', ['module' => trans('resourceSection.module_name')])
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
        @include('admin.layouts.partials.notification')
        <form method="post" action="{{ route('admin.resource-sections.update',
            ['resourceSectionUuid' => $resourceSection->uuid]) }}">
            @csrf
            @method('PUT')
            <div class="row mb-3">
                <div class="col-6">
                    <label for="category_id">{{ trans('resourceSection.category') }}</label>
                    <select id="category_id" class="form-select" disabled>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                @selected((int) $resourceSection->category_id === $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    <input type="hidden" name="category_id"
                        value="{{ old('category_id', $resourceSection->category_id) }}">
                </div>
                <div class="col-6">
                    <label for="name">{{ trans('resourceSection.name') }}
                        <span class="text-danger">*</span>
                    </label>
                    <input
                        name="name"
                        type="text"
                        value="{{ old('name', $resourceSection->name) }}"
                        id="name"
                        class="form-control"
                        placeholder="{{ trans('resourceSection.name') }}"
                        required
                    >
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-6">
                    <label for="resource_type">{{ trans('resourceSection.resource_type') }}</label>
                    <select id="resource_type" class="form-select" disabled>
                        @foreach ($resourceTypes as $typeKey => $typeLabel)
                            <option value="{{ $typeKey }}" @selected($resourceSection->resource_type === $typeKey)>
                                {{ $typeLabel }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-span-6 sm:col-full">
                <a target="_self" href="{{ route('admin.resource-sections.index') }}">
                    <button class="btn btn-danger" type="button">{{ trans('common.cancel_action') }}</button>
                </a>
                <button class="btn btn-primary" type="submit">{{ trans('common.save_action') }}</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script type="module" src="{{ asset('vendor/jsvalidation/js/jsvalidation.min.js')}}"></script>
{!! JsValidator::formRequest('App\Http\Requests\ResourceSection\ResourceSectionUpdateRequest') !!}
@endpush
