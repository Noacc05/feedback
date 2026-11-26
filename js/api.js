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

export const image = (post) =>
  post._embedded?.['wp:featuredmedia']?.[0]?.source_url ?? '';