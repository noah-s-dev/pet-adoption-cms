<?php
/**
 * Admin Dashboard
 * Pet Adoption CMS
 */

require_once __DIR__ . '/../includes/bootstrap.php';

// Require admin authentication
requireAdminLogin();

$pet = new Pet();
$petType = new PetType();

// Get statistics
$stats = $pet->getStatistics();
$recentPets = $pet->getRecent(5);
$featuredPets = $pet->getFeatured(3);

// Get flash messages
$flashMessages = getFlashMessages();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?php echo url('assets/css/admin.css'); ?>" rel="stylesheet">
</head>
<body>
    <?php include __DIR__ . '/includes/header.php'; ?>

    <div class="container-fluid">
        <div class="row">
            <?php include __DIR__ . '/includes/sidebar.php'; ?>

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">
                        <i class="bi bi-speedometer2 me-2"></i>Dashboard
                    </h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <a href="<?php echo adminUrl('pets/add.php'); ?>" class="btn btn-sm btn-primary">
                                <i class="bi bi-plus-circle me-1"></i>Add Pet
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

                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            Total Pets
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <?php echo $stats['total'] ?? 0; ?>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-heart fs-2 text-primary"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-success shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                            Available
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <?php echo $stats['available'] ?? 0; ?>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-house-heart fs-2 text-success"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-info shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                            Adopted
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <?php echo $stats['adopted'] ?? 0; ?>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-check-circle fs-2 text-info"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-warning shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                            Featured
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <?php echo $stats['featured'] ?? 0; ?>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-star fs-2 text-warning"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Pets and Featured Pets -->
                <div class="row">
                    <div class="col-lg-8">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                <h6 class="m-0 font-weight-bold text-primary">
                                    <i class="bi bi-clock-history me-2"></i>Recent Pets
                                </h6>
                                <a href="<?php echo adminUrl('pets/'); ?>" class="btn btn-sm btn-outline-primary">View All</a>
                            </div>
                            <div class="card-body">
                                <?php if (!empty($recentPets)): ?>
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Photo</th>
                                                    <th>Name</th>
                                                    <th>Type</th>
                                                    <th>Age</th>
                                                    <th>Status</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($recentPets as $recentPet): ?>
                                                    <tr>
                                                        <td>
                                                            <img src="<?php echo getPetPhotoUrl($recentPet['photo_filename']); ?>" 
                                                                 alt="<?php echo htmlspecialchars($recentPet['name']); ?>" 
                                                                 class="rounded" width="50" height="50" style="object-fit: cover;">
                                                        </td>
                                                        <td><?php echo htmlspecialchars($recentPet['name']); ?></td>
                                                        <td><?php echo htmlspecialchars($recentPet['type_name']); ?></td>
                                                        <td><?php echo formatAge($recentPet['age_years'], $recentPet['age_months']); ?></td>
                                                        <td>
                                                            <?php if ($recentPet['is_adopted']): ?>
                                                                <span class="badge bg-success">Adopted</span>
                                                            <?php else: ?>
                                                                <span class="badge bg-primary">Available</span>
                                                            <?php endif; ?>
                                                            <?php if ($recentPet['is_featured']): ?>
                                                                <span class="badge bg-warning">Featured</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <a href="<?php echo adminUrl('pets/edit.php?id=' . $recentPet['id']); ?>" 
                                                               class="btn btn-sm btn-outline-primary">
                                                                <i class="bi bi-pencil"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php else: ?>
                                    <div class="text-center py-4">
                                        <i class="bi bi-inbox fs-1 text-muted"></i>
                                        <p class="text-muted mt-2">No pets added yet.</p>
                                        <a href="<?php echo adminUrl('pets/add.php'); ?>" class="btn btn-primary">Add First Pet</a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">
                                    <i class="bi bi-star me-2"></i>Featured Pets
                                </h6>
                            </div>
                            <div class="card-body">
                                <?php if (!empty($featuredPets)): ?>
                                    <?php foreach ($featuredPets as $featuredPet): ?>
                                        <div class="d-flex align-items-center mb-3">
                                            <img src="<?php echo getPetPhotoUrl($featuredPet['photo_filename']); ?>" 
                                                 alt="<?php echo htmlspecialchars($featuredPet['name']); ?>" 
                                                 class="rounded me-3" width="60" height="60" style="object-fit: cover;">
                                            <div>
                                                <h6 class="mb-1"><?php echo htmlspecialchars($featuredPet['name']); ?></h6>
                                                <small class="text-muted">
                                                    <?php echo htmlspecialchars($featuredPet['type_name']); ?> • 
                                                    <?php echo formatAge($featuredPet['age_years'], $featuredPet['age_months']); ?>
                                                </small>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="text-center py-3">
                                        <i class="bi bi-star text-muted fs-3"></i>
                                        <p class="text-muted mt-2 mb-0">No featured pets yet.</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Pet Types Distribution -->
                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">
                                    <i class="bi bi-pie-chart me-2"></i>Pet Types
                                </h6>
                            </div>
                            <div class="card-body">
                                <?php if (!empty($stats['by_type'])): ?>
                                    <?php foreach ($stats['by_type'] as $typeStats): ?>
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span><?php echo htmlspecialchars($typeStats['name']); ?></span>
                                            <span class="badge bg-secondary"><?php echo $typeStats['count']; ?></span>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <p class="text-muted mb-0">No data available.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

