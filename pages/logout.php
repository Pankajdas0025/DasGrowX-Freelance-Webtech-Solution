<?php
/**
 * DasgrowX - Logout Page
 * User session termination
 */

require_once '../includes/config.php';

// Destroy session
session_destroy();

// Redirect to home
header("Location: " . SITE_URL);
exit;
?>
