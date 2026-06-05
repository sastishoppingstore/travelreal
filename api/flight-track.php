<?php
require_once __DIR__ . '/../includes/config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$flightObj = new Flight();

if (!empty($_GET['flight_number'])) {
    $result = $flightObj->trackByFlightNumber($_GET['flight_number']);
} elseif (!empty($_GET['from']) && !empty($_GET['to'])) {
    $result = $flightObj->searchByRoute($_GET['from'], $_GET['to']);
} else {
    $result = $flightObj->getSchedules($_GET['from'] ?? '', $_GET['to'] ?? '', $_GET['date'] ?? '');
}

echo json_encode($result);
