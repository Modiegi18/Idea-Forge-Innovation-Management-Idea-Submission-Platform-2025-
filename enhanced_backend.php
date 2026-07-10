<?php
// Enhanced collaboration and strategic alignment features for IdeaForge
// Add these functions to your config.php or create a new collaboration.php file

require_once 'config.php';

// Strategic Tags Functions
function getStrategicTags() {
    global $conn;
    $sql = "SELECT * FROM strategic_tags WHERE is_active = 1 ORDER BY tag_name";
    $result = $conn->query($sql);
    
    $tags = [];
    while ($row = $result->fetch_assoc()) {
        $tags[] = $row;
    }
    
    return $tags;
}

function addTagsToIdea($ideaId, $tagIds) {
    global $conn;
    
    // First, remove existing tags
    $deleteSql = "DELETE FROM idea_tags WHERE idea_id = ?";
    $deleteStmt = $conn->prepare($deleteSql);
    $deleteStmt->bind_param("i", $ideaId);
    $deleteStmt->execute();
    
    // Then add new tags
    if (!empty($tagIds)) {
        $insertSql = "INSERT INTO idea_tags (idea_id, tag_id) VALUES (?, ?)";
        $insertStmt = $conn->prepare($insertSql);
        
        foreach ($tagIds as $tagId) {
            $insertStmt->bind_param("ii", $ideaId, $tagId);
            $insertStmt->execute();
        }
    }
}

function getIdeaTags($ideaId) {
    global $conn;
    $sql = "SELECT st.* FROM strategic_tags st 
            JOIN idea_tags it ON st.tag_id = it.tag_id 
            WHERE it.idea_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $ideaId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $tags = [];
    while ($row = $result->fetch_assoc()) {
        $tags[] = $row;
    }
    
    return $tags;
}

// Collaboration Functions
function inviteCollaborator($ideaId, $collaboratorEmail, $invitedByUserId, $message = '') {
    global $conn;
    
    // Get collaborator user ID from email
    $userSql = "SELECT user_id, first_name, last_name FROM users WHERE email = ? AND is_active = 1";
    $userStmt = $conn->prepare($userSql);
    $userStmt->bind_param("s", $collaboratorEmail);
    $userStmt->execute();
    $userResult = $userStmt->get_result();
    
    if ($userResult->num_rows === 0) {
        return ['success' => false, 'message' => 'User not found with that email address'];
    }
    
    $collaborator = $userResult->fetch_assoc();
    $collaboratorUserId = $collaborator['user_id'];
    
    // Check if already collaborated
    $checkSql = "SELECT collaboration_id FROM collaborations WHERE idea_id = ? AND collaborator_user_id = ?";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->bind_param("ii", $ideaId, $collaboratorUserId);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();
    
    if ($checkResult->num_rows > 0) {
        return ['success' => false, 'message' => 'User is already invited to collaborate on this idea'];
    }
    
    // Insert collaboration invitation
    $insertSql = "INSERT INTO collaborations (idea_id, collaborator_user_id, invited_by_user_id, message, status) 
                  VALUES (?, ?, ?, ?, 'pending')";
    $insertStmt = $conn->prepare($insertSql);
    $insertStmt->bind_param("iiis", $ideaId, $collaboratorUserId, $invitedByUserId, $message);
    
    if ($insertStmt->execute()) {
        // Create notification for the collaborator
        $ideaSql = "SELECT title FROM ideas WHERE idea_id = ?";
        $ideaStmt = $conn->prepare($ideaSql);
        $ideaStmt->bind_param("i", $ideaId);
        $ideaStmt->execute();
        $ideaResult = $ideaStmt->get_result();
        $idea = $ideaResult->fetch_assoc();
        
        $inviterData = getUserData($invitedByUserId);
        
        createNotification(
            $collaboratorUserId,
            'collaboration_invite',
            'Collaboration Invitation',
            $inviterData['first_name'] . ' ' . $inviterData['last_name'] . ' invited you to collaborate on: "' . $idea['title'] . '"',
            $ideaId
        );
        
        return ['success' => true, 'message' => 'Collaboration invitation sent successfully'];
    }
    
    return ['success' => false, 'message' => 'Failed to send collaboration invitation'];
}

