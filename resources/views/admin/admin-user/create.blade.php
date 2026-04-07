@extends('admin.layouts.main')

@php
    $title = trans('common.create_title', ['module' => trans('admin-user.module_name'),])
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
            <form method="post" action="{{ route('admin.admin-users.store') }}">
                @csrf
                <div class="row mb-3">
                    <div class="col-6">
                        <label for="name">{{ trans ('admin-user.name') }}</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" class="form-control"
                            placeholder="{{ trans ('admin-user.name') }}">
                    </div>

                    <div class="col-6">
                        <label for="email">{{ trans ('admin-user.email') }}</label>
                        <input type="email" value="{{ old('email') }}" name="email"  class="form-control"
                            id="email" placeholder="{{ trans ('admin-user.email') }}" />
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-6">
                        <label for="password">{{ trans ('admin-user.password') }}</label>
                        <div class="input-group">
                            <input id="password" name="password" type="password" value="" class="form-control"
                                placeholder="{{ trans ('admin-user.password') }}" />
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="mb-3">
                            <label class="my-1 me-2" for="country">{{ trans ('role.module_name') }}</label>
                            <select name="role_id" class="form-select" aria-label="select Role">
                                <option value="">{{ trans ('role.select_role') }}</option>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->id }}"
                                        {{(int) old('role_id')===$role->id ? 'selected' : '' }}>{{ $role->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="col-span-6 sm:col-full">
                    <a target="_self" href="{{ route('admin.admin-users.index') }}">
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
{!! JsValidator::formRequest('App\Http\Requests\AdminUser\AdminUserCreateRequest') !!}
@endpush
