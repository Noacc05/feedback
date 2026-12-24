const DELAY = 5000;
const SWIPE = 40;

/** Removes the Gallery blocks from `content` and returns their photos as [{ source: <img>, caption: <figcaption> or null }]. */
export function takeGalleryPhotos(content) {
  return [...content.querySelectorAll('.wp-block-gallery')].flatMap((gallery) => {
    gallery.remove();
    return [...gallery.querySelectorAll('img[src]')].map(source => ({
      source, caption: source.closest('figure').querySelector(':scope > figcaption'),
    }));
  });
}

function slideFor({ source, caption }) {
  const slide = document.createElement('figure');
  slide.className = 'carousel-slide';
  const img = document.createElement('img');
  img.alt = source.alt || 'Photo';
  // "sizes" is also the size the browser takes the photo to be, so it must not exceed the real width
  // or small photos are enlarged. 650px is the widest the box gets.
  const width = Number(source.getAttribute('width'));
  if (width && source.srcset) {
    img.sizes = `min(${width}px, 100vw, 650px)`;
    img.dataset.srcset = source.srcset;
  }
  img.dataset.src = source.src;
  slide.append(img);
  if (caption?.textContent.trim()) {
    const text = document.createElement('figcaption');
    text.innerHTML = caption.innerHTML;
    slide.append(text);
  }
  return slide;
}

/** Starts loading a slide's photo, the first time it is needed. */
function load(slide) {
  const img = slide.querySelector('img');
  if (!img.dataset.src) return;
  if (img.dataset.srcset) img.srcset = img.dataset.srcset;
  img.src = img.dataset.src;
  delete img.dataset.src;
}

export function startCarousel(root, photos) {
  const find = name => root.querySelector(`.carousel-${name}`);
  const box = find('slides');
  const toggle = find('toggle');
  const status = find('status');
  const slides = photos.map(slideFor);
  let current = slides[0];
  let paused = matchMedia('(prefers-reduced-motion: reduce)').matches;
  let hovered = false;
  let focused = false;
  let timer;

  // The next photo comes DELAY after the last change, or after whatever was holding the carousel ends.
  const schedule = () => {
    clearTimeout(timer);
    if (slides.length > 1 && !paused && !hovered && !focused && !document.hidden) timer = setTimeout(() => move(1), DELAY);
  };

  const show = (slide, announce = false) => {
    current = slide;
    const index = slides.indexOf(slide);
    const count = slides.length;
    slides.forEach((item, i) => {
      item.classList.toggle('is-current', item === slide);
      item.setAttribute('aria-label', `Photo ${i + 1} of ${count}`);
    });
    // Only this photo and its neighbours load, however long the gallery is.
    for (const step of [0, 1, count - 1]) load(slides[(index + step) % count]);
    status.setAttribute('aria-live', announce ? 'polite' : 'off');
    status.innerHTML = `<span class="sr-only">Photo </span>${index + 1} of ${count}`;
    find('controls').hidden = count < 2;
    schedule();
  };

  const move = (step, announce) => {
    show(slides[(slides.indexOf(current) + step + slides.length) % slides.length], announce);
  };

  const skipBroken = (slide) => {
    const index = slides.indexOf(slide);
    slides.splice(index, 1);
    slide.remove();
    if (slides.length) show(slide === current ? slides[index % slides.length] : current);
    else { clearTimeout(timer); root.hidden = true; }
  };

  const labelToggle = () => {
    toggle.textContent = paused ? 'Play' : 'Pause';
    toggle.setAttribute('aria-label', `${toggle.textContent} photos`);
  };

  root.hidden = !slides.length;
  if (!slides.length) return;
  for (const slide of slides) slide.querySelector('img').addEventListener('error', () => skipBroken(slide));
  box.append(...slides);
  labelToggle();
  show(current);

  find('previous').addEventListener('click', () => move(-1, true));
  find('next').addEventListener('click', () => move(1, true));
  toggle.addEventListener('click', () => {
    paused = !paused;
    // Pressing Play starts the photos even though the pointer or focus is still on the button.
    hovered = focused = false;
    labelToggle();
    schedule();
  });

  // Touch has no hover, and a clicked button keeps focus, so neither of those may hold the carousel.
  root.addEventListener('pointerenter', ({ pointerType }) => { hovered = pointerType === 'mouse'; schedule(); });
  root.addEventListener('pointerleave', () => { hovered = false; schedule(); });
  root.addEventListener('focusin', ({ target }) => { focused = target.matches(':focus-visible'); schedule(); });
  root.addEventListener('focusout', () => { focused = false; schedule(); });
  document.addEventListener('visibilitychange', schedule);

  // The browser cancels the pointer when it takes the gesture for scrolling or zooming.
  let start = null;
  box.addEventListener('pointerdown', (event) => { start = event.pointerType === 'mouse' || !event.isPrimary ? null : event; });
  box.addEventListener('pointercancel', () => { start = null; });
  box.addEventListener('pointerup', (event) => {
    const across = start ? event.clientX - start.clientX : 0;
    const down = start ? event.clientY - start.clientY : 0;
    start = null;
    if (Math.abs(across) > SWIPE && Math.abs(across) > Math.abs(down)) move(across < 0 ? 1 : -1, true);
  });
}