function respondToCollaboration($collaborationId, $response, $userId) {
    global $conn;
    
    if (!in_array($response, ['accepted', 'declined'])) {
        return ['success' => false, 'message' => 'Invalid response'];
    }
    
    // Update collaboration status
    $updateSql = "UPDATE collaborations SET status = ?, responded_at = NOW() 
                  WHERE collaboration_id = ? AND collaborator_user_id = ?";
    $updateStmt = $conn->prepare($updateSql);
    $updateStmt->bind_param("sii", $response, $collaborationId, $userId);
    
    if ($updateStmt->execute()) {
        // Get collaboration details for notification
        $detailsSql = "SELECT c.*, i.title, u.first_name, u.last_name 
                      FROM collaborations c 
                      JOIN ideas i ON c.idea_id = i.idea_id 
                      JOIN users u ON c.collaborator_user_id = u.user_id 
                      WHERE c.collaboration_id = ?";
        $detailsStmt = $conn->prepare($detailsSql);
        $detailsStmt->bind_param("i", $collaborationId);
        $detailsStmt->execute();
        $details = $detailsStmt->get_result()->fetch_assoc();
        
        // Notify the idea owner
        createNotification(
            $details['invited_by_user_id'],
            'collaboration_response',
            'Collaboration ' . ucfirst($response),
            $details['first_name'] . ' ' . $details['last_name'] . ' ' . $response . ' your collaboration invitation for: "' . $details['title'] . '"',
            $details['idea_id']
        );
        
        return ['success' => true, 'message' => 'Response recorded successfully'];
    }
    
    return ['success' => false, 'message' => 'Failed to record response'];
}

function getCollaborators($ideaId) {
    global $conn;
    $sql = "SELECT c.*, u.first_name, u.last_name, u.email, u.campus, u.user_type 
            FROM collaborations c 
            JOIN users u ON c.collaborator_user_id = u.user_id 
            WHERE c.idea_id = ? AND c.status = 'accepted'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $ideaId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $collaborators = [];
    while ($row = $result->fetch_assoc()) {
        $collaborators[] = $row;
    }
    
    return $collaborators;
}

// Enhanced Gamification Functions
function awardPoints($userId, $actionType, $points, $relatedIdeaId = null, $description = '') {
    global $conn;
    
    // Log the achievement
    $logSql = "INSERT INTO achievement_log (user_id, action_type, points_earned, related_idea_id, description) 
               VALUES (?, ?, ?, ?, ?)";
    $logStmt = $conn->prepare($logSql);
    $logStmt->bind_param("issis", $userId, $actionType, $points, $relatedIdeaId, $description);
    $logStmt->execute();
    
    // Update user's total points
    $updateSql = "UPDATE users SET total_points = total_points + ? WHERE user_id = ?";
    $updateStmt = $conn->prepare($updateSql);
    $updateStmt->bind_param("ii", $points, $userId);
    $updateStmt->execute();
    
    // Check for new badge eligibility
    checkBadgeEligibility($userId);
}

function checkBadgeEligibility($userId) {
    global $conn;
    
    $newBadges = [];
    
    // Get user stats
    $userIdeaCount = getUserIdeaCount($userId);
    $userTotalVotes = getUserTotalVotes($userId);
    $implementedCount = getImplementedIdeasCount($userId);
    $userData = getUserData($userId);
    
    // Get collaboration count
    $collaborationSql = "SELECT COUNT(*) as count FROM collaborations WHERE collaborator_user_id = ? AND status = 'accepted'";
    $collabStmt = $conn->prepare($collaborationSql);
    $collabStmt->bind_param("i", $userId);
    $collabStmt->execute();
    $collaborationCount = $collabStmt->get_result()->fetch_assoc()['count'];
    
    // Check badge criteria
    $badgeChecks = [
        ['badge_name' => 'First Steps', 'condition' => $userIdeaCount >= 1],
        ['badge_name' => 'Idea Generator', 'condition' => $userIdeaCount >= 5],
        ['badge_name' => 'Innovation Leader', 'condition' => $userIdeaCount >= 10],
        ['badge_name' => 'Community Builder', 'condition' => getCommentCount($userId) >= 10],
        ['badge_name' => 'Cross-Campus Connector', 'condition' => $collaborationCount >= 3],
        ['badge_name' => 'Rising Star', 'condition' => $userTotalVotes >= 50],
        ['badge_name' => 'Champion', 'condition' => $implementedCount >= 1],
        ['badge_name' => 'Mentor', 'condition' => isStaff() && getReviewCount($userId) >= 5]
    ];
    
    foreach ($badgeChecks as $check) {
        if ($check['condition']) {
            $awardResult = awardBadgeIfNotExists($userId, $check['badge_name']);
            if ($awardResult) {
                $newBadges[] = $awardResult;
            }
        }
    }
    
    return $newBadges;
}

