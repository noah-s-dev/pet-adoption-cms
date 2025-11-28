<?php
/**
 * Individual Pet Detail Page
 * Pet Adoption CMS
 */

require_once __DIR__ . '/includes/bootstrap.php';

$pet = new Pet();
$petType = new PetType();

// Get pet ID from URL
$petId = (int)($_GET['id'] ?? 0);

if (!$petId) {
    header('Location: ' . url('pets.php'));
    exit;
}

// Get pet details
$petDetails = $pet->getById($petId);

if (!$petDetails) {
    header('Location: ' . url('pets.php'));
    exit;
}

// Get related pets (same type, excluding current pet)
$relatedPets = $pet->getAll(['type_id' => $petDetails['type_id']], 1, 4);
$relatedPets = array_filter($relatedPets['pets'], function($p) use ($petId) {
    return $p['id'] != $petId;
});
$relatedPets = array_slice($relatedPets, 0, 3);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($petDetails['name']); ?> - <?php echo SITE_NAME; ?></title>
    <meta name="description" content="Meet <?php echo htmlspecialchars($petDetails['name']); ?>, a <?php echo htmlspecialchars($petDetails['type_name']); ?> looking for a loving home. Learn more about this adorable pet available for adoption.">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?php echo url('assets/css/public.css'); ?>" rel="stylesheet">
