import { get, image } from '../api.js';
import { escapeHtml, imageMarkup, showError } from '../render.js';

const teamRoot = document.querySelector('#team');
const contactRoot = document.querySelector('#contact-details');
try {
  let teamData;
  for (const endpoint of ['team-members', 'team']) {
    try { ({ data: teamData } = await get(endpoint, { per_page: 100, _embed: 1 })); break; } catch { /* Try the alternate common REST slug. */ }
  }
  teamRoot.innerHTML = teamData?.length ? teamData.map(person => {
    const name = person.title?.rendered || 'Team member';
    const biography = person.content?.rendered || '';
    return `<article class="team-card"><!-- Team portrait comes from the WordPress Featured Image. -->${imageMarkup(image(person), `Portrait of ${name}`)}
      <h3>${name}</h3><p class="position">${escapeHtml(person.acf?.position || '')}${person.acf?.pronouns ? `<br>${escapeHtml(person.acf.pronouns)}` : ''}</p>
      ${biography ? `<div class="bio">${biography}</div>` : ''}</article>`;
  }).join('') : '<p class="empty-state">No team members published yet.</p>';
} catch (error) { showError(teamRoot, 'Team information could not be loaded from WordPress.'); console.error(error); }

try {
  const { data: pages } = await get('pages', { slug: 'contact' });
  contactRoot.innerHTML = pages[0]?.content?.rendered || '<p class="empty-state">Add contact details to the WordPress Contact page.</p>';
} catch (error) { showError(contactRoot, 'Contact details could not be loaded from WordPress.'); console.error(error); }
