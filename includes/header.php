<?php
/**
 * DasgrowX - Header Include
 * Navigation and Meta Tags
 */

// Get current page for active nav
$currentPage = basename(htmlspecialchars($_SERVER['PHP_SELF']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo SITE_DESC; ?>">
    <meta name="keywords" content="web development, SEO, startup, digital agency, mentorship">
    <meta name="author" content="DasgrowX">
    <meta property="og:title" content="<?php echo SITE_NAME; ?>">
    <meta property="og:description" content="<?php echo SITE_DESC; ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo SITE_URL; ?>">

    <title><?php echo isset($page_title) ? $page_title . ' | ' . SITE_NAME : SITE_NAME; ?></title>

    <!-- Bootstrap CSS -->

    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/bootstrap.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Global CSS -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">

    <!-- Additional CSS (if needed) -->
    <?php if (isset($additional_css)) { echo $additional_css; } ?>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-light p-4">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?php echo SITE_URL; ?>">
                <i class="fas fa-rocket"></i> DasgrowX
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page == 'index.php' ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page == 'about.php' ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>/pages/about.php">About</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="servicesDropdown" role="button" data-bs-toggle="dropdown">Services<span class="caret"></span></a>
                        <ul class="dropdown-menu" aria-labelledby="servicesDropdown">
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/pages/services.php?category=web-development">Web Development</a></li>
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/pages/services.php?category=seo">SEO & Ranking</a></li>
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/pages/services.php?category=startup">Startup Launch</a></li>
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/pages/services.php?category=ui-ux">UI/UX Design</a></li>
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/pages/services.php?category=maintenance">Maintenance & Support</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page == 'packages.php' ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>/pages/packages.php">Packages</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page == 'portfolio.php' ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>/pages/portfolio.php">Portfolio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page == 'blog.php' ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>/pages/blog.php">Blog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page == 'mentorship.php' ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>/pages/mentorship.php">Mentorship</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page == 'contact.php' ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>/pages/contact.php">Contact</a>
                    </li>
                    <li class="nav-item">
                        <?php if (is_logged_in()) { ?>
                            <div class="dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-user-circle"></i> <?php echo substr($_SESSION['user_name'], 0, 10); ?>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                    <?php if (check_role('admin')) { ?>
                                        <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/admin/dashboard.php">Admin Dashboard</a></li>
                                    <?php } else { ?>
                                        <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/client/dashboard.php">My Dashboard</a></li>
                                    <?php } ?>
                                    <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/pages/profile.php">Profile</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/pages/logout.php">Logout</a></li>
                                </ul>
                            </div>
                        <?php } else { ?>
                            <a class="nav-link" href="<?php echo SITE_URL; ?>/pages/login.php">Login</a>
                        <?php } ?>
                    </li>
                    <?php if (!is_logged_in()) { ?>
                        <li class="nav-item">
                            <a class="nav-link btn btn-primary btn-sm text-white ms-2" href="<?php echo SITE_URL; ?>/pages/signup.php">Sign Up</a>
                        </li>
                    <?php } ?>
                </ul>
            </div>
        </div>
    </nav>

