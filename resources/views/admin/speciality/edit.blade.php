@extends('admin.layouts.main')
@php
    $title = trans('common.edit_title', ['module' => trans('speciality.module_name'),])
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
            <form method="post" action="{{ route('admin.specialities.update',
                ['specialityUuid' => $speciality->uuid]) }}">
                @csrf
                <div class="row mb-3">
                    <div class="col-6">
                        <label for="name">{{ trans('speciality.name') }}
                            <span class="text-danger">*</span>
                        </label>
                        <input name="name" type="text" value="{{ old('name', $speciality->name) }}" id="name"
                            class="form-control" placeholder="{{ trans('speciality.name') }}" required>
                    </div>
                </div>

                <div class="col-span-6 sm:col-full">
                    <a target="_self" href="{{ route('admin.specialities.index') }}">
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
    {!! JsValidator::formRequest('App\Http\Requests\Speciality\SpecialityUpdateRequest') !!}
@endpush
