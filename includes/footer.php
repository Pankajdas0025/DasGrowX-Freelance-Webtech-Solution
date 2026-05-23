<?php
/**
 * DasgrowX - Footer Include
 * Global Footer Section
 */
?>

    <!-- Footer -->
    <footer>
        <div class="container-fluid">
            <div class="footer-content p-4 p-sm-0">
                <!-- About Section -->
                <div class="footer-section">
                    <h5><i class="fas fa-rocket"></i> DasgrowX</h5>
                    <p>Scale your digital presence with our premium web development, SEO, and startup launch solutions. Empowering businesses and students since 2024.</p>
                    <div class="social-links">
                        <a href="https://facebook.com/dasgrowx" target="_blank" class="me-2"><i class="fab fa-facebook"></i></a>
                        <a href="https://twitter.com/dasgrowx" target="_blank" class="me-2"><i class="fab fa-twitter"></i></a>
                        <a href="https://linkedin.com/company/dasgrowx" target="_blank" class="me-2"><i class="fab fa-linkedin"></i></a>
                        <a href="https://instagram.com/dasgrowx" target="_blank"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>

                <!-- Services Section -->
                <div class="footer-section">
                    <h5>Services</h5>
                    <ul class="p-0">
                        <li><a href="<?php echo SITE_URL; ?>/pages/services.php?category=web-development">Web Development</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/pages/services.php?category=seo">SEO & Ranking</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/pages/services.php?category=startup">Startup Launch</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/pages/services.php?category=ui-ux">UI/UX Design</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/pages/services.php?category=maintenance">Maintenance & Support</a></li>
                    </ul>
                </div>

                <!-- Company Section -->
                <div class="footer-section">
                    <h5>Company</h5>
                    <ul class="p-0">
                        <li><a href="<?php echo SITE_URL; ?>/pages/about.php">About Us</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/pages/blog.php">Blog</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/pages/portfolio.php">Portfolio</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/pages/mentorship.php">Mentorship</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/pages/contact.php">Contact Us</a></li>
                    </ul>
                </div>

                <!-- Legal Section -->
                <div class="footer-section">
                    <h5>Legal</h5>
                    <ul class="p-0">
                        <li><a href="<?php echo SITE_URL; ?>/pages/privacy.php">Privacy Policy</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/pages/terms.php">Terms & Conditions</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/pages/faq.php">FAQ</a></li>
                    </ul>
                </div>

                <!-- Newsletter Section -->
                <div class="footer-section">
                    <h5>Newsletter</h5>
                    <p>Subscribe to get the latest updates and insights.</p>
                    <form id="newsletterForm" class="d-flex gap-2">
                        <input type="email" class="form-control" placeholder="Your email" required>
                        <button type="submit" class="btn btn-primary btn-sm">Subscribe</button>
                    </form>
                </div>
            </div>

            <!-- Footer Bottom -->
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> DasgrowX. All rights reserved. | Designed & Developed by <strong>DasgrowX Team</strong></p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- AOS Animation Library -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <!-- Global JavaScript -->
    <script src="<?php echo SITE_URL; ?>/assets/js/script.js"></script>

    <!-- Additional JS (if needed) -->
    <?php if (isset($additional_js)) { echo $additional_js; } ?>

    <!-- Newsletter Subscribe -->
    <script>
        $(document).ready(function() {
            $('#newsletterForm').on('submit', function(e) {
                e.preventDefault();
                const email = $(this).find('input[type="email"]').val();

                $.ajax({
                    url: '<?php echo SITE_URL; ?>/includes/newsletter.php',
                    type: 'POST',
                    data: { email: email },
                    success: function(response) {
                        showNotification('Successfully subscribed to newsletter!', 'success');
                        $('#newsletterForm')[0].reset();
                    },
                    error: function() {
                        showNotification('Error subscribing to newsletter', 'danger');
                    }
                });
            });
        });
    </script>
</body>
</html>
