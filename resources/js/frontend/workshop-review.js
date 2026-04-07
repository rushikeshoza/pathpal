document.addEventListener('DOMContentLoaded', function () {
    const overlay = document.getElementById('workshopReviewOverlay');
    if (!overlay) return;

    const form = document.getElementById('workshopReviewForm');
    if (!form) return;

    const thumbBtns = form.querySelectorAll('.workshop-review-modal__thumb');
    const enjoyedInput = document.getElementById('is_enjoyed_input');
    const starRadios = form.querySelectorAll('.workshop-review-modal__stars input[type="radio"]');
    const submitBtn = document.getElementById('submitReviewBtn');
    const cancelBtn = document.getElementById('cancelReviewBtn');

    const redirectUrlListing = overlay.getAttribute('data-redirect-listing');

    function checkValidation() {
        const coachRating = form.querySelector('input[name="coach_rating"]:checked');
        const streamQuality = form.querySelector('input[name="stream_quality"]:checked');

        if (coachRating && streamQuality) {
            submitBtn.disabled = false;
        } else {
            submitBtn.disabled = true;
        }
    }

    // Thumb Up/Down Handling
    thumbBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            thumbBtns.forEach(b => {
                b.classList.remove('active');
                b.setAttribute('aria-pressed', 'false');
            });
            this.classList.add('active');
            this.setAttribute('aria-pressed', 'true');
            if (enjoyedInput) {
                enjoyedInput.value = this.getAttribute('data-value') === '1' ? 'yes' : 'no';
                checkValidation();
            }
        });
    });

    // Star Rating Handling (Radio buttons)
    starRadios.forEach(radio => {
        radio.addEventListener('change', checkValidation);
    });

    // Form Submission (Traditional - page refresh)
    form.addEventListener('submit', function(e) {
        submitBtn.disabled = true;
        submitBtn.innerText = 'Submitting...';
    });

    // Cancel Button Handling
    if (cancelBtn) {
        // For meeting source, capture the join source URL (listing or detail)
        const source = overlay.getAttribute('data-source');
        let backUrl = null;
        if (source === 'meeting') {
            backUrl = document.referrer;
            // Inject hidden input to pass backURL to backend for submit redirection
            if (backUrl && !backUrl.includes('/join')) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'redirect_to';
                input.value = backUrl;
                form.appendChild(input);
            }
        }

        cancelBtn.addEventListener('click', function() {
            if (source === 'meeting') {
                let redirectTo = form.querySelector('input[name="redirect_to"]').value;
                if (!redirectTo || redirectTo === 'null') {
                    redirectTo = document.referrer;
                }

                // If it's still empty or points back to join, fallback to listing
                if (!redirectTo || redirectTo.includes('/join')) {
                    redirectTo = redirectUrlListing || '/';
                }

                const cancelUrl = new URL(window.location.origin + '/workshops/review-cancel');
                cancelUrl.searchParams.append('redirect_to', redirectTo);
                window.location.href = cancelUrl.toString();
            } else {
                // For 'archived', 'details' or others, remove from DOM
                overlay.remove();

                // Also remove the injected styles for the popup to ensure full cleanup
                const popupStyles = document.querySelectorAll('link[href*="workshop-review-popup"], style[data-vite-dev-id*="workshop-review-popup"]');
                popupStyles.forEach(style => style.remove());

                // Optional: Clean up show_review from URL to prevent pop-up on refresh
                const url = new URL(window.location.href);
                if (url.searchParams.has('show_review')) {
                    url.searchParams.delete('show_review');
                    url.searchParams.delete('workshop_uuid');
                    window.history.replaceState({}, '', url.toString());
                }
            }
        });
    }

    // Dynamic Opening API for Archived Grids
    document.addEventListener('openWorkshopReview', function(e) {
        if (!overlay) return;

        const inputUuid = form.querySelector('input[name="workshop_uuid"]');
        if (inputUuid && e.detail && e.detail.uuid) {
            inputUuid.value = e.detail.uuid;
        }

        const subtitle = document.getElementById('workshop-review-subtitle');
        if (subtitle && e.detail && e.detail.title) {
            subtitle.innerText = e.detail.title;
        }

        overlay.style.display = 'flex';
    });
});
