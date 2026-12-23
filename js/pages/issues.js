import { get, image } from '../api.js';
import { escapeHtml, dateLabel, imageMarkup, plainText, showError } from '../render.js';

const grid = document.querySelector('#issues');
const status = document.querySelector('#issue-status');
const search = document.querySelector('#issue-search');
const field = search.closest('.search-field');

// "Zoë’s “Loud” Issue" -> ['zoes', 'loud', 'issue']
const words = text => text.normalize('NFD').replace(/[\p{M}'’]/gu, '').toLowerCase().match(/[\p{L}\p{N}]+/gu) ?? [];

/** Every word typed must match: "FB#12" and "#12" by issue number, 1-2 digits exactly, anything else by prefix. */
const matcher = (query) => {
  const numbers = [];
  const terms = words(query.replace(/(?:\bfb\s*#?|#)\s*0*(\d+)/gi, (_, number) => { numbers.push(number); return ' '; }));
  return ({ number, text }) => numbers.every(wanted => wanted === number)
    && terms.every(term => text.some(word => (/^\d{1,2}$/.test(term) ? word === term : word.startsWith(term))));
};

const filter = (entries) => {
  const matches = matcher(search.value);
  let shown = 0;
  for (const entry of entries) {
    entry.card.hidden = !matches(entry);
    if (!entry.card.hidden) shown += 1;
  }
  status.className = shown ? 'sr-only' : 'empty-state';
  if (!shown) status.textContent = 'No matching issues.';
  else status.textContent = search.value.trim() ? `${shown} matching ${shown === 1 ? 'issue' : 'issues'}.` : '';
};

try {
  const { data } = await get('issues', { per_page: 100, _embed: 1 });
  data.sort((a, b) => Number(b.acf?.issue_number || 0) - Number(a.acf?.issue_number || 0));
  const issues = data.map(issue => ({
    issue,
    title: plainText(issue.title?.rendered) || 'Issue',
    number: String(issue.acf?.issue_number || ''),
  }));
  grid.innerHTML = issues.map(({ issue, title, number }) => {
    const name = number ? `FB#${number}` : title;
    // The title is shown too, unless it only repeats the number ("Issue 12").
    const subtitle = number && !/^(issue|fb|feedback)?[\s:#]*\d+$/i.test(title) ? title : '';
    return `<article class="issue-card">
      <a href="issue.html?slug=${encodeURIComponent(issue.slug)}">
        <!-- Issue cover image comes from the WordPress Featured Image. -->
        <div class="issue-cover">${imageMarkup(image(issue), '', '', escapeHtml(`${name} cover`))}</div>
        <h2>Issue: ${escapeHtml(name)}</h2>${subtitle ? `<p>${escapeHtml(subtitle)}</p>` : ''}
      </a>
      <p>${escapeHtml(dateLabel(issue.date))}</p>
    </article>`;
  }).join('') || '<p class="empty-state">No issues published yet.</p>';

  if (issues.length) {
    const cards = grid.querySelectorAll('.issue-card');
    const entries = issues.map(({ issue, title, number }, index) => ({
      card: cards[index],
      number: number.replace(/^0+/, ''),
      text: words(`${title} issue fb ${number} ${dateLabel(issue.date)} ${dateLabel(issue.date, { month: 'long' })}`),
    }));
    search.disabled = false;
    search.addEventListener('input', () => filter(entries));
  } else field.hidden = true;
} catch (error) {
  field.hidden = true;
  showError(grid, 'Issues could not be loaded from WordPress.');
  console.error(error);
}
