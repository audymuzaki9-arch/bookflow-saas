import Chart from 'chart.js/auto';

const canvas = document.getElementById('growth-chart');

if (canvas) {
    new Chart(canvas, {
        type: 'line',
        data: {
            labels: JSON.parse(canvas.dataset.labels),
            datasets: [
                {
                    label: canvas.dataset.tenantsLabel,
                    data: JSON.parse(canvas.dataset.tenants),
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37, 99, 235, 0.1)',
                    fill: true,
                    tension: 0.35,
                },
                {
                    label: canvas.dataset.bookingsLabel,
                    data: JSON.parse(canvas.dataset.bookings),
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    fill: true,
                    tension: 0.35,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' },
            },
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0 } },
            },
        },
    });
}
