import { get } from '../api.js';
import { escapeHtml, dateLabel, showError } from '../render.js';

const root = document.querySelector('#schedule');
try {
  const { data } = await get('events', { per_page: 100 });
  const events = data.filter(event => event.acf?.event_datetime).sort((a, b) => new Date(a.acf.event_datetime) - new Date(b.acf.event_datetime));
  let month = new Date(); month = new Date(month.getFullYear(), month.getMonth(), 1);
  root.innerHTML = `<div class="calendar"><div class="calendar-controls"><button type="button" id="month-prev" aria-label="Previous month"><svg viewBox="0 0 24 40" aria-hidden="true"><path d="M22 2 4 20l18 18z"/></svg></button><h2 id="month-name"></h2><button type="button" id="month-next" aria-label="Next month"><svg viewBox="0 0 24 40" aria-hidden="true"><path d="M2 2l18 18L2 38z"/></svg></button></div><div id="calendar-grid" class="calendar-grid"></div></div><section class="schedule-events"><h2 class="page-title">Events</h2><div id="event-list" class="grid"></div></section>`;
  const drawMonth = () => {
    const year = month.getFullYear(), monthIndex = month.getMonth();
    document.querySelector('#month-name').textContent = month.toLocaleDateString(undefined, { month: 'long', year: 'numeric' });
    const firstDay = new Date(year, monthIndex, 1).getDay();
    const days = new Date(year, monthIndex + 1, 0).getDate();
    const headings = ['Su', 'Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa'];
    const cells = headings.map(day => `<div class="calendar-cell weekday">${day}</div>`);
    for (let i = 0; i < firstDay; i++) cells.push('<div class="calendar-cell" aria-hidden="true"></div>');
    for (let day = 1; day <= days; day++) {
      const matches = events.filter(event => {
        const date = new Date(event.acf.event_datetime);
        return date.getFullYear() === year && date.getMonth() === monthIndex && date.getDate() === day;
      });
      cells.push(`<div class="calendar-cell ${matches.length ? 'has-event' : ''}">${matches.length ? `<a href="#event-${matches[0].id}" aria-label="${matches.length} event${matches.length > 1 ? 's' : ''} on ${escapeHtml(month.toLocaleDateString(undefined, { month: 'long' }))} ${day}">${day}</a>` : day}</div>`);
    }
    document.querySelector('#calendar-grid').innerHTML = cells.join('');
  };
  document.querySelector('#month-prev').addEventListener('click', () => { month.setMonth(month.getMonth() - 1); drawMonth(); });
  document.querySelector('#month-next').addEventListener('click', () => { month.setMonth(month.getMonth() + 1); drawMonth(); });
  drawMonth();
  const list = document.querySelector('#event-list');
  list.innerHTML = events.length ? events.map(event => `<article class="event-entry panel" id="event-${event.id}"><h3>${event.title?.rendered || 'Event'}</h3><p class="event-date">${escapeHtml(dateLabel(event.acf.event_datetime, { weekday: 'long', month: 'long', day: 'numeric', year: 'numeric', hour: 'numeric', minute: '2-digit' }))}${event.acf.end_datetime ? ` – ${escapeHtml(dateLabel(event.acf.end_datetime, { hour: 'numeric', minute: '2-digit' }))}` : ''}</p>${event.acf.location ? `<p>${escapeHtml(event.acf.location)}</p>` : ''}<div>${event.content?.rendered || ''}</div></article>`).join('') : '<p class="empty-state">No events published yet.</p>';
} catch (error) { showError(root, 'Schedule could not be loaded from WordPress.'); console.error(error); }
