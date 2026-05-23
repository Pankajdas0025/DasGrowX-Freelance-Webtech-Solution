<?php
/**
 * DasgrowX - Admin: Manage Newsletter Subscribers
 * Newsletter subscriber management interface for administrators
 */

require_once '../includes/config.php';
require_once '../includes/db_functions.php';

if (!is_logged_in() || !check_role('admin')) {
    redirect(SITE_URL . '/pages/login.php');
}

$page_title = 'Manage Newsletter Subscribers';

$action = sanitize_input($_GET['action'] ?? '');
$subscriber_id = sanitize_input($_GET['id'] ?? '');

$error = '';
$success = '';

// Handle subscriber deletion
if ($action === 'delete' && $subscriber_id) {
    global $conn;
    $subscriber_id = sanitize_input($subscriber_id);
    if ($conn->query("DELETE FROM newsletter_subscribers WHERE id = '$subscriber_id'")) {
        $success = 'Subscriber removed successfully!';
    } else {
        $error = 'Error removing subscriber';
    }
}

// Handle bulk deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'bulk-delete') {
    global $conn;
    $selected_ids = $_POST['selected_ids'] ?? [];

    if (!empty($selected_ids)) {
        $ids_string = implode(',', array_map('sanitize_input', $selected_ids));
        if ($conn->query("DELETE FROM newsletter_subscribers WHERE id IN ($ids_string)")) {
            $success = 'Selected subscribers removed successfully!';
        } else {
            $error = 'Error removing subscribers';
        }
    } else {
        $error = 'No subscribers selected';
    }
}

// Handle export to CSV
if ($action === 'export') {
    $subscribers = get_newsletter_subscribers();

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="newsletter_subscribers_' . date('Y-m-d') . '.csv"');

    $output = fopen('php://output', 'w');
    fputcsv($output, ['Email', 'Subscription Date']);

    foreach ($subscribers as $subscriber) {
        fputcsv($output, [
            $subscriber['email'],
            $subscriber['subscribed_at']
        ]);
    }

    fclose($output);
    exit;
}

