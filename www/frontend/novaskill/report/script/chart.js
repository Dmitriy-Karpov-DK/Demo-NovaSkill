import {
    BarController,
    BarElement,
    CategoryScale,
    Chart,
    Legend,
    LinearScale,
    Tooltip,
} from 'chart.js';

Chart.register(BarController, BarElement, CategoryScale, LinearScale, Tooltip, Legend);

const WARM_COLOR = '#8b5cf6';
const HOT_COLOR = '#38bdf8';
const WARM_MUTED = 'rgba(139, 92, 246, 0.32)';
const HOT_MUTED = 'rgba(56, 189, 248, 0.32)';

function colors(periods, selectedKey, active, muted) {
    return periods.map((period) => (period.key === selectedKey ? active : muted));
}

export function buildChartData(labels, periods, selectedKey) {
    const list = Array.isArray(periods) ? periods : [];

    return {
        labels: list.map((period) => labels[period.labelKey] || period.key),
        datasets: [
            {
                label: labels.FLOW_CHART_WARM || '',
                data: list.map((period) => Number(period.warm) || 0),
                backgroundColor: colors(list, selectedKey, WARM_COLOR, WARM_MUTED),
                borderColor: WARM_COLOR,
                borderWidth: 1,
                borderRadius: 8,
                maxBarThickness: 56,
            },
            {
                label: labels.FLOW_CHART_HOT || '',
                data: list.map((period) => Number(period.hot) || 0),
                backgroundColor: colors(list, selectedKey, HOT_COLOR, HOT_MUTED),
                borderColor: HOT_COLOR,
                borderWidth: 1,
                borderRadius: 8,
                maxBarThickness: 56,
            },
        ],
    };
}

export function createFlowChart(canvas, labels, periods, selectedKey) {
    const context = canvas.getContext('2d');

    return new Chart(context, {
        type: 'bar',
        data: buildChartData(labels, periods, selectedKey),
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: {duration: 420},
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        color: '#e2e8f0',
                        usePointStyle: true,
                        pointStyle: 'rectRounded',
                        padding: 18,
                        font: {size: 13},
                    },
                },
                tooltip: {
                    backgroundColor: '#141436',
                    borderColor: 'rgba(148, 163, 184, 0.35)',
                    borderWidth: 1,
                    titleColor: '#f8fafc',
                    bodyColor: '#e2e8f0',
                    padding: 12,
                    cornerRadius: 10,
                },
            },
            scales: {
                x: {
                    grid: {display: false},
                    ticks: {color: '#c7d2fe', font: {size: 13}},
                    border: {color: 'rgba(148, 163, 184, 0.25)'},
                },
                y: {
                    beginAtZero: true,
                    grid: {color: 'rgba(148, 163, 184, 0.16)'},
                    ticks: {color: '#a5b4fc', font: {size: 12}},
                    border: {display: false},
                },
            },
        },
    });
}

export function updateFlowChart(chart, labels, periods, selectedKey) {
    if (!chart) {
        return;
    }

    chart.data = buildChartData(labels, periods, selectedKey);
    chart.update();
}
