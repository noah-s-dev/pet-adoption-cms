<?php
/**
 * Database Configuration
 * Pet Adoption CMS
 */

// Database configuration constants
define('DB_HOST', 'localhost');
define('DB_NAME', 'pet_adoption_cms');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Application configuration
define('SITE_NAME', 'Pet Adoption CMS');
define('SITE_URL', 'http://localhost/pet-adoption-cms');
define('UPLOAD_PATH', __DIR__ . '/../assets/uploads/');
define('UPLOAD_URL', '/pet-adoption-cms/assets/uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif']);

// Session configuration
define('SESSION_LIFETIME', 3600); // 1 hour
define('ADMIN_SESSION_NAME', 'pet_admin_session');

// Security settings
define('HASH_ALGO', PASSWORD_DEFAULT);
define('CSRF_TOKEN_LENGTH', 32);

// Error reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set('UTC');
?>

