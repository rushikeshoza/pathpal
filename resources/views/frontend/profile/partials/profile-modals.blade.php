@php declare(strict_types=1); @endphp
{{-- resources/views/frontend/profile/partials/profile/modals.blade.php --}}
<div
    class="profile-edit-modal"
    id="profileEditModal"
    aria-hidden="true"
    aria-modal="true"
    role="dialog"
    aria-label="Edit profile"
>
    <div class="profile-edit-modal__backdrop"></div>
    <div class="profile-edit-modal__dialog">
        <button type="button"
                class="btn btn--back"
                id="profileEditModalBack"
                data-modal-close="profile-edit">
            <i class="icon-return-back-arrow"></i>
            Back
        </button>

        <div class="profile-edit-modal__slot" id="profileEditModalSlot">
            {{-- Content will be injected here via JS --}}
        </div>
    </div>
</div>

{{-- Templates --}}
<template id="profile-edit-tpl-gender">
    <form method="POST" action="/profile/update-field" class="profile-edit-form" data-field="gender">
        @csrf
        <div class="profile-edit-modal__panel">
            <h2 class="profile-edit-modal__title">Gender</h2>
            <div class="profile-edit-modal__body">
                <div class="profile-edit-modal__field profile-edit-modal__field--select">
                    <label id="profile-edit-gender-selectLabel" for="profile-edit-gender-selectTrigger">
                        Select your gender
                    </label>
                    <div class="custom-select" data-custom-select>
                        <button type="button"
                                class="custom-select__trigger"
                                id="profile-edit-gender-selectTrigger"
                                aria-haspopup="listbox"
                                aria-expanded="false"
                                aria-labelledby="profile-edit-gender-selectLabel">
                            <span class="custom-select__value">{{ $profile->gender ?? 'Select Gender' }}</span>
                            <span class="custom-select__chevron" aria-hidden="true">
                                <i class="icon-down-arrow"></i>
                            </span>
                        </button>
                        <ul class="custom-select__list" role="listbox" hidden>
                            @if($genders = $options['genders'] ?? [])
                                @foreach($genders as $option)
                                    @php $isSelected = ($profile->gender ?? '') == $option; @endphp
                                    <li role="option"
                                        class="custom-select__option {{ $isSelected ? 'custom-select' .
                                        '__option--selected' : '' }}"
                                        data-value="{{ $option }}"
                                        aria-selected="{{ $isSelected ? 'true' : 'false' }}">
                                        {{ $option }}
                                        <span class="custom-select__check" aria-hidden="true">
                                            <i class="icon-check-mark"></i>
                                        </span>
                                    </li>
                                @endforeach
                            @endif
                        </ul>
                        <input type="hidden"
                               class="custom-select__native"
                               name="value"
                               value="{{ $profile->gender ?? '' }}" />
                    </div>
                </div>
                <div class="profile-edit-modal__visibility">
                    <span class="profile-edit-modal__visibility-text">
                        Show gender on my profile
                    </span>
                    <label class="toggle">
                        <input type="checkbox"
                               name="show_gender"
                               {{ ($profile->show_gender ?? true) ? 'checked' : '' }} />
                        <span class="toggle-slider"></span>
                    </label>
                </div>
                <button type="submit" class="btn btn--primary profile-edit-modal__save">Save</button>
            </div>
        </div>
    </form>
</template>
<template id="profile-edit-tpl-sexuality">
    <form method="POST" action="/profile/update-field" class="profile-edit-form" data-field="sexuality">
        @csrf
        <div class="profile-edit-modal__panel">
            <h2 class="profile-edit-modal__title">Sexuality</h2>
            <div class="profile-edit-modal__body">
                <div class="profile-edit-modal__field profile-edit-modal__field--select">
                    <label id="profile-edit-sexuality-selectLabel"
                           for="profile-edit-sexuality-selectTrigger">
                        Select your sexuality
                    </label>
                    <div class="custom-select" data-custom-select>
                        <button type="button"
                                class="custom-select__trigger"
                                id="profile-edit-sexuality-selectTrigger"
                                aria-haspopup="listbox"
                                aria-expanded="false"
                                aria-labelledby="profile-edit-sexuality-selectLabel">
                            <span class="custom-select__value">
                                {{ $profile->sexuality ?? 'Select Sexuality' }}
                            </span>
                            <span class="custom-select__chevron" aria-hidden="true">
                                <i class="icon-down-arrow"></i>
                            </span>
                        </button>
                        <ul class="custom-select__list" role="listbox" hidden>
                            @php
                                $sexOptions = ['Male', 'Gay', 'Lesbian', 'Bisexual',
                                              'Pansexual', 'Asexual', 'Queer', 'Other'];
                            @endphp
                            @if($sexValues = $sexOptions ?? [])
                                @foreach($sexValues as $option)
                                    @php $isSelected = ($profile->sexuality ?? '') == $option; @endphp
                                    <li role="option"
                                        class="custom-select__option {{ $isSelected ? 'custom-select' .
                                        '__option--selected' : '' }}"
                                        data-value="{{ $option }}"
                                        aria-selected="{{ $isSelected ? 'true' : 'false' }}">
                                        {{ $option }}
                                        <span class="custom-select__check" aria-hidden="true">
                                            <i class="icon-check-mark"></i>
                                        </span>
                                    </li>
                                @endforeach
                            @endif
                        </ul>
                        <input type="hidden"
                               class="custom-select__native"
                               name="value"
                               value="{{ $profile->sexuality ?? '' }}" />
                    </div>
                </div>
                <div class="profile-edit-modal__visibility">
                    <span class="profile-edit-modal__visibility-text">
                        Show sexuality on my profile
                    </span>
                    <label class="toggle">
                        <input type="checkbox"
                               name="show_sexuality"
                               {{ ($profile->show_sexuality ?? true) ? 'checked' : '' }} />
                        <span class="toggle-slider"></span>
                    </label>
                </div>
                <button type="submit" class="btn btn--primary profile-edit-modal__save">Save</button>
            </div>
        </div>
    </form>
