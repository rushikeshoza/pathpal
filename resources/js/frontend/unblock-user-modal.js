/**
 * Blocked accounts: opens the same chrome as profile-edit-modal with unblock-specific copy.
 */
(function () {
  const modal = document.getElementById("unblockUserModal");
  if (!modal) return;

  const backdrop = modal.querySelector(".profile-edit-modal__backdrop");
  const backBtn = document.getElementById("unblockModalBack");
  const cancelBtn = document.getElementById("unblockModalCancel");
  const confirmBtn = document.getElementById("unblockModalConfirm");

  let activeTrigger = null;

  function openModal(trigger) {
    activeTrigger = trigger;
    modal.classList.add("is-open");
    modal.setAttribute("aria-hidden", "false");
    document.body.style.overflow = "hidden";
    confirmBtn?.focus();
  }

  function closeModal() {
    modal.classList.remove("is-open");
    modal.setAttribute("aria-hidden", "true");
    document.body.style.overflow = "";
    activeTrigger?.focus();
    activeTrigger = null;
  }

  document.querySelectorAll("[data-unblock-open]").forEach((btn) => {
    btn.addEventListener("click", () => openModal(btn));
  });

  backdrop?.addEventListener("click", closeModal);
  backBtn?.addEventListener("click", closeModal);
  cancelBtn?.addEventListener("click", closeModal);
  confirmBtn?.addEventListener("click", async () => {
    if (!activeTrigger) return;
    const userId = activeTrigger.dataset.userId;
    const panel = document.querySelector(".profile__panel");
    const unblockRouteBase = panel?.dataset.routeUnblockBase;
    const csrfToken = panel?.dataset.csrf;

    if (!userId || !unblockRouteBase) return;

    confirmBtn.disabled = true;
    confirmBtn.innerText = "Unblocking...";

    try {
      const response = await fetch(`${unblockRouteBase}/${userId}`, {
        method: "POST",
        headers: {
          "X-CSRF-TOKEN": csrfToken,
          "Content-Type": "application/json",
        },
      });
      const result = await response.json();
      if (result.success) {
        activeTrigger.closest(".profile__likes-item")?.remove();
        if (document.querySelectorAll(".profile__likes-item").length === 0) {
          location.reload();
        }
        closeModal();
      } else {
        alert(result.error || "Failed to unblock user");
      }
    } catch (error) {
      console.error("Unblock failed:", error);
    } finally {
      confirmBtn.disabled = false;
      confirmBtn.innerText = "Unblock";
    }
  });

  document.addEventListener("keydown", (e) => {
    if (e.key !== "Escape" || !modal.classList.contains("is-open")) return;
    e.preventDefault();
    closeModal();
  });
})();
