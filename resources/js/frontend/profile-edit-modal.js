import $ from 'jquery';
import 'jquery-ui/ui/widgets/datepicker';
import 'jquery-ui/themes/base/all.css';

/**
 * Profile edit modal: each field’s markup lives in <template id="profile-edit-tpl-{key}">.
 * Only the active field is cloned into #profileEditModalSlot; nothing else renders in the popup.
 */
// Add z-index fix for datepicker if not already present
if (!document.getElementById('datepicker-zindex-fix')) {
  const style = document.createElement('style');
  style.id = 'datepicker-zindex-fix';
  style.textContent = '.ui-datepicker { z-index: 9999 !important; }';
  document.head.appendChild(style);
}

(function () {
  const modal = document.getElementById("profileEditModal");
  const slot = document.getElementById("profileEditModalSlot");
  if (!modal || !slot) return;

  const saveBtn = document.getElementById("profileEditModalSave");
  const backBtn = document.getElementById("profileEditModalBack");
  const backdrop = modal.querySelector(".profile-edit-modal__backdrop");

  let activeTrigger = null;

  function openModal(trigger) {
    const key = trigger.dataset.profileEdit;
    if (!key) return;

    const tpl = document.getElementById(`profile-edit-tpl-${key}`);
    if (!tpl || tpl.tagName !== "TEMPLATE") return;

    slot.replaceChildren(tpl.content.cloneNode(true));

    if (typeof window.initCustomSelect === "function") {
      window.initCustomSelect(slot);
    }

    // Initialize datepicker for DOB
    if (key === 'age' || key === 'date_of_birth') {
      const dobInput = slot.querySelector('input[name="value"]');
      if (dobInput) {
        $(dobInput).datepicker({
          dateFormat: 'dd/mm/yy',
          maxDate: 0,
          changeMonth: true,
          changeYear: true,
          yearRange: "-100:+0",
          appendTo: slot,
          onSelect: function (dateText) {
            $(this).val(dateText).trigger('change');
          }
        });
      }
    }

    // Initialize Location logic (State -> City cascading)
    if (key === 'location') {
      initLocationCascading(slot);
    }

    activeTrigger = trigger;
    modal.classList.add("is-open");
    modal.setAttribute("aria-hidden", "false");
    document.body.style.overflow = "hidden";

    const firstField = slot.querySelector("input, select, textarea, button");
    firstField?.focus();
  }

  /**
   * Cascading selects logic for location modal.
   * Mirroring KYC logic but for modal context.
   */
  function initLocationCascading(container) {
    const stateSelect = container.querySelector('[name="state_id"]');
    const cityList = container.querySelector('.custom-select__list');

    // Bind state change
    if (stateSelect) {
      stateSelect.addEventListener('change', function () {
        const stateId = this.value;
        if (!stateId) return;

        fetch(`/get-cities/${stateId}`, {
          headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
          .then(res => res.json())
          .then(result => {
            if (result.success && cityList) {
              let html = '';
              for (const city of result.data) {
                html += `<li role="option" class="custom-select__option" data-value="${city.id}">
                        ${city.name}
                        <span class="custom-select__check" aria-hidden="true"><i class="icon-check-mark"></i></span>
                      </li>`;
              }
              cityList.innerHTML = html;
              // Re-bind click events for new options
              if (typeof window.initCustomSelect === 'function') {
                const root = cityList.closest('.custom-select');
                // Temporarily remove init attribute to force re-bind if needed, 
                // but bindOne check it. Better use initCustomSelect(root).
                root.removeAttribute('data-custom-select-init');
                window.initCustomSelect(root);
              }
            }
          });
      });

      // If we have a state but no cities in list, trigger load
      if (stateSelect.value && !cityList?.children.length) {
        stateSelect.dispatchEvent(new Event('change'));
      }
    }
  }

  function closeModal() {
    slot.replaceChildren();
    modal.classList.remove("is-open");
    modal.setAttribute("aria-hidden", "true");
    document.body.style.overflow = "";
    activeTrigger?.focus();
    activeTrigger = null;
  }

  document.querySelectorAll(".profile__info-edit[data-profile-edit]").forEach((btn) => {
    btn.addEventListener("click", () => openModal(btn));
  });

  backBtn?.addEventListener("click", closeModal);
  backdrop?.addEventListener("click", closeModal);

  saveBtn?.addEventListener("click", (e) => {
    // Instead of just closing, trigger form submission if present
    const form = slot.querySelector("form");
    if (form) {
      // Create a hidden submit button and click it to trigger native 'submit' event
      // This ensures 'submit' event listeners on document (like profile-tab.js) are called.
      const tmpBtn = document.createElement('button');
      tmpBtn.type = 'submit';
      tmpBtn.style.display = 'none';
      form.appendChild(tmpBtn);
      tmpBtn.click();
      tmpBtn.remove();
    } else {
      closeModal();
    }
  });

  document.addEventListener("keydown", (e) => {
    if (e.key !== "Escape" || !modal.classList.contains("is-open")) return;
    if (slot.querySelector(".custom-select.is-open")) return;
    e.preventDefault();
    closeModal();
  });
})();