</template>
<template id="profile-edit-tpl-profile-name">
    <form method="POST" action="/profile/update-field" class="profile-edit-form" data-field="profile_name">
        @csrf
        <div class="profile-edit-modal__panel">
            <h2 class="profile-edit-modal__title">Profile name</h2>
            <div class="profile-edit-modal__body">
                <div class="profile-edit-modal__field field">
                    <label class="profile-edit-modal__label">Name</label>
                    <div class="field__inner">
                        <input type="text"
                               class="profile-edit-modal__input"
                               name="first_name"
                               placeholder="First name"
                               value="{{ $user->first_name ?? '' }}"
                               autocomplete="off" />
                        <input type="text"
                               class="profile-edit-modal__input"
                               name="last_name"
                               placeholder="Last name"
                               value="{{ $user->last_name ?? '' }}"
                               autocomplete="off" />
                    </div>
                </div>
                <button type="submit" class="btn btn--primary profile-edit-modal__save">Save</button>
            </div>
        </div>
    </form>
</template>
<template id="profile-edit-tpl-grief-type">
    <form method="POST" action="/profile/update-field" class="profile-edit-form" data-field="grief">
        @csrf
        <div class="profile-edit-modal__panel">
            <h2 class="profile-edit-modal__title">Type of grief</h2>
            <div class="profile-edit-modal__body">
                <div class="profile-edit-modal__field profile-edit-modal__field--select">
                    <label id="profile-edit-grief-type-selectLabel" for="profile-edit-grief-type-selectTrigger">
                        Select the type of grief you've experienced
                    </label>
                    <div class="custom-select" data-custom-select>
                        <button type="button"
                                class="custom-select__trigger"
                                id="profile-edit-grief-type-selectTrigger"
                                aria-haspopup="listbox"
                                aria-expanded="false"
                                aria-labelledby="profile-edit-grief-type-selectLabel">
                            <span class="custom-select__value">
                                @if(!empty($profile->grief))
                                    @php
                                        $displayGrief = is_array($profile->grief)
                                            ? ($profile->grief[0] ?? 'Select Types')
                                            : $profile->grief;
                                    @endphp
                                    {{ $displayGrief }}
                                @else
                                    Select Types
                                @endif
                            </span>
                            <span class="custom-select__chevron" aria-hidden="true">
                                <i class="icon-down-arrow"></i>
                            </span>
                        </button>
                        <ul class="custom-select__list" role="listbox" hidden>
                            @if($griefTypes = $options['grief_types'] ?? [])
                                @foreach($griefTypes as $option)
                                    @php
                                        $currentGrief = is_array($profile->grief ?? null)
                                            ? ($profile->grief[0] ?? '')
                                            : ($profile->grief ?? '');
                                        $isSelected = $currentGrief === $option;
                                    @endphp
                                    <li role="option"
                                        class="custom-select__option {{ $isSelected ? 'custom-select' .
                                        '__option--selected' : '' }}"
                                        data-value="{{ $option }}"
                                        aria-selected="{{ $isSelected ? 'true' : 'false' }}">
                                        {{ $option }}
                                        <span class="custom-select__check" aria-hidden="true">
                                            <i class="icon-check-mark"></i>
                                        </span>
                                    </li>
                                @endforeach
                            @endif
                        </ul>
                        <input type="hidden"
                               class="custom-select__native"
                               name="value"
                               value="{{ is_array($profile->grief ?? null)
                                    ? ($profile->grief[0] ?? '')
                                    : ($profile->grief ?? '') }}" />
                    </div>
                </div>
                <div class="profile-edit-modal__visibility">
                    <span class="profile-edit-modal__visibility-text">Show grief on my profile</span>
                    <label class="toggle">
                        <input type="checkbox"
                               name="show_grief"
                               {{ ($profile->show_grief ?? true) ? 'checked' : '' }} />
                        <span class="toggle-slider"></span>
                    </label>
                </div>
                <button type="submit" class="btn btn--primary profile-edit-modal__save">Save</button>
            </div>
        </div>
    </form>
</template>
<template id="profile-edit-tpl-ethnicity">
    <form method="POST" action="/profile/update-field" class="profile-edit-form" data-field="ethnicity">
        @csrf
        <div class="profile-edit-modal__panel">
            <h2 class="profile-edit-modal__title">Ethnicity</h2>
            <div class="profile-edit-modal__body">
                <div class="profile-edit-modal__field profile-edit-modal__field--select">
                    <label id="profile-edit-ethnicity-selectLabel"
                           for="profile-edit-ethnicity-selectTrigger">
                        Select your ethnicity
                    </label>
                    <div class="custom-select" data-custom-select>
                        <button type="button"
                                class="custom-select__trigger"
                                id="profile-edit-ethnicity-selectTrigger"
                                aria-haspopup="listbox"
                                aria-expanded="false"
                                aria-labelledby="profile-edit-ethnicity-selectLabel">
                            <span class="custom-select__value">
                                {{ $profile->ethnicity ?? 'Select Ethnicity' }}
                            </span>
                            <span class="custom-select__chevron" aria-hidden="true">
                                <i class="icon-down-arrow"></i>
                            </span>
                        </button>
                        <ul class="custom-select__list" role="listbox" hidden>
                            @if($ethnicitiesOptions = $options['ethnicities'] ?? [])
                                @foreach($ethnicitiesOptions as $option)
                                    @php $isSelected = ($profile->ethnicity ?? '') == $option; @endphp
                                    <li role="option"
                                        class="custom-select__option {{ $isSelected ? 'custom-select' .
                                        '__option--selected' : '' }}"
                                        data-value="{{ $option }}"
                                        aria-selected="{{ $isSelected ? 'true' : 'false' }}">
                                        {{ $option }}
                                        <span class="custom-select__check" aria-hidden="true">
                                            <i class="icon-check-mark"></i>
                                        </span>
                                    </li>
                                @endforeach
                            @endif
                        </ul>
                        <input type="hidden"
                               class="custom-select__native"
                               name="value"
                               value="{{ $profile->ethnicity ?? '' }}" />
                    </div>
                </div>
                <div class="profile-edit-modal__visibility">
                    <span class="profile-edit-modal__visibility-text">Show ethnicity on my profile</span>
                    <label class="toggle">
                        <input type="checkbox" name="show_ethnicity"
                               {{ ($profile->show_ethnicity ?? true) ? 'checked' : '' }} />
                        <span class="toggle-slider"></span>
                    </label>
                </div>
                <button type="submit" class="btn btn--primary profile-edit-modal__save">Save</button>
            </div>
        </div>
    </form>
