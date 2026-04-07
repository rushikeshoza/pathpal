// resources/js/admin/front-user-index.js
import $ from 'jquery';
import { bindAdminCsvExportButton } from './admin-csv-export';

/**
 * Front-user listing: filters, export, and dependent state/city dropdowns.
 * Loaded as a Vite module so jQuery runs after the admin bundle (inline scripts run too early).
 */
$(function () {
    const $cfg = $('#front-user-filter-config');
    if ($cfg.length === 0) {
        return;
    }

    const exportUrl = String($cfg.data('exportUrl') ?? '');
    const getStatesUrlTemplate = String($cfg.data('getStatesUrl') ?? '');
    const getCitiesUrlTemplate = String($cfg.data('getCitiesUrl') ?? '');
    const transAll = String($cfg.data('transAll') ?? 'All');
    const transLoading = String($cfg.data('transLoading') ?? 'Loading...');
    const transDateRangeInvalid = String(
        $cfg.data('transDateRangeInvalid') ?? $cfg.attr('data-trans-date-range-invalid') ?? ''
    );

    const $registeredFrom = $('#filter-registered-from');
    const $registeredTo = $('#filter-registered-to');
    const $dateRangeError = $('#filter-registration-date-error');

    /**
     * @return {void}
     */
    const clearDateRangeError = function () {
        $registeredFrom.removeClass('is-invalid');
        $registeredTo.removeClass('is-invalid');
        $dateRangeError.addClass('d-none').text('');
    };

    /**
     * @return {void}
     */
    const syncRegistrationDateRange = function () {
        const fromVal = String($registeredFrom.val() ?? '').trim();
        const toVal = String($registeredTo.val() ?? '').trim();

        if (fromVal !== '') {
            $registeredTo.attr('min', fromVal);
        } else {
            $registeredTo.removeAttr('min');
        }

        if (toVal !== '') {
            $registeredFrom.attr('max', toVal);
        } else {
            $registeredFrom.removeAttr('max');
        }

        if (fromVal !== '' && toVal !== '' && toVal < fromVal) {
            $registeredTo.val(fromVal);
        }

        clearDateRangeError();
    };

    /**
     * @return {boolean}
     */
    const isRegistrationDateRangeValid = function () {
        const fromVal = String($registeredFrom.val() ?? '').trim();
        const toVal = String($registeredTo.val() ?? '').trim();
        if (fromVal === '' || toVal === '') {
            return true;
        }
        return toVal >= fromVal;
    };

    $registeredFrom.on('change', syncRegistrationDateRange);
    $registeredTo.on('change', syncRegistrationDateRange);
    syncRegistrationDateRange();

    /**
     * Open the native date picker when clicking anywhere on the field (not only the calendar icon).
     *
     * @param {HTMLInputElement} el
     * @return {void}
     */
    const openDatePickerIfSupported = function (el) {
        if (typeof el.showPicker !== 'function' || el.disabled) {
            return;
        }
        try {
            el.showPicker();
        } catch {
            // Some browsers block programmatic showPicker(); native behavior still applies.
        }
    };

    [$registeredFrom.get(0), $registeredTo.get(0)].forEach(function (el) {
        if (!el) {
            return;
        }
        el.addEventListener('click', function () {
            openDatePickerIfSupported(el);
        });
    });

    /**
     * Yajra/DataTables init may run after this module; wait until the table is a DataTable.
     *
     * @param {JQuery} $table
     * @param {() => void} callback
     * @param {number} attempts
     * @return {void}
     */
    const whenDataTableReady = function ($table, callback, attempts = 0) {
        if ($table.length === 0 || attempts > 200) {
            return;
        }
        if (typeof $.fn.DataTable !== 'function' || !$.fn.DataTable.isDataTable($table)) {
            window.setTimeout(function () {
                whenDataTableReady($table, callback, attempts + 1);
            }, 50);
            return;
        }
        callback();
    };

    const $frontUserTable = $('#front-user-table');

    bindAdminCsvExportButton({
        buttonSelector: '#export-btn',
        exportUrl: exportUrl,
        getParams: function () {
            return {
                subscription_status: String($('#filter-subscription-status').val() ?? ''),
                country: String($('#filter-country').val() ?? ''),
                state: String($('#filter-state').val() ?? ''),
                city: String($('#filter-city').val() ?? ''),
                registered_from: String($('#filter-registered-from').val() ?? ''),
                registered_to: String($('#filter-registered-to').val() ?? ''),
                user_type: String($('#filter-user-type').val() ?? ''),
            };
        },
    });

    whenDataTableReady($frontUserTable, function () {
        $frontUserTable.on('preXhr.dt', function (e, settings, data) {
            data.subscription_status = $('#filter-subscription-status').val();
            data.country = $('#filter-country').val();
            data.state = $('#filter-state').val();
            data.city = $('#filter-city').val();
            data.registered_from = $('#filter-registered-from').val();
            data.registered_to = $('#filter-registered-to').val();
            data.user_type = $('#filter-user-type').val();
        });

        $('#filter-apply').on('click', function () {
            syncRegistrationDateRange();
            if (!isRegistrationDateRangeValid()) {
                $registeredFrom.addClass('is-invalid');
                $registeredTo.addClass('is-invalid');
                $dateRangeError
                    .removeClass('d-none')
                    .text(transDateRangeInvalid || 'Invalid date range.');
                return;
            }
            clearDateRangeError();
            $frontUserTable.DataTable().ajax.reload();
        });

        $('#filter-reset').on('click', function () {
            $('#filter-subscription-status').val('');
            $('#filter-country').val('');
            $('#filter-state').val('');
            $('#filter-city').val('');
            $('#filter-registered-from').val('');
            $('#filter-registered-to').val('');
            $('#filter-user-type').val('');
            $registeredFrom.removeAttr('max');
            $registeredTo.removeAttr('min');
            clearDateRangeError();
            syncRegistrationDateRange();
            $frontUserTable.DataTable().ajax.reload();
        });
    });

    $(document).on('change', '#filter-country', function () {
        const countryId = String($(this).val() ?? '');
        if (countryId === '') {
            $('#filter-state').html('<option value="">' + transAll + '</option>');
            $('#filter-city').html('<option value="">' + transAll + '</option>');
            return;
        }

        $('#filter-state').html('<option>' + transLoading + '</option>');
        $('#filter-city').html('<option value="">' + transAll + '</option>');

        const url = getStatesUrlTemplate.replace('__COUNTRY__', countryId);
        $.get(url, function (data) {
            let options = '<option value="">' + transAll + '</option>';
            data.forEach(function (state) {
                options += '<option value="' + state.uuid + '">' + state.name + '</option>';
            });
            $('#filter-state').html(options);
        });
    });

    $(document).on('change', '#filter-state', function () {
        const stateId = String($(this).val() ?? '');
        if (stateId === '') {
            $('#filter-city').html('<option value="">' + transAll + '</option>');
            return;
        }

        $('#filter-city').html('<option>' + transLoading + '</option>');

        const url = getCitiesUrlTemplate.replace('__STATE__', stateId);
        $.get(url, function (data) {
            let options = '<option value="">' + transAll + '</option>';
            data.forEach(function (city) {
                options += '<option value="' + city.uuid + '">' + city.name + '</option>';
            });
            $('#filter-city').html(options);
        });
    });
});
