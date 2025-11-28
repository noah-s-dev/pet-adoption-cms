<?php
/**
 * Public Header Component
 * Pet Adoption CMS
 */

$petType = new PetType();
$petTypes = $petType->getAll();
?>
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
    <div class="container">
        <a class="navbar-brand" href="<?php echo url(); ?>">
            <i class="bi bi-heart-fill text-primary me-2"></i>
            <strong><?php echo SITE_NAME; ?></strong>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo url(); ?>">Home</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="petsDropdown" role="button" data-bs-toggle="dropdown">
                        Browse Pets
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?php echo url('pets.php'); ?>">All Pets</a></li>
                        <li><a class="dropdown-item" href="<?php echo url('pets.php?featured=1'); ?>">Featured Pets</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <?php foreach ($petTypes as $type): ?>
                            <li>
                                <a class="dropdown-item" href="<?php echo url('pets.php?type=' . $type['id']); ?>">
                                    <?php echo htmlspecialchars($type['name']); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo url('about.php'); ?>">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo url('contact.php'); ?>">Contact</a>
                </li>
            </ul>

            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo url('pets.php'); ?>">
                        <i class="bi bi-search me-1"></i>Search Pets
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-primary fw-bold" href="<?php echo url('adopt.php'); ?>">
                        <i class="bi bi-heart me-1"></i>Adopt Now
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<style>
    body {
        padding-top: 76px;
    }
    
    .navbar-brand {
        font-size: 1.5rem;
        font-weight: 600;
    }
    
    .navbar-nav .nav-link {
        font-weight: 500;
        padding: 0.5rem 1rem;
        transition: color 0.3s ease;
    }
    
    .navbar-nav .nav-link:hover {
        color: var(--bs-primary) !important;
    }
    
    .dropdown-menu {
        border: none;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        border-radius: 0.5rem;
    }
    
    .dropdown-item {
        padding: 0.5rem 1rem;
        transition: background-color 0.3s ease;
    }
    
    .dropdown-item:hover {
        background-color: rgba(var(--bs-primary-rgb), 0.1);
        color: var(--bs-primary);
    }
</style>

