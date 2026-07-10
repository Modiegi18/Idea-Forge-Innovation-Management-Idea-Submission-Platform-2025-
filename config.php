<?php
// Database configuration - Works with both WAMP and AMPPS
// Auto-detect environment or use local config file

// Default settings (works for most WAMP/AMPPS installations)
$server = "localhost";
$username = "root";
$password = "";
$dbname = "ideaforge2";

// Option 1: Check if local config exists (RECOMMENDED FOR TEAMS)
// Each team member creates their own config.local.php (not tracked in git)
if (file_exists(__DIR__ . '/config.local.php')) {
    include __DIR__ . '/config.local.php';
    // This file should define: $server, $username, $password, $dbname
}

// Option 2: Auto-detect by checking server software
// Uncomment if you want automatic detection
/*
$serverSoftware = $_SERVER['SERVER_SOFTWARE'] ?? '';
if (stripos($serverSoftware, 'ampps') !== false) {
    // AMPPS specific settings if needed
    $server = "localhost";
    $username = "root";
    $password = "mysql"; // AMPPS default password
} elseif (stripos($serverSoftware, 'wampserver') !== false) {
    // WAMP specific settings
    $server = "localhost";
    $username = "root";
    $password = "";
}
*/

// Create database connection
$conn = new mysqli($server, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Helper function to redirect
function redirect($url) {
    header("Location: $url");
    exit();
}

// Helper function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Helper function to check if user is staff
function isStaff() {
    return isLoggedIn() && in_array($_SESSION['user_type'], ['staff', 'lecturer']);
}

// Helper function to check if user is student
function isStudent() {
    return isLoggedIn() && $_SESSION['user_type'] == 'student';
}

// Helper function to check if user is lecturer
function isLecturer() {
    return isLoggedIn() && $_SESSION['user_type'] == 'lecturer';
}

// Helper function to sanitize input
function sanitize($data) {
    global $conn;
    return $conn->real_escape_string(trim($data));
}

// Helper function to get user data
function getUserData($userId) {
    global $conn;
    $sql = "SELECT * FROM users WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// Helper function to get user's idea count
function getUserIdeaCount($userId) {
    global $conn;
    $sql = "SELECT COUNT(*) as total FROM ideas WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    return $row['total'] ? $row['total'] : 0;
}

// Helper function to get user's total votes received
function getUserTotalVotes($userId) {
    global $conn;
    $sql = "SELECT SUM(i.total_votes) as total FROM ideas i WHERE i.user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    return $row['total'] ? $row['total'] : 0;
}

// Helper function to get unread notification count
function getUnreadNotificationCount($userId) {
    global $conn;
    try {
        $sql = "SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND is_read = 0";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return $row['count'];
    } catch (mysqli_sql_exception $e) {
        return 0;
    }
}

// Helper function to get user's implemented ideas count
function getImplementedIdeasCount($userId) {
    global $conn;
    $sql = "SELECT COUNT(*) as count FROM ideas WHERE user_id = ? AND status = 'implemented'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    return $row['count'] ? $row['count'] : 0;
}

// Helper function for user registration
function registerUser($firstName, $lastName, $email, $password, $userType, $campus) {
    global $conn;
    
    // Check if email already exists
    $checkSql = "SELECT user_id FROM users WHERE email = ?";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->bind_param("s", $email);
    $checkStmt->execute();
    $result = $checkStmt->get_result();
    
    if ($result->num_rows > 0) {
        return false; // Email already exists
    }
    
    // Hash password
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert new user
    $sql = "INSERT INTO users (first_name, last_name, email, password_hash, user_type, campus, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $firstName, $lastName, $email, $passwordHash, $userType, $campus);
    
    if ($stmt->execute()) {
        return $conn->insert_id;
    }
    
    return false;
}

// Helper function for user login
function loginUser($email, $password) {
    global $conn;
    
    $sql = "SELECT user_id, first_name, last_name, email, password_hash, user_type, campus FROM users WHERE email = ? AND is_active = 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password_hash'])) {
            // Update last login
            $updateSql = "UPDATE users SET last_login = NOW() WHERE user_id = ?";
            $updateStmt = $conn->prepare($updateSql);
            $updateStmt->bind_param("i", $user['user_id']);
            $updateStmt->execute();
            
            return $user;
        }
    }
    
    return false;
}

// Helper function to get dashboard statistics
function getDashboardStats() {
    global $conn;
    
    $stats = [];
    
    // Total ideas
    $sql = "SELECT COUNT(*) as count FROM ideas";
    $result = $conn->query($sql);
    $stats['total_ideas'] = $result->fetch_assoc()['count'];
    
    // Ideas by status
    $sql = "SELECT status, COUNT(*) as count FROM ideas GROUP BY status";
    $result = $conn->query($sql);
    $statusCounts = [];
    while ($row = $result->fetch_assoc()) {
        $statusCounts[$row['status']] = $row['count'];
    }
    $stats['status_counts'] = $statusCounts;
    
    // Total users
    $sql = "SELECT COUNT(*) as count FROM users WHERE is_active = 1";
    $result = $conn->query($sql);
    $stats['total_users'] = $result->fetch_assoc()['count'];
    
    // Recent ideas
    $sql = "SELECT COUNT(*) as count FROM ideas WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
    $result = $conn->query($sql);
    $stats['recent_ideas'] = $result->fetch_assoc()['count'];
    
    return $stats;
}

