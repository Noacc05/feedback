import { get, getIssues, image, acfId } from '../api.js';
import { escapeHtml, plainText, dateLabel, imageMarkup, showMessage } from '../render.js';

const root = document.querySelector('#article');
const slug = new URLSearchParams(location.search).get('slug')?.trim();

/** Adds the related issue to the byline once it arrives; the article never waits for it. */
async function linkIssue(value) {
  const id = acfId(value);
  if (!id) return;
  try {
    const { data: [issue] } = await getIssues({ include: id });
    if (!issue) return;
    const number = issue.acf?.issue_no;
    const label = number ? `Issue FB#${number}` : plainText(issue.title?.rendered) || 'Related issue';
    const byline = root.querySelector('.byline');
    byline.insertAdjacentHTML('beforeend', `${byline.textContent ? ' · ' : ''}<a href="issue.html?slug=${encodeURIComponent(issue.slug)}">${escapeHtml(label)}</a>`);
  } catch (error) { console.error('Could not load the related issue.', error); }
}

function render(post) {
  const title = post.title?.rendered || 'Untitled article';
  const byline = plainText(post.acf?.byline);
  // Article image comes from the WordPress Featured Image; without one the text simply starts.
  const cover = image(post);
  const alt = post._embedded?.['wp:featuredmedia']?.[0]?.alt_text || `Article image for ${title}`;
  document.title = `${plainText(title)} | Feedback Magazine`;
  root.innerHTML = `<h1>${title}</h1><p class="byline">${[byline && `By ${escapeHtml(byline)}`, escapeHtml(dateLabel(post.date))].filter(Boolean).join(' · ')}</p>
    ${cover ? imageMarkup(cover, alt, 'article-image', '') : ''}
    <div class="content">${post.content?.rendered || ''}</div>
    <a class="back-button" href="articles.html">&larr; All Articles</a>`;
  linkIssue(post.acf?.issue);
}

if (!slug) showMessage(root, 'Article not found', 'This link does not say which article to open. Choose one from All Articles.');
else try {
  const { data: [post] } = await get('articles', { slug, _embed: 1 });
  if (post) render(post);
  else showMessage(root, 'Article not found', 'There is no article at this address. Choose another from All Articles.');
} catch (error) {
  showMessage(root, 'Article could not load', 'The article could not be loaded from WordPress. Please try again later.');
  console.error(error);
}
