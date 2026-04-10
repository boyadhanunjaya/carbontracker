// Dashboard specific JavaScript
let weeklyChart = null;
let categoryChart = null;

document.addEventListener('DOMContentLoaded', function() {
    initializeDashboard();
});

function initializeDashboard() {
    // Initialize charts
    initWeeklyChart();
    initCategoryChart();
    
    // Setup refresh button
    const refreshBtn = document.getElementById('refreshDashboard');
    if(refreshBtn) {
        refreshBtn.addEventListener('click', refreshDashboard);
    }
}

function initWeeklyChart() {
    const canvas = document.getElementById('weeklyChart');
    if(!canvas) return;
    
    const ctx = canvas.getContext('2d');
    weeklyChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: [],
            datasets: [{
                label: 'Carbon Footprint (kg CO₂)',
                data: [],
                borderColor: '#2d6a4f',
                backgroundColor: 'rgba(45, 106, 79, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#2d6a4f',
                pointBorderColor: '#fff',
                pointRadius: 4,
                pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        boxWidth: 10
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return `${context.dataset.label}: ${context.parsed.y.toFixed(2)} kg`;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'CO₂ Emissions (kg)',
                        font: {
                            weight: 'bold'
                        }
                    },
                    grid: {
                        color: '#e9ecef'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Day',
                        font: {
                            weight: 'bold'
                        }
                    },
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
}

function initCategoryChart() {
    const canvas = document.getElementById('categoryChart');
    if(!canvas) return;
    
    const ctx = canvas.getContext('2d');
    categoryChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Transportation', 'Energy', 'Diet', 'Waste'],
            datasets: [{
                data: [0, 0, 0, 0],
                backgroundColor: ['#ff6384', '#36a2eb', '#ffce56', '#4bc0c0'],
                borderWidth: 0,
                hoverOffset: 10
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        boxWidth: 10
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.parsed || 0;
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                            return `${label}: ${value.toFixed(1)} kg (${percentage}%)`;
                        }
                    }
                }
            },
            cutout: '60%'
        }
    });
}

function refreshDashboard() {
    showLoading(document.querySelector('#refreshDashboard'));
    
    fetch('api/get-dashboard-data.php')
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                updateDashboard(data);
                showToast('Dashboard refreshed successfully', 'success');
            } else {
                showToast('Error refreshing dashboard', 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('Error loading dashboard data', 'danger');
        })
        .finally(() => {
            hideLoading(document.querySelector('#refreshDashboard'));
        });
}

function updateDashboard(data) {
    // Update stats
    if(data.stats) {
        document.getElementById('totalFootprint').textContent = formatNumber(data.stats.total_footprint);
        document.getElementById('avgDaily').textContent = formatNumber(data.stats.avg_daily);
        document.getElementById('totalEntries').textContent = data.stats.total_entries;
    }
    
    // Update weekly chart
    if(data.weekly && weeklyChart) {
        const days = data.weekly.map(item => item.day);
        const values = data.weekly.map(item => item.total);
        weeklyChart.data.labels = days;
        weeklyChart.data.datasets[0].data = values;
        weeklyChart.update();
    }
    
    // Update category chart
    if(data.category && categoryChart) {
        categoryChart.data.datasets[0].data = [
            data.category.transport || 0,
            data.category.energy || 0,
            data.category.diet || 0,
            data.category.waste || 0
        ];
        categoryChart.update();
    }
}

function printDashboard() {
    window.print();
}