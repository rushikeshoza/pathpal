/**
 * resources/js/frontend/onboarding-alert.js
 * 
 * Handles auto-hiding of onboarding alerts after a specified duration.
 */
document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('js-alert-container');
    if (!container) return;

    /**
     * Removes an alert element after a specified delay.
     * @param {HTMLElement} element
     * @param {number} delay
     */
    function autoHide(element, delay = 10000) {
        setTimeout(() => {
            if (element?.parentElement) {
                element.remove();
            }
        }, delay);
    }

    // Handle initial alert if present (server-side)
    const initialAlert = container.querySelector('.alert');
    if (initialAlert) {
        autoHide(initialAlert);
    }

    // Observe for dynamic alerts (client-side)
    const observer = new MutationObserver((mutations) => {
        mutations.forEach((mutation) => {
            mutation.addedNodes.forEach((node) => {
                if (node.nodeType === 1 && node.classList.contains('alert')) {
                    autoHide(node);
                }
            });
        });
    });

    observer.observe(container, { childList: true });
});
