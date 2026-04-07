/**
 * Load axios for all frontend requests and attach default headers.
 */
import axios from 'axios';

window.axios = axios;

const csrfToken = document.head.querySelector('meta[name="csrf-token"]')?.content;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
window.axios.defaults.headers.common.Accept = 'application/json';

if (csrfToken) {
    window.axios.defaults.headers.common['X-CSRF-TOKEN'] = csrfToken;
}

/**
 * Ensure jQuery Ajax requests include CSRF + XHR headers.
 * Some vendor scripts (e.g. jsvalidation) still rely on jQuery Ajax.
 */
const applyJqueryAjaxDefaults = () => {
    const $ = window.jQuery || window.$;
    if (!$ || typeof $.ajaxSetup !== 'function') {
        return false;
    }
    $.ajaxSetup({
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            ...(csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {}),
        },
    });
    return true;
};

if (!applyJqueryAjaxDefaults()) {
    window.setTimeout(applyJqueryAjaxDefaults, 0);
}
