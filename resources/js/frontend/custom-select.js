/**
 * Reusable custom listbox (BEM: .custom-select).
 * Init on load; call window.initCustomSelect(container) after injecting HTML (e.g. template clones).
 * Options: use <span class="custom-select__check" aria-hidden="true"><i class="icon-check-mark"></i></span> for the check.
 */
(function () {
  "use strict";

  function getLabelText(optionEl) {
    var clone = optionEl.cloneNode(true);
    var checks = clone.querySelectorAll(".custom-select__check");
    checks.forEach(function (c) {
      c.remove();
    });
    return clone.textContent.replace(/\s+/g, " ").trim();
  }

  function closeDropdown(root) {
    var trigger = root.querySelector(".custom-select__trigger");
    var list = root.querySelector(".custom-select__list");
    if (list) list.setAttribute("hidden", "");
    if (trigger) trigger.setAttribute("aria-expanded", "false");
    root.classList.remove("is-open");
  }

  function openDropdown(root) {
    document.querySelectorAll(".custom-select.is-open").forEach(function (other) {
      if (other !== root) closeDropdown(other);
    });
    var trigger = root.querySelector(".custom-select__trigger");
    var list = root.querySelector(".custom-select__list");
    if (list) list.removeAttribute("hidden");
    if (trigger) trigger.setAttribute("aria-expanded", "true");
    root.classList.add("is-open");
  }

  function toggleDropdown(root) {
    if (root.classList.contains("is-open")) closeDropdown(root);
    else openDropdown(root);
  }

  function syncValueState(root) {
    var valueEl = root.querySelector(".custom-select__value");
    var has =
      valueEl &&
      valueEl.textContent.trim() &&
      !/^select\b/i.test(valueEl.textContent.trim());
    root.classList.toggle("custom-select--has-value", !!has);
  }

  function selectOption(root, optionEl) {
    const isMulti = root.hasAttribute("data-multi");
    var trigger = root.querySelector(".custom-select__trigger");
    var list = root.querySelector(".custom-select__list");
    var valueEl = root.querySelector(".custom-select__value");
    var hiddenInput = root.querySelector('input[type="hidden"].custom-select__native');
    var options = list ? list.querySelectorAll('[role="option"]') : [];

    if (isMulti) {
      optionEl.classList.toggle("custom-select__option--selected");
      const isSelected = optionEl.classList.contains("custom-select__option--selected");
      optionEl.setAttribute("aria-selected", isSelected ? "true" : "false");

      const selectedOptions = Array.from(list.querySelectorAll(".custom-select__option--selected"));
      const labels = selectedOptions.map(opt => getLabelText(opt));
      const values = selectedOptions.map(opt => opt.getAttribute("data-value") || getLabelText(opt));

      if (valueEl) valueEl.textContent = labels.length > 0 ? labels.join(", ") : (valueEl.getAttribute("data-placeholder") || "Select options");
      if (hiddenInput) {
        // Use JSON for array-like values if it looks like one, or just comma separated
        hiddenInput.value = JSON.stringify(values);
      }
    } else {
      var value = optionEl.getAttribute("data-value");
      if (value == null || value === "") {
        value = getLabelText(optionEl);
      }
      var label = getLabelText(optionEl);

      options.forEach(function (o) {
        o.classList.remove("custom-select__option--selected");
        o.removeAttribute("aria-selected");
      });
      optionEl.classList.add("custom-select__option--selected");
      optionEl.setAttribute("aria-selected", "true");

      if (valueEl) valueEl.textContent = label;
      if (hiddenInput) hiddenInput.value = value;
      closeDropdown(root);
      if (trigger) trigger.focus();
    }

    syncValueState(root);
  }

  function bindOne(root) {
    if (root.getAttribute("data-custom-select-init")) return;
    root.setAttribute("data-custom-select-init", "true");

    var trigger = root.querySelector(".custom-select__trigger");
    var list = root.querySelector(".custom-select__list");
    if (!trigger || !list) return;

    trigger.addEventListener("click", function (e) {
      e.stopPropagation();
      toggleDropdown(root);
    });

    list.querySelectorAll('[role="option"]').forEach(function (opt) {
      opt.addEventListener("click", function (e) {
        e.stopPropagation();
        selectOption(root, opt);
      });
    });

    // Initial selected state from DOM
    var selected = list.querySelector(".custom-select__option--selected");
    if (selected) {
      var valueEl = root.querySelector(".custom-select__value");
      if (valueEl && !valueEl.textContent.trim()) {
        valueEl.textContent = getLabelText(selected);
      }
      syncValueState(root);
    } else {
      syncValueState(root);
    }
  }

  function initCustomSelect(root) {
    var scope = root || document;
    var nodes = [];
    if (scope.nodeType === 9) {
      nodes = Array.prototype.slice.call(scope.querySelectorAll(".custom-select"));
    } else if (scope.classList && scope.classList.contains("custom-select")) {
      nodes = [scope];
    } else if (scope.querySelectorAll) {
      nodes = Array.prototype.slice.call(scope.querySelectorAll(".custom-select"));
    }
    nodes.forEach(bindOne);
  }

  document.addEventListener("click", function () {
    document.querySelectorAll(".custom-select.is-open").forEach(closeDropdown);
  });

  document.addEventListener("keydown", function (e) {
    if (e.key !== "Escape") return;
    var open = document.querySelector(".custom-select.is-open");
    if (open) {
      e.preventDefault();
      e.stopImmediatePropagation();
      closeDropdown(open);
      var t = open.querySelector(".custom-select__trigger");
      if (t) t.focus();
    }
  });

  window.initCustomSelect = initCustomSelect;

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", function () {
      initCustomSelect(document);
    });
  } else {
    initCustomSelect(document);
  }
})();
