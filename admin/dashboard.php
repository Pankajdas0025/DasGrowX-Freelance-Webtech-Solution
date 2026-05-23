<?php
/**
 * DasgrowX - Admin Dashboard
 * Main dashboard overview
 */

require_once '../includes/config.php';
require_once '../includes/db_functions.php';

// Check if user is logged in and is admin
if (!is_logged_in() || !check_role('admin')) {
    redirect(SITE_URL . '/pages/login.php');
}

$page_title = 'Admin Dashboard';

// Get statistics
$total_users = count_records('users');
$total_blogs = count_records('blogs');
$total_projects = count_records('portfolio_projects');
$total_leads = count_records('contacts');
$total_mentorship = count_records('mentorship_applications');
$total_requests = count_records('project_requests');

// Get recent data
$recent_leads = array_slice(get_all_leads(), 0, 5);
$recent_mentorship = array_slice(get_all_mentorship_apps(), 0, 5);

include '../includes/header.php';
?>

<section style="padding: 40px 0; background: #f8f9fa; min-height: 100vh;">
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <h2 class="mb-2">Admin Dashboard</h2>
                <p class="text-muted">Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</p>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-6 col-lg-4" data-aos="fade-up">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-0">Total Users</p>
                                <h3 class="text-primary"><?php echo $total_users; ?></h3>
                            </div>
                            <i class="fas fa-users" style="font-size: 2.5rem; color: rgba(0, 212, 255, 0.2);"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-0">Total Blogs</p>
                                <h3 class="text-primary"><?php echo $total_blogs; ?></h3>
                            </div>
                            <i class="fas fa-newspaper" style="font-size: 2.5rem; color: rgba(0, 212, 255, 0.2);"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-0">Portfolio Projects</p>
                                <h3 class="text-primary"><?php echo $total_projects; ?></h3>
                            </div>
                            <i class="fas fa-briefcase" style="font-size: 2.5rem; color: rgba(0, 212, 255, 0.2);"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="300">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-0">Leads</p>
                                <h3 class="text-primary"><?php echo $total_leads; ?></h3>
                            </div>
                            <i class="fas fa-envelope" style="font-size: 2.5rem; color: rgba(0, 212, 255, 0.2);"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="400">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-0">Mentorship Application</p>
                                <h3 class="text-primary"><?php echo $total_mentorship; ?></h3>
                            </div>
                            <i class="fas fa-graduation-cap" style="font-size: 2.5rem; color: rgba(0, 212, 255, 0.2);"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="500">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-0">Project Requests</p>
                                <h3 class="text-primary"><?php echo $total_requests; ?></h3>
                            </div>
                            <i class="fas fa-tasks" style="font-size: 2.5rem; color: rgba(0, 212, 255, 0.2);"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Leads -->
        <div class="row mb-4">
            <div class="col-lg-8" data-aos="fade-up">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Recent Leads</h5>
                    </div>
                    <div class="card-body">
                        <div style="overflow-x: auto;">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_leads as $lead): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($lead['name']); ?></td>
                                            <td><?php echo htmlspecialchars($lead['email']); ?></td>
                                            <td><?php echo htmlspecialchars($lead['phone']); ?></td>
                                            <td>
                                                <span class="badge bg-<?php echo $lead['status'] === 'new' ? 'warning' : 'success'; ?>">
                                                    <?php echo ucfirst(htmlspecialchars($lead['status'])); ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('M d, Y', strtotime($lead['created_at'])); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3">
                            <a href="<?php echo SITE_URL; ?>/admin/manage-leads.php" class="btn btn-sm btn-primary">View All Leads</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a  href="<?php echo SITE_URL; ?>/admin/manage-blogs.php" class="btn btn-outline-primary">Manage Blogs</a>
                            <a  href="<?php echo SITE_URL; ?>/admin/manage-projects.php" class="btn btn-outline-primary">Manage Projects</a>
                            <a  href="<?php echo SITE_URL; ?>/admin/manage-leads.php" class="btn btn-outline-primary">Manage Leads</a>
                            <a  href="<?php echo SITE_URL; ?>/admin/manage-mentorship.php" class="btn btn-outline-primary">Manage Mentorship</a>
                            <a  href="<?php echo SITE_URL; ?>/admin/manage-users.php" class="btn btn-outline-primary">Manage Users</a>
                            <a  href="<?php echo SITE_URL; ?>/admin/manage-subscriber.php" class="btn btn-outline-primary">Manage Subscriber</a>

                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mentorship Applications -->
        <div class="row" data-aos="fade-up">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Recent Mentorship Applications</h5>
                    </div>
                    <div class="card-body">
                        <div style="overflow-x: auto;">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Experience</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_mentorship as $app): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($app['name']); ?></td>
                                            <td><?php echo htmlspecialchars($app['email']); ?></td>
                                            <td><?php echo htmlspecialchars($app['experience']); ?></td>
                                            <td>
                                                <span class="badge bg-<?php echo $app['status'] === 'pending' ? 'warning' : 'success'; ?>">
                                                    <?php echo ucfirst(htmlspecialchars($app['status'])); ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('M d, Y', strtotime($app['created_at'])); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3">
                            <a href="<?php echo SITE_URL; ?>/admin/manage-mentorship.php" class="btn btn-sm btn-primary">View All Applications</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
