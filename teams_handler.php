<?php
// REMOVED THE die() STATEMENT THAT WAS CAUSING THE ERROR!

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once 'config.php';
require_once 'notifications.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$action = $_POST['action'] ?? '';
$userId = $_SESSION['user_id'];

switch($action) {
    case 'connect':
        handleTeamsConnection();
        break;
        
    case 'disconnect':
        handleTeamsDisconnection();
        break;
        
    case 'test':
        handleTeamsTest();
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}

function handleTeamsConnection() {
    global $conn, $userId;
    
    $webhookUrl = trim($_POST['webhook_url'] ?? '');
    
    // Validate webhook URL
    if (empty($webhookUrl)) {
        echo json_encode(['success' => false, 'message' => 'Webhook URL is required']);
        return;
    }
    
    if (!filter_var($webhookUrl, FILTER_VALIDATE_URL)) {
        echo json_encode(['success' => false, 'message' => 'Invalid webhook URL format']);
        return;
    }

    if (strpos($webhookUrl, 'webhook.office.com') === false && strpos($webhookUrl, 'logic.azure.com') === false) {
        echo json_encode(['success' => false, 'message' => 'URL must be a valid Microsoft Teams webhook URL.']);
        return;
    }
    
    try {
        // Test the webhook first
        $testResult = testTeamsWebhook($webhookUrl);
        
        if (!$testResult['success']) {
            echo json_encode(['success' => false, 'message' => 'Webhook test failed: ' . $testResult['message']]);
            return;
        }
        
        // Get user data for the webhook
        $userData = getUserData($userId);
        
        // Remove existing integration if any
        $deleteSql = "DELETE FROM teams_integration WHERE user_id = ?";
        $deleteStmt = $conn->prepare($deleteSql);
        $deleteStmt->bind_param("i", $userId);
        $deleteStmt->execute();
        
        // Insert new integration
        $sql = "INSERT INTO teams_integration (user_id, teams_email, teams_name, webhook_url, is_active, created_at) 
                VALUES (?, ?, ?, ?, 1, NOW())";
        $stmt = $conn->prepare($sql);
        $fullName = $userData['first_name'] . ' ' . $userData['last_name'];
        $stmt->bind_param("isss", $userId, $userData['email'], $fullName, $webhookUrl);
        
        if ($stmt->execute()) {
            // Send welcome notification to Teams
            sendTeamsNotification($webhookUrl, [
                'title' => 'IdeaForge Connected Successfully! 🎉',
                'text' => "Hello {$fullName}! Your IdeaForge account has been successfully connected to Microsoft Teams. You'll now receive real-time notifications about your ideas and collaboration opportunities.",
                'themeColor' => '#4285f4'
            ]);
            
            // Award Teams Connector badge
            awardTeamsConnectorBadge($userId);
            
            // Create notification in system
            createNotification(
                $userId,
                'teams_connected',
                'Microsoft Teams Connected!',
                'You will now receive IdeaForge notifications in your Teams channel.',
                null
            );
            
            echo json_encode([
                'success' => true, 
                'message' => 'Microsoft Teams connected successfully!'
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to save Teams integration']);
        }
        
    } catch (Exception $e) {
        error_log("Teams connection error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'An error occurred while connecting to Teams']);
    }
}

function handleTeamsDisconnection() {
    global $conn, $userId;
    
    try {
        // Get existing integration
        $sql = "SELECT webhook_url FROM teams_integration WHERE user_id = ? AND is_active = 1";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $integration = $result->fetch_assoc();
            
            // Try to send goodbye notification (but don't fail if webhook is dead)
            try {
                sendTeamsNotification($integration['webhook_url'], [
                    'title' => 'IdeaForge Disconnected',
                    'text' => 'Your IdeaForge integration has been disconnected from this Teams channel. You can reconnect anytime from your IdeaForge Teams settings.',
                    'themeColor' => '#ff6b35'
                ]);
            } catch (Exception $e) {
                // Ignore webhook errors during disconnect
                error_log("Could not send goodbye notification: " . $e->getMessage());
            }
            
            // DELETE integration (changed from UPDATE to actually remove it)
            $deleteSql = "DELETE FROM teams_integration WHERE user_id = ?";
            $deleteStmt = $conn->prepare($deleteSql);
            $deleteStmt->bind_param("i", $userId);
            $deleteStmt->execute();
            
            // Create notification in system
            createNotification(
                $userId,
                'teams_disconnected',
                'Microsoft Teams Disconnected',
                'Teams integration has been successfully disconnected.',
                null
            );
            
            echo json_encode([
                'success' => true, 
                'message' => 'Microsoft Teams disconnected successfully!'
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'No active Teams integration found']);
        }
        
    } catch (Exception $e) {
        error_log("Teams disconnection error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'An error occurred while disconnecting Teams']);
    }
}

function handleTeamsTest() {
    global $conn, $userId;
    
    try {
        // Get existing integration
        $sql = "SELECT webhook_url FROM teams_integration WHERE user_id = ? AND is_active = 1";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $integration = $result->fetch_assoc();
            $userData = getUserData($userId);
            
            $testResult = sendTeamsNotification($integration['webhook_url'], [
                'title' => 'IdeaForge Test Notification 🧪',
                'text' => "Hello {$userData['first_name']}! This is a test notification to confirm your Teams integration is working properly.",
                'themeColor' => '#10b981'
            ]);
            
            if ($testResult['success']) {
                echo json_encode([
                    'success' => true, 
                    'message' => 'Test notification sent successfully! Check your Teams channel.'
                ]);
            } else {
                // Provide more helpful error message
                $errorMsg = $testResult['message'];
                if (strpos($errorMsg, 'Connection error') !== false || strpos($errorMsg, 'HTTP error: 404') !== false || strpos($errorMsg, 'HTTP error: 400') !== false) {
                    $errorMsg = 'The webhook appears to be invalid or expired. Please disconnect and create a new webhook in Teams.';
                }
                
                echo json_encode([
                    'success' => false, 
                    'message' => $errorMsg
                ]);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'No active Teams integration found']);
        }
        
    } catch (Exception $e) {
        error_log("Teams test error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'An error occurred while testing Teams connection']);
    }
}

// Helper Functions
function testTeamsWebhook($webhookUrl) {
    return sendTeamsNotification($webhookUrl, [
        'title' => 'IdeaForge Connection Test',
        'text' => 'Testing webhook connection...',
        'themeColor' => '#4285f4'
    ]);
}

function sendTeamsNotification($webhookUrl, $data) {
    // Check if cURL is available
    if (!function_exists('curl_init')) {
        return ['success' => false, 'message' => 'cURL is not enabled on this server'];
    }
    
    $payload = [
        '@type' => 'MessageCard',
        '@context' => 'http://schema.org/extensions',
        'themeColor' => $data['themeColor'] ?? '#4285f4',
        'summary' => $data['title'] ?? 'IdeaForge Notification',
        'sections' => [
            [
                'activityTitle' => $data['title'] ?? 'IdeaForge Notification',
                'activitySubtitle' => 'Innovation Platform',
                'activityImage' => 'https://via.placeholder.com/64x64/ff6b35/ffffff?text=🔥',
                'facts' => [],
                'markdown' => true,
                'text' => $data['text'] ?? ''
            ]
        ]
    ];
    
    // Add additional facts if provided
    if (!empty($data['facts'])) {
        $payload['sections'][0]['facts'] = $data['facts'];
    }
    
    // Add potential actions if provided
    if (!empty($data['actions'])) {
        $payload['potentialAction'] = $data['actions'];
    }
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $webhookUrl);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json'
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    if ($error) {
        return ['success' => false, 'message' => 'Connection error: ' . $error];
    }
    
    if ($httpCode !== 200) {
        $friendlyError = '';
        switch($httpCode) {
            case 400:
                $friendlyError = 'Invalid webhook format or webhook was removed';
                break;
            case 404:
                $friendlyError = 'Webhook not found - it may have been deleted';
                break;
            case 429:
                $friendlyError = 'Too many requests - please wait a moment';
                break;
            default:
                $friendlyError = 'HTTP error code: ' . $httpCode;
        }
        return ['success' => false, 'message' => $friendlyError];
    }
    
    return ['success' => true, 'response' => $response];
}

function awardTeamsConnectorBadge($userId) {
    global $conn;
    
    try {
        // Check if "Teams Connector" badge exists
        $sql = "SELECT badge_id FROM badges WHERE badge_name = 'Teams Connector'";
        $result = $conn->query($sql);
        
        if ($result && $result->num_rows > 0) {
            $badge = $result->fetch_assoc();
            
            // Award the badge to the user if they don't have it
            $sql = "INSERT IGNORE INTO user_badges (user_id, badge_id) VALUES (?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ii", $userId, $badge['badge_id']);
            
            if ($stmt->execute() && $conn->affected_rows > 0) {
                // Create notification for badge earned
                createNotification(
                    $userId,
                    'badge_earned',
                    'New Badge Earned!',
                    'Congratulations! You earned the "Teams Connector" badge for connecting Microsoft Teams.',
                    null
                );
                
                // Award points
                $logSql = "INSERT INTO activity_log (user_id, action_type, points_earned, description) 
                           VALUES (?, 'badge_earned', 25, 'Earned Teams Connector badge')";
                $logStmt = $conn->prepare($logSql);
                $logStmt->bind_param("i", $userId);
                $logStmt->execute();
                
                $updateSql = "UPDATE users SET total_points = total_points + 25 WHERE user_id = ?";
                $updateStmt = $conn->prepare($updateSql);
                $updateStmt->bind_param("i", $userId);
                $updateStmt->execute();
            }
        }
    } catch (Exception $e) {
        // Silently fail - badge system is not critical
        error_log("Badge award failed: " . $e->getMessage());
    }
}
?>