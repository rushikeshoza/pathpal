/**
 * JS for Profile sub-tab functionality.
 */

'use strict';

const PROFILE_SELECTORS = {
    editTrigger: '[data-profile-edit]',
    modalOverlay: '#profileEditModalOverlay',
    modalContent: '#profileEditModalContent',
    modalClose: '[data-modal-close="profile-edit"]',
    visibilityToggle: '.visibility-toggle',
    ageValue: '#profile-age-value'
};

async function onFormSubmit(e) {
    const form = e.target.closest('.profile-edit-form');
    if (!form) return;

    e.preventDefault();
    e.stopPropagation();
    await handleProfileUpdate(form);
}

function onVisibilityToggleChange(e) {
    const toggle = e.target.closest(PROFILE_SELECTORS.visibilityToggle);
    if (toggle) {
        handleVisibilityToggle(toggle);
    }
}

function onOptionClick(e) {
    const btn = e.target.closest('.btn--option');
    if (!btn) return;

    const form = btn.closest('.profile-edit-form');
    if (!form) return;

    const isMulti = form.querySelector('.select-multi');
    const input = form.querySelector('input[name="value"]');

    if (isMulti) {
        btn.classList.toggle('is-active');
        if (input) {
            const values = Array.from(form.querySelectorAll('.btn--option.is-active')).map(b => b.dataset.value);
            input.value = JSON.stringify(values);
        }
    } else {
        form.querySelectorAll('.btn--option').forEach(b => b.classList.remove('is-active'));
        btn.classList.add('is-active');
        if (input) {
            input.value = btn.dataset.value;
        }
    }
}

/**
 * Initialize Profile tab events.
 */
export function initProfileTab() {
    document.addEventListener('submit', onFormSubmit);

    const contentArea = document.querySelector('.profile__panel');
    if (contentArea) {
        contentArea.addEventListener('change', onVisibilityToggleChange);
    }

    document.addEventListener('click', onOptionClick);
}

/**
 * Handle field update via AJAX.
 *
 * @param {HTMLFormElement} form
 */
function setSubmitButtonState(submitBtn, isSaving, originalText) {
    if (!submitBtn) return;
    submitBtn.disabled = isSaving;
    submitBtn.innerHTML = isSaving ? 'Saving...' : originalText;
}

function buildProfileFormData(form, field) {
    const formData = new FormData(form);
    if (field) formData.append('field', field);

    const visibilityCheckbox = form.querySelector('input[type="checkbox"][name^="show_"]');
    if (visibilityCheckbox) {
        formData.set(visibilityCheckbox.name, visibilityCheckbox.checked ? '1' : '0');
    }
    return formData;
}

function handleProfileUpdateError(form, response, result) {
    if (response.status === 422 && result.errors) {
        renderFormErrors(form, result.errors);
        return;
    }
    const firstValidationError = Object.values(result.errors ?? {})?.[0]?.[0] ?? null;
    showFlashMessage(firstValidationError || result.message || 'Update failed', 'error');
}

async function handleProfileUpdate(form) {
    const field = form.dataset.field;
    const submitBtn = form.querySelector('button[type="submit"]') || form.querySelector('.profile-edit-modal__save');
    const originalText = submitBtn ? submitBtn.innerHTML : 'Save';

    setSubmitButtonState(submitBtn, true, originalText);
    clearFormErrors(form);

    const clientErrors = validateRequiredFields(form);
    if (Object.keys(clientErrors).length > 0) {
        renderFormErrors(form, clientErrors);
        setSubmitButtonState(submitBtn, false, originalText);
        return;
    }

    const formData = buildProfileFormData(form, field);
    const action = form.getAttribute('action') || '/profile/update-field';

    try {
        const response = await fetch(action, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: formData
        });

        const result = await response.json();
        if (result.success) {
            handleProfileUpdateSuccess(form, field, formData, result);
        } else {
            handleProfileUpdateError(form, response, result);
        }
    } catch (error) {
        console.error('Update failed:', error);
        showFlashMessage('An error occurred', 'error');
    } finally {
        setSubmitButtonState(submitBtn, false, originalText);
    }
}

