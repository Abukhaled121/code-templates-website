<?php
require_once __DIR__ . '/../../src/includes/config.php';
require_once __DIR__ . '/../../src/includes/functions.php';

// Check if developer is logged in
if (!isLoggedIn('developer')) {
    redirect('../index.php');
}

// Get code ID
$code_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$code_id) {
    setFlashMessage('danger', 'Invalid code template ID');
    redirect('my-codes.php');
}

// Check if code belongs to current developer
$db->query('SELECT * FROM code WHERE id = :id AND developer_id = :developer_id');
$db->bind(':id', $code_id);
$db->bind(':developer_id', $_SESSION['developer_id']);
$code = $db->single();

if (!$code) {
    setFlashMessage('danger', 'Code template not found or you do not have permission to delete it');
    redirect('my-codes.php');
}

// Delete the code
$db->query('DELETE FROM code WHERE id = :id AND developer_id = :developer_id');
$db->bind(':id', $code_id);
$db->bind(':developer_id', $_SESSION['developer_id']);

if ($db->execute()) {
    setFlashMessage('success', 'Code template deleted successfully');
} else {
    setFlashMessage('danger', 'Failed to delete code template');
}

redirect('my-codes.php');

$pageTitle = 'Delete Code Template - ' . SITE_NAME;
$navbarType = 'developer';
include __DIR__ . '/../../src/partials/header.php';
?>

