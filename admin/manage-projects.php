<?php
/**
 * DasgrowX - Admin: Manage Portfolio Projects
 */

require_once '../includes/config.php';
require_once '../includes/db_functions.php';

if (!is_logged_in() || !check_role('admin')) {
    redirect(SITE_URL . '/pages/login.php');
}

$page_title = 'Manage Portfolio Projects';

$action = sanitize_input($_GET['action'] ?? '');
$project_id = sanitize_input($_GET['id'] ?? '');

$error = '';
$success = '';

// Handle delete
if ($action === 'delete' && $project_id) {
    if (delete_portfolio_project($project_id)) {
        $success = 'Project deleted successfully!';
    } else {
        $error = 'Error deleting project';
    }
}

// Handle add/edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize_input($_POST['title'] ?? '');
    $description = sanitize_input($_POST['description'] ?? '');
    $category = sanitize_input($_POST['category'] ?? '');
    $tech_stack = sanitize_input($_POST['tech_stack'] ?? '');
    $live_link = sanitize_input($_POST['live_link'] ?? '');
    $github_link = sanitize_input($_POST['github_link'] ?? '');
    $status = sanitize_input($_POST['status'] ?? 'completed');
    $image = $_FILES['image']['name'] ? $_FILES['image']['name'] : 'default_project.png';

    if (empty($title) || empty($description) || empty($category) || empty($status) || empty($image)) {
        $error = 'Title, Description, Category, Status, and Image are required';
    } else {
        if ($action === 'edit' && $project_id) {
            if (update_portfolio_project($project_id, [
                'title' => $title,
                'description' => $description,
                'category' => $category,
                'tech_stack' => $tech_stack,
                'live_link' => $live_link,
                'github_link' => $github_link,
                'status' => $status,
                'image' => $image
            ])) {
                $success = 'Project updated successfully!';
            } else {
                $error = 'Error updating project';
            }
        } else {
            if (create_portfolio_project($title, $description, $category, $tech_stack, $live_link, $github_link, $status , $image)) {
                $success = 'Project created successfully!';
            } else {
                $error = 'Error creating project';
            }
        }
    }
}

$projects = get_all_portfolio_projects(100);
$edit_project = null;
if ($action === 'edit' && $project_id) {
    $edit_project = get_portfolio_project_by_id($project_id);
}

include '../includes/header.php';
?>

<section style="padding: 40px 0; background: #f8f9fa; min-height: 100vh;">
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <h2>Manage Portfolio Projects</h2>
                    <?php if ($action !== 'add' && $action !== 'edit'): ?>
                        <a href="?action=add" class="btn btn-primary">Add New Project</a>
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
                            <h5 class="card-title mb-0"><?php echo $action === 'edit' ? 'Edit Project' : 'Add New Project'; ?></h5>
                        </div>
                        <div class="card-body">
                            <form method="POST" enctype="multipart/form-data">
                                <div class="mb-3">
                                    <label for="title" class="form-label">Project Title</label>
                                    <input type="text" class="form-control" id="title" name="title" value="<?php echo $edit_project ? htmlspecialchars($edit_project['title']) : ''; ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label for="category" class="form-label">Category</label>
                                    <select class="form-select" id="category" name="category" required>
                                        <option value="">Select Category</option>
                                        <option value="Web Development" <?php echo $edit_project && $edit_project['category'] === 'Web Development' ? 'selected' : ''; ?>>Web Development</option>
                                        <option value="Mobile App" <?php echo $edit_project && $edit_project['category'] === 'Mobile App' ? 'selected' : ''; ?>>Mobile App</option>
                                        <option value="UI/UX Design" <?php echo $edit_project && $edit_project['category'] === 'UI/UX Design' ? 'selected' : ''; ?>>UI/UX Design</option>
                                        <option value="E-commerce" <?php echo $edit_project && $edit_project['category'] === 'E-commerce' ? 'selected' : ''; ?>>E-commerce</option>
                                        <option value="SaaS" <?php echo $edit_project && $edit_project['category'] === 'SaaS' ? 'selected' : ''; ?>>SaaS</option>
                                        <option value="Digital Marketing" <?php echo $edit_project && $edit_project['category'] === 'Digital Marketing' ? 'selected' : ''; ?>>Digital Marketing</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="description" class="form-label">Project Description</label>
                                    <textarea class="form-control" id="description" name="description" rows="5" required><?php echo $edit_project ? htmlspecialchars($edit_project['description']) : ''; ?></textarea>
                                </div>

                                <div class="mb-3">
                                    <label for="tech_stack" class="form-label">Tech Stack (comma-separated)</label>
                                    <input type="text" class="form-control" id="tech_stack" name="tech_stack" placeholder="e.g., React, Node.js, MongoDB" value="<?php echo $edit_project ? htmlspecialchars($edit_project['tech_stack']) : ''; ?>">
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="live_link" class="form-label">Live Project Link</label>
                                        <input type="url" class="form-control" id="live_link" name="live_link" placeholder="https://example.com" value="<?php echo $edit_project ? htmlspecialchars($edit_project['live_link']) : ''; ?>">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="github_link" class="form-label">GitHub Link</label>
                                        <input type="url" class="form-control" id="github_link" name="github_link" placeholder="https://github.com/..." value="<?php echo $edit_project ? htmlspecialchars($edit_project['github_link']) : ''; ?>">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select" id="status" name="status">
                                        <option value="completed" <?php echo $edit_project && $edit_project['status'] === 'completed' ? 'selected' : ''; ?>>Completed</option>
                                        <option value="in-progress" <?php echo $edit_project && $edit_project['status'] === 'in-progress' ? 'selected' : ''; ?>>In Progress</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for ="image" class="form-label">Project Image</label>
                                    <input type="file" class="form-control" id="image" name="image">
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">Save Project</button>
                                    <a href="<?php echo SITE_URL; ?>/admin/manage-projects.php" class="btn btn-secondary">Cancel</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <!-- Projects List -->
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
                                            <th>Tech Stack</th>
                                            <th>Status</th>
                                            <th>Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($projects as $project): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars(substr($project['title'], 0, 40)); ?></td>
                                                <td><span class="badge bg-primary"><?php echo htmlspecialchars($project['category']); ?></span></td>
                                                <td><?php echo htmlspecialchars(substr($project['tech_stack'], 0, 30)); ?></td>
                                                <td>
                                                    <span class="badge bg-<?php echo $project['status'] === 'completed' ? 'success' : 'warning'; ?>">
                                                        <?php echo ucfirst(htmlspecialchars($project['status'])); ?>
                                                    </span>
                                                </td>
                                                <td><?php echo date('M d, Y', strtotime($project['created_at'])); ?></td>
                                                <td>
                                                    <a href="?action=edit&id=<?php echo $project['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                                    <a href="?action=delete&id=<?php echo $project['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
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
