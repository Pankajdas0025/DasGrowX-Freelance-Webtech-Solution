
<?php
/**
 * DasgrowX - Admin: Manage Mentorship Applications
 */

require_once '../includes/config.php';
require_once '../includes/db_functions.php';

if (!is_logged_in() || !check_role('admin')) {
    redirect(SITE_URL . '/pages/login.php');
}

$page_title = 'Manage Mentorship Applications';

$action = sanitize_input($_GET['action'] ?? '');
$app_id = sanitize_input($_GET['id'] ?? '');

$error = '';
$success = '';

// Handle status update
if ($action === 'update-status' && $app_id) {
    $status = sanitize_input($_POST['status'] ?? '');
    $notes = sanitize_input($_POST['notes'] ?? '');
    if (update_mentorship_status($app_id, $status, $notes)) {
        $success = 'Application status updated successfully!';
    } else {
        $error = 'Error updating application status';
    }
}

$applications = get_all_mentorship_apps();
$app_detail = null;
if ($action === 'view' && $app_id) {
    $app_detail = get_mentorship_app_by_id($app_id);
}

include '../includes/header.php';
?>

<section style="padding: 40px 0; background: #f8f9fa; min-height: 100vh;">
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <h2>Manage Mentorship Applications</h2>
            </div>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <?php if ($action === 'view' && $app_detail): ?>
            <!-- Application Detail View -->
            <div class="row">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Application Details</h5>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label"><strong>Name:</strong></label>
                                    <p><?php echo htmlspecialchars($app_detail['name']); ?></p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label"><strong>Email:</strong></label>
                                    <p><a href="mailto:<?php echo htmlspecialchars($app_detail['email']); ?>"><?php echo htmlspecialchars($app_detail['email']); ?></a></p>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label"><strong>Phone:</strong></label>
                                    <p><a href="tel:<?php echo htmlspecialchars($app_detail['phone']); ?>"><?php echo htmlspecialchars($app_detail['phone']); ?></a></p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label"><strong>Experience Level:</strong></label>
                                    <p><?php echo htmlspecialchars($app_detail['experience']); ?></p>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label"><strong>Availability:</strong></label>
                                <p><?php echo htmlspecialchars($app_detail['availability']); ?></p>
                            </div>

                            <div class="mb-3">
                                <label class="form-label"><strong>Goals & Objectives:</strong></label>
                                <p><?php echo nl2br(htmlspecialchars($app_detail['goals'])); ?></p>
                            </div>

                            <div class="mb-3">
                                <label class="form-label"><strong>Application Date:</strong></label>
                                <p><?php echo date('F d, Y H:i:s', strtotime($app_detail['created_at'])); ?></p>
                            </div>

                            <hr>

                            <form method="POST" class="mt-4">
                                <div class="mb-3">
                                    <label for="status" class="form-label"><strong>Application Status:</strong></label>
                                    <select class="form-select" id="status" name="status" required>
                                        <option value="pending" <?php echo $app_detail['status'] === 'pending' ? 'selected' : ''; ?>>Pending Review</option>
                                        <option value="approved" <?php echo $app_detail['status'] === 'approved' ? 'selected' : ''; ?>>Approved</option>
                                        <option value="rejected" <?php echo $app_detail['status'] === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="notes" class="form-label">Admin Notes</label>
                                    <textarea class="form-control" id="notes" name="notes" rows="4" placeholder="Add any notes about this application..."><?php echo htmlspecialchars($app_detail['notes'] ?? ''); ?></textarea>
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">Update Status</button>
                                    <a href="<?php echo SITE_URL; ?>/admin/manage-mentorship.php" class="btn btn-secondary">Back to List</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Sidebar Info -->
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Status Info</h5>
                        </div>
                        <div class="card-body">
                            <p><strong>Current Status:</strong></p>
                            <span class="badge bg-<?php
                                echo $app_detail['status'] === 'approved' ? 'success' :
                                     ($app_detail['status'] === 'rejected' ? 'danger' : 'warning');
                            ?>" style="font-size: 1rem;">
                                <?php echo ucfirst(htmlspecialchars($app_detail['status'])); ?>
                            </span>
                            <hr>
                            <p class="text-muted small">
                                <strong>Last Updated:</strong><br>
                                <?php echo date('F d, Y H:i:s', strtotime($app_detail['updated_at'])); ?>
                            </p>
                        </div>
                    </div>

                    <div class="card mt-3">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Quick Actions</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="mailto:<?php echo htmlspecialchars($app_detail['email']); ?>" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-envelope me-2"></i>Send Email
                                </a>
                                <a href="tel:<?php echo htmlspecialchars($app_detail['phone']); ?>" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-phone me-2"></i>Call
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <!-- Applications List -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div style="overflow-x: auto;">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Experience</th>
                                            <th>Status</th>
                                            <th>Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($applications as $app): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($app['name']); ?></td>
                                                <td><?php echo htmlspecialchars($app['email']); ?></td>
                                                <td><?php echo htmlspecialchars($app['experience']); ?></td>
                                                <td>
                                                    <span class="badge bg-<?php
                                                        echo $app['status'] === 'approved' ? 'success' :
                                                             ($app['status'] === 'rejected' ? 'danger' : 'warning');
                                                    ?>">
                                                        <?php echo ucfirst(htmlspecialchars($app['status'])); ?>
                                                    </span>
                                                </td>
                                                <td><?php echo date('M d, Y', strtotime($app['created_at'])); ?></td>
                                                <td>
                                                    <a href="?action=view&id=<?php echo $app['id']; ?>" class="btn btn-sm btn-info">View</a>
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

            <!-- Statistics -->
            <div class="row mt-4">
                <div class="col-md-4" data-aos="fade-up">
                    <div class="card">
                        <div class="card-body text-center">
                            <h3 class="text-warning"><?php echo count(array_filter($applications, fn($a) => $a['status'] === 'pending')); ?></h3>
                            <p class="text-muted">Pending Applications</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="card">
                        <div class="card-body text-center">
                            <h3 class="text-success"><?php echo count(array_filter($applications, fn($a) => $a['status'] === 'approved')); ?></h3>
                            <p class="text-muted">Approved Applications</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="card">
                        <div class="card-body text-center">
                            <h3 class="text-danger"><?php echo count(array_filter($applications, fn($a) => $a['status'] === 'rejected')); ?></h3>
                            <p class="text-muted">Rejected Applications</p>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