</template>
<template id="profile-edit-tpl-religious">
    <form method="POST" action="/profile/update-field" class="profile-edit-form" data-field="religion">
        @csrf
        <div class="profile-edit-modal__panel">
            <h2 class="profile-edit-modal__title">Religious beliefs</h2>
            <div class="profile-edit-modal__body">
                <div class="profile-edit-modal__field profile-edit-modal__field--select">
                    <label id="profile-edit-religious-selectLabel"
                           for="profile-edit-religious-selectTrigger">
                        Select your religion
                    </label>
                    <div class="custom-select" data-custom-select>
                        <button type="button"
                                class="custom-select__trigger"
                                id="profile-edit-religious-selectTrigger"
                                aria-haspopup="listbox"
                                aria-expanded="false"
                                aria-labelledby="profile-edit-religious-selectLabel">
                            <span class="custom-select__value">
                                {{ $profile->religion ?? 'Select Religion' }}
                            </span>
                            <span class="custom-select__chevron" aria-hidden="true">
                                <i class="icon-down-arrow"></i>
                            </span>
                        </button>
                        <ul class="custom-select__list" role="listbox" hidden>
                            @if($religionsOptions = $options['religions'] ?? [])
                                @foreach($religionsOptions as $option)
                                    @php $isSelected = ($profile->religion ?? '') == $option; @endphp
                                    <li role="option"
                                        class="custom-select__option {{
                                            $isSelected ? 'custom-select__option--selected' : ''
                                        }}"
                                        data-value="{{ $option }}"
                                        aria-selected="{{ $isSelected ? 'true' : 'false' }}">
                                        {{ $option }}
                                        <span class="custom-select__check" aria-hidden="true">
                                            <i class="icon-check-mark"></i>
                                        </span>
                                    </li>
                                @endforeach
                            @endif
                        </ul>
                        <input type="hidden"
                               class="custom-select__native"
                               name="value"
                               value="{{ $profile->religion ?? '' }}" />
                    </div>
                </div>
                <div class="profile-edit-modal__visibility">
                    <span class="profile-edit-modal__visibility-text">Show religion on my profile</span>
                    <label class="toggle">
                        <input type="checkbox" name="show_religion"
                               {{ ($profile->show_religion ?? true) ? 'checked' : '' }} />
                        <span class="toggle-slider"></span>
                    </label>
                </div>
                <button type="submit" class="btn btn--primary profile-edit-modal__save">Save</button>
            </div>
        </div>
    </form>
</template>
<template id="profile-edit-tpl-pref-interested">
    <form method="POST" action="/profile/update-field" class="profile-edit-form" data-field="pref-interested">
        @csrf
        <div class="profile-edit-modal__panel">
            <h2 class="profile-edit-modal__title">Interested In</h2>
            <div class="profile-edit-modal__body">
                <div class="profile-edit-modal__field profile-edit-modal__field--select">
                    <label id="profile-edit-pref-interested-selectLabel">
                        Select who you're open to meeting
                    </label>
                    <div class="custom-select" data-custom-select>
                        <button type="button"
                                class="custom-select__trigger"
                                aria-haspopup="listbox"
                                aria-expanded="false"
                                aria-labelledby="profile-edit-pref-interested-selectLabel">
                            <span class="custom-select__value">
                                {{ $profile->interested_in ?? 'Select option' }}
                            </span>
                            <span class="custom-select__chevron" aria-hidden="true">
                                <i class="icon-down-arrow"></i>
                            </span>
                        </button>
                        <ul class="custom-select__list" role="listbox" hidden>
                            @if($sexualities = $options['sexualities']??[])
                                @foreach($sexualities as $option)
                                    <li role="option" class="custom-select__option" data-value="{{ $option }}">
                                        {{ $option }}
                                        <span class="custom-select__check" aria-hidden="true">
                                            <i class="icon-check-mark"></i>
                                        </span>
                                    </li>
                                @endforeach
                            @endif
                        </ul>
                        <input type="hidden"
                               class="custom-select__native"
                               name="value"
                               value="{{ $profile->interested_in??'' }}" />
                    </div>
                </div>
                <button type="submit" class="btn btn--primary profile-edit-modal__save">Save</button>
            </div>
        </div>
    </form>
</template>
<template id="profile-edit-tpl-pref-relationship">
    <form method="POST" action="/profile/update-field" class="profile-edit-form" data-field="pref-relationship">
        @csrf
        <div class="profile-edit-modal__panel">
            <h2 class="profile-edit-modal__title">Relationship type</h2>
            <div class="profile-edit-modal__body">
                <div class="profile-edit-modal__field profile-edit-modal__field--select">
                    <label id="profile-edit-pref-relationship-selectLabel">
                        Select the relationship you're looking to build
                    </label>
                    <div class="custom-select" data-custom-select>
                        <button type="button"
                                class="custom-select__trigger"
                                aria-haspopup="listbox"
                                aria-expanded="false"
                                aria-labelledby="profile-edit-pref-relationship-selectLabel">
                            <span class="custom-select__value">
                                {{ $profile->relationship_type ?? 'Select option' }}
                            </span>
                            <span class="custom-select__chevron" aria-hidden="true">
                                <i class="icon-down-arrow"></i>
                            </span>
                        </button>
                        <ul class="custom-select__list" role="listbox" hidden>
                            @if($relationship_types = $options['relationship_types']??[])
                                @foreach($relationship_types as $option)
                                    <li role="option" class="custom-select__option" data-value="{{ $option }}">
                                        {{ $option }}
                                        <span class="custom-select__check" aria-hidden="true">
                                            <i class="icon-check-mark"></i>
                                        </span>
                                    </li>
                                @endforeach
                            @endif
                        </ul>
                        <input type="hidden"
                               class="custom-select__native"
                               name="value"
                               value="{{ $profile->relationship_type??'' }}" />
                    </div>
                </div>
                <button type="submit" class="btn btn--primary profile-edit-modal__save">Save</button>
            </div>
        </div>
    </form>
