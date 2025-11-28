<?php
/**
 * Public Footer Component
 * Pet Adoption CMS
 */
?>
<footer class="bg-dark text-light py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 mb-4">
                <h5 class="mb-3">
                    <i class="bi bi-heart-fill text-primary me-2"></i>
                    <?php echo SITE_NAME; ?>
                </h5>
                <p class="text-light">
                    We're dedicated to connecting loving families with pets in need of homes. 
                    Every adoption saves a life and makes room for another pet in need.
                </p>
                <div class="social-links">
                    <a href="#" class="text-light me-3" title="Facebook">
                        <i class="bi bi-facebook fs-5"></i>
                    </a>
                    <a href="#" class="text-light me-3" title="Twitter">
                        <i class="bi bi-twitter fs-5"></i>
                    </a>
                    <a href="#" class="text-light me-3" title="Instagram">
                        <i class="bi bi-instagram fs-5"></i>
                    </a>
                    <a href="#" class="text-light" title="YouTube">
                        <i class="bi bi-youtube fs-5"></i>
                    </a>
                </div>
            </div>
            
            <div class="col-lg-2 col-md-6 mb-4">
                <h6 class="mb-3">Quick Links</h6>
                <ul class="list-unstyled">
                    <li><a href="<?php echo url(); ?>" class="text-light text-decoration-none">Home</a></li>
                    <li><a href="<?php echo url('pets.php'); ?>" class="text-light text-decoration-none">Browse Pets</a></li>
                    <li><a href="<?php echo url('pets.php?featured=1'); ?>" class="text-light text-decoration-none">Featured Pets</a></li>
                    <li><a href="<?php echo url('about.php'); ?>" class="text-light text-decoration-none">About Us</a></li>
                    <li><a href="<?php echo url('contact.php'); ?>" class="text-light text-decoration-none">Contact</a></li>
                </ul>
            </div>
            
            <div class="col-lg-2 col-md-6 mb-4">
                <h6 class="mb-3">Pet Types</h6>
                <ul class="list-unstyled">
                    <li><a href="<?php echo url('pets.php?type=1'); ?>" class="text-light text-decoration-none">Dogs</a></li>
                    <li><a href="<?php echo url('pets.php?type=2'); ?>" class="text-light text-decoration-none">Cats</a></li>
                    <li><a href="<?php echo url('pets.php?type=3'); ?>" class="text-light text-decoration-none">Rabbits</a></li>
                    <li><a href="<?php echo url('pets.php?type=4'); ?>" class="text-light text-decoration-none">Birds</a></li>
                    <li><a href="<?php echo url('pets.php?type=5'); ?>" class="text-light text-decoration-none">Small Animals</a></li>
                </ul>
            </div>
            
            <div class="col-lg-4 mb-4">
                <h6 class="mb-3">Get Involved</h6>
                <p class="text-light mb-3">
                    Ready to make a difference? Start your adoption journey today.
                </p>
                <div class="d-grid gap-2 d-md-flex">
                    <a href="<?php echo url('pets.php'); ?>" class="btn btn-primary">
                        <i class="bi bi-search me-2"></i>Find a Pet
                    </a>
                    <a href="<?php echo url('volunteer.php'); ?>" class="btn btn-outline-light">
                        <i class="bi bi-heart me-2"></i>Volunteer
                    </a>
                </div>
                
                <div class="mt-4">
                    <h6 class="mb-2">Contact Info</h6>
                    <p class="text-light mb-1">
                        <i class="bi bi-geo-alt me-2"></i>
                        123 Pet Street, Animal City, AC 12345
                    </p>
                    <p class="text-light mb-1">
                        <i class="bi bi-telephone me-2"></i>
                        (555) 123-PETS
                    </p>
                    <p class="text-light">
                        <i class="bi bi-envelope me-2"></i>
                        info@petadoption.com
                    </p>
                </div>
            </div>
        </div>
        
        <hr class="my-4">
        
        <div class="text-center my-2">
            <div>
                <span class="text-light">© 2025 . </span>
                <span class="text-light">Developed by </span>
                <a href="https://rivertheme.com" class="fw-semibold text-decoration-none text-primary" target="_blank" rel="noopener">RiverTheme</a>
            </div>
        </div>
    </div>
</footer>

<style>
    footer a:hover {
        color: var(--bs-primary) !important;
        transition: color 0.3s ease;
    }
    
    .social-links a:hover {
        transform: translateY(-2px);
        transition: transform 0.3s ease;
    }
</style>

