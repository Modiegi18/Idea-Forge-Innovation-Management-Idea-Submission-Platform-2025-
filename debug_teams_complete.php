<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Teams Integration Debug</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1200px; margin: 50px auto; padding: 20px; }
        .test-section { background: #f5f5f5; padding: 20px; margin: 20px 0; border-radius: 8px; }
        .success { color: #10b981; font-weight: bold; }
        .error { color: #ef4444; font-weight: bold; }
        .info { color: #3b82f6; }
        pre { background: #fff; padding: 15px; border-radius: 4px; overflow-x: auto; }
        button { background: #3b82f6; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; margin: 5px; }
        button:hover { background: #2563eb; }
    </style>
</head>
<body>
    <h1>🔧 Teams Integration Complete Diagnostic</h1>
    
    <!-- Test 1: PHP Configuration -->
    <div class="test-section">
        <h2>Test 1: PHP Configuration</h2>
        <?php
        echo "<p><strong>PHP Version:</strong> " . phpversion() . "</p>";
        echo "<p><strong>Session Status:</strong> ";
        if (session_status() === PHP_SESSION_ACTIVE) {
            echo "<span class='success'>✓ Active</span>";
        } else {
            echo "<span class='error'>✗ Not Active</span>";
        }
        echo "</p>";
        
        echo "<p><strong>cURL Enabled:</strong> ";
        if (function_exists('curl_init')) {
            echo "<span class='success'>✓ Yes</span>";
        } else {
            echo "<span class='error'>✗ No - YOU NEED TO ENABLE CURL!</span>";
        }
        echo "</p>";
        
        echo "<p><strong>Error Reporting:</strong> " . error_reporting() . "</p>";
        ?>
    </div>
    
    <!-- Test 2: File Accessibility -->
    <div class="test-section">
        <h2>Test 2: File Accessibility</h2>
        <?php
        $filesToCheck = [
            'teams_handler.php',
            'config.php',
            'notifications.php'
        ];
        
        foreach ($filesToCheck as $file) {
            echo "<p><strong>$file:</strong> ";
            if (file_exists($file)) {
                echo "<span class='success'>✓ Exists</span>";
                if (is_readable($file)) {
                    echo " <span class='success'>✓ Readable</span>";
                } else {
                    echo " <span class='error'>✗ Not Readable</span>";
                }
            } else {
                echo "<span class='error'>✗ Does Not Exist</span>";
            }
            echo "</p>";
        }
        ?>
    </div>
    
    <!-- Test 3: Session & Authentication -->
    <div class="test-section">
        <h2>Test 3: Session & Authentication</h2>
        <?php
        echo "<p><strong>Session ID:</strong> " . session_id() . "</p>";
        echo "<p><strong>Session Data:</strong></p>";
        echo "<pre>" . print_r($_SESSION, true) . "</pre>";
        
        if (file_exists('config.php')) {
            require_once 'config.php';
            echo "<p><strong>isLoggedIn() Function:</strong> ";
            if (function_exists('isLoggedIn')) {
                echo "<span class='success'>✓ Exists</span>";
                echo " - Result: " . (isLoggedIn() ? "<span class='success'>TRUE (Logged In)</span>" : "<span class='error'>FALSE (Not Logged In)</span>");
            } else {
                echo "<span class='error'>✗ Function Not Found</span>";
            }
            echo "</p>";
        }
        ?>
    </div>
    
    <!-- Test 4: Database Connection -->
    <div class="test-section">
        <h2>Test 4: Database Connection</h2>
        <?php
        if (isset($conn)) {
            echo "<p class='success'>✓ Database connected</p>";
            
            // Check if teams_integration table exists
            $result = $conn->query("SHOW TABLES LIKE 'teams_integration'");
            if ($result->num_rows > 0) {
                echo "<p class='success'>✓ teams_integration table exists</p>";
                
                // Check if user has integration
                if (isset($_SESSION['user_id'])) {
                    $userId = $_SESSION['user_id'];
                    $stmt = $conn->prepare("SELECT * FROM teams_integration WHERE user_id = ?");
                    $stmt->bind_param("i", $userId);
                    $stmt->execute();
                    $integrationResult = $stmt->get_result();
                    
                    if ($integrationResult->num_rows > 0) {
                        $integration = $integrationResult->fetch_assoc();
                        echo "<p class='success'>✓ Integration found for user</p>";
                        echo "<pre>" . print_r($integration, true) . "</pre>";
                    } else {
                        echo "<p class='info'>ℹ No integration found for current user</p>";
                    }
                }
            } else {
                echo "<p class='error'>✗ teams_integration table does not exist</p>";
            }
        } else {
            echo "<p class='error'>✗ No database connection</p>";
        }
        ?>
    </div>
    
    <!-- Test 5: Direct Handler Test -->
    <div class="test-section">
        <h2>Test 5: Direct Handler Endpoint Test</h2>
        <p>This will test if teams_handler.php can be accessed directly:</p>
        
        <button onclick="testDirectAccess()">Test Direct Access</button>
        <button onclick="testWithAction()">Test with Action</button>
        
        <div id="directAccessResult" style="margin-top: 15px;"></div>
        
        <script>
        async function testDirectAccess() {
            const resultDiv = document.getElementById('directAccessResult');
            resultDiv.innerHTML = '<p class="info">Testing...</p>';
            
            try {
                const response = await fetch('teams_handler.php', {
                    method: 'GET'  // Intentionally wrong - should get "Method not allowed"
                });
                
                const text = await response.text();
                
                resultDiv.innerHTML = `
                    <h4>Direct Access Test Result:</h4>
                    <p><strong>Status:</strong> ${response.status} ${response.statusText}</p>
                    <p><strong>Response:</strong></p>
                    <pre>${text}</pre>
                `;
                
                if (response.status === 405) {
                    resultDiv.innerHTML += '<p class="success">✓ Handler is accessible (correctly rejecting GET requests)</p>';
                } else if (text.includes('This script is running')) {
                    resultDiv.innerHTML += '<p class="error">✗ die() statement is still in the file!</p>';
                } else {
                    resultDiv.innerHTML += '<p class="error">✗ Unexpected response - check above</p>';
                }
            } catch (error) {
                resultDiv.innerHTML = `<p class="error">✗ Network Error: ${error.message}</p>`;
            }
        }
        
        async function testWithAction() {
            const resultDiv = document.getElementById('directAccessResult');
            resultDiv.innerHTML = '<p class="info">Testing with action...</p>';
            
            const formData = new FormData();
            formData.append('action', 'test');
            
            try {
                const response = await fetch('teams_handler.php', {
                    method: 'POST',
                    body: formData
                });
                
                const text = await response.text();
                
                resultDiv.innerHTML = `
                    <h4>Handler Test Result (with action):</h4>
                    <p><strong>Status:</strong> ${response.status} ${response.statusText}</p>
                    <p><strong>Response:</strong></p>
                    <pre>${text}</pre>
                `;
                
                try {
                    const json = JSON.parse(text);
                    if (json.success !== undefined) {
                        resultDiv.innerHTML += '<p class="success">✓ Handler is working and returning JSON!</p>';
                    }
                } catch (e) {
                    if (text.includes('This script is running')) {
                        resultDiv.innerHTML += '<p class="error">✗ die() statement is STILL in the file!</p>';
                    } else {
                        resultDiv.innerHTML += '<p class="error">✗ Not valid JSON - PHP error?</p>';
                    }
                }
            } catch (error) {
                resultDiv.innerHTML = `<p class="error">✗ Network Error: ${error.message}</p>`;
            }
        }
        </script>
    </div>
    
    <!-- Test 6: Webhook URL Test -->
    <div class="test-section">
        <h2>Test 6: Test Your Webhook URL</h2>
        <input type="text" id="webhookUrlTest" placeholder="Paste your Teams webhook URL" style="width: 100%; padding: 10px; margin-bottom: 10px;">
        <button onclick="testWebhook()">Test Webhook</button>
        
        <div id="webhookResult" style="margin-top: 15px;"></div>
        
        <script>
        async function testWebhook() {
            const webhookUrl = document.getElementById('webhookUrlTest').value.trim();
            const resultDiv = document.getElementById('webhookResult');
            
            if (!webhookUrl) {
                resultDiv.innerHTML = '<p class="error">Please enter a webhook URL</p>';
                return;
            }
            
            resultDiv.innerHTML = '<p class="info">Testing webhook...</p>';
            
            try {
                const response = await fetch('test_webhook_direct.php?url=' + encodeURIComponent(webhookUrl));
                const result = await response.json();
                
                if (result.success) {
                    resultDiv.innerHTML = `<p class="success">✓ ${result.message}</p>`;
                } else {
                    resultDiv.innerHTML = `<p class="error">✗ ${result.message}</p>`;
                }
            } catch (error) {
                resultDiv.innerHTML = `<p class="error">✗ Error: ${error.message}</p>`;
            }
        }
        </script>
    </div>
    
    <!-- Test 7: Browser Console Check -->
    <div class="test-section">
        <h2>Test 7: Browser Console</h2>
        <p>Open your browser's Developer Console (F12) and click the button below:</p>
        <button onclick="logToConsole()">Log Debug Info to Console</button>
        
        <script>
        function logToConsole() {
            console.log('=== Teams Integration Debug Info ===');
            console.log('Current URL:', window.location.href);
            console.log('Document Ready:', document.readyState);
            
            // Test fetch to teams_handler.php
            console.log('Testing fetch to teams_handler.php...');
            
            fetch('teams_handler.php', {
                method: 'POST',
                body: new FormData()
            })
            .then(response => {
                console.log('Response Status:', response.status);
                console.log('Response OK:', response.ok);
                console.log('Response Headers:', [...response.headers.entries()]);
                return response.text();
            })
            .then(text => {
                console.log('Response Text:', text);
                try {
                    const json = JSON.parse(text);
                    console.log('Parsed JSON:', json);
                } catch (e) {
                    console.error('Failed to parse as JSON:', e);
                }
            })
            .catch(error => {
                console.error('Fetch Error:', error);
            });
            
            alert('Check your browser console (F12) for detailed debug information!');
        }
        </script>
    </div>
    
    <div class="test-section">
        <h2>📋 Summary & Next Steps</h2>
        <ol>
            <li>Review all test results above</li>
            <li>Check browser console (F12) for JavaScript errors</li>
            <li>Make sure teams_handler.php does NOT have die() statement at top</li>
            <li>Ensure you're logged in (Session test should show user_id)</li>
            <li>Verify cURL is enabled in PHP</li>
        </ol>
    </div>
</body>
</html>