document.addEventListener('DOMContentLoaded', function () {
    const rows = document.querySelectorAll('.stats-container, .charts-container');
    rows.forEach((row, index) => {
        row.style.animationDelay = (index * 0.1) + 's';
    });

    const statusCtx = document.getElementById('statusChart').getContext('2d');
    const statusChart = new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: statusLabels,
            datasets: [{
                data: statusCounts,
                backgroundColor: statusBackgroundColors,
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    const dayCtx = document.getElementById('dayChart').getContext('2d');
    const dayChart = new Chart(dayCtx, {
        type: 'bar',
        data: {
            labels: Object.keys(appointmentsByDay),
            datasets: [{
                label: 'Appointments',
                data: Object.values(appointmentsByDay),
                backgroundColor: '#0056ff',
                borderColor: '#0041cc',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
});
