<?php
require_once __DIR__ . '/includes/config.php';
$page = 'jobs';
$pageTitle = 'Recruitment Portal - WorldLink Jobs';

$jobObj = new Job();
$type = $_GET['type'] ?? '';
$category = $_GET['category'] ?? '';
$country = $_GET['country'] ?? '';
$search = $_GET['search'] ?? '';
$pageNum = max(1, intval($_GET['page'] ?? 1));

$result = $jobObj->getAll($type, $category, $country, $search, $pageNum);
$categories = $jobObj->getCategories();
$countries = $jobObj->getCountries();
$types = $jobObj->getTypes();

include __DIR__ . '/includes/header.php';
?>

<section class="py-5" style="background: linear-gradient(135deg, #0D6EFD 0%, #6610f2 100%);">
    <div class="container text-center text-white py-4">
        <h1 class="fw-bold mb-2" data-aos="fade-up"><i class="fas fa-briefcase me-2"></i>Recruitment Portal</h1>
        <p class="mb-0 text-white-75" data-aos="fade-up" data-aos-delay="100">Find international jobs with visa sponsorship</p>
    </div>
</section>

<section class="section-padding" style="background: #f8f9fa;">
    <div class="container">
        <!-- Search -->
        <div class="card border-0 shadow-sm rounded-4 mb-4" data-aos="fade-up">
            <div class="card-body p-4">
                <form method="GET" class="row g-3">
                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                            <input type="text" name="search" class="form-control border-start-0" placeholder="Job title, company, keyword..." value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <select name="country" class="form-select">
                            <option value="">All Countries</option>
                            <?php foreach ($countries as $c): ?>
                            <option value="<?php echo $c; ?>" <?php echo $country == $c ? 'selected' : ''; ?>><?php echo $c; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="category" class="form-select">
                            <option value="">All Categories</option>
                            <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat; ?>" <?php echo $category == $cat ? 'selected' : ''; ?>><?php echo $cat; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="type" class="form-select">
                            <option value="">All Types</option>
                            <?php foreach ($types as $t): ?>
                            <option value="<?php echo $t; ?>" <?php echo $type == $t ? 'selected' : ''; ?>><?php echo ucfirst($t); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100 rounded-pill">Filter</button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Job Listings -->
        <div class="row g-4">
            <?php if (empty($result['jobs'])): ?>
            <div class="col-12 text-center py-5">
                <i class="fas fa-briefcase fa-3x text-muted mb-3"></i>
                <h4>No jobs found</h4>
                <p class="text-muted">Try adjusting your search criteria</p>
            </div>
            <?php else: ?>
            <?php foreach ($result['jobs'] as $i => $job): ?>
            <div class="col-md-6" data-aos="fade-up" data-aos-delay="<?php echo $i * 50; ?>">
                <div class="job-card <?php echo $job['is_featured'] ? 'featured' : ''; ?> h-100">
                    <div class="d-flex gap-3">
                        <div class="company-logo flex-shrink-0">
                            <i class="fas fa-building"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($job['title']); ?></h5>
                                    <p class="text-muted mb-2" style="font-size: 0.9rem;"><?php echo htmlspecialchars($job['company_name']); ?></p>
                                </div>
                                <?php if ($job['is_featured']): ?>
                                <span class="badge bg-warning text-dark rounded-pill">Featured</span>
                                <?php endif; ?>
                            </div>
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <span class="badge bg-light text-dark border"><i class="fas fa-map-marker-alt me-1 text-muted"></i><?php echo $job['location']; ?></span>
                                <span class="badge bg-light text-dark border"><i class="fas fa-clock me-1 text-muted"></i><?php echo ucfirst($job['job_type']); ?></span>
                                <span class="badge bg-light text-dark border"><i class="fas fa-tag me-1 text-muted"></i><?php echo $job['category']; ?></span>
                                <?php if ($job['salary_min']): ?>
                                <span class="badge bg-success bg-opacity-10 text-success"><i class="fas fa-money-bill-wave me-1"></i><?php echo $job['currency']; ?> <?php echo number_format($job['salary_min']); ?>+</span>
                                <?php endif; ?>
                            </div>
                            <p class="text-muted mb-3" style="font-size: 0.85rem;"><?php echo truncate($job['description'], 120); ?></p>
                            <div class="d-flex justify-content-between align-items-center">
                                <a href="<?php echo SITE_URL; ?>/job-detail.php?id=<?php echo $job['id']; ?>" class="btn btn-outline-primary btn-sm rounded-pill">View Details</a>
                                <small class="text-muted">Deadline: <?php echo formatDate($job['deadline']); ?></small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <!-- Pagination -->
        <?php if ($result['pages'] > 1): ?>
        <nav class="mt-5">
            <ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= $result['pages']; $i++): ?>
                <li class="page-item <?php echo $i == $pageNum ? 'active' : ''; ?>">
                    <a class="page-link rounded-pill mx-1" href="?page=<?php echo $i; ?>&type=<?php echo $type; ?>&category=<?php echo $category; ?>&country=<?php echo $country; ?>&search=<?php echo $search; ?>"><?php echo $i; ?></a>
                </li>
                <?php endfor; ?>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
