<?php
// REPLACE THIS with your NEW webhook URL from Teams
$newWebhookUrl = "https://ideaforge936.webhook.office.com/webhookb2/35e3abf4-4e2d-4fdf-ad69-a41a5681c2fd@daa62ed9-01b2-4eee-87b2-d418fc599521/IncomingWebhook/b9df99b348264dc8b9d002375f218cf9/f2a3ef18-0968-482e-8a59-06f4a93717dd/V2Rmedp0keyIyaYg6b97gNVsesjjmmrHsXoSuejqUoQlY1w";

$payload = json_encode([
    '@type' => 'MessageCard',
    '@context' => 'http://schema.org/extensions',
    'summary' => 'Direct Test',
    'text' => '🎉 If you see this in Teams, your NEW webhook works!'
]);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $newWebhookUrl);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

echo "<h2>New Webhook Test</h2>";
echo "<p><strong>HTTP Code:</strong> $httpCode</p>";
echo "<p><strong>Error:</strong> " . ($error ? $error : "None") . "</p>";
echo "<p><strong>Response:</strong> $response</p>";

if ($httpCode == 200) {
    echo "<h3 style='color: green;'>✅ SUCCESS! Check your Teams channel for the test message.</h3>";
    echo "<p>Now you can use this webhook URL in IdeaForge!</p>";
} else {
    echo "<h3 style='color: red;'>❌ FAILED - This webhook doesn't work either.</h3>";
}
?>