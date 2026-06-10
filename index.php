<?php
/**
 * DasgrowX - Home Page
 * Landing page with hero section and key services
 */

require_once 'includes/config.php';
require_once 'includes/db_functions.php';

$page_title = 'Home';
$additional_css = '';
$additional_js = '';

include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-lg-6 hero-content" data-aos="fade-right">
                <h1>Scale Your Digital Presence with DasgrowX</h1>
                <p>We're a modern digital growth agency helping startups and businesses achieve their online goals through web development, SEO optimization, and strategic digital solutions.</p>
                <div class="hero-buttons">
                    <a href="<?php echo SITE_URL; ?>/pages/contact.php" class="btn btn-primary btn-lg">Get Started</a>
                    <a href="<?php echo SITE_URL; ?>/pages/about.php" class="btn btn-outline-primary btn-lg">Learn More</a>
                </div>
            </div>
            <div class="col-lg-6 mt-3 mt-sm-0" data-aos="fade-left">
                <div style="background: linear-gradient(135deg, rgba(0, 212, 255, 0.1), rgba(111, 66, 193, 0.1)); height: 400px; border-radius: 20px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-rocket" style="font-size: 150px; color: rgba(0, 212, 255, 0.3);"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Overview Section -->
<section class="services-overview">
    <div class="container-fluid">
        <div class="section-title">
            <h2>Our Services</h2>
            <p>Comprehensive digital solutions tailored to your business needs</p>
        </div>
        <div class="row g-4">
            <!-- Web Development -->
            <div class="col-md-6 col-lg-4" data-aos="fade-up">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-code" style="font-size: 2rem;"></i>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Web Development</h5>
                        <p class="card-text">Custom, responsive websites and web applications built with modern technologies. From concept to deployment, we deliver excellence.</p>
                        <a href="<?php echo SITE_URL; ?>/pages/services.php?category=web-development" class="btn btn-sm btn-primary">Learn More</a>
                    </div>
                </div>
            </div>

            <!-- SEO Optimization -->
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-search" style="font-size: 2rem;"></i>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">SEO & Ranking</h5>
                        <p class="card-text">Boost your online visibility with our proven SEO strategies. Get ranked on Google and attract organic traffic to your website.</p>
                        <a href="<?php echo SITE_URL; ?>/pages/services.php?category=seo" class="btn btn-sm btn-primary">Learn More</a>
                    </div>
                </div>
            </div>

            <!-- Startup Launch -->
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-rocket" style="font-size: 2rem;"></i>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Startup Launch</h5>
                        <p class="card-text">Complete startup solutions including branding, website, and digital marketing. Launch your business with confidence.</p>
                        <a href="<?php echo SITE_URL; ?>/pages/services.php?category=startup" class="btn btn-sm btn-primary">Learn More</a>
                    </div>
                </div>
            </div>

            <!-- UI/UX Design -->
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="300">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-palette" style="font-size: 2rem;"></i>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">UI/UX Design</h5>
                        <p class="card-text">Beautiful, user-friendly interfaces that convert. We design experiences that users love and businesses need.</p>
                        <a href="<?php echo SITE_URL; ?>/pages/services.php?category=ui-ux" class="btn btn-sm btn-primary">Learn More</a>
                    </div>
                </div>
            </div>

            <!-- Maintenance -->
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="400">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-tools" style="font-size: 2rem;"></i>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Maintenance & Support</h5>
                        <p class="card-text">Ongoing support and maintenance to keep your digital assets running smoothly and securely.</p>
                        <a href="<?php echo SITE_URL; ?>/pages/services.php?category=maintenance" class="btn btn-sm btn-primary">Learn More</a>
                    </div>
                </div>
            </div>

            <!-- Mentorship -->
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="500">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-graduation-cap" style="font-size: 2rem;"></i>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Mentorship Program</h5>
                        <p class="card-text">Learn from industry experts. Our mentorship program helps students and beginners master web development and digital skills.</p>
                        <a href="<?php echo SITE_URL; ?>/pages/mentorship.php" class="btn btn-sm btn-primary">Learn More</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- Startup Growth Solutions Section in Home page-->
