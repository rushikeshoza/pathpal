export function debounce(func, wait) {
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



export function createWorkshopCard(cardTemplate, workshop, credits, options = {}) {
    const {
        authorFallback = 'Coach',
        hideBookedWhenJoinable = false
    } = options;

    const clone = cardTemplate.content.cloneNode(true);
    const card = clone.querySelector('.card');

    const img = card.querySelector('.card__image');
    const imageUrl = workshop.workshop_image || workshop.workshop_image_path;
    if (imageUrl) {
        img.src = imageUrl;
    } else {
        img.src = '/resources/images/workshop1.jpg';
    }
    img.alt = workshop.title;

    const liveBadge = card.querySelector('.workshop-live-badge');
    if (liveBadge) {
        liveBadge.style.display = workshop.is_live ? 'inline-flex' : 'none';
    }

    const startTime = new Date(workshop.start_time);
    const endTime = new Date(workshop.end_time);
    const timeOptions = { hour: 'numeric', minute: '2-digit', hour12: true };
    const timeStr = `${startTime.toLocaleTimeString('en-US', timeOptions)} - ${endTime.toLocaleTimeString('en-US', timeOptions)}`;
    card.querySelector('.workshop-time').textContent = timeStr;

    card.querySelector('.card__title').textContent = workshop.title;
    const author = workshop.coach?.coach_name || workshop.coach?.fullName || authorFallback;
    card.querySelector('.card__author').textContent = author;

    const bookBtn = card.querySelector('.workshop-book-btn');
    const joinBtn = card.querySelector('.workshop-join-btn');
    const bookedTag = card.querySelector('.workshop-booked-tag');
    const fullTag = card.querySelector('.workshop-full-tag');

    const isBookedVisible = hideBookedWhenJoinable
        ? workshop.is_booked && !workshop.can_join
        : workshop.is_booked;

    if (bookedTag) {
        bookedTag.style.display = isBookedVisible ? 'inline-flex' : 'none';
    }
    if (fullTag) {
        fullTag.style.display = workshop.is_full ? 'inline-flex' : 'none';
    }

    if (bookBtn) {
        bookBtn.dataset.uuid = workshop.uuid;
        bookBtn.dataset.id = workshop.id;
        if (!workshop.is_booked && !workshop.is_full) {
            bookBtn.style.display = 'inline-flex';
            const isFree = credits > 0;
            bookBtn.textContent = isFree ? 'Book Free Workshop' : 'Book Now';

            bookBtn.addEventListener('click', function () {
                bookBtn.disabled = true;
                bookBtn.textContent = 'Processing...';

                const token = document.querySelector('meta[name="csrf-token"]')?.content;
                const form = document.createElement('form');
                form.method = 'POST';

                if (isFree) {
                    form.action = `/workshops/book-free/${workshop.uuid}`;
                } else {
                    form.action = `/stripe/checkout-workshop/${workshop.uuid}`;
                }

                if (token) {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = '_token';
                    input.value = token;
                    form.appendChild(input);
                }

                document.body.appendChild(form);
                form.submit();
            });
        } else {
            bookBtn.style.display = 'none';
        }
    }

    if (joinBtn) {
        joinBtn.style.display = workshop.can_join ? 'inline-flex' : 'none';
        joinBtn.addEventListener('click', function () {
            joinBtn.disabled = true;
            joinBtn.textContent = 'Processing...';
            window.location.href = `/workshops/${workshop.uuid}/join?return_url=${encodeURIComponent(window.location.href)}`;
        });
    }

    const viewBtn = card.querySelector('.btn--secondary-outline');
    if (viewBtn) {
        viewBtn.addEventListener('click', function () {
            window.location.href = `/workshops/${workshop.uuid}`;
        });
    }

    return card;
}

export function setupInfiniteScroll(loadMoreAction, options = {}) {
    const { threshold = 800, debounceWait = 150 } = options;
    const debouncedLoadMore = debounce(loadMoreAction, debounceWait);

    window.addEventListener('scroll', () => {
        const scrollableHeight = document.documentElement.scrollHeight;
        // Use pageYOffset or scrollY for cross-browser compatibility
        const currentScroll = window.innerHeight + (window.pageYOffset || window.scrollY);

        if (currentScroll >= scrollableHeight - threshold) {
            debouncedLoadMore();
        }
    });
}
