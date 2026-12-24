import { getIssues, image, acfId, fileUrl } from '../api.js';
import { escapeHtml, dateLabel, imageMarkup, plainText, showMessage } from '../render.js';

const VENDOR = new URL('../vendor/pdfjs/', import.meta.url);
const MAX_PIXELS = 16_000_000; // iOS Safari refuses canvases over 16.7 million pixels.
const ZOOM_STEP = 1.25;
const ZOOM_MIN = 0.5;
const ZOOM_MAX = 5;

const root = document.querySelector('#issue');
const slug = new URLSearchParams(location.search).get('slug');

/** Opens the PDF with pdf.js, or throws if it cannot be fetched or this browser cannot run pdf.js. */
async function openPdf(url, onProgress) {
  const pdfjs = await import(new URL('pdf.min.js', VENDOR).href);
  pdfjs.GlobalWorkerOptions.workerSrc = new URL('pdf.worker.min.js', VENDOR).href;
  const open = async (options) => {
    const task = pdfjs.getDocument({ url, wasmUrl: new URL('wasm/', VENDOR).href, verbosity: 0, ...options });
    task.onProgress = onProgress;
    try { return await task.promise; } catch (error) { task.destroy(); throw error; }
  };
  try {
    // Fetches only the parts of the file being read, where the server supports it.
    return await open({ disableAutoFetch: true, disableStream: true });
  } catch (error) {
    if (['InvalidPDFException', 'PasswordException'].includes(error.name)) throw error;
    return open({ disableRange: true });
  }
}