</template>
<template id="profile-edit-tpl-hair-color">
    <form method="POST" action="/profile/update-field" class="profile-edit-form" data-field="hair_color">
        @csrf
        <div class="profile-edit-modal__panel">
            <h2 class="profile-edit-modal__title">Hair color</h2>
            <div class="profile-edit-modal__body">
                <div class="profile-edit-modal__field profile-edit-modal__field--select">
                    <label id="profile-edit-hair-color-selectLabel"
                           for="profile-edit-hair-color-selectTrigger">
                        Select your hair color
                    </label>
                    <div class="custom-select" data-custom-select>
                        <button type="button"
                                class="custom-select__trigger"
                                id="profile-edit-hair-color-selectTrigger"
                                aria-haspopup="listbox"
                                aria-expanded="false"
                                aria-labelledby="profile-edit-hair-color-selectLabel">
                            <span class="custom-select__value">
                                {{ $profile->hair_color ?? 'Select Hair Color' }}
                            </span>
                            <span class="custom-select__chevron" aria-hidden="true">
                                <i class="icon-down-arrow"></i>
                            </span>
                        </button>
                        <ul class="custom-select__list" role="listbox" hidden>
                            @if($hairColors = $options['hair_colors'] ?? [])
                                @foreach($hairColors as $option)
                                    @php $isSelected = ($profile->hair_color ?? '') == $option; @endphp
                                    <li role="option"
                                        class="custom-select__option {{ $isSelected ? 'custom-select' .
                                        '__option--selected' : '' }}"
                                        data-value="{{ $option }}"
                                        aria-selected="{{ $isSelected ? 'true' : 'false' }}">
                                        {{ $option }}
                                        <span class="custom-select__check" aria-hidden="true">
                                            <i class="icon-check-mark"></i>
                                        </span>
                                    </li>
                                @endforeach
                            @endif
                        </ul>
                        <input type="hidden"
                               class="custom-select__native"
                               name="value"
                               value="{{ $profile->hair_color ?? '' }}" />
                    </div>
                </div>
                <div class="profile-edit-modal__visibility">
                    <span class="profile-edit-modal__visibility-text">
                        Show hair color on my profile
                    </span>
                    <label class="toggle">
                        <input type="checkbox"
                               name="show_hair_color"
                               {{ ($profile->show_hair_color ?? true) ? 'checked' : '' }} />
                        <span class="toggle-slider"></span>
                    </label>
                </div>
                <button type="submit" class="btn btn--primary profile-edit-modal__save">Save</button>
            </div>
        </div>
    </form>
</template>
<template id="profile-edit-tpl-eye-color">
    <form method="POST" action="/profile/update-field" class="profile-edit-form" data-field="eye_color">
        @csrf
        <div class="profile-edit-modal__panel">
            <h2 class="profile-edit-modal__title">Eye color</h2>
            <div class="profile-edit-modal__body">
                <div class="profile-edit-modal__field profile-edit-modal__field--select">
                    <label id="profile-edit-eye-color-selectLabel"
                           for="profile-edit-eye-color-selectTrigger">
                        Select your eye color
                    </label>
                    <div class="custom-select" data-custom-select>
                        <button type="button"
                                class="custom-select__trigger"
                                id="profile-edit-eye-color-selectTrigger"
                                aria-haspopup="listbox"
                                aria-expanded="false"
                                aria-labelledby="profile-edit-eye-color-selectLabel">
                            <span class="custom-select__value">
                                {{ $profile->eye_color ?? 'Select Eye Color' }}
                            </span>
                            <span class="custom-select__chevron" aria-hidden="true">
                                <i class="icon-down-arrow"></i>
                            </span>
                        </button>
                        <ul class="custom-select__list" role="listbox" hidden>
                            @if($eyeColors = $options['eye_colors'] ?? [])
                                @foreach($eyeColors as $option)
                                    @php $isSelected = ($profile->eye_color ?? '') == $option; @endphp
                                    <li role="option"
                                        class="custom-select__option {{ $isSelected ? 'custom-select' .
                                        '__option--selected' : '' }}"
                                        data-value="{{ $option }}"
                                        aria-selected="{{ $isSelected ? 'true' : 'false' }}">
                                        {{ $option }}
                                        <span class="custom-select__check" aria-hidden="true">
                                            <i class="icon-check-mark"></i>
                                        </span>
                                    </li>
                                @endforeach
                            @endif
                        </ul>
                        <input type="hidden"
                               class="custom-select__native"
                               name="value"
                               value="{{ $profile->eye_color ?? '' }}" />
                    </div>
                </div>
                <div class="profile-edit-modal__visibility">
                    <span class="profile-edit-modal__visibility-text">
                        Show eye color on my profile
                    </span>
                    <label class="toggle">
                        <input type="checkbox"
                               name="show_eye_color"
                               {{ ($profile->show_eye_color ?? true) ? 'checked' : '' }} />
                        <span class="toggle-slider"></span>
                    </label>
                </div>
                <button type="submit" class="btn btn--primary profile-edit-modal__save">Save</button>
            </div>
        </div>
    </form>
