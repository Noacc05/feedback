import { get } from '../api.js';
import { escapeHtml, dateLabel, plainText, showError } from '../render.js';
import { eventTimes, hasTime, sameDay } from '../event.js';

const root = document.querySelector('#schedule');
const DATE = { weekday: 'long', month: 'long', day: 'numeric', year: 'numeric' };
const TIME = { hour: 'numeric', minute: '2-digit' };
const WEEKDAYS = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

const timeLabel = date => date.toLocaleTimeString(undefined, TIME);

const toEvent = (post) => {
  const times = eventTimes(post.acf);
  return times && { ...times, id: Number(post.id), post, name: plainText(post.title?.rendered) || 'Event' };
};

const whenLabel = ({ start, end, endHasTime }) => {
  const from = dateLabel(start, hasTime(start) ? { ...DATE, ...TIME } : DATE);
  if (!end) return from;
  if (!sameDay(start, end)) return `${from} – ${dateLabel(end, endHasTime ? { ...DATE, ...TIME } : DATE)}`;
  return hasTime(start) ? `${from} – ${timeLabel(end)}` : `${from}, until ${timeLabel(end)}`;
};

const entryMarkup = (event) => {
  const { location, event_datetime: raw } = event.post.acf;
  const content = event.post.content?.rendered?.trim();
  return `<article class="event-entry panel" id="event-${event.id}" tabindex="-1" aria-labelledby="event-${event.id}-title"><h3 id="event-${event.id}-title">${event.post.title?.rendered || 'Event'}</h3><p class="event-date"><time datetime="${escapeHtml(String(raw).trim().slice(0, hasTime(event.start) ? 16 : 10))}">${escapeHtml(whenLabel(event))}</time></p>${location ? `<p>${escapeHtml(location)}</p>` : ''}${content ? `<div class="event-copy">${content}</div>` : ''}</article>`;
};

const render = (events) => {
  const now = new Date();
  const upcoming = events.filter(event => event.until > now);
  const past = events.filter(event => event.until <= now).reverse();
  let month = new Date(now.getFullYear(), now.getMonth(), 1);

  root.innerHTML = `<div class="calendar"><div class="calendar-controls"><button type="button" id="month-prev" aria-label="Previous month"><svg viewBox="0 0 24 40" aria-hidden="true"><path d="M22 2 4 20l18 18z"/></svg></button><h2 id="month-name" aria-live="polite"></h2><button type="button" id="month-next" aria-label="Next month"><svg viewBox="0 0 24 40" aria-hidden="true"><path d="M2 2l18 18L2 38z"/></svg></button></div>
    <table class="calendar-grid" aria-labelledby="month-name"><thead><tr>${WEEKDAYS.map(day => `<th scope="col"><span aria-hidden="true">${day.slice(0, 2)}</span><span class="sr-only">${day}</span></th>`).join('')}</tr></thead><tbody></tbody></table>
    <div class="month-events"></div></div>
    <section class="schedule-events" aria-labelledby="upcoming-title"><h2 class="page-title" id="upcoming-title">Upcoming Events</h2><div class="grid">${upcoming.map(entryMarkup).join('') || '<p class="empty-state">No upcoming events.</p>'}</div></section>
    ${past.length ? `<section class="schedule-events past-events" aria-labelledby="past-title"><h2 id="past-title">Past Events</h2><div class="grid">${past.map(entryMarkup).join('')}</div></section>` : ''}`;

  const inMonth = event => event.firstDay < new Date(month.getFullYear(), month.getMonth() + 1, 1) && event.lastDay >= month;

  const dayCell = (date) => {
    const matches = events.filter(event => event.firstDay <= date && event.lastDay >= date);
    const today = sameDay(date, new Date());
    const day = date.getDate();
    let inner = `<span class="calendar-day">${day}</span>`;
    if (matches.length) {
      const label = `${today ? 'Today, ' : ''}${dateLabel(date, { month: 'long', day: 'numeric' })}: ${matches.map(event => event.name).join('; ')}`;
      inner = `<a class="calendar-day has-event" href="#event-${matches[0].id}" data-events="${matches.map(event => event.id).join(' ')}" aria-label="${escapeHtml(label)}">${day}${matches.length > 1 ? `<small>×${matches.length}</small>` : ''}</a>`;
    }
    return `<td${today ? ' class="is-today" aria-current="date"' : ''}>${inner}</td>`;
  };

  const drawMonth = () => {
    const year = month.getFullYear(), index = month.getMonth();
    const name = month.toLocaleDateString(undefined, { month: 'long', year: 'numeric' });
    const cells = Array(month.getDay()).fill('<td></td>');
    for (let day = 1; day <= new Date(year, index + 1, 0).getDate(); day++) cells.push(dayCell(new Date(year, index, day)));
    while (cells.length % 7) cells.push('<td></td>');
    const rows = [];
    for (let i = 0; i < cells.length; i += 7) rows.push(`<tr>${cells.slice(i, i + 7).join('')}</tr>`);
    root.querySelector('#month-name').textContent = name;
    root.querySelector('.calendar-grid tbody').innerHTML = rows.join('');
    // Lists every event of the month, so days with several events lead to each of them.
    const matches = events.filter(inMonth);
    root.querySelector('.month-events').innerHTML = matches.length
      ? `<ul aria-label="${escapeHtml(`Events in ${name}`)}">${matches.map(event => `<li><a href="#event-${event.id}"><span>${escapeHtml(dateLabel(event.start, { month: 'short', day: 'numeric' }))}</span> ${escapeHtml(event.name)}</a></li>`).join('')}</ul>`
      : `<p class="empty-state">No events in ${escapeHtml(name)}.</p>`;
  };

  // Marks the event named in the URL (and any others on the clicked day), then moves view and focus to it.
  const showHash = (dayIds = [], behavior = 'auto') => {
    root.querySelectorAll('.is-marked').forEach(node => node.classList.remove('is-marked'));
    const id = Number(/^#event-(\d+)$/.exec(location.hash)?.[1]);
    const event = events.find(item => item.id === id);
    if (!event) return;
    if (!inMonth(event)) {
      month = new Date(event.start.getFullYear(), event.start.getMonth(), 1);
      drawMonth();
    }
    [id, ...dayIds].forEach(item => root.querySelector(`#event-${item}`)?.classList.add('is-marked'));
    const entry = root.querySelector(`#event-${id}`);
    entry.focus({ preventScroll: true });
    entry.scrollIntoView({ block: 'start', behavior });
  };

  const changeMonth = (step) => {
    month = new Date(month.getFullYear(), month.getMonth() + step, 1);
    drawMonth();
  };
  root.querySelector('#month-prev').addEventListener('click', () => changeMonth(-1));
  root.querySelector('#month-next').addEventListener('click', () => changeMonth(1));

  let clickedIds = [];
  root.querySelector('.calendar').addEventListener('click', (click) => {
    const link = click.target.closest('a');
    if (!link || click.ctrlKey || click.metaKey || click.shiftKey || click.altKey) return;
    const ids = link.dataset.events?.split(' ') ?? [];
    if (link.hash === location.hash) showHash(ids); // no hashchange when the link is followed twice
    else clickedIds = ids;
  });
  addEventListener('hashchange', () => { showHash(clickedIds); clickedIds = []; });

  drawMonth();
  showHash([], 'instant');
};

try {
  const { data } = await get('events', { per_page: 100 });
  render(data.map(toEvent).filter(Boolean).sort((a, b) => a.start - b.start));
} catch (error) {
  showError(root, 'The schedule could not be loaded. Please try again later.');
  root.firstElementChild.setAttribute('role', 'alert');
  console.error(error);
}
