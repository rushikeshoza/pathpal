import $ from 'jquery';
import select2 from 'select2';
select2(window, $);
import 'jquery-validation';
import { phoneMasks } from './phone-masks.js';

function formatCountry(state) {
    if (!state.id || !state.element) {
        return state.text;
    }

    const flag = $(state.element).data('flag');
    if (!flag) {
        return state.text;
    }

    return $('<span class="select2-flag-option"></span>')
        .append(
            $('<img>', {
                src: flag,
                alt: '',
                width: 24,
                class: 'select2-flag-option__image'
            })
        )
        .append($('<span class="select2-flag-option__label"></span>').text(state.text));
}

function initPhoneCountryCodeSelect() {
    const $countryCode = $('#profile_mobile_country_code');
    if (!$countryCode.length) return;

    // Avoid double-initialization when modal opens multiple times
    if ($countryCode.hasClass('select2-hidden-accessible')) return;

    $countryCode.select2({
        width: '100%',
        placeholder: $countryCode.data('placeholder') || 'Code',
        allowClear: true,
        escapeMarkup: (markup) => markup,
        templateResult: formatCountry,
        templateSelection: formatCountry,
        dropdownParent: $('#profileEditModal') // ensure dropdown renders above modal
    });

    $countryCode.on('change', function () {
        const isoCode = $(this).find(':selected').data('code');
        const mask = phoneMasks[isoCode];
        const placeholder = mask || 'Enter mobile number';
        $('#profile_phone').attr('placeholder', placeholder);

        const $mobile = $('#profile_phone');
        if ($mobile.val() && typeof $mobile.valid === 'function') {
            $mobile.valid();
        }
    });
}

// Re-init after modal content is injected
document.addEventListener('click', (e) => {
    const trigger = e.target.closest('[data-profile-edit="phone"]');
    if (!trigger) return;

    // Wait for slot to be populated by profile-edit-modal.js
    window.setTimeout(() => {
        initPhoneCountryCodeSelect();
        $('#profile_mobile_country_code').trigger('change');
    }, 0);
});

