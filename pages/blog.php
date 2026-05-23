<?php
/**
 * DasgrowX - Blog Page
 * Dynamic blog with categories and search
 */

require_once '../includes/config.php';
require_once '../includes/db_functions.php';

$page_title = 'Blog';

$search = sanitize_input($_GET['search'] ?? '');
$category = sanitize_input($_GET['category'] ?? '');

// Get blogs
if ($category) {
    $blogs = get_blogs_by_category($category);
} else {
    $blogs = get_all_blogs();
}

// Filter by search
if ($search) {
    $blogs = array_filter($blogs, function($blog) use ($search) {
        return stripos($blog['title'], $search) !== false || stripos($blog['content'], $search) !== false;
    });
}

$categories = ['Web Development', 'SEO', 'Startup', 'Digital Marketing', 'UI/UX'];

include '../includes/header.php';
?>

<!-- Hero Section -->
<section class="hero" style="padding: 60px 0;">
    <div class="container-fluid">
        <div class="section-title">
            <h1 style="color: white;">Our Blog</h1>
            <p style="color: rgba(255, 255, 255, 0.8); font-size: 1.1rem;">Insights, tips, and trends in digital growth</p>
        </div>
    </div>
</section>

<!-- Search & Filter Section -->
<section style="padding: 40px 0; background: #f8f9fa;">
    <div class="container-fluid">
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <form method="GET" class="d-flex gap-2">
                    <input type="text" name="search" class="form-control" placeholder="Search articles..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="btn btn-primary">Search</button>
                </form>
            </div>
            <div class="col-md-6">
                <select class="form-select" onchange="location.href='<?php echo SITE_URL; ?>/pages/blog.php?category=' + this.value;">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo $category === $cat ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
    </div>
</section>

<!-- Blog Posts -->
<section style="padding: 80px 0;">
    <div class="container-fluid">
        <div class="row g-4">
            <?php if (!empty($blogs)): ?>
                <?php foreach ($blogs as $blog): ?>
                    <div class="col-md-6 col-lg-4" data-aos="fade-up">
                        <div class="card h-100">
                            <div style="height: 200px; background: linear-gradient(135deg, rgba(0, 212, 255, 0.1), rgba(111, 66, 193, 0.1)); border-radius: 12px 12px 0 0; display: flex; align-items: center; justify-content: center;">
                                <img src="<?php echo isset($blog['featured_image']) ? '../uploads/' . htmlspecialchars($blog['featured_image']) : '../uploads/default.jpg'; ?>" alt="<?php echo htmlspecialchars($blog['title']); ?>" class="card-img-top" style="height: 100%; object-fit: cover; border-radius: 12px 12px 0 0;">
                            </div>
                            <div class="card-body">
                                <div class="mb-2">Hey, Cortana.
                                    <small class="badge bg-primary"><?php echo htmlspecialchars($blog['category']); ?></small>
                                </div>
                                <h5 class="card-title"><?php echo htmlspecialchars($blog['title']); ?></h5>
                                <p class="card-text text-muted"><?php echo substr(htmlspecialchars($blog['content']), 0, 100); ?>...</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted"><?php echo date('M d, Y', strtotime($blog['created_at'])); ?></small>
                                    <a href="<?php echo SITE_URL; ?>/pages/blog-detail.php?id=<?php echo $blog['id']; ?>" class="btn btn-sm btn-primary">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <p>No blog posts found. Check back soon!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
