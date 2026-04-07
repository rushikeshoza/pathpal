(function () {
  const calendarEl = document.getElementById("calendar");
  const dropdownWrap = document.getElementById("calendarDropdownWrap");
  const triggerBtn = document.getElementById("workshopCalendarBtn");
  const sidebarBlock = document.querySelector(".home__sidebar .sidebar__block");

  if (!calendarEl || !dropdownWrap || !triggerBtn || !sidebarBlock) return;

  const BP_LG = 1025;

  function isSmallViewport() {
    return window.innerWidth < BP_LG;
  }

  function moveCalendarToDropdown() {
    if (calendarEl.parentNode === dropdownWrap) return;
    calendarEl.classList.add("calendar--in-dropdown");
    dropdownWrap.appendChild(calendarEl);
  }

  function moveCalendarToSidebar() {
    if (calendarEl.parentNode === sidebarBlock) return;
    calendarEl.classList.remove("calendar--in-dropdown");
    const progressHeading = sidebarBlock.querySelector("#progress-heading");
    sidebarBlock.insertBefore(calendarEl, progressHeading);
  }

  function updateCalendarPosition() {
    if (isSmallViewport()) {
      moveCalendarToDropdown();
      closeDropdown();
    } else {
      moveCalendarToSidebar();
      closeDropdown();
    }
  }

  function openDropdown() {
    dropdownWrap.classList.add("is-open");
    dropdownWrap.setAttribute("aria-hidden", "false");
    triggerBtn.setAttribute("aria-expanded", "true");
  }

  function closeDropdown() {
    dropdownWrap.classList.remove("is-open");
    dropdownWrap.setAttribute("aria-hidden", "true");
    triggerBtn.setAttribute("aria-expanded", "false");
  }

  function toggleDropdown() {
    const isOpen = dropdownWrap.classList.contains("is-open");
    if (isOpen) closeDropdown();
    else openDropdown();
  }

  triggerBtn.addEventListener("click", function (e) {
    e.stopPropagation();

    // Only toggle dropdown on small viewports, same as original behavior
    if (!isSmallViewport()) return;

    // Ensure calendar is inside the dropdown before toggling (covers both pages)
    if (calendarEl && dropdownWrap && calendarEl.parentNode !== dropdownWrap) {
      moveCalendarToDropdown();
    }
    toggleDropdown();
  });

  document.addEventListener("click", function (e) {
    if (
      dropdownWrap.classList.contains("is-open") &&
      !dropdownWrap.contains(e.target) &&
      !triggerBtn.contains(e.target)
    ) {
      closeDropdown();
    }
  });

  window.addEventListener("resize", function () {
    updateCalendarPosition();
  });

  // Initial position (calendar.js runs first, so calendar is in sidebar)
  updateCalendarPosition();
})();
