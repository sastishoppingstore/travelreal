<?php
require_once __DIR__ . '/includes/config.php';
$page = 'packages';
$pageTitle = 'Tour Packages - WorldLink Travel';

$packageObj = new Package();
$category = $_GET['category'] ?? '';
$country = $_GET['country'] ?? '';
$search = $_GET['search'] ?? '';
$pageNum = max(1, intval($_GET['page'] ?? 1));

$result = $packageObj->getAll($category, $country, 0, 0, $search, $pageNum);
$categories = $packageObj->getCategories();
$countries = $packageObj->getCountries();

include __DIR__ . '/includes/header.php';
?>

<section class="py-5" style="background: linear-gradient(135deg, #0D6EFD 0%, #6610f2 100%);">
    <div class="container text-center text-white py-4">
        <h1 class="fw-bold mb-2" data-aos="fade-up">Tour Packages</h1>
        <p class="mb-0 text-white-75" data-aos="fade-up" data-aos-delay="100">Explore our curated travel packages to destinations worldwide</p>
    </div>
</section>

<section class="section-padding" style="background: #f8f9fa;">
    <div class="container">
        <!-- Filters -->
        <div class="card border-0 shadow-sm rounded-4 mb-4" data-aos="fade-up">
            <div class="card-body p-4">
                <form method="GET" class="row g-3">
                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                            <input type="text" name="search" class="form-control border-start-0" placeholder="Search packages..." value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select name="category" class="form-select">
                            <option value="">All Categories</option>
                            <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat; ?>" <?php echo $category == $cat ? 'selected' : ''; ?>><?php echo ucfirst($cat); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="country" class="form-select">
                            <option value="">All Countries</option>
                            <?php foreach ($countries as $c): ?>
                            <option value="<?php echo $c; ?>" <?php echo $country == $c ? 'selected' : ''; ?>><?php echo $c; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100 rounded-pill">Filter</button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Packages Grid -->
        <div class="row g-4">
            <?php if (empty($result['packages'])): ?>
            <div class="col-12 text-center py-5">
                <i class="fas fa-suitcase-rolling fa-3x text-muted mb-3"></i>
                <h4>No packages found</h4>
                <p class="text-muted">Try adjusting your filters or search criteria</p>
            </div>
            <?php else: ?>
            <?php foreach ($result['packages'] as $pkg): ?>
            <div class="col-md-6 col-lg-4" data-aos="fade-up">
                <div class="package-card h-100">
                    <div class="card-img-wrapper">
                        <img src="<?php echo IMAGES_URL; ?>/packages/<?php echo $pkg['images'][0] ?? 'default.jpg'; ?>" alt="<?php echo htmlspecialchars($pkg['title']); ?>" loading="lazy" onerror="this.src='https://images.unsplash.com/photo-1436491865332-7a61a109db05?w=400&h=300&fit=crop'">
                        <span class="card-badge bg-primary"><?php echo ucfirst($pkg['category']); ?></span>
                        <?php if ($pkg['is_featured']): ?>
                        <span class="card-badge bg-warning text-dark" style="left: auto; right: 15px;"><i class="fas fa-star me-1"></i>Featured</span>
                        <?php endif; ?>
                        <div class="price-tag">
                            <?php if ($pkg['discount_price']): ?>
                                <small style="text-decoration:line-through;opacity:0.8;">$<?php echo $pkg['price']; ?></small><br>$<?php echo $pkg['discount_price']; ?>
                            <?php else: ?>
                                $<?php echo $pkg['price']; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="p-4" style="padding-top: 2rem !important;">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="fas fa-map-marker-alt text-danger" style="font-size:0.8rem;"></i>
                            <small class="text-muted"><?php echo $pkg['destination_city']; ?>, <?php echo $pkg['destination_country']; ?></small>
                        </div>
                        <h5 class="fw-bold mb-2"><?php echo htmlspecialchars($pkg['title']); ?></h5>
                        <p class="text-muted mb-3" style="font-size:0.85rem;"><?php echo truncate($pkg['description'], 100); ?></p>
                        <div class="d-flex align-items-center justify-content-between">
                            <span><i class="far fa-clock text-primary me-1"></i><?php echo $pkg['duration_days']; ?> Days</span>
                            <span><i class="fas fa-star text-warning me-1"></i><?php echo $pkg['rating']; ?> (<?php echo $pkg['reviews_count']; ?>)</span>
                        </div>
                        <a href="<?php echo SITE_URL; ?>/package-detail.php?id=<?php echo $pkg['id']; ?>" class="btn btn-primary w-100 mt-3 rounded-pill">View Details</a>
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
                    <a class="page-link rounded-pill mx-1" href="?page=<?php echo $i; ?>&category=<?php echo $category; ?>&country=<?php echo $country; ?>&search=<?php echo $search; ?>"><?php echo $i; ?></a>
                </li>
                <?php endfor; ?>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
