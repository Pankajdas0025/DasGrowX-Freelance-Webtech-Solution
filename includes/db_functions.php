<?php
/**
 * DasgrowX - Database Functions
 * Reusable database operations
 */

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Correct path (server path, not URL)
require __DIR__ . '/../PHPMailer/src/PHPMailer.php';
require __DIR__ . '/../PHPMailer/src/SMTP.php';
require __DIR__ . '/../PHPMailer/src/Exception.php';

// Get all users
function get_all_users() {
    global $conn;
    $result = $conn->query("SELECT * FROM users ORDER BY created_at DESC");
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Get user by ID
function get_user_by_id($user_id) {
    global $conn;
    $user_id = sanitize_input($user_id);
    $result = $conn->query("SELECT * FROM users WHERE id = '$user_id' LIMIT 1");
    return $result->fetch_assoc();
}

// Get user by email
function get_user_by_email($email) {
    global $conn;
    $email = sanitize_input($email);
    $result = $conn->query("SELECT * FROM users WHERE email = '$email' LIMIT 1");
    return $result->fetch_assoc();
}

// Create user
function create_user($name, $email, $password, $role = 'client') {
    global $conn;
    $name = sanitize_input($name);
    $email = sanitize_input($email);
    $password_hash = hash_password($password);
    $created_at = date('Y-m-d H:i:s');

    $stmt = $conn->prepare("INSERT INTO users (name, email, password, role, created_at) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $email, $password_hash, $role, $created_at);

    if ($stmt->execute()) {
        return $conn->insert_id;
    }
    return false;
}

// Update user
function update_user($user_id, $data) {
    global $conn;
    $user_id = sanitize_input($user_id);

    $set_clause = [];
    foreach ($data as $key => $value) {
        $value = sanitize_input($value);
        $set_clause[] = "$key = '$value'";
    }

    $set_string = implode(", ", $set_clause);
    return $conn->query("UPDATE users SET $set_string WHERE id = '$user_id'");
}

// Delete user
function delete_user($user_id) {
    global $conn;
    $user_id = sanitize_input($user_id);
    return $conn->query("DELETE FROM users WHERE id = '$user_id'");
}

// Get all blogs
function get_all_blogs($limit = null) {
    global $conn;
    $query = "SELECT * FROM blogs WHERE status = 'published' ORDER BY created_at DESC";
    if ($limit) {
        $query .= " LIMIT $limit";
    }
    $result = $conn->query($query);
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Get blog by ID
function get_blog_by_id($blog_id) {
    global $conn;
    $blog_id = sanitize_input($blog_id);
    $result = $conn->query("SELECT * FROM blogs WHERE id = '$blog_id' LIMIT 1");
    return $result->fetch_assoc();
}

// Get blogs by category
function get_blogs_by_category($category) {
    global $conn;
    $category = sanitize_input($category);
    $result = $conn->query("SELECT * FROM blogs WHERE category = '$category' AND status = 'published' ORDER BY created_at DESC");
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Create blog
function create_blog($title, $content, $category, $author_id, $featured_image = 'default.jpg') {
    global $conn;
    $title = sanitize_input($title);
    $content = sanitize_input($content);
    $category = sanitize_input($category);
    $author_id = sanitize_input($author_id);
    $featured_image = sanitize_input($featured_image);
    //change image name to unique name based on timestamp and original extension
    if ($featured_image !== 'default.jpg' && isset($featured_image)) {
        $extension = pathinfo($_FILES['featured_image']['name'], PATHINFO_EXTENSION);
        $featured_image = time() . "." . $extension;
    }
    $created_at = date('Y-m-d H:i:s');
    $status = 'published';
    $stmt = $conn->prepare("INSERT INTO blogs (title, content, category, author_id, featured_image, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $title, $content, $category, $author_id, $featured_image, $status, $created_at);

    if ($stmt->execute()) {
        // move uploaded image to uploads folder if it's not default.jpg
        if ($featured_image !== 'default.jpg' && isset($_FILES['featured_image'])) {
            $upload_dir = __DIR__ . '/../uploads/';
            $tmp_name = $_FILES['featured_image']['tmp_name'];
            move_uploaded_file($tmp_name, $upload_dir . $featured_image);
        }
        return $conn->insert_id;
    }
    return false;
}

// Update blog
function update_blog($blog_id, $data) {
    global $conn;
    $blog_id = sanitize_input($blog_id);

    $set_clause = [];
    foreach ($data as $key => $value) {
        $value = sanitize_input($value);
        //check if key is featured_image and value is not default.jpg, then change image name to unique name based on timestamp and original extension
        if ($key === 'featured_image' && $value !== 'default.jpg' && isset($_FILES['featured_image'])) {
            $extension = pathinfo($_FILES['featured_image']['name'], PATHINFO_EXTENSION);
            $value = time() . "." . $extension;
            // move uploaded image to uploads folder
            $upload_dir = __DIR__ . '/../uploads/';
            $tmp_name = $_FILES['featured_image']['tmp_name'];
            //delete old image if not default.jpg
            $old_blog = get_blog_by_id($blog_id);
            if ($old_blog && $old_blog['featured_image'] !== 'default.jpg') {
                unlink($upload_dir . $old_blog['featured_image']);
            }
            move_uploaded_file($tmp_name, $upload_dir . $value);
        }

        $set_clause[] = "$key = '$value'";
    }

    $set_string = implode(", ", $set_clause);
    return $conn->query("UPDATE blogs SET $set_string WHERE id = '$blog_id'");
}

// Delete blog
function delete_blog($blog_id) {
    global $conn;
    // sanitize input
    $blog_id = sanitize_input($blog_id);
    // get blog data FIRST
    $blog = get_blog_by_id($blog_id);
    // delete image if exists and not default
    if ($blog && !empty($blog['featured_image']) && $blog['featured_image'] !== 'default.jpg') {
        $file_path = __DIR__ . '/../uploads/' . $blog['featured_image'];
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }
    // now delete from database
    return $conn->query("DELETE FROM blogs WHERE id = '$blog_id'");
}


// Get all portfolio projects
function get_all_projects($limit = null) {
    global $conn;
    $query = "SELECT * FROM portfolio_projects ORDER BY created_at DESC";
    if ($limit) {
        $query .= " LIMIT $limit";
    }
    $result = $conn->query($query);
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Get project by ID
function get_project_by_id($project_id) {
    global $conn;
    $project_id = sanitize_input($project_id);
    $result = $conn->query("SELECT * FROM portfolio_projects WHERE id = '$project_id' LIMIT 1");
    return $result->fetch_assoc();
}

// Get projects by category
function get_projects_by_category($category) {
    global $conn;
    $category = sanitize_input($category);
    $result = $conn->query("SELECT * FROM portfolio_projects WHERE category = '$category' ORDER BY created_at DESC");
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Create project
function create_project($title, $description, $category, $image, $tech_stack, $live_link) {
    global $conn;
    $title = sanitize_input($title);
    $description = sanitize_input($description);
    $category = sanitize_input($category);
    $tech_stack = sanitize_input($tech_stack);
    $live_link = sanitize_input($live_link);
    $created_at = date('Y-m-d H:i:s');

    $stmt = $conn->prepare("INSERT INTO portfolio_projects (title, description, category, image, tech_stack, live_link, created_at) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $title, $description, $category, $image, $tech_stack, $live_link, $created_at);

    if ($stmt->execute()) {
        return $conn->insert_id;
    }
    return false;
}

// Get all contacts/leads
function get_all_leads() {
    global $conn;
    $result = $conn->query("SELECT * FROM contacts ORDER BY created_at DESC");
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Create contact/lead
function create_contact($name, $email, $phone, $message, $subject = null) {
    global $conn;
    $name = sanitize_input($name);
    $email = sanitize_input($email);
    $phone = sanitize_input($phone);
    $message = sanitize_input($message);
    $subject = sanitize_input($subject);
    $created_at = date('Y-m-d H:i:s');
    $status = 'new';

    $stmt = $conn->prepare("INSERT INTO contacts (name, email, phone, subject, message, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $name, $email, $phone, $subject, $message, $status, $created_at);

    if ($stmt->execute()) {
        return $conn->insert_id;
    }
    return false;
}

// Update contact status
function update_contact_status($contact_id, $status) {
    global $conn;
    $contact_id = sanitize_input($contact_id);
    $status = sanitize_input($status);
    return $conn->query("UPDATE contacts SET status = '$status' WHERE id = '$contact_id'");
}

// Get all mentorship applications
function get_all_mentorship_apps() {
    global $conn;
    $result = $conn->query("SELECT * FROM mentorship_applications ORDER BY created_at DESC");
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Create mentorship application
function create_mentorship_app($name, $email, $phone, $experience, $goals, $availability) {
    global $conn;
    $name = sanitize_input($name);
    $email = sanitize_input($email);
    $phone = sanitize_input($phone);
    $experience = sanitize_input($experience);
    $goals = sanitize_input($goals);
    $availability = sanitize_input($availability);
    $created_at = date('Y-m-d H:i:s');
    $status = 'pending';

    $stmt = $conn->prepare("INSERT INTO mentorship_applications (name, email, phone, experience, goals, availability, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssss", $name, $email, $phone, $experience, $goals, $availability, $status, $created_at);

    if ($stmt->execute()) {
        return $conn->insert_id;
    }
    return false;
}

// Update mentorship application status
function update_mentorship_status($app_id, $status) {
    global $conn;
    $app_id = sanitize_input($app_id);
    $status = sanitize_input($status);
    return $conn->query("UPDATE mentorship_applications SET status = '$status' WHERE id = '$app_id'");
}

// Get all project requests
function get_all_project_requests() {
    global $conn;
    $result = $conn->query("SELECT pr.*, u.name as user_name, u.email FROM project_requests pr JOIN users u ON pr.user_id = u.id ORDER BY pr.created_at DESC");
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Get project requests by user
function get_project_requests_by_user($user_id) {
    global $conn;
    $user_id = sanitize_input($user_id);
    $result = $conn->query("SELECT * FROM project_requests WHERE user_id = '$user_id' ORDER BY created_at DESC");
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Create project request
function create_project_request($user_id, $title, $description, $budget, $deadline) {
    global $conn;
    $user_id = sanitize_input($user_id);
    $title = sanitize_input($title);
    $description = sanitize_input($description);
    $budget = sanitize_input($budget);
    $deadline = sanitize_input($deadline);
    $created_at = date('Y-m-d H:i:s');
    $status = 'pending';

    $stmt = $conn->prepare("INSERT INTO project_requests (user_id, title, description, budget, deadline, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $user_id, $title, $description, $budget, $deadline, $status, $created_at);

    if ($stmt->execute()) {
        return $conn->insert_id;
    }
    return false;
}

// Update project request status
function update_project_request_status($request_id, $status) {
    global $conn;
    $request_id = sanitize_input($request_id);
    $status = sanitize_input($status);
    return $conn->query("UPDATE project_requests SET status = '$status' WHERE id = '$request_id'");
}

// Get newsletter subscribers
function get_newsletter_subscribers() {
    global $conn;
    $result = $conn->query("SELECT * FROM newsletter_subscribers ORDER BY subscribed_at DESC");
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Subscribe to newsletter
function subscribe_newsletter($email) {
    global $conn;
    $email = sanitize_input($email);

    // Check if already subscribed
    $check = $conn->query("SELECT * FROM newsletter_subscribers WHERE email = '$email'");
    if ($check->num_rows > 0) {
        return false; // Already subscribed
    }

    $subscribed_at = date('Y-m-d H:i:s');
    $stmt = $conn->prepare("INSERT INTO newsletter_subscribers (email, subscribed_at) VALUES (?, ?)");
    $stmt->bind_param("ss", $email, $subscribed_at);

    return $stmt->execute();
}

// Count function for dashboard
function count_records($table) {
    global $conn;
    $result = $conn->query("SELECT COUNT(*) as count FROM $table");
    $row = $result->fetch_assoc();
    return $row['count'];
}

// Update user profile
function update_user_profile($user_id, $data) {
    global $conn;
    $user_id = sanitize_input($user_id);

    $set_clause = [];
    foreach ($data as $key => $value) {
        $value = sanitize_input($value);
        $set_clause[] = "`$key` = '$value'";
    }

    $set_string = implode(", ", $set_clause);
    $updated_at = date('Y-m-d H:i:s');
    return $conn->query("UPDATE users SET $set_string, updated_at = '$updated_at' WHERE id = '$user_id'");
}

// Change user password
function change_user_password($user_id, $new_password) {
    global $conn;
    $user_id = sanitize_input($user_id);
    $password_hash = hash_password($new_password);
    $updated_at = date('Y-m-d H:i:s');

    $stmt = $conn->prepare("UPDATE users SET password = ?, updated_at = ? WHERE id = ?");
    $stmt->bind_param("ssi", $password_hash, $updated_at, $user_id);

    return $stmt->execute();
}

// Get all portfolio projects (admin version) =========================================================================
function get_all_portfolio_projects($limit = null) {
    global $conn;
    $query = "SELECT * FROM portfolio_projects ORDER BY created_at DESC";
    if ($limit) {
        $query .= " LIMIT $limit";
    }
    $result = $conn->query($query);
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Get portfolio project by ID
function get_portfolio_project_by_id($project_id) {
    global $conn;
    $project_id = sanitize_input($project_id);
    $result = $conn->query("SELECT * FROM portfolio_projects WHERE id = '$project_id' LIMIT 1");
    return $result->fetch_assoc();
}

// Create portfolio project
function create_portfolio_project($title, $description, $category, $tech_stack, $live_link, $github_link, $status = 'completed' , $image = 'default_project.png') {
    global $conn;
    $title = sanitize_input($title);
    $description = sanitize_input($description);
    $category = sanitize_input($category);
    $tech_stack = sanitize_input($tech_stack);
    $live_link = sanitize_input($live_link);
    $github_link = sanitize_input($github_link);
    $status = sanitize_input($status);
    $image = sanitize_input($image);
    //change image name to unique name based on timestamp and original extension
    if ($image !== 'default_project.png' && isset($image)) {
        $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image = time() . "." . $extension;
    }
    $created_at = date('Y-m-d H:i:s');
    $stmt = $conn->prepare("INSERT INTO portfolio_projects (title, description, category, tech_stack, live_link, github_link, status, image, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssss", $title, $description, $category, $tech_stack, $live_link, $github_link, $status, $image, $created_at);

    if ($stmt->execute()) {

        // move uploaded image to uploads folder if it's not default.png
        if ($image !== 'default_project.png' && isset($_FILES['image'])) {
            $upload_dir = __DIR__ . '/../uploads/';
            $tmp_name = $_FILES['image']['tmp_name'];
            move_uploaded_file($tmp_name, $upload_dir . $image);
        }
        return $conn->insert_id;
    }
    return false;
}

// Update portfolio project
function update_portfolio_project($project_id, $data) {
    global $conn;
    $project_id = sanitize_input($project_id);

    $set_clause = [];
    foreach ($data as $key => $value) {
        $value = sanitize_input($value);
                //check if key is image and value is not default.png, then change image name to unique name based on timestamp and original extension
        if ($key === 'image' && $value !== 'default_project.png' && isset($_FILES['image'])) {
            $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $value = time() . "." . $extension;
            // move uploaded image to uploads folder
            $upload_dir = __DIR__ . '/../uploads/';
            $tmp_name = $_FILES['image']['tmp_name'];
            //delete old image if not default.png
            $old_project = get_portfolio_project_by_id($project_id);
            if ($old_project && $old_project['image'] !== 'default_project.png') {
                unlink($upload_dir . $old_project['image']);
            }
            move_uploaded_file($tmp_name, $upload_dir . $value);
        }

        $set_clause[] = "`$key` = '$value'";
    }

    $set_string = implode(", ", $set_clause);
    $updated_at = date('Y-m-d H:i:s');
    return $conn->query("UPDATE portfolio_projects SET $set_string, updated_at = '$updated_at' WHERE id = '$project_id'");
}

function delete_portfolio_project($project_id) {
    global $conn;
    // sanitize
    $project_id = sanitize_input($project_id);
    // get project details FIRST
    $project = get_portfolio_project_by_id($project_id);
    // delete image if exists and not default
    if ($project && !empty($project['image']) && $project['image'] !== 'default_project.png') {
        $file_path = __DIR__ . '/../uploads/' . $project['image'];
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }
    return $conn->query("DELETE FROM portfolio_projects WHERE id = '$project_id'");
}

// Get mentorship application by ID
function get_mentorship_app_by_id($app_id) {
    global $conn;
    $app_id = sanitize_input($app_id);
    $result = $conn->query("SELECT * FROM mentorship_applications WHERE id = '$app_id' LIMIT 1");
    return $result->fetch_assoc();
}

function send_email($to, $subject, $email_body)
{
    $mail = new PHPMailer(true);
    try {
        // SMTP Config
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = MAIL_USER;
        $mail->Password = MAIL_PASS;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        // Email Setup
        $mail->setFrom(MAIL_FROM, SITE_NAME);
        $mail->addAddress($to);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $email_body;
        $mail->send();
        return true;

    } catch (Exception $e) {
        // Show error (important for debugging)
        // echo "Mailer Error: " . $mail->ErrorInfo;
        return false;
    }
}


// Get current user from session
// function get_current_user() {
//     if (!is_logged_in()) {
//         return null;
//     }
//     $user_id = sanitize_input($_SESSION['user_id']);
//     return get_user_by_id($user_id);
// }
?>
