document.addEventListener('DOMContentLoaded', function () {

    if (typeof svetlikCf7aChartData === 'undefined') {
        return;
    }

    const SVETLIK_CF7A_CHART_COLORS = {
        line: '#3BC6A4',
        point: '#3BC6A4',
        areaTop: 'rgba(59,198,164,0.30)',
        areaBottom: 'rgba(59,198,164,0.04)',
        grid: 'rgba(148,163,184,0.25)',
        text: '#64748B',
        tooltipBg: 'rgba(15,23,42,0.9)',
    };

    const canvas = document.getElementById('svetlik-cf7a-submissions-chart');
    if (!canvas) {
        return;
    }

    const ctx = canvas.getContext('2d');

    // Gradient fill (top → bottom)
    const gradient = ctx.createLinearGradient(0, 0, 0, canvas.height);
    gradient.addColorStop(0, SVETLIK_CF7A_CHART_COLORS.areaTop);
    gradient.addColorStop(1, SVETLIK_CF7A_CHART_COLORS.areaBottom);

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: svetlikCf7aChartData.labels,
            datasets: [{
                data: svetlikCf7aChartData.values,
                borderColor: SVETLIK_CF7A_CHART_COLORS.line,
                backgroundColor: gradient,
                fill: true,

                tension: 0.35,
                borderWidth: 2.5,

                pointRadius: 4,
                pointHoverRadius: 6,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: SVETLIK_CF7A_CHART_COLORS.point,
                pointBorderWidth: 2,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: SVETLIK_CF7A_CHART_COLORS.tooltipBg,
                    titleColor: '#ffffff',
                    bodyColor: '#ffffff',
                    padding: 12,
                    cornerRadius: 8,
                    displayColors: false,
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: '#6B7280',
                        font: {
                            size: 12
                        }
                    }
                },
                y: {
                    beginAtZero: true,
                    grid: {
                        color: '#E5E7EB',
                        drawBorder: false
                    },
                    ticks: {
                        precision: 0,
                        color: '#6B7280',
                        font: {
                            size: 12
                        }
                    }
                }
            }
        }
    });
});
