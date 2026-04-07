@extends('frontend.layouts.main', ['noSidebar' => true, 'customLayout' => true])

@push('styles')
    @vite(['resources/scss/frontend/pages/kyc-info.scss'])
    @vite(['resources/scss/frontend/pages/connection-profile.scss'])
@endpush

@section('title', 'Getting to Know You')

@section('content')
<div class="kyc kyc--connection-profile">
    @include('frontend.onboarding.partials.sidebar')

    <main class="kyc__form">
        @include('frontend.onboarding.partials.logo')

        <div class="connection-profile">
            <div class="connection-profile__container">
                @include('frontend.onboarding.partials.header', ['currentStep' => 1])

                <h1 class="connection-profile__title">Let's get to know you a little better 😁</h1>
                <p class="connection-profile__description">Set up your profile and let us help you find your people.</p>

                <form action="{{ route('frontend.onboarding.step1.store') }}" method="POST" id="onboardingForm">
                    @csrf

                    {{-- Identity --}}
                    <div class="connection-profile__section">
                        <label class="connection-profile__label" for="genderInput">How do you identify?</label>
                        <input type="hidden"
                               name="gender"
                               id="genderInput"
                               value="{{ old('gender', $profile->gender ?? '') }}"
                               required>
                        <div class="connection-profile__options select-single" data-input="#genderInput">
                            @foreach(['Man', 'Woman', 'Trans man', 'Trans woman', 'Non-binary'] as $option)
                                <button type="button"
                                        class="btn btn--connection {{
                                            old('gender', $profile->gender ?? '') == $option ? 'active' : ''
                                        }}"
                                        data-value="{{ $option }}">
                                    {{ $option }}
                                </button>
                            @endforeach
                        </div>
                        @error('gender') <span class="text-danger">{{ $message }}</span> @enderror

                        <div class="connection-profile__section--toggle">
                            <span class="connection-profile__label">Show gender on my profile</span>
                            <label class="toggle" for="show_gender_checkbox">
                                <input type="hidden" name="show_gender" value="0">
                                <input type="checkbox"
                                       name="show_gender"
                                       id="show_gender_checkbox"
                                       value="1"
                                       {{ old('show_gender', $profile->show_gender ?? true) ? 'checked' : '' }}>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                    </div>

                    {{-- Ethnicity --}}
                    <div class="connection-profile__section" style="display:none;">
                        <label class="connection-profile__label" for="ethnicityInput">What’s your ethnicity?</label>
                        <input type="hidden"
                               name="ethnicity"
                               id="ethnicityInput"
                               value="{{ old('ethnicity', $profile->ethnicity ?? '') }}">
                        <div class="connection-profile__options select-single" data-input="#ethnicityInput">
                            @php
                                $ethnicities = [
                                    'Asian', 'Black/African Descent', 'Hispanic', 'Middle Eastern',
                                    'LatinX', 'Caucasian', 'Indian', 'Indigenous', 'Other/Prefer not to say'
                                ];
                            @endphp
                            @foreach($ethnicities as $option)
                                <button type="button"
                                        class="btn btn--connection {{
                                            old('ethnicity', $profile->ethnicity ?? '') == $option ? 'active' : ''
                                        }}"
                                        data-value="{{ $option }}">
                                    {{ $option }}
                                </button>
                            @endforeach
                        </div>
                        @error('ethnicity') <span class="text-danger">{{ $message }}</span> @enderror

                        <div class="connection-profile__section--toggle">
                            <span class="connection-profile__label">Show ethnicity on my profile</span>
                            <label class="toggle" for="show_ethnicity_checkbox">
                                <input type="hidden" name="show_ethnicity" value="0">
                                <input type="checkbox"
                                       name="show_ethnicity"
                                       id="show_ethnicity_checkbox"
                                       value="1"
                                       {{ old('show_ethnicity', $profile->show_ethnicity ?? true) ? 'checked' : '' }}>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                    </div>

                    {{-- Hair Color --}}
                    <div class="connection-profile__section" style="display:none;">
                        <label class="connection-profile__label" for="hairColorInput">My hair color</label>
                        <input type="hidden"
                               name="hair_color"
                               id="hairColorInput"
                               value="{{ old('hair_color', $profile->hair_color ?? '') }}">
                        <div class="connection-profile__options select-single" data-input="#hairColorInput">
                            @php
                                $hairColors = ['Black', 'Blonde', 'Brown', 'Red', 'Grey', 'Bald', 'Mixed color'];
                            @endphp
                            @foreach($hairColors as $option)
                                <button type="button"
                                        class="btn btn--connection {{
                                            old('hair_color', $profile->hair_color ?? '') == $option ? 'active' : ''
                                        }}"
                                        data-value="{{ $option }}">
                                    {{ $option }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    {{-- Eye Color --}}
                    <div class="connection-profile__section" style="display:none;">
                        <label class="connection-profile__label" for="eyeColorInput">My eye color</label>
                        <input type="hidden"
                               name="eye_color"
                               id="eyeColorInput"
                               value="{{ old('eye_color', $profile->eye_color ?? '') }}">
                        <div class="connection-profile__options select-single" data-input="#eyeColorInput">
                            @foreach(['Blue', 'Green', 'Brown', 'Hazel', 'Grey', 'Other'] as $option)
                                <button type="button"
                                        class="btn btn--connection {{
                                            old('eye_color', $profile->eye_color ?? '') == $option ? 'active' : ''
                                        }}"
                                        data-value="{{ $option }}">
                                    {{ $option }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    {{-- Religion --}}
                    <div class="connection-profile__section" style="display:none;">
                        <label class="connection-profile__label" for="religionInput">Religion</label>
                        <input type="hidden"
                               name="religion"
                               id="religionInput"
                               value="{{ old('religion', $profile->religion ?? '') }}">
                        <div class="connection-profile__options select-single" data-input="#religionInput">
                            @php
                                $religions = [
                                    'Non-religious', 'Anglican', 'Baptist', 'Buddhist', 'Catholic',
                                    'Christian', 'Hindus', 'Jewish', 'Muslim', 'Protestant', 'Other'
                                ];
                            @endphp
                            @foreach($religions as $option)
                                <button type="button"
                                        class="btn btn--connection {{
                                            old('religion', $profile->religion ?? '') == $option ? 'active' : ''
                                        }}"
                                        data-value="{{ $option }}">
                                    {{ $option }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    {{-- Spoken Languages --}}
                    <div class="connection-profile__section" style="display:none;">
                        <label class="connection-profile__label" for="languagesSelect">Spoken Languages</label>
                        <div id="languagesInputs">
                            @php
                                $oldLangs = old('spoken_languages', $profile->lifestyle['spoken_languages'] ?? []);
                            @endphp
                            @foreach($oldLangs as $lang)
                                <input type="hidden" name="spoken_languages[]" value="{{ $lang }}">
                            @endforeach
                        </div>
                        <div class="connection-profile__options select-multi" id="languagesSelect"
                            data-container="#languagesInputs">
                            @php
                                $languages = [
                                    'None', 'English', 'Spanish', 'French', 'Portuguese', 'German',
                                    'Italian', 'Arabic', 'Hindi', 'Mandarin', 'Dutch', 'Japanese',
                                    'Russian', 'Hebrew', 'Farsi', 'Urdu', 'Swedish', 'Other'
                                ];
                            @endphp
                            @foreach($languages as $option)
                                <button type="button"
                                        class="btn btn--connection {{ in_array($option, $oldLangs) ? 'active' : '' }}"
                                        data-value="{{ $option }}">
                                    {{ $option }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    {{-- Occupation --}}
                    <div class="connection-profile__section field" style="display:none;">
                        <label class="connection-profile__label" for="occupationArea">Occupation</label>
                        <textarea name="occupation"
                                  id="occupationArea"
                                  class="connection-profile__textarea"
                                  maxlength="20"
                                  placeholder="Add Occupation"
                        >{{ old('occupation', $profile->occupation ?? '') }}</textarea>
                        @error('occupation') <span class="text-danger">{{ $message }}</span> @enderror
                        <span class="connection-profile__counter">
                            <span class="connection-profile__counter-value">0</span>/20
                            (Remaining: <span class="remaining-value">20</span>)
                        </span>
                    </div>

                    {{-- Education --}}
                    <div class="connection-profile__section" style="display:none;">
                        <label class="connection-profile__label" for="educationInput">Education</label>
                        <input type="hidden"
                               name="education_level"
                               id="educationInput"
                               value="{{ old('education_level', $profile->education_level ?? '') }}">
                        <div class="connection-profile__options select-single" data-input="#educationInput">
                            @php
                                $eduLevels = [
                                    'High school', 'College', 'University', "Associate's degree",
                                    "Bachelor's degree", "Master's degree", 'Other'
                                ];
                            @endphp
                            @foreach($eduLevels as $option)
                                @php
                                    $eduActive = old('education_level', $profile->education_level ?? '') == $option
                                        ? 'active'
                                        : '';
                                @endphp
                                <button
                                    type="button"
                                    class="btn btn--connection {{ $eduActive }}"
                                    data-value="{{ $option }}"
                                >
                                    {{ $option }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    {{-- Kids --}}
                    <div class="connection-profile__section" style="display:none;">
                        <label class="connection-profile__label" for="childrenInput">Do you have children?</label>
                        @php
                            $defaultKids = isset($profile->children) ? ($profile->children ? '1' : '0') : '';
                            $oldKids = old('children', $defaultKids);
                        @endphp
                        <input type="hidden" name="children" id="kidsInput" value="{{ $oldKids }}">
                        <div class="connection-profile__options select-single" data-input="#kidsInput">
                            <button type="button"
                                    class="btn btn--connection {{ $oldKids == '0' ? 'active' : '' }}"
                                    data-value="0">No</button>
                            <button type="button"
                                    class="btn btn--connection {{ $oldKids == '1' ? 'active' : '' }}"
                                    data-value="1">Yes</button>
                        </div>
                        @error('children') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    {{-- Pets --}}
                    <div class="connection-profile__section" style="display:none;">
                        <label class="connection-profile__label" for="petsInput">Do you have pets?</label>
                        @php
                            $oldPets = old('pets', isset($profile->pets) ? ($profile->pets ? '1' : '0') : '');
                        @endphp
                        <input type="hidden" name="pets" id="petsInput" value="{{ $oldPets }}">
                        <div class="connection-profile__options select-single" data-input="#petsInput">
                            <button type="button"
                                    data-value="0"
                                    class="btn btn--connection {{ $oldPets == '0' ? 'active' : '' }}">
                                No
                            </button>
                            <button type="button"
                                    data-value="1"
                                    class="btn btn--connection {{ $oldPets == '1' ? 'active' : '' }}">
                                Yes
                            </button>
                        </div>
                        @error('pets') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <div class="connection-profile__footer">
                        <a href="{{ route('frontend.path.selection') }}"
                            class="btn btn--primary btn--light btn--icon">
                            <i class="icon-back-arrow"></i> Go back
                        </a>
                        <button type="submit" id="continue" class="btn btn--primary btn--icon">
                            Continue<i class="icon-forward-arrow"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>
@endsection
