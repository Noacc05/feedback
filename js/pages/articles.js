import { get, image } from '../api.js';
import { escapeHtml, dateLabel, imageMarkup, showError } from '../render.js';

const root = document.querySelector('#articles');
const plainText = value => {
  const node = document.createElement('div'); node.innerHTML = value || '';
  return (node.textContent || '').trim();
};
try {
  const { data } = await get('articles', { per_page: 100, _embed: 1 });
  root.innerHTML = data.length ? data.map(article => {
    const title = article.title?.rendered || 'Untitled article';
    const byline = article.acf?.byline;
    const excerpt = plainText(article.excerpt?.rendered || article.content?.rendered).slice(0, 280);
    const cover = image(article);
    return `<article class="article-card">
      <h2><a href="article.html?slug=${encodeURIComponent(article.slug)}">${title}</a></h2>
      <p class="byline">${byline ? `By ${escapeHtml(byline)} · ` : ''}${escapeHtml(dateLabel(article.date))}</p>
      ${cover ? `<!-- Article photo comes from the WordPress Featured Image. -->${imageMarkup(cover, `Article image for ${plainText(title)}`)}` : '<!-- Article image content goes here when supplied in WordPress. --><div class="placeholder" role="img" aria-label="Article image placeholder"><span>ARTICLE IMAGE</span></div>'}
      <p>${escapeHtml(excerpt)}${excerpt.length >= 280 ? '…' : ''}</p>
    </article>`;
  }).join('') : '<p class="empty-state">No articles published yet.</p>';
} catch (error) { showError(root, 'Articles could not be loaded from WordPress.'); console.error(error); }
