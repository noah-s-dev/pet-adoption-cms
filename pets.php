<?php
/**
 * Pets Listing Page
 * Pet Adoption CMS
 */

require_once __DIR__ . '/includes/bootstrap.php';

$pet = new Pet();
$petType = new PetType();

// Get filters from URL
$filters = [
    'type_id' => $_GET['type'] ?? '',
    'gender' => $_GET['gender'] ?? '',
    'size' => $_GET['size'] ?? '',
    'age_range' => $_GET['age_range'] ?? '',
    'search' => $_GET['search'] ?? '',
    'is_adopted' => isset($_GET['adopted']) ? ($_GET['adopted'] === '1') : false,
    'is_featured' => isset($_GET['featured']) ? ($_GET['featured'] === '1') : null
];

// Remove empty filters
$filters = array_filter($filters, function($value) {
    return $value !== '' && $value !== null;
});

// Pagination
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 12;

// Get pets with filters
$result = $pet->getAll($filters, $page, $perPage);
$pets = $result['pets'];
$pagination = $result['pagination'];

// Get pet types for filter dropdown
$petTypes = $petType->getAll();

// Page title based on filters
$pageTitle = 'Browse Pets';
if (!empty($filters['is_featured'])) {
    $pageTitle = 'Featured Pets';
} elseif (!empty($filters['is_adopted'])) {
    $pageTitle = 'Adopted Pets';
} elseif (!empty($filters['type_id'])) {
    $selectedType = $petType->getById($filters['type_id']);
    if ($selectedType) {
        $pageTitle = $selectedType['name'] . 's for Adoption';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - <?php echo SITE_NAME; ?></title>
    <meta name="description" content="Browse available pets for adoption. Find dogs, cats, and other animals looking for loving homes.">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?php echo url('assets/css/public.css'); ?>" rel="stylesheet">
</head>
<body>
    <?php include __DIR__ . '/includes/public-header.php'; ?>

    <div class="container py-5">
        <!-- Page Header -->
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto text-center">
                <h1 class="section-title"><?php echo $pageTitle; ?></h1>
                <p class="section-subtitle">
                    <?php if (!empty($pets)): ?>
                        Showing <?php echo count($pets); ?> of <?php echo $pagination['total_records']; ?> pets
                    <?php else: ?>
                        Find your perfect companion from our available pets
                    <?php endif; ?>
                </p>
            </div>
        </div>

        <!-- Filters Section -->
        <div class="filter-section">
            <form method="GET" action="<?php echo url('pets.php'); ?>" id="pet-search-form">
                <div class="row">
                    <div class="col-lg-3 col-md-6 mb-3">
                        <label for="search" class="form-label">
                            <i class="bi bi-search me-2"></i>Search
                        </label>
                        <div class="position-relative">
                            <input type="text" class="form-control" id="search" name="search" 
                                   placeholder="Pet name, breed, description..." 
                                   value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
                            <button type="button" class="btn btn-sm btn-outline-secondary position-absolute top-50 end-0 translate-middle-y me-2 clear-search" 
                                    style="display: <?php echo !empty($_GET['search']) ? 'block' : 'none'; ?>;">
                                <i class="bi bi-x"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="col-lg-2 col-md-6 mb-3">
                        <label for="type" class="form-label">
                            <i class="bi bi-tag me-2"></i>Type
                        </label>
                        <select class="form-select auto-submit" id="type" name="type">
                            <option value="">All Types</option>
                            <?php foreach ($petTypes as $type): ?>
                                <option value="<?php echo $type['id']; ?>" 
                                        <?php echo ($filters['type_id'] ?? '') == $type['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($type['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="col-lg-2 col-md-6 mb-3">
                        <label for="gender" class="form-label">
                            <i class="bi bi-gender-ambiguous me-2"></i>Gender
                        </label>
                        <select class="form-select auto-submit" id="gender" name="gender">
                            <option value="">Any Gender</option>
                            <option value="Male" <?php echo ($filters['gender'] ?? '') === 'Male' ? 'selected' : ''; ?>>Male</option>
                            <option value="Female" <?php echo ($filters['gender'] ?? '') === 'Female' ? 'selected' : ''; ?>>Female</option>
                        </select>
                    </div>
                    
                    <div class="col-lg-2 col-md-6 mb-3">
                        <label for="size" class="form-label">
                            <i class="bi bi-arrows-fullscreen me-2"></i>Size
                        </label>
                        <select class="form-select auto-submit" id="size" name="size">
                            <option value="">Any Size</option>
                            <option value="Small" <?php echo ($filters['size'] ?? '') === 'Small' ? 'selected' : ''; ?>>Small</option>
                            <option value="Medium" <?php echo ($filters['size'] ?? '') === 'Medium' ? 'selected' : ''; ?>>Medium</option>
                            <option value="Large" <?php echo ($filters['size'] ?? '') === 'Large' ? 'selected' : ''; ?>>Large</option>
                            <option value="Extra Large" <?php echo ($filters['size'] ?? '') === 'Extra Large' ? 'selected' : ''; ?>>Extra Large</option>
                        </select>
                    </div>
                    
                    <div class="col-lg-2 col-md-6 mb-3">
                        <label for="age_range" class="form-label">
                            <i class="bi bi-calendar me-2"></i>Age
                        </label>
                        <select class="form-select auto-submit" id="age_range" name="age_range">
                            <option value="">Any Age</option>
                            <option value="young" <?php echo ($filters['age_range'] ?? '') === 'young' ? 'selected' : ''; ?>>Young (0-1.5 years)</option>
                            <option value="adult" <?php echo ($filters['age_range'] ?? '') === 'adult' ? 'selected' : ''; ?>>Adult (1.5-7 years)</option>
                            <option value="senior" <?php echo ($filters['age_range'] ?? '') === 'senior' ? 'selected' : ''; ?>>Senior (7+ years)</option>
                        </select>
                    </div>
                    
                    <div class="col-lg-1 col-md-6 mb-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Preserve other filters -->
                <?php if (isset($_GET['featured'])): ?>
                    <input type="hidden" name="featured" value="<?php echo htmlspecialchars($_GET['featured']); ?>">
                <?php endif; ?>
                <?php if (isset($_GET['adopted'])): ?>
                    <input type="hidden" name="adopted" value="<?php echo htmlspecialchars($_GET['adopted']); ?>">
                <?php endif; ?>
            </form>
            
            <!-- Active Filters -->
            <?php if (!empty($filters)): ?>
                <div class="mt-3">
                    <small class="text-muted">Active filters:</small>
                    <div class="d-flex flex-wrap gap-2 mt-2">
                        <?php foreach ($filters as $key => $value): ?>
                            <?php if ($value): ?>
                                <span class="badge bg-primary">
                                    <?php
                                    switch ($key) {
                                        case 'type_id':
                                            $type = $petType->getById($value);
                                            echo $type ? $type['name'] : 'Unknown Type';
                                            break;
                                        case 'is_featured':
                                            echo 'Featured';
                                            break;
                                        case 'is_adopted':
                                            echo 'Adopted';
                                            break;
                                        default:
                                            echo ucfirst($key) . ': ' . $value;
                                    }
                                    ?>
                                    <a href="<?php echo '?' . http_build_query(array_diff_key($_GET, [$key => ''])); ?>" 
                                       class="text-white ms-1">
                                        <i class="bi bi-x"></i>
                                    </a>
                                </span>
                            <?php endif; ?>
                        <?php endforeach; ?>
                        <a href="<?php echo url('pets.php'); ?>" class="badge bg-secondary text-decoration-none">
                            <i class="bi bi-arrow-clockwise me-1"></i>Clear All
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Results Section -->
        <?php if (!empty($pets)): ?>
            <div class="row">
                <?php foreach ($pets as $petItem): ?>
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                        <div class="pet-card">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="pet-image-wrapper">
                                    <img src="<?php echo getPetPhotoUrl($petItem['photo_filename']); ?>" 
                                         alt="<?php echo htmlspecialchars($petItem['name']); ?>" 
                                         class="card-img-top pet-image">
                                    <div class="pet-badges">
                                        <?php if ($petItem['is_featured']): ?>
                                            <span class="badge bg-warning">
                                                <i class="bi bi-star-fill me-1"></i>Featured
                                            </span>
                                        <?php endif; ?>
                                        <?php if ($petItem['is_adopted']): ?>
                                            <span class="badge bg-success">
                                                <i class="bi bi-check-circle-fill me-1"></i>Adopted
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo htmlspecialchars($petItem['name']); ?></h5>
                                    <div class="pet-details mb-3">
                                        <span class="pet-detail">
                                            <i class="bi bi-tag me-1"></i>
                                            <?php echo htmlspecialchars($petItem['type_name']); ?>
                                        </span>
                                        <?php if (!empty($petItem['breed'])): ?>
                                            <span class="pet-detail">
                                                <i class="bi bi-award me-1"></i>
                                                <?php echo htmlspecialchars($petItem['breed']); ?>
                                            </span>
                                        <?php endif; ?>
                                        <span class="pet-detail">
                                            <i class="bi bi-calendar me-1"></i>
                                            <?php echo formatAge($petItem['age_years'], $petItem['age_months']); ?>
                                        </span>
                                        <span class="pet-detail">
                                            <i class="bi bi-gender-ambiguous me-1"></i>
                                            <?php echo htmlspecialchars($petItem['gender']); ?>
                                        </span>
                                        <?php if (!empty($petItem['size'])): ?>
                                            <span class="pet-detail">
                                                <i class="bi bi-arrows-fullscreen me-1"></i>
                                                <?php echo htmlspecialchars($petItem['size']); ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <p class="card-text">
                                        <?php echo truncateText(htmlspecialchars($petItem['description']), 100); ?>
                                    </p>
                                    <?php if ($petItem['adoption_fee'] > 0): ?>
                                        <div class="adoption-fee mb-2">
                                            <small class="text-muted">Adoption Fee: </small>
                                            <strong class="text-primary">$<?php echo number_format($petItem['adoption_fee'], 2); ?></strong>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="card-footer bg-transparent border-0 pt-0">
                                    <a href="<?php echo url('pet.php?id=' . $petItem['id']); ?>" 
                                       class="btn btn-primary w-100">
                                        <i class="bi bi-heart me-2"></i>Learn More
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if ($pagination['total_pages'] > 1): ?>
                <nav aria-label="Pet listings pagination" class="mt-5">
                    <ul class="pagination">
                        <?php if ($pagination['current_page'] > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $pagination['current_page'] - 1])); ?>">
                                    <i class="bi bi-chevron-left"></i> Previous
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php
                        $start = max(1, $pagination['current_page'] - 2);
                        $end = min($pagination['total_pages'], $pagination['current_page'] + 2);
                        
                        if ($start > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => 1])); ?>">1</a>
                            </li>
                            <?php if ($start > 2): ?>
                                <li class="page-item disabled"><span class="page-link">...</span></li>
                            <?php endif; ?>
                        <?php endif; ?>

                        <?php for ($i = $start; $i <= $end; $i++): ?>
                            <li class="page-item <?php echo $i === $pagination['current_page'] ? 'active' : ''; ?>">
                                <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>">
                                    <?php echo $i; ?>
                                </a>
                            </li>
                        <?php endfor; ?>

                        <?php if ($end < $pagination['total_pages']): ?>
                            <?php if ($end < $pagination['total_pages'] - 1): ?>
                                <li class="page-item disabled"><span class="page-link">...</span></li>
                            <?php endif; ?>
                            <li class="page-item">
                                <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $pagination['total_pages']])); ?>">
                                    <?php echo $pagination['total_pages']; ?>
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php if ($pagination['current_page'] < $pagination['total_pages']): ?>
                            <li class="page-item">
                                <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $pagination['current_page'] + 1])); ?>">
                                    Next <i class="bi bi-chevron-right"></i>
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            <?php endif; ?>

        <?php else: ?>
            <!-- No Results -->
            <div class="text-center py-5">
                <i class="bi bi-search fs-1 text-muted mb-3"></i>
                <h3 class="text-muted">No pets found</h3>
                <p class="text-muted mb-4">
                    <?php if (!empty($filters)): ?>
                        Try adjusting your search criteria or <a href="<?php echo url('pets.php'); ?>">browse all pets</a>.
                    <?php else: ?>
                        There are currently no pets available for adoption.
                    <?php endif; ?>
                </p>
                <?php if (!empty($filters)): ?>
                    <a href="<?php echo url('pets.php'); ?>" class="btn btn-primary">
                        <i class="bi bi-arrow-clockwise me-2"></i>Clear Filters
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <?php include __DIR__ . '/includes/public-footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo url('assets/js/public.js'); ?>"></script>
</body>
</html>

