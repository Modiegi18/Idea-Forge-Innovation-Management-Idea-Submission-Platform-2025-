<?php
// comprehensive_database_fix.php - Complete fix for IdeaForge database
require_once 'config.php';

echo "<h2>🔧 IdeaForge Comprehensive Database Fix</h2>";
echo "<p>Fixing all database structure issues...</p>";

// Step 1: Create missing tables and fix structure
echo "<h3>📊 Fixing Database Structure:</h3>";

// Fix idea_tags table structure
echo "<p>Creating/updating idea_tags table... ";
$sql = "CREATE TABLE IF NOT EXISTS idea_tags (
    id INT AUTO_INCREMENT PRIMARY KEY,
    idea_id INT NOT NULL,
    tag_id INT NULL,
    tag_slug VARCHAR(100) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (idea_id) REFERENCES ideas(idea_id) ON DELETE CASCADE,
    INDEX idx_idea_id (idea_id),
    INDEX idx_tag_slug (tag_slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if ($conn->query($sql)) {
    echo "<span style='color: green;'>✅ Success</span></p>";
} else {
    echo "<span style='color: red;'>❌ Error: " . $conn->error . "</span></p>";
}

// Create strategic_tags table
echo "<p>Creating strategic_tags table... ";
$sql = "CREATE TABLE IF NOT EXISTS strategic_tags (
    tag_id INT AUTO_INCREMENT PRIMARY KEY,
    tag_name VARCHAR(100) NOT NULL UNIQUE,
    tag_slug VARCHAR(100) NOT NULL UNIQUE,
    tag_color VARCHAR(7) DEFAULT '#4285f4',
    description TEXT,
    icon VARCHAR(50) DEFAULT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_tag_name (tag_name),
    INDEX idx_tag_slug (tag_slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if ($conn->query($sql)) {
    echo "<span style='color: green;'>✅ Success</span></p>";
    
    // Insert strategic tags
    echo "<p>Inserting strategic tags... ";
    $tags = [
        [1, 'Digital Transformation', 'digital-transformation', '#1a365d', 'Ideas that advance digital capabilities and technology integration', 'fas fa-laptop'],
        [2, 'Sustainability', 'sustainability', '#10b981', 'Environmental and social sustainability initiatives', 'fas fa-leaf'],
        [3, 'Student Experience', 'student-experience', '#ff6b35', 'Enhancing student learning, engagement, and campus life', 'fas fa-graduation-cap'],
        [4, 'Collaboration', 'collaboration', '#7c3aed', 'Cross-team and cross-campus collaboration initiatives', 'fas fa-users'],
        [5, 'Infrastructure', 'infrastructure', '#f59e0b', 'Campus facilities, technology, and operational improvements', 'fas fa-building'],
        [6, 'Innovation & Research', 'innovation-research', '#ef4444', 'Research initiatives and innovative approaches', 'fas fa-flask']
    ];
    
    $insertCount = 0;
    foreach ($tags as $tag) {
        $checkSql = "SELECT tag_id FROM strategic_tags WHERE tag_slug = ?";
        $checkStmt = $conn->prepare($checkSql);
        $checkStmt->bind_param("s", $tag[2]);
        $checkStmt->execute();
        
        if ($checkStmt->get_result()->num_rows == 0) {
            $insertSql = "INSERT INTO strategic_tags (tag_id, tag_name, tag_slug, tag_color, description, icon) VALUES (?, ?, ?, ?, ?, ?)";
            $insertStmt = $conn->prepare($insertSql);
            $insertStmt->bind_param("isssss", $tag[0], $tag[1], $tag[2], $tag[3], $tag[4], $tag[5]);
            if ($insertStmt->execute()) {
                $insertCount++;
            }
        }
    }
    echo "<span style='color: green;'>✅ Success ($insertCount tags added)</span></p>";
} else {
    echo "<span style='color: red;'>❌ Error: " . $conn->error . "</span></p>";
}

// Create collaborations table
echo "<p>Creating collaborations table... ";
$sql = "CREATE TABLE IF NOT EXISTS collaborations (
    collaboration_id INT AUTO_INCREMENT PRIMARY KEY,
    idea_id INT NOT NULL,
    collaborator_user_id INT NOT NULL,
    invited_by_user_id INT NOT NULL,
    message TEXT,
    status ENUM('pending', 'accepted', 'declined') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    responded_at TIMESTAMP NULL,
    FOREIGN KEY (idea_id) REFERENCES ideas(idea_id) ON DELETE CASCADE,
    FOREIGN KEY (collaborator_user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (invited_by_user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_idea_id (idea_id),
    INDEX idx_collaborator (collaborator_user_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if ($conn->query($sql)) {
    echo "<span style='color: green;'>✅ Success</span></p>";
} else {
    echo "<span style='color: red;'>❌ Error: " . $conn->error . "</span></p>";
}

// Create activity_log table
echo "<p>Creating activity_log table... ";
$sql = "CREATE TABLE IF NOT EXISTS activity_log (
    log_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    action_type VARCHAR(50) NOT NULL,
    points_earned INT DEFAULT 0,
    related_idea_id INT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (related_idea_id) REFERENCES ideas(idea_id) ON DELETE SET NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_action_type (action_type),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if ($conn->query($sql)) {
    echo "<span style='color: green;'>✅ Success</span></p>";
} else {
    echo "<span style='color: red;'>❌ Error: " . $conn->error . "</span></p>";
}

// Create teams_integration table
echo "<p>Creating teams_integration table... ";
$sql = "CREATE TABLE IF NOT EXISTS teams_integration (
    integration_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    teams_user_id VARCHAR(255),
    teams_email VARCHAR(255),
    teams_name VARCHAR(255),
    webhook_url TEXT,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_teams_email (teams_email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if ($conn->query($sql)) {
    echo "<span style='color: green;'>✅ Success</span></p>";
} else {
    echo "<span style='color: red;'>❌ Error: " . $conn->error . "</span></p>";
}

// Update badges table if it exists but is empty
echo "<p>Updating badges table... ";
$badgeCount = $conn->query("SELECT COUNT(*) as count FROM badges")->fetch_assoc()['count'];

if ($badgeCount == 0) {
    $badgesSQL = "INSERT INTO badges (badge_name, badge_icon, description, criteria, points_required, badge_type) VALUES
        ('Welcome Aboard', 'fas fa-star', 'Welcome to IdeaForge!', 'Complete registration', 0, 'milestone'),
        ('First Steps', 'fas fa-baby', 'Submit your first idea to the platform', 'Submit 1 idea', 10, 'milestone'),
        ('Idea Generator', 'fas fa-lightbulb', 'Consistently contribute ideas', 'Submit 5 ideas', 50, 'achievement'),
        ('Innovation Leader', 'fas fa-crown', 'Lead innovation initiatives', 'Submit 10 ideas', 150, 'achievement'),
        ('Community Builder', 'fas fa-users', 'Engage with the community', 'Comment on 10 ideas', 75, 'achievement'),
        ('Cross-Campus Connector', 'fas fa-globe', 'Collaborate across campuses', 'Collaborate on 3 cross-campus ideas', 100, 'achievement'),
        ('Sustainability Champion', 'fas fa-leaf', 'Focus on environmental initiatives', 'Submit 3 sustainability-tagged ideas', 80, 'special'),
        ('Digital Pioneer', 'fas fa-rocket', 'Drive digital transformation', 'Submit 3 digital transformation ideas', 80, 'special'),
        ('Rising Star', 'fas fa-star', 'Popular ideas in the community', 'Get 50+ total votes', 120, 'achievement'),
        ('Champion', 'fas fa-medal', 'Have an idea implemented', 'Get 1 idea implemented', 200, 'milestone'),
        ('Mentor', 'fas fa-chalkboard-teacher', 'Guide and support others', 'Help review 5 ideas as staff/lecturer', 90, 'achievement'),
        ('Teams Connector', 'fab fa-microsoft', 'Connected to Microsoft Teams', 'Link Microsoft Teams account', 25, 'special')";
    
    if ($conn->query($badgesSQL)) {
        echo "<span style='color: green;'>✅ Success (12 badges created)</span></p>";
    } else {
        echo "<span style='color: red;'>❌ Error: " . $conn->error . "</span></p>";
    }
} else {
    echo "<span style='color: green;'>✅ Already populated ($badgeCount badges exist)</span></p>";
}

// Step 2: Verify all tables exist
echo "<h3>🔍 Verification:</h3>";
$requiredTables = [
    'users', 'ideas', 'votes', 'comments', 'notifications', 'badges', 'user_badges',
    'strategic_tags', 'idea_tags', 'collaborations', 'activity_log', 'teams_integration'
];

$allTablesExist = true;
foreach ($requiredTables as $table) {
    $result = $conn->query("SHOW TABLES LIKE '$table'");
    $exists = $result->num_rows > 0;
    echo "<p><strong>$table:</strong> " . ($exists ? "✅ EXISTS" : "❌ MISSING") . "</p>";
    if (!$exists) $allTablesExist = false;
}

if ($allTablesExist) {
    echo "<div style='background: #d4edda; padding: 20px; margin: 20px 0; border-left: 4px solid #28a745; border-radius: 8px;'>";
    echo "<h3 style='margin-top: 0; color: #155724;'>🎉 Database Fix Complete!</h3>";
    echo "<p style='margin-bottom: 0; color: #155724;'>All database structures are now properly configured. Your IdeaForge platform is ready!</p>";
    echo "</div>";
} else {
    echo "<div style='background: #f8d7da; padding: 20px; margin: 20px 0; border-left: 4px solid #dc3545; border-radius: 8px;'>";
    echo "<h3 style='margin-top: 0; color: #721c24;'>⚠️ Some Issues Remain</h3>";
    echo "<p style='margin-bottom: 0; color: #721c24;'>Some tables are still missing. Please check the errors above.</p>";
    echo "</div>";
}

echo "<h3>📈 Current Data Status:</h3>";
$stats = [
    'Users' => "SELECT COUNT(*) as count FROM users",
    'Ideas' => "SELECT COUNT(*) as count FROM ideas",
    'Strategic Tags' => "SELECT COUNT(*) as count FROM strategic_tags",
    'Badges' => "SELECT COUNT(*) as count FROM badges"
];

foreach ($stats as $label => $sql) {
    $result = $conn->query($sql);
    if ($result) {
        $count = $result->fetch_assoc()['count'];
        echo "<p><strong>$label:</strong> $count records</p>";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>IdeaForge Database Fix Complete</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 20px auto; padding: 20px; background: #f8f9fa; }
        .container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .next-steps { background: #e3f2fd; padding: 20px; margin: 20px 0; border-left: 4px solid #2196f3; border-radius: 5px; }
        .step { background: #f8f9fa; padding: 15px; margin: 10px 0; border-radius: 5px; border-left: 3px solid #007bff; }
    </style>
</head>
<body>
    <div class="container">
        <div class="next-steps">
            <h3>🚀 Next Steps:</h3>
            <div class="step">
                <h4>1. Upload Fixed Files</h4>
                <p>Replace your current files with the enhanced versions that will be created.</p>
            </div>
            <div class="step">
                <h4>2. Test the Application</h4>
                <p>Try submitting an idea to verify the tag system works properly.</p>
            </div>
            <div class="step">
                <h4>3. Configure Microsoft Teams</h4>
                <p>Set up Teams integration using the new Teams menu option.</p>
            </div>
        </div>
        
        <p style="text-align: center; margin-top: 30px; color: #6c757d;">
            Your IdeaForge platform is now enhanced and ready! 🎯
        </p>
    </div>
</body>
</html>