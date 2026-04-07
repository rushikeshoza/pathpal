<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css">
<style>
    /* Choices multi-select may keep a .choices__placeholder node; hide when items exist. */
    .choices[data-specialities-has-items='true'] .choices__placeholder {
        display: none !important;
    }
</style>
<script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const specialitySelect = document.getElementById('specialities');
        if (!specialitySelect || !window.Choices) {
            return;
        }

        const placeholderLabel = '{{ trans('speciality.module_name_plural') }}';

        const choicesInstance = new Choices(specialitySelect, {
            removeItemButton: true,
            searchEnabled: true,
            shouldSort: false,
            placeholder: true,
            placeholderValue: placeholderLabel,
            itemSelectText: '',
        });

        const choicesContainer =
            choicesInstance.containerOuter?.element
            ?? specialitySelect.closest('.col-6')?.querySelector('.choices');

        if (choicesContainer) {
            choicesContainer.style.marginBottom = '0';
        }

        const syncSpecialitiesChoicesPlaceholder = () => {
            if (!choicesContainer) {
                return;
            }
            const hasItems = specialitySelect.selectedOptions.length > 0;
            choicesContainer.setAttribute('data-specialities-has-items', hasItems ? 'true' : 'false');
            const searchInput = choicesContainer.querySelector('input.choices__input');
            if (searchInput instanceof HTMLInputElement) {
                searchInput.placeholder = hasItems ? '' : placeholderLabel;
            }
        };

        const scheduleSync = () => {
            window.requestAnimationFrame(syncSpecialitiesChoicesPlaceholder);
        };

        ['addItem', 'removeItem', 'change'].forEach((eventName) => {
            specialitySelect.addEventListener(eventName, scheduleSync);
        });

        if (choicesContainer) {
            const observer = new MutationObserver(scheduleSync);
            observer.observe(choicesContainer, { childList: true, subtree: true });
        }

        scheduleSync();
        window.setTimeout(syncSpecialitiesChoicesPlaceholder, 0);
        window.setTimeout(syncSpecialitiesChoicesPlaceholder, 50);

        if (!window.jQuery) {
            return;
        }

        const $specialitySelect = window.jQuery(specialitySelect);
        const $form = $specialitySelect.closest('form');
        const validator = $form.data('validator');

        if (!validator) {
            return;
        }

        if (typeof validator.settings.ignore === 'string' && validator.settings.ignore.includes(':hidden')) {
            validator.settings.ignore = validator.settings.ignore.replace(':hidden', ':hidden:not(#specialities)');
        } else if (!validator.settings.ignore) {
            validator.settings.ignore = ':hidden:not(#specialities)';
        }

        const defaultErrorPlacement = validator.settings.errorPlacement;
        validator.settings.errorPlacement = function (error, element) {
            if (element.attr('id') === 'specialities' && choicesContainer) {
                error.insertAfter(window.jQuery(choicesContainer));
                return;
            }

            if (typeof defaultErrorPlacement === 'function') {
                defaultErrorPlacement.call(this, error, element);
                return;
            }

            error.insertAfter(element);
        };

        $specialitySelect.on('change', function () {
            validator.element(specialitySelect);
        });
    });
</script>
