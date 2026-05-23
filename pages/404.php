<?php
/**
 * DasgrowX - 404 Error Page
 * Page not found
 */

require_once '../includes/config.php';

$page_title = '404 - Page Not Found';
include '../includes/header.php';
?>

<section style="padding: 120px 0; min-height: 70vh; display: flex; align-items: center;">
    <div class="container-fluid text-center">
        <div data-aos="fade-up">
            <h1 style="font-size: 5rem; color: var(--primary-color); font-weight: 800; margin-bottom: 1rem;">404</h1>
            <h2 class="mb-3">Page Not Found</h2>
            <p style="font-size: 1.1rem; color: var(--gray-color); margin-bottom: 2rem;">Sorry, the page you're looking for doesn't exist or has been moved.</p>
            
            <div class="d-flex gap-3 justify-content-center flex-wrap">
                <a href="<?php echo SITE_URL; ?>" class="btn btn-primary btn-lg">Go to Home</a>
                <a href="<?php echo SITE_URL; ?>/pages/contact.php" class="btn btn-outline-primary btn-lg">Contact Us</a>
            </div>
        </div>

        <!-- Illustration -->
        <div style="margin-top: 4rem;">
            <i class="fas fa-exclamation-triangle" style="font-size: 150px; color: rgba(0, 212, 255, 0.2);"></i>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
