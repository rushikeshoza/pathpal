(function () {
  "use strict";

  const overlay = document.getElementById("morningAffirmationOverlay");
  const modal = document.getElementById("morningAffirmationModal");
  const openBtn = document.getElementById("updateCalendarBtn");
  const closeBtn = document.getElementById("affirmationModalClose");
  const selectBtn = document.getElementById("affirmationTimeSelect");
  const selectText = selectBtn?.querySelector(".affirmation-modal__select-text");
  const dropdown = document.getElementById("affirmationTimeDropdown");
  const selectWrap = dropdown?.closest(".affirmation-modal__select-wrap");
  const options = dropdown?.querySelectorAll("[role='option']") ?? [];

  function openModal() {
    if (!overlay || !modal) return;
    overlay.classList.add("is-open");
    overlay.setAttribute("aria-hidden", "false");
    modal.setAttribute("aria-hidden", "false");
    document.body.style.overflow = "hidden";
    closeDropdown();
    closeBtn?.focus();
  }

  function closeModal() {
    if (!overlay || !modal) return;
    overlay.classList.remove("is-open");
    overlay.setAttribute("aria-hidden", "true");
    modal.setAttribute("aria-hidden", "true");
    document.body.style.overflow = "";
    openBtn?.focus();
  }

  function closeDropdown() {
    dropdown?.setAttribute("hidden", "");
    selectBtn?.setAttribute("aria-expanded", "false");
    selectWrap?.classList.remove("is-open");
  }

  function openDropdown() {
    dropdown?.removeAttribute("hidden");
    selectBtn?.setAttribute("aria-expanded", "true");
    selectWrap?.classList.add("is-open");
  }

  function toggleDropdown() {
    const isOpen = selectWrap?.classList.contains("is-open");
    if (isOpen) closeDropdown();
    else openDropdown();
  }

  function selectOption(option) {
    const value = option.getAttribute("data-value");
    options.forEach(function (o) {
      o.classList.remove("affirmation-modal__option--selected");
      o.removeAttribute("aria-selected");
    });
    option.classList.add("affirmation-modal__option--selected");
    option.setAttribute("aria-selected", "true");
    if (selectText) selectText.textContent = value === "8:00 AM Live" ? "8:00 AM Live" : value;
    if (selectText) selectText.style.color = "";
    closeDropdown();
  }

  if (openBtn) {
    openBtn.addEventListener("click", function () {
      openModal();
    });
  }

  if (closeBtn) {
    closeBtn.addEventListener("click", closeModal);
  }

  if (overlay) {
    overlay.addEventListener("click", function (e) {
      if (e.target === overlay) closeModal();
    });
  }

  if (selectBtn && dropdown) {
    selectBtn.addEventListener("click", function (e) {
      e.stopPropagation();
      toggleDropdown();
    });
  }

  options.forEach(function (opt) {
    opt.addEventListener("click", function (e) {
      e.stopPropagation();
      selectOption(opt);
    });
  });

  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") {
      if (selectWrap?.classList.contains("is-open")) {
        closeDropdown();
      } else if (overlay?.classList.contains("is-open")) {
        closeModal();
      }
    }
  });
})();