function startReader(reader, doc, url) {
  const $ = selector => reader.querySelector(selector);
  const bar = $('.reader-bar');
  const nav = $('.reader-nav');
  const stage = $('.reader-stage');
  const pageText = $('.reader-text');
  const [previous, next, zoomOut, fit, zoomIn, full] = ['previous', 'next', 'out', 'fit', 'in', 'full'].map(name => $(`[data-do="${name}"]`));
  const roomy = matchMedia('(min-width: 761px) and (min-height: 500px)');

  let number = 1;
  let zoom = 1;
  let job = 0;
  let task = null;
  let broken = false; // Something in this document failed to load.
  let reopening = null;
  let shown = null; // { number, page, canvas, width, ratio }

  // aria-disabled, not disabled, so the button keeps keyboard focus at the first and last page.
  const enable = (button, on) => button.setAttribute('aria-disabled', String(!on));

  /** CSS width of the page: whole page on desktop, full width on phones, times the zoom. */
  function pageWidth(page) {
    const { width, height } = page.getViewport({ scale: 1 });
    const room = Math.max(280, innerHeight - bar.offsetHeight - 24);
    stage.style.maxHeight = roomy.matches ? `${room}px` : '';
    const across = stage.offsetWidth / width;
    const scale = roomy.matches ? Math.min(across, room / height) : across;
    return Math.max(1, Math.floor(width * scale * zoom));
  }

  function resizeCanvas(canvas, width) {
    // Keep the middle of the view in the middle.
    const x = (stage.scrollLeft + stage.clientWidth / 2) / stage.scrollWidth;
    const y = (stage.scrollTop + stage.clientHeight / 2) / stage.scrollHeight;
    canvas.style.width = `${width}px`;
    stage.scrollLeft = x * stage.scrollWidth - stage.clientWidth / 2;
    stage.scrollTop = y * stage.scrollHeight - stage.clientHeight / 2;
    stage.tabIndex = stage.scrollWidth > stage.clientWidth || stage.scrollHeight > stage.clientHeight ? 0 : -1;
  }

  /** pdf.js never asks again for data that failed to arrive, so recovering takes a new document. */
  async function reopen() {
    const old = doc;
    doc = await openPdf(url);
    broken = false;
    old.loadingTask.destroy();
  }

  /** Draws the current page. A newer call replaces an unfinished one; the old page stays until the new one is ready. */
  async function draw() {
    job += 1;
    const mine = job;
    task?.cancel();
    task = null;
    reader.setAttribute('aria-busy', 'true');
    let page;
    let source = doc;
    try {
      if (broken && shown?.number !== number) {
        await (reopening ??= reopen().finally(() => { reopening = null; }));
        if (mine !== job) return;
        source = doc;
      }
      page = await doc.getPage(number);
      if (mine !== job) return;
      const width = pageWidth(page);
      const base = page.getViewport({ scale: 1 });
      const cssScale = width / base.width;
      const ratio = Math.min(devicePixelRatio || 1, Math.sqrt(MAX_PIXELS / (width * base.height * cssScale)));
      const samePage = shown?.number === number;
      if (samePage) {
        resizeCanvas(shown.canvas, width);
        if (shown.width === width && shown.ratio === ratio) { reader.setAttribute('aria-busy', 'false'); return; }
      }
      const viewport = page.getViewport({ scale: cssScale * ratio });
      const canvas = document.createElement('canvas');
      canvas.width = Math.floor(viewport.width);
      canvas.height = Math.floor(viewport.height);
      canvas.style.width = `${width}px`;
      canvas.setAttribute('role', 'img');
      canvas.setAttribute('aria-label', `Page ${number} of ${doc.numPages}`);
      task = page.render({ canvas, viewport });
      await task.promise;
      if (mine !== job) return;
      task = null;

      const old = shown;
      shown = { number, page, canvas, width, ratio };
      const scroll = [stage.scrollLeft, stage.scrollTop];
      stage.replaceChildren(canvas);
      if (samePage) [stage.scrollLeft, stage.scrollTop] = scroll;
      else stage.scrollTo({ left: 0, top: 0, behavior: 'instant' });
      resizeCanvas(canvas, width);
      if (old) {
        old.canvas.width = 0; // Frees the bitmap at once; Safari otherwise holds on to it.
        if (!samePage) old.page.cleanup();
      }
      reader.setAttribute('aria-busy', 'false');
      if (!samePage) {
        // The canvas is only a picture: give screen readers the page's words.
        pageText.textContent = '';
        const { items } = await page.getTextContent();
        if (shown?.page === page) pageText.textContent = items.map(item => item.str + (item.hasEOL ? ' ' : '')).join('');
      }
    } catch (error) {
      if (error.name !== 'RenderingCancelledException' && source === doc) broken = true;
      if (mine !== job || error.name === 'RenderingCancelledException') {
        // Skipped past before it was drawn: drop what was loaded for it.
        if (page && page.pageNumber !== number && page !== shown?.page) page.cleanup();
        return;
      }
      console.error(error);
      reader.setAttribute('aria-busy', 'false');
      if (shown?.number === number) return;
      shown = null;
      pageText.textContent = '';
      stage.innerHTML = `<div class="empty-state"><p>This page could not be displayed. Try again, or
        <a href="${escapeHtml(url)}" target="_blank" rel="noopener">open the PDF<span class="sr-only"> (new tab)</span></a>.</p>
        ${button('retry', 'Try again')}</div>`;
      $('[data-do="retry"]').addEventListener('click', () => {
        stage.tabIndex = -1; // Keeps keyboard focus in the reader when the button goes.
        stage.focus();
        draw();
      });
    }
  }

  function goTo(target) {
    if (target < 1 || target > doc.numPages || target === number) return;
    number = target;
    update();
    draw();
    // On phones a page is taller than the screen: start the new one from its top.
    if (stage.getBoundingClientRect().top < 0) {
      reader.scrollTop = 0; // In full screen the reader itself scrolls.
      reader.scrollIntoView({ block: 'start', behavior: 'instant' });
    }
  }

  function zoomTo(value) {
    const target = Math.min(ZOOM_MAX, Math.max(ZOOM_MIN, value));
    if (target === zoom) return;
    zoom = target;
    update();
    draw();
  }

  function update() {
    $('.reader-count').textContent = `Page ${number} of ${doc.numPages}`;
    enable(previous, number > 1);
    enable(next, number < doc.numPages);
    enable(zoomOut, zoom > ZOOM_MIN);
    enable(zoomIn, zoom < ZOOM_MAX);
    enable(fit, zoom !== 1);
  }

  previous.addEventListener('click', () => goTo(number - 1));
  next.addEventListener('click', () => goTo(number + 1));
  zoomOut.addEventListener('click', () => zoomTo(zoom / ZOOM_STEP));
  zoomIn.addEventListener('click', () => zoomTo(zoom * ZOOM_STEP));
  fit.addEventListener('click', () => zoomTo(1));

  document.addEventListener('keydown', (event) => {
    if (event.defaultPrevented || event.altKey || event.ctrlKey || event.metaKey || event.shiftKey) return;
    if (event.target.closest('input, textarea, select, [contenteditable]')) return;
    // A zoomed page that has focus scrolls sideways with the arrows instead.
    if (event.target === stage && stage.scrollWidth > stage.clientWidth) return;
    const step = { ArrowLeft: -1, ArrowRight: 1 }[event.key];
    if (!step) return;
    event.preventDefault();
    goTo(number + step);
  });

  if (document.fullscreenEnabled || document.webkitFullscreenEnabled) {
    const element = () => document.fullscreenElement ?? document.webkitFullscreenElement;
    full.hidden = false;
    full.addEventListener('click', async () => {
      try {
        if (element()) await (document.exitFullscreen ?? document.webkitExitFullscreen).call(document);
        else await (reader.requestFullscreen ?? reader.webkitRequestFullscreen).call(reader);
      } catch (error) { console.error(error); }
    });
    for (const name of ['fullscreenchange', 'webkitfullscreenchange']) {
      document.addEventListener(name, () => { full.textContent = element() ? 'Exit full screen' : 'Full screen'; draw(); });
    }
  }

  let timer;
  addEventListener('resize', () => { clearTimeout(timer); timer = setTimeout(draw, 120); });

  update();
  nav.hidden = false;
  $('.reader-tools').hidden = false;
  return draw();
}

