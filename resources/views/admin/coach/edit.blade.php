@extends('admin.layouts.main')

@php
    $title = trans('common.edit_title', ['module' => trans('coach.module_name')]);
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
            <form method="post" action="{{ route('admin.coaches.update', ['coachUuid' => $coach->uuid]) }}"
                enctype="multipart/form-data">
                @csrf
                <div class="row mb-3">
                    <div class="col-6">
                        <label for="coach_name">{{ trans('coach.name') }}
                            <span class="text-danger">*</span>
                        </label>
                        <input id="coach_name" name="coach_name" type="text"
                            value="{{ old('coach_name', $coach->coach_name) }}" class="form-control"
                            placeholder="{{ trans('coach.name') }}" required>
                    </div>

                    @isset($specialities)
                        <div class="col-6">
                            <label for="specialities">{{ trans('speciality.module_name_plural') }}
                                <span class="text-danger">*</span>
                            </label>
                            @php
                                $selectedSpecialityIds = collect(old('specialities',
                                    $coach->specialities->pluck('id')->toArray()));
                            @endphp
                            <select class="form-select" id="specialities" name="specialities[]" multiple required>
                                @foreach ($specialities as $speciality)
                                    <option value="{{ $speciality->id }}"
                                    @if ($selectedSpecialityIds->contains($speciality->id))
                                    selected @endif>
                                        {{ $speciality->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endisset
                </div>

                <div class="row mb-4">
                    <!-- Bio -->
                    <div class="col-md-6">
                        <label for="bio" class="form-label">{{ trans('coach.bio') }}
                            <span class="text-danger">*</span>
                        </label>
                        <textarea id="bio" name="bio" class="form-control" rows="5"
                            placeholder="{{ trans('coach.bio') }}"
                            required>{{ old('bio', $coach->bio) }}</textarea>
                    </div>

                    <!-- Profile Section -->
                    <div class="col-md-6">
                        <label class="form-label d-block">{{ trans('common.profile_image') }}
                            <span class="text-danger">*</span>
                        </label>

                        <div class="d-flex align-items-center gap-3">
                            <!-- Image Preview -->
                            @if (!empty($profileImageUrl))
                                <div class="border rounded overflow-hidden" style="width: 120px; height: 120px;">
                                    <img
                                        src="{{ $profileImageUrl }}"
                                        alt="{{ $coach->coach_name }}"
                                        class="w-100 h-100"
                                        style="object-fit: cover;">
                                </div>
                            @else
                                <div class="border rounded d-flex align-items-center justify-content-center text-muted"
                                    style="width: 120px; height: 120px;">
                                    No Image
                                </div>
                            @endif

                            <!-- File Input -->
                            <div class="flex-grow-1">
                                <input
                                    id="profile_image"
                                    name="profile_image"
                                    type="file"
                                    class="form-control @error('profile_image') is-invalid @enderror"
                                    accept="image/*"
                                >
                                @error('profile_image')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <div
                                    id="client-error-profile_image"
                                    class="invalid-feedback d-none"
                                    role="alert"
                                ></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-span-6 sm:col-full">
                    <a target="_self" href="{{ route('admin.coaches.index') }}">
                        <button class="btn btn-danger" type="button">{{ trans('common.cancel_action') }}</button>
                    </a>
                    <button class="btn btn-primary" type="submit">{{ trans('common.save_action') }}</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@php
    $profileImageMimesMessage = trans('validation.mimes', [
        'attribute' => trans('common.profile_image'),
        'values' => 'jpg, jpeg, png, webp',
    ]);
@endphp

@push('scripts')
    <script type="module" src="{{ asset('vendor/jsvalidation/js/jsvalidation.min.js') }}"></script>
    {!! JsValidator::formRequest('App\Http\Requests\Coach\CoachUpdateRequest') !!}
    @include('admin.coach.partials.specialities-multiselect-validation')
    <script>
        (function bindCoachProfileImageValidation() {
            const input = document.getElementById('profile_image');
            if (!input) {
                return;
            }

            const form = input.closest('form');
            const $ = window.jQuery || window.$;
            if (!form || !$ || typeof $.fn?.validate !== 'function') {
                return;
            }

            const clientErrorId = 'client-error-profile_image';
            const getClientErrorEl = () => document.getElementById(clientErrorId);
            const clearClientError = () => {
                const el = getClientErrorEl();
                if (el) {
                    el.textContent = '';
                    el.classList.add('d-none');
                    el.classList.remove('d-block');
                }
            };
            const showClientError = (message) => {
                const el = getClientErrorEl();
                if (el) {
                    el.textContent = message || '';
                    el.classList.remove('d-none');
                    el.classList.add('d-block');
                }
            };

            const tryPatchValidator = () => {
                const validator = $(form).data('validator');
                if (!validator) {
                    window.setTimeout(tryPatchValidator, 50);
                    return;
                }

                const previousErrorPlacement = validator.settings.errorPlacement;
                validator.settings.errorPlacement = function (error, element) {
                    const id = element?.attr ? element.attr('id') : '';
                    if (id === 'profile_image') {
                        showClientError(error?.text ? error.text() : '');
                        error.remove();
                        return;
                    }
                    if (typeof previousErrorPlacement === 'function') {
                        return previousErrorPlacement(error, element);
                    }
                    error.insertAfter(element);
                };

                const previousHighlight = validator.settings.highlight;
                validator.settings.highlight = function (element, errorClass, validClass) {
                    if (element && element.id === 'profile_image') {
                        element.classList.add('is-invalid');
                        return;
                    }
                    if (typeof previousHighlight === 'function') {
                        return previousHighlight(element, errorClass, validClass);
                    }
                    element.classList.add('is-invalid');
                };

                const previousUnhighlight = validator.settings.unhighlight;
                validator.settings.unhighlight = function (element, errorClass, validClass) {
                    if (element && element.id === 'profile_image') {
                        element.classList.remove('is-invalid');
                        clearClientError();
                        return;
                    }
                    if (typeof previousUnhighlight === 'function') {
                        return previousUnhighlight(element, errorClass, validClass);
                    }
                    element.classList.remove('is-invalid');
                };

                input.addEventListener('change', () => {
                    clearClientError();
                    validator.element(input);
                });
            };

            tryPatchValidator();
        }());
    </script>
@endpush
