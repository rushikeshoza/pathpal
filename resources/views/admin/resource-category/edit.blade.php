@extends('admin.layouts.main')
@php
    $title = trans('common.edit_title', ['module' => trans('resourceCategory.module_name')])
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
        <form method="post" action="{{ route('admin.resource-categories.update',
            ['resourceCategoryUuid' => $resourceCategory->uuid]) }}">
            @csrf
            @method('PUT')
            <div class="row mb-3">
                <div class="col-6">
                    <label for="name">{{ trans('resourceCategory.name') }}
                        <span class="text-danger">*</span>
                    </label>
                    <input
                        name="name"
                        type="text"
                        value="{{ old('name', $resourceCategory->name) }}"
                        id="name"
                        class="form-control"
                        placeholder="{{ trans('resourceCategory.name') }}"
                        required
                    >
                </div>
            </div>

            <div class="col-span-6 sm:col-full">
                <a target="_self" href="{{ route('admin.resource-categories.index') }}">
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
{!! JsValidator::formRequest('App\Http\Requests\ResourceCategory\ResourceCategoryUpdateRequest') !!}
@endpush
