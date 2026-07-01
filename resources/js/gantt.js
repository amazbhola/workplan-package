/**
 * Alpine.js + SVG Gantt chart renderer (no external libraries).
 */

export function registerProjectGantt(Alpine) {
  Alpine.data('projectGantt', (initialChart) => ({
    chart: initialChart,
    rowHeight: 40,
    headerHeight: 36,
    labelWidth: 192,

    get totalWidth() {
      return this.chart.totalWidth || this.chart.columns.reduce((sum, col) => sum + col.width, 0);
    },

    get svgHeight() {
      return this.headerHeight + this.chart.bars.length * this.rowHeight;
    },

    get todayX() {
      return this.chart.todayX ?? 0;
    },

    get showTodayLine() {
      const start = this.chart.projectStart;
      const end = this.chart.projectEnd;
      const today = this.chart.today;
      return today >= start && today <= end;
    },

    columnOffset(index) {
      let offset = 0;
      for (let i = 0; i < index; i++) {
        offset += this.chart.columns[i].width;
      }
      return offset;
    },

    barTop(index) {
      return this.headerHeight + index * this.rowHeight + 8;
    },

    barHeight() {
      return this.rowHeight - 16;
    },

    barCenterY(index) {
      return this.barTop(index) + this.barHeight() / 2;
    },

    milestonePoints(bar, index) {
      const cx = bar.left + Math.max(bar.width / 2, 6);
      const cy = this.barCenterY(index);
      const size = 7;
      return `${cx},${cy - size} ${cx + size},${cy} ${cx},${cy + size} ${cx - size},${cy}`;
    },

    progressWidth(bar) {
      const pct = Math.max(0, Math.min(100, bar.progressPercent || 0));
      return Math.max(0, Math.round(bar.width * (pct / 100)));
    },
  }));
}
