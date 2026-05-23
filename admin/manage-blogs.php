<?php

require_once '../includes/config.php';
require_once '../includes/db_functions.php';

if (!is_logged_in() || !check_role('admin')) {
    redirect(SITE_URL . '/pages/login.php');
}

$page_title = 'Manage Blogs';

$action = sanitize_input($_GET['action'] ?? '');
$blog_id = sanitize_input($_GET['id'] ?? '');

$error = '';
$success = '';

// Handle delete
if ($action === 'delete' && $blog_id) {
    if (delete_blog($blog_id)) {
        $success = 'Blog deleted successfully!';
    } else {
        $error = 'Error deleting blog';
    }
}

// Handle add/edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize_input($_POST['title'] ?? '');
    $content = sanitize_input($_POST['content'] ?? '');
    $category = sanitize_input($_POST['category'] ?? '');
    $featured_image = sanitize_input($_FILES['featured_image']['name'] ?? 'default.jpg');

    if (empty($title) || empty($content) || empty($category) || empty($featured_image)) {
        $error = 'All fields are required';
    } else {
        if ($action === 'edit' && $blog_id) {
            if (update_blog($blog_id, ['title' => $title, 'content' => $content, 'category' => $category, 'featured_image' => $featured_image])) {
                $success = 'Blog updated successfully!';
            } else {
                $error = 'Error updating blog';
            }
        } else {
            if (create_blog($title, $content, $category, $_SESSION['user_id'], $featured_image)) {
                $success = 'Blog created successfully!';
            } else {
                $error = 'Error creating blog';
            }
        }
    }
}

$blogs = get_all_blogs(100);
$edit_blog = null;
if ($action === 'edit' && $blog_id) {
    $edit_blog = get_blog_by_id($blog_id);
}

include '../includes/header.php';
?>

<section style="padding: 40px 0; background: #f8f9fa; min-height: 100vh;">
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <h2>Manage Blogs</h2>
                    <?php if ($action !== 'add' && $action !== 'edit'): ?>
                        <a href="?action=add" class="btn btn-primary">Add New Blog</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <?php if ($action === 'add' || $action === 'edit'): ?>
            <!-- Add/Edit Form -->
            <div class="row">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0"><?php echo $action === 'edit' ? 'Edit Blog' : 'Add New Blog'; ?></h5>
                        </div>
                        <div class="card-body">
                            <form method="POST" enctype="multipart/form-data">
                                <div class="mb-3">
                                    <label for="title" class="form-label">Title</label>
                                    <input type="text" class="form-control" id="title" name="title" value="<?php echo $edit_blog ? htmlspecialchars($edit_blog['title']) : ''; ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label for="category" class="form-label">Category</label>
                                    <select class="form-select" id="category" name="category" required>
                                        <option value="">Select Category</option>
                                        <option value="Web Development" <?php echo $edit_blog && $edit_blog['category'] === 'Web Development' ? 'selected' : ''; ?>>Web Development</option>
                                        <option value="SEO" <?php echo $edit_blog && $edit_blog['category'] === 'SEO' ? 'selected' : ''; ?>>SEO</option>
                                        <option value="Startup" <?php echo $edit_blog && $edit_blog['category'] === 'Startup' ? 'selected' : ''; ?>>Startup</option>
                                        <option value="Digital Marketing" <?php echo $edit_blog && $edit_blog['category'] === 'Digital Marketing' ? 'selected' : ''; ?>>Digital Marketing</option>
                                        <option value="UI/UX" <?php echo $edit_blog && $edit_blog['category'] === 'UI/UX' ? 'selected' : ''; ?>>UI/UX</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="content" class="form-label">Content</label>
                                    <textarea class="form-control" id="content" name="content" rows="10" required><?php echo $edit_blog ? htmlspecialchars($edit_blog['content']) : ''; ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label  for = "featured_image" class = "form-label" >Featured Image URL</label>
                                    <input type = "file" class = "form-control" id = "featured_image" name = "featured_image" value = "<?php echo $edit_blog ? htmlspecialchars($edit_blog['featured_image']) : 'default.jpg'; ?>" >
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">Save Blog</button>
                                    <a href="<?php echo SITE_URL; ?>/admin/manage-blogs.php" class="btn btn-secondary">Cancel</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <!-- Blogs List -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div style="overflow-x: auto;">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Title</th>
                                            <th>Category</th>
                                            <th>Author</th>
                                            <th>Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($blogs as $blog): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars(substr($blog['title'], 0, 50)); ?></td>
                                                <td><span class="badge bg-primary"><?php echo htmlspecialchars($blog['category']); ?></span></td>
                                                <td><?php echo htmlspecialchars($blog['author_id']); ?></td>
                                                <td><?php echo date('M d, Y', strtotime($blog['created_at'])); ?></td>
                                                <td>
                                                    <a href="?action=edit&id=<?php echo $blog['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                                    <a href="?action=delete&id=<?php echo $blog['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
