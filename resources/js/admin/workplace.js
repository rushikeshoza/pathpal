(() => {
    const form = document.querySelector('form[data-workplace-form="1"]');
    if (!form) {
        return;
    }

    const saveBtn = document.getElementById('save-btn');
    const cancelBtn = document.getElementById('cancel-btn');
    const spinner = saveBtn?.querySelector('.spinner-border');

    const setDisabledState = (disabled) => {
        // Do not disable hidden inputs like CSRF token; disabled fields are not submitted.
        const controls = form.querySelectorAll(
            'input:not([type="hidden"]), select, textarea, button',
        );
        controls.forEach((el) => {
            el.disabled = disabled;
        });

        if (cancelBtn) {
            if (disabled) {
                cancelBtn.classList.add('disabled');
            } else {
                cancelBtn.classList.remove('disabled');
            }
        }
    };

    const setSpinnerVisibility = (visible) => {
        if (!spinner) {
            return;
        }

        if (visible) {
            spinner.classList.remove('d-none');
        } else {
            spinner.classList.add('d-none');
        }
    };

    form.addEventListener('submit', (event) => {
        if (typeof window.syncCkeditorToTextarea === 'function') {
            window.syncCkeditorToTextarea();
        }

        if (typeof form.checkValidity === 'function' && !form.checkValidity()) {
            return;
        }

        // Let other submit handlers (e.g. jsvalidation) run first.
        window.setTimeout(() => {
            if (event.defaultPrevented) {
                setDisabledState(false);
                setSpinnerVisibility(false);

                return;
            }

            if (saveBtn) {
                saveBtn.disabled = true;
            }

            setDisabledState(true);
            setSpinnerVisibility(true);
        }, 0);
    });
})();

