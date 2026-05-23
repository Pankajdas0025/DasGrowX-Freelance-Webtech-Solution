<?php
/**
 * DasgrowX - Admin: Manage Users
 * User management interface for administrators
 */

require_once '../includes/config.php';
require_once '../includes/db_functions.php';

if (!is_logged_in() || !check_role('admin')) {
    redirect(SITE_URL . '/pages/login.php');
}

$page_title = 'Manage Users';

$action = sanitize_input($_GET['action'] ?? '');
$user_id = sanitize_input($_GET['id'] ?? '');

$error = '';
$success = '';

// Handle user status update
if ($action === 'toggle-status' && $user_id) {
    if ($user_id == $_SESSION['user_id']) {
        $error = 'You cannot deactivate your own account';
    } else {
        $user = get_user_by_id($user_id);
        $new_status = $user['is_active'] ? 0 : 1;
        if (update_user($user_id, ['is_active' => $new_status])) {
            $success = 'User status updated successfully!';
        } else {
            $error = 'Error updating user status';
        }
    }
}

// Handle role update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'update-role') {
    $role = sanitize_input($_POST['role'] ?? '');

    if ($user_id == $_SESSION['user_id']) {
        $error = 'You cannot change your own role';
    } elseif (empty($role) || !in_array($role, ['admin', 'client'])) {
        $error = 'Invalid role selected';
    } else {
        if (update_user($user_id, ['role' => $role])) {
            $success = 'User role updated successfully!';
        } else {
            $error = 'Error updating user role';
        }
    }
}

// Handle user deletion
if ($action === 'delete' && $user_id) {
    if ($user_id == $_SESSION['user_id']) {
        $error = 'You cannot delete your own account';
    } else {
        if (delete_user($user_id)) {
            $success = 'User deleted successfully!';
        } else {
            $error = 'Error deleting user';
        }
    }
}

$users = get_all_users();
$user_detail = null;
if ($action === 'view' && $user_id) {
    $user_detail = get_user_by_id($user_id);
}

// Calculate statistics
$total_users = count($users);
$admin_users = count(array_filter($users, fn($u) => $u['role'] === 'admin'));
$client_users = count(array_filter($users, fn($u) => $u['role'] === 'client'));
$active_users = count(array_filter($users, fn($u) => $u['is_active']));
$inactive_users = count(array_filter($users, fn($u) => !$u['is_active']));

include '../includes/header.php';
?>

