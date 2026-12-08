<?php
require_once __DIR__ . '/../../src/includes/config.php';
require_once __DIR__ . '/../../src/includes/functions.php';

// Logout admin
logoutAdmin();

// Redirect to home page
redirect('../index.php');
?>

