@extends('admin.layouts.main')

@php
    $title = trans('common.create_title', ['module' => trans('resourceSection.module_name')])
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
            <form method="post" action="{{ route('admin.resource-sections.store') }}">
                @csrf
                <div class="row mb-3">
                    <div class="col-6">
                        <label for="category_id">{{ trans('resourceSection.category') }}
                            <span class="text-danger">*</span>
                        </label>
                        <select id="category_id" name="category_id" class="form-select" required>
                            <option value="">{{ trans('resourceSection.select_category') }}</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    @selected((int) old('category_id') === $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6">
                        <label for="name">{{ trans('resourceSection.name') }}
                            <span class="text-danger">*</span>
                        </label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" class="form-control"
                            placeholder="{{ trans('resourceSection.name') }}" required>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-6">
                        <label for="resource_type">{{ trans('resourceSection.resource_type') }}
                            <span class="text-danger">*</span>
                        </label>
                        <select id="resource_type" name="resource_type" class="form-select" required>
                            <option value="">{{ trans('resourceSection.select_resource_type') }}</option>
                            @foreach ($resourceTypes as $typeKey => $typeLabel)
                                <option value="{{ $typeKey }}" @selected(old('resource_type') === $typeKey)>
                                    {{ $typeLabel }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-span-6 sm:col-full">
                    <a target="_self" href="{{ route('admin.resource-sections.index') }}">
                            <button class="btn btn-danger" type="button">{{ trans ('common.cancel_action') }}</button>
                    </a>
                    <button class="btn btn-primary" type="submit">{{ trans ('common.save_action') }}</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script type="module" src="{{ asset('vendor/jsvalidation/js/jsvalidation.min.js')}}"></script>
{!! JsValidator::formRequest('App\Http\Requests\ResourceSection\ResourceSectionCreateRequest') !!}
@endpush
