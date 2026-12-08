<?php
require_once __DIR__ . '/../../src/includes/config.php';
require_once __DIR__ . '/../../src/includes/functions.php';

// Logout developer
logoutDeveloper();

// Redirect to home page
redirect('../index.php');

$pageTitle = 'Logout - ' . SITE_NAME;
$navbarType = 'developer';
include __DIR__ . '/../../src/partials/header.php';
?>

