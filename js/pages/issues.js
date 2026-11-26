import { get, image } from '../api.js';

const grid = document.querySelector('#issues');

const { data } = await get('issues', { per_page: 100, _embed: 1 });
data.sort((a, b) => b.acf.issue_number - a.acf.issue_number);

grid.innerHTML = data.map(i => `
  <article class="issue-card">
    <img src="${image(i)}" alt="Cover of ${i.title.rendered}">
    <h2>${i.title.rendered}</h2>
    <p>Issue #${i.acf.issue_number}</p>
    <a class="btn" href="${i.acf.pdf}" download>Download PDF</a>
  </article>`).join('');