<section class="startup-solutions" style="background: #f8f9fa;">
    <div class="container-fluid">
        <div class="section-title">
            <h2>Startup Growth Solutions</h2>
            <p>Everything you need to launch and scale your startup</p>
        </div>
        <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <h3>From Idea to Market</h3>
                <p>We help startups turn their ideas into reality. Our comprehensive startup packages include:</p>
                <ul style="list-style: none; padding: 0;">
                    <li class="mb-3"><i class="fas fa-check text-primary me-2"></i> <strong>Business Website</strong> - Professional online presence</li>
                    <li class="mb-3"><i class="fas fa-check text-primary me-2"></i> <strong>SEO Optimization</strong> - Get found by your customers</li>
                    <li class="mb-3"><i class="fas fa-check text-primary me-2"></i> <strong>Branding</strong> - Logo and brand identity</li>
                    <li class="mb-3"><i class="fas fa-check text-primary me-2"></i> <strong>Digital Marketing</strong> - Reach your target audience</li>
                    <li class="mb-3"><i class="fas fa-check text-primary me-2"></i> <strong>Ongoing Support</strong> - 24/7 assistance</li>
                </ul>
                <a href="<?php echo SITE_URL; ?>/pages/packages.php" class="btn btn-primary mt-3">View Packages</a>
            </div>
            <div class="col-lg-6 mt-3 mt-sm-0" data-aos="fade-left">
                <div style="background: linear-gradient(135deg, rgba(0, 212, 255, 0.1), rgba(111, 66, 193, 0.1)); height: 400px; border-radius: 20px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-chart-line" style="font-size: 150px; color: rgba(0, 212, 255, 0.3);"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Projects Section -->
<section class="featured-projects">
    <div class="container-fluid">
        <div class="section-title">
            <h2>Featured Projects</h2>
            <p>Showcase of our recent work and successful client projects</p>
        </div>
        <div class="row g-4">
            <?php
            $projects = get_all_projects(6);
            if (!empty($projects)) {
                foreach ($projects as $project) {
                    ?>
                    <div class="col-md-6 col-lg-4" data-aos="fade-up">
                        <div class="card">
                            <div style="height: 200px; background: linear-gradient(135deg, rgba(0, 212, 255, 0.1), rgba(111, 66, 193, 0.1)); border-radius: 12px 12px 0 0; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-image" style="font-size: 80px; color: rgba(0, 212, 255, 0.3);"></i>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($project['title']); ?></h5>
                                <p class="card-text"><?php echo substr(htmlspecialchars($project['description']), 0, 100); ?>...</p>
                                <div class="mb-3">
                                    <small class="badge bg-primary"><?php echo htmlspecialchars($project['category']); ?></small>
                                </div>
                                <a href="<?php echo $project['live_link']; ?>" target="_blank" class="btn btn-sm btn-primary">View Project</a>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo '<div class="col-12 text-center"><p>No projects available yet</p></div>';
            }
            ?>
        </div>
        <div class="text-center mt-4">
            <a href="<?php echo SITE_URL; ?>/pages/portfolio.php" class="btn btn-primary">View All Projects</a>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="testimonials" style="background: #f8f9fa;">
    <div class="container-fluid">
        <div class="section-title">
            <h2>What Our Clients Say</h2>
            <p>Real feedback from real clients</p>
        </div>
        <div class="row g-4">
            <!-- Testimonial 1 -->
            <div class="col-md-6 col-lg-4" data-aos="fade-up">
                <div class="card">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                        </div>
                        <p class="card-text">"DasgrowX helped us launch our startup website in just 2 weeks. The team was professional, responsive, and delivered exactly what we needed. Highly recommended!"</p>
                        <h6 class="mt-3"><strong>Rajesh Kumar</strong></h6>
                        <small class="text-muted">Founder, TechStartup Inc.</small>
                    </div>
                </div>
            </div>

            <!-- Testimonial 2 -->
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                        </div>
                        <p class="card-text">"Our SEO rankings improved significantly within 3 months. The DasgrowX team knows what they're doing and provides excellent ongoing support."</p>
                        <h6 class="mt-3"><strong>Priya Sharma</strong></h6>
                        <small class="text-muted">CEO, Digital Solutions Ltd.</small>
                    </div>
                </div>
            </div>

            <!-- Testimonial 3 -->
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
                <div class="card">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                        </div>
                        <p class="card-text">"As a student, the mentorship program was invaluable. I learned real-world skills and got hands-on experience with actual projects. Thank you DasgrowX!"</p>
                        <h6 class="mt-3"><strong>Amit Patel</strong></h6>
                        <small class="text-muted">Student, Mentorship Program</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section style="background: linear-gradient(135deg, #585879 10%, #16213e 100%); color: white; padding: 80px 0;">
    <div class="container-fluid text-center" data-aos="fade-up">
        <h2 class="mb-3 text-light">Ready to Scale Your Business?</h2>
        <p class="mb-4" style="font-size: 1.1rem;">Let's work together to achieve your digital goals. Get in touch with our team today.</p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="<?php echo SITE_URL; ?>/pages/contact.php" class="btn btn-primary btn-lg">Book Consultation</a>
            <a href="<?php echo SITE_URL; ?>/pages/packages.php" class="btn btn-outline-primary btn-lg">View Packages</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
