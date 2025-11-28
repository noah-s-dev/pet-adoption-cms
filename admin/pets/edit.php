<?php
/**
 * Edit Pet Form
 * Pet Adoption CMS
 */

require_once __DIR__ . '/../../includes/bootstrap.php';

// Require admin authentication
requireAdminLogin();

$pet = new Pet();
$petType = new PetType();

$errors = [];
$success = false;

// Get pet ID from URL
$petId = (int)($_GET['id'] ?? 0);

if (!$petId) {
    header('Location: ' . adminUrl('pets/'));
    exit;
}

// Get pet details
$petDetails = $pet->getById($petId);

if (!$petDetails) {
    setFlashMessage('error', 'Pet not found.');
    header('Location: ' . adminUrl('pets/'));
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid security token. Please try again.';
    } else {
        // Validate required fields
        $name = sanitize($_POST['name'] ?? '');
        $type_id = (int)($_POST['type_id'] ?? 0);
        $age_years = (int)($_POST['age_years'] ?? 0);
        $age_months = (int)($_POST['age_months'] ?? 0);
        $gender = sanitize($_POST['gender'] ?? '');
        $size = sanitize($_POST['size'] ?? '');
        
        if (empty($name)) {
            $errors[] = 'Pet name is required.';
        }
        
        if ($type_id <= 0) {
            $errors[] = 'Please select a pet type.';
        }
        
        if ($age_years < 0 || $age_months < 0 || $age_months > 11) {
            $errors[] = 'Please enter a valid age.';
        }
        
        if (empty($gender)) {
            $errors[] = 'Please select a gender.';
        }
        
        if (empty($size)) {
            $errors[] = 'Please select a size.';
        }
        
        // Handle photo upload
        $photoFilename = $petDetails['photo_filename']; // Keep existing photo by default
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            try {
                $newPhotoFilename = uploadFile($_FILES['photo']);
                // Delete old photo if upload successful
                if ($petDetails['photo_filename']) {
                    deleteFile($petDetails['photo_filename']);
                }
                $photoFilename = $newPhotoFilename;
            } catch (Exception $e) {
                $errors[] = 'Photo upload error: ' . $e->getMessage();
            }
        }
        
        // Handle photo removal
        if (isset($_POST['remove_photo']) && $petDetails['photo_filename']) {
            deleteFile($petDetails['photo_filename']);
            $photoFilename = null;
        }
        
        // If no errors, update the pet
        if (empty($errors)) {
            try {
                $petData = [
                    'name' => $name,
                    'type_id' => $type_id,
                    'breed' => sanitize($_POST['breed'] ?? ''),
                    'age_years' => $age_years,
                    'age_months' => $age_months,
                    'gender' => $gender,
                    'size' => $size,
                    'color' => sanitize($_POST['color'] ?? ''),
                    'description' => sanitize($_POST['description'] ?? ''),
                    'medical_notes' => sanitize($_POST['medical_notes'] ?? ''),
                    'adoption_fee' => (float)($_POST['adoption_fee'] ?? 0),
                    'is_featured' => isset($_POST['is_featured'])
                ];
                
                // Only update photo if it changed
                if ($photoFilename !== $petDetails['photo_filename']) {
                    $petData['photo_filename'] = $photoFilename;
                }
                
                $pet->update($petId, $petData);
                
                // Handle adoption status change
                if (isset($_POST['is_adopted'])) {
                    if ($_POST['is_adopted'] === '1' && !$petDetails['is_adopted']) {
                        $pet->markAsAdopted($petId);
                    } elseif ($_POST['is_adopted'] === '0' && $petDetails['is_adopted']) {
                        $pet->markAsAvailable($petId);
                    }
                }
                
                setFlashMessage('success', "Pet '{$name}' has been updated successfully!");
                header('Location: ' . adminUrl('pets/edit.php?id=' . $petId));
                exit;
            } catch (Exception $e) {
                $errors[] = 'Error updating pet: ' . $e->getMessage();
            }
        }
    }
} else {
    // Pre-populate form with existing data
    $_POST = [
        'name' => $petDetails['name'],
        'type_id' => $petDetails['type_id'],
        'breed' => $petDetails['breed'],
        'age_years' => $petDetails['age_years'],
        'age_months' => $petDetails['age_months'],
        'gender' => $petDetails['gender'],
        'size' => $petDetails['size'],
        'color' => $petDetails['color'],
        'description' => $petDetails['description'],
        'medical_notes' => $petDetails['medical_notes'],
        'adoption_fee' => $petDetails['adoption_fee'],
        'is_featured' => $petDetails['is_featured'] ? 'on' : '',
        'is_adopted' => $petDetails['is_adopted'] ? '1' : '0'
    ];
}

