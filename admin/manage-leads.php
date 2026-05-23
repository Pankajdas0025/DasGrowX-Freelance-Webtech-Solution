<?php
/**
 * DasgrowX - Admin: Manage Leads
 */

require_once '../includes/config.php';
require_once '../includes/db_functions.php';

if (!is_logged_in() || !check_role('admin')) {
    redirect(SITE_URL . '/pages/login.php');
}

$page_title = 'Manage Leads';

$action = sanitize_input($_GET['action'] ?? '');
$lead_id = sanitize_input($_GET['id'] ?? '');

$error = '';
$success = '';

// Handle status update
if ($action === 'update-status' && $lead_id) {
    $status = sanitize_input($_POST['status'] ?? '');
    if (update_contact_status($lead_id, $status)) {
        $success = 'Lead status updated successfully!';
    } else {
        $error = 'Error updating lead status';
    }
}

$leads = get_all_leads();
$lead_detail = null;
if ($action === 'view' && $lead_id) {
    $lead_detail = get_all_leads();
    foreach ($lead_detail as $l) {
        if ($l['id'] == $lead_id) {
            $lead_detail = $l;
            break;
        }
    }
}

include '../includes/header.php';
?>

<section style="padding: 40px 0; background: #f8f9fa; min-height: 100vh;">
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <h2>Manage Leads</h2>
            </div>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <?php if ($action === 'view' && $lead_detail): ?>
            <!-- Lead Detail View -->
            <div class="row">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Lead Details</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label"><strong>Name:</strong></label>
                                <p><?php echo htmlspecialchars($lead_detail['name']); ?></p>
                            </div>

                            <div class="mb-3">
                                <label class="form-label"><strong>Email:</strong></label>
                                <p><a href="mailto:<?php echo htmlspecialchars($lead_detail['email']); ?>"><?php echo htmlspecialchars($lead_detail['email']); ?></a></p>
                            </div>

                            <div class="mb-3">
                                <label class="form-label"><strong>Phone:</strong></label>
                                <p><a href="tel:<?php echo htmlspecialchars($lead_detail['phone']); ?>"><?php echo htmlspecialchars($lead_detail['phone']); ?></a></p>
                            </div>

                            <div class="mb-3">
                                <label class="form-label"><strong>Subject:</strong></label>
                                <p><?php echo htmlspecialchars($lead_detail['subject']); ?></p>
                            </div>

                            <div class="mb-3">
                                <label class="form-label"><strong>Message:</strong></label>
                                <p><?php echo nl2br(htmlspecialchars($lead_detail['message'])); ?></p>
                            </div>

                            <div class="mb-3">
                                <label class="form-label"><strong>Date:</strong></label>
                                <p><?php echo date('F d, Y H:i:s', strtotime($lead_detail['created_at'])); ?></p>
                            </div>

                            <form method="POST" class="mb-3">
                                <div class="mb-3">
                                    <label for="status" class="form-label"><strong>Status:</strong></label>
                                    <select class="form-select" id="status" name="status">
                                        <option value="new" <?php echo $lead_detail['status'] === 'new' ? 'selected' : ''; ?>>New</option>
                                        <option value="contacted" <?php echo $lead_detail['status'] === 'contacted' ? 'selected' : ''; ?>>Contacted</option>
                                        <option value="in-progress" <?php echo $lead_detail['status'] === 'in-progress' ? 'selected' : ''; ?>>In Progress</option>
                                        <option value="closed" <?php echo $lead_detail['status'] === 'closed' ? 'selected' : ''; ?>>Closed</option>
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-primary">Update Status</button>
                            </form>

                            <a href="<?php echo SITE_URL; ?>/admin/manage-leads.php" class="btn btn-secondary">Back to Leads</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <!-- Leads List -->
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
                                            <th>Phone</th>
                                            <th>Subject</th>
                                            <th>Status</th>
                                            <th>Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($leads as $lead): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($lead['name']); ?></td>
                                                <td><?php echo htmlspecialchars($lead['email']); ?></td>
                                                <td><?php echo htmlspecialchars($lead['phone']); ?></td>
                                                <td><?php echo htmlspecialchars(substr($lead['subject'], 0, 30)); ?></td>
                                                <td>
                                                    <span class="badge bg-<?php echo $lead['status'] === 'new' ? 'warning' : ($lead['status'] === 'contacted' ? 'info' : 'success'); ?>">
                                                        <?php echo ucfirst(htmlspecialchars($lead['status'])); ?>
                                                    </span>
                                                </td>
                                                <td><?php echo date('M d, Y', strtotime($lead['created_at'])); ?></td>
                                                <td>
                                                    <a href="?action=view&id=<?php echo $lead['id']; ?>" class="btn btn-sm btn-info">View</a>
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
