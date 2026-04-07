@php declare(strict_types=1); @endphp
{{-- resources/views/frontend/profile/tabs/profile-tab.blade.php --}}

<div class="profile__tab-panel is-active" data-tab-panel="profile-tab">
    <div class="profile__section-title">Identity</div>
    <div class="profile__detail-list">
        {{-- Gender --}}
        <article class="profile__detail-row">
            <div class="profile__detail-main">
                <h3 class="profile__detail-label">Gender</h3>
                <p class="profile__detail-value" id="profile-gender-value">
                    {{ $profile->gender ?? 'Not Specified' }}
                </p>
            </div>
            <div class="profile__detail-visibility-wrap">
                <span class="profile__detail-visibility" id="profile-gender-visibility">
                    {{ ($profile->show_gender ?? true) ? 'Visible' : 'Hidden' }}
                </span>
                <label class="toggle">
                    <input type="checkbox"
                           class="visibility-toggle"
                           data-field="gender"
                           {{ ($profile->show_gender ?? true) ? 'checked' : '' }}>
                    <span class="toggle-slider"></span>
                </label>
            </div>
            <button type="button" class="profile__info-edit" data-profile-edit="gender">Edit</button>
        </article>

        {{-- Sexuality --}}
        <article class="profile__detail-row">
            <div class="profile__detail-main">
                <h3 class="profile__detail-label">Sexuality</h3>
                <p class="profile__detail-value" id="profile-sexuality-value">
                    {{ $profile->sexuality ?? 'Not Specified' }}
                </p>
            </div>
            <div class="profile__detail-visibility-wrap">
                <span class="profile__detail-visibility" id="profile-sexuality-visibility">
                    {{ ($profile->show_sexuality ?? true) ? 'Visible' : 'Hidden' }}
                </span>
                <label class="toggle">
                    <input type="checkbox"
                           class="visibility-toggle"
                           data-field="sexuality"
                           {{ ($profile->show_sexuality ?? true) ? 'checked' : '' }}>
                    <span class="toggle-slider"></span>
                </label>
            </div>
            <button type="button" class="profile__info-edit" data-profile-edit="sexuality">Edit</button>
        </article>
    </div>

    <div class="profile__section-title">About me</div>
    <div class="profile__detail-list">
        {{-- Profile Name --}}
        <article class="profile__detail-row">
            <div class="profile__detail-main">
                <h3 class="profile__detail-label">Profile name</h3>
                <p class="profile__detail-value" id="profile-profile_name-value">
                    {{ $user->first_name }} {{ $user->last_name }}
                </p>
            </div>
            <button type="button" class="profile__info-edit" data-profile-edit="profile-name">Edit</button>
        </article>

        {{-- Type of Grief --}}
        <article class="profile__detail-row">
            <div class="profile__detail-main">
                <h3 class="profile__detail-label">Type of grief</h3>
                <p class="profile__detail-value" id="profile-grief-value">
                    @if(!empty($profile->grief))
                        {{ is_array($profile->grief) ? implode(', ', $profile->grief) : $profile->grief }}
                    @else
                        Not Specified
                    @endif
                </p>
            </div>
            <div class="profile__detail-visibility-wrap">
                <span class="profile__detail-visibility" id="profile-grief-visibility">
                    {{ ($profile->show_grief ?? true) ? 'Visible' : 'Hidden' }}
                </span>
                <label class="toggle">
                    <input type="checkbox"
                           class="visibility-toggle"
                           data-field="grief"
                           {{ ($profile->show_grief ?? true) ? 'checked' : '' }}>
                    <span class="toggle-slider"></span>
                </label>
            </div>
            <button type="button" class="profile__info-edit" data-profile-edit="grief-type">Edit</button>
        </article>

        {{-- Age --}}
        <article class="profile__detail-row">
            <div class="profile__detail-main">
                <h3 class="profile__detail-label">Age</h3>
                <p class="profile__detail-value" id="profile-age-value">
                    {{ isset($profile->date_of_birth) ?
                    \Carbon\Carbon::parse($profile->date_of_birth)->age
                    : 'Not Specified' }}
                </p>
            </div>
            <div class="profile__detail-visibility-wrap">
                <span class="profile__detail-visibility" id="profile-age-visibility">
                    {{ ($profile->show_age ?? true) ? 'Visible' : 'Hidden' }}
                </span>
                <label class="toggle">
                    <input type="checkbox"
                           class="visibility-toggle"
                           data-field="age"
                           {{ ($profile->show_age ?? true) ? 'checked' : '' }}>
                    <span class="toggle-slider"></span>
                </label>
            </div>
            <button type="button" class="profile__info-edit" data-profile-edit="age">Edit</button>
        </article>

        {{-- Location --}}
        <article class="profile__detail-row">
            <div class="profile__detail-main">
                <h3 class="profile__detail-label">Location</h3>
                <p class="profile__detail-value" id="profile-location-value">
                    {{ $profile->city?->name ?? 'Not Specified' }}
                </p>
            </div>
            <div class="profile__detail-visibility-wrap">
                <span class="profile__detail-visibility" id="profile-location-visibility">
                    {{ ($profile->show_location ?? true) ? 'Visible' : 'Hidden' }}
                </span>
                <label class="toggle">
                    <input type="checkbox"
                           class="visibility-toggle"
                           data-field="location"
                           {{ ($profile->show_location ?? true) ? 'checked' : '' }}>
                    <span class="toggle-slider"></span>
                </label>
            </div>
            <button type="button" class="profile__info-edit" data-profile-edit="location">Edit</button>
        </article>

        {{-- Ethnicity --}}
        <article class="profile__detail-row">
            <div class="profile__detail-main">
                <h3 class="profile__detail-label">Ethnicity</h3>
                <p class="profile__detail-value" id="profile-ethnicity-value">
                    {{ $profile->ethnicity ?? 'Not Specified' }}
                </p>
            </div>
            <div class="profile__detail-visibility-wrap">
                <span class="profile__detail-visibility" id="profile-ethnicity-visibility">
                    {{ ($profile->show_ethnicity ?? true) ? 'Visible' : 'Hidden' }}
                </span>
                <label class="toggle">
                    <input type="checkbox"
                           class="visibility-toggle"
                           data-field="ethnicity"
                           {{ ($profile->show_ethnicity ?? true) ? 'checked' : '' }}>
                    <span class="toggle-slider"></span>
                </label>
            </div>
            <button type="button" class="profile__info-edit" data-profile-edit="ethnicity">Edit</button>
        </article>

        {{-- Hair Color --}}
        <article class="profile__detail-row">
            <div class="profile__detail-main">
                <h3 class="profile__detail-label">Hair Color</h3>
                <p class="profile__detail-value" id="profile-hair_color-value">
                    {{ $profile->hair_color ?? 'Not Specified' }}
                </p>
            </div>
            <div class="profile__detail-visibility-wrap">
                <span class="profile__detail-visibility" id="profile-hair_color-visibility">
                    {{ ($profile->show_hair_color ?? true) ? 'Visible' : 'Hidden' }}
                </span>
                <label class="toggle">
                    <input type="checkbox"
                           class="visibility-toggle"
                           data-field="hair_color"
                           {{ ($profile->show_hair_color ?? true) ? 'checked' : '' }}>
                    <span class="toggle-slider"></span>
                </label>
            </div>
            <button type="button" class="profile__info-edit" data-profile-edit="hair-color">Edit</button>
        </article>

        {{-- Eye Color --}}
        <article class="profile__detail-row">
            <div class="profile__detail-main">
                <h3 class="profile__detail-label">Eye Color</h3>
                <p class="profile__detail-value" id="profile-eye_color-value">
                    {{ $profile->eye_color ?? 'Not Specified' }}
                </p>
            </div>
            <div class="profile__detail-visibility-wrap">
                <span class="profile__detail-visibility" id="profile-eye_color-visibility">
                    {{ ($profile->show_eye_color ?? true) ? 'Visible' : 'Hidden' }}
                </span>
                <label class="toggle">
                    <input type="checkbox"
                           class="visibility-toggle"
                           data-field="eye_color"
                           {{ ($profile->show_eye_color ?? true) ? 'checked' : '' }}>
                    <span class="toggle-slider"></span>
                </label>
            </div>
            <button type="button" class="profile__info-edit" data-profile-edit="eye-color">Edit</button>
        </article>

        {{-- Children --}}
        <article class="profile__detail-row">
            <div class="profile__detail-main">
                <h3 class="profile__detail-label">Children</h3>
                <p class="profile__detail-value" id="profile-children-value">
                    @if(isset($profile->children))
                        {{ $profile->children ? 'Yes' : 'None' }}
                    @else
                        Not Specified
                    @endif
                </p>
            </div>
            <div class="profile__detail-visibility-wrap">
                <span class="profile__detail-visibility" id="profile-children-visibility">
                    {{ ($profile->show_children ?? true) ? 'Visible' : 'Hidden' }}
                </span>
                <label class="toggle">
                    <input type="checkbox"
                           class="visibility-toggle"
                           data-field="children"
                           {{ ($profile->show_children ?? true) ? 'checked' : '' }}>
                    <span class="toggle-slider"></span>
                </label>
            </div>
            <button type="button" class="profile__info-edit" data-profile-edit="children">Edit</button>
        </article>

        {{-- Pets --}}
        <article class="profile__detail-row">
            <div class="profile__detail-main">
                <h3 class="profile__detail-label">Pets</h3>
                <p class="profile__detail-value" id="profile-pets-value">
                    @if(isset($profile->pets))
                        {{ $profile->pets ? 'Yes' : 'None' }}
                    @else
                        Not Specified
                    @endif
                </p>
            </div>
            <div class="profile__detail-visibility-wrap">
                <span class="profile__detail-visibility" id="profile-pets-visibility">
                    {{ ($profile->show_pets ?? true) ? 'Visible' : 'Hidden' }}
                </span>
                <label class="toggle">
                    <input type="checkbox"
                           class="visibility-toggle"
                           data-field="pets"
                           {{ ($profile->show_pets ?? true) ? 'checked' : '' }}>
                    <span class="toggle-slider"></span>
                </label>
            </div>
            <button type="button" class="profile__info-edit" data-profile-edit="pets">Edit</button>
        </article>

        {{-- Religion --}}
        <article class="profile__detail-row">
            <div class="profile__detail-main">
                <h3 class="profile__detail-label">Religious beliefs</h3>
                <p class="profile__detail-value" id="profile-religion-value">
                    {{ $profile->religion ?? 'Not Specified' }}
                </p>
            </div>
            <div class="profile__detail-visibility-wrap">
                <span class="profile__detail-visibility" id="profile-religion-visibility">
                    {{ ($profile->show_religion ?? true) ? 'Visible' : 'Hidden' }}
                </span>
                <label class="toggle">
                    <input type="checkbox"
                           class="visibility-toggle"
                           data-field="religion"
                           {{ ($profile->show_religion ?? true) ? 'checked' : '' }}>
                    <span class="toggle-slider"></span>
                </label>
            </div>
            <button type="button" class="profile__info-edit" data-profile-edit="religious">Edit</button>
        </article>

        {{-- Occupation --}}
        <article class="profile__detail-row">
            <div class="profile__detail-main">
                <h3 class="profile__detail-label">Work</h3>
                <p class="profile__detail-value" id="profile-occupation-value">
                    {{ $profile->occupation ?? 'Not Specified' }}
                </p>
            </div>
            <div class="profile__detail-visibility-wrap">
                <span class="profile__detail-visibility" id="profile-occupation-visibility">
                    {{ ($profile->show_occupation ?? true) ? 'Visible' : 'Hidden' }}
                </span>
                <label class="toggle">
                    <input type="checkbox"
                           class="visibility-toggle"
                           data-field="occupation"
                           {{ ($profile->show_occupation ?? true) ? 'checked' : '' }}>
                    <span class="toggle-slider"></span>
                </label>
            </div>
            <button type="button" class="profile__info-edit" data-profile-edit="work">Edit</button>
        </article>

        {{-- Education --}}
        <article class="profile__detail-row">
            <div class="profile__detail-main">
                <h3 class="profile__detail-label">Education level</h3>
                <p class="profile__detail-value" id="profile-education_level-value">
                    {{ $profile->education_level ?? 'Not Specified' }}
                </p>
            </div>
            <div class="profile__detail-visibility-wrap">
                <span class="profile__detail-visibility" id="profile-education_level-visibility">
                    {{ ($profile->show_education_level ?? true) ? 'Visible' : 'Hidden' }}
                </span>
                <label class="toggle">
                    <input type="checkbox"
                           class="visibility-toggle"
                           data-field="education_level"
                           {{ ($profile->show_education_level ?? true) ? 'checked' : '' }}>
                    <span class="toggle-slider"></span>
                </label>
            </div>
            <button type="button" class="profile__info-edit" data-profile-edit="education">Edit</button>
        </article>

        {{-- Languages --}}
        <article class="profile__detail-row">
            <div class="profile__detail-main">
                <h3 class="profile__detail-label">Languages spoken</h3>
                <p class="profile__detail-value" id="profile-spoken_languages-value">
                    @if(!empty($profile->spoken_languages))
                        @php
                            $langs = $profile->spoken_languages;
                            if (isset($langs[0]) && is_string($langs[0]) && str_starts_with($langs[0], '[')) {
                                $langs = json_decode($langs[0], true) ?: $langs;
                            }
                        @endphp
                        {{ implode(', ', $langs) }}
                    @else
                        Not Specified
                    @endif
                </p>
            </div>
            <div class="profile__detail-visibility-wrap">
                <span class="profile__detail-visibility" id="profile-spoken_languages-visibility">
                    {{ ($profile->show_spoken_languages ?? true) ? 'Visible' : 'Hidden' }}
                </span>
                <label class="toggle">
                    <input type="checkbox"
                           class="visibility-toggle"
                           data-field="spoken_languages"
                           {{ ($profile->show_spoken_languages ?? true) ? 'checked' : '' }}>
                    <span class="toggle-slider"></span>
                </label>
            </div>
            <button type="button" class="profile__info-edit" data-profile-edit="languages">Edit</button>
        </article>
    </div>
</div>
