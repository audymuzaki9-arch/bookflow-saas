import { Calendar } from '@fullcalendar/core';
import dayGridPlugin from '@fullcalendar/daygrid';

/**
 * Tenant workspace calendar. Renders upcoming appointments as colored
 * events, loaded from the JSON feed of the calendar page.
 */
const el = document.getElementById('calendar');

if (el) {
    const calendar = new Calendar(el, {
        plugins: [dayGridPlugin],
        initialView: 'dayGridMonth',
        firstDay: 1,
        height: 'auto',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: '',
        },
        events: {
            url: el.dataset.eventsUrl,
            method: 'GET',
            extraParams: () => ({ _token: document.querySelector('meta[name="csrf-token"]')?.content ?? '' }),
        },
        eventContent(info) {
            return { html: `<span class="truncate">${info.event.title}</span>` };
        },
    });

    calendar.on('loading', () => el.classList.add('opacity-60'));
    calendar.render();
}
