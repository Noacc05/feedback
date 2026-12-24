import { get, image } from '../api.js';
import { escapeHtml, plainText, dateLabel, showError } from '../render.js';

const root = document.querySelector('#articles');
const EXCERPT_LENGTH = 280;

/** Plain-text teaser cut at a word boundary, with an ellipsis only when something was left out. */
const teaser = (html) => {
  const full = plainText(html);
  // WordPress marks its own automatic cut with "[…]".
  const text = full.replace(/\s*(?:\[\s*(?:…|\.{3})\s*\]|…|\.{3})$/, '');
  if (text === full && text.length <= EXCERPT_LENGTH) return text;
  const cut = text.length > EXCERPT_LENGTH
    ? text.slice(0, EXCERPT_LENGTH + 1).replace(/\s+\S*$/, '').slice(0, EXCERPT_LENGTH)
    : text;
  return `${cut.replace(/[\s.,;:–—-]+$/, '')}…`;
};

const card = (article) => {
  const href = `article.html?slug=${encodeURIComponent(article.slug)}`;
  const byline = plainText(article.acf?.byline);
  const text = teaser(article.excerpt?.rendered) || teaser(article.content?.rendered);
  // Article photo comes from the WordPress Featured Image. Its link repeats the title link, so
  // it is for pointers only: keyboards and screen readers get the title link once.
  const cover = image(article);
  return `<article class="article-card">
      <h2><a href="${href}">${article.title?.rendered || 'Untitled article'}</a></h2>
      <p class="byline">${[byline && `By ${escapeHtml(byline)}`, escapeHtml(dateLabel(article.date))].filter(Boolean).join(' · ')}</p>
      ${cover ? `<a class="card-image" href="${href}" tabindex="-1" aria-hidden="true"><img src="${escapeHtml(cover)}" alt="" loading="lazy" decoding="async"></a>` : ''}
      ${text ? `<p>${escapeHtml(text)}</p>` : ''}
    </article>`;
};

// A photo that fails to load gives its space back to the text.
root.addEventListener('error', event => event.target.closest('.card-image')?.remove(), true);

try {
  const { data } = await get('articles', { per_page: 100, _embed: 1 });
  root.innerHTML = data.length ? data.map(card).join('') : '<p class="empty-state">No articles published yet.</p>';
} catch (error) { showError(root, 'Articles could not be loaded from WordPress.'); console.error(error); }
