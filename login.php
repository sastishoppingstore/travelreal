<?php
require_once __DIR__ . '/includes/config.php';

if (isLoggedIn()) {
    redirect(isAdmin() ? '/admin/' : '/customer/dashboard.php');
}

$page = '';
$pageTitle = 'Login - WorldLink';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = new User();
    $result = $user->login($_POST['email'], $_POST['password']);
    
    if ($result['success']) {
        $redirect = $_GET['redirect'] ?? (isAdmin() ? '/admin/' : '/customer/dashboard.php');
        redirect($redirect);
    } else {
        $error = $result['message'];
    }
}

// Skip default header for auth pages
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="<?php echo CSS_URL; ?>/custom.css" rel="stylesheet">
    <style>
        body { min-height: 100vh; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #0D6EFD 0%, #6610f2 100%); }
        .auth-card { background: white; border-radius: 24px; box-shadow: 0 25px 50px rgba(0,0,0,0.15); padding: 40px; width: 100%; max-width: 450px; }
    </style>
</head>
<body>
    <div class="auth-card" data-aos="zoom-in">
        <div class="text-center mb-4">
            <a href="<?php echo SITE_URL; ?>/" class="text-decoration-none">
                <h3 class="fw-bold text-primary mb-1"><i class="fas fa-globe-americas me-2"></i>WorldLink</h3>
                <p class="text-muted mb-0" style="font-size: 0.9rem;">Your Gateway to the World</p>
            </a>
        </div>
        
        <h4 class="fw-bold mb-3">Welcome Back</h4>
        <p class="text-muted mb-4">Sign in to access your account</p>
        
        <?php if ($error): ?>
        <div class="alert alert-danger rounded-4"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php showFlash(); ?>
        
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-envelope text-muted"></i></span>
                    <input type="email" name="email" class="form-control border-start-0" placeholder="you@example.com" required>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                    <input type="password" name="password" class="form-control border-start-0" placeholder="Enter your password" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary w-100 rounded-pill py-3 fw-bold">
                <i class="fas fa-sign-in-alt me-2"></i>Sign In
            </button>
        </form>
        
        <div class="text-center mt-4">
            <p class="text-muted mb-0">Don't have an account? <a href="<?php echo SITE_URL; ?>/register.php<?php echo isset($_GET['redirect']) ? '?redirect='.urlencode($_GET['redirect']) : ''; ?>" class="text-primary fw-semibold text-decoration-none">Register</a></p>
        </div>
        
        <div class="text-center mt-3">
            <a href="<?php echo SITE_URL; ?>/" class="text-muted text-decoration-none" style="font-size: 0.9rem;"><i class="fas fa-arrow-left me-1"></i>Back to Home</a>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
