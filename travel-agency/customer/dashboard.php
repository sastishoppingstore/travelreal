<?php
require_once __DIR__ . '/../includes/config.php';
requireLogin();

$page = 'dashboard';
$pageTitle = 'My Dashboard - WorldLink';

$userId = $_SESSION['user_id'];

// Get user's data
$bookings = (new Booking())->getByUser($userId, 1, 5);
$visaApps = (new Visa())->getUserApplications($userId);
$jobApps = (new Job())->getUserApplications($userId);

// Count stats
$totalBookings = count($bookings['bookings']);
$activeVisas = 0;
foreach ($visaApps as $v) {
    if (!in_array($v['status'], ['approved', 'rejected'])) $activeVisas++;
}
$jobApplications = count($jobApps);

// Get recent notifications
$notifications = Database::fetchAll("SELECT * FROM notifications WHERE user_id = ? OR user_id = 0 ORDER BY created_at DESC LIMIT 5", [$userId]);

include __DIR__ . '/../includes/header.php';
?>

<section class="py-5" style="background: linear-gradient(135deg, #0D6EFD 0%, #6610f2 100%);">
    <div class="container text-white py-3">
        <div class="d-flex align-items-center gap-3 mb-2">
            <div style="width: 64px; height: 64px; border-radius: 50%; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; font-size: 1.8rem;">
                👋
            </div>
            <div>
                <h3 class="fw-bold mb-0">Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h3>
                <p class="mb-0 text-white-75">Here's what's happening with your account</p>
            </div>
        </div>
    </div>
</section>

