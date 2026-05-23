<?php
/**
 * DasgrowX - Services Page
 * Detailed service offerings
 */

require_once '../includes/config.php';

$page_title = 'Services';
$category = sanitize_input($_GET['category'] ?? 'all');

// Service data associative array
$services = [
    'web-development' => [
        'title' => 'Web Development',
        'icon' => 'fa-code',
        'description' => 'Custom, responsive websites and web applications built with modern technologies.',
        'features' => [
            'Responsive Design',
            'Fast Performance',
            'SEO Optimized',
            'Mobile First',
            'Modern Tech Stack',
            'Security First'
        ],
        'benefits' => [
            'Increased Online Visibility',
            'Better User Experience',
            'Higher Conversion Rates',
            'Scalable Solutions',
            'Long-term Support'
        ]
    ],
    'seo' => [
        'title' => 'SEO & Ranking',
        'icon' => 'fa-search',
        'description' => 'Boost your online visibility and get ranked on Google with our proven SEO strategies.',
        'features' => [
            'Keyword Research',
            'On-page Optimization',
            'Link Building',
            'Technical SEO',
            'Content Strategy',
            'Analytics & Reporting'
        ],
        'benefits' => [
            'Organic Traffic Growth',
            'Higher Rankings',
            'Better ROI',
            'Long-term Results',
            'Competitive Advantage'
        ]
    ],
    'startup' => [
        'title' => 'Startup Launch',
        'icon' => 'fa-rocket',
        'description' => 'Complete startup solutions including branding, website, and digital marketing.',
        'features' => [
            'Business Branding',
            'Website Development',
            'Logo Design',
            'Digital Marketing',
            'Business Strategy',
            'Growth Planning'
        ],
        'benefits' => [
            'Quick Market Entry',
            'Professional Image',
            'Investor Ready',
            'Scalable Foundation',
            'Expert Guidance'
        ]
    ],
    'ui-ux' => [
        'title' => 'UI/UX Design',
        'icon' => 'fa-palette',
        'description' => 'Beautiful, user-friendly interfaces that convert and create memorable experiences.',
        'features' => [
            'User Research',
            'Wireframing',
            'Prototyping',
            'Visual Design',
            'Usability Testing',
            'Design Systems'
        ],
        'benefits' => [
            'Better User Engagement',
            'Higher Conversions',
            'Brand Consistency',
            'Reduced Bounce Rate',
            'Competitive Edge'
        ]
    ],
    'maintenance' => [
        'title' => 'Maintenance & Support',
        'icon' => 'fa-tools',
        'description' => 'Ongoing support and maintenance to keep your digital assets running smoothly.',
        'features' => [
            'Regular Updates',
            'Security Monitoring',
            'Performance Optimization',
            'Bug Fixes',
            'Backup & Recovery',
            '24/7 Support'
        ],
        'benefits' => [
            'Peace of Mind',
            'Reduced Downtime',
            'Better Performance',
            'Enhanced Security',
            'Cost Savings'
        ]
    ]
];

include '../includes/header.php';
?>

<!-- Hero Section -->
<section class="hero" style="padding: 60px 0;">
    <div class="container-fluid">
        <div class="section-title">
            <h1 style="color: white;">Our Services</h1>
            <p style="color: rgba(255, 255, 255, 0.8); font-size: 1.1rem;">Comprehensive digital solutions for your business</p>
        </div>
    </div>
</section>

<!-- Services Grid -->
<section style="padding: 80px 0;">
    <div class="container-fluid">
        <div class="row g-4">
            <?php foreach ($services as $key => $service): ?>
                <div class="col-md-6 col-lg-4" data-aos="fade-up">
                    <div class="card h-100">
                        <div class="card-header">
                            <i class="fas <?php echo $service['icon']; ?>" style="font-size: 2rem;"></i>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $service['title']; ?></h5>
                            <p class="card-text"><?php echo $service['description']; ?></p>
                            <a href="#service-<?php echo $key; ?>" class="btn btn-sm btn-primary">Learn More</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Detailed Service Sections -->
<?php foreach ($services as $key => $service): ?>
    <section id="service-<?php echo $key; ?>" style="padding: 80px 0; background: <?php echo ($loop_index++ % 2 == 0) ? '#f8f9fa' : 'white'; ?>;">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-lg-6" data-aos="fade-right">
                    <h2><?php echo $service['title']; ?></h2>
                    <p style="font-size: 1.1rem; margin-bottom: 2rem;"><?php echo $service['description']; ?></p>

                    <h5 class="mb-3">Key Features:</h5>
                    <ul style="list-style: none; padding: 0; margin-bottom: 2rem;">
                        <?php foreach ($service['features'] as $feature): ?>
                            <li class="mb-2">
                                <i class="fas fa-check text-primary me-2"></i>
                                <strong><?php echo $feature; ?></strong>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <a href="<?php echo SITE_URL; ?>/pages/contact.php" class="btn btn-primary">Get Started</a>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <div style="background: linear-gradient(135deg, rgba(0, 212, 255, 0.1), rgba(111, 66, 193, 0.1)); height: 400px; border-radius: 20px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas <?php echo $service['icon']; ?>" style="font-size: 150px; color: rgba(0, 212, 255, 0.3);"></i>
                    </div>
                </div>
            </div>

            <!-- Benefits -->
            <div class="row mt-5">
                <div class="col-12">
                    <h4 class="mb-4">Benefits</h4>
                </div>
                <?php foreach ($service['benefits'] as $benefit): ?>
                    <div class="col-md-6 col-lg-4 mb-3">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="card-title">
                                    <i class="fas fa-star text-primary me-2"></i><?php echo $benefit; ?>
                                </h6>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endforeach; ?>

<!-- CTA Section -->
<section style="background: linear-gradient(135deg, #585879 10%, #16213e 100%); color: white; padding: 80px 0;">
    <div class="container-fluid text-center" data-aos="fade-up">
        <h2 class="mb-3 text-light">Ready to Get Started?</h2>
        <p class="mb-4" style="font-size: 1.1rem;">Let's discuss how we can help your business grow. Contact us today for a free consultation.</p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="<?php echo SITE_URL; ?>/pages/contact.php" class="btn btn-primary btn-lg">Book Consultation</a>
            <a href="<?php echo SITE_URL; ?>/pages/packages.php" class="btn btn-outline-primary btn-lg">View Packages</a>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