// Helper function to get all ideas with user info
function getAllIdeas($limit = null, $status = null) {
    global $conn;
    
    $sql = "SELECT i.*, u.first_name, u.last_name, u.user_type 
            FROM ideas i 
            JOIN users u ON i.user_id = u.user_id";
    
    $conditions = [];
    $params = [];
    $types = "";
    
    if ($status) {
        $conditions[] = "i.status = ?";
        $params[] = $status;
        $types .= "s";
    }
    
    if (!empty($conditions)) {
        $sql .= " WHERE " . implode(" AND ", $conditions);
    }
    
    $sql .= " ORDER BY i.created_at DESC";
    
    if ($limit) {
        $sql .= " LIMIT ?";
        $params[] = $limit;
        $types .= "i";
    }
    
    $stmt = $conn->prepare($sql);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    
    $ideas = [];
    while ($row = $result->fetch_assoc()) {
        $ideas[] = $row;
    }
    
    return $ideas;
}

// Helper function to create notification
function createNotification($userId, $type, $title, $message, $relatedIdeaId = null) {
    global $conn;
    
    $sql = "INSERT INTO notifications (user_id, notification_type, title, message, related_idea_id, created_at) 
            VALUES (?, ?, ?, ?, ?, NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isssi", $userId, $type, $title, $message, $relatedIdeaId);
    
    return $stmt->execute();
}
include_once 'enhanced_backend.php';

// --- START: FUNCTIONS MOVED FROM teams_handler.php ---

function sendTeamsNotification($webhookUrl, $data) {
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
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    if ($error) {
        return ['success' => false, 'message' => 'Connection error: ' . $error];
    }
    
    if ($httpCode !== 200) {
        return ['success' => false, 'message' => 'HTTP error: ' . $httpCode];
    }
    
    return ['success' => true, 'response' => $response];
}

// Function to send Teams notifications for various IdeaForge events
function sendIdeaForgeTeamsNotification($userId, $type, $data) {
    global $conn;
    
    try {
        // Get user's Teams integration
        $sql = "SELECT webhook_url FROM teams_integration WHERE user_id = ? AND is_active = 1";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            return; // No Teams integration
        }
        
        $integration = $result->fetch_assoc();
        $webhookUrl = $integration['webhook_url'];
        
        // Prepare notification based on type
        $notification = [];
        
        switch ($type) {
            case 'idea_submitted':
                $notification = [
                    'title' => '💡 New Idea Submitted!',
                    'text' => "Your idea **\"{$data['title']}\"** has been successfully submitted to IdeaForge and is now pending review.",
                    'themeColor' => '#4285f4',
                    'facts' => [
                        ['name' => 'Status', 'value' => 'Pending Review'],
                        ['name' => 'Campus', 'value' => $data['campus']],
                        ['name' => 'Submitted', 'value' => date('M j, Y')]
                    ]
                ];
                break;
                
            case 'vote_received':
                $notification = [
                    'title' => '👍 Your Idea Received a Vote!',
                    'text' => "Great news! Your idea **\"{$data['title']}\"** just received a vote and now has {$data['total_votes']} total votes.",
                    'themeColor' => '#10b981',
                    'facts' => [
                        ['name' => 'Total Votes', 'value' => $data['total_votes']],
                        ['name' => 'Idea Status', 'value' => ucfirst($data['status'])]
                    ]
                ];
                break;
                
            case 'status_changed':
                $statusColors = [
                    'approved' => '#10b981',
                    'implemented' => '#ff6b35',
                    'under_review' => '#4285f4',
                    'rejected' => '#ef4444'
                ];
                
                $notification = [
                    'title' => '📋 Idea Status Updated',
                    'text' => "The status of your idea **\"{$data['title']}\"** has been updated to **{$data['new_status']}**.",
                    'themeColor' => $statusColors[$data['new_status']] ?? '#4285f4',
                    'facts' => [
                        ['name' => 'New Status', 'value' => ucfirst(str_replace('_', ' ', $data['new_status']))],
                        ['name' => 'Updated By', 'value' => $data['reviewer_name'] ?? 'System']
                    ]
                ];
                break;
                
            case 'collaboration_invite':
                $notification = [
                    'title' => '🤝 Collaboration Invitation',
                    'text' => "You've been invited to collaborate on the idea **\"{$data['title']}\"** by {$data['inviter_name']}.",
                    'themeColor' => '#7c3aed',
                    'facts' => [
                        ['name' => 'Invited By', 'value' => $data['inviter_name']],
                        ['name' => 'Campus', 'value' => $data['campus']]
                    ]
                ];
                break;
                
            case 'badge_earned':
                $notification = [
                    'title' => '🏆 New Badge Earned!',
                    'text' => "Congratulations! You've earned the **\"{$data['badge_name']}\"** badge in IdeaForge.",
                    'themeColor' => '#ff6b35',
                    'facts' => [
                        ['name' => 'Badge Type', 'value' => ucfirst($data['badge_type'])],
                        ['name' => 'Points Earned', 'value' => $data['points'] ?? '0']
                    ]
                ];
                break;
        }
        
        if (!empty($notification)) {
            sendTeamsNotification($webhookUrl, $notification);
        }
        
    } catch (Exception $e) {
        error_log("Teams notification error: " . $e->getMessage());
    }
}
// --- END: FUNCTIONS MOVED FROM teams_handler.php ---
?>