function handleProfileUpdateSuccess(form, field, formData, result) {
    let displayValue = formData.get('value');

    const customSelect = form.querySelector('.custom-select');
    if (customSelect) {
        const textEl = customSelect.querySelector('.custom-select__value');
        if (textEl?.innerText?.trim() && textEl.innerText !== 'Select Opt') {
            displayValue = textEl.innerText.trim();
        }
    }

    if (field === 'profile_name') {
        displayValue = String(formData.get('first_name') || '') + ' ' + String(formData.get('last_name') || '');
    } else if (field === 'email') {
        displayValue = String(formData.get('email') || '');
    } else if (field === 'phone') {
        const countryCode = String(formData.get('mobile_country_code') || '');
        const mobileNumber = String(formData.get('mobile_number') || '');
        displayValue = countryCode + ' ' + mobileNumber;
    }

    let isVisible = null;
    const visibilityCheckbox = form.querySelector('input[type="checkbox"][name^="show_"]');
    if (visibilityCheckbox) {
        isVisible = visibilityCheckbox.checked ? '1' : '0';
    }

    updateUI(field, displayValue, isVisible);

    const modal = document.getElementById('profileEditModal');
    if (modal?.classList.contains('is-open')) {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    if (typeof window.closeProfileEditModal === 'function') {
        window.closeProfileEditModal();
    }

    showFlashMessage(result.message || 'Updated successfully', 'success');

    if (field === 'date_of_birth' || field === 'age') {
        recalculateAge(formData.get('value'));
    }
}

function validateRequiredFields(form) {
    const field = form.dataset.field;
    if (!['email', 'phone', 'password'].includes(field)) {
        return getProfileFieldErrors(form, field);
    }
    return {};
}

function getProfileFieldErrors(form, field) {
    if (field === 'profile_name') {
        return validateProfileName(form);
    }

    const valueEl = form.querySelector('input[name="value"], textarea[name="value"], select[name="value"]');
    const raw = String(valueEl?.value ?? '').trim();

    switch (field) {
        case 'spoken_languages':
            return validateLanguages(raw);
        case 'grief':
            return !raw ? { value: ['Please select the type of grief.'] } : {};
        case 'children':
        case 'pets':
            return (raw !== '0' && raw !== '1') ? { value: ['This field is required.'] } : {};
        case 'date_of_birth':
        case 'age':
            return validateDateOfBirth(raw);
        default:
            return !raw ? { value: ['This field is required.'] } : {};
    }
}

function validateProfileName(form) {
    const errors = {};
    const first = (form.querySelector('input[name="first_name"]')?.value || '').trim();
    const last = (form.querySelector('input[name="last_name"]')?.value || '').trim();
    if (!first) errors.first_name = ['First name is required.'];
    if (!last) errors.last_name = ['Last name is required.'];
    return errors;
}

function validateLanguages(raw) {
    try {
        const arr = JSON.parse(raw || '[]');
        if (Array.isArray(arr) && arr.length > 0) return {};
    } catch (e) {
        // Fall through
    }
    return { value: ['Please select at least one language.'] };
}

function validateDateOfBirth(raw) {
    if (!raw) return { value: ['Date of birth is required.'] };
    if (!/^(0[1-9]|[12]\d|3[01])\/(0[1-9]|1[0-2])\/\d{4}$/.test(raw)) {
        return { value: ['Please enter date in DD/MM/YYYY format.'] };
    }
    return {};
}

function clearFormErrors(form) {
    form.querySelectorAll('.invalid-feedback.profile-field-error').forEach((el) => el.remove());
    form.querySelectorAll('.is-invalid').forEach((el) => el.classList.remove('is-invalid'));
}

function renderFormErrors(form, errors) {
    Object.entries(errors).forEach(([name, messages]) => {
        const message = Array.isArray(messages) ? messages[0] : String(messages || '');
        if (!message) return;

        const input =
            form.querySelector(`[name="${name}"]`) ||
            (name === 'value' ? form.querySelector('input[name="value"], textarea[name="value"], select[name="value"]') : null);

        const fieldWrap = input?.closest('.profile-edit-modal__field') || form;
        const errorEl = document.createElement('span');
        errorEl.className = 'invalid-feedback d-block text-danger profile-field-error';
        errorEl.textContent = message;

        if (input) {
            input.classList.add('is-invalid');
            input.setAttribute('aria-invalid', 'true');
        }

        fieldWrap.appendChild(errorEl);
    });
}

/**
 * Handle visibility toggle via AJAX (list switches).
 *
 * @param {HTMLInputElement} toggle
 */
function revertVisibilityToggle(toggle, label, revertState) {
    toggle.checked = revertState;
    if (label) {
        label.innerText = revertState ? 'Visible' : 'Hidden';
    }
}

async function handleVisibilityToggle(toggle) {
    const field = toggle.dataset.field;
    const isVisible = toggle.checked;

    const label = document.getElementById(`profile-${field}-visibility`);
    if (label) label.innerText = isVisible ? 'Visible' : 'Hidden';

    try {
        const response = await fetch('/profile/update-field', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                field: field,
                [`show_${field === 'date_of_birth' ? 'age' : field}`]: isVisible ? 1 : 0
            })
        });

        const result = await response.json();
        if (!result.success) {
            revertVisibilityToggle(toggle, label, !isVisible);
            showFlashMessage(result.message || 'Failed to update visibility', 'error');
        }
    } catch (error) {
        revertVisibilityToggle(toggle, label, !isVisible);
        console.error('Visibility toggle failed:', error);
    }
}

