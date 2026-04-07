@extends('admin.layouts.main')

@php
    $title = 'Edit Employee User';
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

            <form method="post" action="{{ route('admin.workplace-employee-users.update', $user['roster_uuid']) }}">
                @csrf
                @method('PUT')

                <div class="row mb-3">
                    <div class="col-6">
                        <label for="email">Email <span class="text-danger">*</span></label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email', $user['email'] ?? '') }}"
                            class="form-control @error('email') is-invalid @enderror"
                            required
                        >
                        @error('email')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <a class="btn btn-secondary" href="{{ route('admin.workplace-employee-users.index') }}">
                        Cancel
                    </a>
                    <button class="btn btn-gray-800" type="submit">Save</button>
                </div>
            </form>
        </div>
    </div>
@endsection

