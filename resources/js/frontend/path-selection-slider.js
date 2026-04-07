(function () {
  const slider = document.getElementById("pathSelectionSlider");
  const scrollbar = document.getElementById("pathSelectionScrollbar");
  const track = document.getElementById("pathSelectionScrollbarTrack");
  const thumb = document.getElementById("pathSelectionScrollbarThumb");

  if (!slider || !scrollbar || !track || !thumb) return;

  function isScrollVisible() {
    return window.innerWidth < 768;
  }

  function updateThumb() {
    if (!isScrollVisible()) return;
    const scrollWidth = slider.scrollWidth - slider.clientWidth;
    // Hide scrollbar when no overflow (both cards fit); show when scrollable
    if (scrollWidth <= 0) {
      scrollbar.style.display = "none";
      thumb.style.width = "100%";
      thumb.style.left = "0";
      return;
    }
    scrollbar.style.display = "block";
    const ratio = slider.clientWidth / slider.scrollWidth;
    const thumbWidthPct = Math.max(ratio * 100, 10);
    thumb.style.width = thumbWidthPct + "%";
    const maxLeft = 100 - thumbWidthPct;
    const leftPct = (slider.scrollLeft / scrollWidth) * maxLeft;
    thumb.style.left = leftPct + "%";
  }

  // Sync thumb on scroll
  slider.addEventListener("scroll", updateThumb);
  window.addEventListener("resize", updateThumb);
  window.addEventListener("load", function () {
    setTimeout(updateThumb, 50); // Allow layout/images to settle
  });
  updateThumb();
  requestAnimationFrame(updateThumb); // Re-run after paint

  // Drag to scroll on slider – smooth animation (no snap during drag, RAF updates)
  let isDragging = false;
  let startClientX;
  let startScrollLeft;
  let rafId = null;

  function applyScroll(clientX) {
    const deltaX = clientX - startClientX;
    const newScrollLeft = startScrollLeft - deltaX;
    const maxScroll = slider.scrollWidth - slider.clientWidth;
    slider.scrollLeft = Math.max(0, Math.min(newScrollLeft, maxScroll));
  }

  function onPointerMove(e) {
    if (!isDragging) return;
    e.preventDefault();
    const clientX = e.touches ? e.touches[0].clientX : e.clientX;
    if (rafId !== null) cancelAnimationFrame(rafId);
    rafId = requestAnimationFrame(function () {
      applyScroll(clientX);
      rafId = null;
    });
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
    if (e.target.closest("button, a, input, [role='button']")) return;
    e.preventDefault();
    isDragging = true;
    startClientX = e.clientX;
    startScrollLeft = slider.scrollLeft;
    slider.classList.add("is-dragging");
    slider.style.scrollBehavior = "auto";
  });

  slider.addEventListener("touchstart", function (e) {
    if (!isScrollVisible()) return;
    if (e.target.closest("button, a, input, [role='button']")) return;
    isDragging = true;
    startClientX = e.touches[0].clientX;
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

  // Click/drag on custom scrollbar track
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
})();
