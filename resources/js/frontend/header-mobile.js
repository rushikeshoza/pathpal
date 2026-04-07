(function () {
    'use strict';

    const menuBtn = document.getElementById('headerMenuBtn');
    const panel = document.getElementById('headerMobilePanel');
    const navSlot = document.getElementById('headerMobileNavSlot');
    const servicesSlot = document.getElementById('headerMobileServicesSlot');
    const headerNav = document.querySelector('.header__nav');
    const headerUtils = document.querySelector('.header__utils');
    const servicesBtn = headerUtils?.querySelector('.header__services-btn') ?? null;
    const servicesDropdown = document.querySelector('.header__services-dropdown');
    const settingsBtn = document.querySelector('.header__settings-btn');
    const settingsDropdown = document.querySelector('.header__settings-dropdown');
    const searchBtn = document.querySelector('.header__icon-btn--search');
    const searchWrap = document.querySelector('.home__search-wrap');

    let navRestoreParent = null;
    let navRestoreNext = null;
    let servicesRestoreParent = null;
    let servicesRestoreNext = null;

    function openPanel() {
        if (!panel) {
            return;
        }

        panel.classList.add('is-open');
        panel.setAttribute('aria-hidden', 'false');

        if (menuBtn) {
            menuBtn.classList.add('is-open');
            menuBtn.setAttribute('aria-expanded', 'true');
            menuBtn.setAttribute('aria-label', 'Close menu');
        }

        document.body.style.overflow = 'hidden';

        if (headerNav && navSlot && !navSlot.contains(headerNav)) {
            navRestoreParent = headerNav.parentNode;
            navRestoreNext = headerNav.nextElementSibling;
            navSlot.appendChild(headerNav);
            headerNav.classList.add('header__nav--in-panel');
        }

        if (servicesBtn && servicesSlot && !servicesSlot.contains(servicesBtn)) {
            servicesRestoreParent = servicesBtn.parentNode;
            servicesRestoreNext = servicesBtn.nextElementSibling;
            servicesSlot.appendChild(servicesBtn);
            servicesBtn.classList.add('header__services-btn--in-panel');
            servicesBtn.classList.remove('btn', 'btn--white');
        }
    }

    function closePanel() {
        if (!panel) {
            return;
        }

        panel.classList.remove('is-open');
        panel.setAttribute('aria-hidden', 'true');

        if (menuBtn) {
            menuBtn.classList.remove('is-open');
            menuBtn.setAttribute('aria-expanded', 'false');
            menuBtn.setAttribute('aria-label', 'Open menu');
        }

        document.body.style.overflow = '';

        if (headerNav && navRestoreParent) {
            headerNav.classList.remove('header__nav--in-panel');

            if (navRestoreNext) {
                navRestoreParent.insertBefore(headerNav, navRestoreNext);
            } else {
                navRestoreParent.appendChild(headerNav);
            }

            navRestoreParent = null;
            navRestoreNext = null;
        }

        if (servicesBtn && servicesRestoreParent) {
            servicesBtn.classList.remove('header__services-btn--in-panel');
            servicesBtn.classList.add('btn', 'btn--white');

            if (servicesRestoreNext) {
                servicesRestoreParent.insertBefore(servicesBtn, servicesRestoreNext);
            } else {
                servicesRestoreParent.appendChild(servicesBtn);
            }

            servicesRestoreParent = null;
            servicesRestoreNext = null;
        }
    }

    function togglePanel() {
        if (panel?.classList.contains('is-open')) {
            closePanel();
            return;
        }

        openPanel();
    }

    function closeSettingsDropdown() {
        if (!settingsDropdown) {
            return;
        }

        settingsDropdown.classList.remove('is-open');
        settingsBtn?.setAttribute('aria-expanded', 'false');
    }

    function toggleSettingsDropdown(event) {
        if (!settingsBtn || !settingsDropdown) {
            return;
        }

        event.stopPropagation();
        const isOpen = settingsDropdown.classList.toggle('is-open');
        settingsBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');

        if (isOpen) {
            closeServicesDropdown();
            closeSearch();
        }
    }

    function closeSearch() {
        if (!searchWrap) {
            return;
        }

        searchWrap.classList.remove('active');
        searchBtn?.setAttribute('aria-expanded', 'false');
    }

    function toggleSearch(event) {
        if (!searchBtn || !searchWrap) {
            return;
        }

        event.stopPropagation();
        const isOpen = searchWrap.classList.toggle('active');
        searchBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    }

    function closeServicesDropdown() {
        if (!servicesDropdown) {
            return;
        }

        servicesDropdown.classList.remove('is-open');
        servicesBtn?.setAttribute('aria-expanded', 'false');
    }

    function toggleServicesDropdown(event) {
        if (!servicesBtn || !servicesDropdown) {
            return;
        }

        if (servicesBtn.classList.contains('header__services-btn--in-panel')) {
            return;
        }

        event.stopPropagation();
        const isOpen = servicesDropdown.classList.toggle('is-open');
        servicesBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        
        if (isOpen) {
            closeSettingsDropdown();
            closeSearch();
        }
    }

    menuBtn?.addEventListener('click', togglePanel);

    if (settingsBtn && settingsDropdown) {
        settingsBtn.setAttribute('aria-expanded', 'false');
        settingsBtn.addEventListener('click', toggleSettingsDropdown);
    }

    if (servicesBtn && servicesDropdown) {
        servicesBtn.setAttribute('aria-expanded', 'false');
        servicesBtn.addEventListener('click', toggleServicesDropdown);
    }

    if (searchBtn && searchWrap) {
        searchBtn.setAttribute('aria-expanded', 'false');
        searchBtn.addEventListener('click', toggleSearch);
    }

    document.addEventListener('click', function (event) {
        if (
            settingsDropdown
            && !settingsDropdown.contains(event.target)
            && !settingsBtn?.contains(event.target)
        ) {
            closeSettingsDropdown();
        }

        if (
            servicesDropdown
            && !servicesDropdown.contains(event.target)
            && !servicesBtn?.contains(event.target)
        ) {
            closeServicesDropdown();
        }

        if (
            searchWrap
            && !searchWrap.contains(event.target)
            && !searchBtn?.contains(event.target)
        ) {
            closeSearch();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            if (panel?.classList.contains('is-open')) {
                closePanel();
            }

            closeSettingsDropdown();
            closeServicesDropdown();
            closeSearch();
        }
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth >= 992 && panel?.classList.contains('is-open')) {
            closePanel();
        }
    });

    // Filter workshops wrap: toggle active on first button click
    const FILTER_WORKSHOPS_BREAKPOINT = 1024;
    const filterWorkshopsWraps = document.querySelectorAll('.home__filter-workshops-wrap');

    function isFilterWorkshopsMobile() {
        return window.innerWidth < FILTER_WORKSHOPS_BREAKPOINT;
    }

    function removeFilterWorkshopsActive() {
        filterWorkshopsWraps.forEach(function (wrap) {
            wrap.classList.remove('active');
        });
    }

    filterWorkshopsWraps.forEach(function (wrap) {
        const triggerBtn = wrap.querySelector('button');
        if (triggerBtn) {
            triggerBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                if (isFilterWorkshopsMobile()) {
                    wrap.classList.toggle('active');
                }
            });
        }
    });

    document.addEventListener('click', function (e) {
        if (!isFilterWorkshopsMobile()) return;
        filterWorkshopsWraps.forEach(function (wrap) {
            if (!wrap.contains(e.target)) {
                wrap.classList.remove('active');
            }
        });
    });

    window.addEventListener('resize', function () {
        if (!isFilterWorkshopsMobile()) {
            removeFilterWorkshopsActive();
        }
    });
})();
