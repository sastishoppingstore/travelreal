<?php
require_once __DIR__ . '/includes/config.php';
$page = 'home';
$pageTitle = 'WorldLink Travel & Recruitment - Your Gateway to the World';
$pageDesc = 'Premium travel management, visa services, and recruitment portal. Explore tour packages, book flights, apply for visas, and find international jobs.';

$settings = getSiteSettings();

$packageObj = new Package();
$featuredPackages = $packageObj->getFeatured(4);

$visaObj = new Visa();
$visaCountries = $visaObj->getCountries();
$topCountries = array_slice($visaCountries, 0, 8);

$jobObj = new Job();
$featuredJobs = $jobObj->getFeatured(4);

include __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section" style="position: relative;">
    <div style="position: absolute; right: -10%; top: -20%; width: 600px; height: 600px; background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%); border-radius: 50%;"></div>
    <div style="position: absolute; left: -5%; bottom: -10%; width: 400px; height: 400px; background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 70%); border-radius: 50%;"></div>
    
    <div class="container hero-content py-5">
        <div class="row align-items-center min-vh-80">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="mb-3">
                    <span class="badge rounded-pill px-3 py-2" style="background: rgba(255,255,255,0.2); color: white; backdrop-filter: blur(10px);">
                        <i class="fas fa-star me-1" style="color: var(--gold);"></i>Trusted by 50,000+ Travelers
                    </span>
                </div>
                <h1 class="hero-title">Your Gateway to<br>the <span>World</span></h1>
                <p class="hero-subtitle">Book flights, explore curated tour packages, process visas for any country, and discover international career opportunities - all in one place.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="<?php echo SITE_URL; ?>/packages.php" class="btn btn-light btn-lg rounded-pill px-4" style="font-weight: 600; color: var(--primary);">
                        <i class="fas fa-suitcase-rolling me-2"></i>Explore Packages
                    </a>
                    <a href="<?php echo SITE_URL; ?>/flights.php" class="btn btn-outline-light btn-lg rounded-pill px-4">
                        <i class="fas fa-plane me-2"></i>Book Flights
                    </a>
                </div>
                
                <!-- Quick Stats -->
                <div class="row mt-5 g-3">
                    <div class="col-4">
                        <div class="text-center p-3 rounded-4" style="background: rgba(255,255,255,0.1); backdrop-filter: blur(10px);">
                            <div class="h3 mb-1 text-white fw-bold" data-counter="50000">0</div>
                            <small class="text-white-50">Happy Clients</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="text-center p-3 rounded-4" style="background: rgba(255,255,255,0.1); backdrop-filter: blur(10px);">
                            <div class="h3 mb-1 text-white fw-bold" data-counter="120">0</div>
                            <small class="text-white-50">Countries</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="text-center p-3 rounded-4" style="background: rgba(255,255,255,0.1); backdrop-filter: blur(10px);">
                            <div class="h3 mb-1 text-white fw-bold" data-counter="500">0</div>
                            <small class="text-white-50">Airports</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 d-none d-lg-block" data-aos="fade-left">
                <div class="position-relative float-animation" style="perspective: 1000px;">
                    <!-- 3D Card Stack -->
                    <div style="position: relative; height: 500px;">
                        <!-- Flight Card -->
                        <div style="position: absolute; top: 20px; right: 40px; width: 320px; background: white; border-radius: 24px; padding: 24px; box-shadow: 0 25px 60px rgba(0,0,0,0.2); transform: rotateY(-15deg) rotateX(5deg); z-index: 3;">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span class="badge bg-primary rounded-pill"><i class="fas fa-plane me-1"></i>Flight</span>
                                <i class="fas fa-ellipsis-h text-muted"></i>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div><div class="h4 mb-0 fw-bold">JFK</div><small class="text-muted">New York</small></div>
                                <div class="text-center px-3"><i class="fas fa-plane text-primary"></i><div style="border-top: 2px dashed #dee2e6; width: 60px;"></div></div>
                                <div class="text-end"><div class="h4 mb-0 fw-bold">LHR</div><small class="text-muted">London</small></div>
                            </div>
                            <div class="p-3 rounded-4" style="background: linear-gradient(135deg, #f8f9fa, #e9ecef);">
                                <div class="d-flex justify-content-between"><small>Date</small><small class="fw-bold">Dec 15</small></div>
                                <div class="d-flex justify-content-between mt-1"><small>Price</small><small class="fw-bold text-primary">$890</small></div>
                            </div>
                        </div>
                        
                        <!-- Visa Card -->
                        <div style="position: absolute; top: 120px; right: 100px; width: 280px; background: white; border-radius: 24px; padding: 24px; box-shadow: 0 20px 50px rgba(0,0,0,0.15); transform: rotateY(-10deg) rotateX(3deg); z-index: 2;">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div style="width: 48px; height: 48px; border-radius: 50%; background: linear-gradient(135deg, #0D6EFD, #6610f2); display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem;">🇺🇸</div>
                                <div><div class="fw-bold">United States</div><small class="text-muted">Tourist Visa</small></div>
                            </div>
                            <div class="progress-animated mb-2"><div class="progress-bar" style="width: 75%"></div></div>
                            <small class="text-muted">Processing: 75%</small>
                        </div>
                        
                        <!-- Job Card -->
                        <div style="position: absolute; top: 260px; right: 20px; width: 300px; background: white; border-radius: 24px; padding: 24px; box-shadow: 0 20px 50px rgba(0,0,0,0.15); transform: rotateY(-8deg) rotateX(2deg); z-index: 1;">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div style="width: 48px; height: 48px; border-radius: 14px; background: #f8f9fa; display: flex; align-items: center; justify-content: center; color: var(--primary);"><i class="fas fa-briefcase"></i></div>
                                <div><div class="fw-bold">Software Engineer</div><small class="text-muted">Dubai · $120k</small></div>
                            </div>
                            <span class="badge bg-success rounded-pill"><i class="fas fa-check me-1"></i>Matched</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="section-padding" style="background: white;">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="section-title">Our Services</h2>
            <p class="section-subtitle">Everything you need for your international journey</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="0">
                <div class="card-3d">
                    <div class="card-3d-inner p-4 text-center rounded-4" style="background: linear-gradient(145deg, #f0f7ff, #e0eeff);">
                        <div style="width: 70px; height: 70px; border-radius: 20px; background: var(--gradient-primary); display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; box-shadow: 0 8px 25px rgba(13,110,253,0.3);">
                            <i class="fas fa-suitcase-rolling text-white fa-2x"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Tour Packages</h5>
                        <p class="text-muted mb-3" style="font-size: 0.9rem;">Curated travel packages to top destinations worldwide with guided tours.</p>
                        <a href="<?php echo SITE_URL; ?>/packages.php" class="text-primary fw-semibold text-decoration-none">Explore <i class="fas fa-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                <div class="card-3d">
                    <div class="card-3d-inner p-4 text-center rounded-4" style="background: linear-gradient(145deg, #fff5f5, #ffe0e0);">
                        <div style="width: 70px; height: 70px; border-radius: 20px; background: var(--gradient-accent); display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; box-shadow: 0 8px 25px rgba(255,107,107,0.3);">
                            <i class="fas fa-plane text-white fa-2x"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Flight Booking</h5>
                        <p class="text-muted mb-3" style="font-size: 0.9rem;">Search and book flights to 500+ airports with real-time pricing and availability.</p>
                        <a href="<?php echo SITE_URL; ?>/flights.php" class="text-danger fw-semibold text-decoration-none">Book Now <i class="fas fa-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                <div class="card-3d">
                    <div class="card-3d-inner p-4 text-center rounded-4" style="background: linear-gradient(145deg, #f0fff4, #e0ffe8);">
                        <div style="width: 70px; height: 70px; border-radius: 20px; background: linear-gradient(135deg, #198754, #20c997); display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; box-shadow: 0 8px 25px rgba(25,135,84,0.3);">
                            <i class="fas fa-passport text-white fa-2x"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Visa Services</h5>
                        <p class="text-muted mb-3" style="font-size: 0.9rem;">Hassle-free visa processing for 100+ countries with document assistance.</p>
                        <a href="<?php echo SITE_URL; ?>/visa.php" class="text-success fw-semibold text-decoration-none">Apply Now <i class="fas fa-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                <div class="card-3d">
                    <div class="card-3d-inner p-4 text-center rounded-4" style="background: linear-gradient(145deg, #fffbf0, #fff3d6);">
                        <div style="width: 70px; height: 70px; border-radius: 20px; background: linear-gradient(135deg, #f39c12, #f1c40f); display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; box-shadow: 0 8px 25px rgba(243,156,18,0.3);">
                            <i class="fas fa-briefcase text-white fa-2x"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Recruitment</h5>
                        <p class="text-muted mb-3" style="font-size: 0.9rem;">Find international jobs across industries with visa sponsorship.</p>
                        <a href="<?php echo SITE_URL; ?>/jobs.php" class="text-warning fw-semibold text-decoration-none">Find Jobs <i class="fas fa-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Packages -->
