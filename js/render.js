export const escapeHtml = (value = '') => String(value).replace(/[&<>"']/g, char => ({
  '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
}[char]));

/** Rendered WordPress HTML to plain text: entities decoded, tags dropped. Parsed inertly, so nothing loads or runs. */
export const plainText = (html) => {
  const { body } = new DOMParser().parseFromString(`<body>${html ?? ''}`, 'text/html');
  body.querySelectorAll('script, style').forEach(node => node.remove());
  return body.textContent.replace(/\s+/g, ' ').trim();
};

/** Date from a CMS value, or null. "YYYY-MM-DD[ HH:MM[:SS]]" (space or T) is read as local wall-clock time. */
export const parseDate = (value) => {
  if (!value) return null;
  const parts = /^(\d{4})-(\d{2})-(\d{2})(?:[ T](\d{2}):(\d{2})(?::(\d{2}))?)?$/.exec(String(value).trim());
  if (parts) {
    const [year, month, day, hour, minute, second] = parts.slice(1).map(part => Number(part ?? 0));
    const date = new Date(year, month - 1, day, hour, minute, second);
    return date.getMonth() === month - 1 && date.getDate() === day ? date : null;
  }
  const date = new Date(value);
  return Number.isNaN(date.valueOf()) ? null : date;
};

export const dateLabel = (value, options = { year: 'numeric', month: 'short', day: 'numeric' }) =>
  parseDate(value)?.toLocaleDateString(undefined, options) ?? '';

const placeholderMarkup = (text, className) =>
  `<div class="placeholder ${className}" role="img" aria-label="${escapeHtml(text)} placeholder"><span>${escapeHtml(text.toUpperCase())}</span></div>`;

/**
 * An image, or a placeholder naming `fallback` when there is no URL or the image fails to load.
 * With an empty `fallback`, an image that fails is removed instead.
 * Both labels are HTML (rendered titles are fine): escape plain text first, or "<" in it is read as a tag.
 */
export const imageMarkup = (url, label, className = '', fallback = label) => {
  const text = plainText(fallback);
  return url
    ? `<img class="${className}" src="${escapeHtml(url)}" alt="${escapeHtml(plainText(label))}" data-fallback="${escapeHtml(text)}" loading="lazy" decoding="async">`
    : placeholderMarkup(text, className);
};

const replaceBroken = (img) => {
  if (img.dataset.fallback) img.outerHTML = placeholderMarkup(img.dataset.fallback, img.className);
  else img.remove();
};
// Listens on the document from the start, so it covers every imageMarkup() image whenever it is added...
document.addEventListener('error', ({ target }) => {
  if (target instanceof HTMLImageElement && 'fallback' in target.dataset) replaceBroken(target);
}, true);
// ...and any already in the page that failed before this script ran.
for (const img of document.querySelectorAll('img[data-fallback]')) if (img.complete && !img.naturalWidth) replaceBroken(img);

export const showError = (container, message) => {
  if (container) container.innerHTML = `<p class="empty-state">${escapeHtml(message)}</p>`;
};

/** Replaces a detail page's content with a heading and a message, and titles the page to match. */
export const showMessage = (container, heading, message) => {
  document.title = `${heading} | Feedback Magazine`;
  container.innerHTML = `<h1>${escapeHtml(heading)}</h1><p>${escapeHtml(message)}</p>`;
};
