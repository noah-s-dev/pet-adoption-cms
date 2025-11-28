<?php
/**
 * Utility Functions
 * Pet Adoption CMS
 */

/**
 * Sanitize input data
 */
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate email address
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Generate CSRF token
 */
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(CSRF_TOKEN_LENGTH));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 */
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Check if user is logged in as admin
 */
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']) && isset($_SESSION['admin_username']);
}

/**
 * Redirect to login if not authenticated
 */
function requireAdminLogin() {
    if (!isAdminLoggedIn()) {
        header('Location: ' . adminUrl('login.php'));
        exit;
    }
}

/**
 * Hash password
 */
function hashPassword($password) {
    return password_hash($password, HASH_ALGO);
}

/**
 * Verify password
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Upload file with validation
 */
function uploadFile($file, $targetDir = null) {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('File upload error');
    }

    // Validate file size
    if ($file['size'] > MAX_FILE_SIZE) {
        throw new Exception('File size exceeds maximum allowed size');
    }

    // Validate file extension
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, ALLOWED_EXTENSIONS)) {
        throw new Exception('File type not allowed');
    }

    // Generate unique filename
    $filename = uniqid() . '_' . time() . '.' . $extension;
    $targetPath = ($targetDir ?: UPLOAD_PATH) . $filename;

    // Create upload directory if it doesn't exist
    $uploadDir = dirname($targetPath);
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    // Move uploaded file
    if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
        throw new Exception('Failed to move uploaded file');
    }

    return $filename;
}

/**
 * Delete uploaded file
 */
function deleteFile($filename, $directory = null) {
    if (empty($filename)) {
        return false;
    }

    $filePath = ($directory ?: UPLOAD_PATH) . $filename;
    if (file_exists($filePath)) {
        return unlink($filePath);
    }
    return false;
}

/**
 * Format age display
 */
function formatAge($years, $months) {
    $age = [];
    if ($years > 0) {
        $age[] = $years . ' year' . ($years > 1 ? 's' : '');
    }
    if ($months > 0) {
        $age[] = $months . ' month' . ($months > 1 ? 's' : '');
    }
    return !empty($age) ? implode(', ', $age) : 'Unknown';
}

/**
 * Truncate text
 */
function truncateText($text, $length = 150) {
    if (strlen($text) <= $length) {
        return $text;
    }
    return substr($text, 0, $length) . '...';
}

/**
 * Generate URL with base path
 */
function url($path = '') {
    $path = ltrim($path, '/');
    return '/pet-adoption-cms/' . $path;
}

/**
 * Generate admin URL
 */
function adminUrl($path = '') {
    $path = ltrim($path, '/');
    return '/pet-adoption-cms/admin/' . $path;
}

/**
 * Get pet photo URL
 */
function getPetPhotoUrl($filename) {
    if (empty($filename)) {
        return url('assets/images/no-photo.jpg');
    }
    return UPLOAD_URL . $filename;
}

/**
 * Flash message system
 */
function setFlashMessage($type, $message) {
    $_SESSION['flash_messages'][] = [
        'type' => $type,
        'message' => $message
    ];
}

function getFlashMessages() {
    $messages = $_SESSION['flash_messages'] ?? [];
    unset($_SESSION['flash_messages']);
    return $messages;
}

/**
 * Pagination helper
 */
function getPagination($currentPage, $totalPages, $baseUrl) {
    $pagination = [];
    $range = 2; // Number of pages to show on each side of current page

    // Previous page
    if ($currentPage > 1) {
        $pagination['prev'] = $currentPage - 1;
    }

    // Page numbers
    $start = max(1, $currentPage - $range);
    $end = min($totalPages, $currentPage + $range);

    for ($i = $start; $i <= $end; $i++) {
        $pagination['pages'][] = $i;
    }

    // Next page
    if ($currentPage < $totalPages) {
        $pagination['next'] = $currentPage + 1;
    }

    $pagination['current'] = $currentPage;
    $pagination['total'] = $totalPages;
    $pagination['base_url'] = $baseUrl;

    return $pagination;
}
?>

