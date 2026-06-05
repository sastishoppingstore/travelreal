<?php
require_once __DIR__ . '/../includes/config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$search = $_GET['search'] ?? '';

if (strlen($search) < 2) {
    echo json_encode(['success' => false, 'message' => 'Search query too short']);
    exit;
}

try {
    $airports = Database::fetchAll(
        "SELECT iata_code, icao_code, name, city, country, country_code FROM airports 
        WHERE iata_code LIKE :search OR city LIKE :search OR name LIKE :search OR country LIKE :search 
        AND is_active = 1 ORDER BY city LIMIT 20",
        [':search' => "%{$search}%"]
    );
    
    echo json_encode(['success' => true, 'airports' => $airports]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
