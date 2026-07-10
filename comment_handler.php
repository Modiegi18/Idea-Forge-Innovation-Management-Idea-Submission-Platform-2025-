<?php
require_once 'config.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'You must be logged in to comment']);
    exit;
}

// Get action from either POST or GET
$action = $_REQUEST['action'] ?? '';

switch ($action) {
    case 'add_comment':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'POST method required for adding comments']);
            exit;
        }
        addComment();
        break;
    case 'get_comments':
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'GET method required for retrieving comments']);
            exit;
        }
        getComments();
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}

function addComment() {
    global $conn;
    
    $ideaId = intval($_POST['idea_id'] ?? 0);
    $commentText = trim($_POST['comment_text'] ?? '');
    $userId = $_SESSION['user_id'];
    
    // Validation
    if ($ideaId <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid idea ID']);
        return;
    }
    
    if (empty($commentText)) {
        echo json_encode(['success' => false, 'message' => 'Comment cannot be empty']);
        return;
    }
    
    if (strlen($commentText) > 1000) {
        echo json_encode(['success' => false, 'message' => 'Comment is too long (max 1000 characters)']);
        return;
    }
    
    try {
        // Check if idea exists and is approved
        $ideaSql = "SELECT user_id, title, status FROM ideas WHERE idea_id = ?";
        $stmt = $conn->prepare($ideaSql);
        $stmt->bind_param("i", $ideaId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            echo json_encode(['success' => false, 'message' => 'Idea not found']);
            return;
        }
        
        $idea = $result->fetch_assoc();
        
        // Insert comment
        $insertSql = "INSERT INTO comments (idea_id, user_id, comment_text, created_at) 
                      VALUES (?, ?, ?, NOW())";
        $insertStmt = $conn->prepare($insertSql);
        $insertStmt->bind_param("iis", $ideaId, $userId, $commentText);
        
        if ($insertStmt->execute()) {
            $commentId = $conn->insert_id;
            
            // Get user info for response
            $user = getUserData($userId);
            
            // Create notification for idea owner (if not commenting on own idea)
            if ($idea['user_id'] != $userId) {
                createNotification(
                    $idea['user_id'],
                    'new_comment',
                    'New Comment on Your Idea',
                    $user['first_name'] . ' ' . $user['last_name'] . ' commented on "' . $idea['title'] . '"',
                    $ideaId
                );
            }
            
            // Award points for engagement
            $pointsSql = "INSERT INTO activity_log (user_id, action_type, points_earned, related_idea_id, description) 
                         VALUES (?, 'comment_posted', 2, ?, ?)";
            $pointsStmt = $conn->prepare($pointsSql);
            $description = 'Posted comment on idea';
            $pointsStmt->bind_param("iis", $userId, $ideaId, $description);
            $pointsStmt->execute();
            
            // Update user points
            $updatePointsSql = "UPDATE users SET total_points = total_points + 2 WHERE user_id = ?";
            $updateStmt = $conn->prepare($updatePointsSql);
            $updateStmt->bind_param("i", $userId);
            $updateStmt->execute();
            
            echo json_encode([
                'success' => true,
                'message' => 'Comment posted successfully',
                'comment' => [
                    'comment_id' => $commentId,
                    'user_name' => $user['first_name'] . ' ' . $user['last_name'],
                    'comment_text' => htmlspecialchars($commentText),
                    'created_at' => date('Y-m-d H:i:s'),
                    'time_ago' => 'just now'
                ]
            ]);
            
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to post comment']);
        }
        
    } catch (Exception $e) {
        error_log("Comment error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'An error occurred']);
    }
}

function getComments() {
    global $conn;
    
    $ideaId = intval($_GET['idea_id'] ?? 0);
    
    if ($ideaId <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid idea ID']);
        return;
    }
    
    try {
        $sql = "SELECT c.*, u.first_name, u.last_name, u.user_type, u.campus 
                FROM comments c 
                JOIN users u ON c.user_id = u.user_id 
                WHERE c.idea_id = ? 
                ORDER BY c.created_at DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $ideaId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $comments = [];
        while ($row = $result->fetch_assoc()) {
            $comments[] = [
                'comment_id' => $row['comment_id'],
                'user_name' => htmlspecialchars($row['first_name'] . ' ' . $row['last_name']),
                'user_type' => $row['user_type'],
                'campus' => $row['campus'],
                'comment_text' => htmlspecialchars($row['comment_text']),
                'created_at' => $row['created_at'],
                'time_ago' => getTimeAgo($row['created_at'])
            ];
        }
        
        echo json_encode([
            'success' => true,
            'comments' => $comments,
            'count' => count($comments)
        ]);
        
    } catch (Exception $e) {
        error_log("Get comments error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'An error occurred']);
    }
}

function getTimeAgo($datetime) {
    $time = strtotime($datetime);
    $diff = time() - $time;
    
    if ($diff < 60) {
        return 'just now';
    } elseif ($diff < 3600) {
        $mins = floor($diff / 60);
        return $mins . ' minute' . ($mins > 1 ? 's' : '') . ' ago';
    } elseif ($diff < 86400) {
        $hours = floor($diff / 3600);
        return $hours . ' hour' . ($hours > 1 ? 's' : '') . ' ago';
    } elseif ($diff < 604800) {
        $days = floor($diff / 86400);
        return $days . ' day' . ($days > 1 ? 's' : '') . ' ago';
    } else {
        return date('M d, Y', $time);
    }
}
?>