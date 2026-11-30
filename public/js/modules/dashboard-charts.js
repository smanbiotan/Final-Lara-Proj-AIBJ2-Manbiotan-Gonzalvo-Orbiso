/**
 * Member 1 (Sherwin Alvin Manbiotan) — Dashboard Chart.js visualizations
 * and quick recent-appointments table filtering (Pure Vanilla JS + Chart.js).
 */
export function initDashboardCharts() {
    const ChartLib = window.Chart;

    const statusCanvas = document.getElementById('appointmentsStatusChart');
    if (statusCanvas && ChartLib) {
        const labels = JSON.parse(statusCanvas.dataset.labels || '[]');
        const values = JSON.parse(statusCanvas.dataset.values || '[]');

        new ChartLib(statusCanvas, {
            type: 'doughnut',
            data: {
                labels,
                datasets: [
                    {
                        label: 'Appointments',
                        data: values,
                        backgroundColor: [
                            '#f59e0b', // Pending (Amber)
                            '#0284c7', // Approved (Sky)
                            '#10b981', // Completed (Emerald)
                            '#f43f5e', // Cancelled (Rose)
                        ],
                        borderColor: '#ffffff',
                        borderWidth: 2,
                        hoverOffset: 6,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '64%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            padding: 16,
                            font: { size: 12 },
                        },
                    },
                },
            },
        });
    }

    const monthlyCanvas = document.getElementById('appointmentsMonthlyChart');
    if (monthlyCanvas && ChartLib) {
        const labels = JSON.parse(monthlyCanvas.dataset.labels || '[]');
        const values = JSON.parse(monthlyCanvas.dataset.values || '[]');

        new ChartLib(monthlyCanvas, {
            type: 'bar',
            data: {
                labels,
                datasets: [
                    {
                        label: 'Total Appointments',
                        data: values,
                        backgroundColor: 'rgba(13, 148, 136, 0.85)',
                        borderColor: '#0f766e',
                        borderWidth: 1,
                        borderRadius: 6,
                        maxBarThickness: 42,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                        },
                        grid: {
                            color: '#f1f5f9',
                        },
                    },
                    x: {
                        grid: {
                            display: false,
                        },
                    },
                },
                plugins: {
                    legend: {
                        display: false,
                    },
                },
            },
        });
    }

    // Quick status filter for Recent Appointments table on Admin Dashboard
    const recentFilter = document.getElementById('dashboard-recent-status-filter');
    const recentRows = document.querySelectorAll('[data-recent-appointment-row]');
    if (recentFilter && recentRows.length > 0) {
        recentFilter.addEventListener('change', () => {
            const selected = recentFilter.value;
            recentRows.forEach((row) => {
                const rowStatus = row.getAttribute('data-status') || '';
                const visible = selected === '' || rowStatus === selected;
                row.classList.toggle('hidden', !visible);
            });
        });
    }
}
