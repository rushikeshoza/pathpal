(function () {
  function initializeWorkshopsScrollbarModule() {
  /**
   * Initializes a custom scrollbar for a workshop slider.
   * @param {HTMLElement} slider 
   */
  window.initializeWorkshopsScrollbar = function (slider) {
    if (slider.getAttribute('data-scrollbar-initialized')) return;
    slider.setAttribute('data-scrollbar-initialized', 'true');

    const scrollbarWrap = slider.nextElementSibling;
    if (!scrollbarWrap?.classList?.contains("home__scrollbar")) return;
    const track = scrollbarWrap.querySelector(".home__scrollbar-track");
    const thumb = scrollbarWrap.querySelector(".home__scrollbar-thumb");
    if (!track || !thumb) return;

    function isScrollVisible() {
      const scrollWidth = slider.scrollWidth - slider.clientWidth;
      return scrollWidth > 0;
    }

    function updateThumb() {
      const scrollWidth = slider.scrollWidth - slider.clientWidth;
      if (scrollWidth <= 0) {
        scrollbarWrap.style.display = "none";
        thumb.style.width = "100%";
        thumb.style.left = "0";
        return;
      }
      scrollbarWrap.style.display = "block";
      const ratio = slider.clientWidth / slider.scrollWidth;
      const thumbWidthPct = Math.max(ratio * 100, 10);
      thumb.style.width = thumbWidthPct + "%";
      const maxLeft = 100 - thumbWidthPct;
      const leftPct = (slider.scrollLeft / scrollWidth) * maxLeft;
      thumb.style.left = leftPct + "%";
    }

    slider.addEventListener("scroll", updateThumb);
    window.addEventListener("resize", updateThumb);
    setTimeout(updateThumb, 50);
    updateThumb();
    requestAnimationFrame(updateThumb);

    let isDragging = false;
    let startClientX;
    let startScrollLeft;
    let rafId = null;
    let scrollRafClientX = 0;

    function applyScroll(clientX) {
      const deltaX = clientX - startClientX;
      const newScrollLeft = startScrollLeft - deltaX;
      const maxScroll = slider.scrollWidth - slider.clientWidth;
      slider.scrollLeft = Math.max(0, Math.min(newScrollLeft, maxScroll));
    }

    function executeScrollRaf() {
      applyScroll(scrollRafClientX);
      rafId = null;
    }

    function onPointerMove(e) {
      if (!isDragging) return;
      e.preventDefault();
      scrollRafClientX = e.touches?.[0]?.clientX ?? e.clientX;
      if (rafId !== null) cancelAnimationFrame(rafId);
      rafId = requestAnimationFrame(executeScrollRaf);
    }

    function endDrag() {
      if (!isDragging) return;
      isDragging = false;
      slider.classList.remove("is-dragging");
      slider.style.scrollBehavior = "smooth";
      if (rafId !== null) {
        cancelAnimationFrame(rafId);
        rafId = null;
      }
    }

    slider.addEventListener("mousedown", function (e) {
      if (!isScrollVisible()) return;
      if (e.target?.closest("button, a, input, [role='button']")) return;
      e.preventDefault();
      isDragging = true;
      startClientX = e.clientX;
      startScrollLeft = slider.scrollLeft;
      slider.classList.add("is-dragging");
      slider.style.scrollBehavior = "auto";
    });

    slider.addEventListener("touchstart", function (e) {
      if (!isScrollVisible()) return;
      if (e.target?.closest("button, a, input, [role='button']")) return;
      isDragging = true;
      startClientX = e.touches?.[0]?.clientX ?? e.clientX;
      startScrollLeft = slider.scrollLeft;
      slider.classList.add("is-dragging");
      slider.style.scrollBehavior = "auto";
    }, { passive: true });

    document.addEventListener("mousemove", onPointerMove, { passive: false });
    document.addEventListener("touchmove", onPointerMove, { passive: false });

    document.addEventListener("mouseup", endDrag);
    document.addEventListener("mouseleave", endDrag);
    document.addEventListener("touchend", endDrag);
    document.addEventListener("touchcancel", endDrag);

    track.addEventListener("mousedown", function (e) {
      if (!isScrollVisible()) return;
      e.preventDefault();
      const rect = track.getBoundingClientRect();
      const clickX = e.clientX - rect.left;
      const pct = clickX / rect.width;
      const scrollWidth = slider.scrollWidth - slider.clientWidth;
      if (scrollWidth <= 0) return;
      slider.scrollLeft = pct * scrollWidth;
    });
  };

  // Auto-init existing scroll containers
  const scrollContainers = document.querySelectorAll(".home__scroll.home__scroll--workshops");
  scrollContainers.forEach(function (slider) {
    window.initializeWorkshopsScrollbar(slider);
  });
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initializeWorkshopsScrollbarModule, { once: true });
  } else {
    initializeWorkshopsScrollbarModule();
  }
})();
