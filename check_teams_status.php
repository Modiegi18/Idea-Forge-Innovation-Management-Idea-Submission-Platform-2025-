<?php
require_once 'config.php';

if (!isLoggedIn()) {
    die("Please login first");
}

echo "<h2>Teams Integration Diagnostic</h2>";

$userId = $_SESSION['user_id'];

// Check database
$sql = "SELECT * FROM teams_integration WHERE user_id = ? AND is_active = 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $integration = $result->fetch_assoc();
    echo "<h3>✅ Integration Found</h3>";
    echo "<p><strong>Integration ID:</strong> " . $integration['integration_id'] . "</p>";
    echo "<p><strong>Teams Email:</strong> " . htmlspecialchars($integration['teams_email']) . "</p>";
    echo "<p><strong>Teams Name:</strong> " . htmlspecialchars($integration['teams_name']) . "</p>";
    echo "<p><strong>Webhook URL:</strong> " . htmlspecialchars(substr($integration['webhook_url'], 0, 50)) . "...</p>";
    echo "<p><strong>Is Active:</strong> " . ($integration['is_active'] ? 'Yes' : 'No') . "</p>";
    echo "<p><strong>Created:</strong> " . $integration['created_at'] . "</p>";
    
    // Test if webhook is valid
    echo "<h3>🧪 Testing Webhook Format</h3>";
    $webhookUrl = $integration['webhook_url'];
    
    if (strpos($webhookUrl, 'https://') === 0) {
        echo "<p>✅ URL starts with https://</p>";
    } else {
        echo "<p>❌ URL does NOT start with https://</p>";
    }
    
    if (strpos($webhookUrl, 'webhook.office.com') !== false) {
        echo "<p>✅ URL contains webhook.office.com</p>";
    } else {
        echo "<p>⚠️ URL does NOT contain webhook.office.com (might be custom endpoint)</p>";
    }
    
    echo "<h3>🔧 Actions</h3>";
    echo "<form method='POST' action='fix_teams.php'>";
    echo "<button type='submit' name='action' value='force_disconnect'>Force Disconnect</button>";
    echo "</form>";
    
} else {
    echo "<h3>❌ No Integration Found</h3>";
    echo "<p>User ID: $userId has no active Teams integration in database.</p>";
}
?>