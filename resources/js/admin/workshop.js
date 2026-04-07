document.addEventListener('DOMContentLoaded', () => {
    // Handle blocked delete (when bookings exist)
    document.addEventListener('click', (event) => {
        const blockedButton = event.target.closest('.js-workshop-delete-blocked');
        if (!blockedButton) {
            return;
        }

        const message = blockedButton.getAttribute('data-message') || '';
        if (message) {
            // eslint-disable-next-line no-alert
            window.alert(message);
        }
    });

    // Handle delete confirmation (when deletion is allowed)
    document.addEventListener('submit', (event) => {
        const deleteForm = event.target.closest('.js-workshop-delete-form');
        if (!deleteForm) {
            return;
        }

        const message = deleteForm.getAttribute('data-confirm-message') || '';
        if (!message) {
            return;
        }

        // eslint-disable-next-line no-alert
        if (!window.confirm(message)) {
            event.preventDefault();
        }
    });

    // Datatable filters for workshops list (only if table is present)
    (function bindWorkshopFilters() {
        const tableKey = 'workshops-table';
        const $ = window.jQuery || window.$;
        if (!$) {
            return;
        }

        const attachFilters = (table) => {
            if (!table || table._workshopFiltersBound) {
                return;
            }

            table._workshopFiltersBound = true;
            const reload = () => table.ajax.reload();

            // Initialize Select2 for filters with ellipsis and hover titles, no search
            if (typeof $?.fn?.select2 === 'function') {
                const template = (state) => {
                    if (!state.id) {
                        return state.text;
                    }
                    const $span = $(
                        '<span class="datatable-ellipsis" style="max-width: 250px;" title="' +
                        state.text + '">' + state.text + '</span>'
                    );
                    return $span;
                };

                $('#filter-category, #filter-coach, #filter-status').select2({
                    width: '100%',
                    placeholder: 'List',
                    minimumResultsForSearch: Infinity,
                    templateResult: template,
                    templateSelection: template
                });
            }

            table.on('preXhr.dt', (e, settings, data) => {
                data.category_id = $('#filter-category').val();
                data.coach_id = $('#filter-coach').val();
                data.booking_status = $('#filter-status').val();
                data.workshop_date = $('#filter-date').val();
            });

            $('#filter-category, #filter-coach, #filter-status, #filter-date').on('change', reload);

            $('#filter-reset').on('click', () => {
                $('#filter-category').val('').trigger('change');
                $('#filter-coach').val('').trigger('change');
                $('#filter-status').val('').trigger('change');
                $('#filter-date').val('');
                reload();
            });
        };

        const tryBind = () => {
            const table = typeof window.LaravelDataTables !== 'undefined'
                ? window.LaravelDataTables[tableKey]
                : null;

            if (table) {
                attachFilters(table);
                return;
            }

            window.setTimeout(tryBind, 100);
        };

        tryBind();
    }());

    // Shared create/edit form behavior
    (function bindWorkshopForm() {
        const form = document.querySelector('form[data-workshop-form="1"]');
        if (!form) {
            return;
        }

        (function initTimezoneSelect2() {
            const $ = window.jQuery || window.$;
            if (typeof $?.fn?.select2 !== 'function') {
                return;
            }

            const $timezone = $('#timezone_id');
            if (!$timezone.length) {
                return;
            }

            if ($timezone.hasClass('select2-hidden-accessible')) {
                return;
            }

            $timezone.select2({
                width: '100%',
                placeholder: $timezone.find('option[value=""]').text() || '',
                allowClear: true,
            });
        }());

        const durationRelatedFieldIds = ['start_time', 'end_time', 'duration_minutes'];

        const fields = form.querySelectorAll(
            '#title, #category_id, #description, #workshop_fee, #max_capacity, #duration_minutes,' +
            '#workshop_image, #pre_recorded_video, #coach_id, #coach_specialities, #coach_bio,' +
            '#workshop_date, #start_time, #end_time, #timezone_id',
        );

        const overlayId = 'workshop-form-lock-overlay';
        let isProgrammaticSubmit = false;

        const lockFormUi = (locked) => {
            if (locked) {
                if (form.querySelector(`#${overlayId}`)) {
                    return;
                }

                const computedPosition = window.getComputedStyle(form).position;
                if (!computedPosition || computedPosition === 'static') {
                    form.style.position = 'relative';
                }

                const overlay = document.createElement('div');
                overlay.id = overlayId;
                overlay.setAttribute('aria-hidden', 'true');
                overlay.style.position = 'absolute';
                overlay.style.inset = '0';
                overlay.style.zIndex = '10';
                overlay.style.background = 'transparent';
                overlay.style.cursor = 'progress';

                form.appendChild(overlay);
                return;
            }

            const overlay = form.querySelector(`#${overlayId}`);
            if (overlay) {
                overlay.remove();
            }
        };

        fields.forEach((field) => {
            if (['workshop_date', 'start_time', 'end_time'].includes(field.id)) {
                field.addEventListener('click', () => {
                    if (typeof field.showPicker !== 'function') {
                        return;
                    }
                    if (field.disabled) {
                        return;
                    }
                    try {
                        field.showPicker();
                    } catch {
                        // Some browsers restrict programmatic showPicker(); ignore and allow native click behavior.
                    }
                });
            }

            field.addEventListener('input', () => {
                if (durationRelatedFieldIds.includes(field.id)) {
                    return;
                }
                field.classList.remove('is-invalid');
                const container = field.closest('.col-12, .col-6, .col-4, .col-3');
                if (!container) {
                    return;
                }
                const error = container.querySelector('.invalid-feedback');
                if (error) {
                    error.textContent = '';
                    error.classList.remove('d-block');
                }
                if (String(field.value || '').trim() !== '') {
                    field.classList.add('is-valid');
                } else {
                    field.classList.remove('is-valid');
                }
            });

            field.addEventListener('change', () => {
                if (durationRelatedFieldIds.includes(field.id)) {
                    return;
                }
                field.classList.remove('is-invalid');
                const container = field.closest('.col-12, .col-6, .col-4, .col-3');
                if (!container) {
                    return;
                }
                const error = container.querySelector('.invalid-feedback');
                if (error) {
                    error.textContent = '';
                    error.classList.remove('d-block');
                }
                if (String(field.value || '').trim() !== '') {
                    field.classList.add('is-valid');
                } else {
                    field.classList.remove('is-valid');
                }
            });
        });

        const coachSelect = document.getElementById('coach_id');
        const coachBio = document.getElementById('coach_bio');
        const coachSpecialities = document.getElementById('coach_specialities');
        const timezoneField = document.getElementById('timezone_id');
        const workshopDateField = document.getElementById('workshop_date');

        const selectedTimezoneName = () => {
            const option = timezoneField?.selectedOptions?.[0];
            const name = option?.getAttribute('data-tz-name') || '';
            return String(name).trim();
        };

        const todayYmdInTimeZone = (timeZone) => {
            try {
                const formatter = new Intl.DateTimeFormat('en-CA', {
                    timeZone,
                    year: 'numeric',
                    month: '2-digit',
                    day: '2-digit',
                });
                return formatter.format(new Date()); // YYYY-MM-DD in en-CA
            } catch (e) {
                return null;
            }
        };

        const nowTimeHmInTimeZone = (timeZone) => {
            try {
                const formatter = new Intl.DateTimeFormat('en-GB', {
                    timeZone,
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: false,
                });
                const parts = formatter.formatToParts(new Date());
                const hour = parts.find((p) => p.type === 'hour')?.value;
                const minute = parts.find((p) => p.type === 'minute')?.value;
                if (!hour || !minute) {
                    return null;
                }
                return `${hour}:${minute}`;
            } catch (e) {
                return null;
            }
        };

        const applyWorkshopDateMin = () => {
            if (!workshopDateField) {
                return;
            }
            const tzName = selectedTimezoneName() || 'UTC';
            const today = todayYmdInTimeZone(tzName);
            if (!today) {
                return;
            }
            workshopDateField.setAttribute('min', today);

            if (workshopDateField.value && workshopDateField.value < today) {
                workshopDateField.value = today;
                workshopDateField.dispatchEvent(new Event('change', { bubbles: true }));
            }
        };

        applyWorkshopDateMin();
        if (timezoneField) {
            timezoneField.addEventListener('change', applyWorkshopDateMin);
        }

        const toggleValidState = (field) => {
            if (!field) {
                return;
            }
            if (field.value && field.value.trim() !== '') {
                field.classList.add('is-valid');
            } else {
                field.classList.remove('is-valid');
            }
        };

        const updateCoachDetails = () => {
            const selected = coachSelect?.selectedOptions?.[0];
            const bio = selected?.getAttribute('data-bio') || '';
            const specialities = selected?.getAttribute('data-specialities') || '';
            if (coachBio) {
                coachBio.value = bio;
            }
            if (coachSpecialities) {
                coachSpecialities.value = specialities;
            }
            toggleValidState(coachBio);
            toggleValidState(coachSpecialities);
        };

        if (coachSelect) {
            coachSelect.addEventListener('change', updateCoachDetails);
            updateCoachDetails();
        }

        const startTimeField = document.getElementById('start_time');
        const endTimeField = document.getElementById('end_time');
        const durationField = document.getElementById('duration_minutes');

        const setDisabled = (field, disabled) => {
            if (!field) {
                return;
            }
            field.disabled = disabled;
        };

        const applyScheduleFieldEnablement = () => {
            // Date/time fields must remain editable by default.
            // Timezone/date only affects computed min constraints, not whether the user can input values.
            setDisabled(workshopDateField, false);
            setDisabled(startTimeField, false);
            setDisabled(endTimeField, false);
        };

        const pad2 = (value) => String(value).padStart(2, '0');
        const minutesToTime = (totalMinutes) => {
            const hours = Math.floor(totalMinutes / 60);
            const minutes = totalMinutes % 60;
            return `${pad2(hours)}:${pad2(minutes)}`;
        };

        const timeToMinutes = (timeStr) => {
            if (!timeStr) {
                return null;
            }
            const hhmm = String(timeStr).slice(0, 5);
            if (!/^\d{2}:\d{2}$/.test(hhmm)) {
                return null;
            }
            const [h, m] = hhmm.split(':').map((v) => parseInt(v, 10));
            if (Number.isNaN(h) || Number.isNaN(m)) {
                return null;
            }
            return h * 60 + m;
        };

        const applyTimeMinsForToday = () => {
            if (!timezoneField || !workshopDateField || !startTimeField || !endTimeField) {
                return;
            }

            const tzName = selectedTimezoneName();
            if (tzName === '') {
                startTimeField.removeAttribute('min');
                endTimeField.removeAttribute('min');
                return;
            }

            const selectedDate = String(workshopDateField.value || '').trim();
            const today = todayYmdInTimeZone(tzName);
            const nowHm = nowTimeHmInTimeZone(tzName);
            if (!today || !nowHm) {
                return;
            }

            if (selectedDate !== '' && selectedDate === today) {
                startTimeField.setAttribute('min', nowHm);

                const startMinutes = timeToMinutes(startTimeField.value);
                const nowMinutes = timeToMinutes(nowHm);
                if (startMinutes !== null && nowMinutes !== null && startMinutes < nowMinutes) {
                    setFieldError(startTimeField, 'Workshop start time cannot be in the past for today.');
                    startTimeField.value = nowHm;
                    startTimeField.dispatchEvent(new Event('change', { bubbles: true }));
                }

                const effectiveStart = timeToMinutes(startTimeField.value) ?? nowMinutes;
                endTimeField.setAttribute('min', minutesToTime(effectiveStart));

                const endMinutes = timeToMinutes(endTimeField.value);
                if (endMinutes !== null && effectiveStart !== null && endMinutes < effectiveStart) {
                    setFieldError(endTimeField, 'The end time must be later than the start time.');
                    endTimeField.value = minutesToTime(effectiveStart);
                    endTimeField.dispatchEvent(new Event('change', { bubbles: true }));
                }
                return;
            }

            startTimeField.removeAttribute('min');
            endTimeField.removeAttribute('min');
        };

        const updateEndTimeFromDuration = () => {
            if (!startTimeField || !endTimeField || !durationField) {
                return;
            }

            const startMinutes = timeToMinutes(startTimeField.value);
            const durationMinutes = parseInt(durationField.value, 10);

            if (startMinutes === null || Number.isNaN(durationMinutes) || durationMinutes < 1) {
                return;
            }

            const endMinutes = startMinutes + durationMinutes;
            if (endMinutes > (23 * 60 + 59)) {
                return;
            }

            endTimeField.value = minutesToTime(endMinutes);
            endTimeField.dispatchEvent(new Event('change', { bubbles: true }));
        };

        const getInvalidFeedbackEl = (field) => {
            const container = field.closest('.col-12, .col-6, .col-4, .col-3');
            if (!container) {
                return null;
            }
            return container.querySelector('.invalid-feedback');
        };

        const setFieldError = (field, message) => {
            const errorEl = getInvalidFeedbackEl(field);
            field.classList.add('is-invalid');
            if (errorEl) {
                errorEl.textContent = message || '';
                errorEl.classList.add('d-block');
            }
        };

        const clearFieldError = (field) => {
            const errorEl = getInvalidFeedbackEl(field);
            field.classList.remove('is-invalid');
            if (errorEl) {
                errorEl.textContent = '';
                errorEl.classList.remove('d-block');
            }
        };

        const getFieldErrorText = (field) => {
            const errorEl = getInvalidFeedbackEl(field);
            if (!errorEl) {
                return '';
            }
            return String(errorEl.textContent || '').trim();
        };

        let isDurationMismatch = false;
        let isScheduleRequiredMissing = false;

        const validateRequiredFieldUi = (field, message) => {
            if (!field) {
                return false;
            }
            if (!field.value || String(field.value).trim() === '') {
                setFieldError(field, message);
                return true;
            }
            const currentError = getFieldErrorText(field);
            if (currentError === '' || currentError === message) {
                clearFieldError(field);
            }
            return false;
        };

        const validateScheduleRequiredUi = () => {
            const dateMissing = validateRequiredFieldUi(workshopDateField, 'Workshop date is required.');
            const startMissing = validateRequiredFieldUi(startTimeField, 'Workshop start time is required.');
            const endMissing = validateRequiredFieldUi(endTimeField, 'Workshop end time is required.');
            isScheduleRequiredMissing = dateMissing || startMissing || endMissing;
        };

        const validateDurationMatchesUi = () => {
            if (!startTimeField || !endTimeField || !durationField) {
                return;
            }

            const startMinutes = timeToMinutes(startTimeField.value);
            const endMinutes = timeToMinutes(endTimeField.value);
            const durationMinutes = parseInt(durationField.value, 10);

            if (startMinutes === null || endMinutes === null || Number.isNaN(durationMinutes) || durationMinutes < 1) {
                isDurationMismatch = false;
                return;
            }

            const diff = endMinutes - startMinutes;
            if (diff !== durationMinutes) {
                isDurationMismatch = true;
                setFieldError(endTimeField, 'End time must match the selected duration.');
                return;
            }

            isDurationMismatch = false;
            clearFieldError(endTimeField);
        };

        const clearInvalidIfHasValue = (field) => {
            if (!field) {
                return;
            }
            const value = String(field.value || '').trim();
            if (value === '') {
                return;
            }
            clearFieldError(field);
        };

        const clearJqueryValidationArtifactsIfValid = (field) => {
            if (!field) {
                return;
            }

            const value = String(field.value || '').trim();
            if (value === '') {
                return;
            }

            field.classList.remove('is-invalid');
            field.classList.remove('error');
            field.removeAttribute('aria-invalid');

            const byIdLabel = document.getElementById(`${field.id}-error`);
            if (byIdLabel) {
                byIdLabel.remove();
            }

            const byNameLabel = form.querySelector(`label.error[for="${field.id}"]`);
            if (byNameLabel) {
                byNameLabel.remove();
            }

            const inputGroup = field.closest('.input-group');
            if (inputGroup) {
                inputGroup.classList.remove('is-invalid');
                inputGroup.classList.remove('error');
            }

            // Select2/error decorations can live on sibling container, not on the native <select>.
            const select2Container = field.nextElementSibling;
            if (select2Container?.classList?.contains('select2')) {
                const selection = select2Container.querySelector('.select2-selection');
                selection?.classList.remove('is-invalid');
                selection?.classList.remove('error');
                selection?.removeAttribute('aria-invalid');
            }
        };

        const revalidateWithJqueryValidator = (field) => {
            if (!field) {
                return true;
            }

            const $ = window.jQuery;
            if (!$?.fn?.valid) {
                return true;
            }

            const validator = $(form).data('validator');
            if (!validator || typeof validator.element !== 'function') {
                return true;
            }

            return validator.element(field);
        };

        const forceSelectVisualStateFromValue = (field) => {
            if (!field) {
                return;
            }

            const hasValue = String(field.value || '').trim() !== '';
            if (hasValue) {
                field.classList.remove('is-invalid', 'error');
                field.classList.add('is-valid');
                field.removeAttribute('aria-invalid');
            } else {
                field.classList.remove('is-valid');
            }

            const inputGroup = field.closest('.input-group');
            if (inputGroup) {
                if (hasValue) {
                    inputGroup.classList.remove('is-invalid', 'error');
                    inputGroup.classList.add('is-valid');
                } else {
                    inputGroup.classList.remove('is-valid');
                }
            }

            const select2Container = field.nextElementSibling;
            if (select2Container?.classList?.contains('select2')) {
                const selection = select2Container.querySelector('.select2-selection');
                if (selection) {
                    if (hasValue) {
                        selection.classList.remove('is-invalid', 'error');
                        selection.classList.add('is-valid');
                        selection.removeAttribute('aria-invalid');
                    } else {
                        selection.classList.remove('is-valid');
                    }
                }
            }
        };

        const normalizeSelectValidationState = (field) => {
            clearInvalidIfHasValue(field);
            clearJqueryValidationArtifactsIfValid(field);
            const isValid = revalidateWithJqueryValidator(field);
            if (isValid) {
                clearJqueryValidationArtifactsIfValid(field);
                forceSelectVisualStateFromValue(field);
            }
        };

        const normalizePrimaryDropdowns = () => {
            normalizeSelectValidationState(document.getElementById('category_id'));
            normalizeSelectValidationState(document.getElementById('coach_id'));
            normalizeSelectValidationState(document.getElementById('timezone_id'));
        };

        const categoryField = document.getElementById('category_id');
        if (categoryField) {
            categoryField.addEventListener('change', () => normalizeSelectValidationState(categoryField));
            categoryField.addEventListener('input', () => normalizeSelectValidationState(categoryField));
            categoryField.addEventListener('blur', () => normalizeSelectValidationState(categoryField));
        }
        if (timezoneField) {
            timezoneField.addEventListener('change', () => normalizeSelectValidationState(timezoneField));
            timezoneField.addEventListener('input', () => normalizeSelectValidationState(timezoneField));
            timezoneField.addEventListener('blur', () => normalizeSelectValidationState(timezoneField));
            timezoneField.addEventListener('change', () => {
                // Timezone change should never make already-selected dropdowns appear invalid.
                window.setTimeout(normalizePrimaryDropdowns, 0);
                window.setTimeout(normalizePrimaryDropdowns, 80);
            });
        }

        if (startTimeField) {
            startTimeField.addEventListener('change', updateEndTimeFromDuration);
            startTimeField.addEventListener('change', validateDurationMatchesUi);
            startTimeField.addEventListener('input', validateDurationMatchesUi);
            startTimeField.addEventListener('change', () => {
                validateRequiredFieldUi(startTimeField, 'Workshop start time is required.');
            });
            startTimeField.addEventListener('input', () => {
                validateRequiredFieldUi(startTimeField, 'Workshop start time is required.');
            });
            startTimeField.addEventListener('change', applyTimeMinsForToday);
            startTimeField.addEventListener('input', applyTimeMinsForToday);
        }
        if (durationField) {
            durationField.addEventListener('change', updateEndTimeFromDuration);
            durationField.addEventListener('input', updateEndTimeFromDuration);
            durationField.addEventListener('change', validateDurationMatchesUi);
            durationField.addEventListener('input', validateDurationMatchesUi);
        }
        if (endTimeField) {
            endTimeField.addEventListener('change', validateDurationMatchesUi);
            endTimeField.addEventListener('input', validateDurationMatchesUi);
            endTimeField.addEventListener('change', () => {
                validateRequiredFieldUi(endTimeField, 'Workshop end time is required.');
            });
            endTimeField.addEventListener('input', () => {
                validateRequiredFieldUi(endTimeField, 'Workshop end time is required.');
            });
            endTimeField.addEventListener('change', applyTimeMinsForToday);
            endTimeField.addEventListener('input', applyTimeMinsForToday);
        }
        if (workshopDateField) {
            workshopDateField.addEventListener('change', () => {
                validateRequiredFieldUi(workshopDateField, 'Workshop date is required.');
            });
            workshopDateField.addEventListener('input', () => {
                validateRequiredFieldUi(workshopDateField, 'Workshop date is required.');
            });
            workshopDateField.addEventListener('change', applyScheduleFieldEnablement);
            workshopDateField.addEventListener('change', applyTimeMinsForToday);
        }
        if (timezoneField) {
            timezoneField.addEventListener('change', applyScheduleFieldEnablement);
            timezoneField.addEventListener('change', applyTimeMinsForToday);
        }

        applyScheduleFieldEnablement();
        applyTimeMinsForToday();

        [coachBio, coachSpecialities].forEach((field) => {
            if (!field) {
                return;
            }
            field.addEventListener('focus', () => {
                updateCoachDetails();
            });
        });

        const cancelBtn = document.getElementById('cancel-btn');
        if (cancelBtn) {
            cancelBtn.addEventListener('click', () => {
                if (cancelBtn.disabled) {
                    return;
                }
                const href = cancelBtn.getAttribute('data-href');
                if (href) {
                    window.location.href = href;
                }
            });
        }

        const blockSubmitIfCustomScheduleInvalid = (event) => {
            clearInvalidIfHasValue(document.getElementById('category_id'));
            clearInvalidIfHasValue(document.getElementById('coach_id'));
            clearInvalidIfHasValue(document.getElementById('timezone_id'));
            clearJqueryValidationArtifactsIfValid(document.getElementById('category_id'));
            clearJqueryValidationArtifactsIfValid(document.getElementById('coach_id'));
            clearJqueryValidationArtifactsIfValid(document.getElementById('timezone_id'));
            normalizePrimaryDropdowns();

            validateScheduleRequiredUi();
            validateDurationMatchesUi();
            if (!isScheduleRequiredMissing && !isDurationMismatch) {
                return false;
            }
            event.preventDefault();
            event.stopImmediatePropagation();
            if (isScheduleRequiredMissing) {
                workshopDateField?.focus();
            } else {
                endTimeField?.focus();
            }
            return true;
        };

        const blockSubmitIfJqueryFormInvalid = (event) => {
            const $ = window.jQuery;
            if (!$?.fn?.valid) {
                return false;
            }
            const validator = $(form).data('validator');
            if (!validator || typeof validator.form !== 'function') {
                return false;
            }
            if (validator.form()) {
                return false;
            }
            event.preventDefault();
            event.stopImmediatePropagation();
            normalizePrimaryDropdowns();
            return true;
        };

        form.addEventListener('submit', (event) => {
            if (isProgrammaticSubmit) {
                return;
            }

            const saveBtn = document.getElementById('save-btn');
            const spinner = saveBtn?.querySelector('.spinner-border');

            if (blockSubmitIfCustomScheduleInvalid(event)) {
                return;
            }
            if (blockSubmitIfJqueryFormInvalid(event)) {
                return;
            }

            if (saveBtn) {
                saveBtn.disabled = true;
            }
            if (cancelBtn) {
                cancelBtn.disabled = true;
                cancelBtn.classList.add('disabled');
            }
            if (spinner) {
                spinner.classList.remove('d-none');
            }
            lockFormUi(true);

            // Ensure submit continues even when plugin handlers leave stale state.
            event.preventDefault();
            isProgrammaticSubmit = true;
            form.submit();
        });
    }());

    // Recording upload popup message (admin will receive email when done)
    (function bindRecordingUploadPopup() {
        const recordingForm = document.querySelector('form[data-recording-upload-form="1"]');
        if (!recordingForm) {
            return;
        }

        const uploadBtn = document.getElementById('recording-upload-btn');
        const progressWrapper = document.getElementById('recording-upload-progress-wrapper');
        const progressBar = document.getElementById('recording-upload-progress-bar');
        const progressMessage = document.getElementById('recording-upload-message');
        const inProgressMessage = recordingForm.getAttribute('data-upload-in-progress-message') || '';
        const failedMessage = recordingForm.getAttribute('data-upload-failed-message')
            || 'Something went wrong while uploading. Please try again.';
        const successRedirectUrl = recordingForm.getAttribute('data-success-redirect-url') || window.location.href;
        let uploadInProgress = false;

        const setProgressMessageState = (state) => {
            if (!progressMessage) {
                return;
            }
            progressMessage.classList.remove('alert-warning', 'alert-success', 'alert-danger');
            progressMessage.classList.add(`alert-${state}`);
        };

        const parseJsonSafe = async (response) => {
            try {
                return await response.json();
            } catch (error) {
                return {};
            }
        };

        const throwIfNotOkJson = (response, payload, defaultMessage) => {
            if (response.ok) {
                return;
            }
            if (response.status === 419) {
                throw new Error('Session expired. Please refresh the page and login again.');
            }
            throw new Error(payload.message || defaultMessage);
        };

        const readRecordingUploadContext = () => {
            const initiateUrl = recordingForm.getAttribute('data-initiate-url') || '';
            const completeUrl = recordingForm.getAttribute('data-complete-url') || '';
            const tokenInput = recordingForm.querySelector('input[name="_token"]');
            const csrfToken = tokenInput?.value ?? '';
            const fileInput = document.getElementById('recording_file');
            const file = fileInput?.files?.[0] ?? null;

            return { initiateUrl, completeUrl, csrfToken, file };
        };

        const isUploadContextValid = (ctx) => Boolean(
            ctx.initiateUrl && ctx.completeUrl && ctx.csrfToken && ctx.file,
        );

        const showRecordingUploadStarted = () => {
            if (uploadBtn) {
                uploadBtn.disabled = true;
            }
            if (progressWrapper) {
                progressWrapper.classList.remove('d-none');
            }
            if (progressMessage && inProgressMessage) {
                progressMessage.textContent = inProgressMessage;
            }
            setProgressMessageState('warning');
            if (progressBar) {
                progressBar.value = 0;
                progressBar.setAttribute('aria-valuetext', '0% complete');
            }
        };

        const showS3UploadFailed = (message) => {
            if (progressWrapper) {
                progressWrapper.classList.remove('d-none');
            }
            if (progressMessage) {
                progressMessage.textContent = message;
            }
            setProgressMessageState('danger');
            if (progressBar) {
                progressBar.value = 0;
                progressBar.setAttribute('aria-valuetext', 'Upload failed');
            }
        };

        const updateRecordingProgressBar = (uploadedBytes, totalSize) => {
            if (!progressBar) {
                return;
            }
            const percent = Math.min(100, Math.round((uploadedBytes / totalSize) * 100));
            progressBar.value = percent;
            progressBar.setAttribute('aria-valuetext', `${percent}% complete`);
        };

        const putPartToS3 = async (url, chunk, contentType) => {
            try {
                return await fetch(url, {
                    method: 'PUT',
                    mode: 'cors',
                    headers: {
                        'Content-Type': contentType || 'application/octet-stream',
                    },
                    body: chunk,
                });
            } catch (error) {
                throw new Error(
                    'Unable to upload part to S3 (Failed to fetch). Check S3 CORS policy and network.',
                );
            }
        };

        const uploadOneRecordingPart = async (part, partSize, file) => {
            const partNumber = Number(part.part_number);
            const url = String(part.url || '');
            if (!partNumber || !url) {
                throw new Error('Invalid upload part data.');
            }

            const start = (partNumber - 1) * partSize;
            const end = Math.min(start + partSize, file.size);
            const chunk = file.slice(start, end);
            const partResponse = await putPartToS3(url, chunk, file.type);

            if (!partResponse.ok) {
                throw new Error(`Failed uploading part ${partNumber}.`);
            }

            const etag = (partResponse.headers.get('ETag') || '').replace(/"/g, '');
            if (!etag) {
                throw new Error(`Missing ETag for part ${partNumber}.`);
            }

            return { part_number: partNumber, etag, chunkSize: chunk.size };
        };

        const uploadAllRecordingParts = async (signedParts, partSize, file) => {
            const uploadedParts = [];
            let uploadedBytes = 0;

            for (const part of signedParts) {
                const { part_number: partNumber, etag, chunkSize } = await uploadOneRecordingPart(
                    part,
                    partSize,
                    file,
                );
                uploadedParts.push({ part_number: partNumber, etag });
                uploadedBytes += chunkSize;
                updateRecordingProgressBar(uploadedBytes, file.size);
            }

            return uploadedParts;
        };

        const initiateRecordingMultipart = async (ctx) => {
            const { initiateUrl, csrfToken, file } = ctx;
            const initResponse = await fetch(initiateUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({
                    file_name: file.name,
                    content_type: file.type || 'application/octet-stream',
                    file_size: file.size,
                }),
            });

            const initPayload = await parseJsonSafe(initResponse);
            throwIfNotOkJson(initResponse, initPayload, 'Unable to start upload.');

            return initPayload;
        };

        const completeRecordingMultipart = async (ctx, initPayload, uploadedParts) => {
            const { completeUrl, csrfToken } = ctx;
            const completeResponse = await fetch(completeUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({
                    upload_id: String(initPayload.upload_id || ''),
                    key: String(initPayload.key || ''),
                    parts: uploadedParts,
                }),
            });

            const completePayload = await parseJsonSafe(completeResponse);
            throwIfNotOkJson(completeResponse, completePayload, 'Unable to complete upload.');

            return completePayload;
        };

        const handleRecordingUploadError = (error) => {
            if (uploadBtn) {
                uploadBtn.disabled = false;
            }
            if (error instanceof Error && error.message.includes('Session expired')) {
                showS3UploadFailed(error.message);
                return;
            }
            showS3UploadFailed(failedMessage);
        };

        const isS3PartUploadFetchError = (error) => (
            error instanceof Error
            && error.message.includes('Unable to upload part to S3 (Failed to fetch)')
        );

        const unloadHandler = (event) => {
            if (!uploadInProgress) {
                return;
            }
            event.preventDefault();
            event.returnValue = '';
        };

        recordingForm.addEventListener('submit', async (event) => {
            event.preventDefault();

            const ctx = readRecordingUploadContext();
            if (!isUploadContextValid(ctx)) {
                showS3UploadFailed('Recording file is required.');
                return;
            }

            uploadInProgress = true;
            window.addEventListener('beforeunload', unloadHandler);
            showRecordingUploadStarted();

            try {
                const initPayload = await initiateRecordingMultipart(ctx);
                const partSize = Number(initPayload.part_size || 0);
                const signedParts = Array.isArray(initPayload.parts) ? initPayload.parts : [];

                if (partSize <= 0 || signedParts.length === 0) {
                    throw new Error('Invalid upload initialization response.');
                }

                const uploadedParts = await uploadAllRecordingParts(signedParts, partSize, ctx.file);
                const completePayload = await completeRecordingMultipart(ctx, initPayload, uploadedParts);

                if (progressMessage) {
                    progressMessage.textContent = completePayload.message || 'Upload completed successfully.';
                }
                setProgressMessageState('success');
                if (progressBar) {
                    progressBar.value = 100;
                    progressBar.setAttribute('aria-valuetext', '100% complete');
                }
                window.setTimeout(() => {
                    window.location.assign(successRedirectUrl);
                }, 1000);
            } catch (error) {
                if (isS3PartUploadFetchError(error)) {
                    showS3UploadFailed(failedMessage);
                    if (uploadBtn) {
                        uploadBtn.disabled = false;
                    }
                    return;
                }
                handleRecordingUploadError(error);
            } finally {
                uploadInProgress = false;
                window.removeEventListener('beforeunload', unloadHandler);
            }
        });
    }());
});
