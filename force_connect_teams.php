<?php
require_once 'config.php';

if (!isLoggedIn()) {
    die("Please login first");
}

// PASTE YOUR NEW WEBHOOK URL HERE (from test_new_webhook.php)
$newWebhookUrl = "https://ideaforge936.webhook.office.com/webhookb2/35e3abf4-4e2d-4fdf-ad69-a41a5681c2fd@daa62ed9-01b2-4eee-87b2-d418fc599521/IncomingWebhook/b9df99b348264dc8b9d002375f218cf9/f2a3ef18-0968-482e-8a59-06f4a93717dd/V2Rmedp0keyIyaYg6b97gNVsesjjmmrHsXoSuejqUoQlY1";

$userId = $_SESSION['user_id'];
$userData = getUserData($userId);

// Delete old integration
$deleteSql = "DELETE FROM teams_integration WHERE user_id = ?";
$deleteStmt = $conn->prepare($deleteSql);
$deleteStmt->bind_param("i", $userId);
$deleteStmt->execute();

// Insert new integration
$sql = "INSERT INTO teams_integration (user_id, teams_email, teams_name, webhook_url, is_active, created_at) 
        VALUES (?, ?, ?, ?, 1, NOW())";
$stmt = $conn->prepare($sql);
$fullName = $userData['first_name'] . ' ' . $userData['last_name'];
$stmt->bind_param("isss", $userId, $userData['email'], $fullName, $newWebhookUrl);

if ($stmt->execute()) {
    echo "<h2>✅ Teams Integration Manually Connected!</h2>";
    echo "<p>Webhook URL: " . htmlspecialchars(substr($newWebhookUrl, 0, 50)) . "...</p>";
    echo "<p><a href='teams.php'>← Go to Teams Page</a></p>";
    
    // Send test notification
    $testPayload = json_encode([
        '@type' => 'MessageCard',
        '@context' => 'http://schema.org/extensions',
        'summary' => 'Manual Connection Test',
        'text' => '🎉 IdeaForge has been manually connected to Teams!'
    ]);
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $newWebhookUrl);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $testPayload);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_exec($ch);
    curl_close($ch);
    
    echo "<p>✅ Test notification sent to Teams!</p>";
} else {
    echo "<h2>❌ Failed to connect</h2>";
    echo "<p>Error: " . $conn->error . "</p>";
}
?>