</head>
<body>
    <?php include __DIR__ . '/includes/public-header.php'; ?>

    <div class="container py-5">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo url(); ?>">Home</a></li>
                <li class="breadcrumb-item"><a href="<?php echo url('pets.php'); ?>">Browse Pets</a></li>
                <li class="breadcrumb-item"><a href="<?php echo url('pets.php?type=' . $petDetails['type_id']); ?>"><?php echo htmlspecialchars($petDetails['type_name']); ?>s</a></li>
                <li class="breadcrumb-item active"><?php echo htmlspecialchars($petDetails['name']); ?></li>
            </ol>
        </nav>

        <div class="row">
            <!-- Pet Image -->
            <div class="col-lg-6 mb-4">
                <div class="position-relative">
                    <img src="<?php echo getPetPhotoUrl($petDetails['photo_filename']); ?>" 
                         alt="<?php echo htmlspecialchars($petDetails['name']); ?>" 
                         class="pet-detail-image">
                    
                    <!-- Status Badges -->
                    <div class="position-absolute top-0 end-0 m-3">
                        <?php if ($petDetails['is_featured']): ?>
                            <span class="badge bg-warning fs-6 me-2">
                                <i class="bi bi-star-fill me-1"></i>Featured
                            </span>
                        <?php endif; ?>
                        <?php if ($petDetails['is_adopted']): ?>
                            <span class="badge bg-success fs-6">
                                <i class="bi bi-check-circle-fill me-1"></i>Adopted
                            </span>
                        <?php else: ?>
                            <span class="badge bg-primary fs-6">
                                <i class="bi bi-heart-fill me-1"></i>Available
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Pet Information -->
            <div class="col-lg-6">
                <div class="pet-info-card">
                    <h1 class="display-4 mb-3"><?php echo htmlspecialchars($petDetails['name']); ?></h1>
                    
                    <!-- Quick Info -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="pet-info-item">
                                <i class="bi bi-tag"></i>
                                <div>
                                    <strong>Type:</strong><br>
                                    <span class="text-muted"><?php echo htmlspecialchars($petDetails['type_name']); ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="pet-info-item">
                                <i class="bi bi-calendar"></i>
                                <div>
                                    <strong>Age:</strong><br>
                                    <span class="text-muted"><?php echo formatAge($petDetails['age_years'], $petDetails['age_months']); ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="pet-info-item">
                                <i class="bi bi-gender-ambiguous"></i>
                                <div>
                                    <strong>Gender:</strong><br>
                                    <span class="text-muted"><?php echo htmlspecialchars($petDetails['gender']); ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="pet-info-item">
                                <i class="bi bi-arrows-fullscreen"></i>
                                <div>
                                    <strong>Size:</strong><br>
                                    <span class="text-muted"><?php echo htmlspecialchars($petDetails['size']); ?></span>
                                </div>
                            </div>
                        </div>
                        <?php if (!empty($petDetails['breed'])): ?>
                            <div class="col-md-6">
                                <div class="pet-info-item">
                                    <i class="bi bi-award"></i>
                                    <div>
                                        <strong>Breed:</strong><br>
                                        <span class="text-muted"><?php echo htmlspecialchars($petDetails['breed']); ?></span>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($petDetails['color'])): ?>
                            <div class="col-md-6">
                                <div class="pet-info-item">
                                    <i class="bi bi-palette"></i>
                                    <div>
                                        <strong>Color:</strong><br>
                                        <span class="text-muted"><?php echo htmlspecialchars($petDetails['color']); ?></span>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Adoption Fee -->
                    <?php if ($petDetails['adoption_fee'] > 0): ?>
                        <div class="alert alert-info">
                            <h5 class="alert-heading">
                                <i class="bi bi-currency-dollar me-2"></i>Adoption Fee
                            </h5>
                            <p class="mb-0 fs-4 fw-bold">$<?php echo number_format($petDetails['adoption_fee'], 2); ?></p>
                        </div>
                    <?php endif; ?>

                    <!-- Action Buttons -->
                    <div class="d-grid gap-2 d-md-flex justify-content-md-start mb-4">
                        <?php if (!$petDetails['is_adopted']): ?>
                            <a href="<?php echo url('contact.php?pet=' . $petDetails['id']); ?>" class="btn btn-primary btn-lg">
                                <i class="bi bi-heart-fill me-2"></i>Adopt <?php echo htmlspecialchars($petDetails['name']); ?>
                            </a>
                            <a href="<?php echo url('contact.php?pet=' . $petDetails['id'] . '&inquiry=1'); ?>" class="btn btn-outline-primary btn-lg">
                                <i class="bi bi-chat-dots me-2"></i>Ask Questions
                            </a>
                        <?php else: ?>
                            <div class="alert alert-success">
                                <h5 class="alert-heading">
                                    <i class="bi bi-check-circle-fill me-2"></i>Adopted!
                                </h5>
                                <p class="mb-0"><?php echo htmlspecialchars($petDetails['name']); ?> has found a loving home!</p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Share Buttons -->
                    <div class="border-top pt-3">
                        <h6 class="mb-3">Share <?php echo htmlspecialchars($petDetails['name']); ?>:</h6>
                        <div class="d-flex gap-2">
                            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(SITE_URL . $_SERVER['REQUEST_URI']); ?>" 
                               target="_blank" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-facebook"></i> Facebook
                            </a>
                            <a href="https://twitter.com/intent/tweet?text=Meet <?php echo urlencode($petDetails['name']); ?>!&url=<?php echo urlencode(SITE_URL . $_SERVER['REQUEST_URI']); ?>" 
                               target="_blank" class="btn btn-outline-info btn-sm">
                                <i class="bi bi-twitter"></i> Twitter
                            </a>
                            <a href="mailto:?subject=Meet <?php echo urlencode($petDetails['name']); ?>&body=Check out this adorable pet: <?php echo urlencode(SITE_URL . $_SERVER['REQUEST_URI']); ?>" 
                               class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-envelope"></i> Email
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pet Description -->
        <?php if (!empty($petDetails['description'])): ?>
            <div class="row mt-5">
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <h3 class="card-title mb-3">
                                <i class="bi bi-heart me-2 text-primary"></i>About <?php echo htmlspecialchars($petDetails['name']); ?>
                            </h3>
                            <p class="card-text fs-5 lh-lg">
                                <?php echo nl2br(htmlspecialchars($petDetails['description'])); ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Medical Notes -->
        <?php if (!empty($petDetails['medical_notes'])): ?>
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <h3 class="card-title mb-3">
                                <i class="bi bi-heart-pulse me-2 text-success"></i>Medical Information
                            </h3>
                            <p class="card-text">
                                <?php echo nl2br(htmlspecialchars($petDetails['medical_notes'])); ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Related Pets -->
        <?php if (!empty($relatedPets)): ?>
            <div class="row mt-5">
                <div class="col-12">
                    <h3 class="mb-4">
                        <i class="bi bi-heart me-2 text-primary"></i>
                        Other <?php echo htmlspecialchars($petDetails['type_name']); ?>s Looking for Homes
                    </h3>
                    <div class="row">
                        <?php foreach ($relatedPets as $relatedPet): ?>
                            <div class="col-lg-4 col-md-6 mb-4">
                                <div class="pet-card">
                                    <div class="card h-100 border-0 shadow-sm">
                                        <div class="pet-image-wrapper">
                                            <img src="<?php echo getPetPhotoUrl($relatedPet['photo_filename']); ?>" 
                                                 alt="<?php echo htmlspecialchars($relatedPet['name']); ?>" 
                                                 class="card-img-top pet-image">
                                            <?php if ($relatedPet['is_featured']): ?>
                                                <div class="pet-badges">
                                                    <span class="badge bg-warning">
                                                        <i class="bi bi-star-fill me-1"></i>Featured
                                                    </span>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="card-body">
                                            <h5 class="card-title"><?php echo htmlspecialchars($relatedPet['name']); ?></h5>
                                            <div class="pet-details mb-3">
                                                <span class="pet-detail">
                                                    <i class="bi bi-calendar me-1"></i>
                                                    <?php echo formatAge($relatedPet['age_years'], $relatedPet['age_months']); ?>
                                                </span>
                                                <span class="pet-detail">
                                                    <i class="bi bi-gender-ambiguous me-1"></i>
                                                    <?php echo htmlspecialchars($relatedPet['gender']); ?>
                                                </span>
                                            </div>
                                            <p class="card-text">
                                                <?php echo truncateText(htmlspecialchars($relatedPet['description']), 80); ?>
                                            </p>
                                        </div>
                                        <div class="card-footer bg-transparent border-0 pt-0">
                                            <a href="<?php echo url('pet.php?id=' . $relatedPet['id']); ?>" 
                                               class="btn btn-outline-primary w-100">
                                                <i class="bi bi-heart me-2"></i>Meet <?php echo htmlspecialchars($relatedPet['name']); ?>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="text-center mt-4">
                        <a href="<?php echo url('pets.php?type=' . $petDetails['type_id']); ?>" class="btn btn-primary">
                            View All <?php echo htmlspecialchars($petDetails['type_name']); ?>s
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Call to Action -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="card bg-primary text-white border-0">
                    <div class="card-body p-5 text-center">
                        <h3 class="card-title mb-3">Ready to Give <?php echo htmlspecialchars($petDetails['name']); ?> a Home?</h3>
                        <p class="card-text fs-5 mb-4">
                            Every pet deserves a loving family. Start the adoption process today and change a life forever.
                        </p>
                        <?php if (!$petDetails['is_adopted']): ?>
                            <a href="<?php echo url('contact.php?pet=' . $petDetails['id']); ?>" class="btn btn-light btn-lg">
                                <i class="bi bi-heart-fill me-2"></i>Start Adoption Process
                            </a>
                        <?php else: ?>
                            <a href="<?php echo url('pets.php'); ?>" class="btn btn-light btn-lg">
                                <i class="bi bi-search me-2"></i>Find Another Pet
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/includes/public-footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo url('assets/js/public.js'); ?>"></script>
</body>
</html>

