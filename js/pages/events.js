const { data } = await get('events', { per_page: 100 });
const upcoming = data
  .filter(e => new Date(e.acf.event_datetime) >= new Date())
  .sort((a, b) => new Date(a.acf.event_datetime) - new Date(b.acf.event_datetime));