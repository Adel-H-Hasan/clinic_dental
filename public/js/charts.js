/*
 * Dashboard charts. Finds every <canvas data-chart="{type, labels, values, series}">
 * (rendered by the <x-chart> Blade component) and draws it with Chart.js.
 *   type "column" → vertical columns (time series)
 *   type "bar"    → horizontal bars with the value printed at the bar tip
 *   type "donut"  → parts of a whole (the legend and centre total are HTML, from Blade)
 */
(function () {
    if (!window.Chart) return;

    const root = getComputedStyle(document.documentElement);
    const token = (name, fallback) => root.getPropertyValue(name).trim() || fallback;
    const colors = {
        series: token('--color-teal', '#168b92'),
        seriesHover: token('--color-deep-teal', '#0d737b'),
        ink: token('--color-ink', '#223447'),
        muted: token('--color-muted', '#667c8b'),
        grid: token('--color-border', '#dde8ec'),
        tooltip: token('--color-midnight', '#092938'),
        surface: token('--color-surface', '#ffffff'),
        slices: [
            token('--chart-1', '#2a78d6'),
            token('--chart-2', '#eb6834'),
            token('--chart-3', '#1baf7a'),
            token('--chart-4', '#eda100'),
            token('--chart-5', '#8a9aa6'),
        ],
    };
    const rtl = document.documentElement.dir === 'rtl';
    const fontFamily = getComputedStyle(document.body).fontFamily;
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    Chart.defaults.font.family = fontFamily;
    Chart.defaults.font.size = 12;
    Chart.defaults.color = colors.muted;

    // Prints each value just past the end of its horizontal bar.
    const tipLabels = {
        id: 'tipLabels',
        afterDatasetsDraw(chart) {
            const ctx = chart.ctx;
            const values = chart.data.datasets[0].data;
            ctx.save();
            ctx.fillStyle = colors.ink;
            ctx.font = '600 12px ' + fontFamily;
            ctx.textBaseline = 'middle';
            ctx.textAlign = rtl ? 'right' : 'left';
            chart.getDatasetMeta(0).data.forEach(function (bar, i) {
                ctx.fillText(String(values[i]), bar.x + (rtl ? -8 : 8), bar.y);
            });
            ctx.restore();
        },
    };

    document.querySelectorAll('canvas[data-chart]').forEach(function (canvas) {
        let config;
        try {
            config = JSON.parse(canvas.dataset.chart);
        } catch (e) {
            return;
        }
        if (config.type === 'donut') {
            const total = config.values.reduce(function (sum, value) { return sum + value; }, 0);
            new Chart(canvas, {
                type: 'doughnut',
                data: {
                    labels: config.labels,
                    datasets: [{
                        data: config.values,
                        backgroundColor: config.values.map(function (_, i) { return colors.slices[i % colors.slices.length]; }),
                        borderColor: colors.surface, // 2px gap between slices
                        borderWidth: 2,
                        hoverOffset: 4,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '68%',
                    locale: 'en',
                    layout: { padding: 4 },
                    animation: reducedMotion ? false : { duration: 400 },
                    plugins: {
                        legend: { display: false }, // the HTML legend next to the donut replaces it
                        tooltip: {
                            rtl: rtl,
                            textDirection: rtl ? 'rtl' : 'ltr',
                            backgroundColor: colors.tooltip,
                            padding: 10,
                            cornerRadius: 8,
                            boxPadding: 4,
                            callbacks: {
                                label: function (item) {
                                    return item.parsed + ' (' + Math.round(item.parsed / total * 100) + '%)';
                                },
                            },
                        },
                    },
                },
            });
            return;
        }

        const horizontal = config.type === 'bar';

        const categoryAxis = {
            grid: { display: false },
            border: { color: colors.grid },
            ticks: { color: horizontal ? colors.ink : colors.muted },
        };
        const valueAxis = {
            beginAtZero: true,
            display: !horizontal, // horizontal bars carry their value at the tip instead
            grid: { color: colors.grid, drawTicks: false },
            border: { display: false },
            ticks: { precision: 0, maxTicksLimit: 5, padding: 8 },
        };
        if (rtl) {
            // Mirror the plot so it reads right-to-left like the rest of the page.
            if (horizontal) {
                valueAxis.reverse = true;
                categoryAxis.position = 'right';
            } else {
                categoryAxis.reverse = true;
                valueAxis.position = 'right';
            }
        }

        new Chart(canvas, {
            type: 'bar',
            data: {
                labels: config.labels,
                datasets: [{
                    label: config.series,
                    data: config.values,
                    backgroundColor: colors.series,
                    hoverBackgroundColor: colors.seriesHover,
                    maxBarThickness: 24,
                    borderRadius: 4, // rounded data end, square at the baseline
                }],
            },
            options: {
                indexAxis: horizontal ? 'y' : 'x',
                responsive: true,
                maintainAspectRatio: false,
                locale: 'en', // same digits as the numbers printed by Blade
                animation: reducedMotion ? false : { duration: 400 },
                layout: { padding: horizontal ? { left: rtl ? 40 : 0, right: rtl ? 0 : 40 } : 0 },
                scales: horizontal ? { x: valueAxis, y: categoryAxis } : { x: categoryAxis, y: valueAxis },
                plugins: {
                    legend: { display: false }, // one series — the panel title names it
                    tooltip: {
                        rtl: rtl,
                        textDirection: rtl ? 'rtl' : 'ltr',
                        backgroundColor: colors.tooltip,
                        displayColors: false,
                        padding: 10,
                        cornerRadius: 8,
                    },
                },
            },
            plugins: horizontal ? [tipLabels] : [],
        });
    });
})();