</template>
<template id="profile-edit-tpl-education">
    <form method="POST" action="/profile/update-field" class="profile-edit-form" data-field="education_level">
        @csrf
        <div class="profile-edit-modal__panel">
            <h2 class="profile-edit-modal__title">Education level</h2>
            <div class="profile-edit-modal__body">
                <div class="profile-edit-modal__field profile-edit-modal__field--select">
                    <label id="profile-edit-education-selectLabel"
                           for="profile-edit-education-selectTrigger">
                        Select your level of education
                    </label>
                    <div class="custom-select" data-custom-select>
                        <button type="button"
                                class="custom-select__trigger"
                                id="profile-edit-education-selectTrigger"
                                aria-haspopup="listbox"
                                aria-expanded="false"
                                aria-labelledby="profile-edit-education-selectLabel">
                            <span class="custom-select__value">
                                {{ $profile->education_level ?? 'Select Education' }}
                            </span>
                            <span class="custom-select__chevron" aria-hidden="true">
                                <i class="icon-down-arrow"></i>
                            </span>
                        </button>
                        <ul class="custom-select__list" role="listbox" hidden>
                            @php
                                $eduLevels = [
                                    'High school',
                                    'College',
                                    'University',
                                    'Associate\'s degree',
                                    'Bachelor\'s degree',
                                    'Master\'s degree',
                                    'Other',
                                ];
                            @endphp
                            @foreach($eduLevels as $option)
                                @php $isSelected = ($profile->education_level ?? '') == $option; @endphp
                                <li role="option"
                                    class="custom-select__option {{ $isSelected ?
                                    'custom-select__option--selected' : '' }}"
                                    data-value="{{ $option }}"
                                    aria-selected="{{ $isSelected ? 'true' : 'false' }}">
                                    {{ $option }}
                                    <span class="custom-select__check" aria-hidden="true">
                                        <i class="icon-check-mark"></i>
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                        <input type="hidden"
                               class="custom-select__native"
                               name="value"
                               value="{{ $profile->education_level ?? '' }}" />
                    </div>
                </div>
                <div class="profile-edit-modal__visibility">
                    <span class="profile-edit-modal__visibility-text">Show education on my profile</span>
                    <label class="toggle">
                        <input type="checkbox" name="show_education_level"
                               {{ ($profile->show_education_level ?? true) ? 'checked' : '' }} />
                        <span class="toggle-slider"></span>
                    </label>
                </div>
                <button type="submit" class="btn btn--primary profile-edit-modal__save">Save</button>
            </div>
        </div>
    </form>
</template>
<template id="profile-edit-tpl-languages">
    <form method="POST" action="/profile/update-field" class="profile-edit-form" data-field="spoken_languages">
        @csrf
        <div class="profile-edit-modal__panel">
            <h2 class="profile-edit-modal__title">Languages spoken</h2>
            <div class="profile-edit-modal__body">
                <div class="profile-edit-modal__field profile-edit-modal__field--select">
                    <label id="profile-edit-languages-selectLabel"
                           for="profile-edit-languages-selectTrigger">
                        Select your spoken languages
                    </label>
                    <div class="custom-select" data-custom-select data-multi data-placeholder="Select Languages">
                        <button type="button"
                                class="custom-select__trigger"
                                id="profile-edit-languages-selectTrigger"
                                aria-haspopup="listbox"
                                aria-expanded="false"
                                aria-labelledby="profile-edit-languages-selectLabel">
                            <span class="custom-select__value">
                                @php
                                    $spokenLanguages = $profile->spoken_languages ?? [];
                                    $spokenLanguages = is_array($spokenLanguages)
                                        ? $spokenLanguages
                                        : (json_decode((string) $spokenLanguages, true) ?: []);
                                @endphp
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
                            </span>
                            <span class="custom-select__chevron" aria-hidden="true">
                                <i class="icon-down-arrow"></i>
                            </span>
                        </button>
                        <ul class="custom-select__list" role="listbox" hidden>
                            @if($languagesOptions = $options['languages'] ?? [])
                                @foreach($languagesOptions as $option)
                                    @if($option === 'None' || $option === '') @continue @endif
                                    @php
                                        $isSelected = in_array($option, $spokenLanguages);
                                    @endphp
                                    <li role="option"
                                        class="custom-select__option {{ $isSelected ? 'custom-select' .
                                        '__option--selected' : '' }}"
                                        data-value="{{ $option }}"
                                        aria-selected="{{ $isSelected ? 'true' : 'false' }}">
                                        {{ $option }}
                                        <span class="custom-select__check" aria-hidden="true">
                                            <i class="icon-check-mark"></i>
                                        </span>
                                    </li>
                                @endforeach
                            @endif
                        </ul>
                        <input type="hidden"
                               class="custom-select__native"
                               name="value"
                               value="{{ json_encode($spokenLanguages) }}" />
                    </div>
                </div>
                <div class="profile-edit-modal__visibility">
                    <span class="profile-edit-modal__visibility-text">Show languages on my profile</span>
                    <label class="toggle">
                        <input type="checkbox"
                               name="show_spoken_languages"
                               {{ ($profile->show_spoken_languages ?? true) ? 'checked' : '' }} />
                        <span class="toggle-slider"></span>
                    </label>
                </div>
                <button type="submit" class="btn btn--primary profile-edit-modal__save">Save</button>
            </div>
        </div>
    </form>
