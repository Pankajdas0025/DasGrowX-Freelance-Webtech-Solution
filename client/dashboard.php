<?php
/**
 * DasgrowX - Client Dashboard
 */

require_once '../includes/config.php';
require_once '../includes/db_functions.php';

if (!is_logged_in()) {
    redirect(SITE_URL . '/pages/login.php');
}

$page_title = 'Client Dashboard';
$user_id = $_SESSION['user_id'];

// Get user data
$user = get_user_by_id($user_id);
$project_requests = get_project_requests_by_user($user_id);

$error = '';
$success = '';

// Handle project request submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize_input($_POST['title'] ?? '');
    $description = sanitize_input($_POST['description'] ?? '');
    $budget = sanitize_input($_POST['budget'] ?? '');
    $deadline = sanitize_input($_POST['deadline'] ?? '');
    
    if (empty($title) || empty($description) || empty($budget) || empty($deadline)) {
        $error = 'All fields are required';
    } else {
        if (create_project_request($user_id, $title, $description, $budget, $deadline)) {
            $success = 'Project request submitted successfully!';
            $project_requests = get_project_requests_by_user($user_id);
        } else {
            $error = 'Error submitting project request';
        }
    }
}

include '../includes/header.php';
?>

<section style="padding: 40px 0; background: #f8f9fa; min-height: 100vh;">
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <h2 class="mb-2">Client Dashboard</h2>
                <p class="text-muted">Welcome, <?php echo htmlspecialchars($user['name']); ?>!</p>
            </div>
        </div>

        <div class="row g-4">
            <!-- Profile Card -->
            <div class="col-lg-4" data-aos="fade-up">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Your Profile</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label"><strong>Name:</strong></label>
                            <p><?php echo htmlspecialchars($user['name']); ?></p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><strong>Email:</strong></label>
                            <p><?php echo htmlspecialchars($user['email']); ?></p>
                        </div>
                        <a href="<?php echo SITE_URL; ?>/pages/profile.php" class="btn btn-primary btn-sm">Edit Profile</a>
                    </div>
                </div>
            </div>

            <!-- Project Requests Summary -->
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Project Requests</h5>
                    </div>
                    <div class="card-body">
                        <h3 class="text-primary"><?php echo count($project_requests); ?></h3>
                        <p class="text-muted">Total requests</p>
                        <a href="#project-requests" class="btn btn-primary btn-sm">View All</a>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="#submit-request" class="btn btn-primary btn-sm">Submit Project Request</a>
                            <a href="<?php echo SITE_URL; ?>/pages/services.php" class="btn btn-outline-primary btn-sm">View Services</a>
                            <a href="<?php echo SITE_URL; ?>/pages/contact.php" class="btn btn-outline-primary btn-sm">Contact Us</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Submit Project Request Form -->
        <div class="row mt-4" data-aos="fade-up">
            <div class="col-lg-8">
                <div class="card" id="submit-request">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Submit New Project Request</h5>
                    </div>
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                        <?php endif; ?>
                        
                        <?php if ($success): ?>
                            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="mb-3">
                                <label for="title" class="form-label">Project Title</label>
                                <input type="text" class="form-control" id="title" name="title" required>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Project Description</label>
                                <textarea class="form-control" id="description" name="description" rows="4" required></textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="budget" class="form-label">Budget (₹)</label>
                                    <input type="number" class="form-control" id="budget" name="budget" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="deadline" class="form-label">Deadline</label>
                                    <input type="date" class="form-control" id="deadline" name="deadline" required>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary">Submit Request</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Project Requests List -->
        <div class="row mt-4" data-aos="fade-up">
            <div class="col-12" id="project-requests">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Your Project Requests</h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($project_requests)): ?>
                            <div style="overflow-x: auto;">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Title</th>
                                            <th>Budget</th>
                                            <th>Deadline</th>
                                            <th>Status</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($project_requests as $request): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($request['title']); ?></td>
                                                <td>₹<?php echo number_format($request['budget']); ?></td>
                                                <td><?php echo date('M d, Y', strtotime($request['deadline'])); ?></td>
                                                <td>
                                                    <span class="badge bg-<?php echo $request['status'] === 'pending' ? 'warning' : ($request['status'] === 'in-progress' ? 'info' : 'success'); ?>">
                                                        <?php echo ucfirst(htmlspecialchars($request['status'])); ?>
                                                    </span>
                                                </td>
                                                <td><?php echo date('M d, Y', strtotime($request['created_at'])); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="text-muted">No project requests yet. <a href="#submit-request">Submit your first request</a></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
