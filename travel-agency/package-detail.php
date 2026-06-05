<?php
require_once __DIR__ . '/includes/config.php';
$page = 'packages';

$packageObj = new Package();
$pkg = null;

if (isset($_GET['id'])) {
    $pkg = $packageObj->getById(intval($_GET['id']));
}

if (!$pkg) {
    setFlash('error', 'Package not found.');
    redirect('/packages.php');
}

$pageTitle = htmlspecialchars($pkg['title']) . ' - WorldLink';
$pageDesc = truncate($pkg['description'], 150);

include __DIR__ . '/includes/header.php';
?>

<section class="py-4" style="background: linear-gradient(135deg, #0D6EFD 0%, #6610f2 100%);">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/" class="text-white-75">Home</a></li>
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/packages.php" class="text-white-75">Packages</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page"><?php echo htmlspecialchars($pkg['title']); ?></li>
            </ol>
        </nav>
    </div>
</section>

<section class="section-padding" style="background: #f8f9fa;">
    <div class="container">
        <div class="row g-4">
            <!-- Main Content -->
            <div class="col-lg-8">
                <!-- Image Gallery -->
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4" data-aos="fade-up">
                    <div style="height: 400px; overflow: hidden;">
                        <img src="<?php echo IMAGES_URL; ?>/packages/<?php echo $pkg['images'][0] ?? 'default.jpg'; ?>" class="w-100 h-100 object-fit-cover" alt="<?php echo htmlspecialchars($pkg['title']); ?>" onerror="this.src='https://images.unsplash.com/photo-1436491865332-7a61a109db05?w=800&h=500&fit=crop'">
                    </div>
                </div>
                
                <!-- Package Info -->
                <div class="card border-0 shadow-sm rounded-4 mb-4" data-aos="fade-up">
                    <div class="card-body p-4">
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <span class="badge bg-primary rounded-pill"><?php echo ucfirst($pkg['category']); ?></span>
                            <?php if ($pkg['is_featured']): ?>
                            <span class="badge bg-warning text-dark rounded-pill"><i class="fas fa-star me-1"></i>Featured</span>
                            <?php endif; ?>
                            <span class="badge bg-light text-dark border rounded-pill"><i class="fas fa-star text-warning me-1"></i><?php echo $pkg['rating']; ?> (<?php echo $pkg['reviews_count']; ?> reviews)</span>
                        </div>
                        
                        <h1 class="fw-bold mb-3"><?php echo htmlspecialchars($pkg['title']); ?></h1>
                        
                        <div class="d-flex flex-wrap gap-4 mb-4 text-muted">
                            <span><i class="fas fa-map-marker-alt text-danger me-1"></i><?php echo $pkg['destination_city']; ?>, <?php echo $pkg['destination_country']; ?></span>
                            <span><i class="far fa-clock text-primary me-1"></i><?php echo $pkg['duration_days']; ?> Days</span>
                            <span><i class="fas fa-users text-info me-1"></i>Group & Private Tours</span>
                        </div>
                        
                        <h5 class="fw-bold mb-3">Description</h5>
                        <p class="text-muted mb-4"><?php echo nl2br(htmlspecialchars($pkg['description'])); ?></p>
                    </div>
                </div>
                
                <!-- Itinerary -->
                <div class="card border-0 shadow-sm rounded-4 mb-4" data-aos="fade-up">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3"><i class="fas fa-route text-primary me-2"></i>Itinerary</h5>
                        <div class="accordion" id="itineraryAccordion">
                            <?php foreach ($pkg['itinerary'] as $i => $day): ?>
                            <div class="accordion-item border-0 mb-2">
                                <h2 class="accordion-header">
                                    <button class="accordion-button <?php echo $i > 0 ? 'collapsed' : ''; ?> rounded-3" type="button" data-bs-toggle="collapse" data-bs-target="#day<?php echo $i; ?>">
                                        <span class="badge bg-primary me-3">Day <?php echo $day['day']; ?></span>
                                        <strong><?php echo htmlspecialchars($day['title']); ?></strong>
                                    </button>
                                </h2>
                                <div id="day<?php echo $i; ?>" class="accordion-collapse collapse <?php echo $i == 0 ? 'show' : ''; ?>" data-bs-parent="#itineraryAccordion">
                                    <div class="accordion-body text-muted">
                                        <?php echo htmlspecialchars($day['desc']); ?>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Inclusions / Exclusions -->
                <div class="row g-4">
                    <div class="col-md-6" data-aos="fade-up">
                        <div class="card border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body p-4">
                                <h5 class="fw-bold mb-3 text-success"><i class="fas fa-check-circle me-2"></i>Inclusions</h5>
                                <ul class="list-unstyled">
                                    <?php foreach (explode(',', $pkg['inclusions']) as $item): ?>
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i><?php echo trim(htmlspecialchars($item)); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6" data-aos="fade-up">
                        <div class="card border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body p-4">
                                <h5 class="fw-bold mb-3 text-danger"><i class="fas fa-times-circle me-2"></i>Exclusions</h5>
                                <ul class="list-unstyled">
                                    <?php foreach (explode(',', $pkg['exclusions']) as $item): ?>
                                    <li class="mb-2"><i class="fas fa-times text-danger me-2"></i><?php echo trim(htmlspecialchars($item)); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Price Card -->
                <div class="card border-0 shadow-lg rounded-4 mb-4 sticky-top" style="top: 20px; z-index: 1020;" data-aos="fade-left">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <?php if ($pkg['discount_price']): ?>
                            <div class="text-muted text-decoration-line-through" style="font-size: 1.2rem;">$<?php echo number_format($pkg['price'], 2); ?></div>
                            <div class="h1 fw-bold text-primary mb-0">$<?php echo number_format($pkg['discount_price'], 2); ?></div>
                            <span class="badge bg-danger">Save $<?php echo number_format($pkg['price'] - $pkg['discount_price'], 2); ?></span>
                            <?php else: ?>
                            <div class="h1 fw-bold text-primary mb-0">$<?php echo number_format($pkg['price'], 2); ?></div>
                            <?php endif; ?>
                            <small class="text-muted">per person</small>
                        </div>
                        
                        <?php if (isLoggedIn()): ?>
                        <a href="https://wa.me/<?php echo $settings['whatsapp_number'] ?? ''; ?>?text=I'm interested in booking: <?php echo urlencode($pkg['title']); ?>" target="_blank" class="btn btn-success w-100 rounded-pill mb-2 py-3">
                            <i class="fab fa-whatsapp me-2"></i>Book via WhatsApp
                        </a>
                        <a href="mailto:<?php echo $settings['contact_email'] ?? ''; ?>?subject=Booking Inquiry: <?php echo urlencode($pkg['title']); ?>" class="btn btn-primary w-100 rounded-pill py-3">
                            <i class="fas fa-envelope me-2"></i>Book via Email
                        </a>
                        <?php else: ?>
                        <a href="<?php echo SITE_URL; ?>/login.php?redirect=<?php echo urlencode($_SERVER['REQUEST_URI']); ?>" class="btn btn-primary w-100 rounded-pill py-3">
                            <i class="fas fa-sign-in-alt me-2"></i>Login to Book
                        </a>
                        <?php endif; ?>
                        
                        <div class="mt-4 pt-3" style="border-top: 1px solid #eee;">
                            <div class="d-flex justify-content-between mb-2"><span>Duration</span><strong><?php echo $pkg['duration_days']; ?> Days</strong></div>
                            <div class="d-flex justify-content-between mb-2"><span>Category</span><strong><?php echo ucfirst($pkg['category']); ?></strong></div>
                            <div class="d-flex justify-content-between"><span>Destination</span><strong><?php echo $pkg['destination_country']; ?></strong></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