<section style="padding: 40px 0; background: #f8f9fa; min-height: 100vh;">
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <h2>Manage Users</h2>
            </div>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($error); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($success); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($action === 'view' && $user_detail): ?>
            <!-- User Detail View -->
            <div class="row">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">User Details</h5>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label"><strong>Name:</strong></label>
                                    <p><?php echo htmlspecialchars($user_detail['name']); ?></p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label"><strong>Email:</strong></label>
                                    <p><a href="mailto:<?php echo htmlspecialchars($user_detail['email']); ?>"><?php echo htmlspecialchars($user_detail['email']); ?></a></p>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label"><strong>Phone:</strong></label>
                                    <p><?php echo htmlspecialchars($user_detail['phone'] ?? 'N/A'); ?></p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label"><strong>City:</strong></label>
                                    <p><?php echo htmlspecialchars($user_detail['city'] ?? 'N/A'); ?></p>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label"><strong>State:</strong></label>
                                    <p><?php echo htmlspecialchars($user_detail['state'] ?? 'N/A'); ?></p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label"><strong>Country:</strong></label>
                                    <p><?php echo htmlspecialchars($user_detail['country'] ?? 'N/A'); ?></p>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label"><strong>Address:</strong></label>
                                <p><?php echo htmlspecialchars($user_detail['address'] ?? 'N/A'); ?></p>
                            </div>

                            <div class="mb-3">
                                <label class="form-label"><strong>Bio:</strong></label>
                                <p><?php echo nl2br(htmlspecialchars($user_detail['bio'] ?? 'N/A')); ?></p>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label"><strong>Member Since:</strong></label>
                                    <p><?php echo date('F d, Y', strtotime($user_detail['created_at'])); ?></p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label"><strong>Last Updated:</strong></label>
                                    <p><?php echo date('F d, Y H:i:s', strtotime($user_detail['updated_at'])); ?></p>
                                </div>
                            </div>

                            <hr>

                            <!-- Role Management -->
                            <form method="POST" class="mt-4">
                                <input type="hidden" name="action" value="update-role">
                                <div class="mb-3">
                                    <label for="role" class="form-label"><strong>User Role:</strong></label>
                                    <select class="form-select" id="role" name="role" <?php echo $user_detail['id'] == $_SESSION['user_id'] ? 'disabled' : ''; ?>>
                                        <option value="client" <?php echo $user_detail['role'] === 'client' ? 'selected' : ''; ?>>Client</option>
                                        <option value="admin" <?php echo $user_detail['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                                    </select>
                                    <?php if ($user_detail['id'] == $_SESSION['user_id']): ?>
                                        <small class="text-muted">You cannot change your own role</small>
                                    <?php endif; ?>
                                </div>

                                <?php if ($user_detail['id'] != $_SESSION['user_id']): ?>
                                    <button type="submit" class="btn btn-primary">Update Role</button>
                                <?php endif; ?>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Sidebar Info -->
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Account Status</h5>
                        </div>
                        <div class="card-body">
                            <p><strong>Status:</strong></p>
                            <span class="badge bg-<?php echo $user_detail['is_active'] ? 'success' : 'danger'; ?>" style="font-size: 1rem;">
                                <?php echo $user_detail['is_active'] ? 'Active' : 'Inactive'; ?>
                            </span>
                            <hr>
                            <p><strong>Role:</strong></p>
                            <span class="badge bg-<?php echo $user_detail['role'] === 'admin' ? 'warning' : 'info'; ?>" style="font-size: 1rem;">
                                <?php echo ucfirst(htmlspecialchars($user_detail['role'])); ?>
                            </span>
                        </div>
                    </div>

                    <div class="card mt-3">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Quick Actions</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="mailto:<?php echo htmlspecialchars($user_detail['email']); ?>" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-envelope me-2"></i>Send Email
                                </a>
                                <?php if ($user_detail['id'] != $_SESSION['user_id']): ?>
                                    <a href="?action=toggle-status&id=<?php echo $user_detail['id']; ?>" class="btn btn-outline-<?php echo $user_detail['is_active'] ? 'danger' : 'success'; ?> btn-sm" onclick="return confirm('Are you sure?')">
                                        <i class="fas fa-<?php echo $user_detail['is_active'] ? 'ban' : 'check'; ?> me-2"></i><?php echo $user_detail['is_active'] ? 'Deactivate' : 'Activate'; ?>
                                    </a>
                                    <a href="?action=delete&id=<?php echo $user_detail['id']; ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Are you sure? This cannot be undone.')">
                                        <i class="fas fa-trash me-2"></i>Delete User
                                    </a>
                                <?php else: ?>
                                    <small class="text-muted">You cannot modify your own account</small>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <!-- Users Statistics -->
            <div class="row g-4 mb-4">
                <div class="col-md-3" data-aos="fade-up">
                    <div class="card">
                        <div class="card-body text-center">
                            <h3 class="text-primary"><?php echo $total_users; ?></h3>
                            <p class="text-muted mb-0">Total Users</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                    <div class="card">
                        <div class="card-body text-center">
                            <h3 class="text-warning"><?php echo $admin_users; ?></h3>
                            <p class="text-muted mb-0">Administrators</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="200">
                    <div class="card">
                        <div class="card-body text-center">
                            <h3 class="text-info"><?php echo $client_users; ?></h3>
                            <p class="text-muted mb-0">Clients</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="300">
                    <div class="card">
                        <div class="card-body text-center">
                            <h3 class="text-success"><?php echo $active_users; ?></h3>
                            <p class="text-muted mb-0">Active Users</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Users List -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">All Users</h5>
                        </div>
                        <div class="card-body">
                            <div style="overflow-x: auto;">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Phone</th>
                                            <th>Role</th>
                                            <th>Status</th>
                                            <th>Member Since</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($users as $user): ?>
                                            <tr>
                                                <td>
                                                    <strong><?php echo htmlspecialchars($user['name']); ?></strong>
                                                    <?php if ($user['id'] == $_SESSION['user_id']): ?>
                                                        <span class="badge bg-secondary ms-2">You</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                                <td><?php echo htmlspecialchars($user['phone'] ?? 'N/A'); ?></td>
                                                <td>
                                                    <span class="badge bg-<?php echo $user['role'] === 'admin' ? 'warning' : 'info'; ?>">
                                                        <?php echo ucfirst(htmlspecialchars($user['role'])); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-<?php echo $user['is_active'] ? 'success' : 'danger'; ?>">
                                                        <?php echo $user['is_active'] ? 'Active' : 'Inactive'; ?>
                                                    </span>
                                                </td>
                                                <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                                                <td>
                                                    <a href="?action=view&id=<?php echo $user['id']; ?>" class="btn btn-sm btn-info">View</a>
                                                    <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                                        <a href="?action=toggle-status&id=<?php echo $user['id']; ?>" class="btn btn-sm btn-<?php echo $user['is_active'] ? 'warning' : 'success'; ?>" onclick="return confirm('Are you sure?')">
                                                            <?php echo $user['is_active'] ? 'Deactivate' : 'Activate'; ?>
                                                        </a>
                                                    <?php endif; ?>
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

            <!-- User Activity Summary -->
            <div class="row mt-4">
                <div class="col-lg-6" data-aos="fade-up">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">User Distribution</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Administrators</span>
                                    <strong><?php echo $admin_users; ?> (<?php echo $total_users > 0 ? round(($admin_users / $total_users) * 100) : 0; ?>%)</strong>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar bg-warning" style="width: <?php echo $total_users > 0 ? ($admin_users / $total_users) * 100 : 0; ?>%"></div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Clients</span>
                                    <strong><?php echo $client_users; ?> (<?php echo $total_users > 0 ? round(($client_users / $total_users) * 100) : 0; ?>%)</strong>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar bg-info" style="width: <?php echo $total_users > 0 ? ($client_users / $total_users) * 100 : 0; ?>%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Account Status Distribution</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Active Users</span>
                                    <strong><?php echo $active_users; ?> (<?php echo $total_users > 0 ? round(($active_users / $total_users) * 100) : 0; ?>%)</strong>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar bg-success" style="width: <?php echo $total_users > 0 ? ($active_users / $total_users) * 100 : 0; ?>%"></div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Inactive Users</span>
                                    <strong><?php echo $inactive_users; ?> (<?php echo $total_users > 0 ? round(($inactive_users / $total_users) * 100) : 0; ?>%)</strong>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar bg-danger" style="width: <?php echo $total_users > 0 ? ($inactive_users / $total_users) * 100 : 0; ?>%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
