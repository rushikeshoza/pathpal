@php declare(strict_types=1); @endphp
{{-- resources/views/frontend/profile/partials/account-modals.blade.php --}}

<template id="profile-edit-tpl-email">
    <form action="{{ route('frontend.profile.update.email') }}"
          method="POST"
          class="profile-edit-form"
          data-field="email">
        @csrf
        <div class="profile-edit-modal__panel">
            <h2 class="profile-edit-modal__title">Email Address</h2>
            <p class="profile-edit-modal__hint">
                Edit the email address associated with your account.
                Check your email to verify your change, and update your account.
            </p>
            <div class="profile-edit-modal__body">
                <div class="profile-edit-modal__field">
                    <label class="profile-edit-modal__label" for="profile_email">Email Address</label>
                    <input type="email"
                           id="profile_email"
                           name="email"
                           value="{{ $user->email }}"
                           class="profile-edit-modal__input"
                           placeholder="Enter your email">
                </div>
                <button type="submit" class="btn btn--primary profile-edit-modal__save">Save</button>
            </div>
        </div>
    </form>
</template>

<template id="profile-edit-tpl-phone">
    <form action="{{ route('frontend.profile.update.phone') }}"
          method="POST"
          class="profile-edit-form"
          data-field="phone">
        @csrf
        <div class="profile-edit-modal__panel">
            <h2 class="profile-edit-modal__title">Phone</h2>
            <p class="profile-edit-modal__hint">
                Update your mobile number. This is optional but helpful for account recovery and notifications.
            </p>
            <div class="profile-edit-modal__body">
                <div class="profile-edit-modal__field profile-edit-modal__field--select">
                    <label class="profile-edit-modal__label" for="profile_mobile_country_code">Country Code</label>
                    <div class="select">
                        <select
                            data-placeholder="Code"
                            name="mobile_country_code"
                            id="profile_mobile_country_code"
                            class="kyc__form--country-code"
                        >
                            <option value="" selected disabled>Code</option>
                            @foreach($countries as $country)
                                @php
                                    $countryCode = strtolower(trim($country->code));
                                    $hasFlag = file_exists(resource_path('images/flags/' . $countryCode . '.png'));
                                    $selectedCode = $user->profile?->mobile_country_code ?? '';
                                @endphp
                                @if($hasFlag)
                                    <option value="{{ $country->phone_code }}"
                                            data-code="{{ trim($country->code) }}"
                                            data-flag="{{ asset('assets/images/flags/' . $countryCode . '.png') }}"
                                            {{ $selectedCode == $country->phone_code ? 'selected' : '' }}>
                                        {{ $country->phone_code }}
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="profile-edit-modal__field">
                    <label class="profile-edit-modal__label" for="profile_phone">Phone Number</label>
                    <input type="tel"
                           name="mobile_number"
                           id="profile_phone"
                           class="profile-edit-modal__input"
                           placeholder="Enter your phone number"
                           value="{{ $user->profile?->mobile_number }}">
                    <div class="mobile-error-container"></div>
                </div>

                <button type="submit" class="btn btn--primary profile-edit-modal__save">Save</button>
            </div>
        </div>
    </form>
</template>

<template id="profile-edit-tpl-password">
    <form action="{{ route('frontend.password.email') }}"
          method="POST"
          class="profile-edit-form"
          data-field="password">
        @csrf
        <div class="profile-edit-modal__panel">
            <h2 class="profile-edit-modal__title">Password</h2>
            <p class="profile-edit-modal__hint">
                To change your password, we will send a reset link to your email address:
                <strong>{{ $user->email }}</strong>
            </p>
            <div class="profile-edit-modal__body">
                <input type="hidden" name="email" value="{{ $user->email }}">
                <button type="submit" class="btn btn--primary profile-edit-modal__save">Send Reset Link</button>
            </div>
        </div>
    </form>
</template>
