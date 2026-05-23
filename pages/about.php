<?php
/**
 * DasgrowX - About Page
 * Company story, mission, and team
 */

require_once '../includes/config.php';

$page_title = 'About Us';
include '../includes/header.php';
?>

<!-- Hero Section -->
<section class="hero" style="padding: 60px 0;">
    <div class="container-fluid">
        <div class="section-title">
            <h1 style="color: white;">About DasgrowX</h1>
            <p style="color: rgba(255, 255, 255, 0.8); font-size: 1.1rem;">Empowering businesses and students through digital innovation</p>
        </div>
    </div>
</section>

<!-- Story Section -->
<section style="padding: 80px 0;">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <h2>Our Story</h2>
                <p>DasgrowX was founded with a simple mission: to make world-class digital services accessible to startups and businesses of all sizes. What started as a passion project has grown into a full-fledged digital growth agency.</p>
                <p>Our founder, a full-stack developer with years of experience in web development and digital marketing, recognized the gap in the market for affordable yet premium digital solutions. Today, we're proud to serve hundreds of clients worldwide.</p>
                <p>We believe that every business deserves a strong digital presence, and every aspiring developer deserves quality mentorship. That's why we've built DasgrowX.</p>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div style="background: linear-gradient(135deg, rgba(0, 212, 255, 0.1), rgba(111, 66, 193, 0.1)); height: 400px; border-radius: 20px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-history" style="font-size: 150px; color: rgba(0, 212, 255, 0.3);"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mission & Vision -->
<section style="padding: 80px 0; background: #f8f9fa;">
    <div class="container-fluid">
        <div class="section-title">
            <h2>Mission & Vision</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-6" data-aos="fade-up">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-bullseye" style="font-size: 2rem;"></i>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Our Mission</h5>
                        <p class="card-text">To provide affordable, high-quality digital solutions that help businesses scale their online presence and achieve their growth goals. We're committed to delivering excellence in every project and building long-term relationships with our clients.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-eye" style="font-size: 2rem;"></i>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Our Vision</h5>
                        <p class="card-text">To become the leading digital growth agency trusted by startups and businesses worldwide. We envision a future where quality digital services are accessible to everyone, and where every aspiring developer has access to world-class mentorship.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section style="padding: 80px 0;">
    <div class="container-fluid">
        <div class="section-title">
            <h2>Why Choose DasgrowX?</h2>
            <p>What sets us apart from the competition</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4" data-aos="fade-up">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="fas fa-star" style="font-size: 2.5rem; color: var(--primary-color); margin-bottom: 1rem;"></i>
                        <h5 class="card-title">Expert Team</h5>
                        <p class="card-text">Our team consists of experienced developers, designers, and digital marketers with proven track records.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="fas fa-dollar-sign" style="font-size: 2.5rem; color: var(--primary-color); margin-bottom: 1rem;"></i>
                        <h5 class="card-title">Affordable Pricing</h5>
                        <p class="card-text">We offer competitive pricing without compromising on quality. Perfect for startups and small businesses.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="fas fa-headset" style="font-size: 2.5rem; color: var(--primary-color); margin-bottom: 1rem;"></i>
                        <h5 class="card-title">24/7 Support</h5>
                        <p class="card-text">Our dedicated support team is always available to help you with any questions or issues.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="300">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="fas fa-rocket" style="font-size: 2.5rem; color: var(--primary-color); margin-bottom: 1rem;"></i>
                        <h5 class="card-title">Fast Delivery</h5>
                        <p class="card-text">We understand the importance of time-to-market and deliver projects on schedule.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="400">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="fas fa-lock" style="font-size: 2.5rem; color: var(--primary-color); margin-bottom: 1rem;"></i>
                        <h5 class="card-title">Security First</h5>
                        <p class="card-text">We implement industry-standard security practices to protect your data and business.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="500">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="fas fa-chart-line" style="font-size: 2.5rem; color: var(--primary-color); margin-bottom: 1rem;"></i>
                        <h5 class="card-title">Proven Results</h5>
                        <p class="card-text">Our clients see measurable results: increased traffic, higher rankings, and more conversions.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section style="padding: 80px 0; background: #f8f9fa;">
    <div class="container-fluid">
        <div class="section-title">
            <h2>Our Team</h2>
            <p>Meet the talented people behind DasgrowX</p>
        </div>
        <div class="row g-4">
            <!-- Team Member 1 -->
            <div class="col-md-6 col-lg-4" data-aos="fade-up">
                <div class="card text-center">
                    <div style="height: 250px; background: linear-gradient(135deg, rgba(0, 212, 255, 0.1), rgba(111, 66, 193, 0.1)); display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-user-circle" style="font-size: 100px; color: rgba(0, 212, 255, 0.3);"></i>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Pankaj Kumar Das</h5>
                        <p class="text-muted">Founder & Full-Stack Developer</p>
                        <p class="card-text">Passionate about web development and digital growth. 5+ years of experience in building scalable solutions.</p>
                        <div>
                            <a href="#" class="me-2"><i class="fab fa-linkedin"></i></a>
                            <a href="#" class="me-2"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-github"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Team Member 2 -->
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card text-center">
                    <div style="height: 250px; background: linear-gradient(135deg, rgba(0, 212, 255, 0.1), rgba(111, 66, 193, 0.1)); display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-user-circle" style="font-size: 100px; color: rgba(0, 212, 255, 0.3);"></i>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">SEO Specialist</h5>
                        <p class="text-muted">Digital Marketing Expert</p>
                        <p class="card-text">Specialized in SEO, SEM, and content marketing. Helped 100+ businesses rank on Google.</p>
                        <div>
                            <a href="#" class="me-2"><i class="fab fa-linkedin"></i></a>
                            <a href="#" class="me-2"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-github"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Team Member 3 -->
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
                <div class="card text-center">
                    <div style="height: 250px; background: linear-gradient(135deg, rgba(0, 212, 255, 0.1), rgba(111, 66, 193, 0.1)); display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-user-circle" style="font-size: 100px; color: rgba(0, 212, 255, 0.3);"></i>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">UI/UX Designer</h5>
                        <p class="text-muted">Design & User Experience</p>
                        <p class="card-text">Creates beautiful, user-friendly interfaces that drive conversions and user engagement.</p>
                        <div>
                            <a href="#" class="me-2"><i class="fab fa-linkedin"></i></a>
                            <a href="#" class="me-2"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-github"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section style="padding: 80px 0; background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%); color: white;">
    <div class="container-fluid">
        <div class="row text-center">
            <div class="col-md-6 col-lg-3 mb-4" data-aos="fade-up">
                <h3 style="font-size: 2.5rem; color: var(--primary-color);">500+</h3>
                <p>Happy Clients</p>
            </div>
            <div class="col-md-6 col-lg-3 mb-4" data-aos="fade-up" data-aos-delay="100">
                <h3 style="font-size: 2.5rem; color: var(--primary-color);">1000+</h3>
                <p>Projects Completed</p>
            </div>
            <div class="col-md-6 col-lg-3 mb-4" data-aos="fade-up" data-aos-delay="200">
                <h3 style="font-size: 2.5rem; color: var(--primary-color);">20+</h3>
                <p>Team Members</p>
            </div>
            <div class="col-md-6 col-lg-3 mb-4" data-aos="fade-up" data-aos-delay="300">
                <h3 style="font-size: 2.5rem; color: var(--primary-color);">5+</h3>
                <p>Years Experience</p>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
