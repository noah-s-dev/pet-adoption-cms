<?php
/**
 * Admin Sidebar Component
 * Pet Adoption CMS
 */

// Get current page for active menu highlighting
$currentPage = basename($_SERVER['PHP_SELF']);
$currentDir = basename(dirname($_SERVER['PHP_SELF']));
?>
<nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
    <div class="position-sticky pt-3">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?php echo ($currentPage === 'dashboard.php') ? 'active' : ''; ?>" 
                   href="<?php echo adminUrl('dashboard.php'); ?>">
                    <i class="bi bi-speedometer2 me-2"></i>
                    Dashboard
                </a>
            </li>
        </ul>

        <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
            <span>Pet Management</span>
        </h6>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?php echo ($currentDir === 'pets') ? 'active' : ''; ?>" 
                   href="<?php echo adminUrl('pets/'); ?>">
                    <i class="bi bi-heart me-2"></i>
                    All Pets
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo adminUrl('pets/add.php'); ?>">
                    <i class="bi bi-plus-circle me-2"></i>
                    Add Pet
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo adminUrl('pets/?filter=featured'); ?>">
                    <i class="bi bi-star me-2"></i>
                    Featured Pets
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo adminUrl('pets/?filter=adopted'); ?>">
                    <i class="bi bi-check-circle me-2"></i>
                    Adopted Pets
                </a>
            </li>
        </ul>

        <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
            <span>Categories</span>
        </h6>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?php echo ($currentPage === 'types.php') ? 'active' : ''; ?>" 
                   href="<?php echo adminUrl('types.php'); ?>">
                    <i class="bi bi-tags me-2"></i>
                    Pet Types
                </a>
            </li>
        </ul>

        <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
            <span>System</span>
        </h6>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?php echo ($currentPage === 'admins.php') ? 'active' : ''; ?>" 
                   href="<?php echo adminUrl('admins.php'); ?>">
                    <i class="bi bi-people me-2"></i>
                    Admin Users
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($currentPage === 'settings.php') ? 'active' : ''; ?>" 
                   href="<?php echo adminUrl('settings.php'); ?>">
                    <i class="bi bi-gear me-2"></i>
                    Settings
                </a>
            </li>
        </ul>
    </div>
</nav>

<style>
    .sidebar {
        position: fixed;
        top: 56px;
        bottom: 0;
        left: 0;
        z-index: 100;
        padding: 0;
        box-shadow: inset -1px 0 0 rgba(0, 0, 0, .1);
    }

    .sidebar-heading {
        font-size: .75rem;
        text-transform: uppercase;
    }

    .sidebar .nav-link {
        font-weight: 500;
        color: #333;
        padding: 0.75rem 1rem;
        border-radius: 0;
    }

    .sidebar .nav-link:hover {
        color: #007bff;
        background-color: rgba(0, 123, 255, 0.1);
    }

    .sidebar .nav-link.active {
        color: #007bff;
        background-color: rgba(0, 123, 255, 0.1);
        border-right: 3px solid #007bff;
    }

    .sidebar .nav-link i {
        width: 16px;
        text-align: center;
    }

    @media (max-width: 767.98px) {
        .sidebar {
            top: 56px;
        }
    }
</style>

