import { getHomePage, httpUrl, image } from './api.js';

// The header photo is the Featured Image of the WordPress "home" page. Its address is remembered,
// so the next page can show it at once instead of waiting for WordPress.
const KEY = 'header-photo';
const slot = document.querySelector('.header-image-slot');
let photo = null;

// Storage can be blocked by the browser; the photo then just arrives a little later.
const recall = () => {
  try { return httpUrl(localStorage.getItem(KEY)); } catch { return ''; }
};
const remember = (url) => {
  try {
    if (url) localStorage.setItem(KEY, url);
    else localStorage.removeItem(KEY);
  } catch { /* see above */ }
};

/** Shows the photo once it has loaded. Without one, or if it is broken, the slot's striped background is left. */
function show(url) {
  if (url && url === photo?.src) return;
  if (!url) {
    photo = null;
    slot.replaceChildren();
    remember('');
    return;
  }
  const img = new Image();
  photo = img;
  img.alt = '';
  img.onload = () => {
    if (img !== photo) return;
    slot.replaceChildren(img);
    remember(url);
  };
  img.onerror = () => { if (img === photo) show(''); };
  img.src = url;
}

const remembered = recall();
if (remembered) show(remembered);
// If WordPress cannot be reached, a remembered photo stays.
getHomePage().then(page => show(page ? httpUrl(image(page)) : ''), () => {});
