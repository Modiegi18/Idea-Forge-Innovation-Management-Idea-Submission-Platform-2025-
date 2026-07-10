<?php
require_once 'config.php';

if (!isLoggedIn()) {
    die("Please login first");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $userId = $_SESSION['user_id'];
    
    if ($_POST['action'] === 'force_disconnect') {
        // Force delete the integration
        $sql = "DELETE FROM teams_integration WHERE user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        
        if ($stmt->execute()) {
            echo "<h2>✅ Teams Integration Removed</h2>";
            echo "<p>You can now go back to the Teams page and reconnect with a fresh webhook URL.</p>";
            echo "<a href='teams.php'>← Back to Teams Integration</a>";
        } else {
            echo "<h2>❌ Failed to Remove Integration</h2>";
            echo "<p>Error: " . $conn->error . "</p>";
        }
    }
}
?>
