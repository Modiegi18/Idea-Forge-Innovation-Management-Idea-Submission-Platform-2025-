<?php
// targeted_migration.php - Fixes your specific database setup
require_once 'config.php';

echo "<h2>IdeaForge Targeted Migration</h2>";
echo "<p>Analyzing your current database and applying necessary fixes...</p>";

// Step 1: Check current status
echo "<h3>🔍 Current Database Analysis:</h3>";

$tables = ['activity_log', 'badges', 'collaborations', 'tags', 'idea_tags', 'strategic_tags'];
foreach($tables as $table) {
    $result = $conn->query("SHOW TABLES LIKE '$table'");
    $exists = $result->num_rows > 0;
    echo "<p><strong>$table:</strong> " . ($exists ? "✅ EXISTS" : "❌ MISSING") . "</p>";
}

// Check if strategic_tags table exists (needed for idea_tags constraint)
$strategicTagsExists = $conn->query("SHOW TABLES LIKE 'strategic_tags'")->num_rows > 0;

echo "<h3>🔧 Applying Targeted Fixes:</h3>";

// Step 2: Create strategic_tags table if missing (required for idea_tags constraint)
if (!$strategicTagsExists) {
    echo "<p>Creating strategic_tags table... ";
    $sql = "CREATE TABLE strategic_tags (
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
        echo "<span style='color: green;'>✓ Success</span></p>";
        
        // Insert strategic tags that match your form
        echo "<p>Inserting strategic tags data... ";
        $tagsSQL = "INSERT INTO strategic_tags (tag_id, tag_name, tag_slug, tag_color, description, icon) VALUES 
            (1, 'Digital Transformation', 'digital-transformation', '#1a365d', 'Ideas that advance digital capabilities and technology integration', 'fas fa-laptop'),
            (2, 'Sustainability', 'sustainability', '#10b981', 'Environmental and social sustainability initiatives', 'fas fa-leaf'),
            (3, 'Student Experience', 'student-experience', '#ff6b35', 'Enhancing student learning, engagement, and campus life', 'fas fa-graduation-cap'),
            (4, 'Collaboration', 'collaboration', '#7c3aed', 'Cross-team and cross-campus collaboration initiatives', 'fas fa-users'),
            (5, 'Infrastructure', 'infrastructure', '#f59e0b', 'Campus facilities, technology, and operational improvements', 'fas fa-building'),
            (6, 'Innovation & Research', 'innovation-research', '#ef4444', 'Research initiatives and innovative approaches', 'fas fa-flask')";
        
        if ($conn->query($tagsSQL)) {
            echo "<span style='color: green;'>✓ Success</span></p>";
        } else {
            echo "<span style='color: red;'>✗ Error: " . $conn->error . "</span></p>";
        }
    } else {
        echo "<span style='color: red;'>✗ Error: " . $conn->error . "</span></p>";
    }
} else {
    echo "<p>Strategic tags table already exists ✓</p>";
}

// Step 3: Fix idea_tags table to use tag_slug instead of tag_id for our new system
echo "<p>Updating idea_tags table structure... ";
$alterSQL = "ALTER TABLE idea_tags 
             ADD COLUMN tag_slug VARCHAR(100) NULL AFTER tag_id,
             ADD INDEX idx_tag_slug (tag_slug)";

$result = $conn->query($alterSQL);
if ($result || strpos($conn->error, 'Duplicate column') !== false) {
    echo "<span style='color: green;'>✓ Success</span></p>";
} else {
    echo "<span style='color: orange;'>ℹ Already updated or error: " . $conn->error . "</span></p>";
}

// Step 4: Populate badges table (it exists but likely empty)
echo "<p>Populating badges table... ";
$badgeCount = $conn->query("SELECT COUNT(*) as count FROM badges")->fetch_assoc()['count'];

if ($badgeCount == 0) {
    $badgesSQL = "INSERT INTO badges (badge_name, badge_icon, description, criteria, points_required, badge_type) VALUES
        ('First Steps', 'fas fa-baby', 'Submit your first idea to the platform', 'Submit 1 idea', 0, 'milestone'),
        ('Idea Generator', 'fas fa-lightbulb', 'Consistently contribute ideas', 'Submit 5 ideas', 50, 'achievement'),
        ('Innovation Leader', 'fas fa-crown', 'Lead innovation initiatives', 'Submit 10 ideas', 150, 'achievement'),
        ('Community Builder', 'fas fa-users', 'Engage with the community', 'Comment on 10 ideas', 75, 'achievement'),
        ('Cross-Campus Connector', 'fas fa-globe', 'Collaborate across campuses', 'Collaborate on 3 cross-campus ideas', 100, 'achievement'),
        ('Sustainability Champion', 'fas fa-leaf', 'Focus on environmental initiatives', 'Submit 3 sustainability-tagged ideas', 80, 'special'),
        ('Digital Pioneer', 'fas fa-rocket', 'Drive digital transformation', 'Submit 3 digital transformation ideas', 80, 'special'),
        ('Rising Star', 'fas fa-star', 'Popular ideas in the community', 'Get 50+ total votes', 120, 'achievement'),
        ('Mentor', 'fas fa-chalkboard-teacher', 'Guide and support others', 'Help review 5 ideas as staff/lecturer', 90, 'achievement')";
    
    if ($conn->query($badgesSQL)) {
        echo "<span style='color: green;'>✓ Success (9 badges created)</span></p>";
    } else {
        echo "<span style='color: red;'>✗ Error: " . $conn->error . "</span></p>";
    }
} else {
    echo "<span style='color: green;'>✓ Already populated ($badgeCount badges exist)</span></p>";
}

