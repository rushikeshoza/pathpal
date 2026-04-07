/**
 * Community Actions JS
 * Handles Search, Infinite Scroll, and Like/Unlike AJAX.
 */

(function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    const container = document.getElementById('profile-list-wrapper') || document.getElementById('profiles-grid');
    const trigger = document.getElementById('infinite-scroll-trigger');
    const searchInput = document.querySelector('input.home__search') || document.querySelector('input[name="query"]');
    const isSuggestedProfilesPage = window.location.pathname.includes('/community/suggested-profiles');
    const suggestionsPreferencesUrl = '/profile';

    let isLoading = false;

    function showNotification(message, type = 'success') {
        const iconClass = type === 'success' ? 'icon-Verified' : 'icon-Close';
        const alertHtml = `
            <div class="alert alert--${type}" style="position: fixed; top: 20px; right: 20px; z-index: 9999;">
                <div class="alert__icon">
                    <i class="${iconClass}"></i>
                </div>
                <div class="alert__content">
                    ${message}
                </div>
                <button class="alert__close" onclick="this.closest('.alert').remove()">
                    <i class="icon-Close"></i>
                </button>
            </div>
        `;
        const alertDiv = document.createElement('div');
        alertDiv.innerHTML = alertHtml;
        document.body.appendChild(alertDiv);

        setTimeout(() => {
            if (alertDiv.parentElement) {
                alertDiv.remove();
            }
        }, 3000);
    }

    function updateClearButtonState(input) {
        const wrap = input.closest('.home__search-wrap');
        const clearBtn = wrap?.querySelector('.home__search-clear');

        if (clearBtn) {
            clearBtn.style.display = input.value.trim().length > 0 ? 'flex' : 'none';
        }
    }

    function createSuggestedEmptyState(title, subtitle, buttonText) {
        return `
            <article class="card card--type-5" aria-label="${title}">
                <div class="card__text">
                    <h3 class="card__title">${title}</h3>
                    <p class="card__subtitle">${subtitle}</p>
                    <a href="${suggestionsPreferencesUrl}" class="btn btn--secondary card__cta">${buttonText}</a>
                </div>
            </article>
        `;
    }

    function ensureSuggestedEmptyState() {
        if (!isSuggestedProfilesPage || !container) {
            return;
        }

        if (container.querySelector('.card--type-9')) {
            return;
        }

        container.innerHTML = createSuggestedEmptyState(
            'No suggested profiles yet',
            'No discoveries match your preferences right now. Try updating your preferences and check back soon.',
            'Edit Your Preferences'
        );

        const existingTrigger = document.getElementById('infinite-scroll-trigger');
        if (existingTrigger) {
            existingTrigger.remove();
        }
    }

    function removeCard(card, onComplete) {
        if (!card) {
            if (typeof onComplete === 'function') {
                onComplete();
            }
            return;
        }

        card.style.opacity = '0';
        card.style.transform = 'scale(0.96)';
        card.style.transition = 'all 0.3s ease-out';

        setTimeout(() => {
            card.remove();
            if (typeof onComplete === 'function') {
                onComplete();
            }
        }, 300);
    }

    function restoreCard(snapshot) {
        if (!snapshot?.parent) {
            return null;
        }

        const template = document.createElement('template');
        template.innerHTML = snapshot.html.trim();
        const restoredCard = template.content.firstElementChild;

        if (!restoredCard) {
            return null;
        }

        if (snapshot.nextSibling && snapshot.parent.contains(snapshot.nextSibling)) {
            snapshot.parent.insertBefore(restoredCard, snapshot.nextSibling);
        } else {
            snapshot.parent.appendChild(restoredCard);
        }

        return restoredCard;
    }

    document.querySelectorAll('input.home__search, input[name="query"]').forEach((input) => {
        updateClearButtonState(input);

        const wrap = input.closest('.home__search-wrap');
        const clearBtn = wrap?.querySelector('.home__search-clear');

        if (!clearBtn) {
            return;
        }

        clearBtn.addEventListener('click', () => {
            input.value = '';
            updateClearButtonState(input);

            if (input === searchInput) {
                performSearch('');
            }
        });

        input.addEventListener('input', () => updateClearButtonState(input));
    });

    if (trigger) {
        const observer = new IntersectionObserver((entries) => {
            if (entries[0].isIntersecting && !isLoading) {
                loadMore();
            }
        }, { threshold: 0.1 });

        observer.observe(trigger);
    }

    function loadMore() {
        if (!container) return;

        const currentTrigger = document.getElementById('infinite-scroll-trigger');
        if (!currentTrigger) return;

        const nextPage = currentTrigger.getAttribute('data-next-page');
        if (!nextPage) return;

        isLoading = true;
        const url = new URL(window.location.href);
        url.searchParams.set('page', nextPage);

        if (searchInput && searchInput.value.trim()) {
            url.searchParams.set('query', searchInput.value.trim());
        }

        fetch(url, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
            .then((res) => res.json())
            .then((data) => {
                const responseData = data.data;
                if (responseData?.html) {
                    container.insertAdjacentHTML('beforeend', responseData.html);
                    if (responseData.pagination?.has_more) {
                        currentTrigger.setAttribute('data-next-page', responseData.pagination.next_page);
                    } else {
                        currentTrigger.remove();
                    }
                }
            })
            .finally(() => {
                isLoading = false;
            });
    }

    if (searchInput) {
        let timeout = null;
        let abortController = null;

        searchInput.addEventListener('input', (event) => {
            clearTimeout(timeout);

            if (abortController) {
                abortController.abort();
                abortController = null;
            }

            timeout = setTimeout(() => {
                const query = event.target.value.trim();
                if (query.length >= 3 || query.length === 0) {
                    abortController = new AbortController();
                    performSearch(query, abortController.signal);
                }
            }, 500);
        });
    }

    function performSearch(query, signal) {
        if (!container) return;

        const existingTrigger = document.getElementById('infinite-scroll-trigger');
        if (existingTrigger) {
            existingTrigger.remove();
        }

        container.innerHTML = '<div class="search-overlay-loader"><div class="spinner"></div></div>';

        const url = new URL(window.location.href);
        if (query) {
            url.searchParams.set('query', query);
        } else {
            url.searchParams.delete('query');
        }
        url.searchParams.set('page', 1);

        fetch(url, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            signal
        })
            .then((res) => res.json())
            .then((data) => {
                const responseData = data.data;

                if (responseData?.html && responseData.html.trim() !== '') {
                    container.innerHTML = responseData.html;
                    if (responseData.pagination?.has_more) {
                        updateTrigger(responseData.pagination.next_page);
                    }
                    return;
                }

                if (isSuggestedProfilesPage && !query) {
                    ensureSuggestedEmptyState();
                    return;
                }

                container.innerHTML = `
                    <div class="community-empty" style="grid-column: 1 / -1; width: 100%; text-align:center; padding: 3rem 1rem;">
                        <h3 class="community-empty__title">No profiles found</h3>
                        <p class="community-empty__text">No matches found${query ? ` for "<strong>${query}</strong>"` : ''}.</p>
                    </div>
                `;
            })
            .catch((err) => {
                if (err.name === 'AbortError') return;

                container.innerHTML = `
                    <div class="community-empty" style="text-align:center; padding: 3rem 1rem;">
                        <p class="text-muted">Something went wrong. Please try again.</p>
                    </div>
                `;
            });
    }

    function updateTrigger(nextPage) {
        let existingTrigger = document.getElementById('infinite-scroll-trigger');
        if (!existingTrigger) {
            const loaderHtml = `
                <div id="infinite-scroll-trigger" data-next-page="${nextPage}">
                    <div class="infinite-scroll-loader"><div class="spinner"></div></div>
                </div>
            `;
            container.insertAdjacentHTML('afterend', loaderHtml);
            existingTrigger = document.getElementById('infinite-scroll-trigger');
            const observer = new IntersectionObserver((entries) => {
                if (entries[0].isIntersecting && !isLoading) {
                    loadMore();
                }
            }, { threshold: 0.1 });
            observer.observe(existingTrigger);
        } else {
            existingTrigger.setAttribute('data-next-page', nextPage);
        }
    }

    document.addEventListener('click', (event) => {
        const unlikeBtn = event.target.closest('.unlike-profile');
        if (unlikeBtn) {
            handleUnlike(unlikeBtn);
            return;
        }

        const removeBtn = event.target.closest('.remove-profile');
        if (removeBtn) {
            handleRemove(removeBtn);
            return;
        }

        const likeBtn = event.target.closest('.like-profile')
            || event.target.closest('.card__like-btn')
            || event.target.closest('.community-card__btn--like')
            || event.target.closest('.modal-profile__btn--like');
        if (likeBtn) {
            handleLike(likeBtn);
            return;
        }

        const viewBtn = event.target.closest('.view-profile');
        if (viewBtn) {
            window.viewProfile(viewBtn.dataset.id);
        }
    });

    function handleRemove(btn) {
        const userId = btn.dataset.id;
        const card = document.getElementById(`profile-${userId}`) || document.getElementById(`profile-card-${userId}`);
        const snapshot = card
            ? { html: card.outerHTML, parent: card.parentNode, nextSibling: card.nextElementSibling }
            : null;

        removeCard(card, ensureSuggestedEmptyState);

        fetch('/community/hide-profile', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ user_id: userId })
        })
            .then((response) => response.json())
            .then((data) => {
                if (data.status !== 'success') {
                    restoreCard(snapshot);
                    showNotification(data.message || 'Unable to remove this profile.', 'error');
                }
            })
            .catch(() => {
                restoreCard(snapshot);
                showNotification('Something went wrong. Please try again.', 'error');
            });
    }

    function handleUnlike(btn) {
        const userId = btn.dataset.id;
        const card = document.getElementById(`profile-${userId}`)
            || document.getElementById(`queue-item-${userId}`)
            || document.getElementById(`profile-card-${userId}`);

        if (!card) return;

        btn.disabled = true;
        card.style.opacity = '0.5';

        fetch('/community/unlike', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ receiver_id: userId })
        })
            .then((res) => res.json())
            .then((data) => {
                if (data.status === 'success') {
                    showNotification(data.message);
                    card.remove();
                    if (container && container.children.length === 0) {
                        location.reload();
                    }
                } else {
                    showNotification(data.message || 'Unable to process request.', 'error');
                    btn.disabled = false;
                    card.style.opacity = '1';
                }
            })
            .catch(() => {
                showNotification('Something went wrong. Please try again.', 'error');
                btn.disabled = false;
                card.style.opacity = '1';
            });
    }

    function handleLike(btn) {
        const userId = btn.dataset.id;
        const card = document.getElementById(`profile-${userId}`) || document.getElementById(`profile-card-${userId}`);

        btn.disabled = true;
        const originalHtml = btn.innerHTML;
        btn.innerHTML = '...';

        fetch('/community/like', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ receiver_id: userId })
        })
            .then((res) => res.json())
            .then((data) => {
                if (data.status === 'success') {
                    showNotification(data.message);
                    removeCard(card, ensureSuggestedEmptyState);
                    if (data.is_match) {
                        showNotification('It\'s a match! You are now connected.', 'success');
                    }
                    if (window.closeProfileModal) {
                        window.closeProfileModal();
                    }
                    return;
                }

                showNotification(data.message || 'Unable to process request.', 'error');
                btn.disabled = false;
                btn.innerHTML = originalHtml;
            })
            .catch(() => {
                showNotification('Something went wrong.', 'error');
                btn.disabled = false;
                btn.innerHTML = originalHtml;
            });
    }

    window.viewProfile = function (userId) {
        const overlay = document.getElementById('profile-modal-overlay');
        const contentArea = document.getElementById('modal-content-area');

        if (!overlay || !contentArea) {
            return;
        }

        contentArea.innerHTML = '<div class="infinite-scroll-loader"><div class="spinner"></div></div>';
        overlay.classList.add('is-visible');
        document.body.style.overflow = 'hidden';

        let context = 'suggested-profiles';
        if (window.location.pathname.includes('/community/connections')) {
            context = 'connections';
        } else if (window.location.pathname.includes('/community/your-likes')) {
            context = 'your-likes';
        }

        fetch(`/community/profile/${userId}?context=${encodeURIComponent(context)}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
            .then((response) => response.json())
            .then((data) => {
                if (data.status === 'success' && data.data?.html) {
                    contentArea.innerHTML = data.data.html;
                    return;
                }

                contentArea.innerHTML = '<p class="text-muted">Unable to load this profile.</p>';
            })
            .catch(() => {
                contentArea.innerHTML = '<p class="text-muted">Unable to load this profile.</p>';
            });
    };

    window.closeProfileModal = function () {
        const overlay = document.getElementById('profile-modal-overlay');
        if (!overlay) {
            return;
        }

        overlay.classList.remove('is-visible');
        document.body.style.overflow = '';
    };

    window.handleOverlayClick = function (event) {
        // Prevent closing modal when clicking outside
    };

    window.likeProfile = function (userId) {
        const btn = document.querySelector(`.like-profile[data-id="${userId}"]`) 
            || document.querySelector(`.modal-profile__btn--like`)
            || { dataset: { id: userId }, innerHTML: '', disabled: false };
        handleLike(btn);
    };

    window.switchTab = function (event, tabId) {
        document.querySelectorAll('.modal-profile__tab').forEach((tab) => tab.classList.remove('is-active'));
        document.querySelectorAll('.modal-profile__tab-content').forEach((content) => content.classList.add('is-hidden'));

        event.currentTarget.classList.add('is-active');
        document.getElementById(`tab-${tabId}`)?.classList.remove('is-hidden');
    };
})();