</template>
<template id="profile-edit-tpl-work">
    <form method="POST" action="/profile/update-field" class="profile-edit-form" data-field="occupation">
        @csrf
        <div class="profile-edit-modal__panel">
            <h2 class="profile-edit-modal__title">Work</h2>
            <div class="profile-edit-modal__body">
                <div class="profile-edit-modal__field field">
                    <label class="profile-edit-modal__label" for="profile-edit-work-textarea">
                        Your occupation
                    </label>
                    <textarea
                        id="profile-edit-work-textarea"
                        class="profile-edit-modal__input"
                        name="value"
                        maxlength="20"
                        placeholder="Add Occupation"
                    >{{ $profile->occupation ?? '' }}</textarea>
                </div>
                <div class="profile-edit-modal__visibility">
                    <span class="profile-edit-modal__visibility-text">Show work on my profile</span>
                    <label class="toggle">
                        <input type="checkbox" name="show_occupation"
                               {{ ($profile->show_occupation ?? true) ? 'checked' : '' }} />
                        <span class="toggle-slider"></span>
                    </label>
                </div>
                <button type="submit" class="btn btn--primary profile-edit-modal__save">Save</button>
            </div>
        </div>
    </form>
</template>
<template id="profile-edit-tpl-children">
    <form method="POST" action="/profile/update-field" class="profile-edit-form" data-field="children">
        @csrf
        <div class="profile-edit-modal__panel">
            <h2 class="profile-edit-modal__title">Children</h2>
            <div class="profile-edit-modal__body">
                <div class="profile-edit-modal__field profile-edit-modal__field--select">
                    <label id="profile-edit-children-selectLabel"
                           for="profile-edit-children-selectTrigger">
                        Do you have children?
                    </label>
                    <div class="custom-select" data-custom-select>
                        <button type="button"
                                class="custom-select__trigger"
                                id="profile-edit-children-selectTrigger"
                                aria-haspopup="listbox"
                                aria-expanded="false"
                                aria-labelledby="profile-edit-children-selectLabel">
                            <span class="custom-select__value">
                                @if(isset($profile->children))
                                    {{ $profile->children ? 'Yes' : 'No' }}
                                @else
                                    Select option
                                @endif
                            </span>
                            <span class="custom-select__chevron" aria-hidden="true">
                                <i class="icon-down-arrow"></i>
                            </span>
                        </button>
                        <ul class="custom-select__list" role="listbox" hidden>
                            <li role="option" class="custom-select__option" data-value="1">
                                Yes
                                <span class="custom-select__check" aria-hidden="true">
                                    <i class="icon-check-mark"></i>
                                </span>
                            </li>
                            <li role="option" class="custom-select__option" data-value="0">
                                No
                                <span class="custom-select__check" aria-hidden="true">
                                    <i class="icon-check-mark"></i>
                                </span>
                            </li>
                        </ul>
                        <input type="hidden"
                               class="custom-select__native"
                               name="value"
                               value="{{ $profile->children ?? '' }}" />
                    </div>
                </div>
                <div class="profile-edit-modal__visibility">
                    <span class="profile-edit-modal__visibility-text">Show children on my profile</span>
                    <label class="toggle">
                        <input type="checkbox" name="show_children"
                               {{ ($profile->show_children ?? true) ? 'checked' : '' }} />
                        <span class="toggle-slider"></span>
                    </label>
                </div>
                <button type="submit" class="btn btn--primary profile-edit-modal__save">Save</button>
            </div>
        </div>
    </form>
</template>
<template id="profile-edit-tpl-pets">
    <form method="POST" action="/profile/update-field" class="profile-edit-form" data-field="pets">
        @csrf
        <div class="profile-edit-modal__panel">
            <h2 class="profile-edit-modal__title">Pets</h2>
            <div class="profile-edit-modal__body">
                <div class="profile-edit-modal__field profile-edit-modal__field--select">
                    <label id="profile-edit-pets-selectLabel"
                           for="profile-edit-pets-selectTrigger">
                        Do you have pets?
                    </label>
                    <div class="custom-select" data-custom-select>
                        <button type="button"
                                class="custom-select__trigger"
                                id="profile-edit-pets-selectTrigger"
                                aria-haspopup="listbox"
                                aria-expanded="false"
                                aria-labelledby="profile-edit-pets-selectLabel">
                            <span class="custom-select__value">
                                @if(isset($profile->pets))
                                    {{ $profile->pets ? 'Yes' : 'No' }}
                                @else
                                    Select option
                                @endif
                            </span>
                            <span class="custom-select__chevron" aria-hidden="true">
                                <i class="icon-down-arrow"></i>
                            </span>
                        </button>
                        <ul class="custom-select__list" role="listbox" hidden>
                            <li role="option" class="custom-select__option" data-value="1">
                                Yes
                                <span class="custom-select__check" aria-hidden="true">
                                    <i class="icon-check-mark"></i>
                                </span>
                            </li>
                            <li role="option" class="custom-select__option" data-value="0">
                                No
                                <span class="custom-select__check" aria-hidden="true">
                                    <i class="icon-check-mark"></i>
                                </span>
                            </li>
                        </ul>
                        <input type="hidden"
                               class="custom-select__native"
                               name="value"
                               value="{{ $profile->pets ?? '' }}" />
                    </div>
                </div>
                <div class="profile-edit-modal__visibility">
                    <span class="profile-edit-modal__visibility-text">Show pets on my profile</span>
                    <label class="toggle">
                        <input type="checkbox" name="show_pets"
                               {{ ($profile->show_pets ?? true) ? 'checked' : '' }} />
                        <span class="toggle-slider"></span>
                    </label>
                </div>
                <button type="submit" class="btn btn--primary profile-edit-modal__save">Save</button>
            </div>
        </div>
    </form>
</template>
<template id="profile-edit-tpl-age">
    <form method="POST" action="/profile/update-field" class="profile-edit-form" data-field="date_of_birth">
        @csrf
        <div class="profile-edit-modal__panel">
            <h2 class="profile-edit-modal__title">Age</h2>
            <div class="profile-edit-modal__body">
                <div class="profile-edit-modal__field">
                    <label class="profile-edit-modal__label">Date of birth</label>
                    <input type="text"
                           class="profile-edit-modal__input"
                           name="value"
                           placeholder="DD/MM/YYYY"
                           value="@isset($profile->date_of_birth)
                           {{ optional($profile->date_of_birth)->format('d/m/Y') ?? '' }}
                            @endisset" />
                </div>
                <div class="profile-edit-modal__visibility">
                    <span class="profile-edit-modal__visibility-text">Show age on my profile</span>
                    <label class="toggle">
                        <input type="checkbox"
                               name="show_age"
                               {{ ($profile->show_age ?? true) ? 'checked' : '' }} />
                        <span class="toggle-slider"></span>
                    </label>
                </div>
                <button type="submit" class="btn btn--primary profile-edit-modal__save">Save</button>
            </div>
        </div>
    </form>
