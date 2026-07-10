<?php
header('Content-Type: application/json');

$webhookUrl = $_GET['url'] ?? '';

if (empty($webhookUrl)) {
    echo json_encode(['success' => false, 'message' => 'No webhook URL provided']);
    exit;
}

if (!function_exists('curl_init')) {
    echo json_encode(['success' => false, 'message' => 'cURL is not enabled in PHP']);
    exit;
}

$payload = json_encode([
    '@type' => 'MessageCard',
    '@context' => 'http://schema.org/extensions',
    'summary' => 'Test from Debug Script',
    'text' => '🔧 This is a test message from the IdeaForge debug script. If you see this, your webhook works!'
]);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $webhookUrl);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

if ($error) {
    echo json_encode(['success' => false, 'message' => 'Connection error: ' . $error]);
} elseif ($httpCode !== 200) {
    echo json_encode(['success' => false, 'message' => "HTTP error: $httpCode. Response: $response"]);
} else {
    echo json_encode(['success' => true, 'message' => 'Webhook test successful! Check your Teams channel.']);
}
?>