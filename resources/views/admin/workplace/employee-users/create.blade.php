@extends('admin.layouts.main')

@php
    $title = 'Add Employee User';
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
            @include('admin.layouts.partials.notification', ['hideValidationErrors' => true])

            <form
                id="workplace-employee-user-create-form"
                method="post"
                action="{{ route('admin.workplace-employee-users.store') }}"
                novalidate
                data-msg-email-required="{{ trans('validation.required', ['attribute' => 'email']) }}"
                data-msg-workplace-required="{{ trans('validation.required', ['attribute' => 'workplace']) }}"
            >
                @csrf

                <div class="row mb-3">
                    <div class="col-6">
                        <label for="email">Email <span class="text-danger">*</span></label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            class="form-control @error('email') is-invalid @enderror"
                        >
                        @error('email')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-6">
                        <label for="workplace_id">Workplace <span class="text-danger">*</span></label>
                        <select
                            id="workplace_id"
                            name="workplace_id"
                            class="form-select @error('workplace_id') is-invalid @enderror"
                        >
                            <option value="">Select workplace</option>
                            @foreach ($workplaces as $workplace)
                                <option value="{{ $workplace->id }}" @selected(old('workplace_id') == $workplace->id)>
                                    {{ $workplace->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('workplace_id')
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

@push('scripts')
    <script>
        (() => {
            const form = document.getElementById('workplace-employee-user-create-form');
            if (!form) {
                return;
            }

            const emailEl = document.getElementById('email');
            const workplaceEl = document.getElementById('workplace_id');

            const msgEmailRequired = String(form.dataset.msgEmailRequired || 'Email is required.');
            const msgWorkplaceRequired = String(form.dataset.msgWorkplaceRequired || 'Workplace is required.');

            const clearClientErrors = () => {
                [emailEl, workplaceEl].forEach((el) => {
                    if (!el) {
                        return;
                    }
                    el.classList.remove('is-invalid');
                    const scope = el.closest('.col-6') ?? el.parentElement;
                    scope?.querySelectorAll('.invalid-feedback.js-client-invalid').forEach((n) => n.remove());
                });
            };

            const showClientError = (el, message) => {
                if (!el) {
                    return;
                }
                el.classList.add('is-invalid');
                const scope = el.closest('.col-6') ?? el.parentElement;
                if (!scope) {
                    return;
                }
                const div = document.createElement('div');
                div.className = 'invalid-feedback d-block js-client-invalid';
                div.textContent = message;
                scope.appendChild(div);
            };

            form.addEventListener('submit', (e) => {
                clearClientErrors();

                const email = String(emailEl?.value ?? '').trim();
                const workplaceId = String(workplaceEl?.value ?? '').trim();

                let ok = true;
                if (email === '') {
                    showClientError(emailEl, msgEmailRequired);
                    ok = false;
                }
                if (workplaceId === '') {
                    showClientError(workplaceEl, msgWorkplaceRequired);
                    ok = false;
                }

                if (!ok) {
                    e.preventDefault();
                }
            });
        })();
    </script>
@endpush

