<?php
/**
 * Admin Pets Listing
 * Pet Adoption CMS
 */

require_once __DIR__ . '/../../includes/bootstrap.php';

// Require admin authentication
requireAdminLogin();

$pet = new Pet();
$petType = new PetType();

// Get filters from URL
$filters = [
    'type_id' => $_GET['type'] ?? '',
    'search' => $_GET['search'] ?? '',
    'is_adopted' => isset($_GET['filter']) && $_GET['filter'] === 'adopted' ? true : null,
    'is_featured' => isset($_GET['filter']) && $_GET['filter'] === 'featured' ? true : null
];

// Remove empty filters
$filters = array_filter($filters, function($value) {
    return $value !== '' && $value !== null;
});

// Pagination
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 20;

// Get pets with filters
$result = $pet->getAll($filters, $page, $perPage);
$pets = $result['pets'];
$pagination = $result['pagination'];

// Get pet types for filter dropdown
$petTypes = $petType->getAll();

// Get flash messages
$flashMessages = getFlashMessages();

// Handle bulk actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bulk_action'])) {
    $selectedPets = $_POST['selected_pets'] ?? [];
    $action = $_POST['bulk_action'];
    
    if (!empty($selectedPets) && verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $successCount = 0;
        
        foreach ($selectedPets as $petId) {
            try {
                switch ($action) {
                    case 'mark_adopted':
                        if ($pet->markAsAdopted($petId)) {
                            $successCount++;
                        }
                        break;
                    case 'mark_available':
                        if ($pet->markAsAvailable($petId)) {
                            $successCount++;
                        }
                        break;
                    case 'delete':
                        if ($pet->delete($petId)) {
                            $successCount++;
                        }
                        break;
                }
            } catch (Exception $e) {
                // Log error but continue with other pets
                error_log("Bulk action error for pet $petId: " . $e->getMessage());
            }
        }
        
        if ($successCount > 0) {
            setFlashMessage('success', "Successfully processed $successCount pet(s).");
        } else {
            setFlashMessage('error', 'No pets were processed.');
        }
        
        header('Location: ' . adminUrl('pets/'));
        exit;
    }
}

