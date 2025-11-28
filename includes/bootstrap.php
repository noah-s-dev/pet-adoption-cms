<?php
/**
 * Application Bootstrap
 * Pet Adoption CMS
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include configuration
require_once __DIR__ . '/../config/database.php';

// Include core classes and functions
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/Admin.php';
require_once __DIR__ . '/Pet.php';
require_once __DIR__ . '/PetType.php';

// Set error handling for production
if (!defined('DEBUG_MODE')) {
    define('DEBUG_MODE', false);
}

if (!DEBUG_MODE) {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Initialize database connection
try {
    $db = Database::getInstance();
} catch (Exception $e) {
    if (DEBUG_MODE) {
        die("Database connection failed: " . $e->getMessage());
    } else {
        die("System temporarily unavailable. Please try again later.");
    }
}

// Set session timeout
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_LIFETIME)) {
    session_unset();
    session_destroy();
    session_start();
}
$_SESSION['last_activity'] = time();
?>

