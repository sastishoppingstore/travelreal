<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');

echo '<h2>PHP Version: ' . phpversion() . '</h2>';

echo '<h3>Testing DB Connection...</h3>';
try {
    $pdo = new PDO(
        'mysql:host=sdb-71.hosting.stackcp.net;dbname=travelagent-353035391968;charset=utf8mb4',
        'travelagent-353035391968',
        'Wafa@1122'
    );
    echo '<p style="color:green">✅ DB Connected OK</p>';
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo '<p>Tables: ' . (empty($tables) ? 'NONE (need to install)' : implode(', ', $tables)) . '</p>';
} catch (Exception $e) {
    echo '<p style="color:red">❌ DB Error: ' . $e->getMessage() . '</p>';
}

echo '<h3>Testing index.php includes step by step...</h3>';

try {
    require_once __DIR__ . '/includes/config.php';
    echo '<p style="color:green">✅ config.php OK</p>';
} catch (Throwable $e) {
    echo '<p style="color:red">❌ config.php Error: ' . $e->getMessage() . ' in ' . $e->getFile() . ' line ' . $e->getLine() . '</p>';
    exit;
}

try {
    $settings = getSiteSettings();
    echo '<p style="color:green">✅ getSiteSettings() OK</p>';
} catch (Throwable $e) {
    echo '<p style="color:red">❌ getSiteSettings() Error: ' . $e->getMessage() . ' in ' . $e->getFile() . ' line ' . $e->getLine() . '</p>';
    exit;
}

try {
    $packageObj = new Package();
    echo '<p style="color:green">✅ Package class OK</p>';
} catch (Throwable $e) {
    echo '<p style="color:red">❌ Package Error: ' . $e->getMessage() . ' in ' . $e->getFile() . ' line ' . $e->getLine() . '</p>';
}

try {
    $visaObj = new Visa();
    echo '<p style="color:green">✅ Visa class OK</p>';
} catch (Throwable $e) {
    echo '<p style="color:red">❌ Visa Error: ' . $e->getMessage() . ' in ' . $e->getFile() . ' line ' . $e->getLine() . '</p>';
}

try {
    $jobObj = new Job();
    echo '<p style="color:green">✅ Job class OK</p>';
} catch (Throwable $e) {
    echo '<p style="color:red">❌ Job Error: ' . $e->getMessage() . ' in ' . $e->getFile() . ' line ' . $e->getLine() . '</p>';
}