<section class="section-padding" style="background: linear-gradient(180deg, #f8f9fa 0%, white 100%);">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-5" data-aos="fade-up">
            <div>
                <h2 class="section-title text-start mb-2">Featured Packages</h2>
                <p class="text-muted mb-0">Handpicked destinations for your next adventure</p>
            </div>
            <a href="<?php echo SITE_URL; ?>/packages.php" class="btn btn-outline-primary rounded-pill px-4 d-none d-md-inline-block">
                View All <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
        
        <div class="row g-4">
            <?php foreach ($featuredPackages as $i => $pkg): ?>
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="<?php echo $i * 100; ?>">
                <div class="package-card h-100">
                    <div class="card-img-wrapper">
                        <img src="<?php echo IMAGES_URL; ?>/packages/<?php echo $pkg['images'][0] ?? 'default.jpg'; ?>" alt="<?php echo htmlspecialchars($pkg['title']); ?>" loading="lazy" onerror="this.src='https://images.unsplash.com/photo-1436491865332-7a61a109db05?w=400&h=300&fit=crop'">
                        <span class="card-badge bg-primary text-white"><?php echo ucfirst($pkg['category']); ?></span>
                        <div class="price-tag">
                            <?php if ($pkg['discount_price']): ?>
                                <small style="text-decoration: line-through; opacity: 0.8;">$<?php echo $pkg['price']; ?></small><br>
                                $<?php echo $pkg['discount_price']; ?>
                            <?php else: ?>
                                $<?php echo $pkg['price']; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="p-4" style="padding-top: 2rem !important;">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="fas fa-map-marker-alt text-danger" style="font-size: 0.8rem;"></i>
                            <small class="text-muted"><?php echo $pkg['destination_country']; ?></small>
                            <span class="ms-auto"><i class="fas fa-star text-warning"></i> <?php echo $pkg['rating']; ?></span>
                        </div>
                        <h5 class="fw-bold mb-2"><?php echo htmlspecialchars($pkg['title']); ?></h5>
                        <div class="d-flex align-items-center gap-3 text-muted mb-3" style="font-size: 0.85rem;">
                            <span><i class="far fa-clock me-1"></i><?php echo $pkg['duration_days']; ?> Days</span>
                            <span><i class="far fa-comment me-1"></i><?php echo $pkg['reviews_count']; ?> Reviews</span>
                        </div>
                        <a href="<?php echo SITE_URL; ?>/package-detail.php?id=<?php echo $pkg['id']; ?>" class="btn btn-primary w-100 rounded-pill">View Details</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-4 d-md-none">
            <a href="<?php echo SITE_URL; ?>/packages.php" class="btn btn-outline-primary rounded-pill px-4">View All Packages</a>
        </div>
    </div>
