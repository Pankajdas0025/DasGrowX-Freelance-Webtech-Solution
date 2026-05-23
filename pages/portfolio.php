<?php

require_once '../includes/config.php';
require_once '../includes/db_functions.php';

$page_title = 'Portfolio';
include '../includes/header.php';

$projects = get_all_projects();
$categories = array_unique(array_column($projects, 'category'));
?>

<!-- Hero Section -->
<section class="hero" style="padding: 60px 0;">
    <div class="container-fluid">
        <div class="section-title">
            <h1 style="color: white;">Our Portfolio</h1>
            <p style="color: rgba(255, 255, 255, 0.8); font-size: 1.1rem;">Showcase of our recent work and successful projects</p>
        </div>
    </div>
</section>

<!-- Filter Section -->
<section style="padding: 40px 0; background: #f8f9fa;">
    <div class="container-fluid">
        <div class="text-center mb-4">
            <h3>Filter Projects</h3>
        </div>
        <div class="d-flex justify-content-center flex-wrap gap-2">
            <button class="btn btn-outline-primary filter-btn active" data-filter="all">All Projects</button>
            <?php foreach ($categories as $cat): ?>
                <button class="btn btn-outline-primary filter-btn" data-filter="<?php echo strtolower(trim(str_replace(' ', '-', $cat))); ?>">
                    <?php echo ucfirst(str_replace('-', ' ', htmlspecialchars($cat))); ?>
                </button>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Projects Grid -->
<section style="padding: 80px 0;">
    <div class="container-fluid">
        <div class="row g-4" id="projectsGrid">
            <?php if (!empty($projects)): ?>
                <?php foreach ($projects as $project): ?>
                    <div class="col-md-6 col-lg-4 project-item" data-category="<?php echo strtolower(trim(str_replace(' ', '-', $project['category']))); ?>" data-aos="fade-up">
                        <div class="card h-100">
                            <div style="height: 250px; background: linear-gradient(135deg, rgba(0, 212, 255, 0.5), rgba(111, 66, 193, 0.1)); border-radius: 12px 12px 0 0; display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden;">
                                <img src="<?php echo isset($project['image']) ? '../uploads/' . htmlspecialchars($project['image']) : '../uploads/default.jpg'; ?>" alt="<?php echo htmlspecialchars($project['title']); ?>" style="width: 100%; height: 100%; border-radius: 12px 12px 0 0; object-fit: cover;">
                                <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(234, 4, 4, 0.5); opacity: 0; transition: opacity 0.3s ease; display: flex; align-items: center; justify-content: center;">
                                    <a href="<?php echo htmlspecialchars($project['live_link']); ?>" target="_blank" class="btn btn-primary btn-sm">View Project</a>
                                </div>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($project['title']); ?></h5>
                                <p class="card-text"><?php echo substr(htmlspecialchars($project['description']), 0, 100); ?>...</p>
                                <div class="mb-3">
                                    <small class="badge bg-primary"><?php echo htmlspecialchars($project['category']); ?></small>
                                </div>
                                <p class="text-muted"><small><strong>Tech Stack:</strong> <?php echo htmlspecialchars($project['tech_stack']); ?></small></p>
                                <a href="<?php echo htmlspecialchars($project['live_link']); ?>" target="_blank" class="btn btn-sm btn-primary">View Live</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <p>No projects available yet. Check back soon!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- jQuery Filtering Script -->
<script>
$(document).ready(function() {
    $('.filter-btn').click(function() {
        let filter = $(this).data('filter');

        $('.filter-btn').removeClass('active');
        $(this).addClass('active');

        $('.project-item').each(function() {
            let category = $(this).data('category');

            if (filter === 'all' || category === filter) {
                $(this).fadeIn(300);
            } else {
                $(this).fadeOut(300);
            }
        });
    });
});
</script>

<?php include '../includes/footer.php'; ?>
