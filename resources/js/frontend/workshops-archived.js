import { setupInfiniteScroll } from './workshop-shared.js';

document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('archived-workshops-container');
    const loading   = document.getElementById('workshops-loading');
    const emptyState = document.getElementById('archived-empty-state');

    if (!container) return;

    const apiUrl = container.dataset.apiUrl;

    // Parse URL parameters for initial load
    const urlParams = new URLSearchParams(window.location.search);

    let currentPage     = 1;
    let isLoading       = false;
    let hasMore         = true;
    let currentSearch   = urlParams.get('search') || '';
    let currentCategory = urlParams.get('category_id') || '';
    let currentCoach    = urlParams.get('coach_id') || '';

    // ── Helpers ─────────────────────────────────────────────────────────────

    /**
     * Reset the container and pagination state.
     */
    function resetWorkshops() {
        container.innerHTML = '';
        currentPage = 1;
        hasMore     = true;
        if (emptyState) emptyState.style.display = 'none';
    }

    /**
     * Build the API URL with current search/filter params.
     *
     * @param {number} page
     * @returns {string}
     */
    function buildUrl(page) {
        let url = `${apiUrl}?page=${page}`;
        if (currentSearch)   url += `&search=${encodeURIComponent(currentSearch)}`;
        if (currentCategory) url += `&category_id=${encodeURIComponent(currentCategory)}`;
        if (currentCoach)    url += `&coach_id=${encodeURIComponent(currentCoach)}`;
        return url;
    }

    // ── HTML Appending and Event Delegation ──────────────────────────────────

    // ── API call ─────────────────────────────────────────────────────────────

    /**
     * Fetch and render archived workshops for the given page.
     *
     * @param {number} page
     */
    async function loadArchivedWorkshops(page = 1) {
        if (isLoading || !hasMore) return;

        isLoading = true;
        if (loading) loading.style.display = 'block';

        try {
            const response = await fetch(buildUrl(page));
            const result   = await response.json();

            if (result.success || result.status === 'success') {
                const data = result.data;
                hasMore    = data.pagination ? data.pagination.has_more : false;

                if (page === 1 && (!data.html || data.html.trim() === '')) {
                    if (emptyState) emptyState.style.display = 'block';
                    container.style.display = 'none';
                } else {
                    if (emptyState) emptyState.style.display = 'none';
                    container.style.display = 'block';
                    if (page === 1) {
                        container.innerHTML = data.html;
                    } else {
                        // If we are navigating a specific category, append items into the existing category container
                        if (currentCategory) {
                             const innerContainer = container.querySelector('.category-items-container');
                             if (innerContainer) {
                                 innerContainer.insertAdjacentHTML('beforeend', data.html);
                             } else {
                                 container.insertAdjacentHTML('beforeend', data.html);
                             }
                        } else {
                            container.insertAdjacentHTML('beforeend', data.html);
                        }
                    }

                    // Re-initialize custom scrollbars for all sections
                    if (window.initializeWorkshopsScrollbar) {
                        const sliders = container.querySelectorAll('.home__scroll');
                        sliders.forEach(slider => window.initializeWorkshopsScrollbar(slider));
                    }
                }

                currentPage = page;
            } else {
                const errorMsg = document.createElement('p');
                errorMsg.className   = 'text-danger text-center';
                errorMsg.textContent = result.message || 'Unable to load workshops.';
                container.appendChild(errorMsg);
            }
        } catch (error) {
            console.error('Error fetching archived workshops:', error);
        } finally {
            isLoading = false;
            if (loading) loading.style.display = 'none';
        }
    }

    // ── Event listeners (reuse workshop-search & workshop-filter modules) ────

    document.addEventListener('workshopSearch', function (e) {
        currentSearch = e.detail.query;
        resetWorkshops();
        loadArchivedWorkshops(1);
    });

    document.addEventListener('workshopFilterChanged', function (e) {
        const { type, value } = e.detail;
        if (type === 'category') currentCategory = value;
        if (type === 'coach')    currentCoach    = value;
        resetWorkshops();
        loadArchivedWorkshops(1);
    });

    // ── Initial load + infinite scroll ───────────────────────────────────────

    loadArchivedWorkshops(1);

    setupInfiniteScroll(() => {
        if (hasMore && !isLoading) {
            loadArchivedWorkshops(currentPage + 1);
        }
    });
});
