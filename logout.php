<?php
require_once __DIR__ . '/includes/config.php';

$user = new User();
$user->logout();

setFlash('success', 'You have been logged out successfully.');
redirect('/login.php');
