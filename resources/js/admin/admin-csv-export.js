// resources/js/admin/admin-csv-export.js
import $ from 'jquery';

/**
 * Bind a click handler that navigates to the CSV export URL with optional query params.
 *
 * @param {object} options
 * @param {string} options.buttonSelector
 * @param {string} options.exportUrl
 * @param {() => Record<string, string>} options.getParams
 * @return {void}
 */
export function bindAdminCsvExportButton(options) {
    const buttonSelector = String(options.buttonSelector ?? '');
    const exportUrl = String(options.exportUrl ?? '');
    const getParams = options.getParams;

    if (buttonSelector === '' || exportUrl === '' || typeof getParams !== 'function') {
        return;
    }

    const $btn = $(buttonSelector);
    if ($btn.length === 0) {
        return;
    }

    $btn.on('click', function () {
        const raw = getParams();
        const params = new URLSearchParams();
        if (raw && typeof raw === 'object') {
            Object.keys(raw).forEach(function (key) {
                params.set(key, String(raw[key] ?? ''));
            });
        }
        const qs = params.toString();
        window.location.href = qs ? exportUrl + '?' + qs : exportUrl;
    });
}
