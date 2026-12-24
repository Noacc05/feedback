import { getAllIssues, image } from '../api.js';
import { escapeHtml, dateLabel, imageMarkup, parseDate, plainText, showError } from '../render.js';

const grid = document.querySelector('#issues');
const status = document.querySelector('#issue-status');
const search = document.querySelector('#issue-search');
const field = search.closest('.search-field');

// "Zoë’s “Loud” Issue" -> ['zoes', 'loud', 'issue']
const words = text => text.normalize('NFD').replace(/[\p{M}'’]/gu, '').toLowerCase().match(/[\p{L}\p{N}]+/gu) ?? [];

/**
 * Every word typed must match: "FB#12", "FB-12" and "#12" by issue number, 1-2 digits exactly, anything else by prefix.
 * 1-2 digits only mean the day of the month next to that month's name ("Aug 15").
 */
const matcher = (query) => {
  const numbers = [];
  const terms = words(query.replace(/(?:\bfb[\s-]*#?|#)\s*0*(\d+)/gi, (_, number) => { numbers.push(number); return ' '; }));
  return ({ number, text, months, day }) => {
    const dated = terms.some(term => term.length > 2 && months.some(month => month.startsWith(term)));
    return numbers.every(wanted => wanted === number)
      && terms.every(term => (/^\d{1,2}$/.test(term)
        ? text.includes(term) || (dated && day === term)
        : [...text, ...months].some(word => word.startsWith(term))));
  };
};

const filter = (entries) => {
  let matches = entries.filter(matcher(search.value));
  // "20" on the way to "2026".
  if (!matches.length) matches = entries.filter(({ year }) => year.startsWith(search.value.trim()));
  const shown = matches.length;
  for (const entry of entries) entry.card.hidden = !matches.includes(entry);
  status.className = shown ? 'sr-only' : 'empty-state';
  if (!shown) status.textContent = 'No matching issues.';
  else status.textContent = search.value.trim() ? `${shown} matching ${shown === 1 ? 'issue' : 'issues'}.` : '';
};

/** Keeps the search in the address, so it survives Back and can be shared. */
const saveSearch = () => {
  const url = new URL(location.href);
  if (search.value.trim()) url.searchParams.set('q', search.value);
  else url.searchParams.delete('q');
  history.replaceState(history.state, '', url);
};

try {
  const data = await getAllIssues({ _embed: 1 });
  data.sort((a, b) => Number(b.acf?.issue_no || 0) - Number(a.acf?.issue_no || 0));
  const issues = data.map(issue => ({
    issue,
    title: plainText(issue.title?.rendered) || 'Issue',
    number: String(issue.acf?.issue_no || ''),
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
      text: words(`${title} issue fb ${number} ${dateLabel(issue.date, { year: 'numeric' })}`),
      months: words(`${dateLabel(issue.date, { month: 'short' })} ${dateLabel(issue.date, { month: 'long' })}`),
      day: String(parseDate(issue.date)?.getDate() ?? ''),
      year: String(parseDate(issue.date)?.getFullYear() ?? ''),
    }));
    search.disabled = false;
    search.value = new URLSearchParams(location.search).get('q') ?? '';
    if (search.value) filter(entries);
    search.addEventListener('input', () => { filter(entries); saveSearch(); });
  } else field.hidden = true;
} catch (error) {
  field.hidden = true;
  showError(grid, 'Issues could not be loaded from WordPress.');
  console.error(error);
}
