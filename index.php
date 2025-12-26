<?php
// Redirect to login if not logged in, or to dashboard if logged in
include 'includes/db.php';
include 'includes/auth.php';

if (isLoggedIn()) {
    // User is already logged in, redirect to appropriate dashboard
    if (isAdmin()) {
        header('Location: admin_dashboard.php');
    } else {
        header('Location: dashboard.php');
    }
    exit();
} else {
    // User is not logged in, show the homepage
    include 'index.html';
}
?>

