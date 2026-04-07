@extends('admin.layouts.main')

@php
    $title = trans('common.create_title', ['module' => trans('cms.module_name'),])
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
            <form method="post" action="{{ route('admin.cms.store') }}">
                @csrf
                <div class="row mb-3">
                    <div class="col-6">
                        <label for="title">{{ trans ('cms.title') }}</label>
                        <input
                            id="title"
                            name="title"
                            type="text"
                            class="form-control"
                            value="{{ old('title') }}"
                            placeholder="{{ trans ('cms.title') }}"
                        />
                    </div>

                    <div class="col-6">
                        <label for="slug">{{ trans ('cms.slug') }}</label>
                        <input
                            id="slug"
                            name="slug"
                            type="text"
                            class="form-control"
                            value="{{ old('slug') }}"
                            placeholder="{{ trans ('cms.slug') }}"
                        />
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-12">
                        <label for="content">{{ trans ('cms.content') }}</label>
                        <div class="input-group">
                            <textarea
                                type="text"
                                id="content"
                                name="content"
                                value="{{ old('content') }}"
                                class="form-control ckeditor"
                                placeholder="{{ trans('cms.content') }}"
                            ></textarea>
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-6">
                        <label for="meta_title">{{ trans ('cms.meta_title') }}</label>
                        <input
                            type="text"
                            id="meta_title"
                            name="meta_title"
                            class="form-control"
                            value="{{ old('meta_title') }}"
                            placeholder="{{ trans ('cms.meta_title') }}"
                        />
                    </div>

                    <div class="col-6">
                        <label for="meta_keywords">{{ trans ('cms.meta_keywords') }}</label>
                        <input
                            type="text"
                            id="meta_keywords"
                            name="meta_keywords"
                            class="form-control"
                            value="{{ old('meta_keywords') }}"
                            placeholder="{{ trans ('cms.meta_keywords') }}"
                        />
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-12">
                        <label for="meta_description">{{ trans ('cms.meta_description') }}</label>
                        <div class="input-group">
                            <textarea
                                type="text"
                                style="width: 100%;"
                                class="form-control"
                                id="meta_description"
                                name="meta_description"
                                value="{{ old('meta_description') }}"
                                placeholder="{{ trans('cms.meta_description') }}"
                            ></textarea>
                        </div>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-6">
                        <label for="status">{{ trans('common.status') }}</label>
                        <div class="input-group">
                            <select name="status" class="form-select" aria-label="select Status">
                                <option value="1" selected>{{ trans('common.active') }}</option>
                                <option value="0">{{ trans('common.inactive') }}</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="col-span-6 sm:col-full">
                    <a target="_self" href="{{ route('admin.cms.index') }}">
                        <button class="btn btn-danger" type="button">{{ trans ('common.cancel_action') }}</button>
                    </a>
                    <button class="btn btn-primary" type="submit">{{ trans ('common.save_action') }}</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    @vite(['resources/js/admin/ckeditor.js'])
    <script type="module" src="{{ asset('vendor/jsvalidation/js/jsvalidation.min.js')}}"></script>
    {!!
        JsValidator
            ::formRequest('App\Http\Requests\Cms\CmsCreateRequest')
            ->ignore("input:hidden:not(input:hidden.required), [contenteditable='true']");
    !!}
@endpush
