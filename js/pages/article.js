import { get, image } from '../api.js';

const slug = new URLSearchParams(location.search).get('slug');
const { data: [post] } = await get('articles', { slug, _embed: 1 });

document.title = post.title.rendered;
document.querySelector('#article').innerHTML = `
  <h1>${post.title.rendered}</h1>
  <p class="byline">By ${post.acf.byline} · ${new Date(post.date).toLocaleDateString()}</p>
  <div class="content">${post.content.rendered}</div>`;