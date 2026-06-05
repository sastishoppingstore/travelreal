<?php
require_once __DIR__ . '/../includes/config.php';
requireLogin();

$page = 'dashboard';
$pageTitle = 'My Profile - WorldLink';

$userObj = new User();
$user = $userObj->getById($_SESSION['user_id']);

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_profile'])) {
        $result = $userObj->update($_SESSION['user_id'], [
            'full_name' => $_POST['full_name'],
            'phone' => $_POST['phone'],
            'country' => $_POST['country'],
            'city' => $_POST['city'],
            'address' => $_POST['address']
        ]);
        if ($result['success']) {
            $_SESSION['user_name'] = $_POST['full_name'];
            $success = 'Profile updated successfully!';
            $user = $userObj->getById($_SESSION['user_id']);
        }
    } elseif (isset($_POST['change_password'])) {
        $result = $userObj->changePassword($_SESSION['user_id'], $_POST['current_password'], $_POST['new_password']);
        if ($result['success']) {
            $success = 'Password changed successfully!';
        } else {
            $error = $result['message'];
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>

<section class="py-4" style="background: linear-gradient(135deg, #0D6EFD 0%, #6610f2 100%);">
    <div class="container text-white">
        <h4 class="fw-bold mb-0"><i class="fas fa-user me-2"></i>My Profile</h4>
    </div>
</section>

<section class="section-padding" style="background: #f8f9fa;">
    <div class="container">
        <div class="row g-4 justify-content-center">
            <div class="col-lg-8">
                <?php if ($success): ?><div class="alert alert-success rounded-4"><?php echo $success; ?></div><?php endif; ?>
                <?php if ($error): ?><div class="alert alert-danger rounded-4"><?php echo $error; ?></div><?php endif; ?>
                
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <div style="width: 100px; height: 100px; border-radius: 50%; background: var(--gradient-primary); display: inline-flex; align-items: center; justify-content: center; color: white; font-size: 2.5rem; font-weight: 700;">
                                <?php echo strtoupper(substr($user['full_name'], 0, 1)); ?>
                            </div>
                            <h5 class="fw-bold mt-3 mb-0"><?php echo htmlspecialchars($user['full_name']); ?></h5>
                            <span class="badge bg-primary rounded-pill"><?php echo ucfirst($user['role']); ?></span>
                        </div>
                        
                        <form method="POST">
                            <input type="hidden" name="update_profile" value="1">
                            <div class="row g-3">
                                <div class="col-md-6"><label class="form-label">Full Name</label><input type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($user['full_name']); ?>" required></div>
                                <div class="col-md-6"><label class="form-label">Email</label><input type="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" disabled></div>
                                <div class="col-md-6"><label class="form-label">Phone</label><input type="tel" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>"></div>
                                <div class="col-md-6"><label class="form-label">Country</label><input type="text" name="country" class="form-control" value="<?php echo htmlspecialchars($user['country'] ?? ''); ?>"></div>
                                <div class="col-md-6"><label class="form-label">City</label><input type="text" name="city" class="form-control" value="<?php echo htmlspecialchars($user['city'] ?? ''); ?>"></div>
                                <div class="col-12"><label class="form-label">Address</label><textarea name="address" class="form-control" rows="2"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea></div>
                                <div class="col-12"><button type="submit" class="btn btn-primary rounded-pill px-4">Update Profile</button></div>
                            </div>
                        </form>
                    </div>
                </div>
                
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3"><i class="fas fa-lock text-primary me-2"></i>Change Password</h5>
                        <form method="POST">
                            <input type="hidden" name="change_password" value="1">
                            <div class="row g-3">
                                <div class="col-md-4"><label class="form-label">Current Password</label><input type="password" name="current_password" class="form-control" required></div>
                                <div class="col-md-4"><label class="form-label">New Password</label><input type="password" name="new_password" class="form-control" required minlength="8"></div>
                                <div class="col-md-4 d-flex align-items-end"><button type="submit" class="btn btn-warning rounded-pill w-100">Change Password</button></div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
