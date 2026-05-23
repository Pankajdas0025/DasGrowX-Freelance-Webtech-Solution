<?php
/**
 * DasgrowX - Mentorship Program Page
 * Mentorship details and application form
 */

require_once '../includes/config.php';
require_once '../includes/db_functions.php';

$page_title = 'Mentorship Program';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize_input($_POST['name'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $phone = sanitize_input($_POST['phone'] ?? '');
    $experience = sanitize_input($_POST['experience'] ?? '');
    $goals = sanitize_input($_POST['goals'] ?? '');
    $availability = sanitize_input($_POST['availability'] ?? '');
    
    if (empty($name) || empty($email) || empty($phone) || empty($experience) || empty($goals) || empty($availability)) {
        $error = 'All fields are required';
    } else {
        $app_id = create_mentorship_app($name, $email, $phone, $experience, $goals, $availability);
        if ($app_id) {
            $success = 'Application submitted successfully! We will review your application and get back to you soon.';
        } else {
            $error = 'Error submitting application. Please try again.';
        }
    }
}

include '../includes/header.php';
?>

<!-- Hero Section -->
<section class="hero" style="padding: 60px 0;">
    <div class="container-fluid">
        <div class="section-title">
            <h1 style="color: white;">Mentorship Program</h1>
            <p style="color: rgba(255, 255, 255, 0.8); font-size: 1.1rem;">Learn from industry experts and accelerate your career</p>
        </div>
    </div>
</section>

<!-- Program Overview -->
<section style="padding: 80px 0;">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <h2>About Our Mentorship Program</h2>
                <p>Our mentorship program is designed to help aspiring developers and digital professionals gain real-world experience and industry insights. You'll work directly with experienced mentors who have years of expertise in web development, digital marketing, and business growth.</p>
                <p>Whether you're a student, career changer, or looking to upskill, our program provides personalized guidance, hands-on projects, and networking opportunities.</p>
                
                <h4 class="mt-4 mb-3">Program Benefits:</h4>
                <ul style="list-style: none; padding: 0;">
                    <li class="mb-2"><i class="fas fa-check text-primary me-2"></i> <strong>1-on-1 Mentoring</strong> - Personalized guidance from industry experts</li>
                    <li class="mb-2"><i class="fas fa-check text-primary me-2"></i> <strong>Real Projects</strong> - Work on actual client projects</li>
                    <li class="mb-2"><i class="fas fa-check text-primary me-2"></i> <strong>Skill Development</strong> - Learn in-demand technologies and skills</li>
                    <li class="mb-2"><i class="fas fa-check text-primary me-2"></i> <strong>Certificate</strong> - Recognized completion certificate</li>
                    <li class="mb-2"><i class="fas fa-check text-primary me-2"></i> <strong>Job Opportunities</strong> - Access to job placements</li>
                    <li class="mb-2"><i class="fas fa-check text-primary me-2"></i> <strong>Networking</strong> - Connect with industry professionals</li>
                </ul>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div style="background: linear-gradient(135deg, rgba(0, 212, 255, 0.1), rgba(111, 66, 193, 0.1)); height: 400px; border-radius: 20px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-graduation-cap" style="font-size: 150px; color: rgba(0, 212, 255, 0.3);"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Program Details -->
<section style="padding: 80px 0; background: #f8f9fa;">
    <div class="container-fluid">
        <div class="section-title">
            <h2>Program Details</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3" data-aos="fade-up">
                <div class="card text-center">
                    <div class="card-body">
                        <h3 class="text-primary mb-2">3-6 Months</h3>
                        <p class="card-text">Program Duration</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                <div class="card text-center">
                    <div class="card-body">
                        <h3 class="text-primary mb-2">Flexible</h3>
                        <p class="card-text">Schedule & Pace</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                <div class="card text-center">
                    <div class="card-body">
                        <h3 class="text-primary mb-2">Expert</h3>
                        <p class="card-text">Industry Mentors</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                <div class="card text-center">
                    <div class="card-body">
                        <h3 class="text-primary mb-2">Affordable</h3>
                        <p class="card-text">Competitive Pricing</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Success Stories -->
<section style="padding: 80px 0;">
    <div class="container-fluid">
        <div class="section-title">
            <h2>Success Stories</h2>
            <p>Hear from our mentees about their transformative experiences</p>
        </div>
        <div class="row g-4">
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
                        <p class="card-text">"The mentorship program changed my career. I went from zero to landing a job as a junior developer in just 4 months. Highly recommended!"</p>
                        <h6 class="mt-3"><strong>Rahul Singh</strong></h6>
                        <small class="text-muted">Junior Developer, Tech Company</small>
                    </div>
                </div>
            </div>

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
                        <p class="card-text">"The hands-on projects and real-world experience I gained were invaluable. My mentor was incredibly supportive and knowledgeable."</p>
                        <h6 class="mt-3"><strong>Neha Patel</strong></h6>
                        <small class="text-muted">Full-Stack Developer, Startup</small>
                    </div>
                </div>
            </div>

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
                        <p class="card-text">"I learned more in this program than I did in my entire college degree. The networking opportunities alone were worth it!"</p>
                        <h6 class="mt-3"><strong>Arjun Verma</strong></h6>
                        <small class="text-muted">Digital Marketing Specialist</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Application Form -->
<section style="padding: 80px 0; background: #f8f9fa;">
    <div class="container">
        <div class="section-title">
            <h2>Apply Now</h2>
            <p>Join our mentorship program and start your journey to success</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body p-4">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                        <?php endif; ?>
                        
                        <?php if ($success): ?>
                            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                        <?php endif; ?>

                        <form method="POST" data-validate>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label">Full Name</label>
                                    <input type="text" class="form-control" id="name" name="name" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" id="phone" name="phone" required>
                            </div>

                            <div class="mb-3">
                                <label for="experience" class="form-label">Your Experience Level</label>
                                <select class="form-select" id="experience" name="experience" required>
                                    <option value="">Select your experience level</option>
                                    <option value="beginner">Beginner (No experience)</option>
                                    <option value="intermediate">Intermediate (1-2 years)</option>
                                    <option value="advanced">Advanced (2+ years)</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="goals" class="form-label">Your Goals & Interests</label>
                                <textarea class="form-control" id="goals" name="goals" rows="4" placeholder="Tell us about your career goals and what you want to learn" required></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="availability" class="form-label">Your Availability</label>
                                <select class="form-select" id="availability" name="availability" required>
                                    <option value="">Select your availability</option>
                                    <option value="full-time">Full-time (40+ hours/week)</option>
                                    <option value="part-time">Part-time (20-30 hours/week)</option>
                                    <option value="flexible">Flexible (Less than 20 hours/week)</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary btn-lg w-100">Submit Application</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
