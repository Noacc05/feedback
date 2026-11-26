import { get, image } from '../api.js';
import { escapeHtml, dateLabel, imageMarkup, showError } from '../render.js';

const root = document.querySelector('#article');
const slug = new URLSearchParams(location.search).get('slug');
if (!slug) showError(root, 'Choose an article from Read Articles.');
else try {
  const { data } = await get('articles', { slug, _embed: 1 });
  const post = data[0];
  if (!post) throw new Error('Article not found');
  document.title = `${post.title?.rendered || 'Article'} | Feedback Magazine`;
  const byline = post.acf?.byline;
  let issueLabel = '';
  if (post.acf?.issue) {
    try {
      const relatedId = Number(post.acf.issue);
      const { data: relatedIssues } = await get('issues', { include: relatedId, _embed: 1 });
      const issue = relatedIssues[0];
      if (issue) issueLabel = ` · <a href="issues.html">Issue FB#${escapeHtml(issue.acf?.issue_number ?? issue.title?.rendered ?? '')}</a>`;
    } catch (error) { console.error('Could not load the related issue.', error); }
  }
  const cover = image(post);
  root.innerHTML = `<h1>${post.title?.rendered || 'Article'}</h1><p class="byline">${byline ? `By ${escapeHtml(byline)} · ` : ''}${escapeHtml(dateLabel(post.date))}${issueLabel}</p>
    ${cover ? `<!-- Article image comes from the WordPress Featured Image. -->${imageMarkup(cover, `Article image for ${post.title?.rendered || ''}`)}` : '<!-- Add the article image as its WordPress Featured Image. --><div class="placeholder" role="img" aria-label="Article image placeholder"><span>ARTICLE IMAGE</span></div>'}
    <div class="content">${post.content?.rendered || ''}</div>`;
} catch (error) { showError(root, 'Article could not be loaded from WordPress.'); console.error(error); }