// Handle send newsletter
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'send-newsletter') {

    $subject = trim($_POST['subject'] ?? '');
    $message = $_POST['message'] ?? '';

    if (empty($subject) || empty($message)) {
        $error = 'Subject and message are required';
    } else {

        $subscribers = get_newsletter_subscribers();
        $sent_count = 0;

        // Debug (optional)
        if (empty($subscribers)) {
            die('No subscribers found or DB issue');
        }

        foreach ($subscribers as $subscriber) {

            $to = $subscriber['email'] ?? '';
            if (empty($to)) continue;

            // Email Template
            $email_body = "
            <html>
            <head>
                <style>
                    body { font-family: Arial, sans-serif; color: #333; }
                    .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                    .header { background: #007bff; color: white; padding: 20px; text-align: center; }
                    .content { padding: 20px; background: #f8f9fa; }
                    .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h2>" . htmlspecialchars(SITE_NAME) . "</h2>
                    </div>
                    <div class='content'>
                        <p>" . nl2br($message) . "</p>
                    </div>
                    <div class='footer'>
                        <p>You received this email because you subscribed to our newsletter.</p>
                        <p>
                            <a href='" . SITE_URL . "/pages/unsubscribe.php?email=" . urlencode($to) . "'>
                                Unsubscribe
                            </a>
                        </p>
                    </div>
                </div>
            </body>
            </html>";

            if (send_email($to, $subject, $email_body)) {
                $sent_count++;
            }
        }

        $success = "Newsletter sent to $sent_count subscribers!";
        redirect("manage-subscriber.php");
    }
}

$subscribers = get_newsletter_subscribers();
$total_subscribers = count($subscribers);

// Calculate statistics
$today_subscribers = count(array_filter($subscribers, fn($s) => date('Y-m-d', strtotime($s['subscribed_at'])) === date('Y-m-d')));
$this_month_subscribers = count(array_filter($subscribers, fn($s) => date('Y-m', strtotime($s['subscribed_at'])) === date('Y-m')));

include '../includes/header.php';
?>

<section style="padding: 40px 0; background: #f8f9fa; min-height: 100vh;">
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <h2>Manage Newsletter Subscribers</h2>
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

        <!-- Statistics Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-3" data-aos="fade-up">
                <div class="card">
                    <div class="card-body text-center">
                        <h3 class="text-primary"><?php echo $total_subscribers; ?></h3>
                        <p class="text-muted mb-0">Total Subscribers</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                <div class="card">
                    <div class="card-body text-center">
                        <h3 class="text-success"><?php echo $today_subscribers; ?></h3>
                        <p class="text-muted mb-0">Today's Subscriptions</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="200">
                <div class="card">
                    <div class="card-body text-center">
                        <h3 class="text-info"><?php echo $this_month_subscribers; ?></h3>
                        <p class="text-muted mb-0">This Month</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="300">
                <div class="card">
                    <div class="card-body text-center">
                        <h3 class="text-warning"><?php echo round(($total_subscribers / max(1, count(get_all_users()))) * 100); ?>%</h3>
                        <p class="text-muted mb-0">Subscriber Rate</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex gap-2 flex-wrap">
                            <a href="?action=export" class="btn btn-success">
                                <i class="fas fa-download me-2"></i>Export to CSV
                            </a>
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#sendNewsletterModal">
                                <i class="fas fa-envelope me-2"></i>Send Newsletter
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Subscribers List -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">All Subscribers</h5>
                    </div>
                    <div class="card-body">
                        <div style="overflow-x: auto;">
                            <form method="POST" id="subscribersForm">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th style="width: 50px;">
                                                <input type="checkbox" id="selectAll" class="form-check-input">
                                            </th>
                                            <th>Email</th>
                                            <th>Subscription Date</th>
                                            <th>Days Subscribed</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($subscribers)): ?>
                                            <tr>
                                                <td colspan="5" class="text-center text-muted py-4">
                                                    <i class="fas fa-inbox me-2"></i>No subscribers yet
                                                </td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach ($subscribers as $subscriber): ?>
                                                <?php
                                                    $subscription_date = strtotime($subscriber['subscribed_at']);
                                                    $days_subscribed = floor((time() - $subscription_date) / (60 * 60 * 24));
                                                ?>
                                                <tr>
                                                    <td>
                                                        <input type="checkbox" name="selected_ids[]" value="<?php echo $subscriber['id']; ?>" class="form-check-input subscriber-checkbox">
                                                    </td>
                                                    <td>
                                                        <a href="mailto:<?php echo htmlspecialchars($subscriber['email']); ?>">
                                                            <?php echo htmlspecialchars($subscriber['email']); ?>
                                                        </a>
                                                    </td>
                                                    <td><?php echo date('M d, Y H:i', strtotime($subscriber['subscribed_at'])); ?></td>
                                                    <td>
                                                        <span class="badge bg-info"><?php echo $days_subscribed; ?> days</span>
                                                    </td>
                                                    <td>
                                                        <a href="?action=delete&id=<?php echo $subscriber['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                                            <i class="fas fa-trash me-1"></i>Remove
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>

                                <?php if (!empty($subscribers)): ?>
                                    <div class="mt-3 d-flex gap-2">
                                        <button type="submit" name="action" value="bulk-delete" class="btn btn-danger" onclick="return confirm('Delete selected subscribers?')">
                                            <i class="fas fa-trash me-2"></i>Delete Selected
                                        </button>
                                        <span class="text-muted">
                                            <span id="selectedCount">0</span> selected
                                        </span>
                                    </div>
                                <?php endif; ?>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Subscriber Growth Chart -->
        <div class="row mt-4">
            <div class="col-lg-6" data-aos="fade-up">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Subscription Timeline</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Today</span>
                                <strong><?php echo $today_subscribers; ?></strong>
                            </div>
                            <div class="progress">
                                <div class="progress-bar bg-success" style="width: <?php echo $total_subscribers > 0 ? ($today_subscribers / $total_subscribers) * 100 : 0; ?>%"></div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span>This Month</span>
                                <strong><?php echo $this_month_subscribers; ?></strong>
                            </div>
                            <div class="progress">
                                <div class="progress-bar bg-info" style="width: <?php echo $total_subscribers > 0 ? ($this_month_subscribers / $total_subscribers) * 100 : 0; ?>%"></div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span>All Time</span>
                                <strong><?php echo $total_subscribers; ?></strong>
                            </div>
                            <div class="progress">
                                <div class="progress-bar bg-primary" style="width: 100%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Quick Stats</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-6 mb-3">
                                <p class="text-muted mb-1">Average per Day</p>
                                <h4 class="mb-0"><?php echo $total_subscribers > 0 ? round($total_subscribers / max(1, floor((time() - strtotime($subscribers[count($subscribers)-1]['subscribed_at'])) / (60 * 60 * 24)))) : 0; ?></h4>
                            </div>
                            <div class="col-6 mb-3">
                                <p class="text-muted mb-1">Total Subscribers</p>
                                <h4 class="mb-0"><?php echo $total_subscribers; ?></h4>
                            </div>
                        </div>
                        <hr>
                        <p class="text-muted small mb-0">
                            <strong>First Subscriber:</strong><br>
                            <?php echo !empty($subscribers) ? date('M d, Y', strtotime($subscribers[count($subscribers)-1]['subscribed_at'])) : 'N/A'; ?>
                        </p>
                        <p class="text-muted small mt-2 mb-0">
                            <strong>Latest Subscriber:</strong><br>
                            <?php echo !empty($subscribers) ? date('M d, Y', strtotime($subscribers[0]['subscribed_at'])) : 'N/A'; ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Send Newsletter Modal -->
<div class="modal fade" id="sendNewsletterModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Send Newsletter</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="send-newsletter">

                    <div class="mb-3">
                        <label for="subject" class="form-label">Subject</label>
                        <input type="text" class="form-control" id="subject" name="subject" placeholder="Newsletter subject" required>
                    </div>

                    <div class="mb-3">
                        <label for="message" class="form-label">Message</label>
                        <textarea class="form-control" id="message" name="message" rows="8" placeholder="Newsletter content" required></textarea>
                        <small class="text-muted">HTML tags are supported</small>
                    </div>

                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        This newsletter will be sent to <strong><?php echo $total_subscribers; ?></strong> subscribers.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane me-2"></i>Send Newsletter
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Select all checkbox
    const selectAllCheckbox = document.getElementById('selectAll');
    const subscriberCheckboxes = document.querySelectorAll('.subscriber-checkbox');
    const selectedCountSpan = document.getElementById('selectedCount');

    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            subscriberCheckboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            updateSelectedCount();
        });
    }

    subscriberCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateSelectedCount);
    });

    function updateSelectedCount() {
        const checked = document.querySelectorAll('.subscriber-checkbox:checked').length;
        if (selectedCountSpan) {
            selectedCountSpan.textContent = checked;
        }
    }
});
</script>

<?php include '../includes/footer.php'; ?>
