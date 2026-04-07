(function () {
  const monthYearEl = document.getElementById("calendarMonthYear");
  const calendarDaysEl = document.getElementById("calendarDays");
  const prevBtn = document.getElementById("calendarPrev");
  const nextBtn = document.getElementById("calendarNext");

  if (!monthYearEl || !calendarDaysEl || !prevBtn || !nextBtn) return;

  let currentDate = new Date();

  function renderCalendar(date) {
    calendarDaysEl.innerHTML = "";

    const year = date.getFullYear();
    const month = date.getMonth();

    const firstDay = new Date(year, month, 1);
    const lastDay = new Date(year, month + 1, 0);

    const firstDayIndex = (firstDay.getDay() + 6) % 7;
    const totalDays = lastDay.getDate();

    monthYearEl.textContent = date.toLocaleString("default", {
      month: "long",
      year: "numeric",
    });

    // Previous month placeholder cells
    for (let i = 0; i < firstDayIndex; i++) {
      const div = document.createElement("div");
      div.classList.add("calendar__day", "calendar__day--inactive");
      div.setAttribute("aria-hidden", "true");
      calendarDaysEl.appendChild(div);
    }

    // Current month days
    for (let i = 1; i <= totalDays; i++) {
      const div = document.createElement("div");
      div.classList.add("calendar__day");
      div.textContent = i;
      div.setAttribute("role", "gridcell");
      div.setAttribute("aria-selected", "false");

      div.addEventListener("click", function () {
        document.querySelectorAll(".calendar__days .calendar__day").forEach(function (d) {
          d.classList.remove("calendar__day--active");
          d.setAttribute("aria-selected", "false");
        });
        div.classList.add("calendar__day--active");
        div.setAttribute("aria-selected", "true");
      });

      calendarDaysEl.appendChild(div);
    }
  }

  prevBtn.addEventListener("click", function () {
    currentDate.setMonth(currentDate.getMonth() - 1);
    renderCalendar(currentDate);
  });

  nextBtn.addEventListener("click", function () {
    currentDate.setMonth(currentDate.getMonth() + 1);
    renderCalendar(currentDate);
  });

  renderCalendar(currentDate);
})();
