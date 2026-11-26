import { get, image } from '../api.js';
import { escapeHtml, dateLabel, imageMarkup, showError } from '../render.js';

const grid = document.querySelector('#issues');
try {
  const { data } = await get('issues', { per_page: 100, _embed: 1 });
  data.sort((a, b) => Number(b.acf?.issue_number || 0) - Number(a.acf?.issue_number || 0));
  const items = data.map(issue => {
    const title = issue.title?.rendered || 'Issue';
    const number = issue.acf?.issue_number;
    const date = dateLabel(issue.date);
    const pdf = issue.acf?.pdf;
    return `<article class="issue-card" data-search="${escapeHtml(`${title} ${number ?? ''}`.toLowerCase())}">
      <!-- Issue cover image comes from the WordPress Featured Image. -->
      ${imageMarkup(image(issue), `Issue cover ${title}`)}
      <h2>Issue: ${number ? `FB#${escapeHtml(number)}` : escapeHtml(title)}</h2><p>${escapeHtml(date)}</p>
      ${pdf ? `<a class="download" href="${escapeHtml(pdf)}" target="_blank" rel="noopener">Open issue PDF</a>` : ''}
    </article>`;
  });
  grid.innerHTML = items.length ? items.join('') : '<p class="empty-state">No issues published yet.</p>';
  document.querySelector('#issue-search').addEventListener('input', event => {
    const query = event.target.value.trim().toLowerCase();
    for (const card of grid.querySelectorAll('.issue-card')) card.hidden = !card.dataset.search.includes(query);
  });
} catch (error) { showError(grid, 'Issues could not be loaded from WordPress.'); console.error(error); }
