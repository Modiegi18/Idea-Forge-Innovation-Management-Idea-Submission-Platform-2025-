<?php
// IdeaForge - Main Entry Point
// Redirect to welcome page for new users or dashboard for logged-in users

session_start();

// Check if user is already logged in
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    // User is logged in, redirect to dashboard
    header('Location: dashboard.php');
    exit;
}

// User is not logged in, redirect to welcome page
header('Location: welcome.html');
exit;
?>