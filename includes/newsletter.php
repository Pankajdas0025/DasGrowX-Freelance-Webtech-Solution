<?php
/**
 * DasgrowX - Newsletter Handler
 * AJAX endpoint for newsletter subscriptions
 */

require_once 'config.php';
require_once 'db_functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) ? sanitize_input($_POST['email']) : '';

    if (empty($email)) {
        echo json_encode(['success' => false, 'message' => 'Email is required']);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Invalid email format']);
        exit;
    }

    if (subscribe_newsletter($email)) {
        echo json_encode(['success' => true, 'message' => 'Subscribed successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Already subscribed or error occurred']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>
