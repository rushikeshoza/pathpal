(function () {
    function initializeWorkshopFilter() {
        const filterGroups = document.querySelectorAll('[data-filter-group]');
        if (filterGroups.length === 0) return;

        filterGroups.forEach(group => {
            const groupType = group.getAttribute('data-filter-group');

            group.addEventListener('click', (e) => {
                const btn = e.target.closest('[data-filter-value]');
                if (!btn) return;

                const value = btn.getAttribute('data-filter-value');
                syncGroups(groupType, value);

                const event = new CustomEvent('workshopFilterChanged', {
                    detail: { type: groupType, value: value }
                });
                document.dispatchEvent(event);
            });
        });
    }

    function clearSelection(otherGroup) {
        otherGroup.querySelectorAll('.home__filter-workshops-link').forEach(link => {
            link.classList.remove('home__filter-workshops-link--selected');
            const check = link.querySelector('.icon-check-mark');
            if (check) check.remove();
        });
    }

    function setSelected(otherGroup, value) {
        const targetBtn = otherGroup.querySelector(`[data-filter-value="${value}"]`);
        if (targetBtn) {
            targetBtn.classList.add('home__filter-workshops-link--selected');
            const checkIcon = document.createElement('i');
            checkIcon.className = 'icon-check-mark';
            checkIcon.setAttribute('aria-hidden', 'true');
            targetBtn.appendChild(checkIcon);
        }
    }

    function syncGroups(groupType, value) {
        const allGroupsOfSameType = document.querySelectorAll(`[data-filter-group="${groupType}"]`);
        allGroupsOfSameType.forEach(otherGroup => {
            clearSelection(otherGroup);
            setSelected(otherGroup, value);
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initializeWorkshopFilter, { once: true });
    } else {
        initializeWorkshopFilter();
    }
})();
