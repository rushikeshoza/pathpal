(function () {
    "use strict";

    // Toggle active state for nested sidebar connections (desktop + mobile)
    const parentLinks = document.querySelectorAll(
        ".sidebar-connection__link--parent"
    );

    parentLinks.forEach(function (btn) {
        btn.addEventListener("click", function (e) {
            e.preventDefault();

            const item = btn.closest(".sidebar-connection__item--has-children");
            if (!item) {
                return;
            }

            const isActive = item.classList.contains(
                "sidebar-connection__item--active"
            );

            if (isActive) {
                item.classList.remove("sidebar-connection__item--active");
            } else {
                item.classList.add("sidebar-connection__item--active");
            }
        });
    });

    // Mobile: show/hide "Connections" dropdown
    const likesTriggerBtn = document.querySelector(".home__filter-likes-btn");
    const likesDropdownWrap = document.getElementById("likesDropdownWrap");
    const likesCloseIcon =
        likesDropdownWrap?.querySelector(".icon-Close") ?? null;

    if (!likesTriggerBtn || !likesDropdownWrap) {
        return;
    }

    const BP_LG = 1025;

    function isSmallViewport() {
        return window.innerWidth < BP_LG;
    }

    function openLikesDropdown() {
        likesDropdownWrap.classList.add("is-open");
        likesDropdownWrap.setAttribute("aria-hidden", "false");
        likesTriggerBtn.setAttribute("aria-expanded", "true");
    }

    function closeLikesDropdown() {
        likesDropdownWrap.classList.remove("is-open");
        likesDropdownWrap.setAttribute("aria-hidden", "true");
        likesTriggerBtn.setAttribute("aria-expanded", "false");
    }

    function toggleLikesDropdown() {
        const isOpen = likesDropdownWrap.classList.contains("is-open");

        if (isOpen) {
            closeLikesDropdown();
        } else {
            openLikesDropdown();
        }
    }

    likesTriggerBtn.addEventListener("click", function (e) {
        e.stopPropagation();
        if (!isSmallViewport()) {
            return;
        }

        toggleLikesDropdown();
    });

    document.addEventListener("click", function (e) {
        if (
            likesDropdownWrap.classList.contains("is-open") &&
            !likesDropdownWrap.contains(e.target) &&
            !likesTriggerBtn.contains(e.target)
        ) {
            closeLikesDropdown();
        }
    });

    if (likesCloseIcon) {
        likesCloseIcon.addEventListener("click", function (e) {
            e.stopPropagation();
            closeLikesDropdown();
        });
    }

    window.addEventListener("resize", function () {
        if (!isSmallViewport()) {
            closeLikesDropdown();
        }
    });
})();
