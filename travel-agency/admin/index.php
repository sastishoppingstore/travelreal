<?php
$adminPage = 'dashboard';
$pageTitle = 'Dashboard';

require_once __DIR__ . '/includes/admin-auth.php';

// Get stats
$userStats = (new User())->getStats();
$bookingStats = (new Booking())->getStats();
$visaStats = (new Visa())->getStats();
$jobStats = (new Job())->getStats();

// Get recent data
$recentBookings = (new Booking())->getRecent(5);
$recentUsers = Database::fetchAll("SELECT id, full_name, email, created_at FROM users ORDER BY created_at DESC LIMIT 5");

// Monthly data for charts
$monthlyBookings = Database::fetchAll("SELECT DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as count, SUM(total_amount) as revenue FROM bookings WHERE created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH) GROUP BY month ORDER BY month");
$bookingStatusData = Database::fetchAll("SELECT booking_status, COUNT(*) as count FROM bookings GROUP BY booking_status");

include __DIR__ . '/includes/admin-header.php';
?>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-6 col-lg-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Total Bookings</div>
                    <div class="stat-value"><?php echo number_format($bookingStats['total']); ?></div>
                </div>
                <div class="stat-icon" style="background: linear-gradient(135deg, #0D6EFD, #6610f2); color: white;">
                    <i class="fas fa-ticket-alt"></i>
                </div>
            </div>
            <span class="stat-change up"><i class="fas fa-arrow-up"></i> <?php echo $bookingStats['this_month']; ?> this month</span>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Revenue</div>
                    <div class="stat-value">$<?php echo number_format($bookingStats['revenue'], 0); ?></div>
                </div>
                <div class="stat-icon" style="background: linear-gradient(135deg, #198754, #20c997); color: white;">
                    <i class="fas fa-dollar-sign"></i>
                </div>
            </div>
            <span class="stat-change up"><i class="fas fa-arrow-up"></i> Total Paid</span>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Active Users</div>
                    <div class="stat-value"><?php echo number_format($userStats['active']); ?></div>
                </div>
                <div class="stat-icon" style="background: linear-gradient(135deg, #FF6B6B, #FF8E53); color: white;">
                    <i class="fas fa-users"></i>
                </div>
            </div>
            <span class="stat-change up"><i class="fas fa-arrow-up"></i> <?php echo $userStats['new_this_month']; ?> new</span>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Visa Applications</div>
                    <div class="stat-value"><?php echo number_format($visaStats['total_applications']); ?></div>
                </div>
                <div class="stat-icon" style="background: linear-gradient(135deg, #f39c12, #f1c40f); color: white;">
                    <i class="fas fa-passport"></i>
                </div>
            </div>
            <span class="stat-change up"><?php echo $visaStats['pending']; ?> pending</span>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Charts -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Monthly Revenue</h5>
                <canvas id="revenueChart" height="100"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Booking Status</h5>
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mt-2">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Recent Bookings</h5>
                    <a href="<?php echo SITE_URL; ?>/admin/bookings.php" class="btn btn-sm btn-outline-primary rounded-pill">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead><tr><th>Code</th><th>Type</th><th>Status</th><th>Amount</th></tr></thead>
                        <tbody>
                            <?php foreach ($recentBookings as $b): ?>
                            <tr>
                                <td><code><?php echo $b['booking_code']; ?></code></td>
                                <td><?php echo ucfirst($b['booking_type']); ?></td>
                                <td><span class="badge bg-<?php echo $b['booking_status'] == 'confirmed' ? 'success' : ($b['booking_status'] == 'pending' ? 'warning' : 'secondary'); ?> rounded-pill"><?php echo ucfirst($b['booking_status']); ?></span></td>
                                <td>$<?php echo number_format($b['total_amount'], 2); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Recent Users</h5>
                    <a href="<?php echo SITE_URL; ?>/admin/users.php" class="btn btn-sm btn-outline-primary rounded-pill">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead><tr><th>Name</th><th>Email</th><th>Joined</th></tr></thead>
                        <tbody>
                            <?php foreach ($recentUsers as $u): ?>
                            <tr>
                                <td><div class="d-flex align-items-center gap-2"><div style="width:32px;height:32px;border-radius:50%;background:var(--gradient-primary);display:flex;align-items:center;justify-content:center;color:white;font-size:0.75rem;font-weight:600;"><?php echo strtoupper(substr($u['full_name'], 0, 1)); ?></div><?php echo htmlspecialchars($u['full_name']); ?></div></td>
                                <td><?php echo $u['email']; ?></td>
                                <td><?php echo formatDate($u['created_at']); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Revenue Chart
const revenueCtx = document.getElementById('revenueChart').getContext('2d');
new Chart(revenueCtx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode(array_column($monthlyBookings, 'month')); ?>,
        datasets: [{
            label: 'Revenue ($)',
            data: <?php echo json_encode(array_column($monthlyBookings, 'revenue')); ?>,
            borderColor: '#0D6EFD',
            backgroundColor: 'rgba(13,110,253,0.1)',
            fill: true,
            tension: 0.4
        }]
    },
    options: { responsive: true, plugins: { legend: { display: false } } }
});

// Status Chart
const statusCtx = document.getElementById('statusChart').getContext('2d');
new Chart(statusCtx, {
    type: 'doughnut',
    data: {
        labels: <?php echo json_encode(array_column($bookingStatusData, 'booking_status')); ?>,
        datasets: [{
            data: <?php echo json_encode(array_column($bookingStatusData, 'count')); ?>,
            backgroundColor: ['#FFC107', '#198754', '#DC3545', '#6C757D']
        }]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
});
</script>

<?php include __DIR__ . '/includes/admin-footer.php'; ?>
