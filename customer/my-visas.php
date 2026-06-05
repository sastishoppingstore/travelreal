<?php
require_once __DIR__ . '/../includes/config.php';
requireLogin();

$page = 'dashboard';
$pageTitle = 'My Visa Applications - WorldLink';

$visaApps = (new Visa())->getUserApplications($_SESSION['user_id']);

include __DIR__ . '/../includes/header.php';
?>

<section class="py-4" style="background: linear-gradient(135deg, #0D6EFD 0%, #6610f2 100%);">
    <div class="container text-white">
        <h4 class="fw-bold mb-0"><i class="fas fa-passport me-2"></i>My Visa Applications</h4>
    </div>
</section>

<section class="section-padding" style="background: #f8f9fa;">
    <div class="container">
        <?php if (empty($visaApps)): ?>
        <div class="text-center py-5">
            <i class="fas fa-passport fa-3x text-muted mb-3"></i>
            <h4>No visa applications yet</h4>
            <p class="text-muted">Apply for visa to track your applications here</p>
            <a href="<?php echo SITE_URL; ?>/visa.php" class="btn btn-primary rounded-pill">Apply for Visa</a>
        </div>
        <?php else: ?>
        <div class="row g-4">
            <?php foreach ($visaApps as $visa): 
                $statusColors = ['submitted' => '#FFC107', 'under_review' => '#0D6EFD', 'documents_pending' => '#FFC107', 'approved' => '#198754', 'rejected' => '#DC3545', 'dispatched' => '#6610f2'];
                $color = $statusColors[$visa['status']] ?? '#6C757D';
            ?>
            <div class="col-md-6">
                <div class="visa-card-3d">
                    <div class="visa-card-inner" style="border-left: 4px solid <?php echo $color; ?>;">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="visa-flag"><?php echo getFlagEmoji($visa['country_code']); ?></div>
                                    <div>
                                        <h5 class="fw-bold mb-0"><?php echo $visa['country_name']; ?></h5>
                                        <span class="badge bg-light text-dark border rounded-pill"><?php echo ucfirst($visa['visa_type']); ?></span>
                                    </div>
                                </div>
                                <span class="badge bg-<?php echo Visa::getStatusClass($visa['status']); ?> rounded-pill"><?php echo ucwords(str_replace('_', ' ', $visa['status'])); ?></span>
                            </div>
                            
                            <div class="d-flex flex-wrap gap-3 mb-3 text-muted" style="font-size: 0.9rem;">
                                <span><i class="fas fa-file-alt me-1"></i><?php echo $visa['application_code']; ?></span>
                                <span><i class="far fa-clock me-1"></i><?php echo $visa['processing_time']; ?></span>
                                <span><i class="fas fa-dollar-sign me-1"></i>$<?php echo number_format($visa['visa_price'], 2); ?></span>
                            </div>
                            
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-1"><small class="text-muted">Progress</small><small class="fw-bold" style="color: <?php echo $color; ?>"><?php echo $visa['progress_percentage']; ?>%</small></div>
                                <div class="progress-animated"><div class="progress-bar" style="width: <?php echo $visa['progress_percentage']; ?>%; background: <?php echo $color; ?>"></div></div>
                            </div>
                            
                            <?php if ($visa['admin_notes']): ?>
                            <div class="alert alert-info rounded-4 mb-0" style="font-size: 0.85rem;"><i class="fas fa-comment me-2"></i><?php echo htmlspecialchars($visa['admin_notes']); ?></div>
                            <?php endif; ?>
                            
                            <div class="mt-3 pt-2" style="border-top: 1px solid #eee;">
                                <small class="text-muted">Applied: <?php echo formatDate($visa['submitted_at']); ?></small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
