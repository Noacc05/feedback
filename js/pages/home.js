import { get, getAllIssues, getHomePage, image } from '../api.js';
import { escapeHtml, plainText, dateLabel, imageMarkup } from '../render.js';
import { eventTimes, hasTime } from '../event.js';
import { takeGalleryPhotos, startCarousel } from '../carousel.js';

const aboutRoot = document.querySelector('#about-copy');
const carouselRoot = document.querySelector('#carousel');
const eventsRoot = document.querySelector('#home-events');
const issueRoot = document.querySelector('#new-issue');

async function loadAbout() {
  const page = await getHomePage();
  // A template is inert, so gallery images do not load before they are moved to the carousel.
  const template = document.createElement('template');
  template.innerHTML = page?.content?.rendered ?? '';
  const photos = takeGalleryPhotos(template.content);
  aboutRoot.innerHTML = template.innerHTML;
  // The WordPress editor leaves blank paragraphs (often just &nbsp;) behind.
  for (const p of aboutRoot.querySelectorAll('p')) {
    if (!p.textContent.trim() && !p.querySelector('img, picture, video, audio, iframe, svg')) p.remove();
  }
  aboutRoot.hidden = !aboutRoot.children.length && !aboutRoot.textContent.trim();
  startCarousel(carouselRoot, photos);
}

const eventDate = start => dateLabel(start, {
  weekday: 'short', month: 'short', day: 'numeric', ...(hasTime(start) && { hour: 'numeric', minute: '2-digit' }),
});

const eventMarkup = ({ id, title, acf }, { start }) => `<li><a href="events.html#event-${id}">
  <strong>${title?.rendered || 'Event'}</strong>
  ${acf.location ? `<span>${escapeHtml(acf.location)}</span>` : ''}
  <span class="event-date">${escapeHtml(eventDate(start))}</span>
</a></li>`;

async function loadEvents() {
  const { data } = await get('events', { per_page: 100 });
  const now = new Date();
  const upcoming = data
    .map(event => ({ event, times: eventTimes(event.acf) }))
    .filter(({ times }) => times?.until > now)
    .sort((a, b) => a.times.start - b.times.start)
    .slice(0, 4);
  eventsRoot.innerHTML = upcoming.map(({ event, times }) => eventMarkup(event, times)).join('')
    || '<li class="home-status">No upcoming events.</li>';
}

const issueMessage = (text) => {
  issueRoot.innerHTML = `<div class="placeholder"><span>${escapeHtml(text)}</span></div>`;
};

async function loadIssue() {
  const issues = await getAllIssues({ _embed: 1 });
  const [latest] = issues.sort((a, b) => Number(b.acf?.issue_no || 0) - Number(a.acf?.issue_no || 0));
  if (!latest) return issueMessage('No issues published yet.');
  const title = plainText(latest.title?.rendered) || 'Issue';
  const number = latest.acf?.issue_no;
  // Cover is the issue's WordPress Featured Image.
  issueRoot.innerHTML = `<a href="issue.html?slug=${encodeURIComponent(latest.slug)}">
    ${imageMarkup(image(latest), escapeHtml(`${title} cover`), 'issue-cover')}
    <h3>${number ? `Issue: FB#${escapeHtml(number)}` : escapeHtml(title)}</h3>
  </a><p>${escapeHtml(dateLabel(latest.date))}</p>`;
}

// Each column loads on its own, so one failed request leaves the others intact.
loadAbout().catch(error => { aboutRoot.hidden = true; carouselRoot.hidden = true; console.error(error); });
loadEvents().catch(error => {
  eventsRoot.innerHTML = '<li class="home-status">Could not load upcoming events.</li>';
  console.error(error);
});
loadIssue().catch(error => { issueMessage('Could not load the new issue.'); console.error(error); });
