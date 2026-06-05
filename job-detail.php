<?php
require_once __DIR__ . '/includes/config.php';
$page = 'jobs';

$jobObj = new Job();
$job = null;

if (isset($_GET['id'])) {
    $job = $jobObj->getById(intval($_GET['id']));
}

if (!$job) {
    setFlash('error', 'Job not found.');
    redirect('/jobs.php');
}

$pageTitle = htmlspecialchars($job['title']) . ' - WorldLink Jobs';
include __DIR__ . '/includes/header.php';
?>

<section class="py-4" style="background: linear-gradient(135deg, #0D6EFD 0%, #6610f2 100%);">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/" class="text-white-75">Home</a></li>
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/jobs.php" class="text-white-75">Jobs</a></li>
                <li class="breadcrumb-item active text-white"><?php echo htmlspecialchars($job['title']); ?></li>
            </ol>
        </nav>
    </div>
</section>

<section class="section-padding" style="background: #f8f9fa;">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 mb-4" data-aos="fade-up">
                    <div class="card-body p-4">
                        <div class="d-flex gap-4 mb-4">
                            <div class="company-logo" style="width: 72px; height: 72px; font-size: 2rem;">
                                <i class="fas fa-building"></i>
                            </div>
                            <div>
                                <h3 class="fw-bold mb-1"><?php echo htmlspecialchars($job['title']); ?></h3>
                                <p class="text-muted mb-2"><?php echo htmlspecialchars($job['company_name']); ?></p>
                                <div class="d-flex flex-wrap gap-2">
                                    <span class="badge bg-primary rounded-pill"><?php echo ucfirst($job['job_type']); ?></span>
                                    <span class="badge bg-light text-dark border rounded-pill"><i class="fas fa-map-marker-alt me-1"></i><?php echo $job['location']; ?></span>
                                    <?php if ($job['is_featured']): ?>
                                    <span class="badge bg-warning text-dark rounded-pill"><i class="fas fa-star me-1"></i>Featured</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row g-3 mb-4">
                            <div class="col-sm-6 col-md-3">
                                <div class="p-3 rounded-4 text-center" style="background: #f8f9fa;">
                                    <i class="fas fa-money-bill-wave text-success fa-lg mb-2"></i>
                                    <div class="fw-bold"><?php echo $job['currency']; ?> <?php echo number_format($job['salary_min']); ?> - <?php echo number_format($job['salary_max']); ?></div>
                                    <small class="text-muted">Salary</small>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-3">
                                <div class="p-3 rounded-4 text-center" style="background: #f8f9fa;">
                                    <i class="fas fa-map-marker-alt text-danger fa-lg mb-2"></i>
                                    <div class="fw-bold"><?php echo $job['country']; ?></div>
                                    <small class="text-muted">Location</small>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-3">
                                <div class="p-3 rounded-4 text-center" style="background: #f8f9fa;">
                                    <i class="fas fa-tag text-primary fa-lg mb-2"></i>
                                    <div class="fw-bold"><?php echo $job['category']; ?></div>
                                    <small class="text-muted">Category</small>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-3">
                                <div class="p-3 rounded-4 text-center" style="background: #f8f9fa;">
                                    <i class="far fa-calendar text-warning fa-lg mb-2"></i>
                                    <div class="fw-bold"><?php echo formatDate($job['deadline']); ?></div>
                                    <small class="text-muted">Deadline</small>
                                </div>
                            </div>
                        </div>
                        
                        <h5 class="fw-bold mb-3">Job Description</h5>
                        <div class="text-muted mb-4"><?php echo nl2br(htmlspecialchars($job['description'])); ?></div>
                        
                        <h5 class="fw-bold mb-3">Requirements</h5>
                        <div class="text-muted mb-4"><?php echo nl2br(htmlspecialchars($job['requirements'])); ?></div>
                        
                        <h5 class="fw-bold mb-3">Benefits</h5>
                        <div class="text-muted"><?php echo nl2br(htmlspecialchars($job['benefits'])); ?></div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card border-0 shadow-lg rounded-4 sticky-top" style="top: 20px; z-index: 1020;" data-aos="fade-left">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">Apply for this Position</h5>
                        
                        <?php if (isLoggedIn()): ?>
                        <a href="<?php echo SITE_URL; ?>/job-apply.php?id=<?php echo $job['id']; ?>" class="btn btn-primary w-100 rounded-pill py-3 mb-3">
                            <i class="fas fa-paper-plane me-2"></i>Apply Now
                        </a>
                        <?php else: ?>
                        <a href="<?php echo SITE_URL; ?>/login.php?redirect=<?php echo urlencode($_SERVER['REQUEST_URI']); ?>" class="btn btn-primary w-100 rounded-pill py-3 mb-3">
                            <i class="fas fa-sign-in-alt me-2"></i>Login to Apply
                        </a>
                        <?php endif; ?>
                        
                        <a href="https://wa.me/<?php echo $settings['whatsapp_number'] ?? ''; ?>?text=I'm interested in the job: <?php echo urlencode($job['title'] . ' at ' . $job['company_name']); ?>" target="_blank" class="btn btn-success w-100 rounded-pill py-3">
                            <i class="fab fa-whatsapp me-2"></i>Ask on WhatsApp
                        </a>
                        
                        <div class="mt-4 pt-3" style="border-top: 1px solid #eee;">
                            <div class="d-flex justify-content-between mb-2"><span>Job Type</span><strong><?php echo ucfirst($job['job_type']); ?></strong></div>
                            <div class="d-flex justify-content-between mb-2"><span>Category</span><strong><?php echo $job['category']; ?></strong></div>
                            <div class="d-flex justify-content-between mb-2"><span>Location</span><strong><?php echo $job['location']; ?></strong></div>
                            <div class="d-flex justify-content-between"><span>Posted</span><strong><?php echo formatDate($job['created_at']); ?></strong></div>
                        </div>
                        
                        <div class="alert alert-info mt-3 mb-0 rounded-4" style="font-size: 0.85rem;">
                            <i class="fas fa-info-circle me-2"></i>Apply before <?php echo formatDate($job['deadline']); ?> to be considered.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
