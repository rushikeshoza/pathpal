document.addEventListener("DOMContentLoaded", () => {
  const profilePanel = document.querySelector(".profile__panel");
  if (!profilePanel) return;

  const tabGroups = profilePanel.querySelectorAll("[data-tab-group]");

  const activateTab = (group, targetPanelName, persist = false) => {
    const tabs = group.querySelectorAll("[data-tab-target]");
    tabs.forEach((tab) => {
      const isActive = tab.getAttribute("data-tab-target") === targetPanelName;
      tab.classList.toggle("is-active", isActive);
      tab.setAttribute("aria-selected", isActive ? "true" : "false");
    });

    const container = group.parentElement;
    const panels = container.querySelectorAll(":scope > .profile__tab-panel");
    panels.forEach((panel) => {
      const isActive = panel.getAttribute("data-tab-panel") === targetPanelName;
      panel.classList.toggle("is-active", isActive);
      panel.hidden = !isActive;
    });

    if (persist) {
      const groupKey = group.getAttribute("data-tab-group") || "default";
      const storageKey = `profile-tab-active-${groupKey}`;
      try {
        window.localStorage.setItem(storageKey, targetPanelName);
      } catch (e) {
        // Ignore storage failures (e.g., private mode)
      }
    }
  };

  tabGroups.forEach((group) => {
    const tabs = group.querySelectorAll("[data-tab-target]");
    tabs.forEach((tab) => {
      tab.setAttribute("role", "tab");
      tab.setAttribute("aria-selected", tab.classList.contains("is-active") ? "true" : "false");
      tab.addEventListener("click", (event) => {
        event.preventDefault();
        const target = tab.getAttribute("data-tab-target");
        if (!target) return;
        activateTab(group, target, true);
      });
    });

    // Restore last active tab if available, otherwise use the markup default
    const groupKey = group.getAttribute("data-tab-group") || "default";
    const storageKey = `profile-tab-active-${groupKey}`;
    let initialTarget = null;

    try {
      initialTarget = window.localStorage.getItem(storageKey);
    } catch (e) {
      initialTarget = null;
    }

    if (!initialTarget) {
      const activeTab = group.querySelector(".is-active[data-tab-target]");
      if (activeTab) {
        initialTarget = activeTab.getAttribute("data-tab-target");
      }
    }

    if (initialTarget) {
      activateTab(group, initialTarget);
    }
  });
});
