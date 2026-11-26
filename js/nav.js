const currentPage = location.pathname.split('/').pop() || 'index.html';
const activePage = currentPage === 'article.html' ? 'articles.html' : currentPage;

for (const link of document.querySelectorAll('.nav-links a')) {
  if (link.getAttribute('href') === activePage) {
    link.setAttribute('aria-current', 'page');
  }
}
