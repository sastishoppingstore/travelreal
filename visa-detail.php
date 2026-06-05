<?php
require_once __DIR__ . '/includes/config.php';
$page = 'visa';

$visaObj = new Visa();
$service = null;

if (isset($_GET['id'])) {
    $service = $visaObj->getServiceById(intval($_GET['id']));
}

if (!$service) {
    setFlash('error', 'Visa service not found.');
    redirect('/visa.php');
}

$pageTitle = $service['country_name'] . ' ' . ucfirst($service['visa_type']) . ' Visa - WorldLink';
include __DIR__ . '/includes/header.php';
?>

<section class="py-4" style="background: linear-gradient(135deg, #0D6EFD 0%, #6610f2 100%);">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/" class="text-white-75">Home</a></li>
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/visa.php" class="text-white-75">Visa</a></li>
                <li class="breadcrumb-item active text-white"><?php echo $service['country_name']; ?> <?php echo ucfirst($service['visa_type']); ?> Visa</li>
            </ol>
        </nav>
    </div>
</section>

<section class="section-padding" style="background: #f8f9fa;">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8">
                <!-- Visa Info Card -->
                <div class="card border-0 shadow-sm rounded-4 mb-4" data-aos="fade-up">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="visa-flag" style="width: 80px; height: 80px; font-size: 2.5rem;">
                                <?php echo getFlagEmoji($service['country_code']); ?>
                            </div>
                            <div>
                                <h2 class="fw-bold mb-1"><?php echo $service['country_name']; ?></h2>
                                <span class="badge bg-primary rounded-pill px-3 py-2"><?php echo ucfirst($service['visa_type']); ?> Visa</span>
                            </div>
                        </div>
                        
                        <div class="row g-3 mb-4">
                            <div class="col-sm-4">
                                <div class="p-3 rounded-4 text-center" style="background: linear-gradient(145deg, #f0f7ff, #e0eeff);">
                                    <i class="far fa-clock text-primary fa-2x mb-2"></i>
                                    <div class="fw-bold"><?php echo $service['processing_time']; ?></div>
                                    <small class="text-muted">Processing Time</small>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="p-3 rounded-4 text-center" style="background: linear-gradient(145deg, #f0fff4, #e0ffe8);">
                                    <i class="far fa-calendar text-success fa-2x mb-2"></i>
                                    <div class="fw-bold"><?php echo $service['validity']; ?></div>
                                    <small class="text-muted">Validity</small>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="p-3 rounded-4 text-center" style="background: linear-gradient(145deg, #fffbf0, #fff3d6);">
                                    <i class="fas fa-dollar-sign text-warning fa-2x mb-2"></i>
                                    <div class="fw-bold">$<?php echo number_format($service['price'], 2); ?></div>
                                    <small class="text-muted">Starting Price</small>
                                </div>
                            </div>
                        </div>
                        
                        <h5 class="fw-bold mb-3">About This Visa</h5>
                        <p class="text-muted"><?php echo nl2br(htmlspecialchars($service['description'])); ?></p>
                    </div>
                </div>
                
                <!-- Requirements -->
                <div class="card border-0 shadow-sm rounded-4 mb-4" data-aos="fade-up">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3"><i class="fas fa-clipboard-list text-primary me-2"></i>Requirements</h5>
                        <ul class="list-group list-group-flush">
                            <?php foreach ($service['requirements'] as $req): ?>
                            <li class="list-group-item px-0"><i class="fas fa-check-circle text-success me-2"></i><?php echo htmlspecialchars($req); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
                
                <!-- Documents Required -->
                <div class="card border-0 shadow-sm rounded-4" data-aos="fade-up">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3"><i class="fas fa-folder-open text-primary me-2"></i>Documents Required</h5>
                        <div class="row g-2">
                            <?php foreach ($service['documents_required'] as $doc): ?>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center gap-2 p-2 rounded-3" style="background: #f8f9fa;">
                                    <i class="fas fa-file text-primary"></i>
                                    <span style="font-size: 0.9rem;"><?php echo htmlspecialchars($doc); ?></span>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-lg rounded-4 sticky-top" style="top: 20px; z-index: 1020;" data-aos="fade-left">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <div class="h2 fw-bold text-primary mb-2">$<?php echo number_format($service['price'], 2); ?></div>
                            <small class="text-muted">per applicant</small>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <a href="<?php echo SITE_URL; ?>/visa-apply.php?id=<?php echo $service['id']; ?>" class="btn btn-primary btn-lg rounded-pill py-3">
                                <i class="fas fa-paper-plane me-2"></i>Apply Now
                            </a>
                            <a href="https://wa.me/<?php echo $settings['whatsapp_number'] ?? ''; ?>?text=I'm interested in <?php echo urlencode($service['country_name'] . ' ' . $service['visa_type'] . ' visa'); ?>" target="_blank" class="btn btn-success rounded-pill py-3">
                                <i class="fab fa-whatsapp me-2"></i>Ask on WhatsApp
                            </a>
                        </div>
                        
                        <div class="mt-4 pt-3" style="border-top: 1px solid #eee;">
                            <div class="d-flex justify-content-between mb-2"><span>Processing</span><strong><?php echo $service['processing_time']; ?></strong></div>
                            <div class="d-flex justify-content-between mb-2"><span>Validity</span><strong><?php echo $service['validity']; ?></strong></div>
                            <div class="d-flex justify-content-between"><span>Type</span><strong><?php echo ucfirst($service['visa_type']); ?></strong></div>
                        </div>
                        
                        <div class="alert alert-info mt-3 mb-0 rounded-4" style="font-size: 0.85rem;">
                            <i class="fas fa-info-circle me-2"></i>Our visa experts will guide you through the entire application process.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
