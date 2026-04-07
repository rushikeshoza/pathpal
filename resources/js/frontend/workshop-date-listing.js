// resources/js/frontend/workshop-details-api.js
import { createWorkshopCard, debounce, setupInfiniteScroll } from './workshop-shared.js';

function initializeWorkshopDateListing() {
    const getContainer = () => document.getElementById('workshops-detail-container');
    const getLoadingIndicator = () => document.getElementById('workshops-loading');
    const getEmptyState = () => document.getElementById('workshops-empty');
    const getDateSection = () => document.getElementById('workshops-date-section');
    const cardTemplate = document.getElementById('workshop-card-template');

    let currentPage = 1;
    let isLoading = false;
    let hasMore = true;
    let currentSearch = '';
    let currentCategoryId = '';
    let currentCoachId = '';
    let lastActionType = '';

    /**
     * Clear all workshops and reset state
     */
    function resetWorkshops() {
        const container = getContainer();
        const emptyState = getEmptyState();
        const dateSection = getDateSection();
        if (!container) return;

        container.innerHTML = '';
        currentPage = 1;
        hasMore = true;
        if (emptyState) emptyState.style.display = 'none';
        if (dateSection) dateSection.style.display = 'block';
        isLoading = false;
    }

    /**
     * Fetch more workshops for the specific date
     */
    async function loadMore() {
        const container = getContainer();
        const loadingIndicator = getLoadingIndicator();
        const emptyState = getEmptyState();
        const dateSection = getDateSection();

        if (isLoading || !hasMore || !container) return;
        isLoading = true;

        if (loadingIndicator) loadingIndicator.style.display = 'block';

        try {
            const tz = Intl.DateTimeFormat().resolvedOptions().timeZone;
            let url = `/workshops/list-by-date?date=${window.DETAIL_DATE}&page=${currentPage}&tz=${encodeURIComponent(tz)}`;
            if (currentSearch) url += `&search=${encodeURIComponent(currentSearch)}`;
            if (currentCategoryId) url += `&category_id=${currentCategoryId}`;
            if (currentCoachId) url += `&coach_id=${currentCoachId}`;

            const response = await fetch(url);
            const result = await response.json();

            const isSuccess = result.success || result.status === 'success';
            if (isSuccess) {
                // Handle different data structures (Direct array or {items, meta})
                const data = result.data.items || result.data || [];
                const meta = result.meta || result.data.meta || {};
                const credits = meta.free_workshop_credits || meta.freeWorkshopCredits || 0;
                
                const isFirstPage = (currentPage === 1);
                console.log('Date Listing Load Result:', { isEmpty: data.length === 0, isFirstPage, currentPage });

                if (data.length === 0 && isFirstPage) {
                    if (emptyState) {
                        emptyState.style.display = 'block';
                        window.WorkshopEmptyState?.setContent(emptyState, {
                            isSearchApplied: Boolean(currentSearch),
                            isFilterApplied: Boolean(currentCategoryId || currentCoachId),
                            actionType: lastActionType
                        });
                    }
                    if (dateSection) dateSection.style.display = 'none';
                    hasMore = false;
                    return;
                }

                renderWorkshops(data, credits);
                
                if (emptyState) emptyState.style.display = 'none';
                if (dateSection) dateSection.style.display = 'block';

                const hasMorePages = meta.has_more !== undefined ? meta.has_more : meta.hasMore;
                if (hasMorePages) {
                    currentPage = meta.next_page || meta.nextPage;
                    hasMore = true;
                } else {
                    hasMore = false;
                }
            }
        } catch (error) {
            console.error('Error loading workshops:', error);
            if (emptyState) {
                const filterWrap = document.querySelector('.home__filter-workshops-wrap');
                const errorMsg = filterWrap ? filterWrap.getAttribute('data-load-error-msg') : 'Unable to load workshops. Please refresh the page.';
                
                emptyState.style.display = 'block';
                window.WorkshopEmptyState?.setContent(emptyState, { messageOverride: errorMsg });
            }
            if (dateSection) dateSection.style.display = 'none';
        } finally {
            isLoading = false;
            const loadingIndicator = getLoadingIndicator();
            if (loadingIndicator) loadingIndicator.style.display = 'none';
        }
    }

    // Listen for search event from the common search component
    document.addEventListener('workshopSearch', function (e) {
        const query = e.detail.query;
        if (query === currentSearch) return;

        currentSearch = query;
        lastActionType = 'search';
        console.log('Date Listing: Search event received:', currentSearch);

        resetWorkshops();
        loadMore();
    });

    // Listen for filter event
    document.addEventListener('workshopFilterChanged', function (e) {
        const { type, value } = e.detail;
        console.log('Date Listing: Filter event received:', type, value);
        
        if (type === 'category') currentCategoryId = value;
        if (type === 'coach') currentCoachId = value;

        lastActionType = 'filter';
        resetWorkshops();
        loadMore();
    });

    /**
     * Render workshop cards into the vertical grid
     */
    function renderWorkshops(workshops, credits) {
        workshops.forEach(workshop => {
            const card = createWorkshopCard(cardTemplate, workshop, credits);

            const container = getContainer();
            if (container) {
                container.appendChild(card);
            }
        });
    }


    // Initialize
    loadMore();
    setupInfiniteScroll(loadMore);
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeWorkshopDateListing, { once: true });
} else {
    initializeWorkshopDateListing();
}
