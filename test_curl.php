<?php
echo "<h2>cURL Diagnostic Test</h2>";

// Check if cURL is enabled
if (!function_exists('curl_init')) {
    echo "<p style='color: red;'>❌ cURL is NOT enabled in PHP!</p>";
    echo "<p>You need to enable cURL in php.ini</p>";
    exit;
}

echo "<p style='color: green;'>✅ cURL is enabled</p>";

// Test basic internet connectivity
echo "<h3>Testing Internet Connection:</h3>";
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://www.google.com");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

if ($error) {
    echo "<p style='color: red;'>❌ Internet test failed: $error</p>";
} else {
    echo "<p style='color: green;'>✅ Internet connection works (HTTP $httpCode)</p>";
}

// Test Teams webhook
echo "<h3>Testing Teams Webhook:</h3>";
$webhookUrl = "https://ideaforge936.webhook.office.com/webhookb2/35e88ae1-a507-422b-9d76-77b4d54efa54@b14d86f1-83ba-4b51-a207-6b8c37f9d67f/IncomingWebhook/7f01fcd6c54c41f499bf6b98eca7cc10/66c4d4c3-15bf-41cd-8e4e-8ed5f6b6b06a";

$payload = json_encode([
    '@type' => 'MessageCard',
    '@context' => 'http://schema.org/extensions',
    'summary' => 'Test',
    'text' => 'This is a test message from PHP cURL'
]);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $webhookUrl);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_VERBOSE, true);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
$info = curl_getinfo($ch);

echo "<pre>";
echo "HTTP Code: $httpCode\n";
echo "Error: " . ($error ? $error : "None") . "\n";
echo "Response: $response\n";
echo "\nFull Info:\n";
print_r($info);
echo "</pre>";

curl_close($ch);

if ($httpCode == 200) {
    echo "<p style='color: green;'>✅ Webhook test SUCCESS! Check your Teams channel.</p>";
} else {
    echo "<p style='color: red;'>❌ Webhook test FAILED</p>";
}
?>
```

**Upload this file and visit:** `http://localhost/ideaforge2/test_curl.php`

**Take a screenshot** of the results and share it with me.

---

## 🔧 Quick Fix: Enable cURL in XAMPP

If the test shows cURL is disabled:

1. **Open XAMPP Control Panel**
2. **Click "Config"** next to Apache
3. **Select "PHP (php.ini)"**
4. **Find this line:**
```
   ;extension=curl
```
5. **Remove the semicolon** to make it:
```
   extension=curl
```
6. **Save and restart Apache**

---

## 🔥 Alternative Fix: Update Your Webhook URL

The URL in your screenshot looks incomplete. Make sure you copy the **FULL webhook URL** from Teams - it should be very long, like:
```
https://[something].webhook.office.com/webhookb2/[GUID]@[GUID]/IncomingWebhook/[GUID]/[GUID]