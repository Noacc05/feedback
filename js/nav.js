// Detail pages belong to the section that lists them.
const sections = { article: 'articles', issue: 'issues' };

// "/issues.html", "/issues" and "/issues/" are the same page; "/" is index.
const pagePath = path => path.replace(/\/+$/, match => (path === match ? '/' : ''))
  .replace(/\/$/, '/index').replace(/\.html$/, '');

const current = pagePath(location.pathname);
const section = current.replace(/[^/]+$/, name => sections[name] ?? name);

for (const link of document.querySelectorAll('.nav-links a')) {
  const target = pagePath(new URL(link.href).pathname);
  if (target === current) link.setAttribute('aria-current', 'page');
  else if (target === section) link.setAttribute('aria-current', 'true');
}
