// resources/js/admin/mood-history-index.js
import $ from 'jquery';
import { bindAdminCsvExportButton } from './admin-csv-export';

/**
 * Open the native date picker when the user clicks anywhere on the field (not only the icon).
 *
 * @param {string} selector
 * @return void
 */
function bindFullyClickableDateInput(selector) {
    const input = document.querySelector(selector);
    if (!(input instanceof HTMLInputElement) || input.type !== 'date') {
        return;
    }

    input.addEventListener('click', () => {
        if (typeof input.showPicker !== 'function') {
            return;
        }

        try {
            input.showPicker();
        } catch {
            // showPicker can throw if blocked or unsupported in edge cases
        }
    });
}

/**
 * Mood History listing: CSV export uses current filter field values (same as listing query).
 */
$(function () {
    const $cfg = $('#mood-history-page-config');
    if ($cfg.length === 0) {
        return;
    }

    const exportUrl = String($cfg.data('exportUrl') ?? '');

    bindAdminCsvExportButton({
        buttonSelector: '#mood-history-export-btn',
        exportUrl: exportUrl,
        getParams: function () {
            return {
                workplace_id: String($('#filter-workplace').val() ?? ''),
                mood: String($('#filter-mood').val() ?? ''),
                start_date: String($('#filter-start-date').val() ?? ''),
                end_date: String($('#filter-end-date').val() ?? ''),
            };
        },
    });

    bindFullyClickableDateInput('#filter-start-date');
    bindFullyClickableDateInput('#filter-end-date');
});
