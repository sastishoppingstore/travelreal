<?php
require_once __DIR__ . '/../../includes/config.php';
requireAdmin();

// Check session timeout
$user = new User();
if (!$user->checkSession()) {
    setFlash('error', 'Your session has expired. Please login again.');
    redirect('/login.php');
}

// Get settings
$settings = getSiteSettings();
$siteName = $settings['site_name'] ?? 'WorldLink';

// Get unread notifications count
$notifCount = Database::count('notifications', 'user_id = ? AND is_read = 0', [$_SESSION['user_id']]);
?>
