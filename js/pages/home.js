import { get, image } from '../api.js';
import { escapeHtml, dateLabel, imageMarkup } from '../render.js';

const eventsRoot = document.querySelector('#home-events');
const issueRoot = document.querySelector('#new-issue');

try {
  const [{ data: issues }, { data: events }, { data: pages }] = await Promise.all([
    get('issues', { per_page: 100, _embed: 1 }),
    get('events', { per_page: 100 }),
    get('pages', { slug: 'home' }),
  ]);
  issues.sort((a, b) => Number(b.acf?.issue_number || 0) - Number(a.acf?.issue_number || 0));
  const latest = issues[0];
  if (latest) {
    const number = latest.acf?.issue_number;
    issueRoot.innerHTML = `<!-- Cover is the issue's WordPress Featured Image. -->${imageMarkup(image(latest), 'Issue cover image')}<h3>New Issue${number ? `: FB#${escapeHtml(number)}` : ''}</h3><p>${escapeHtml(dateLabel(latest.date))}</p>`;
  } else issueRoot.innerHTML = '<p class="empty-state">No issues published yet.</p>';

  const upcoming = events.filter(event => event.acf?.event_datetime && new Date(event.acf.event_datetime) >= new Date())
    .sort((a, b) => new Date(a.acf.event_datetime) - new Date(b.acf.event_datetime)).slice(0, 4);
  eventsRoot.innerHTML = upcoming.length ? upcoming.map(event => `<li><a href="events.html"><strong>${event.title?.rendered || 'Event'}</strong>${event.acf?.location ? `<span>${escapeHtml(event.acf.location)}</span>` : ''}<span class="event-date">${escapeHtml(dateLabel(event.acf?.event_datetime, { weekday: 'short', month: 'short', day: 'numeric', hour: 'numeric', minute: '2-digit' }))}</span></a></li>`).join('') : '<li class="empty-state">No upcoming events.</li>';

  if (pages[0]?.content?.rendered) document.querySelector('#about-copy').innerHTML = pages[0].content.rendered;
} catch (error) {
  eventsRoot.innerHTML = '<li class="empty-state">Could not load upcoming events.</li>';
  issueRoot.querySelector('p').textContent = 'Issue content could not be loaded.';
  console.error(error);
}