function awardBadgeIfNotExists($userId, $badgeName) {
    global $conn;
    
    // Check if user already has this badge
    $checkSql = "SELECT ub.user_badge_id FROM user_badges ub 
                 JOIN badges b ON ub.badge_id = b.badge_id 
                 WHERE ub.user_id = ? AND b.badge_name = ?";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->bind_param("is", $userId, $badgeName);
    $checkStmt->execute();
    $existing = $checkStmt->get_result();
    
    if ($existing->num_rows > 0) {
        return false; // Already has badge
    }
    
    // Get badge details
    $badgeSql = "SELECT * FROM badges WHERE badge_name = ?";
    $badgeStmt = $conn->prepare($badgeSql);
    $badgeStmt->bind_param("s", $badgeName);
    $badgeStmt->execute();
    $badgeResult = $badgeStmt->get_result();
    
    if ($badgeResult->num_rows === 0) {
        return false; // Badge doesn't exist
    }
    
    $badge = $badgeResult->fetch_assoc();
    
    // Award the badge
    $awardSql = "INSERT INTO user_badges (user_id, badge_id) VALUES (?, ?)";
    $awardStmt = $conn->prepare($awardSql);
    $awardStmt->bind_param("ii", $userId, $badge['badge_id']);
    
    if ($awardStmt->execute()) {
        // Award points for earning badge
        awardPoints($userId, 'badge_earned', $badge['points_required'], null, 'Earned badge: ' . $badge['badge_name']);
        
        // Create notification
        createNotification(
            $userId,
            'badge_earned',
            'New Badge Earned!',
            'Congratulations! You earned the "' . $badge['badge_name'] . '" badge.',
            null
        );
        
        return $badge;
    }
    
    return false;
}

// Helper functions for badge criteria
function getCommentCount($userId) {
    global $conn;
    $sql = "SELECT COUNT(*) as count FROM comments WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc()['count'];
}

function getReviewCount($userId) {
    global $conn;
    $sql = "SELECT COUNT(*) as count FROM ideas WHERE reviewed_by = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc()['count'];
}

// API endpoint for checking achievements
function checkAchievementsAPI($userId) {
    $newBadges = checkBadgeEligibility($userId);
    
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'newBadges' => $newBadges,
        'totalBadges' => getUserBadgeCount($userId)
    ]);
}

function getUserBadgeCount($userId) {
    global $conn;
    $sql = "SELECT COUNT(*) as count FROM user_badges WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc()['count'];
}

// Enhanced idea submission with gamification
function submitIdeaWithGamification($userId, $title, $description, $expectedImpact, $implementationApproach, $campus, $isAnonymous, $tagIds = []) {
    global $conn;
    
    // Insert the idea
    $sql = "INSERT INTO ideas (user_id, title, description, expected_impact, implementation_approach, campus, is_anonymous, status, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isssssi", $userId, $title, $description, $expectedImpact, $implementationApproach, $campus, $isAnonymous);
    
    if ($stmt->execute()) {
        $ideaId = $conn->insert_id;
        
        // Add strategic tags
        if (!empty($tagIds)) {
            addTagsToIdea($ideaId, $tagIds);
        }
        
        // Award points for idea submission
        awardPoints($userId, 'idea_submitted', 10, $ideaId, 'Submitted idea: ' . $title);
        
        // Create notifications
        createNotification(
            $userId,
            'idea_submitted',
            'Idea Submitted Successfully!',
            'Your idea "' . $title . '" has been submitted and is pending review.',
            $ideaId
        );
        
        return ['success' => true, 'ideaId' => $ideaId, 'message' => 'Idea submitted successfully!'];
    }
    
    return ['success' => false, 'message' => 'Failed to submit idea'];
}