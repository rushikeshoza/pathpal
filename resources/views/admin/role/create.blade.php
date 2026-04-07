@extends('admin.layouts.main')

@php
    $title = trans('common.create_title', ['module' => trans('role.module_name'),])
@endphp
@section('title')
    {{ $title }}
@endsection

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
    <div class="d-block mb-4 mb-md-0">
        <h2 class="h4">{{$title}}</h2>
    </div>
</div>
<div class="card border-0 shadow components-section">
    <div class="card-body">
        @include('admin.layouts.partials.notification')
        <form method="post" action="{{ route('admin.roles.store') }}">
            @csrf
            <div class="row mb-3">
                <div class="col-6">
                    <label for="name">{{ trans ('role.name') }}</label>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        class="form-control"
                        placeholder="{{ trans ('role.name') }}"
                    />
                </div>
            </div>
            <div class="row mb-3">
                <div class="container mt-4">
                    <div class="row">
                        <div class="col-12">
                            <label for="permissions">{{ trans ('permission.module_name_plural') }}</label>
                        </div>
                        <div class="col" id="permissions">
                            <div class="scrollable-div border p-3">
                                @foreach($permissions as $key => $permission)
                                    <div class="row mb-3">
                                        <span class="h6">{{ $key }}</span>
                                        @foreach($permission as $data)
                                            <div class="col-2">
                                                <div class="form-check">
                                                    <input class="form-check-input" name="permissions[]"
                                                    id="permission-{{$data['id']}}" type="checkbox"
                                                    value="{{ $data['id'] }}">
                                                    <label class="form-check-label" for="permission-{{$data['id']}}">
                                                        {{ $data['sub_module_name'] }}
                                                    </label>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-span-3">
                    <a target="_self" href="{{ route('admin.roles.index') }}">
                        <button class="btn btn-danger" type="button">{{ trans ('common.cancel_action') }}</button>
                    </a>

                    <button class="btn btn-primary" type="submit">{{ trans ('common.save_action') }}</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script type="module" src="{{ asset('vendor/jsvalidation/js/jsvalidation.min.js')}}"></script>
{!! JsValidator::formRequest('App\Http\Requests\Role\RoleCreateRequest') !!}
@endpush
