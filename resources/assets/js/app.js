import '../css/app.css';
import Alpine from 'alpinejs';
import { registerProjectGantt } from './gantt.js';
import { registerDashboardChart } from './dashboard.js';
import { registerMonthCalendar } from './calendar.js';

window.Alpine = Alpine;
registerProjectGantt(Alpine);
registerDashboardChart(Alpine);
registerMonthCalendar(Alpine);

document.addEventListener('DOMContentLoaded', () => {
  const stored = localStorage.getItem('theme');
  const defaultTheme = document.documentElement.dataset.appTheme || 'system';
  const theme = stored || defaultTheme;

  if (theme === 'dark' || (theme === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
    document.documentElement.classList.add('dark');
  }

  Alpine.start();
});

window.toggleTheme = function () {
  const html = document.documentElement;
  if (html.classList.contains('dark')) {
    html.classList.remove('dark');
    localStorage.setItem('theme', 'light');
  } else {
    html.classList.add('dark');
    localStorage.setItem('theme', 'dark');
  }
};

window.applyAppTheme = function (theme) {
  const html = document.documentElement;
  localStorage.removeItem('theme');

  if (theme === 'dark' || (theme === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
    html.classList.add('dark');
  } else {
    html.classList.remove('dark');
  }
};
