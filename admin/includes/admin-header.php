<?php
require_once __DIR__ . '/admin-auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'Admin Dashboard'; ?> - WorldLink Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="<?php echo CSS_URL; ?>/custom.css" rel="stylesheet">
    <style>
        .admin-main { margin-left: 260px; min-height: 100vh; background: #f8f9fa; }
        @media (max-width: 991.98px) { .admin-main { margin-left: 0; } }
    </style>
    <?php echo $extraHead ?? ''; ?>
</head>
<body>
    <!-- Admin Sidebar -->
    <aside class="admin-sidebar d-none d-lg-flex flex-column">
        <div class="sidebar-brand">
            <i class="fas fa-globe-americas me-2" style="color: var(--gold);"></i>WorldLink
        </div>
        
        <nav class="nav flex-column flex-grow-1 py-3">
            <a href="<?php echo SITE_URL; ?>/admin/" class="nav-link <?php echo $adminPage == 'dashboard' ? 'active' : ''; ?>">
                <i class="fas fa-th-large"></i>Dashboard
            </a>
            <a href="<?php echo SITE_URL; ?>/admin/packages.php" class="nav-link <?php echo $adminPage == 'packages' ? 'active' : ''; ?>">
                <i class="fas fa-suitcase-rolling"></i>Packages
            </a>
            <a href="<?php echo SITE_URL; ?>/admin/bookings.php" class="nav-link <?php echo $adminPage == 'bookings' ? 'active' : ''; ?>">
                <i class="fas fa-ticket-alt"></i>Bookings
            </a>
            <a href="<?php echo SITE_URL; ?>/admin/visas.php" class="nav-link <?php echo $adminPage == 'visas' ? 'active' : ''; ?>">
                <i class="fas fa-passport"></i>Visa Applications
            </a>
            <a href="<?php echo SITE_URL; ?>/admin/jobs.php" class="nav-link <?php echo $adminPage == 'jobs' ? 'active' : ''; ?>">
                <i class="fas fa-briefcase"></i>Jobs
            </a>
            <a href="<?php echo SITE_URL; ?>/admin/applications.php" class="nav-link <?php echo $adminPage == 'applications' ? 'active' : ''; ?>">
                <i class="fas fa-user-tie"></i>Job Applications
            </a>
            <a href="<?php echo SITE_URL; ?>/admin/users.php" class="nav-link <?php echo $adminPage == 'users' ? 'active' : ''; ?>">
                <i class="fas fa-users"></i>Users
            </a>
            <a href="<?php echo SITE_URL; ?>/admin/settings.php" class="nav-link <?php echo $adminPage == 'settings' ? 'active' : ''; ?>">
                <i class="fas fa-cog"></i>Settings
            </a>
        </nav>
        
        <div class="p-3" style="border-top: 1px solid rgba(255,255,255,0.1);">
            <a href="<?php echo SITE_URL; ?>/" class="nav-link" target="_blank">
                <i class="fas fa-external-link-alt"></i>View Website
            </a>
            <a href="<?php echo SITE_URL; ?>/logout.php" class="nav-link text-danger">
                <i class="fas fa-sign-out-alt"></i>Logout
            </a>
        </div>
    </aside>
    
    <!-- Mobile Header -->
    <nav class="navbar navbar-dark d-lg-none" style="background: var(--dark);">
        <div class="container-fluid">
            <a class="navbar-brand" href="#"><i class="fas fa-globe-americas me-2" style="color: var(--gold);"></i>WorldLink Admin</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>
    </nav>
    
    <!-- Main Content -->
    <div class="admin-main">
        <!-- Top Bar -->
        <div class="bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold"><?php echo $pageTitle ?? 'Dashboard'; ?></h5>
            <div class="d-flex align-items-center gap-3">
                <a href="#" class="text-muted position-relative">
                    <i class="fas fa-bell fa-lg"></i>
                    <?php if ($notifCount > 0): ?>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;"><?php echo $notifCount; ?></span>
                    <?php endif; ?>
                </a>
                <div class="d-flex align-items-center gap-2">
                    <div style="width: 36px; height: 36px; border-radius: 50%; background: var(--gradient-primary); display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 0.85rem;">
                        <?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?>
                    </div>
                    <span class="fw-semibold d-none d-md-inline"><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                </div>
            </div>
        </div>
        
        <div class="p-4">
            <?php showFlash(); ?>
