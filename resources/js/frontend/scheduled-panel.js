(function () {
  const scheduledEl = document.getElementById("scheduled");
  const panelContent = document.getElementById("scheduledPanelContent");
  const panel = document.getElementById("scheduledPanel");
  const scheduledBtn = document.getElementById("scheduledBtn");
  const backBtn = document.getElementById("scheduledPanelBack");
  const sidebar = document.querySelector(".home__sidebar");

  if (!scheduledEl || !panelContent || !panel || !scheduledBtn || !backBtn || !sidebar) return;

  const BP_LG = 1025;

  function isSmallViewport() {
    return window.innerWidth < BP_LG;
  }

  function moveScheduledToPanel() {
    if (scheduledEl.parentNode === panelContent) return;
    panelContent.appendChild(scheduledEl);
  }

  function moveScheduledToSidebar() {
    if (scheduledEl.parentNode === sidebar) return;
    sidebar.appendChild(scheduledEl);
  }

  function updatePosition() {
    if (isSmallViewport()) {
      moveScheduledToPanel();
    } else {
      moveScheduledToSidebar();
      closePanel();
    }
  }

  function openPanel() {
    panel.classList.add("is-open");
    panel.setAttribute("aria-hidden", "false");
    backBtn.focus();
  }

  function closePanel() {
    panel.classList.remove("is-open");
    panel.setAttribute("aria-hidden", "true");
    scheduledBtn.focus();
  }

  scheduledBtn.addEventListener("click", function () {
    if (!isSmallViewport()) return;
    openPanel();
  });

  backBtn.addEventListener("click", function () {
    closePanel();
  });

  document.addEventListener("click", function (e) {
    if (
      panel.classList.contains("is-open") &&
      !panel.contains(e.target) &&
      !scheduledBtn.contains(e.target)
    ) {
      closePanel();
    }
  });

  window.addEventListener("resize", function () {
    updatePosition();
  });

  updatePosition();
})();
