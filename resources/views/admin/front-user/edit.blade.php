@extends('admin.layouts.main')

@php
    $title = trans('common.edit_title', ['module' => trans('user.module_name')]);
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

            <form method="post" action="{{ route('admin.front-users.update', ['userUuid' => $userUuid]) }}">
                @csrf

                {{-- Country + State --}}
                <div class="row mb-3">
                    <div class="col-6">
                        <label>{{ trans('user.country') }}
                            <span class="text-danger">*</span>
                        </label>
                        <select name="country_id" id="country_id" class="form-select">
                            <option value="">
                                {{ trans('common.select') }} {{ trans('user.country') }}
                            </option>
                            @foreach ($countries as $country)
                                <option value="{{ $country->uuid }}"
                                    {{ $country->id == $userProfile->country_id ? 'selected' : '' }}>
                                    {{ $country->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-6">
                        <label>{{ trans('user.state') }}
                            <span class="text-danger">*</span>
                        </label>
                        <select name="state_id" id="state_id" class="form-select">
                            <option value="">
                                {{ trans('common.select') }} {{ trans('user.state') }}
                            </option>
                            @foreach ($states as $state)
                                <option value="{{ $state->uuid }}"
                                    {{ $state->id == ($userProfile->state_id ?? '') ? 'selected' : '' }}>
                                    {{ $state->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- City + Pincode --}}
                <div class="row mb-3">
                    <div class="col-6">
                        <label>{{ trans('user.city') }}
                            <span class="text-danger">*</span>
                        </label>
                        <select name="city_id" id="city_id" class="form-select">
                            <option value="">
                                {{ trans('common.select') }} {{ trans('user.city') }}
                            </option>

                            @foreach ($cities as $city)
                                <option value="{{ $city->uuid }}"
                                    {{ $city->id == ($userProfile->city_id ?? '') ? 'selected' : '' }}>
                                    {{ $city->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-6">
                        <label>{{ trans('user.postal_code') }}
                            <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="postal_code" value="{{ $userProfile->postal_code ?? '' }}"
                            class="form-control" placeholder="{{ trans('user.postal_code') }}">
                    </div>
                </div>

                {{-- Country Code + Phone --}}
                <div class="row mb-3">
                    <div class="col-6">
                        <label>{{ trans('user.mobile_country_code') }}
                            <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="mobile_country_code"
                            value="{{ $userProfile->mobile_country_code ?? '' }}" class="form-control"
                            placeholder="{{ trans('user.mobile_country_code') }}">
                    </div>

                    <div class="col-6">
                        <label>{{ trans('user.mobile_number') }}
                            <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="mobile_number" id="mobile_number"
                            value="{{ $userProfile->mobile_number ?? '' }}" class="form-control"
                            inputmode="numeric" maxlength="20" autocomplete="tel-national"
                            placeholder="{{ trans('user.mobile_number') }}">
                    </div>
                </div>

                {{-- Address --}}
                <div class="row mb-3">
                    <div class="col-12">
                        <label>{{ trans('user.address') }}
                            <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="address" value="{{ $userProfile->address ?? '' }}" class="form-control"
                            placeholder="{{ trans('user.address') }}">
                    </div>
                </div>

                {{-- DOB --}}
                <div class="row mb-3">
                    <div class="col-6">
                        <label>{{ trans('user.date_of_birth') }}
                            <span class="text-danger">*</span>
                        </label>
                        <input type="date" name="date_of_birth" id="date_of_birth"
                            value="{{ \Carbon\Carbon::parse($userProfile->date_of_birth)->format('Y-m-d') }}"
                            class="form-control" placeholder="{{ trans('user.date_of_birth') }}">
                    </div>

                </div>

                {{-- Buttons --}}
                <div class="col-span-6 sm:col-full">
                    <a href="{{ route('admin.front-users.index') }}">
                        <button class="btn btn-danger" type="button">
                            {{ trans('common.cancel_action') }}
                        </button>
                    </a>

                    <button class="btn btn-primary" type="submit">
                        {{ trans('common.save_action') }}
                    </button>
                </div>

            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script type="module" src="{{ asset('vendor/jsvalidation/js/jsvalidation.min.js') }}"></script>
    {!! JsValidator::formRequest('App\Http\Requests\User\KycInfoUpdateRequest') !!}
    <script>
        $(document).ready(function() {

            let selectedCountry = "{{ $selectedCountryUuid ?? '' }}";
            let selectedState = "{{ $selectedStateUuid ?? '' }}";
            let selectedCity = "{{ $selectedCityUuid ?? '' }}";

            // Trim to avoid whitespace issues
            selectedState = selectedState.trim();
            selectedCity = selectedCity.trim();

            if (selectedCountry) {
                loadStates(selectedCountry, selectedState);
            }

            $('#country_id').on('change', function() {
                let countryId = $(this).val();
                loadStates(countryId, null);
            });

            $('#state_id').on('change', function() {
                let stateId = $(this).val();
                loadCities(stateId, null);
            });

            function clearSelectValidation($el) {
                $el.removeClass('is-invalid');
                $el.parent().find('label.error').remove();
            }

            function loadStates(countryId, selectedStateId = null) {
                if (!countryId) {
                    $('#state_id').html('<option value="">{{ trans('state.select_state') }}</option>');
                    $('#city_id').html('<option value="">{{ trans('city.select_city') }}</option>');
                    clearSelectValidation($('#state_id'));
                    clearSelectValidation($('#city_id'));
                    return;
                }

                $('#state_id').html('<option>Loading...</option>');
                $('#city_id').html('<option value="">{{ trans('city.select_city') }}</option>');
                $.ajax({
                    url: "{{ route('admin.front-users.get-states', ':countryId') }}"
                        .replace(':countryId', countryId),
                    type: "GET",
                    success: function(states) {

                        let options = '<option value="">{{ trans('state.select_state') }}</option>';

                        states.forEach(function(state) {
                            options += `<option value="${state.uuid}">${state.name}</option>`;
                        });

                        $('#state_id').html(options);

                        if (selectedStateId) {
                            selectedStateId = selectedStateId.trim();
                            // Use prop method for reliable selection
                            $('#state_id option[value="' + selectedStateId + '"]').prop('selected', true);
                        }

                        if (selectedStateId && selectedCity) {
                            loadCities(selectedStateId, selectedCity);
                        }
                        clearSelectValidation($('#state_id'));
                    },
                    error: function() {
                        $('#state_id').html('<option value="">{{ trans('state.select_state') }}</option>');
                        $('#city_id').html('<option value="">{{ trans('city.select_city') }}</option>');
                    },
                });
            }

            function loadCities(stateId, selectedCityId = null) {
                if (!stateId) {
                    $('#city_id').html('<option value="">{{ trans('city.select_city') }}</option>');
                    clearSelectValidation($('#city_id'));
                    return;
                }

                $('#city_id').html('<option>Loading...</option>');
                $.ajax({
                    url: "{{ route('admin.front-users.get-cities', ':stateId') }}"
                        .replace(':stateId', stateId),
                    type: "GET",
                    success: function(cities) {

                        let options = '<option value="">{{ trans('city.select_city') }}</option>';

                        cities.forEach(function(city) {
                            options += `<option value="${city.uuid}">${city.name}</option>`;
                        });

                        $('#city_id').html(options);

                        if (selectedCityId) {
                            selectedCityId = selectedCityId.trim();
                            // Use prop method for reliable selection
                            $('#city_id option[value="' + selectedCityId + '"]').prop('selected', true);
                        }
                        clearSelectValidation($('#city_id'));
                    },
                    error: function() {
                        $('#city_id').html('<option value="">{{ trans('city.select_city') }}</option>');
                    },
                });
            }

            const mobileNumberInput = document.getElementById('mobile_number');

            if (mobileNumberInput) {
                mobileNumberInput.addEventListener('input', function() {
                    this.value = String(this.value).replace(/\D/g, '').slice(0, 20);
                });
            }

            const dateOfBirthInput = document.getElementById('date_of_birth');

            if (dateOfBirthInput) {
                dateOfBirthInput.addEventListener('click', function() {
                    if (typeof dateOfBirthInput.showPicker !== 'function' || dateOfBirthInput.disabled) {
                        return;
                    }

                    try {
                        dateOfBirthInput.showPicker();
                    } catch (e) {
                        // Some browsers block programmatic showPicker(); native behavior still applies.
                    }
                });
            }

        });
    </script>
@endpush
