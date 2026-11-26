export const escapeHtml = (value = '') => String(value).replace(/[&<>"']/g, char => ({
  '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
}[char]));

export const dateLabel = (value, options = { year: 'numeric', month: 'short', day: 'numeric' }) => {
  if (!value) return '';
  const date = new Date(value);
  return Number.isNaN(date.valueOf()) ? '' : date.toLocaleDateString(undefined, options);
};

export const imageMarkup = (url, label, className = '') => url
  ? `<img class="${className}" src="${escapeHtml(url)}" alt="${escapeHtml(label)}">`
  : `<div class="placeholder ${className}" role="img" aria-label="${escapeHtml(label)} placeholder"><span>${escapeHtml(label.toUpperCase())}</span></div>`;

export const showError = (container, message) => {
  if (container) container.innerHTML = `<p class="empty-state">${escapeHtml(message)}</p>`;
};
