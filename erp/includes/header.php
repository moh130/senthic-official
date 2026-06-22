<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// The absolute URL to the login page
$login_url = '/senthic-official/erp/login.php';

// Get the requested URL
$current_url = $_SERVER['PHP_SELF'];

// Redirect to login page if admin is not logged in and the current page is not the login page itself
if (!isset($_SESSION['admin_id']) && strpos($current_url, 'login.php') === false) {
    header('Location: ' . $login_url);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERP Dashboard</title>
    <link rel="stylesheet" href="/senthic-official/erp/assets/css/style.css?v=1.3">
    <link rel="stylesheet" href="/senthic-official/erp/assets/css/theme.css?v=1.1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
    <button class="mobile-menu-toggle"><i class="fas fa-bars"></i></button>
    <div class="sidebar-overlay"></div>

    <div class="dashboard-container">
        <?php include 'sidebar.php'; ?>
        <main class="main-content">
            <!-- Page content starts here -->