import { initProfileTab } from './profile-tab.js';

const SELECTORS = {
    profilePanel: '.profile__panel',
    anonymityToggle: '.anonymity-toggle',
    contentArea: '#sub-tab-content'
};

let config = {};

/**
 * Initialize configuration from panel data attributes.
 */
function initConfig() {
    const panel = document.querySelector(SELECTORS.profilePanel);
    if (panel) {
        config = {
            toggleAnonymityRoute: panel.dataset.routeToggleAnonymity,
            csrfToken: panel.dataset.csrf
        };
    }
}

/**
 * Initialize events for specific sub-tabs.
 */
function initSubTabEvents() {
    // Handle anonymity toggle which might be in Account Info
    const toggle = document.querySelector(SELECTORS.anonymityToggle);
    if (toggle) {
        toggle.addEventListener('change', async function () {
            const isAnonymous = this.checked;
            try {
                const response = await fetch(config.toggleAnonymityRoute, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': config.csrfToken
                    },
                    body: JSON.stringify({ is_anonymous: isAnonymous })
                });
                const result = await response.json();
                if (!result?.success) {
                    this.checked = !isAnonymous;
                    alert(result?.error ?? 'Failed to update anonymity');
                }
            } catch (error) {
                this.checked = !isAnonymous;
                console.error('Anonymity toggle failed:', error);
            }
        });
    }

    // Initialize the Profile logic (form submissions etc)
    initProfileTab();
}

/**
 * Initialize all profile modules.
 */
function init() {
    if (!document.querySelector(SELECTORS.profilePanel)) return;
    initConfig();
    initSubTabEvents();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
} else {
    init();
}
