@extends('admin.layouts.main')
@php
    $title = trans('common.create_title', ['module' => trans('workshop.category.module_name')]);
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
            <form method="post" action="{{ route('admin.workshops.categories.store') }}">
                @csrf
                <div class="row g-3 mb-4">
                    <div class="col-12 col-md-6">
                        <label for="name" class="form-label">
                            {{ trans('workshop.category.labels.name') }} <span class="text-danger">*</span>
                        </label>
                        <input
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name') }}"
                            class="form-control @error('name') is-invalid @enderror"
                            placeholder="{{ trans('workshop.category.labels.name') }}"
                            required
                        >
                        @error('name')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="status" class="form-label">
                            {{ trans('workshop.category.labels.status') }} <span class="text-danger">*</span>
                        </label>
                        <select
                            id="status"
                            name="status"
                            class="form-select @error('status') is-invalid @enderror"
                            required
                        >
                            @foreach ($statuses as $value => $label)
                                <option value="{{ $value }}" @selected(old('status', 'ACTIVE') === $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('status')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <a class="btn btn-danger" href="{{ route('admin.workshops.categories.index') }}">
                    {{ trans('common.cancel_action') }}
                </a>
                <button class="btn btn-primary" type="submit">
                    {{ trans('common.save_action') }}
                </button>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script type="module" src="{{ asset('vendor/jsvalidation/js/jsvalidation.min.js') }}"></script>
    {!! JsValidator::formRequest('App\Http\Requests\Workshop\WorkshopCategoryStoreRequest') !!}
@endpush