</section>

<!-- Visa Countries -->
<section class="section-padding" style="background: white;">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="section-title">Popular Visa Destinations</h2>
            <p class="section-subtitle">Visa services for 100+ countries worldwide</p>
        </div>
        
        <div class="row g-4">
            <?php foreach ($topCountries as $i => $country): ?>
            <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up" data-aos-delay="<?php echo $i * 50; ?>">
                <a href="<?php echo SITE_URL; ?>/visa.php?country=<?php echo urlencode($country['country']); ?>" class="text-decoration-none">
                    <div class="card-3d-shadow p-4 text-center rounded-4" style="background: white; border: 1px solid rgba(0,0,0,0.05);">
                        <div class="visa-flag mx-auto mb-3">
                            <?php echo getFlagEmoji($country['country_code']); ?>
                        </div>
                        <h6 class="fw-bold text-dark mb-1"><?php echo $country['country']; ?></h6>
                        <small class="text-muted">Multiple Types</small>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-4">
            <a href="<?php echo SITE_URL; ?>/visa.php" class="btn btn-gradient rounded-pill px-5">Explore All Countries</a>
        </div>
    </div>
</section>

<!-- Flight Tracker Preview -->
<section class="section-padding" style="background: linear-gradient(135deg, #0D6EFD 0%, #6610f2 100%); position: relative; overflow: hidden;">
    <div style="position: absolute; inset: 0; background: url('data:image/svg+xml,%3Csvg width=\"60\" height=\"60\" viewBox=\"0 0 60 60\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"none\" fill-rule=\"evenodd\"%3E%3Cg fill=\"%23ffffff\" fill-opacity=\"0.05\"%3E%3Cpath d=\"M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    
    <div class="container position-relative">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-right">
                <span class="badge bg-white text-primary rounded-pill px-3 py-2 mb-3"><i class="fas fa-satellite-dish me-1"></i>Live Tracking</span>
                <h2 class="text-white mb-3" style="font-size: 2.5rem; font-weight: 700;">Track Any Flight<br>in Real-Time</h2>
                <p class="text-white-50 mb-4" style="font-size: 1.1rem;">Search by flight number or route to get live updates on departure, arrival, delays, and gate information.</p>
                <ul class="list-unstyled text-white-50 mb-4">
                    <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Real-time flight status updates</li>
                    <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Gate and terminal information</li>
                    <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Delay notifications</li>
                    <li><i class="fas fa-check-circle text-success me-2"></i>Aircraft details</li>
                </ul>
                <a href="<?php echo SITE_URL; ?>/flights.php" class="btn btn-light btn-lg rounded-pill px-4" style="font-weight: 600;">
                    <i class="fas fa-search me-2"></i>Track a Flight
                </a>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="flight-card-3d">
                    <div class="flight-card-inner p-4">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="d-flex align-items-center gap-2">
                                <div style="width: 40px; height: 40px; border-radius: 10px; background: linear-gradient(135deg, #ce2029, #ff6b6b); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">EK</div>
                                <div><div class="fw-bold">Emirates</div><small class="text-muted">EK202</small></div>
                            </div>
                            <span class="flight-status-badge status-active"><span class="pulse-dot me-1"></span>Active</span>
                        </div>
                        
                        <div class="row text-center mb-4">
                            <div class="col-5 text-start">
                                <div class="h2 mb-0 fw-bold">KHI</div>
                                <small class="text-muted">Karachi</small>
                                <div class="mt-2 fw-bold">14:30</div>
                                <small class="text-muted">Terminal 1 · Gate A12</small>
                            </div>
                            <div class="col-2 d-flex flex-column align-items-center justify-content-center">
                                <i class="fas fa-plane text-primary mb-1"></i>
                                <div style="border-top: 2px dashed #dee2e6; width: 100%;"></div>
                                <small class="text-muted mt-1">2h 15m</small>
                            </div>
                            <div class="col-5 text-end">
                                <div class="h2 mb-0 fw-bold">DXB</div>
                                <small class="text-muted">Dubai</small>
                                <div class="mt-2 fw-bold">16:45</div>
                                <small class="text-muted">Terminal 3 · Gate B5</small>
                            </div>
                        </div>
                        
                        <div class="p-3 rounded-4" style="background: #f8f9fa;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div><small class="text-muted">Aircraft</small><div class="fw-bold">Boeing 777-300ER</div></div>
                                <div><small class="text-muted">Altitude</small><div class="fw-bold">35,000 ft</div></div>
                                <div><small class="text-muted">Speed</small><div class="fw-bold">890 km/h</div></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Jobs -->
