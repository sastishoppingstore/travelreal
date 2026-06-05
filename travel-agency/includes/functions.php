<?php
/**
 * Global Functions for WorldLink Travel & Recruitment
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Generate CSRF Token
 */
function generateCSRFToken() {
    if (empty($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

/**
 * Verify CSRF Token
 */
function verifyCSRFToken($token) {
    return isset($_SESSION[CSRF_TOKEN_NAME]) && hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
}

/**
 * Get CSRF Token Input
 */
function csrfField() {
    return '<input type="hidden" name="' . CSRF_TOKEN_NAME . '" value="' . htmlspecialchars(generateCSRFToken()) . '">';
}

/**
 * Sanitize input
 */
function clean($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect helper
 */
function redirect($path) {
    header("Location: " . SITE_URL . $path);
    exit();
}

/**
 * Flash messages
 */
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function showFlash() {
    $flash = getFlash();
    if ($flash) {
        $typeMap = ['success' => 'alert-success', 'error' => 'alert-danger', 'warning' => 'alert-warning', 'info' => 'alert-info'];
        $alertClass = isset($typeMap[$flash['type']]) ? $typeMap[$flash['type']] : 'alert-info';
        echo '<div class="alert ' . $alertClass . ' alert-dismissible fade show" role="alert">';
        echo clean($flash['message']);
        echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && $_SESSION['user_id'] > 0;
}

/**
 * Check if user is admin
 */
function isAdmin() {
    return isLoggedIn() && ($_SESSION['user_role'] ?? '') === 'admin';
}

/**
 * Require login
 */
function requireLogin() {
    if (!isLoggedIn()) {
        setFlash('error', 'Please login to access this page.');
        redirect('/login.php');
    }
}

/**
 * Require admin
 */
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        setFlash('error', 'Admin access required.');
        redirect('/');
    }
}

/**
 * Format currency
 */
function formatCurrency($amount, $currency = 'USD') {
    return $currency . ' ' . number_format($amount, 2);
}

/**
 * Format date
 */
function formatDate($date, $format = 'M d, Y') {
    return date($format, strtotime($date));
}

/**
 * Generate unique code
 */
function generateCode($prefix = 'WL', $length = 6) {
    return $prefix . date('Y') . strtoupper(substr(uniqid(), -$length));
}

/**
 * Upload file helper
 */
function uploadFile($file, $directory, $allowedTypes = ['jpg', 'jpeg', 'png', 'pdf'], $maxSize = 5242880) {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Upload failed.'];
    }
    
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedTypes)) {
        return ['success' => false, 'message' => 'Invalid file type.'];
    }
    
    if ($file['size'] > $maxSize) {
        return ['success' => false, 'message' => 'File too large.'];
    }
    
    $filename = uniqid() . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
    $uploadPath = UPLOADS_PATH . '/' . $directory . '/' . $filename;
    
    if (!is_dir(UPLOADS_PATH . '/' . $directory)) {
        mkdir(UPLOADS_PATH . '/' . $directory, 0755, true);
    }
    
    if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
        return ['success' => true, 'filename' => $filename, 'path' => $directory . '/' . $filename];
    }
    
    return ['success' => false, 'message' => 'Failed to move file.'];
}

/**
 * Send email helper
 */
function sendEmail($to, $subject, $body) {
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    $headers .= "From: WorldLink <noreply@worldlink.com>\r\n";
    return mail($to, $subject, $body, $headers);
}

/**
 * Send WhatsApp message
 */
function sendWhatsApp($phone, $message) {
    $phone = preg_replace('/[^0-9]/', '', $phone);
    $apiUrl = "https://api.whatsapp.com/v1/messages";
    // Placeholder for WhatsApp Business API integration
    // Implement actual API call with credentials
    return true;
}

/**
 * Get site settings
 */
function getSiteSettings() {
    $db = getDB();
    try {
        $stmt = $db->query("SELECT * FROM settings WHERE id = 1");
        return $stmt->fetch();
    } catch (PDOException $e) {
        return null;
    }
}

/**
 * Log activity
 */
function logActivity($userId, $action, $details = '') {
    $db = getDB();
    try {
        $stmt = $db->prepare("INSERT INTO activity_log (user_id, action, details, ip_address, created_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt->execute([$userId, $action, $details, $_SERVER['REMOTE_ADDR'] ?? '']);
    } catch (PDOException $e) {
        error_log("Activity log failed: " . $e->getMessage());
    }
}

/**
 * Create notification
 */
function createNotification($userId, $type, $title, $message) {
    $db = getDB();
    try {
        $stmt = $db->prepare("INSERT INTO notifications (user_id, type, title, message, is_read, created_at) VALUES (?, ?, ?, ?, 0, NOW())");
        $stmt->execute([$userId, $type, $title, $message]);
    } catch (PDOException $e) {
        error_log("Notification failed: " . $e->getMessage());
    }
}

/**
 * Truncate text
 */
function truncate($text, $length = 100) {
    if (strlen($text) <= $length) return $text;
    return substr($text, 0, $length) . '...';
}

/**
 * Get country flag emoji
 */
function getFlagEmoji($countryCode) {
    $code = strtoupper($countryCode);
    $chars = str_split($code);
    $emoji = '';
    foreach ($chars as $l) {
        $emoji .= mb_chr(ord($l) + 127397, 'UTF-8');
    }
    return $emoji;
}

/**
 * Response helpers for AJAX
 */
function jsonResponse($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit();
}

function successResponse($message, $data = []) {
    jsonResponse(['success' => true, 'message' => $message, 'data' => $data]);
}

function errorResponse($message, $status = 400) {
    jsonResponse(['success' => false, 'message' => $message], $status);
}
