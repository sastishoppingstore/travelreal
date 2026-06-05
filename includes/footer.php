<?php
$settings = getSiteSettings();
$socialLinks = isset($settings['social_links']) ? (is_array($settings['social_links']) ? $settings['social_links'] : json_decode($settings['social_links'], true)) : [];
?>
    <!-- Footer -->
    <footer style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); color: white; padding: 60px 0 30px;">
        <div class="container">
            <div class="row g-4">
                <!-- Company Info -->
                <div class="col-lg-4 col-md-6">
                    <h4 class="mb-3 d-flex align-items-center gap-2">
                        <i class="fas fa-globe-americas" style="color: var(--gold);"></i>
                        <span><?php echo htmlspecialchars($settings['site_name'] ?? 'WorldLink'); ?></span>
                    </h4>
                    <p class="text-white-50 mb-3">Your Gateway to the World. Premium travel, visa, and recruitment services connecting you to global opportunities.</p>
                    <div class="d-flex gap-3 mb-3">
                        <a href="<?php echo htmlspecialchars($socialLinks['facebook'] ?? '#'); ?>" class="text-white-50 hover-white" style="width: 40px; height: 40px; border-radius: 50%; background: rgba(255,255,255,0.1); display: flex; align-items: center; justify-content: center; transition: all 0.3s;">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="<?php echo htmlspecialchars($socialLinks['twitter'] ?? '#'); ?>" class="text-white-50 hover-white" style="width: 40px; height: 40px; border-radius: 50%; background: rgba(255,255,255,0.1); display: flex; align-items: center; justify-content: center; transition: all 0.3s;">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="<?php echo htmlspecialchars($socialLinks['instagram'] ?? '#'); ?>" class="text-white-50 hover-white" style="width: 40px; height: 40px; border-radius: 50%; background: rgba(255,255,255,0.1); display: flex; align-items: center; justify-content: center; transition: all 0.3s;">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="<?php echo htmlspecialchars($socialLinks['linkedin'] ?? '#'); ?>" class="text-white-50 hover-white" style="width: 40px; height: 40px; border-radius: 50%; background: rgba(255,255,255,0.1); display: flex; align-items: center; justify-content: center; transition: all 0.3s;">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <?php if (!empty($settings['whatsapp_number'])): ?>
                        <a href="https://wa.me/<?php echo htmlspecialchars($settings['whatsapp_number']); ?>" class="text-white-50 hover-white" style="width: 40px; height: 40px; border-radius: 50%; background: rgba(255,255,255,0.1); display: flex; align-items: center; justify-content: center; transition: all 0.3s;">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div class="col-lg-2 col-md-6">
                    <h6 class="mb-3" style="color: var(--gold);">Quick Links</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="<?php echo SITE_URL; ?>/" class="text-white-50 text-decoration-none hover-white">Home</a></li>
                        <li class="mb-2"><a href="<?php echo SITE_URL; ?>/packages.php" class="text-white-50 text-decoration-none hover-white">Tour Packages</a></li>
                        <li class="mb-2"><a href="<?php echo SITE_URL; ?>/flights.php" class="text-white-50 text-decoration-none hover-white">Flight Booking</a></li>
                        <li class="mb-2"><a href="<?php echo SITE_URL; ?>/visa.php" class="text-white-50 text-decoration-none hover-white">Visa Services</a></li>
                        <li class="mb-2"><a href="<?php echo SITE_URL; ?>/jobs.php" class="text-white-50 text-decoration-none hover-white">Recruitment</a></li>
                    </ul>
                </div>
                
                <!-- Services -->
                <div class="col-lg-3 col-md-6">
                    <h6 class="mb-3" style="color: var(--gold);">Our Services</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none hover-white"><i class="fas fa-plane me-2" style="font-size: 0.8rem;"></i>Flight Booking</a></li>
                        <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none hover-white"><i class="fas fa-hotel me-2" style="font-size: 0.8rem;"></i>Hotel Reservations</a></li>
                        <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none hover-white"><i class="fas fa-passport me-2" style="font-size: 0.8rem;"></i>Visa Processing</a></li>
                        <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none hover-white"><i class="fas fa-briefcase me-2" style="font-size: 0.8rem;"></i>Recruitment</a></li>
                        <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none hover-white"><i class="fas fa-shield-alt me-2" style="font-size: 0.8rem;"></i>Travel Insurance</a></li>
                    </ul>
                </div>
                
                <!-- Contact -->
                <div class="col-lg-3 col-md-6">
                    <h6 class="mb-3" style="color: var(--gold);">Contact Us</h6>
                    <ul class="list-unstyled text-white-50">
                        <?php if (!empty($settings['address'])): ?>
                        <li class="mb-2 d-flex align-items-start gap-2">
                            <i class="fas fa-map-marker-alt mt-1" style="color: var(--primary);"></i>
                            <span><?php echo htmlspecialchars($settings['address']); ?></span>
                        </li>
                        <?php endif; ?>
                        <?php if (!empty($settings['contact_phone'])): ?>
                        <li class="mb-2 d-flex align-items-center gap-2">
                            <i class="fas fa-phone" style="color: var(--primary);"></i>
                            <span><?php echo htmlspecialchars($settings['contact_phone']); ?></span>
                        </li>
                        <?php endif; ?>
                        <?php if (!empty($settings['contact_email'])): ?>
                        <li class="mb-2 d-flex align-items-center gap-2">
                            <i class="fas fa-envelope" style="color: var(--primary);"></i>
                            <span><?php echo htmlspecialchars($settings['contact_email']); ?></span>
                        </li>
                        <?php endif; ?>
                        <?php if (!empty($settings['whatsapp_number'])): ?>
                        <li class="mb-2 d-flex align-items-center gap-2">
                            <i class="fab fa-whatsapp" style="color: #25D366;"></i>
                            <span><?php echo htmlspecialchars($settings['whatsapp_number']); ?></span>
                        </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
            
            <!-- Bottom Bar -->
            <div class="mt-5 pt-4" style="border-top: 1px solid rgba(255,255,255,0.1);">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <p class="mb-0 text-white-50" style="font-size: 0.9rem;">
                            &copy; <?php echo date('Y'); ?> WorldLink Travel & Recruitment. All rights reserved.
                        </p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <a href="#" class="text-white-50 text-decoration-none me-3" style="font-size: 0.85rem;">Privacy Policy</a>
                        <a href="#" class="text-white-50 text-decoration-none me-3" style="font-size: 0.85rem;">Terms of Service</a>
                        <a href="#" class="text-white-50 text-decoration-none" style="font-size: 0.85rem;">Cookie Policy</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- Mobile Bottom Navigation -->
    <nav class="bottom-nav d-lg-none">
        <a href="<?php echo SITE_URL; ?>/" class="nav-item <?php echo $page == 'home' ? 'active' : ''; ?>">
            <i class="fas fa-home"></i>
            Home
        </a>
        <a href="<?php echo SITE_URL; ?>/flights.php" class="nav-item <?php echo $page == 'flights' ? 'active' : ''; ?>">
            <i class="fas fa-plane"></i>
            Flight
        </a>
        <a href="<?php echo SITE_URL; ?>/visa.php" class="nav-item <?php echo $page == 'visa' ? 'active' : ''; ?>">
            <i class="fas fa-passport"></i>
            Visa
        </a>
        <a href="<?php echo SITE_URL; ?>/jobs.php" class="nav-item <?php echo $page == 'jobs' ? 'active' : ''; ?>">
            <i class="fas fa-briefcase"></i>
            Jobs
        </a>
        <a href="<?php echo isLoggedIn() ? SITE_URL.'/customer/dashboard.php' : SITE_URL.'/login.php'; ?>" class="nav-item">
            <i class="fas fa-user"></i>
            Profile
        </a>
    </nav>
    
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, once: true, offset: 100 });
    </script>
    <script src="<?php echo JS_URL; ?>/main.js"></script>
</body>
</html>
