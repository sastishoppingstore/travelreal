<?php
require_once __DIR__ . '/includes/config.php';

if (isLoggedIn()) {
    redirect('/customer/dashboard.php');
}

$page = '';
$pageTitle = 'Register - WorldLink';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['password'] !== $_POST['confirm_password']) {
        $error = 'Passwords do not match.';
    } elseif (strlen($_POST['password']) < 8) {
        $error = 'Password must be at least 8 characters.';
    } else {
        $user = new User();
        $result = $user->register([
            'full_name' => $_POST['full_name'],
            'email' => $_POST['email'],
            'phone' => $_POST['phone'],
            'password' => $_POST['password'],
            'confirm_password' => $_POST['confirm_password']
        ]);
        
        if ($result['success']) {
            setFlash('success', 'Registration successful! Welcome to WorldLink.');
            redirect('/customer/dashboard.php');
        } else {
            $error = $result['message'];
        }
    }
}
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
        .auth-card { background: white; border-radius: 24px; box-shadow: 0 25px 50px rgba(0,0,0,0.15); padding: 40px; width: 100%; max-width: 480px; }
    </style>
</head>
<body>
    <div class="auth-card">
        <div class="text-center mb-4">
            <a href="<?php echo SITE_URL; ?>/" class="text-decoration-none">
                <h3 class="fw-bold text-primary mb-1"><i class="fas fa-globe-americas me-2"></i>WorldLink</h3>
                <p class="text-muted mb-0" style="font-size: 0.9rem;">Your Gateway to the World</p>
            </a>
        </div>
        
        <h4 class="fw-bold mb-3">Create Account</h4>
        <p class="text-muted mb-4">Join WorldLink for travel, visa & jobs</p>
        
        <?php if ($error): ?>
        <div class="alert alert-danger rounded-4"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-user text-muted"></i></span>
                    <input type="text" name="full_name" class="form-control border-start-0" placeholder="John Doe" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-envelope text-muted"></i></span>
                    <input type="email" name="email" class="form-control border-start-0" placeholder="you@example.com" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Phone Number</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-phone text-muted"></i></span>
                    <input type="tel" name="phone" class="form-control border-start-0" placeholder="+1 234 567 890">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                    <input type="password" name="password" class="form-control border-start-0" placeholder="Min 8 characters" required minlength="8">
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label">Confirm Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                    <input type="password" name="confirm_password" class="form-control border-start-0" placeholder="Repeat password" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary w-100 rounded-pill py-3 fw-bold">
                <i class="fas fa-user-plus me-2"></i>Create Account
            </button>
        </form>
        
        <div class="text-center mt-4">
            <p class="text-muted mb-0">Already have an account? <a href="<?php echo SITE_URL; ?>/login.php" class="text-primary fw-semibold text-decoration-none">Sign In</a></p>
        </div>
        <div class="text-center mt-3">
            <a href="<?php echo SITE_URL; ?>/" class="text-muted text-decoration-none" style="font-size: 0.9rem;"><i class="fas fa-arrow-left me-1"></i>Back to Home</a>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