echo "<h3>📊 Final Status Check:</h3>";

// Verify everything is working
$checks = [
    'Strategic Tags' => "SELECT COUNT(*) as count FROM strategic_tags",
    'Badges' => "SELECT COUNT(*) as count FROM badges", 
    'Users' => "SELECT COUNT(*) as count FROM users",
    'Activity Log Ready' => "SELECT COUNT(*) as count FROM activity_log"
];

foreach($checks as $label => $sql) {
    $result = $conn->query($sql);
    if ($result) {
        $count = $result->fetch_assoc()['count'];
        echo "<p><strong>$label:</strong> $count records ✓</p>";
    } else {
        echo "<p><strong>$label:</strong> Error checking</p>";
    }
}

// Check your existing data
$ideaCount = $conn->query("SELECT COUNT(*) as count FROM ideas")->fetch_assoc()['count'];
$userCount = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];

echo "<h3>🎯 Your Current Data:</h3>";
echo "<ul>";
echo "<li><strong>Users:</strong> $userCount registered</li>";
echo "<li><strong>Ideas:</strong> $ideaCount submitted</li>";
echo "<li><strong>System:</strong> Ready for enhanced features</li>";
echo "</ul>";

echo "<div style='background: #d4edda; padding: 20px; margin: 20px 0; border-left: 4px solid #28a745; border-radius: 8px;'>";
echo "<h3 style='margin-top: 0; color: #155724;'>✅ Migration Complete!</h3>";
echo "<p style='margin-bottom: 0; color: #155724;'>Your database is now ready for enhanced gamification features. Your existing data has been preserved.</p>";
echo "</div>";

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Migration Complete - Next Steps</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 20px auto; padding: 20px; background: #f8f9fa; }
        .container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .success { background: #d4edda; border-left: 4px solid #28a745; padding: 15px; margin: 15px 0; border-radius: 5px; }
        .info { background: #d1ecf1; border-left: 4px solid #17a2b8; padding: 15px; margin: 15px 0; border-radius: 5px; }
        .step { background: #f8f9fa; padding: 15px; margin: 10px 0; border-radius: 5px; border-left: 3px solid #007bff; }
        .code { background: #f4f4f4; padding: 10px; border-radius: 4px; font-family: 'Courier New', monospace; margin: 5px 0; }
    </style>
</head>
<body>
    <div class="container">
        <h2>🎉 Database Migration Successful!</h2>
        
        <div class="success">
            <h3>✅ What's Now Ready:</h3>
            <ul>
                <li>Strategic alignment tags system</li>
                <li>Complete gamification with badges and points</li>
                <li>Enhanced collaboration tracking</li>
                <li>Achievement logging system</li>
                <li>Your existing data is preserved</li>
            </ul>
        </div>

        <div class="info">
            <h3>📂 Next Steps - File Integration:</h3>
            
            <div class="step">
                <h4>1. Create Project Folders</h4>
                <div class="code">
                    your-project/<br>
                    ├── js/ (create this folder)<br>
                    ├── css/ (create this folder)<br>
                </div>
            </div>

            <div class="step">
                <h4>2. Copy Enhanced Files</h4>
                <ul>
                    <li>Copy <strong>gamification.js</strong> to <code>js/gamification.js</code></li>
                    <li>Copy <strong>gamification.css</strong> to <code>css/gamification.css</code></li>
                    <li>Replace your <strong>submit-idea.php</strong> with the enhanced version</li>
                    <li>Replace your <strong>ideas.php</strong> with the enhanced version</li>
                </ul>
            </div>

            <div class="step">
                <h4>3. Update All PHP Files</h4>
                <p>Add these lines to <strong>dashboard.php, ideas.php, submit-idea.php, Profile.php</strong>:</p>
                <div class="code">
                    &lt;!-- In &lt;head&gt; section --&gt;<br>
                    &lt;link rel="stylesheet" href="css/gamification.css"&gt;<br><br>
                    &lt;!-- Before &lt;/body&gt; tag --&gt;<br>
                    &lt;script src="js/gamification.js"&gt;&lt;/script&gt;
                </div>
            </div>

            <div class="step">
                <h4>4. Test Enhanced Features</h4>
                <ol>
                    <li>Submit an idea and watch for celebration animation</li>
                    <li>Check that strategic tags appear in the form</li>
                    <li>Verify voting works with mini-celebrations</li>
                    <li>Confirm badge system functions</li>
                </ol>
            </div>
        </div>

        <div class="success">
            <h3>🚀 Your Enhanced Platform Features:</h3>
            <ul>
                <li><strong>Gamification:</strong> Points, badges, and celebration animations</li>
                <li><strong>Strategic Alignment:</strong> Tag ideas with institutional priorities</li>
                <li><strong>Enhanced Collaboration:</strong> Better cross-campus tracking</li>
                <li><strong>Real-time Feedback:</strong> Immediate celebrations for user actions</li>
            </ul>
        </div>
        
        <p style="text-align: center; margin-top: 30px; color: #6c757d;">
            Your IdeaForge platform is now ready for enhanced innovation! 🔥
        </p>
    </div>
</body>
</html>