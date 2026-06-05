<?php
require_once __DIR__ . '/../includes/config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$method = $_SERVER['REQUEST_METHOD'];
$userId = $_SESSION['user_id'] ?? 0;

if ($method === 'GET') {
    $unread = isset($_GET['unread']) ? true : false;
    $where = $unread ? 'AND is_read = 0' : '';
    
    try {
        $notifications = Database::fetchAll(
            "SELECT * FROM notifications WHERE (user_id = ? OR user_id = 0) {$where} ORDER BY created_at DESC LIMIT 20",
            [$userId]
        );
        echo json_encode(['success' => true, 'notifications' => $notifications]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
} elseif ($method === 'POST') {
    $id = $_POST['id'] ?? 0;
    try {
        Database::update('notifications', ['is_read' => 1], 'id = :id', [':id' => $id]);
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}
