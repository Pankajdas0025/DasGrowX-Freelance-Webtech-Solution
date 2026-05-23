<?php
/**
 * DasgrowX - Packages Page
 * Pricing and service packages
 */

require_once '../includes/config.php';

$page_title = 'Packages';
include '../includes/header.php';
?>

<!-- Hero Section -->
<section class="hero" style="padding: 60px 0;">
    <div class="container-fluid">
        <div class="section-title">
            <h1 style="color: white;">Our Packages</h1>
            <p style="color: rgba(255, 255, 255, 0.8); font-size: 1.1rem;">Flexible pricing for every business size</p>
        </div>
    </div>
</section>

<!-- Pricing Cards -->
<section style="padding: 80px 0;">
    <div class="container-fluid">
        <div class="section-title">
            <h2>Choose Your Plan</h2>
            <p>Select the perfect package for your business needs</p>
        </div>

        <div class="row g-4">
            <!-- Starter Package -->
            <div class="col-md-6 col-lg-4" data-aos="fade-up">
                <div class="card h-100" style="border: 2px solid #e0e0e0;">
                    <div class="card-header" style="background: #f8f9fa; border-bottom: 2px solid #e0e0e0;">
                        <h5 class="card-title mb-0">Starter</h5>
                        <small class="text-muted">For Students & Small Startups</small>
                    </div>
                    <div class="card-body">
                        <div class="mb-4">
                            <h3 class="text-primary">₹5,999<span style="font-size: 1rem; color: #666;">/month</span></h3>
                        </div>

                        <ul style="list-style: none; padding: 0; margin-bottom: 2rem;">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>1 Website</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Basic SEO</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>5 Pages</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Email Support</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Monthly Reports</li>
                            <li class="mb-2"><i class="fas fa-times text-danger me-2"></i>Dedicated Manager</li>
                            <li class="mb-2"><i class="fas fa-times text-danger me-2"></i>Priority Support</li>
                        </ul>

                        <a href="<?php echo SITE_URL; ?>/pages/contact.php" class="btn btn-outline-primary w-100">Get Started</a>
                    </div>
                </div>
            </div>

            <!-- Growth Package (Most Popular) -->
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card h-100" style="border: 3px solid var(--primary-color); position: relative;">
                    <div style="position: absolute;top:5%; left: 65%; transform:rotate(25deg); background: var(--secondary-color); color: white; padding: 5px 15px; border-radius: 20px; font-weight: 600; font-size: 0.85rem;">
                        MOST POPULAR
                    </div>
                    <div class="card-header" style="background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)); color: white;">
                        <h5 class="card-title mb-0">Growth</h5>
                        <small>For Scaling Startups</small>
                    </div>
                    <div class="card-body">
                        <div class="mb-4">
                            <h3 class="text-primary">₹14,999<span style="font-size: 1rem; color: #666;">/month</span></h3>
                        </div>

                        <ul style="list-style: none; padding: 0; margin-bottom: 2rem;">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>3 Websites</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Advanced SEO</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Unlimited Pages</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Email & Chat Support</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Weekly Reports</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Dedicated Manager</li>
                            <li class="mb-2"><i class="fas fa-times text-danger me-2"></i>24/7 Priority Support</li>
                        </ul>

                        <a href="<?php echo SITE_URL; ?>/pages/contact.php" class="btn btn-primary w-100">Get Started</a>
                    </div>
                </div>
            </div>

            <!-- Pro Package -->
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
                <div class="card h-100" style="border: 2px solid #e0e0e0;">
                    <div class="card-header" style="background: #f8f9fa; border-bottom: 2px solid #e0e0e0;">
                        <h5 class="card-title mb-0">Pro</h5>
                        <small class="text-muted">For Established Businesses</small>
                    </div>
                    <div class="card-body">
                        <div class="mb-4">
                            <h3 class="text-primary">₹29,999<span style="font-size: 1rem; color: #666;">/month</span></h3>
                        </div>

                        <ul style="list-style: none; padding: 0; margin-bottom: 2rem;">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Unlimited Websites</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Expert SEO</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Custom Development</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>24/7 Phone Support</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Daily Reports</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Dedicated Team</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>24/7 Priority Support</li>
                        </ul>

                        <a href="<?php echo SITE_URL; ?>/pages/contact.php" class="btn btn-outline-primary w-100">Get Started</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Feature Comparison -->
