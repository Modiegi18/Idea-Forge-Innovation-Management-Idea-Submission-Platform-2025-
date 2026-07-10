<?php
require_once 'config.php';

// Check if user is logged in
if (isLoggedIn()) {
    // Create logout notification
    createNotification(
        $_SESSION['user_id'],
        'logout',
        'See you soon!',
        'You have successfully logged out of IdeaForge.'
    );
}

// Destroy all session data
session_unset();
session_destroy();

// Start a new session to show logout message
session_start();
$_SESSION['logout_message'] = 'You have been successfully logged out.';

// Redirect to login page
redirect('auth.html');
?>