/**
 * Update the UI values after success.
 *
 * @param {string} field
 * @param {string} value
 * @param {string|null} isVisibleValue
 */
function updateUI(field, value, isVisibleValue = null) {
    const uiField = field === 'date_of_birth' ? 'age' : field;
    updateUIValue(uiField, value);
    updateUIVisibility(uiField, isVisibleValue);
}

function updateUIValue(uiField, value) {
    const el = document.getElementById(`profile-${uiField}-value`);
    if (!el) return;

    if (uiField === 'children' || uiField === 'pets') {
        if (value === '1') el.innerText = 'Yes';
        else if (value === '0') el.innerText = 'None';
        else el.innerText = 'Not Specified';
    } else {
        el.innerText = value || 'Not Specified';
    }
}

function updateUIVisibility(uiField, isVisibleValue) {
    if (isVisibleValue === null) return;

    const isVisible = ['on', '1', 'true', true].includes(isVisibleValue);

    const visibilityEl = document.getElementById(`profile-${uiField}-visibility`);
    if (visibilityEl) {
        visibilityEl.innerText = isVisible ? 'Visible' : 'Hidden';
    }
    const toggle = document.querySelector(`.visibility-toggle[data-field="${uiField}"]`);
    if (toggle) {
        toggle.checked = isVisible;
    }
}

/**
 * Recalculate and update the age display.
 *
 * @param {string} dobStr - DD/MM/YYYY
 */
function recalculateAge(dobStr) {
    if (!dobStr) return;
    const parts = dobStr.split('/');
    if (parts.length !== 3) return;

    const birthDate = new Date(parts[2], parts[1] - 1, parts[0]);
    const today = new Date();
    let age = today.getFullYear() - birthDate.getFullYear();
    const m = today.getMonth() - birthDate.getMonth();
    if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
        age--;
    }

    const ageEl = document.querySelector(PROFILE_SELECTORS.ageValue);
    if (ageEl) {
        ageEl.innerText = age;
    }
}

/**
 * Show a flash message.
 *
 * @param {string} msg
 * @param {string} type
 */
function showFlashMessage(msg, type = 'success') {
    const container = document.querySelector('.profile__panel');
    if (!container) return;

    container.querySelectorAll('.flash-alert').forEach(el => el.remove());

    const alertHtml = `
        <div class="alert alert--${type} flash-alert" data-auto-dismiss="true">
            <div class="alert__icon">
                <i class="${type === 'success' ? 'icon-Verified' : 'icon-close'}"></i>
            </div>
            <div class="alert__content">${msg}</div>
            <button class="alert__close" onclick="this.closest('.flash-alert').remove();">
                <i class="icon-Close"></i>
            </button>
        </div>
    `;

    const tempDiv = document.createElement('div');
    tempDiv.innerHTML = alertHtml.trim();
    container.insertBefore(tempDiv.firstChild, container.firstChild);
}