<section style="padding: 80px 0; background: #f8f9fa;">
    <div class="container-fluid">
        <div class="section-title">
            <h2>Feature Comparison</h2>
        </div>

        <div style="overflow-x: auto;">
            <table class="table table-hover">
                <thead style="background: var(--primary-color); color: white;">
                    <tr>
                        <th>Features</th>
                        <th class="text-center">Starter</th>
                        <th class="text-center">Growth</th>
                        <th class="text-center">Pro</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Websites</strong></td>
                        <td class="text-center">1</td>
                        <td class="text-center">3</td>
                        <td class="text-center">Unlimited</td>
                    </tr>
                    <tr>
                        <td><strong>Pages per Website</strong></td>
                        <td class="text-center">5</td>
                        <td class="text-center">Unlimited</td>
                        <td class="text-center">Unlimited</td>
                    </tr>
                    <tr>
                        <td><strong>SEO Optimization</strong></td>
                        <td class="text-center">Basic</td>
                        <td class="text-center">Advanced</td>
                        <td class="text-center">Expert</td>
                    </tr>
                    <tr>
                        <td><strong>Email Support</strong></td>
                        <td class="text-center"><i class="fas fa-check text-success"></i></td>
                        <td class="text-center"><i class="fas fa-check text-success"></i></td>
                        <td class="text-center"><i class="fas fa-check text-success"></i></td>
                    </tr>
                    <tr>
                        <td><strong>Chat Support</strong></td>
                        <td class="text-center"><i class="fas fa-times text-danger"></i></td>
                        <td class="text-center"><i class="fas fa-check text-success"></i></td>
                        <td class="text-center"><i class="fas fa-check text-success"></i></td>
                    </tr>
                    <tr>
                        <td><strong>Phone Support</strong></td>
                        <td class="text-center"><i class="fas fa-times text-danger"></i></td>
                        <td class="text-center"><i class="fas fa-times text-danger"></i></td>
                        <td class="text-center"><i class="fas fa-check text-success"></i></td>
                    </tr>
                    <tr>
                        <td><strong>Dedicated Manager</strong></td>
                        <td class="text-center"><i class="fas fa-times text-danger"></i></td>
                        <td class="text-center"><i class="fas fa-check text-success"></i></td>
                        <td class="text-center"><i class="fas fa-check text-success"></i></td>
                    </tr>
                    <tr>
                        <td><strong>Custom Development</strong></td>
                        <td class="text-center"><i class="fas fa-times text-danger"></i></td>
                        <td class="text-center"><i class="fas fa-times text-danger"></i></td>
                        <td class="text-center"><i class="fas fa-check text-success"></i></td>
                    </tr>
                    <tr>
                        <td><strong>Monthly Reports</strong></td>
                        <td class="text-center">Monthly</td>
                        <td class="text-center">Weekly</td>
                        <td class="text-center">Daily</td>
                    </tr>
                    <tr>
                        <td><strong>Response Time</strong></td>
                        <td class="text-center">24 hours</td>
                        <td class="text-center">4 hours</td>
                        <td class="text-center">1 hour</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section style="padding: 80px 0;">
    <div class="container-fluid">
        <div class="section-title">
            <h2>Frequently Asked Questions</h2>
        </div>

        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="accordion" id="faqAccordion">
                    <div class="accordion-item" data-aos="fade-up">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                Can I upgrade or downgrade my plan anytime?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes! You can upgrade or downgrade your plan anytime. Changes will be reflected in your next billing cycle.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item" data-aos="fade-up" data-aos-delay="100">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                What if I need custom features?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                We offer custom packages tailored to your specific needs. Contact us to discuss your requirements.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item" data-aos="fade-up" data-aos-delay="200">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                Is there a setup fee?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                No setup fees! Our pricing is transparent and includes everything mentioned in the package.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item" data-aos="fade-up" data-aos-delay="300">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                Do you offer annual discounts?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes! We offer 15% discount on annual plans. Contact our sales team for more details.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%); color: white; padding: 80px 0;">
    <div class="container-fluid text-center" data-aos="fade-up">
        <h2 class="mb-3 text-white">Still Have Questions?</h2>
        <p class="mb-4" style="font-size: 1.1rem;">Our team is ready to help. Get in touch for a personalized consultation.</p>
        <a href="<?php echo SITE_URL; ?>/pages/contact.php" class="btn btn-primary btn-lg">Contact Us</a>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