</template>
<template id="profile-edit-tpl-location">
    <form method="POST" action="/profile/update-field" class="profile-edit-form" data-field="location">
        @csrf
        <div class="profile-edit-modal__panel">
            <h2 class="profile-edit-modal__title">Location</h2>
            <div class="profile-edit-modal__body">
                <div class="profile-edit-modal__field profile-edit-modal__field--select">
                    <label class="profile-edit-modal__label">State/Province</label>
                    <select name="state_id" class="profile-edit-modal__input" style="margin-bottom: 20px;">
                        <option value="">Select State</option>
                        @php
                            $states = \App\Models\State::where('country_id', $profile->country_id ?? 0)->get();
                        @endphp
                        @foreach($states as $state)
                            <option value="{{ $state->id }}"
                                {{ ($profile->state_id ?? 0) == $state->id ? 'selected' : '' }}>
                                {{ $state->name }}
                            </option>
                        @endforeach
                    </select>

                    <label id="profile-edit-location-selectLabel"
                           for="profile-edit-location-selectTrigger">
                        City
                    </label>
                    <div class="custom-select" data-custom-select>
                        <button type="button"
                                class="custom-select__trigger"
                                id="profile-edit-location-selectTrigger"
                                aria-haspopup="listbox"
                                aria-expanded="false"
                                aria-labelledby="profile-edit-location-selectLabel">
                            <span class="custom-select__value">
                                {{ $profile->city?->name ?? 'Select City' }}
                            </span>
                            <span class="custom-select__chevron" aria-hidden="true">
                                <i class="icon-down-arrow"></i>
                            </span>
                        </button>
                        <ul class="custom-select__list" role="listbox" hidden>
                            @php $cityId = $profile->city_id ?? ''; @endphp
                        </ul>
                        <input type="hidden"
                               class="custom-select__native"
                               name="value"
                               value="{{ $cityId ?? '' }}" />
                    </div>
                </div>
                <div class="profile-edit-modal__visibility">
                    <span class="profile-edit-modal__visibility-text">Show location on my profile</span>
                    <label class="toggle">
                        <input type="checkbox" name="show_location"
                               {{ ($profile->show_location ?? true) ? 'checked' : '' }} />
                        <span class="toggle-slider"></span>
                    </label>
                </div>
                <button type="submit" class="btn btn--primary profile-edit-modal__save">Save</button>
            </div>
        </div>
    </form>
</template>

