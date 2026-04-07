@extends('admin.layouts.main')
@php
    $title = 'Edit Service';
@endphp

@section('title')
    {{ $title }}
@endsection

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
        <div class="d-block mb-4 mb-md-0">
            <h2 class="h4">{{ $title }}</h2>
            <p class="text-muted mb-0">{{ $workplace['name'] }}</p>
        </div>
    </div>

    <div class="card border-0 shadow mb-4">
        <div class="card-body">
            @include('admin.layouts.partials.notification', ['hideValidationErrors' => true])

            <form
                method="post"
                action="{{
                    route('admin.workplaces.my-services.update', [
                        'workplaceUuid' => $workplace['uuid'],
                        'serviceUuid' => $service['uuid'],
                    ])
                }}"
                enctype="multipart/form-data"
                data-workplace-form="1"
            >
                @csrf
                @method('PUT')

                @include('admin.workplace.services._form', ['types' => $types, 'service' => $service])

                <div class="d-flex gap-2">
                    <button id="save-btn" type="submit" class="btn btn-gray-800">
                        <span class="spinner-border spinner-border-sm d-none"></span>
                        Save
                    </button>
                    <a
                        id="cancel-btn"
                        class="btn btn-secondary"
                        href="{{
                            route('admin.workplaces.my-services.index', [
                                'workplaceUuid' => $workplace['uuid'],
                            ])
                        }}"
                    >
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    @vite([
        'resources/js/admin/workplace.js',
        'resources/js/admin/ckeditor.js',
    ])
@endpush
