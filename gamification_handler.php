<?php
require_once 'config.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

$action = $_POST['action'] ?? '';

switch($action) {
    case 'check_achievements':
        checkAchievementsAPI($_SESSION['user_id']);
        break;
        
    case 'invite_collaboration':
        $result = inviteCollaborator(
            $_POST['idea_id'], 
            $_POST['collaborator_email'], 
            $_SESSION['user_id'], 
            $_POST['message'] ?? ''
        );
        echo json_encode($result);
        break;
        
    case 'respond_collaboration':
        $result = respondToCollaboration(
            $_POST['collaboration_id'], 
            $_POST['response'], 
            $_SESSION['user_id']
        );
        echo json_encode($result);
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}

// Helper function to check achievements and return JSON
function checkAchievementsAPI($userId) {
    $newBadges = checkBadgeEligibility($userId);
    
    echo json_encode([
        'success' => true,
        'newBadges' => $newBadges,
        'totalBadges' => getUserBadgeCount($userId)
    ]);
}
?>