// Get pet types for dropdown
$petTypes = $petType->getAll();

// Get flash messages
$flashMessages = getFlashMessages();

// Generate CSRF token
$csrfToken = generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit <?php echo htmlspecialchars($petDetails['name']); ?> - <?php echo SITE_NAME; ?></title>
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
                        <i class="bi bi-pencil me-2"></i>Edit <?php echo htmlspecialchars($petDetails['name']); ?>
                    </h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <a href="<?php echo url('pet.php?id=' . $petId); ?>" target="_blank" class="btn btn-sm btn-outline-info">
                                <i class="bi bi-eye me-1"></i>View Pet
                            </a>
                            <a href="<?php echo adminUrl('pets/'); ?>" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-arrow-left me-1"></i>Back to Pets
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

                <!-- Error Messages -->
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <h6 class="alert-heading">Please correct the following errors:</h6>
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo htmlspecialchars($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                    <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                    
                    <div class="row">
                        <!-- Basic Information -->
                        <div class="col-lg-8">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        <i class="bi bi-info-circle me-2"></i>Basic Information
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="name" class="form-label">Pet Name *</label>
                                            <input type="text" class="form-control" id="name" name="name" 
                                                   value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
                                            <div class="invalid-feedback">Please provide a pet name.</div>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="type_id" class="form-label">Pet Type *</label>
                                            <select class="form-select" id="type_id" name="type_id" required>
                                                <option value="">Select Type</option>
                                                <?php foreach ($petTypes as $type): ?>
                                                    <option value="<?php echo $type['id']; ?>" 
                                                            <?php echo ($_POST['type_id'] ?? '') == $type['id'] ? 'selected' : ''; ?>>
                                                        <?php echo htmlspecialchars($type['name']); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <div class="invalid-feedback">Please select a pet type.</div>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="breed" class="form-label">Breed</label>
                                            <input type="text" class="form-control" id="breed" name="breed" 
                                                   value="<?php echo htmlspecialchars($_POST['breed'] ?? ''); ?>" 
                                                   placeholder="e.g., Golden Retriever, Persian">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="color" class="form-label">Color</label>
                                            <input type="text" class="form-control" id="color" name="color" 
                                                   value="<?php echo htmlspecialchars($_POST['color'] ?? ''); ?>" 
                                                   placeholder="e.g., Brown, Black and White">
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-3 mb-3">
                                            <label for="age_years" class="form-label">Age (Years)</label>
                                            <input type="number" class="form-control" id="age_years" name="age_years" 
                                                   min="0" max="30" value="<?php echo htmlspecialchars($_POST['age_years'] ?? '0'); ?>">
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <label for="age_months" class="form-label">Age (Months)</label>
                                            <input type="number" class="form-control" id="age_months" name="age_months" 
                                                   min="0" max="11" value="<?php echo htmlspecialchars($_POST['age_months'] ?? '0'); ?>">
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <label for="gender" class="form-label">Gender *</label>
                                            <select class="form-select" id="gender" name="gender" required>
                                                <option value="">Select Gender</option>
                                                <option value="Male" <?php echo ($_POST['gender'] ?? '') === 'Male' ? 'selected' : ''; ?>>Male</option>
                                                <option value="Female" <?php echo ($_POST['gender'] ?? '') === 'Female' ? 'selected' : ''; ?>>Female</option>
                                                <option value="Unknown" <?php echo ($_POST['gender'] ?? '') === 'Unknown' ? 'selected' : ''; ?>>Unknown</option>
                                            </select>
                                            <div class="invalid-feedback">Please select a gender.</div>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <label for="size" class="form-label">Size *</label>
                                            <select class="form-select" id="size" name="size" required>
                                                <option value="">Select Size</option>
                                                <option value="Small" <?php echo ($_POST['size'] ?? '') === 'Small' ? 'selected' : ''; ?>>Small</option>
                                                <option value="Medium" <?php echo ($_POST['size'] ?? '') === 'Medium' ? 'selected' : ''; ?>>Medium</option>
                                                <option value="Large" <?php echo ($_POST['size'] ?? '') === 'Large' ? 'selected' : ''; ?>>Large</option>
                                                <option value="Extra Large" <?php echo ($_POST['size'] ?? '') === 'Extra Large' ? 'selected' : ''; ?>>Extra Large</option>
                                            </select>
                                            <div class="invalid-feedback">Please select a size.</div>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea class="form-control" id="description" name="description" rows="4" 
                                                  placeholder="Tell us about this pet's personality, behavior, and what makes them special..."><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="medical_notes" class="form-label">Medical Notes</label>
                                        <textarea class="form-control" id="medical_notes" name="medical_notes" rows="3" 
                                                  placeholder="Any medical conditions, vaccinations, or special care requirements..."><?php echo htmlspecialchars($_POST['medical_notes'] ?? ''); ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Photo and Settings -->
                        <div class="col-lg-4">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        <i class="bi bi-camera me-2"></i>Photo
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <?php if ($petDetails['photo_filename']): ?>
                                        <div id="current-photo" class="text-center mb-3">
                                            <img src="<?php echo getPetPhotoUrl($petDetails['photo_filename']); ?>" 
                                                 alt="<?php echo htmlspecialchars($petDetails['name']); ?>" 
                                                 class="photo-preview mb-2">
                                            <br>
                                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeCurrentPhoto()">
                                                <i class="bi bi-trash"></i> Remove Current Photo
                                            </button>
                                            <input type="hidden" id="remove-photo-flag" name="remove_photo" value="">
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="mb-3">
                                        <label for="photo" class="form-label">
                                            <?php echo $petDetails['photo_filename'] ? 'Replace Photo' : 'Add Photo'; ?>
                                        </label>
                                        <input type="file" class="form-control" id="photo" name="photo" 
                                               accept="image/jpeg,image/jpg,image/png,image/gif">
                                        <div class="form-text">
                                            Accepted formats: JPG, PNG, GIF. Max size: 5MB.
                                        </div>
                                    </div>
                                    
                                    <div id="photo-preview" class="text-center" style="display: none;">
                                        <img id="preview-image" src="" alt="Photo preview" class="photo-preview mb-2">
                                        <br>
                                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="removePhoto()">
                                            <i class="bi bi-trash"></i> Remove
                                        </button>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        <i class="bi bi-gear me-2"></i>Settings
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label for="adoption_fee" class="form-label">Adoption Fee ($)</label>
                                        <input type="number" class="form-control" id="adoption_fee" name="adoption_fee" 
                                               min="0" step="0.01" value="<?php echo htmlspecialchars($_POST['adoption_fee'] ?? '0'); ?>">
                                    </div>
                                    
                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" 
                                               <?php echo isset($_POST['is_featured']) && $_POST['is_featured'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="is_featured">
                                            <i class="bi bi-star me-1"></i>Featured Pet
                                        </label>
                                        <div class="form-text">Featured pets appear prominently on the homepage.</div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="is_adopted" class="form-label">Adoption Status</label>
                                        <select class="form-select" id="is_adopted" name="is_adopted">
                                            <option value="0" <?php echo ($_POST['is_adopted'] ?? '0') === '0' ? 'selected' : ''; ?>>Available for Adoption</option>
                                            <option value="1" <?php echo ($_POST['is_adopted'] ?? '0') === '1' ? 'selected' : ''; ?>>Adopted</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Pet Info -->
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        <i class="bi bi-info-circle me-2"></i>Pet Info
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <small class="text-muted">
                                        <strong>Created:</strong> <?php echo date('M j, Y g:i A', strtotime($petDetails['created_at'])); ?><br>
                                        <strong>Last Updated:</strong> <?php echo date('M j, Y g:i A', strtotime($petDetails['updated_at'])); ?><br>
                                        <strong>Pet ID:</strong> #<?php echo $petDetails['id']; ?>
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Submit Buttons -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <a href="<?php echo adminUrl('pets/'); ?>" class="btn btn-secondary">
                                            <i class="bi bi-x-circle me-2"></i>Cancel
                                        </a>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-check-circle me-2"></i>Update Pet
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Photo preview functionality
        document.getElementById('photo').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('preview-image').src = e.target.result;
                    document.getElementById('photo-preview').style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        });

        function removePhoto() {
            document.getElementById('photo').value = '';
            document.getElementById('photo-preview').style.display = 'none';
        }

        function removeCurrentPhoto() {
            if (confirm('Are you sure you want to remove the current photo?')) {
                document.getElementById('current-photo').style.display = 'none';
                document.getElementById('remove-photo-flag').value = '1';
            }
        }

        // Form validation
        (function() {
            'use strict';
            window.addEventListener('load', function() {
                const forms = document.getElementsByClassName('needs-validation');
                Array.prototype.filter.call(forms, function(form) {
                    form.addEventListener('submit', function(event) {
                        if (form.checkValidity() === false) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        form.classList.add('was-validated');
                    }, false);
                });
            }, false);
        })();
    </script>
</body>
</html>