{{-- <template id="profile-edit-tpl-pref-ethnicity">
    <form method="POST" action="/profile/update-field" class="profile-edit-form" data-field="pref-ethnicity">
        @csrf
        <div class="profile-edit-modal__panel">
            <h2 class="profile-edit-modal__title">Ethnicity</h2>
            <div class="profile-edit-modal__body">
                <div class="profile-edit-modal__field profile-edit-modal__field--select">
                    <label id="profile-edit-pref-ethnicity-selectLabel">
                        Select what ethnicity you're looking for
                    </label>
                    <div class="custom-select" data-custom-select>
                        <button type="button"
                                class="custom-select__trigger"
                                aria-haspopup="listbox"
                                aria-expanded="false"
                                aria-labelledby="profile-edit-pref-ethnicity-selectLabel">
                            <span class="custom-select__value">
                                {{ $profile->preferred_ethnicity ?? 'Select option' }}
                            </span>
                            <span class="custom-select__chevron" aria-hidden="true">
                                <i class="icon-down-arrow"></i>
                            </span>
                        </button>
                        <ul class="custom-select__list" role="listbox" hidden>
                            @if($ethnicitiesPref = $options['ethnicities'] ?? [])
                                @foreach($ethnicitiesPref as $option)
                                    <li role="option" class="custom-select__option" data-value="{{ $option }}">
                                        {{ $option }}
                                        <span class="custom-select__check" aria-hidden="true">
                                            <i class="icon-check-mark"></i>
                                        </span>
                                    </li>
                                @endforeach
                            @endif
                        </ul>
                        <input type="hidden"
                               class="custom-select__native"
                               name="value"
                               value="{{ $profile->preferred_ethnicity ?? '' }}" />
                    </div>
                </div>
                <button type="submit" class="btn btn--primary profile-edit-modal__save">Save</button>
            </div>
        </div>
    </form>
</template> --}}
{{-- <template id="profile-edit-tpl-pref-distance">
    <form method="POST" action="/profile/update-field" class="profile-edit-form" data-field="pref-distance">
        @csrf
        <div class="profile-edit-modal__panel">
            <h2 class="profile-edit-modal__title">Maximum distance</h2>
            <div class="profile-edit-modal__body">
                <div class="profile-edit-modal__field profile-edit-modal__field--select">
                    <label id="profile-edit-pref-distance-selectLabel">
                        Select your desired distance for search
                    </label>
                    <div class="custom-select" data-custom-select>
                        <button type="button"
                                class="custom-select__trigger"
                                aria-haspopup="listbox"
                                aria-expanded="false"
                                aria-labelledby="profile-edit-pref-distance-selectLabel">
                            <span class="custom-select__value">
                                {{ $profile->preferred_distance ?? 'Select option' }}
                            </span>
                            <span class="custom-select__chevron" aria-hidden="true">
                                <i class="icon-down-arrow"></i>
                            </span>
                        </button>
                        <ul class="custom-select__list" role="listbox" hidden>
                            @if($distance = $options['distances']??[])
                                @foreach($distance as $option)
                                    <li role="option" class="custom-select__option" data-value="{{ $option }}">
                                        {{ $option }}
                                        <span class="custom-select__check" aria-hidden="true">
                                            <i class="icon-check-mark"></i>
                                        </span>
                                    </li>
                                @endforeach
                            @endif
                        </ul>
                        <input type="hidden"
                               class="custom-select__native"
                               name="value"
                               value="{{ $profile->preferred_distance??'' }}" />
                    </div>
                </div>
                <button type="submit" class="btn btn--primary profile-edit-modal__save">Save</button>
            </div>
        </div>
    </form>
</template> --}}
{{-- <template id="profile-edit-tpl-pref-age-range">
    <form method="POST" action="/profile/update-field" class="profile-edit-form" data-field="pref-age-range">
        @csrf
        <div class="profile-edit-modal__panel">
            <h2 class="profile-edit-modal__title">Age range</h2>
            <div class="profile-edit-modal__body">
                <div class="profile-edit-modal__field profile-edit-modal__field--select">
                    <label id="profile-edit-pref-age-range-selectLabel">
                        Select your preferred age range
                    </label>
                    <div class="custom-select" data-custom-select>
                        <button type="button"
                                class="custom-select__trigger"
                                aria-haspopup="listbox"
                                aria-expanded="false"
                                aria-labelledby="profile-edit-pref-age-range-selectLabel">
                            <span class="custom-select__value">
                                {{ $profile->preferred_age_range ?? 'Select option' }}
                            </span>
                            <span class="custom-select__chevron" aria-hidden="true">
                                <i class="icon-down-arrow"></i>
                            </span>
                        </button>
                        <ul class="custom-select__list" role="listbox" hidden>
                            @if($age_ranges = $options['age_ranges']??[])
                                @foreach($age_ranges as $option)
                                    <li role="option" class="custom-select__option" data-value="{{ $option }}">
                                        {{ $option }}
                                        <span class="custom-select__check" aria-hidden="true">
                                            <i class="icon-check-mark"></i>
                                        </span>
                                    </li>
                                @endforeach
                            @endif
                        </ul>
                        <input type="hidden"
                               class="custom-select__native"
                               name="value"
                               value="{{ $profile->preferred_age_range??'' }}" />
                    </div>
                </div>
                <button type="submit" class="btn btn--primary profile-edit-modal__save">Save</button>
            </div>
        </div>
    </form>
</template> --}}
{{-- <template id="profile-edit-tpl-religious">
    <form method="POST" action="/profile/update-field" class="profile-edit-form" data-field="religious">
        @csrf
        <div class="profile-edit-modal__panel">
            <h2 class="profile-edit-modal__title">Religion</h2>
            <div class="profile-edit-modal__body">
                <div class="profile-edit-modal__field profile-edit-modal__field--select">
                    <label id="profile-edit-religious-selectLabel"
                           for="profile-edit-religious-selectTrigger">
                        Select your religion
                    </label>
                    <div class="custom-select" data-custom-select>
                        <button type="button"
                                class="custom-select__trigger"
                                id="profile-edit-religious-selectTrigger"
                                aria-haspopup="listbox"
                                aria-expanded="false"
                                aria-labelledby="profile-edit-religious-selectLabel">
                            <span class="custom-select__value">
                                {{ $profile->religion ?? 'Select Religion' }}
                            </span>
                            <span class="custom-select__chevron" aria-hidden="true">
                                <i class="icon-down-arrow"></i>
                            </span>
                        </button>
                        <ul class="custom-select__list" role="listbox" hidden>
                            @if($religionsOptions = $options['religions'] ?? [])
                                @foreach($religionsOptions as $option)
                                    @php $isSelected = ($profile->religion ?? '') == $option; @endphp
                                    <li role="option"
                                        class="custom-select__option {{ $isSelected ?
                                        'custom-select__option--selected' : '' }}"
                                        data-value="{{ $option }}"
                                        aria-selected="{{ $isSelected ? 'true' : 'false' }}">
                                        {{ $option }}
                                        <span class="custom-select__check" aria-hidden="true">
                                            <i class="icon-check-mark"></i>
                                        </span>
                                    </li>
                                @endforeach
                            @endif
                        </ul>
                        <input type="hidden"
                               class="custom-select__native"
                               name="value"
                               value="{{ $profile->religion ?? '' }}" />
                    </div>
                </div>
                <div class="profile-edit-modal__visibility">
                    <span class="profile-edit-modal__visibility-text">Show religion on my profile</span>
                    <label class="toggle">
                        <input type="checkbox" name="show_religion"
                               {{ ($profile->show_religion ?? true) ? 'checked' : '' }} />
                        <span class="toggle-slider"></span>
                    </label>
                </div>
                <button type="submit" class="btn btn--primary profile-edit-modal__save">Save</button>
            </div>
        </div>
    </form>
</template> --}}

{{-- <div
    class="profile-edit-modal"
    id="unblockUserModal"
    aria-hidden="true"
    aria-modal="true"
    role="dialog"
    aria-label="Unblock user"
>
    <div class="profile-edit-modal__backdrop"></div>
    <div class="profile-edit-modal__dialog">
        <button type="button" class="profile-edit-modal__close" id="unblockModalBack">
            <i class="icon-close"></i>
        </button>
        <div class="profile-edit-modal__panel">
            <h2 class="profile-edit-modal__title">Unblock User</h2>
            <p class="profile-edit-modal__hint">Are you sure you want to unblock this user?</p>
            <div class="profile-edit-modal__confirm-actions">
                <button type="button"
                        class="btn btn--primary profile-edit-modal__confirm-btn"
                        id="unblockModalConfirm">Unblock</button>
                <button type="button"
                        class="btn btn--secondary profile-edit-modal__confirm-btn"
                        id="unblockModalCancel">Cancel</button>
            </div>
        </div>
    </div>
</div> --}}
