<?php
/**
 * Public Homepage
 * Pet Adoption CMS
 */

require_once __DIR__ . '/includes/bootstrap.php';

$pet = new Pet();
$petType = new PetType();

// Get featured pets
$featuredPets = $pet->getFeatured(6);

// Get recent pets
$recentPets = $pet->getRecent(8);

// Get pet types for navigation
$petTypes = $petType->getAll();

// Get statistics for hero section
$stats = $pet->getStatistics();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Find Your Perfect Companion</title>
    <meta name="description" content="Find your perfect pet companion. Browse available dogs, cats, and other pets for adoption.">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?php echo url('assets/css/public.css'); ?>" rel="stylesheet">
</head>
<body>
    <?php include __DIR__ . '/includes/public-header.php'; ?>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-overlay"></div>
        <div class="container">
            <div class="row align-items-center min-vh-100">
                <div class="col-lg-6">
                    <div class="hero-content">
                        <h1 class="hero-title">Find Your Perfect Companion</h1>
                        <p class="hero-subtitle">
                            Give a loving home to pets in need. Browse our available animals and find your new best friend today.
                        </p>
                        <div class="hero-stats mb-4">
                            <div class="row text-center">
                                <div class="col-4">
                                    <div class="stat-number"><?php echo $stats['available'] ?? 0; ?></div>
                                    <div class="stat-label">Available</div>
                                </div>
                                <div class="col-4">
                                    <div class="stat-number"><?php echo $stats['adopted'] ?? 0; ?></div>
                                    <div class="stat-label">Adopted</div>
                                </div>
                                <div class="col-4">
                                    <div class="stat-number"><?php echo count($petTypes); ?></div>
                                    <div class="stat-label">Types</div>
                                </div>
                            </div>
                        </div>
                        <div class="hero-buttons">
                            <a href="<?php echo url('pets.php'); ?>" class="btn btn-primary btn-lg me-3">
                                <i class="bi bi-search me-2"></i>Browse Pets
                            </a>
                            <a href="#featured" class="btn btn-outline-light btn-lg">
                                <i class="bi bi-heart me-2"></i>Featured Pets
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-image">
                        <img src="<?php echo url('assets/images/hero-pets.jpg'); ?>" alt="Happy pets" class="img-fluid rounded-3 shadow-lg">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pet Types Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center mb-5">
                    <h2 class="section-title">Browse by Type</h2>
                    <p class="section-subtitle">Find the perfect pet that matches your lifestyle and preferences.</p>
                </div>
            </div>
            <div class="row">
                <?php foreach ($petTypes as $type): ?>
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                        <a href="<?php echo url('pets.php?type=' . $type['id']); ?>" class="pet-type-card">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="card-body text-center p-4">
                                    <div class="pet-type-icon mb-3">
                                        <?php
                                        $icons = [
                                            'Dog' => 'bi-heart-fill',
                                            'Cat' => 'bi-heart',
                                            'Rabbit' => 'bi-circle',
                                            'Bird' => 'bi-triangle',
                                            'Small Animal' => 'bi-square',
                                            'Reptile' => 'bi-diamond',
                                            'Fish' => 'bi-droplet',
                                            'Other' => 'bi-star'
                                        ];
                                        $icon = $icons[$type['name']] ?? 'bi-heart';
                                        ?>
                                        <i class="<?php echo $icon; ?> fs-1 text-primary"></i>
                                    </div>
                                    <h5 class="card-title"><?php echo htmlspecialchars($type['name']); ?></h5>
                                    <p class="card-text text-muted small">
                                        <?php echo htmlspecialchars($type['description']); ?>
                                    </p>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Featured Pets Section -->
    <?php if (!empty($featuredPets)): ?>
    <section id="featured" class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center mb-5">
                    <h2 class="section-title">Featured Pets</h2>
                    <p class="section-subtitle">These special pets are looking for their forever homes.</p>
                </div>
            </div>
            <div class="row">
                <?php foreach ($featuredPets as $featuredPet): ?>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="pet-card">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="pet-image-wrapper">
                                    <img src="<?php echo getPetPhotoUrl($featuredPet['photo_filename']); ?>" 
                                         alt="<?php echo htmlspecialchars($featuredPet['name']); ?>" 
                                         class="card-img-top pet-image">
                                    <div class="pet-badges">
                                        <span class="badge bg-warning">
                                            <i class="bi bi-star-fill me-1"></i>Featured
                                        </span>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo htmlspecialchars($featuredPet['name']); ?></h5>
                                    <div class="pet-details mb-3">
                                        <span class="pet-detail">
                                            <i class="bi bi-tag me-1"></i>
                                            <?php echo htmlspecialchars($featuredPet['type_name']); ?>
                                        </span>
                                        <span class="pet-detail">
                                            <i class="bi bi-calendar me-1"></i>
                                            <?php echo formatAge($featuredPet['age_years'], $featuredPet['age_months']); ?>
                                        </span>
                                        <span class="pet-detail">
                                            <i class="bi bi-gender-ambiguous me-1"></i>
                                            <?php echo htmlspecialchars($featuredPet['gender']); ?>
                                        </span>
                                    </div>
                                    <p class="card-text">
                                        <?php echo truncateText(htmlspecialchars($featuredPet['description']), 100); ?>
                                    </p>
                                </div>
                                <div class="card-footer bg-transparent border-0 pt-0">
                                    <a href="<?php echo url('pet.php?id=' . $featuredPet['id']); ?>" 
                                       class="btn btn-primary w-100">
                                        <i class="bi bi-heart me-2"></i>Learn More
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="text-center mt-4">
                <a href="<?php echo url('pets.php?featured=1'); ?>" class="btn btn-outline-primary btn-lg">
                    View All Featured Pets
                </a>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Recent Pets Section -->
    <?php if (!empty($recentPets)): ?>
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center mb-5">
                    <h2 class="section-title">Recently Added</h2>
                    <p class="section-subtitle">Meet our newest arrivals looking for loving homes.</p>
                </div>
            </div>
            <div class="row">
                <?php foreach (array_slice($recentPets, 0, 4) as $recentPet): ?>
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="pet-card">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="pet-image-wrapper">
                                    <img src="<?php echo getPetPhotoUrl($recentPet['photo_filename']); ?>" 
                                         alt="<?php echo htmlspecialchars($recentPet['name']); ?>" 
                                         class="card-img-top pet-image">
                                </div>
                                <div class="card-body">
                                    <h6 class="card-title"><?php echo htmlspecialchars($recentPet['name']); ?></h6>
                                    <div class="pet-details mb-2">
                                        <small class="text-muted">
                                            <?php echo htmlspecialchars($recentPet['type_name']); ?> • 
                                            <?php echo formatAge($recentPet['age_years'], $recentPet['age_months']); ?>
                                        </small>
                                    </div>
                                </div>
                                <div class="card-footer bg-transparent border-0 pt-0">
                                    <a href="<?php echo url('pet.php?id=' . $recentPet['id']); ?>" 
                                       class="btn btn-sm btn-outline-primary w-100">
                                        View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="text-center mt-4">
                <a href="<?php echo url('pets.php'); ?>" class="btn btn-outline-primary btn-lg">
                    View All Pets
                </a>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Call to Action Section -->
    <section class="py-5 bg-primary text-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h3 class="mb-2">Ready to Make a Difference?</h3>
                    <p class="mb-0">Every pet deserves a loving home. Start your adoption journey today and give a pet the life they deserve.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="<?php echo url('pets.php'); ?>" class="btn btn-light btn-lg">
                        <i class="bi bi-search me-2"></i>Find Your Pet
                    </a>
                </div>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/includes/public-footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo url('assets/js/public.js'); ?>"></script>
</body>
</html>

