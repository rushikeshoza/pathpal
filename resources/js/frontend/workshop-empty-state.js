(function () {
    function resolveType(options) {
        const { isSearchApplied = false, isFilterApplied = false, actionType = '' } = options || {};

        if (actionType === 'search' && isSearchApplied) return 'search';
        if (actionType === 'filter' && isFilterApplied) return 'filter';
        if (isSearchApplied) return 'search';
        if (isFilterApplied) return 'filter';
        return 'default';
    }

    function setContent(emptyState, options) {
        if (!emptyState) return;

        const {
            isSearchApplied = false,
            isFilterApplied = false,
            actionType = '',
            messageOverride = null
        } = options || {};

        const subtitle = emptyState.querySelector('.card__subtitle');
        const notifyBtn = emptyState.querySelector('.card__cta');
        const defaultMessage = emptyState.dataset.defaultMessage || '';
        const filterMessage = emptyState.dataset.filterMessage || defaultMessage;
        const searchMessage = emptyState.dataset.searchMessage || filterMessage || defaultMessage;

        if (messageOverride !== null && subtitle) {
            subtitle.textContent = messageOverride;
        } else if (subtitle) {
            const emptyStateType = resolveType({ isSearchApplied, isFilterApplied, actionType });
            let message = defaultMessage;
            if (emptyStateType === 'search') {
                message = searchMessage;
            } else if (emptyStateType === 'filter') {
                message = filterMessage;
            }

            subtitle.textContent = message;
        }

        if (notifyBtn) {
            notifyBtn.style.display = (!isSearchApplied && !isFilterApplied && messageOverride === null)
                ? 'inline-block'
                : 'none';
        }
    }

    window.WorkshopEmptyState = window.WorkshopEmptyState || {};
    window.WorkshopEmptyState.setContent = setContent;
})();
