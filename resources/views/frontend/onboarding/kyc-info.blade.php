@extends('frontend.layouts.main', ['noSidebar' => true, 'customLayout' => true])

@push('styles')
    @vite(['resources/scss/frontend/pages/kyc-info.scss'])
@endpush

@section('title', 'KYC Info')

@section('content')
<div class="kyc">
    @include('frontend.onboarding.partials.sidebar')

    <main class="kyc__form">
        <div class="kyc__logo">
            <a href="{{ route('frontend.home') }}" class="kyc__logo-link">
                <picture>
                    <source srcset="{{ asset('assets/images/logo-dark.svg') }}" type="image/svg">
                    <img src="{{ asset('assets/images/logo-dark.svg') }}" alt="Pathpal" width="120" height="29">
                </picture>
            </a>
        </div>
        <div class="kyc__container">
            <p class="kyc__form--status">Email confirmed.</p>
            <h1 class="kyc__form--title">
                Only a few steps left to activate your account 🚀
            </h1>
            <form id="kycForm" action="{{ route('frontend.kyc.store') }}" method="POST" class="kyc__form--fields">
                @csrf
                <div class="field">
                    <label for="country_id">Where do you live?</label>
                    <div class="select">
                        <select data-placeholder="Country"
                            name="country_id" id="country_id"
                            class="form-control @error('country_id') is-invalid @enderror">
                            <option value="">Select Country</option>
                            @foreach($countries as $country)
                                @php
                                    $countryCode = strtolower(trim($country->code));
                                    $hasFlag = file_exists(resource_path('images/flags/' . $countryCode . '.png'));
                                @endphp
                                @if($hasFlag)
                                    <option
                                        value="{{ $country->id }}"
                                        data-flag="{{ asset('assets/images/flags/' . $countryCode . '.png') }}"
                                        data-phone-code="{{ $country->phone_code }}"
                                        data-code="{{ trim($country->code) }}"
                                        {{ old('country_id') == $country->id ? 'selected' : '' }}
                                    >
                                        {{ $country->name }}
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                    @error('country_id')
                        <span class="invalid-feedback d-block">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="address">Address</label>
                    <input
                        type="text"
                        name="address"
                        id="address"
                        placeholder="Address"
                        value="{{ old('address') }}"
                        class="@error('address') is-invalid @enderror"
                    >
                    @error('address')
                        <span class="invalid-feedback d-block">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <div class="select">
                        <select name="state_id" id="state_id"
                            data-placeholder="State/Province"
                            class="kyc__form--input form__input--select @error('state_id') is-invalid @enderror"
                            data-selected="{{ old('state_id') }}">
                            <option value="">State/Province</option>
                        </select>
                    </div>
                    @error('state_id')
                        <span class="invalid-feedback d-block">{{ $message }}</span>
                    @enderror
                </div>

                <div class="kyc__form--row">
                    <div class="field field__inner">
                        <div class="field__inner-item">
                            <input type="hidden" name="city_id" id="city_id" value="{{ old('city_id') }}">
                            <div class="select mt-2" id="city_select_wrapper">
                                <select
                                    data-placeholder="City"
                                    id="city_select"
                                    class="form-control @error('city_id') is-invalid @enderror"
                                    data-selected="{{ old('city_id') }}">
                                    <option value="">Select City</option>
                                </select>
                            </div>
                            @error('city_id')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="field__inner-item">
                            <input
                                type="text"
                                name="postal_code"
                                id="postal_code"
                                placeholder="ZIP/Postal"
                                value="{{ old('postal_code') }}"
                                class="@error('postal_code') is-invalid @enderror"
                            >
                            @error('postal_code')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="field field__phone">
                    <label for="mobile_number">Mobile number</label>
                    <small class="kyc__form--hint">
                        Message and data rates may apply
                    </small>
                    <div class="kyc__form--phone">
                        <div class="select">
                            <select data-placeholder="Code"
                                    name="mobile_country_code"
                                    id="mobile_country_code"
                                    class="kyc__form--country-code @error('mobile_country_code') is-invalid @enderror">
                                <option value="" selected disabled>Code</option>
                                @foreach($countries as $country)
                                    @php
                                        $countryCode = strtolower(trim($country->code));
                                        $hasFlag = file_exists(resource_path('images/flags/' . $countryCode . '.png'));
                                    @endphp
                                    @if($hasFlag)
                                        <option value="{{ $country->phone_code }}"
                                            data-code="{{ trim($country->code) }}"
                                            data-flag="{{ asset('assets/images/flags/' . $countryCode . '.png') }}"
                                            {{ old('mobile_country_code') == $country->phone_code ? 'selected' : '' }}>
                                            {{ $country->phone_code }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <input
                            class="kyc__form--input form__input--phone @error('mobile_number') is-invalid @enderror"
                            type="tel"
                            name="mobile_number"
                            id="mobile_number"
                            placeholder="(000) 000 - 0000"
                            value="{{ old('mobile_number') }}"
                        >
                    </div>
                    <div class="mobile-error-container">
                        @error('mobile_country_code')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                        @error('mobile_number')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="field field__date">
                    <label for="date_of_birth">Date of birth</label>
                    <input
                    type="text"
                    name="date_of_birth"
                    id="date_of_birth"
                    placeholder="DD/MM/YYYY"
                    value="{{ old('date_of_birth') }}"
                    class="@error('date_of_birth') is-invalid @enderror">
                    @error('date_of_birth')
                        <span class="invalid-feedback d-block">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn btn--secondary btn--full">Continue</button>
            </form>
        </div>
    </main>
</div>
@endsection
