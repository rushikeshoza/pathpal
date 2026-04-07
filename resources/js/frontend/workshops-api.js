/**
 * Workshop API Integration
 * Handles fetching and rendering of workshops with lazy loading and date grouping.
 */
import { enablePushNotifications } from './push.js';
import { createWorkshopCard, debounce, setupInfiniteScroll } from './workshop-shared.js';

(function () {
    let currentPage = 1;
    let isLoading = false;
    let hasMore = true;

    const getContainer = () => document.getElementById('workshops-container');
    const getLoadingIndicator = () => document.getElementById('workshops-loading');
    const getEmptyState = () => document.getElementById('workshops-empty');
    const cardTemplate = document.getElementById('workshop-card-template');
    const sectionTemplate = document.getElementById('workshop-date-section-template');

    let currentSearchQuery = '';
    let currentCategoryId = '';
    let currentCoachId = '';
    let lastActionType = '';

    /**
     * Clear all workshops and reset state
     */
    function resetWorkshops() {
        const container = getContainer();
        const emptyState = getEmptyState();
        if (!container) return;

        // Only remove existing sections, keep loading indicator and empty state
        const sections = container.querySelectorAll('.home__section');
        sections.forEach(s => s.remove());
        currentPage = 1;
        hasMore = true;
        if (emptyState) emptyState.style.display = 'none';
    }

    async function loadWorkshopsWithSearch(search = '', categoryId = '', coachId = '') {
        const container = getContainer();
        const loadingIndicator = getLoadingIndicator();
        const emptyState = getEmptyState();

        if (isLoading || !hasMore || !container) return;

        currentSearchQuery = search;
        currentCategoryId = categoryId;
        currentCoachId = coachId;
        isLoading = true;
        if (loadingIndicator) loadingIndicator.style.display = 'block';

        try {
            const tz = Intl.DateTimeFormat().resolvedOptions().timeZone;
            let url = `/workshops/list?page=${currentPage}&tz=${encodeURIComponent(tz)}`;
            if (search) url += `&search=${encodeURIComponent(search)}`;
            if (categoryId) url += `&category_id=${categoryId}`;
            if (coachId) url += `&coach_id=${coachId}`;

            const response = await fetch(url);
            const result = await response.json();

            const isSuccess = result.success || result.status === 'success';
            if (isSuccess) {
                // Handle different data structures (Direct groups or WorkshopListingDTO)
                const data = result.data.groups || result.data;
                const meta = result.meta || result.data;
                const credits = meta.free_workshop_credits || meta.freeWorkshopCredits || 0;
                // If we get no data for a page > 1, stop trying to load more
                if ((!data || Object.keys(data).length === 0) && currentPage > 1) {
                    hasMore = false;
                    isLoading = false;
                    if (loadingIndicator) loadingIndicator.style.display = 'none';
                    return;
                }

                const isFirstPage = (currentPage === 1);
                renderWorkshops(data, credits);

                // Update pagination state
                hasMore = meta.has_more !== undefined ? meta.has_more : meta.hasMore;
                currentPage = meta.next_page || meta.nextPage;

                const isEmpty = (!data || Object.keys(data).length === 0);
                console.log('Workshop Load Result:', { isEmpty, isFirstPage, currentPage, data: data });

                if (isEmpty && isFirstPage) {
                    if (emptyState) {
                        emptyState.style.display = 'block';
                        window.WorkshopEmptyState?.setContent(emptyState, {
                            isSearchApplied: Boolean(search),
                            isFilterApplied: Boolean(categoryId || coachId),
                            actionType: lastActionType
                        });
                    }
                } else if (emptyState) {
                    emptyState.style.display = 'none';
                    if (hasMore && document.documentElement.scrollHeight < window.innerHeight + 200) {
                        setTimeout(() => loadWorkshopsWithSearch(search, categoryId, coachId), 100);
                    }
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
        } finally {
            isLoading = false;
            if (loadingIndicator) loadingIndicator.style.display = 'none';
        }
    }

    const ITEM_LIMIT = 5;
    const dateState = {}; // Tracks expansion state per dateKey

    /**
     * Render workshops grouped by date
     */
    function renderWorkshops(groupedWorkshops, credits) {
        for (const [dateKey, group] of Object.entries(groupedWorkshops)) {
            const items = group.items;
            const hasMoreInDate = group.has_more_in_date;

            items.forEach(workshop => {
                const dateObj = new Date(workshop.start_time);

                let section = findOrCreateDateSection(dateKey, dateObj);
                const scrollArea = section.querySelector('.home__scroll--workshops');

                // Track item count for this specific section in the DOM
                section.itemCount = (section.itemCount || 0) + 1;

                const card = createWorkshopCard(cardTemplate, workshop, credits, {
                    hideBookedWhenJoinable: true
                });

                if (section.itemCount > ITEM_LIMIT && !dateState[dateKey]) {
                    // If over limit in current view and not expanded, hide it
                    card.style.display = 'none';
                    card.classList.add('overflow-item');
                }

                scrollArea.appendChild(card);

                // Re-initialize scrollbar for this section
                if (window.initializeWorkshopsScrollbar) {
                    window.initializeWorkshopsScrollbar(scrollArea);
                }
            });

            // If backend says there are more items for this date, or we already have overflow
            // Do this AFTER the items loop to ensure the card stays at the end
            const section = document.querySelector(`[data-date="${dateKey}"]`);
            if (section && (hasMoreInDate || section.itemCount > ITEM_LIMIT) && !dateState[dateKey]) {
                showOrCreateViewAllCard(section, dateKey);
            }
        }
    }

    /**
     * Show or create the "View All" card for a section
     */
    function showOrCreateViewAllCard(section, dateKey) {
        const scrollArea = section.querySelector('.home__scroll--workshops');
        let viewAllCard = scrollArea.querySelector('.view-all-card');

        if (!viewAllCard) {
            const template = document.getElementById('workshop-view-all-template');
            if (template) {
                const clone = template.content.cloneNode(true);
                viewAllCard = clone.querySelector('article');
                viewAllCard.classList.add('view-all-card');

                const btn = viewAllCard.querySelector('.view-all-btn');
                if (btn) {
                    btn.addEventListener('click', function () {
                        window.location.href = `/workshops/date/${dateKey}`;
                    });
                }
            }
        }

        // Always re-append to ensure it's at the very bottom of the scroller
        if (viewAllCard) {
            scrollArea.appendChild(viewAllCard);
        }
    }

    /**
     * Find existing section for date or create new one
     */
    function findOrCreateDateSection(dateKey, dateObj) {
        const container = getContainer();
        const loadingIndicator = getLoadingIndicator();

        let section = document.querySelector(`[data-date="${dateKey}"]`);
        if (!section && container) {
            const options = { weekday: 'long', month: 'short', day: 'numeric' };
            const formattedDate = dateObj.toLocaleDateString('en-US', options);

            const clone = sectionTemplate.content.cloneNode(true);
            section = clone.querySelector('.home__section');
            section.setAttribute('data-date', dateKey);
            section.querySelector('.home__section-title').textContent = formattedDate;

            // Insert before loading indicator
            container.insertBefore(clone, loadingIndicator);
            // Need to re-query
            section = document.querySelector(`[data-date="${dateKey}"]`);
        }
        return section;
    }

    console.log('workshops-api');

    function initializeWorkshopsApi() {
        console.log('Main Listing: DOMContentLoaded');
        // Listen for search event from the common search component
        document.dispatchEvent(new CustomEvent('workshopSearchInitialized'));

        document.addEventListener('workshopSearch', function (e) {
            const query = e.detail.query;
            console.log('Main Listing: Search event received:', query);
            lastActionType = 'search';
            resetWorkshops();
            console.log('Main Listing: Loading workshops with search:', query, currentCategoryId, currentCoachId);
            loadWorkshopsWithSearch(query, currentCategoryId, currentCoachId);
        });

        document.addEventListener('workshopFilterChanged', function (e) {
            const { type, value } = e.detail;
            console.log('Main Listing: Filter event received:', type, value);

            if (type === 'category') currentCategoryId = value;
            if (type === 'coach') currentCoachId = value;

            lastActionType = 'filter';
            resetWorkshops();
            loadWorkshopsWithSearch(currentSearchQuery, currentCategoryId, currentCoachId);
        });

        const searchInput = document.querySelector('[data-workshop-search]');
        loadWorkshopsWithSearch(searchInput ? searchInput.value.trim() : '', currentCategoryId, currentCoachId);
        setupInfiniteScroll(() => {
            loadWorkshopsWithSearch(currentSearchQuery, currentCategoryId, currentCoachId);
        });

        const toastContainer = document.getElementById('inline-toast-container');

        document.addEventListener('click', function (e) {
            if (e.target && e.target.id === 'notify-me-btn') {
                handleNotifyMe(e.target);
            }
        });

        async function handleNotifyMe(btn) {
            const url = btn.dataset.url;
            const errorMsg = btn.dataset.error || 'Unable to register. Please try again.';
            const originalText = btn.innerText;

            btn.disabled = true;
            btn.innerText = 'Registering...';

            // Ensure Push Notification is enabled first
            try {
                await enablePushNotifications();
            } catch (err) {
                console.warn('Push registration failed or denied:', err);
                // We still proceed with DB registration as a fallback
            }

            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                    'Accept': 'application/json'
                }
            })
                .then(response => response.json())
                .then(data => {
                    const type = data.status === 'success' ? 'success' : 'error';
                    showFlashAlert(type, data.message || errorMsg);

                    if (data.status === 'success') {
                        btn.remove();
                    } else {
                        btn.disabled = false;
                        btn.innerText = originalText;
                    }
                })
                .catch(() => {
                    showFlashAlert('error', errorMsg);
                    btn.disabled = false;
                    btn.innerText = originalText;
                });
        }

        function showFlashAlert(type, message) {
            if (!toastContainer) return;

            toastContainer.querySelectorAll('.flash-alert').forEach(el => el.remove());

            const icon = type === 'success' ? 'icon-Verified' : 'icon-close';
            const alertEl = document.createElement('div');
            alertEl.className = `alert alert--${type} flash-alert`;
            alertEl.setAttribute('data-auto-dismiss', 'true');
            alertEl.innerHTML = `
                <div class="alert__icon"><i class="${icon}"></i></div>
                <div class="alert__content">${message}</div>
                <button class="alert__close" onclick="this.closest('.flash-alert').remove();">
                    <i class="icon-Close"></i>
                </button>
            `;
            toastContainer.appendChild(alertEl);

            setTimeout(() => {
                alertEl.style.opacity = '0';
                alertEl.style.transition = 'opacity 0.5s ease-out';
                setTimeout(() => alertEl.remove(), 500);
            }, 5000);
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initializeWorkshopsApi, { once: true });
    } else {
        initializeWorkshopsApi();
    }
})();