const button = (action, text, label = '') =>
  `<button type="button" class="reader-button" data-do="${action}"${label ? ` aria-label="${label}"` : ''}>${text}</button>`;

// Issue cover image comes from the WordPress Featured Image.
const coverMarkup = (issue, title) => `<div class="issue-cover">${imageMarkup(image(issue), escapeHtml(`${title} cover`))}</div>`;

// The message comes first: under the cover it would be off the screen.
const unavailableMarkup = (issue, title, message, link = '') =>
  `<div class="issue-unavailable"><p>${message}</p>${link}${coverMarkup(issue, title)}</div>`;

async function showReader(container, issue, url, title) {
  container.innerHTML = `<section class="reader" aria-label="Issue reader" aria-busy="true">
      <div class="reader-bar">
        <div class="reader-nav" hidden>${button('previous', '&larr;<span> Prev</span>', 'Previous page')}<span class="reader-count" role="status"></span>${button('next', '<span>Next </span>&rarr;', 'Next page')}</div>
        <div class="reader-tools" hidden>${button('out', '&minus;', 'Zoom out')}${button('fit', 'Fit', 'Fit page')}${button('in', '+', 'Zoom in')}${button('full', 'Full screen').replace('>', ' hidden>')}</div>
      </div>
      <div class="reader-stage" role="group" aria-label="Page"><p class="empty-state">Loading issue PDF…</p></div>
      <div class="reader-text sr-only"></div>
    </section>`;
  const reader = container.querySelector('.reader');
  const message = reader.querySelector('.empty-state');
  let doc;
  try {
    doc = await openPdf(url, ({ loaded, total }) => {
      if (total) message.textContent = `Loading issue PDF… ${Math.min(100, Math.round((loaded / total) * 100))}%`;
    });
  } catch (error) {
    // The server answered with an error, or with something that is not a PDF: the browser's viewer would fail too.
    if (['ResponseException', 'InvalidPDFException'].includes(error.name)) {
      console.error(error);
      container.innerHTML = unavailableMarkup(issue, title, 'The PDF could not be loaded.');
      return;
    }
    // Most likely the CMS sends no CORS headers for uploads. The browser's own PDF viewer does not need them.
    console.warn('Page-by-page reader unavailable, using the browser PDF viewer.', error);
    // Browsers without a built-in viewer (Android) would download the file instead of showing it.
    if (navigator.pdfViewerEnabled === false) {
      container.innerHTML = unavailableMarkup(issue, title, 'This browser cannot show the issue on this page. Open the PDF to read it.',
        `<a class="reader-button open-pdf" href="${escapeHtml(url)}" target="_blank" rel="noopener">Open PDF<span class="sr-only"> (new tab)</span></a>`);
      return;
    }
    container.innerHTML = `<p class="reader-note">If the issue does not appear below, or stops after one page,
      <a href="${escapeHtml(url)}" target="_blank" rel="noopener">open the PDF<span class="sr-only"> (new tab)</span></a>.</p>
      <iframe class="reader-frame" src="${escapeHtml(url)}" title="${escapeHtml(title)} PDF"></iframe>`;
    return;
  }
  await startReader(reader, doc, url);
}

if (!slug) showMessage(root, 'Issue not found', 'This link does not say which issue to open. Choose an issue from the Issue Archive.');
else try {
  const { data } = await getIssues({ slug, _embed: 1 });
  const issue = data[0];
  if (!issue) showMessage(root, 'Issue not found', 'This issue could not be found. Choose another from the Issue Archive.');
  else {
    const number = issue.acf?.issue_no;
    const name = number ? `FB#${number}` : '';
    const title = plainText(issue.title?.rendered) || name || 'Issue';
    document.title = `${title} | Feedback Magazine`;
    const url = await fileUrl(issue.acf?.pdf);
    const details = [name, dateLabel(issue.date)].filter(Boolean).join(' · ');
    root.innerHTML = `<div class="issue-heading"><div><h1>${escapeHtml(title)}</h1><p>${escapeHtml(details)}</p></div>
      ${url ? `<a class="reader-button" href="${escapeHtml(url)}" target="_blank" rel="noopener">Open PDF<span class="sr-only"> (new tab)</span></a>` : ''}</div>
      <div class="issue-body"></div>`;
    const body = root.querySelector('.issue-body');
    if (url) await showReader(body, issue, url, title);
    else {
      const message = acfId(issue.acf?.pdf) ? 'The PDF could not be loaded.' : 'PDF not available yet.';
      body.innerHTML = unavailableMarkup(issue, title, message);
    }
  }
} catch (error) { showMessage(root, 'Issue could not load', 'The issue could not be loaded from WordPress. Please try again later.'); console.error(error); }
