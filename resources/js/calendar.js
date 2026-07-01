/**
 * Monthly calendar view (Alpine.js).
 */

export function registerMonthCalendar(Alpine) {
  Alpine.data('monthCalendar', (initialData) => ({
    calendar: initialData,

    eventsFor(date) {
      if (!date) {
        return { holidays: [], activities: [], milestones: [] };
      }
      return this.calendar.eventsByDate[date] ?? { holidays: [], activities: [], milestones: [] };
    },

    dayHasEvents(date) {
      const events = this.eventsFor(date);
      return events.holidays.length > 0
        || events.activities.length > 0
        || events.milestones.length > 0;
    },

    navUrl(link) {
      const params = new URLSearchParams();
      params.set('year', String(link.year));
      params.set('month', String(link.month));
      if (link.projectId) {
        return `/projects/${link.projectId}/calendar?${params.toString()}`;
      }
      if (this.calendar.projectId) {
        params.set('project_id', String(this.calendar.projectId));
      }
      return `/calendar?${params.toString()}`;
    },
  }));
}