// Generate CSRF token
$csrfToken = generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Pets - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?php echo url('assets/css/admin.css'); ?>" rel="stylesheet">
</head>
<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>

    <div class="container-fluid">
        <div class="row">
            <?php include __DIR__ . '/../includes/sidebar.php'; ?>

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">
                        <i class="bi bi-heart me-2"></i>Manage Pets
                    </h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <a href="<?php echo adminUrl('pets/add.php'); ?>" class="btn btn-sm btn-primary">
                                <i class="bi bi-plus-circle me-1"></i>Add Pet
                            </a>
                            <a href="<?php echo adminUrl('pets/import.php'); ?>" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-upload me-1"></i>Import
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Flash Messages -->
                <?php foreach ($flashMessages as $message): ?>
                    <div class="alert alert-<?php echo $message['type']; ?> alert-dismissible fade show" role="alert">
                        <?php echo htmlspecialchars($message['message']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endforeach; ?>

                <!-- Filters -->
                <div class="card mb-4">
                    <div class="card-body">
                        <form method="GET" action="<?php echo adminUrl('pets/'); ?>" class="row g-3">
                            <div class="col-md-4">
                                <label for="search" class="form-label">Search</label>
                                <input type="text" class="form-control" id="search" name="search" 
                                       placeholder="Pet name, breed, description..." 
                                       value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
                            </div>
                            <div class="col-md-3">
                                <label for="type" class="form-label">Type</label>
                                <select class="form-select" id="type" name="type">
                                    <option value="">All Types</option>
                                    <?php foreach ($petTypes as $type): ?>
                                        <option value="<?php echo $type['id']; ?>" 
                                                <?php echo ($filters['type_id'] ?? '') == $type['id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($type['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="filter" class="form-label">Status</label>
                                <select class="form-select" id="filter" name="filter">
                                    <option value="">All Pets</option>
                                    <option value="featured" <?php echo ($_GET['filter'] ?? '') === 'featured' ? 'selected' : ''; ?>>Featured</option>
                                    <option value="adopted" <?php echo ($_GET['filter'] ?? '') === 'adopted' ? 'selected' : ''; ?>>Adopted</option>
                                </select>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-search"></i> Search
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Bulk Actions -->
                <form method="POST" action="<?php echo adminUrl('pets/'); ?>" id="bulk-form">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                    
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <span>
                                <strong><?php echo $pagination['total_records']; ?></strong> pets found
                            </span>
                            <div class="d-flex gap-2">
                                <select name="bulk_action" class="form-select form-select-sm" style="width: auto;">
                                    <option value="">Bulk Actions</option>
                                    <option value="mark_adopted">Mark as Adopted</option>
                                    <option value="mark_available">Mark as Available</option>
                                    <option value="delete">Delete</option>
                                </select>
                                <button type="submit" class="btn btn-sm btn-outline-primary" onclick="return confirmBulkAction()">
                                    Apply
                                </button>
                            </div>
                        </div>
                        
                        <?php if (!empty($pets)): ?>
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th width="40">
                                                <input type="checkbox" id="select-all" class="form-check-input">
                                            </th>
                                            <th width="80">Photo</th>
                                            <th>Name</th>
                                            <th>Type</th>
                                            <th>Breed</th>
                                            <th>Age</th>
                                            <th>Gender</th>
                                            <th>Status</th>
                                            <th>Created</th>
                                            <th width="120">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($pets as $petItem): ?>
                                            <tr>
                                                <td>
                                                    <input type="checkbox" name="selected_pets[]" 
                                                           value="<?php echo $petItem['id']; ?>" 
                                                           class="form-check-input pet-checkbox">
                                                </td>
                                                <td>
                                                    <img src="<?php echo getPetPhotoUrl($petItem['photo_filename']); ?>" 
                                                         alt="<?php echo htmlspecialchars($petItem['name']); ?>" 
                                                         class="rounded" width="60" height="60" style="object-fit: cover;">
                                                </td>
                                                <td>
                                                    <strong><?php echo htmlspecialchars($petItem['name']); ?></strong>
                                                    <?php if ($petItem['is_featured']): ?>
                                                        <i class="bi bi-star-fill text-warning ms-1" title="Featured"></i>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?php echo htmlspecialchars($petItem['type_name']); ?></td>
                                                <td><?php echo htmlspecialchars($petItem['breed'] ?: '-'); ?></td>
                                                <td><?php echo formatAge($petItem['age_years'], $petItem['age_months']); ?></td>
                                                <td><?php echo htmlspecialchars($petItem['gender']); ?></td>
                                                <td>
                                                    <?php if ($petItem['is_adopted']): ?>
                                                        <span class="badge bg-success">Adopted</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-primary">Available</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <small class="text-muted">
                                                        <?php echo date('M j, Y', strtotime($petItem['created_at'])); ?>
                                                    </small>
                                                </td>
                                                <td>
                                                    <div class="btn-group btn-group-sm">
                                                        <a href="<?php echo url('pet.php?id=' . $petItem['id']); ?>" 
                                                           class="btn btn-outline-info" target="_blank" title="View">
                                                            <i class="bi bi-eye"></i>
                                                        </a>
                                                        <a href="<?php echo adminUrl('pets/edit.php?id=' . $petItem['id']); ?>" 
                                                           class="btn btn-outline-primary" title="Edit">
                                                            <i class="bi bi-pencil"></i>
                                                        </a>
                                                        <button type="button" class="btn btn-outline-danger" 
                                                                onclick="deletePet(<?php echo $petItem['id']; ?>, '<?php echo htmlspecialchars($petItem['name']); ?>')" 
                                                                title="Delete">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="card-body text-center py-5">
                                <i class="bi bi-inbox fs-1 text-muted"></i>
                                <h5 class="mt-3 text-muted">No pets found</h5>
                                <p class="text-muted">
                                    <?php if (!empty($filters)): ?>
                                                                Try adjusting your search criteria or <a href="<?php echo adminUrl('pets/'); ?>">view all pets</a>.
                    <?php else: ?>
                        <a href="<?php echo adminUrl('pets/add.php'); ?>">Add your first pet</a> to get started.
                                    <?php endif; ?>
                                </p>
                            </div>
                        <?php endif; ?>
                    </div>
                </form>

                <!-- Pagination -->
                <?php if ($pagination['total_pages'] > 1): ?>
                    <nav aria-label="Pets pagination" class="mt-4">
                        <ul class="pagination justify-content-center">
                            <?php if ($pagination['current_page'] > 1): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $pagination['current_page'] - 1])); ?>">
                                        Previous
                                    </a>
                                </li>
                            <?php endif; ?>

                            <?php
                            $start = max(1, $pagination['current_page'] - 2);
                            $end = min($pagination['total_pages'], $pagination['current_page'] + 2);
                            
                            for ($i = $start; $i <= $end; $i++): ?>
                                <li class="page-item <?php echo $i === $pagination['current_page'] ? 'active' : ''; ?>">
                                    <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>">
                                        <?php echo $i; ?>
                                    </a>
                                </li>
                            <?php endfor; ?>

                            <?php if ($pagination['current_page'] < $pagination['total_pages']): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $pagination['current_page'] + 1])); ?>">
                                        Next
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </nav>
                <?php endif; ?>
            </main>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete <strong id="pet-name"></strong>?</p>
                    <p class="text-muted">This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                        <input type="hidden" name="pet_id" id="delete-pet-id">
                        <button type="submit" name="delete_pet" class="btn btn-danger">Delete Pet</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Select all checkbox functionality
        document.getElementById('select-all').addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.pet-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
        });

        // Delete pet function
        function deletePet(petId, petName) {
            document.getElementById('pet-name').textContent = petName;
            document.getElementById('delete-pet-id').value = petId;
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        }

        // Bulk action confirmation
        function confirmBulkAction() {
            const selectedPets = document.querySelectorAll('.pet-checkbox:checked');
            const action = document.querySelector('select[name="bulk_action"]').value;
            
            if (selectedPets.length === 0) {
                alert('Please select at least one pet.');
                return false;
            }
            
            if (!action) {
                alert('Please select an action.');
                return false;
            }
            
            const actionText = {
                'mark_adopted': 'mark as adopted',
                'mark_available': 'mark as available',
                'delete': 'delete'
            };
            
            return confirm(`Are you sure you want to ${actionText[action]} ${selectedPets.length} pet(s)?`);
        }

        // Handle individual pet deletion
        <?php if (isset($_POST['delete_pet']) && isset($_POST['pet_id'])): ?>
            <?php
            $petId = (int)$_POST['pet_id'];
            if (verifyCSRFToken($_POST['csrf_token'] ?? '')) {
                try {
                    $pet->delete($petId);
                    setFlashMessage('success', 'Pet deleted successfully.');
                } catch (Exception $e) {
                    setFlashMessage('error', 'Error deleting pet: ' . $e->getMessage());
                }
                header('Location: ' . adminUrl('pets/'));
                exit;
            }
            ?>
        <?php endif; ?>
    </script>
</body>
</html>

