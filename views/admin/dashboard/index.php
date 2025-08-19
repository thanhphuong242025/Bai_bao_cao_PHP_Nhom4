<div class="row g-4 mb-4 mt-3"> 
    <div class="col-md-3">
        <div class="card text-white bg-primary shadow-sm h-100">
            <div class="card-body d-flex align-items-center justify-content-between py-3"> 
                <div>
                    <h5 class="card-title mb-1">Tổng Users</h5>
                    <h2 class="card-text"><?= $totalUsers ?></h2>
                </div>
                <i class="fa-solid fa-users fa-2xl"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white bg-success shadow-sm h-100">
            <div class="card-body d-flex align-items-center justify-content-between py-3">
                <div>
                    <h5 class="card-title mb-1">Tổng Bookings</h5>
                    <h2 class="card-text"><?= $totalBookings ?></h2>
                </div>
                <i class="fa-solid fa-calendar-check fa-2xl"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white bg-warning shadow-sm h-100">
            <div class="card-body d-flex align-items-center justify-content-between py-3">
                <div>
                    <h5 class="card-title mb-1">Tổng Tours</h5>
                    <h2 class="card-text"><?= $totalTours ?></h2>
                </div>
                <i class="fa-solid fa-map-location-dot fa-2xl"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white bg-danger shadow-sm h-100">
            <div class="card-body d-flex align-items-center justify-content-between py-3">
                <div>
                    <h5 class="card-title mb-1">Doanh thu</h5>
                    <h2 class="card-text"><?= number_format($totalRevenue, 0, ",", ".") ?>₫</h2>
                </div>
                <i class="fa-solid fa-money-bill-wave fa-2xl"></i>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm mb-4 mt-4"> 
    <div class="card-body">
        <canvas id="dashboardChart" height="100"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('dashboardChart').getContext('2d');
const dashboardChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Tháng 1','Tháng 2','Tháng 3','Tháng 4','Tháng 5','Tháng 6','Tháng 7','Tháng 8','Tháng 9','Tháng 10','Tháng 11','Tháng 12'],
        datasets: [
            {
                label: 'Users',
                data: <?= json_encode(array_values($usersMonthly)) ?>,
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13,110,253,0.2)',
                fill: true,
                tension: 0.3
            },
            {
                label: 'Bookings',
                data: <?= json_encode(array_values($bookingsMonthly)) ?>,
                borderColor: '#198754',
                backgroundColor: 'rgba(25,135,84,0.2)',
                fill: true,
                tension: 0.3
            },
            {
                label: 'Tours',
                data: <?= json_encode(array_values($toursMonthly)) ?>,
                borderColor: '#ffc107',
                backgroundColor: 'rgba(255,193,7,0.2)',
                fill: true,
                tension: 0.3
            },
            {
                label: 'Doanh thu',
                data: <?= json_encode(array_values($revenueMonthly)) ?>,
                borderColor: '#dc3545',
                backgroundColor: 'rgba(220,53,69,0.2)',
                fill: true,
                tension: 0.3,
                yAxisID: 'y1'
            }
        ]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'top' } },
        interaction: { mode: 'index', intersect: false },
        scales: {
            y: {
                beginAtZero: true,
                title: { display: true, text: 'Số lượng' }
            },
            y1: {
                beginAtZero: true,
                position: 'right',
                title: { display: true, text: 'Doanh thu (₫)' },
                grid: { drawOnChartArea: false }
            }
        }
    }
});
</script>
