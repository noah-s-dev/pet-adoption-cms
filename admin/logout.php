<?php
/**
 * Admin Logout
 * Pet Adoption CMS
 */

require_once __DIR__ . '/../includes/bootstrap.php';

// Check if admin is logged in
if (isAdminLoggedIn()) {
    $admin = new Admin();
    $admin->logout();
    setFlashMessage('success', 'You have been logged out successfully.');
}

// Redirect to login page
header('Location: ' . adminUrl('login.php'));
exit;
?>
