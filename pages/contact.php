<?php
/**
 * DasgrowX - Contact Page
 * Contact form with PHPMailer integration
 */

require_once '../includes/config.php';
require_once '../includes/db_functions.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize_input($_POST['name'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $phone = sanitize_input($_POST['phone'] ?? '');
    $subject = sanitize_input($_POST['subject'] ?? '');
    $message = sanitize_input($_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($phone) || empty($subject) || empty($message)) {
        $error = 'All fields are required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format';
    } else {
        // Save to database
        $contact_id = create_contact($name, $email, $phone, $message, $subject);

        if ($contact_id) {
            // Send email notification (PHPMailer would be used here)
            // For now, we'll use basic mail function
            $to = MAIL_FROM;
            $headers = "From: " . $email . "\r\n";
            $headers .= "Reply-To: " . $email . "\r\n";
            $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

            $email_body = "
                <h2>New Contact Form Submission</h2>
                <p><strong>Name:</strong> $name</p>
                <p><strong>Email:</strong> $email</p>
                <p><strong>Phone:</strong> $phone</p>
                <p><strong>Subject:</strong> $subject</p>
                <p><strong>Message:</strong></p>
                <p>$message</p>
            ";

            mail($to, "New Contact: " . $subject, $email_body, $headers);

            $success = 'Thank you for your message! We will get back to you soon.';
        } else {
            $error = 'Error sending message. Please try again.';
        }
    }
}

$page_title = 'Contact Us';
include '../includes/header.php';
?>

<section style="padding: 80px 0; background: #f8f9fa;">
    <div class="container-fluid">
        <div class="section-title">
            <h2>Get In Touch</h2>
            <p>Have questions? We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>
        </div>

        <div class="row g-4">
            <!-- Contact Form -->
            <div class="col-lg-8" data-aos="fade-right">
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

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="phone" class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control" id="phone" name="phone" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="subject" class="form-label">Subject</label>
                                    <input type="text" class="form-control" id="subject" name="subject" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="message" class="form-label">Message</label>
                                <textarea class="form-control" id="message" name="message" rows="6" required></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary btn-lg">Send Message</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="col-lg-4" data-aos="fade-left">
                <!-- Email -->
                <div class="card mb-3">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-envelope text-primary me-2"></i>Email</h5>
                        <p class="card-text">
                            <a href="mailto:info@dasgrowx.com">info@dasgrowx.com</a><br>
                            <a href="mailto:support@dasgrowx.com">support@dasgrowx.com</a>
                        </p>
                    </div>
                </div>

                <!-- Phone -->
                <div class="card mb-3">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-phone text-primary me-2"></i>Phone</h5>
                        <p class="card-text">
                            <a href="tel:+919876543210">+91 98765 43210</a><br>
                            <small class="text-muted">Mon-Fri, 9AM-6PM IST</small>
                        </p>
                    </div>
                </div>

                <!-- Location -->
                <div class="card mb-3">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-map-marker-alt text-primary me-2"></i>Location</h5>
                        <p class="card-text">
                            DasgrowX<br>
                            Digital Growth Hub<br>
                            India
                        </p>
                    </div>
                </div>

                <!-- WhatsApp -->
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fab fa-whatsapp text-success me-2"></i>WhatsApp</h5>
                        <p class="card-text">
                            <a href="https://wa.me/919876543210" target="_blank" class="btn btn-sm btn-success">Chat on WhatsApp</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section style="padding: 40px 0;">
    <div class="container-fluid">
        <h3 class="mb-4 text-center">Find Us On Map</h3>
        <div style="width: 100%; height: 400px; border-radius: 12px; overflow: hidden; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3671.5557331220247!2d72.82765!3d19.08!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7c9c5c5c5c5c5%3A0x5c5c5c5c5c5c5c5c!2sMumbai%2C%20India!5e0!3m2!1sen!2sin!4v1234567890" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
