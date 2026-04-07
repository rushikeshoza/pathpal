/**
 * Workplace CSV import: POST via fetch, then show queued notice (no status polling).
 */
(() => {
    const configEl = document.getElementById('workplace-employees-import-config');
    const raw = configEl?.textContent?.trim() ?? '';
    let cfg = { strings: {} };
    try {
        cfg = raw ? JSON.parse(raw) : cfg;
    } catch {
        cfg = { strings: {} };
    }

    const form = document.getElementById('workplace-employees-csv-import-form');
    if (!form) {
        return;
    }

    const csrf =
        document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    const els = {
        file: document.getElementById('csv_file'),
        submit: document.getElementById('csv-import-submit'),
        resultPanel: document.getElementById('csv-import-result-panel'),
    };

    const AUTO_DISMISS_MS = 10000;
    let resultAutoDismissTimerId = null;

    const str = (key, params = {}) => {
        let s = cfg.strings[key] || key;
        Object.entries(params).forEach(([k, v]) => {
            s = s.split(`:${k}`).join(String(v));
        });
        return s;
    };

    const escapeHtml = (text) => {
        const d = document.createElement('div');
        d.textContent = text;
        return d.innerHTML;
    };

    const setBusy = (busy) => {
        if (els.file) {
            els.file.disabled = busy;
        }
        if (els.submit) {
            els.submit.disabled = busy;
        }
    };

    const clearCsvFileServerRenderedErrors = () => {
        if (!els.file) {
            return;
        }
        els.file.classList.remove('is-invalid');
        const scope = els.file.closest('.mb-3') ?? els.file.parentElement;
        scope?.querySelectorAll('.invalid-feedback').forEach((node) => {
            node.remove();
        });
    };

    const showCsvFileInlineError = (message) => {
        if (!els.file) {
            return;
        }

        const msg = (typeof message === 'string' && message.trim() !== '')
            ? message.trim()
            : str('poll_failed');

        clearCsvFileServerRenderedErrors();
        els.file.classList.add('is-invalid');

        const scope = els.file.closest('.mb-3') ?? els.file.parentElement;
        if (!scope) {
            return;
        }

        const div = document.createElement('div');
        div.className = 'invalid-feedback';
        div.textContent = msg;
        scope.appendChild(div);
    };

    const clearResultAutoDismiss = () => {
        if (resultAutoDismissTimerId !== null) {
            window.clearTimeout(resultAutoDismissTimerId);
            resultAutoDismissTimerId = null;
        }
    };

    const hideResultPanel = () => {
        clearResultAutoDismiss();
        if (els.resultPanel) {
            els.resultPanel.classList.add('d-none');
            els.resultPanel.innerHTML = '';
        }
    };

    /**
     * Same dismiss markup as admin/layouts/partials/notification.blade.php (data-bs-dismiss).
     * Auto-hide uses the same 10s delay as frontend initializeFlashAutoDismiss() in app.js.
     */
    const showResultHtml = (html, variant) => {
        clearResultAutoDismiss();
        els.resultPanel?.classList.remove('d-none');
        if (!els.resultPanel) {
            return;
        }
        const aria = escapeHtml(str('dismiss_aria'));
        els.resultPanel.innerHTML = `
            <div class="alert alert-${variant} alert-dismissible fade show" role="alert">
                ${html}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="${aria}"></button>
            </div>`;
        const alertEl = els.resultPanel.querySelector('.alert');
        alertEl?.addEventListener(
            'closed.bs.alert',
            () => {
                clearResultAutoDismiss();
                if (els.resultPanel) {
                    els.resultPanel.classList.add('d-none');
                    els.resultPanel.innerHTML = '';
                }
            },
            { once: true },
        );
        resultAutoDismissTimerId = window.setTimeout(() => {
            resultAutoDismissTimerId = null;
            hideResultPanel();
        }, AUTO_DISMISS_MS);
    };

    const showValidationOrGenericError = async (res) => {
        setBusy(false);
        const data = await res.json().catch(() => ({}));
        const errs = data.errors && typeof data.errors === 'object' ? data.errors : {};
        const lines = [];
        const seen = new Set();
        Object.values(errs).forEach((arr) => {
            if (Array.isArray(arr)) {
                arr.forEach((line) => {
                    const s = String(line);
                    if (!seen.has(s)) {
                        seen.add(s);
                        lines.push(s);
                    }
                });
            }
        });
        let inner = '';
        if (lines.length > 0) {
            lines.forEach((line) => {
                inner += `<div>${escapeHtml(line)}</div>`;
            });
        } else if (data.message) {
            inner = `<p class="mb-2">${escapeHtml(String(data.message))}</p>`;
        } else {
            inner = `<p class="mb-0">${escapeHtml(str('poll_failed'))}</p>`;
        }

        const fileErrors = errs.csv_file;
        if (Array.isArray(fileErrors) && fileErrors.length > 0) {
            showCsvFileInlineError(String(fileErrors[0]));
        }

        showResultHtml(inner, 'danger');
    };

    const showQueuedNotice = (noticeText) => {
        const text = noticeText || str('queued_notice');
        showResultHtml(`<p class="mb-0">${escapeHtml(text)}</p>`, 'success');
        if (els.file) {
            els.file.value = '';
        }
    };

    let importRunning = false;

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        if (importRunning) {
            return;
        }
        clearCsvFileServerRenderedErrors();
        if ((els.file?.files?.length ?? 0) === 0) {
            showCsvFileInlineError(str('file_required'));
            return;
        }
        importRunning = true;
        const body = new FormData(form);
        setBusy(true);
        hideResultPanel();

        fetch(form.action, {
            method: 'POST',
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrf,
            },
            body,
            credentials: 'same-origin',
        })
            .then(async (res) => {
                if (res.status === 422) {
                    await showValidationOrGenericError(res);
                    importRunning = false;
                    return;
                }
                if (!res.ok) {
                    setBusy(false);
                    const data = await res.json().catch(() => ({}));
                    showResultHtml(
                        `<p class="mb-0">${escapeHtml(String(data.message || str('poll_failed')))}</p>`,
                        'danger',
                    );
                    importRunning = false;
                    return;
                }
                const data = await res.json();
                setBusy(false);
                if (data.report_uuid) {
                    const notice =
                        data.progress_notice && String(data.progress_notice).trim() !== ''
                            ? String(data.progress_notice)
                            : str('queued_notice');
                    showQueuedNotice(notice);
                } else {
                    showResultHtml(`<p class="mb-0">${escapeHtml(str('poll_failed'))}</p>`, 'danger');
                }
                importRunning = false;
            })
            .catch(() => {
                setBusy(false);
                showResultHtml(`<p class="mb-0">${escapeHtml(str('poll_failed'))}</p>`, 'danger');
                importRunning = false;
            });
    });
})();
