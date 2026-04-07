(function () {
    /**
     * Debounce utility
     */
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    /**
     * Handle the search logic.
     * @param {HTMLElement} searchInput
     */
    function handleSearchInput(searchInput) {
        const query = searchInput.value.trim();

        // If we are on the workshop details page, redirect to the listing page
        const detailContainer = document.getElementById('workshop-detail-container');
        if (detailContainer) {
            window.location.href = `/workshops?search=${encodeURIComponent(query)}`;
            return;
        }

        // Dispatch custom event that other scripts can listen to
        const event = new CustomEvent('workshopSearch', {
            detail: { query }
        });
        document.dispatchEvent(event);
    }

    function initializeWorkshopSearch() {
        const searchInput = document.querySelector('[data-workshop-search]');
        if (!searchInput) return;

        const handleSearch = debounce(() => handleSearchInput(searchInput), 500);
        searchInput.addEventListener('input', handleSearch);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initializeWorkshopSearch, { once: true });
    } else {
        initializeWorkshopSearch();
    }
})();
