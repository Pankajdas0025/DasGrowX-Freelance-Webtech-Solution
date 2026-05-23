<?php
/**
 * DasgrowX - Blog Detail Page
 * Individual blog post view
 */

require_once '../includes/config.php';
require_once '../includes/db_functions.php';

$blog_id = sanitize_input($_GET['id'] ?? '');

if (empty($blog_id)) {
    redirect(SITE_URL . '/pages/blog.php');
}

$blog = get_blog_by_id($blog_id);

if (!$blog) {
    redirect(SITE_URL . '/pages/404.php');
}

$page_title = $blog['title'];
include '../includes/header.php';
?>

<section style="padding: 80px 0;">
    <div class="container">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8" data-aos="fade-right">
                <article>
                    <div class="mb-4">
                        <small class="badge bg-primary"><?php echo htmlspecialchars($blog['category']); ?></small>
                        <p class="text-muted mt-2"><?php echo date('F d, Y', strtotime($blog['created_at'])); ?></p>
                    </div>

                    <h1 class="mb-4"><?php echo htmlspecialchars($blog['title']); ?></h1>

                    <div style="height: 400px; background: linear-gradient(135deg, rgba(0, 212, 255, 0.1), rgba(111, 66, 193, 0.1)); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 3rem;">
                        <img src="<?php echo isset($blog['featured_image']) ? '../uploads/' . htmlspecialchars($blog['featured_image']) : '../uploads/default.jpg'; ?>" alt="<?php echo htmlspecialchars($blog['title']); ?>" style="width: 100%; height: 100%; border-radius: 12px; object-fit: cover;">
                    </div>

                    <div class="blog-content" style="font-size: 1.1rem; line-height: 1.8; color: #555;">
                        <?php echo nl2br(htmlspecialchars($blog['content'])); ?>
                    </div>

                    <hr class="my-5">

                    <!-- Share Section -->
                    <div class="mt-4 p-4" style="background: #f8f9fa; border-radius: 12px;">
                        <h5>Share This Article</h5>
                        <div class="d-flex gap-2 mt-3">
                            <a href="https://facebook.com/sharer/sharer.php?u=<?php echo urlencode(SITE_URL . '/pages/blog-detail.php?id=' . $blog_id); ?>" target="_blank" class="btn btn-sm btn-primary">
                                <i class="fab fa-facebook"></i> Facebook
                            </a>
                            <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode(SITE_URL . '/pages/blog-detail.php?id=' . $blog_id); ?>&text=<?php echo urlencode($blog['title']); ?>" target="_blank" class="btn btn-sm btn-info">
                                <i class="fab fa-twitter"></i> Twitter
                            </a>
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo urlencode(SITE_URL . '/pages/blog-detail.php?id=' . $blog_id); ?>" target="_blank" class="btn btn-sm btn-primary">
                                <i class="fab fa-linkedin"></i> LinkedIn
                            </a>
                        </div>
                    </div>
                </article>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4" data-aos="fade-left">
                <!-- Recent Posts -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Recent Posts</h5>
                    </div>
                    <div class="card-body">
                        <ul style="list-style: none; padding: 0;">
                            <?php
                            $recent_blogs = get_all_blogs(5);
                            foreach ($recent_blogs as $post):
                                if ($post['id'] !== $blog_id):
                            ?>
                                <li class="mb-3 pb-3" style="border-bottom: 1px solid #e0e0e0;">
                                    <a href="<?php echo SITE_URL; ?>/pages/blog-detail.php?id=<?php echo $post['id']; ?>" class="text-decoration-none">
                                        <strong><?php echo htmlspecialchars(substr($post['title'], 0, 50)); ?>...</strong>
                                    </a>
                                    <p class="text-muted small mt-1"><?php echo date('M d, Y', strtotime($post['created_at'])); ?></p>
                                </li>
                            <?php endif; endforeach; ?>
                        </ul>
                    </div>
                </div>

                <!-- Categories -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Categories</h5>
                    </div>
                    <div class="card-body">
                        <ul style="list-style: none; padding: 0;">
                            <?php
                            $categories = ['Web Development', 'SEO', 'Startup', 'Digital Marketing', 'UI/UX'];
                            foreach ($categories as $cat):
                            ?>
                                <li class="mb-2">
                                    <a href="<?php echo SITE_URL; ?>/pages/blog.php?category=<?php echo urlencode($cat); ?>" class="text-decoration-none">
                                        <i class="fas fa-angle-right me-2"></i><?php echo htmlspecialchars($cat); ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>

                <!-- Newsletter -->
                <div class="card" style="background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)); color: white; border: none;">
                    <div class="card-body">
                        <h5 class="card-title">Subscribe to Newsletter</h5>
                        <p class="card-text">Get the latest articles delivered to your inbox.</p>
                        <form id="sidebarNewsletterForm" class="d-flex gap-2">
                            <input type="email" class="form-control" placeholder="Your email" required>
                            <button type="submit" class="btn btn-light">Subscribe</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Posts -->
<section style="padding: 80px 0; background: #f8f9fa;">
    <div class="container-fluid">
        <div class="section-title">
            <h2>Related Articles</h2>
        </div>
        <div class="row g-4">
            <?php
            $related_blogs = get_blogs_by_category($blog['category']);
            $related_count = 0;
            foreach ($related_blogs as $related):
                if ($related['id'] !== $blog_id && $related_count < 3):
                    $related_count++;
            ?>
                <div class="col-md-6 col-lg-4" data-aos="fade-up">
                    <div class="card h-100">
                        <div style="height: 200px; background: linear-gradient(135deg, rgba(0, 212, 255, 0.1), rgba(111, 66, 193, 0.1)); border-radius: 12px 12px 0 0; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-newspaper" style="font-size: 80px; color: rgba(0, 212, 255, 0.3);"></i>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars(substr($related['title'], 0, 50)); ?>...</h5>
                            <p class="card-text text-muted"><?php echo substr(htmlspecialchars($related['content']), 0, 80); ?>...</p>
                            <a href="<?php echo SITE_URL; ?>/pages/blog-detail.php?id=<?php echo $related['id']; ?>" class="btn btn-sm btn-primary">Read More</a>
                        </div>
                    </div>
                </div>
            <?php endif; endforeach; ?>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
