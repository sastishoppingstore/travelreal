<?php
require_once __DIR__ . '/../includes/config.php';
requireLogin();

$page = 'dashboard';
$pageTitle = 'My Bookings - WorldLink';

$bookingObj = new Booking();
$pageNum = max(1, intval($_GET['page'] ?? 1));
$result = $bookingObj->getByUser($_SESSION['user_id'], $pageNum);

include __DIR__ . '/../includes/header.php';
?>

<section class="py-4" style="background: linear-gradient(135deg, #0D6EFD 0%, #6610f2 100%);">
    <div class="container text-white">
        <h4 class="fw-bold mb-0"><i class="fas fa-ticket-alt me-2"></i>My Bookings</h4>
    </div>
</section>

<section class="section-padding" style="background: #f8f9fa;">
    <div class="container">
        <?php if (empty($result['bookings'])): ?>
        <div class="text-center py-5">
            <i class="fas fa-ticket-alt fa-3x text-muted mb-3"></i>
            <h4>No bookings yet</h4>
            <p class="text-muted">Start exploring our packages and flights</p>
            <a href="<?php echo SITE_URL; ?>/packages.php" class="btn btn-primary rounded-pill">Browse Packages</a>
        </div>
        <?php else: ?>
        <div class="row g-4">
            <?php foreach ($result['bookings'] as $b): ?>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <code class="bg-light px-2 py-1 rounded"><?php echo $b['booking_code']; ?></code>
                                <span class="badge bg-<?php echo $b['booking_status'] == 'confirmed' ? 'success' : ($b['booking_status'] == 'pending' ? 'warning' : 'secondary'); ?> rounded-pill ms-2"><?php echo ucfirst($b['booking_status']); ?></span>
                            </div>
                            <span class="badge bg-light text-dark border rounded-pill"><?php echo ucfirst($b['booking_type']); ?></span>
                        </div>
                        
                        <?php if ($b['from_airport']): ?>
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="text-center"><div class="h5 mb-0 fw-bold"><?php echo $b['from_airport']; ?></div></div>
                            <div class="flex-grow-1 text-center"><i class="fas fa-plane text-primary"></i></div>
                            <div class="text-center"><div class="h5 mb-0 fw-bold"><?php echo $b['to_airport']; ?></div></div>
                        </div>
                        <?php else: ?>
                        <h5 class="fw-bold"><?php echo $b['package_title'] ?? 'Package Booking'; ?></h5>
                        <?php endif; ?>
                        
                        <div class="row g-2 text-muted mb-3" style="font-size: 0.9rem;">
                            <div class="col-6"><i class="far fa-calendar me-1"></i><?php echo $b['departure_date'] ? formatDate($b['departure_date']) : 'N/A'; ?></div>
                            <div class="col-6"><i class="fas fa-users me-1"></i><?php echo $b['passengers']; ?> passengers</div>
                            <div class="col-6"><i class="fas fa-chair me-1"></i><?php echo ucfirst($b['class_type'] ?? 'Economy'); ?></div>
                            <div class="col-6"><i class="fas fa-dollar-sign me-1"></i><?php echo ucfirst($b['payment_status']); ?></div>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center pt-3" style="border-top: 1px solid #eee;">
                            <h5 class="mb-0 text-primary fw-bold">$<?php echo number_format($b['total_amount'], 2); ?></h5>
                            <a href="https://wa.me/<?php echo $settings['whatsapp_number'] ?? ''; ?>?text=Inquiry about booking: <?php echo $b['booking_code']; ?>" target="_blank" class="btn btn-sm btn-outline-success rounded-pill"><i class="fab fa-whatsapp me-1"></i>Support</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <?php if ($result['pages'] > 1): ?>
        <nav class="mt-4">
            <ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= $result['pages']; $i++): ?>
                <li class="page-item <?php echo $i == $pageNum ? 'active' : ''; ?>"><a class="page-link rounded-pill mx-1" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a></li>
                <?php endfor; ?>
            </ul>
        </nav>
        <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
