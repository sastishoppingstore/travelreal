<?php
require_once __DIR__ . '/config.php';

// Check installation
$settings = getSiteSettings();
$page = $page ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'WorldLink Travel & Recruitment'; ?></title>
    <meta name="description" content="<?php echo $pageDesc ?? 'Your Gateway to the World - Travel, Visa & Recruitment Services'; ?>">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="<?php echo CSS_URL; ?>/custom.css" rel="stylesheet">
    
    <?php echo $extraHead ?? ''; ?>
</head>
<body>
    <!-- Main Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark" style="background: linear-gradient(135deg, #0D6EFD 0%, #0b5ed7 100%);">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="<?php echo SITE_URL; ?>/">
                <i class="fas fa-globe-americas fa-lg"></i>
                <span style="font-family: 'Poppins', sans-serif; font-weight: 700;">WorldLink</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo $page == 'home' ? 'active fw-bold' : ''; ?>" href="<?php echo SITE_URL; ?>/">
                            <i class="fas fa-home me-1"></i>Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $page == 'packages' ? 'active fw-bold' : ''; ?>" href="<?php echo SITE_URL; ?>/packages.php">
                            <i class="fas fa-suitcase-rolling me-1"></i>Packages
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $page == 'flights' ? 'active fw-bold' : ''; ?>" href="<?php echo SITE_URL; ?>/flights.php">
                            <i class="fas fa-plane me-1"></i>Flights
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $page == 'visa' ? 'active fw-bold' : ''; ?>" href="<?php echo SITE_URL; ?>/visa.php">
                            <i class="fas fa-passport me-1"></i>Visa
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $page == 'jobs' ? 'active fw-bold' : ''; ?>" href="<?php echo SITE_URL; ?>/jobs.php">
                            <i class="fas fa-briefcase me-1"></i>Jobs
                        </a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    <?php if (isLoggedIn()): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
                                <div style="width:32px;height:32px;border-radius:50%;background:var(--gradient-primary);display:flex;align-items:center;justify-content:center;color:white;font-weight:600;font-size:0.85rem;">
                                    <?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?>
                                </div>
                                <span><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg" style="border-radius:16px;">
                                <?php if (isAdmin()): ?>
                                    <li><a class="dropdown-item py-2" href="<?php echo SITE_URL; ?>/admin/"><i class="fas fa-cog me-2 text-primary"></i>Admin Panel</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                <?php endif; ?>
                                <li><a class="dropdown-item py-2" href="<?php echo SITE_URL; ?>/customer/dashboard.php"><i class="fas fa-th-large me-2 text-primary"></i>Dashboard</a></li>
                                <li><a class="dropdown-item py-2" href="<?php echo SITE_URL; ?>/customer/my-bookings.php"><i class="fas fa-ticket-alt me-2 text-success"></i>My Bookings</a></li>
                                <li><a class="dropdown-item py-2" href="<?php echo SITE_URL; ?>/customer/my-visas.php"><i class="fas fa-file-visa me-2 text-info"></i>My Visas</a></li>
                                <li><a class="dropdown-item py-2" href="<?php echo SITE_URL; ?>/customer/profile.php"><i class="fas fa-user me-2 text-warning"></i>Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item py-2 text-danger" href="<?php echo SITE_URL; ?>/logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo SITE_URL; ?>/login.php">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-light btn-sm rounded-pill px-4 ms-2" href="<?php echo SITE_URL; ?>/register.php" style="font-weight:600;color:var(--primary);">Register</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    
    <?php showFlash(); ?>
