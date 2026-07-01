/**
 * Dashboard SVG chart helpers (Alpine.js).
 */

export function registerDashboardChart(Alpine) {
  Alpine.data('dashboardChart', (initialChart) => ({
    chart: initialChart,

    get maxValue() {
      const values = (this.chart.segments || []).map((segment) => segment.value);
      return Math.max(1, ...values, 0);
    },

    get chartWidth() {
      return 360;
    },

    get chartHeight() {
      return 200;
    },

    get barWidth() {
      const count = Math.max(1, (this.chart.segments || []).length);
      const gap = 16;
      return (this.chartWidth - gap * (count + 1)) / count;
    },

    barX(index) {
      return 16 + index * (this.barWidth + 16);
    },

    barHeight(value) {
      return Math.round((value / this.maxValue) * (this.chartHeight - 40));
    },

    barY(value) {
      return this.chartHeight - 24 - this.barHeight(value);
    },
  }));
}
