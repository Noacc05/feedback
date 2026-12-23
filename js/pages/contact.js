import { get, image } from '../api.js';
import { escapeHtml, imageMarkup, plainText, showError } from '../render.js';

const teamRoot = document.querySelector('#team');
const contactRoot = document.querySelector('#contact-details');

/** WordPress HTML without the blank paragraphs its editor leaves behind; '' when nothing is left. */
const tidyHtml = (html) => {
  const { body } = new DOMParser().parseFromString(html ?? '', 'text/html');
  const isBlank = node => !node.textContent.trim() && !node.querySelector('img, picture, video, audio, iframe, svg, form, input');
  body.querySelectorAll('p').forEach(node => { if (isBlank(node)) node.remove(); });
  return isBlank(body) ? '' : body.innerHTML.trim();
};

const line = (className, value) => {
  const text = String(value || '').trim();
  return text ? `<p class="${className}">${escapeHtml(text)}</p>` : '';
};

const memberMarkup = (person) => {
  const name = plainText(person.title?.rendered) || 'Team member';
  const biography = tidyHtml(person.content?.rendered);
  return `<article class="team-card"><!-- Team portrait comes from the WordPress Featured Image. -->
    ${imageMarkup(image(person), escapeHtml(`Portrait of ${name}`), 'portrait')}
    <div class="team-id"><h2>${escapeHtml(name)}</h2>${line('position', person.acf?.position)}${line('pronouns', person.acf?.pronouns)}</div>
    ${biography ? `<div class="bio">${biography}</div>` : ''}</article>`;
};

async function loadTeam() {
  try {
    const { data: team } = await get('team', { per_page: 100, _embed: 1 });
    // CSS lays out one person as a feature, and two or four as pairs.
    teamRoot.dataset.count = team.length;
    teamRoot.innerHTML = team.map(memberMarkup).join('') || '<p class="empty-state">No team members published yet.</p>';
  } catch (error) {
    showError(teamRoot, 'Team information could not be loaded from WordPress.');
    console.error(error);
  }
}

async function loadContact() {
  try {
    const { data: pages } = await get('pages', { slug: 'contact' });
    contactRoot.innerHTML = tidyHtml(pages[0]?.content?.rendered) || '<p class="empty-state">Add contact details to the WordPress Contact page.</p>';
  } catch (error) {
    showError(contactRoot, 'Contact details could not be loaded from WordPress.');
    console.error(error);
  }
}

loadTeam();
loadContact();
