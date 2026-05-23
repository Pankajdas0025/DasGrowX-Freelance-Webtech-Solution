<?php
/**
 * DasgrowX - FAQ Page
 * Frequently Asked Questions
 */

require_once '../includes/config.php';

$page_title = 'FAQ';
include '../includes/header.php';
?>

<!-- Hero Section -->
<section class="hero" style="padding: 60px 0;">
    <div class="container-fluid">
        <div class="section-title">
            <h1 style="color: white;">Frequently Asked Questions</h1>
            <p style="color: rgba(255, 255, 255, 0.8); font-size: 1.1rem;">Find answers to common questions</p>
        </div>
    </div>
</section>

<!-- FAQ Content -->
<section style="padding: 80px 0;">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="accordion" id="faqAccordion">
                    <!-- General Questions -->
                    <h4 class="mb-3 mt-4">General Questions</h4>

                    <div class="accordion-item" data-aos="fade-up">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                What is DasgrowX?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                DasgrowX is a modern digital growth agency offering web development, SEO optimization, startup launch solutions, and mentorship programs. We help businesses scale their digital presence and students learn real-world skills.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item" data-aos="fade-up" data-aos-delay="50">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                How long has DasgrowX been in business?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                DasgrowX was founded in 2024 with a mission to make world-class digital services accessible to startups and businesses of all sizes.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item" data-aos="fade-up" data-aos-delay="100">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                Where is DasgrowX located?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                We are based in India and serve clients worldwide. Our team works remotely to provide 24/7 support to our global client base.
                            </div>
                        </div>
                    </div>

                    <!-- Services Questions -->
                    <h4 class="mb-3 mt-5">Services & Packages</h4>

                    <div class="accordion-item" data-aos="fade-up" data-aos-delay="150">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                What services do you offer?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                We offer web development, SEO optimization, startup launch packages, UI/UX design, maintenance and support, and mentorship programs.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item" data-aos="fade-up" data-aos-delay="200">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                                How much do your services cost?
                            </button>
                        </h2>
                        <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Our pricing varies based on the service and package. We offer flexible packages starting from ₹5,999/month. Check our packages page for detailed pricing.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item" data-aos="fade-up" data-aos-delay="250">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq6">
                                Can I customize a package?
                            </button>
                        </h2>
                        <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Absolutely! We offer custom packages tailored to your specific needs. Contact our sales team to discuss your requirements.
                            </div>
                        </div>
                    </div>

                    <!-- Project Questions -->
                    <h4 class="mb-3 mt-5">Projects & Timeline</h4>

                    <div class="accordion-item" data-aos="fade-up" data-aos-delay="300">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq7">
                                How long does a typical project take?
                            </button>
                        </h2>
                        <div id="faq7" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Project timelines vary based on complexity and scope. A basic website typically takes 2-4 weeks, while more complex projects may take 6-12 weeks or more.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item" data-aos="fade-up" data-aos-delay="350">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq8">
                                What is your development process?
                            </button>
                        </h2>
                        <div id="faq8" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Our process includes: Discovery & Planning → Design & Prototyping → Development → Testing & QA → Deployment → Support & Maintenance.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item" data-aos="fade-up" data-aos-delay="400">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq9">
                                Do you provide ongoing support?
                            </button>
                        </h2>
                        <div id="faq9" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes! We provide ongoing support and maintenance packages to keep your website running smoothly and securely.
                            </div>
                        </div>
                    </div>

                    <!-- Technical Questions -->
                    <h4 class="mb-3 mt-5">Technical Questions</h4>

                    <div class="accordion-item" data-aos="fade-up" data-aos-delay="450">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq10">
                                What technologies do you use?
                            </button>
                        </h2>
                        <div id="faq10" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                We use modern technologies including HTML5, CSS3, JavaScript, React, PHP, MySQL, and more. We choose the best tech stack for each project.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item" data-aos="fade-up" data-aos-delay="500">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq11">
                                Is my website secure?
                            </button>
                        </h2>
                        <div id="faq11" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Security is our top priority. We implement industry-standard security practices including SSL encryption, regular backups, and security monitoring.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item" data-aos="fade-up" data-aos-delay="550">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq12">
                                Will my website be mobile-friendly?
                            </button>
                        </h2>
                        <div id="faq12" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Absolutely! All our websites are built with a mobile-first approach and are fully responsive on all devices.
                            </div>
                        </div>
                    </div>

                    <!-- Mentorship Questions -->
                    <h4 class="mb-3 mt-5">Mentorship Program</h4>

                    <div class="accordion-item" data-aos="fade-up" data-aos-delay="600">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq13">
                                Who can join the mentorship program?
                            </button>
                        </h2>
                        <div id="faq13" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Anyone interested in learning web development and digital skills can join. We welcome beginners, students, and career changers.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item" data-aos="fade-up" data-aos-delay="650">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq14">
                                How long is the mentorship program?
                            </button>
                        </h2>
                        <div id="faq14" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Our mentorship program typically runs for 3-6 months, depending on your goals and pace. You can choose flexible schedules.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item" data-aos="fade-up" data-aos-delay="700">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq15">
                                Will I get a certificate?
                            </button>
                        </h2>
                        <div id="faq15" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes! Upon successful completion of the program, you'll receive a recognized certificate that you can add to your resume.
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
        <h2 class="mb-3">Still Have Questions?</h2>
        <p class="mb-4" style="font-size: 1.1rem;">Our team is here to help. Feel free to reach out to us.</p>
        <a href="<?php echo SITE_URL; ?>/pages/contact.php" class="btn btn-primary btn-lg">Contact Us</a>
    </div>
</section>

<?php include '../includes/footer.php'; ?>

