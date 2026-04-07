/**
 * Frontend Calendar Helper
 * Generates Google and Outlook calendar links for workshops.
 */

export const CalendarHelper = {
    /**
     * Generate Google Calendar link
     */
    google(workshop) {
        const start = new Date(workshop.start_time).toISOString().replace(/-|:|\.\d\d\d/g, "");
        const end = new Date(workshop.end_time).toISOString().replace(/-|:|\.\d\d\d/g, "");
        const facilitator = workshop.coach?.coach_name || workshop.coach?.fullName || 'Coach';
        
        const params = new URLSearchParams({
            action: 'TEMPLATE',
            text: workshop.title,
            details: `Facilitator: ${facilitator}`,
            dates: `${start}/${end}`
        });
        
        return `https://www.google.com/calendar/render?${params.toString()}`;
    },

    /**
     * Generate Outlook link
     */
    outlook(workshop) {
        const start = new Date(workshop.start_time).toISOString().replace(/\.\d\d\d/, "");
        const end = new Date(workshop.end_time).toISOString().replace(/\.\d\d\d/, "");
        const facilitator = workshop.coach?.coach_name || workshop.coach?.fullName || 'Coach';

        const params = new URLSearchParams({
            path: '/calendar/action/compose',
            rru: 'addevent',
            subject: workshop.title,
            body: `Facilitator: ${facilitator}`,
            startdt: start,
            enddt: end
        });

        return `https://outlook.live.com/calendar/0/deeplink/compose?${params.toString()}`;
    }
};

/**
 * Show the calendar modal and set its links
 */
export function showCalendarModal(workshop) {
    const modal = document.getElementById('calendarModalOverlay');
    const googleLink = document.getElementById('googleCalendarLink');
    const outlookLink = document.getElementById('outlookCalendarLink');
    const closeBtn = document.getElementById('closeCalendarModal');
    const backBtn = document.querySelector('.icon-return-back-arrow');

    if (!modal) return;

    if (googleLink) googleLink.href = CalendarHelper.google(workshop);
    if (outlookLink) outlookLink.href = CalendarHelper.outlook(workshop);

    modal.style.display = 'flex';

    if (closeBtn) {
        closeBtn.onclick = () => modal.style.display = 'none';
    }
    if (backBtn) {
        backBtn.onclick = () => modal.style.display = 'none';
    }
}
