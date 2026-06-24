/**
 * Draw bar chart for in and out sotock of month
 * Find to div id chartExportInMonth
 */
const canvas = document.getElementById('chartByCategory');

// Get data from dashboard
const dataFromLaravel = JSON.parse(canvas.dataset.chart);

new Chart(canvas, {
    type: 'bar',
    data: {
        labels: ['Cá nhân', 'Cặp đôi', 'Gia đình', 'Nhóm', 'HSSV', 'Sự kiện'],
        datasets: [
            {
                label: 'Tổng đơn theo danh mục.',
                data: dataFromLaravel,
                backgroundColor: 'rgba(54, 162, 235, 0.7)',
            }
        ]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});