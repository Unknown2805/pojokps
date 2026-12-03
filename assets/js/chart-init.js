// Chart.js Setup Function with Instance Destroy Guard & Data Attributes
let monthlyChartInstance = null;

function initChartJS() {
    const chartCanvas = document.getElementById('monthlyAnalyticsChart');
    if (!chartCanvas) return;

    // Destroy existing chart instance to prevent 'Canvas is already in use' error
    if (monthlyChartInstance) {
        monthlyChartInstance.destroy();
        monthlyChartInstance = null;
    }

    const ctx = chartCanvas.getContext('2d');
    
    // Read data directly from HTML data attributes (safe for AJAX innerHTML load)
    let monthlyRevenueData = [];
    let monthlyVisitorsData = [];

    try {
        monthlyRevenueData = JSON.parse(chartCanvas.getAttribute('data-revenue') || '[]');
        monthlyVisitorsData = JSON.parse(chartCanvas.getAttribute('data-visitors') || '[]');
    } catch (e) {
        console.error('Error parsing chart data attributes:', e);
    }

    const gradientIndigo = ctx.createLinearGradient(0, 0, 0, 300);
    gradientIndigo.addColorStop(0, 'rgba(79, 70, 229, 0.35)');
    gradientIndigo.addColorStop(1, 'rgba(79, 70, 229, 0.0)');

    const gradientPink = ctx.createLinearGradient(0, 0, 0, 300);
    gradientPink.addColorStop(0, 'rgba(236, 72, 153, 0.35)');
    gradientPink.addColorStop(1, 'rgba(236, 72, 153, 0.0)');

    monthlyChartInstance = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            datasets: [
                {
                    label: 'Omset Penjualan (Rp)',
                    data: monthlyRevenueData,
                    borderColor: '#4f46e5',
                    borderWidth: 3,
                    backgroundColor: gradientIndigo,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#4f46e5',
                    pointRadius: 4
                },
                {
                    label: 'Total Pengunjung',
                    data: monthlyVisitorsData,
                    borderColor: '#ec4899',
                    borderWidth: 3,
                    backgroundColor: gradientPink,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#ec4899',
                    pointRadius: 4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false }, ticks: { color: '#64748b', font: { size: 10, weight: 'bold' } } },
                y: { grid: { color: 'rgba(0, 0, 0, 0.04)' }, ticks: { color: '#64748b', font: { size: 10, weight: 'bold' } } }
            }
        }
    });
}
