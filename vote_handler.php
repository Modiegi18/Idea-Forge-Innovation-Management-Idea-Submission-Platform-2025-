<?php
require_once 'config.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'You must be logged in to vote']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$ideaId = intval($_POST['idea_id'] ?? 0);
$voteType = $_POST['vote_type'] ?? '';
$userId = $_SESSION['user_id'];

// Validation
if ($ideaId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid idea ID']);
    exit;
}

if (!in_array($voteType, ['upvote', 'downvote'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid vote type']);
    exit;
}

// Check if idea exists
$checkIdeaSql = "SELECT idea_id, user_id, title FROM ideas WHERE idea_id = ?";
$checkStmt = $conn->prepare($checkIdeaSql);
$checkStmt->bind_param("i", $ideaId);
$checkStmt->execute();
$ideaResult = $checkStmt->get_result();

if ($ideaResult->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Idea not found']);
    exit;
}

$idea = $ideaResult->fetch_assoc();

// Check if user is trying to vote on their own idea
if ($idea['user_id'] == $userId) {
    echo json_encode(['success' => false, 'message' => 'You cannot vote on your own idea']);
    exit;
}

try {
    // Check if user has already voted on this idea
    $existingVoteSql = "SELECT vote_id, vote_type FROM votes WHERE idea_id = ? AND user_id = ?";
    $existingStmt = $conn->prepare($existingVoteSql);
    $existingStmt->bind_param("ii", $ideaId, $userId);
    $existingStmt->execute();
    $existingResult = $existingStmt->get_result();
    
    if ($existingResult->num_rows > 0) {
        $existingVote = $existingResult->fetch_assoc();
        
        if ($existingVote['vote_type'] === $voteType) {
            // User is trying to vote the same way again - remove the vote
            $deleteSql = "DELETE FROM votes WHERE vote_id = ?";
            $deleteStmt = $conn->prepare($deleteSql);
            $deleteStmt->bind_param("i", $existingVote['vote_id']);
            $deleteStmt->execute();
            
            $message = 'Vote removed';
        } else {
            // User is changing their vote
            $updateSql = "UPDATE votes SET vote_type = ?, created_at = NOW() WHERE vote_id = ?";
            $updateStmt = $conn->prepare($updateSql);
            $updateStmt->bind_param("si", $voteType, $existingVote['vote_id']);
            $updateStmt->execute();
            
            $message = 'Vote updated';
        }
    } else {
        // User hasn't voted yet - create new vote
        $insertSql = "INSERT INTO votes (idea_id, user_id, vote_type, created_at) VALUES (?, ?, ?, NOW())";
        $insertStmt = $conn->prepare($insertSql);
        $insertStmt->bind_param("iis", $ideaId, $userId, $voteType);
        $insertStmt->execute();
        
        $message = 'Vote recorded';
        
        // Create notification for the idea author (if not anonymous voting)
        if ($voteType === 'upvote') {
            $userData = getUserData($userId);
            createNotification(
                $idea['user_id'],
                'vote_received',
                'Your idea received a vote!',
                $userData['first_name'] . ' ' . $userData['last_name'] . ' voted on your idea: "' . $idea['title'] . '"',
                $ideaId
            );
        }
    }
    
    // Update the total vote count in the ideas table
    $updateVoteCountSql = "UPDATE ideas SET total_votes = (
        SELECT COUNT(CASE WHEN vote_type = 'upvote' THEN 1 END) - 
               COUNT(CASE WHEN vote_type = 'downvote' THEN 1 END)
        FROM votes WHERE idea_id = ?
    ) WHERE idea_id = ?";
    $updateVoteStmt = $conn->prepare($updateVoteCountSql);
    $updateVoteStmt->bind_param("ii", $ideaId, $ideaId);
    $updateVoteStmt->execute();
    
    // Get updated vote count
    $getVotesSql = "SELECT total_votes FROM ideas WHERE idea_id = ?";
    $getVotesStmt = $conn->prepare($getVotesSql);
    $getVotesStmt->bind_param("i", $ideaId);
    $getVotesStmt->execute();
    $voteResult = $getVotesStmt->get_result();
    $newVoteCount = $voteResult->fetch_assoc()['total_votes'];
    
    echo json_encode([
        'success' => true,
        'message' => $message,
        'new_vote_count' => $newVoteCount
    ]);
    
} catch (Exception $e) {
    error_log("Vote error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred while processing your vote']);
}
?>