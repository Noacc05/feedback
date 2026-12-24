import { parseDate } from './render.js';

export const startOfDay = (date, offset = 0) => new Date(date.getFullYear(), date.getMonth(), date.getDate() + offset);
export const sameDay = (a, b) => +startOfDay(a) === +startOfDay(b);
/** The CMS stores midnight when an editor picks a date without a time. */
export const hasTime = date => date.getHours() + date.getMinutes() > 0;

/**
 * When an event happens, from its ACF fields; null without a valid start.
 * `until` is the moment it stops being upcoming: the end of its last day, or its end if that is later.
 */
export const eventTimes = (acf) => {
  const start = parseDate(acf?.event_datetime);
  if (!start) return null;
  let end = parseDate(acf.end_datetime);
  if (end && end <= start) end = null;
  const nextDay = Boolean(end) && sameDay(end, startOfDay(start, 1));
  // After a timed start, midnight the next day is a real closing time, not a missing one.
  const endHasTime = Boolean(end) && (hasTime(end) || (hasTime(start) && nextDay));
  // A night that runs into the small hours belongs to the day it started on.
  const overnight = nextDay && hasTime(start) && endHasTime && end.getHours() < 6;
  const lastDay = startOfDay(end && !overnight ? end : start);
  return { start, end, endHasTime, firstDay: startOfDay(start), lastDay, until: Math.max(startOfDay(lastDay, 1), end ?? 0) };
};