<section class="section-padding" style="background: #f8f9fa;">
    <div class="container">
        <!-- Quick Stats -->
        <div class="row g-4 mb-4">
            <div class="col-6 col-md-3" data-aos="fade-up">
                <div class="stat-card text-center tilt-3d" style="transition: transform 0.3s ease;">
                    <div class="stat-icon mx-auto" style="background: linear-gradient(135deg, #0D6EFD, #6610f2); color: white;"><i class="fas fa-ticket-alt"></i></div>
                    <div class="stat-value"><?php echo $totalBookings; ?></div>
                    <div class="stat-label">My Bookings</div>
                </div>
            </div>
            <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="100">
                <div class="stat-card text-center tilt-3d">
                    <div class="stat-icon mx-auto" style="background: linear-gradient(135deg, #198754, #20c997); color: white;"><i class="fas fa-passport"></i></div>
                    <div class="stat-value"><?php echo count($visaApps); ?></div>
                    <div class="stat-label">Visa Apps</div>
                </div>
            </div>
            <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="200">
                <div class="stat-card text-center tilt-3d">
                    <div class="stat-icon mx-auto" style="background: linear-gradient(135deg, #FF6B6B, #FF8E53); color: white;"><i class="fas fa-briefcase"></i></div>
                    <div class="stat-value"><?php echo $jobApplications; ?></div>
                    <div class="stat-label">Job Apps</div>
                </div>
            </div>
            <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="300">
                <div class="stat-card text-center tilt-3d">
                    <div class="stat-icon mx-auto" style="background: linear-gradient(135deg, #f39c12, #f1c40f); color: white;"><i class="fas fa-bell"></i></div>
                    <div class="stat-value"><?php echo count($notifications); ?></div>
                    <div class="stat-label">Notifications</div>
                </div>
            </div>
        </div>
        
        <div class="row g-4">
            <!-- Visa Applications Status -->
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-4" data-aos="fade-up">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="fw-bold mb-0"><i class="fas fa-passport text-primary me-2"></i>Visa Applications</h5>
                            <a href="<?php echo SITE_URL; ?>/customer/my-visas.php" class="btn btn-sm btn-outline-primary rounded-pill">View All</a>
                        </div>
                        
                        <?php if (empty($visaApps)): ?>
                        <div class="text-center py-4"><p class="text-muted">No visa applications yet.</p><a href="<?php echo SITE_URL; ?>/visa.php" class="btn btn-primary btn-sm rounded-pill">Apply for Visa</a></div>
                        <?php else: ?>
                            <?php foreach (array_slice($visaApps, 0, 3) as $visa): ?>
                            <div class="mb-3 p-3 rounded-4" style="background: #f8f9fa;">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <span style="font-size: 1.5rem;"><?php echo getFlagEmoji($visa['country_code']); ?></span>
                                        <div><div class="fw-bold"><?php echo $visa['country_name']; ?></div><small class="text-muted"><?php echo ucfirst($visa['visa_type']); ?></small></div>
                                    </div>
                                    <span class="badge bg-<?php echo Visa::getStatusClass($visa['status']); ?> rounded-pill"><?php echo ucwords(str_replace('_', ' ', $visa['status'])); ?></span>
                                </div>
                                <div class="progress-animated"><div class="progress-bar" style="width: <?php echo $visa['progress_percentage']; ?>"></div></div>
                                <small class="text-muted"><?php echo $visa['progress_percentage']; ?>% complete</small>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Recent Bookings -->
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-4" data-aos="fade-up">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="fw-bold mb-0"><i class="fas fa-ticket-alt text-success me-2"></i>Recent Bookings</h5>
                            <a href="<?php echo SITE_URL; ?>/customer/my-bookings.php" class="btn btn-sm btn-outline-primary rounded-pill">View All</a>
                        </div>
                        
                        <?php if (empty($bookings['bookings'])): ?>
                        <div class="text-center py-4"><p class="text-muted">No bookings yet.</p><a href="<?php echo SITE_URL; ?>/packages.php" class="btn btn-primary btn-sm rounded-pill">Browse Packages</a></div>
                        <?php else: ?>
                            <?php foreach ($bookings['bookings'] as $b): ?>
                            <div class="d-flex justify-content-between align-items-center p-3 mb-2 rounded-4" style="background: #f8f9fa;">
                                <div>
                                    <div class="fw-bold"><?php echo $b['booking_code']; ?></div>
                                    <small class="text-muted"><?php echo ucfirst($b['booking_type']); ?> · <?php echo formatDate($b['created_at']); ?></small>
                                </div>
                                <div class="text-end">
                                    <div class="fw-bold">$<?php echo number_format($b['total_amount'], 2); ?></div>
                                    <span class="badge bg-<?php echo $b['booking_status'] == 'confirmed' ? 'success' : ($b['booking_status'] == 'pending' ? 'warning' : 'secondary'); ?> rounded-pill"><?php echo ucfirst($b['booking_status']); ?></span>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Job Applications -->
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-4" data-aos="fade-up">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="fw-bold mb-0"><i class="fas fa-briefcase text-warning me-2"></i>Job Applications</h5>
                            <a href="<?php echo SITE_URL; ?>/jobs.php" class="btn btn-sm btn-outline-primary rounded-pill">Find Jobs</a>
                        </div>
                        
                        <?php if (empty($jobApps)): ?>
                        <div class="text-center py-4"><p class="text-muted">No job applications yet.</p><a href="<?php echo SITE_URL; ?>/jobs.php" class="btn btn-primary btn-sm rounded-pill">Browse Jobs</a></div>
                        <?php else: ?>
                            <?php foreach (array_slice($jobApps, 0, 3) as $job): ?>
                            <div class="d-flex justify-content-between align-items-center p-3 mb-2 rounded-4" style="background: #f8f9fa;">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="company-logo" style="width: 44px; height: 44px;"><i class="fas fa-building"></i></div>
                                    <div>
                                        <div class="fw-bold"><?php echo htmlspecialchars($job['job_title']); ?></div>
                                        <small class="text-muted"><?php echo htmlspecialchars($job['company_name']); ?></small>
                                    </div>
                                </div>
                                <span class="badge bg-<?php echo Job::getStatusClass($job['status']); ?> rounded-pill"><?php echo ucfirst($job['status']); ?></span>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Notifications -->
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-4" data-aos="fade-up">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3"><i class="fas fa-bell text-danger me-2"></i>Notifications</h5>
                        <?php if (empty($notifications)): ?>
                        <p class="text-muted">No notifications.</p>
                        <?php else: ?>
                            <?php foreach ($notifications as $n): ?>
                            <div class="d-flex gap-3 p-2 mb-2 rounded-3 <?php echo $n['is_read'] ? 'bg-light' : 'bg-primary bg-opacity-10'; ?>">
                                <i class="fas fa-<?php echo $n['type'] == 'booking' ? 'ticket-alt text-success' : ($n['type'] == 'visa' ? 'passport text-primary' : ($n['type'] == 'job' ? 'briefcase text-warning' : 'info-circle text-info')); ?> mt-1"></i>
                                <div><div class="fw-semibold" style="font-size: 0.9rem;"><?php echo htmlspecialchars($n['title']); ?></div><small class="text-muted"><?php echo truncate($n['message'], 60); ?></small></div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
