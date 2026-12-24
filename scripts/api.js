import { API } from './config.js';

export async function get(path, params = {}) {
  const url = new URL(`${API}/${path}`);
  Object.entries(params).forEach(([k, v]) => url.searchParams.set(k, v));
  const res = await fetch(url);
  if (!res.ok) throw new Error(`API ${res.status}`);
  return {
    data: await res.json(),
    total: Number(res.headers.get('X-WP-Total')),
  };
}

/**
 * Issues with ACF fields formatted as set in WordPress ("File URL" gives the PDF's address directly).
 * By default ACF's REST output has only the file's ID, and WordPress will not look that ID up for visitors
 * when the file was uploaded to a draft or trashed post.
 */
export const getIssues = (params = {}) => get('issues', { acf_format: 'standard', ...params });

/** Every issue. WordPress returns at most 100 per request, so any further pages are fetched together after the first. */
export async function getAllIssues(params = {}) {
  const query = { per_page: 100, ...params };
  const { data, total } = await getIssues(query);
  const pages = Math.ceil(total / query.per_page);
  const rest = await Promise.all(Array.from({ length: pages - 1 }, (_, index) => getIssues({ ...query, page: index + 2 })));
  return [data, ...rest.map(page => page.data)].flat();
}

let homePage;
/** The WordPress "home" page (header photo, About text and gallery), requested once however many callers need it. */
export const getHomePage = () => (homePage ??= get('pages', { slug: 'home', _embed: 1 }).then(({ data }) => data[0]));

export const image = (post) =>
  post._embedded?.['wp:featuredmedia']?.[0]?.source_url ?? '';

const first = value => (Array.isArray(value) ? value[0] : value);

/** Post/attachment ID from any ACF shape (ID, "ID", {ID|id}, or an array of those); null when empty. */
export const acfId = (value) => {
  const item = first(value);
  const id = item && typeof item === 'object' ? item.ID ?? item.id : item;
  return /^[1-9]\d*$/.test(id) ? Number(id) : null;
};

/** The value as an absolute http(s) URL, or '' if it is anything else. */
export const httpUrl = (value) => {
  if (typeof value !== 'string') return '';
  try {
    const url = new URL(value.trim());
    return ['http:', 'https:'].includes(url.protocol) ? url.href : '';
  } catch { return ''; }
};

/**
 * http(s) URL of an ACF file field, whichever shape it has (URL, media ID, object or array).
 * Resolves to '' when the field is empty, unsafe, or its media item cannot be loaded; never rejects.
 */
export async function fileUrl(value) {
  const item = first(value);
  const direct = httpUrl(item && typeof item === 'object' ? item.url ?? item.source_url : item);
  if (direct) return direct;
  const id = acfId(item);
  if (!id) return '';
  try {
    const { data } = await get(`media/${id}`);
    return httpUrl(data.source_url);
  } catch (error) {
    console.error(`Could not load media ${id}.`, error);
    return '';
  }
}
