/**
 * DataTable filters for admin workplace employee users list.
 */
(() => {
    const tableId = 'workplace-employee-users-table';
    const $ = window.jQuery || window.$;
    if (!$) {
        return;
    }

    /**
     * Hides route-scoped heading suffix and total count when the workplace filter
     * no longer matches the URL context (e.g. reset to all workplaces).
     *
     * @return void
     */
    const syncRouteContextMetaVisibility = () => {
        const $cfg = $('#workplace-employee-users-page-config');
        const routeIdRaw = $cfg.data('routeContextWorkplaceId');
        const routeId =
            routeIdRaw !== undefined && routeIdRaw !== null && String(routeIdRaw).trim() !== ''
                ? String(routeIdRaw)
                : '';
        if (routeId === '' || routeId === '0') {
            return;
        }

        const lockedRaw = $cfg.data('workplaceFilterLocked');
        const locked =
            lockedRaw === 1 ||
            lockedRaw === '1' ||
            lockedRaw === true;

        const $total = $('#workplace-employee-total-meta');
        const $heading = $('#workplace-employee-heading-context');

        if (locked) {
            $total.removeClass('d-none');
            $heading.removeClass('d-none');

            return;
        }

        const selected = String($('#filter-workplace-employee-workplace').val() ?? '');
        const matchesRoute = selected !== '' && selected === routeId;

        if (matchesRoute) {
            $total.removeClass('d-none');
            $heading.removeClass('d-none');

            return;
        }

        $total.addClass('d-none');
        $heading.addClass('d-none');
    };

    const attachFilters = (table) => {
        if (!table || table._workplaceEmployeeUserFiltersBound) {
            return;
        }

        table._workplaceEmployeeUserFiltersBound = true;
        const reload = () => table.ajax.reload();

        table.on('preXhr.dt', (e, settings, data) => {
            data.workplace_id = $('#filter-workplace-employee-workplace').val();
            data.subscription_filter = $('#filter-workplace-employee-subscription').val();
        });

        $('#filter-workplace-employee-workplace, #filter-workplace-employee-subscription').on(
            'change',
            () => {
                syncRouteContextMetaVisibility();
                reload();
            },
        );

        $('#filter-workplace-employee-reset').on('click', () => {
            $('#filter-workplace-employee-subscription').val('');
            const lockedRaw = $('#workplace-employee-users-page-config').data('lockedWorkplaceId');
            const locked =
                lockedRaw !== undefined && lockedRaw !== null && String(lockedRaw).trim() !== ''
                    ? String(lockedRaw)
                    : '';
            if (locked !== '') {
                $('#filter-workplace-employee-workplace').val(locked).trigger('change');
            } else {
                $('#filter-workplace-employee-workplace').val('').trigger('change');
            }
            syncRouteContextMetaVisibility();
            reload();
        });

        syncRouteContextMetaVisibility();
    };

    /**
     * Prefills roster workplace reassignment modal from the triggering row action.
     *
     * @return void
     */
    const bindReassignWorkplaceModal = () => {
        const modalElement = document.getElementById('workplaceEmployeeReassignModal');
        if (!modalElement) {
            return;
        }

        const $modal = $(modalElement);
        const $workplaceSelect = $('#workplace-employee-reassign-workplace-id');

        // Initialize Select2 for modal dropdown with parent targeting the modal
        if (typeof $?.fn?.select2 === 'function') {
            const template = (state) => {
                if (!state.id) {
                    return state.text;
                }
                const $span = $(
                    '<span class="datatable-ellipsis" style="max-width: 320px;" title="' +
                    state.text + '">' + state.text + '</span>'
                );
                return $span;
            };

            $workplaceSelect.select2({
                dropdownParent: $modal,
                width: '100%',
                placeholder: 'Select a workplace',
                minimumResultsForSearch: Infinity,
                templateResult: template,
                templateSelection: template
            });
        }

        modalElement.addEventListener('show.bs.modal', (event) => {
            const trigger = event.relatedTarget;
            const rosterInput = document.getElementById('workplace-employee-reassign-roster-uuid');
            if (!rosterInput || !$workplaceSelect.length) {
                return;
            }

            const rosterUuid =
                String(trigger?.getAttribute?.('data-roster-uuid') || '').trim();
            rosterInput.value = rosterUuid;

            const currentIdRaw =
                String(trigger?.getAttribute?.('data-current-workplace-id') || '').trim();
            const currentId = currentIdRaw !== '' && currentIdRaw !== '0' ? currentIdRaw : '';

            $workplaceSelect.val(currentId).trigger('change');
        });
    };

    /**
     * Initializes Select2 for filters.
     *
     * @return void
     */
    const initFilterSelect2 = () => {
        if (typeof $?.fn?.select2 !== 'function') {
            return;
        }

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

        $('#filter-workplace-employee-workplace').select2({
            width: '100%',
            placeholder: 'All workplaces',
            minimumResultsForSearch: Infinity,
            templateResult: template,
            templateSelection: template
        });
    };

    bindReassignWorkplaceModal();
    initFilterSelect2();

    const tryBind = () => {
        const table =
            typeof window.LaravelDataTables !== 'undefined'
                ? window.LaravelDataTables[tableId]
                : null;

        if (table) {
            attachFilters(table);
            return;
        }

        window.setTimeout(tryBind, 100);
    };

    tryBind();
})();
