<?php
require_once __DIR__ . '/includes/config.php';
$page = 'visa';
$pageTitle = 'Visa Services - WorldLink';

$visaObj = new Visa();
$selectedCountry = $_GET['country'] ?? '';
$selectedType = $_GET['type'] ?? '';
$search = $_GET['search'] ?? '';
$pageNum = max(1, intval($_GET['page'] ?? 1));

$result = $visaObj->getServices($selectedCountry, $selectedType, $pageNum, 12);
$countries = $visaObj->getCountries();
$types = $visaObj->getTypes();

include __DIR__ . '/includes/header.php';
?>

<section class="py-5" style="background: linear-gradient(135deg, #0D6EFD 0%, #6610f2 100%);">
    <div class="container text-center text-white py-4">
        <h1 class="fw-bold mb-2" data-aos="fade-up"><i class="fas fa-passport me-2"></i>Visa Services</h1>
        <p class="mb-0 text-white-75" data-aos="fade-up" data-aos-delay="100">Professional visa processing for 100+ countries worldwide</p>
    </div>
</section>

<section class="section-padding" style="background: #f8f9fa;">
    <div class="container">
        <!-- Search & Filters -->
        <div class="card border-0 shadow-sm rounded-4 mb-4" data-aos="fade-up">
            <div class="card-body p-4">
                <form method="GET" class="row g-3">
                    <div class="col-md-5">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                            <input type="text" name="search" class="form-control border-start-0" placeholder="Search by country..." value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select name="country" class="form-select">
                            <option value="">All Countries</option>
                            <?php foreach ($countries as $c): ?>
                            <option value="<?php echo $c['country']; ?>" <?php echo $selectedCountry == $c['country'] ? 'selected' : ''; ?>><?php echo getFlagEmoji($c['country_code']); ?> <?php echo $c['country']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="type" class="form-select">
                            <option value="">All Types</option>
                            <?php foreach ($types as $t): ?>
                            <option value="<?php echo $t; ?>" <?php echo $selectedType == $t ? 'selected' : ''; ?>><?php echo ucfirst($t); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100 rounded-pill">Filter</button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Visa Type Tabs -->
        <div class="d-flex flex-wrap gap-2 mb-4 justify-content-center" data-aos="fade-up">
            <a href="?type=" class="btn <?php echo !$selectedType ? 'btn-primary' : 'btn-outline-primary'; ?> rounded-pill">All Types</a>
            <?php foreach ($types as $t): ?>
            <a href="?type=<?php echo $t; ?>" class="btn <?php echo $selectedType == $t ? 'btn-primary' : 'btn-outline-primary'; ?> rounded-pill">
                <?php echo ucfirst($t); ?>
            </a>
            <?php endforeach; ?>
        </div>
        
        <!-- Visa Cards -->
        <div class="row g-4">
            <?php if (empty($result['services'])): ?>
            <div class="col-12 text-center py-5">
                <i class="fas fa-passport fa-3x text-muted mb-3"></i>
                <h4>No visa services found</h4>
                <p class="text-muted">Try adjusting your filters</p>
            </div>
            <?php else: ?>
            <?php foreach ($result['services'] as $i => $visa): ?>
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?php echo $i * 50; ?>">
                <div class="visa-card-3d h-100">
                    <div class="visa-card-inner h-100">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="visa-flag"><?php echo getFlagEmoji($visa['country_code']); ?></div>
                                <div>
                                    <h5 class="fw-bold mb-0"><?php echo $visa['country_name']; ?></h5>
                                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill"><?php echo ucfirst($visa['visa_type']); ?></span>
                                </div>
                            </div>
                            
                            <div class="d-flex flex-wrap gap-3 mb-3 text-muted" style="font-size: 0.9rem;">
                                <span><i class="far fa-clock text-primary me-1"></i><?php echo $visa['processing_time']; ?></span>
                                <span><i class="far fa-calendar text-success me-1"></i><?php echo $visa['validity']; ?></span>
                            </div>
                            
                            <h4 class="text-primary fw-bold mb-3">$<?php echo number_format($visa['price'], 2); ?></h4>
                            
                            <p class="text-muted mb-3" style="font-size: 0.9rem;"><?php echo truncate($visa['description'], 100); ?></p>
                            
                            <div class="d-grid gap-2">
                                <a href="<?php echo SITE_URL; ?>/visa-detail.php?id=<?php echo $visa['id']; ?>" class="btn btn-outline-primary rounded-pill">View Details</a>
                                <a href="<?php echo SITE_URL; ?>/visa-apply.php?id=<?php echo $visa['id']; ?>" class="btn btn-primary rounded-pill">Apply Now</a>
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
                    <a class="page-link rounded-pill mx-1" href="?page=<?php echo $i; ?>&country=<?php echo $selectedCountry; ?>&type=<?php echo $selectedType; ?>"><?php echo $i; ?></a>
                </li>
                <?php endfor; ?>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
</section>

<!-- How It Works -->
<section class="section-padding" style="background: white;">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="section-title">How It Works</h2>
            <p class="section-subtitle">Simple 4-step visa application process</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="0">
                <div class="text-center">
                    <div style="width: 80px; height: 80px; border-radius: 24px; background: linear-gradient(135deg, #0D6EFD, #6610f2); display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; color: white; font-size: 2rem;">
                        <i class="fas fa-search"></i>
                    </div>
                    <h5 class="fw-bold">1. Choose Country</h5>
                    <p class="text-muted">Select your destination country and visa type from our extensive list.</p>
                </div>
            </div>
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                <div class="text-center">
                    <div style="width: 80px; height: 80px; border-radius: 24px; background: linear-gradient(135deg, #FF6B6B, #FF8E53); display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; color: white; font-size: 2rem;">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <h5 class="fw-bold">2. Submit Documents</h5>
                    <p class="text-muted">Upload required documents securely through our portal.</p>
                </div>
            </div>
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="200">
                <div class="text-center">
                    <div style="width: 80px; height: 80px; border-radius: 24px; background: linear-gradient(135deg, #198754, #20c997); display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; color: white; font-size: 2rem;">
                        <i class="fas fa-cog"></i>
                    </div>
                    <h5 class="fw-bold">3. We Process</h5>
                    <p class="text-muted">Our experts handle your application with the respective embassy.</p>
                </div>
            </div>
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="300">
                <div class="text-center">
                    <div style="width: 80px; height: 80px; border-radius: 24px; background: linear-gradient(135deg, #f39c12, #f1c40f); display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; color: white; font-size: 2rem;">
                        <i class="fas fa-passport"></i>
                    </div>
                    <h5 class="fw-bold">4. Get Visa</h5>
                    <p class="text-muted">Receive your visa and travel documents, ready for your journey.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