<section class="section-padding" style="background: #f8f9fa;">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-5" data-aos="fade-up">
            <div>
                <h2 class="section-title text-start mb-2">Featured Jobs</h2>
                <p class="text-muted mb-0">International career opportunities with visa sponsorship</p>
            </div>
            <a href="<?php echo SITE_URL; ?>/jobs.php" class="btn btn-outline-primary rounded-pill px-4 d-none d-md-inline-block">
                View All <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
        
        <div class="row g-4">
            <?php foreach ($featuredJobs as $i => $job): ?>
            <div class="col-md-6" data-aos="fade-up" data-aos-delay="<?php echo $i * 100; ?>">
                <div class="job-card featured h-100">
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
                                <span class="badge bg-primary rounded-pill">Featured</span>
                            </div>
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <span class="badge bg-light text-dark border"><i class="fas fa-map-marker-alt me-1 text-muted"></i><?php echo $job['location']; ?></span>
                                <span class="badge bg-light text-dark border"><i class="fas fa-clock me-1 text-muted"></i><?php echo ucfirst($job['job_type']); ?></span>
                                <span class="badge bg-light text-dark border"><i class="fas fa-money-bill-wave me-1 text-muted"></i><?php echo $job['currency']; ?> <?php echo number_format($job['salary_min']); ?>+</span>
                            </div>
                            <a href="<?php echo SITE_URL; ?>/job-detail.php?id=<?php echo $job['id']; ?>" class="btn btn-outline-primary btn-sm rounded-pill">View Details</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-4 d-md-none">
            <a href="<?php echo SITE_URL; ?>/jobs.php" class="btn btn-outline-primary rounded-pill px-4">View All Jobs</a>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section-padding" style="background: white;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center" data-aos="zoom-in">
                <div class="p-5 rounded-5" style="background: linear-gradient(135deg, #0D6EFD 0%, #6610f2 100%); position: relative; overflow: hidden;">
                    <div style="position: absolute; top: -50%; right: -20%; width: 400px; height: 400px; background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%); border-radius: 50%;"></div>
                    <h2 class="text-white mb-3" style="font-weight: 700;">Ready to Start Your Journey?</h2>
                    <p class="text-white-75 mb-4" style="font-size: 1.1rem;">Join thousands of satisfied travelers and job seekers who trust WorldLink for their global aspirations.</p>
                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        <a href="<?php echo SITE_URL; ?>/register.php" class="btn btn-light btn-lg rounded-pill px-5" style="font-weight: 600; color: var(--primary);">Get Started Free</a>
                        <a href="https://wa.me/<?php echo $settings['whatsapp_number'] ?? ''; ?>" target="_blank" class="btn btn-outline-light btn-lg rounded-pill px-4">
                            <i class="fab fa-whatsapp me-2"></i>Chat on WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
