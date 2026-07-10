<?php
require_once 'config.php';

// Check if user is logged in
if (!isLoggedIn()) {
    redirect('auth.html');
}

$currentUser = getUserData($_SESSION['user_id']);
$userId = $_SESSION['user_id'];

// Get user statistics
$stats = [
    'ideas' => 0,
    'votes' => 0,
    'badges' => 0,
    'collaborations' => 0
];

// Count user's ideas
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM ideas WHERE user_id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$stats['ideas'] = $result->fetch_assoc()['count'];

// Count total votes received on user's ideas
$stmt = $conn->prepare("SELECT COALESCE(SUM(total_votes), 0) as count FROM ideas WHERE user_id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$stats['votes'] = $result->fetch_assoc()['count'];

// Count badges (if badges table exists)
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM user_badges WHERE user_id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$stats['badges'] = $result->fetch_assoc()['count'];

// Count collaborations (accepted collaborations only)
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM collaborations WHERE user_id = ? AND status = 'accepted'");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$stats['collaborations'] = $result->fetch_assoc()['count'];

// Get recent ideas (last 3)
$stmt = $conn->prepare("
    SELECT i.*, u.first_name, u.last_name
    FROM ideas i 
    JOIN users u ON i.user_id = u.user_id
    WHERE i.status IN ('approved', 'pending')
    ORDER BY i.created_at DESC 
    LIMIT 3
");
$stmt->execute();
$recentIdeas = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Get trending ideas (most votes + comments in last 7 days)
$stmt = $conn->prepare("
    SELECT i.*, u.first_name, u.last_name
    FROM ideas i 
    JOIN users u ON i.user_id = u.user_id
    WHERE i.status = 'approved' 
    AND i.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
    ORDER BY (i.total_votes + i.total_comments) DESC
    LIMIT 3
");
$stmt->execute();
$trendingIdeas = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - IdeaForge</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
    <style>
        /* Dashboard Specific Styles */
        .dashboard-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
        }

        .welcome-section {
            background: var(--gradient-blue);
            border-radius: var(--radius-xl);
            padding: 2.5rem;
            color: var(--white);
            margin-bottom: 2.5rem;
            box-shadow: var(--shadow-xl);
            position: relative;
            overflow: hidden;
        }

        .welcome-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 300px;
            height: 300px;
            background: var(--gradient-orange);
            border-radius: 50%;
            opacity: 0.1;
        }

        .welcome-content {
            position: relative;
            z-index: 1;
        }

        .welcome-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .welcome-subtitle {
            font-size: 1.125rem;
            opacity: 0.9;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2.5rem;
        }

        .stat-card {
            background: var(--white);
            border-radius: var(--radius-xl);
            padding: 2rem;
            box-shadow: var(--shadow-md);
            border: 1px solid var(--medium-gray);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--gradient-blue);
        }

        .stat-card.orange::before {
            background: var(--gradient-orange);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-xl);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: var(--radius-lg);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
            margin-bottom: 1rem;
            background: var(--light-blue);
            color: var(--primary-blue);
        }

        .stat-card.orange .stat-icon {
            background: var(--light-orange);
            color: var(--primary-orange);
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-blue);
            margin-bottom: 0.5rem;
            line-height: 1;
        }

        .stat-label {
            font-size: 0.875rem;
            color: var(--text-light);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        /* Dashboard Content Grid */
        .dashboard-content {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 2rem;
        }

        .content-section {
            background: var(--white);
            border-radius: var(--radius-xl);
            padding: 2rem;
            box-shadow: var(--shadow-md);
            border: 1px solid var(--medium-gray);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--medium-gray);
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-blue);
        }

        .view-all-link {
            color: var(--primary-orange);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: var(--transition);
        }

        .view-all-link:hover {
            color: var(--secondary-orange);
            transform: translateX(3px);
        }

        /* Recent Ideas List */
        .idea-list-item {
            padding: 1.25rem;
            border-left: 4px solid var(--primary-blue);
            background: var(--light-blue);
            border-radius: var(--radius-md);
            margin-bottom: 1rem;
            transition: var(--transition);
        }

        .idea-list-item:hover {
            transform: translateX(5px);
            box-shadow: var(--shadow-md);
        }

        .idea-list-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--primary-blue);
            margin-bottom: 0.5rem;
        }

        .idea-list-description {
            font-size: 0.875rem;
            color: var(--text-light);
            margin-bottom: 0.75rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .idea-list-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.75rem;
            color: var(--text-light);
        }

        .idea-list-author {
            font-weight: 600;
        }

        .idea-list-stats {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .idea-list-stats span {
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .idea-status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: var(--radius-full);
            font-weight: 600;
            font-size: 0.7rem;
            text-transform: uppercase;
        }

        /* Trending Section */
        .trending-item {
            padding: 1rem;
            border-radius: var(--radius-md);
            margin-bottom: 1rem;
            transition: var(--transition);
            border: 1px solid var(--medium-gray);
            background: var(--white);
        }

        .trending-item:hover {
            border-color: var(--primary-orange);
            box-shadow: var(--shadow-md);
        }

        .trending-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 0.5rem;
        }

        .trending-title {
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-dark);
            flex: 1;
        }

        .hot-badge {
            background: var(--gradient-orange);
            color: var(--white);
            padding: 0.25rem 0.75rem;
            border-radius: var(--radius-full);
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .trending-comments {
            font-size: 0.875rem;
            color: var(--text-light);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
            color: var(--text-light);
        }

        .empty-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        /* Quick Actions */
        .quick-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-top: 2rem;
        }

        .quick-action-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            padding: 1rem;
            border-radius: var(--radius-lg);
            font-weight: 600;
            text-decoration: none;
            transition: var(--transition);
            border: 2px solid var(--medium-gray);
            background: var(--white);
            color: var(--text-dark);
        }

        .quick-action-btn:hover {
            border-color: var(--primary-blue);
            color: var(--primary-blue);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .quick-action-btn.primary {
            background: var(--gradient-blue);
            color: var(--white);
            border: none;
        }

        .quick-action-btn.primary:hover {
            transform: translateY(-2px) scale(1.02);
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .dashboard-content {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .quick-actions {
                grid-template-columns: 1fr;
            }

            .welcome-title {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav>
        <div class="nav-container">
            <a href="dashboard.php" class="logo">
                <div class="logo-icon">💡</div>
                <span>IdeaForge</span>
            </a>
            <ul class="nav-links">

            <li><a href="Dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>

            <li><a href="ideas.php"><i class="fas fa-lightbulb"></i> Browse Ideas</a></li>

            <li><a href="submit-idea.php"><i class="fas fa-plus-circle"></i> Submit Idea</a></li>

            <li><a href="teams.php"><i class="fab fa-microsoft"></i> Teams</a></li>

            <li>

                
                <li class="user-section">
                    <button class="user-profile" onclick="toggleProfileDropdown()">
                        <div class="user-avatar">
                            <?php echo strtoupper(substr($currentUser['first_name'], 0, 1) . substr($currentUser['last_name'], 0, 1)); ?>
                        </div>
                        <span><?php echo htmlspecialchars($currentUser['first_name']); ?></span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    
                    <div class="profile-dropdown" id="profileDropdown">
                        <a href="Profile.php" class="dropdown-item">
                            <i class="fas fa-user"></i> Profile
                        </a>
                        <a href="notifications.php" class="dropdown-item">
                            <i class="fas fa-bell"></i> Notifications
                            <?php 
                            $unreadCount = getUnreadNotificationCount($_SESSION['user_id']);
                            if ($unreadCount > 0): 
                            ?>
                                <span class="notification-badge"><?php echo $unreadCount; ?></span>
                            <?php endif; ?>
                        </a>
                        <a href="Logout.php" class="dropdown-item logout-item">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </div>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="dashboard-container">
        <!-- Welcome Section -->
        <div class="welcome-section">
            <div class="welcome-content">
                <h1 class="welcome-title">
                    Welcome back, <?php echo htmlspecialchars($currentUser['first_name']); ?>! 👋
                </h1>
                <p class="welcome-subtitle">
                    Here's what's happening with innovation at Eduvos today
                </p>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-lightbulb"></i>
                </div>
                <div class="stat-value"><?php echo $stats['ideas']; ?></div>
                <div class="stat-label">Your Ideas</div>
            </div>

            <div class="stat-card orange">
                <div class="stat-icon">
                    <i class="fas fa-star"></i>
                </div>
                <div class="stat-value"><?php echo $stats['votes']; ?></div>
                <div class="stat-label">Total Votes</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-trophy"></i>
                </div>
                <div class="stat-value"><?php echo $stats['badges']; ?></div>
                <div class="stat-label">Badges Earned</div>
            </div>

            <div class="stat-card orange">
                <div class="stat-icon">
                    <i class="fas fa-handshake"></i>
                </div>
                <div class="stat-value"><?php echo $stats['collaborations']; ?></div>
                <div class="stat-label">Collaborations</div>
            </div>
        </div>

        <!-- Dashboard Content Grid -->
        <div class="dashboard-content">
            <!-- Recent Ideas Section -->
            <div class="content-section">
                <div class="section-header">
                    <h2 class="section-title">Recent Ideas</h2>
                    <a href="ideas.php" class="view-all-link">
                        View All <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <?php if (empty($recentIdeas)): ?>
                    <div class="empty-state">
                        <div class="empty-icon">💡</div>
                        <p>No ideas yet. Be the first to share your innovation!</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($recentIdeas as $idea): ?>
                        <div class="idea-list-item">
                            <h3 class="idea-list-title"><?php echo htmlspecialchars($idea['title']); ?></h3>
                            <p class="idea-list-description">
                                <?php echo htmlspecialchars(substr($idea['description'], 0, 150)) . '...'; ?>
                            </p>
                            <div class="idea-list-meta">
                                <div>
                                    <span class="idea-list-author">
                                        <?php 
                                        if ($idea['is_anonymous']) {
                                            echo 'Anonymous';
                                        } else {
                                            echo htmlspecialchars($idea['first_name'] . ' ' . $idea['last_name']);
                                        }
                                        ?>
                                    </span>
                                    <span class="idea-status-badge status-<?php echo $idea['status']; ?>">
                                        <?php echo ucfirst(str_replace('_', ' ', $idea['status'])); ?>
                                    </span>
                                </div>
                                <div class="idea-list-stats">
                                    <span>
                                        <i class="fas fa-heart"></i> <?php echo $idea['total_votes']; ?>
                                    </span>
                                    <span>
                                        <i class="fas fa-comment"></i> <?php echo $idea['total_comments']; ?>
                                    </span>
                                    <span><i class="fas fa-clock"></i> <?php echo date('M d', strtotime($idea['created_at'])); ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

                <div class="quick-actions">
                    <a href="submit-idea.php" class="quick-action-btn primary">
                        <i class="fas fa-plus-circle"></i>
                        Submit New Idea
                    </a>
                    <a href="ideas.php" class="quick-action-btn">
                        <i class="fas fa-search"></i>
                        Explore Ideas
                    </a>
                </div>
            </div>

            <!-- Trending Section -->
            <div class="content-section">
                <div class="section-header">
                    <h2 class="section-title">Trending 🔥</h2>
                </div>

                <?php if (empty($trendingIdeas)): ?>
                    <div class="empty-state">
                        <div class="empty-icon">📈</div>
                        <p>No trending ideas this week.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($trendingIdeas as $idea): ?>
                        <div class="trending-item">
                            <div class="trending-header">
                                <h4 class="trending-title"><?php echo htmlspecialchars($idea['title']); ?></h4>
                                <span class="hot-badge">
                                    <i class="fas fa-fire"></i> Hot
                                </span>
                            </div>
                            <p class="trending-comments">
                                <?php echo $idea['total_comments']; ?> comments
                            </p>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // Profile dropdown functionality
        function toggleProfileDropdown() {
            const dropdown = document.getElementById('profileDropdown');
            dropdown.classList.toggle('active');
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('profileDropdown');
            const userProfile = document.querySelector('.user-profile');
            
            if (userProfile && !userProfile.contains(event.target)) {
                dropdown.classList.remove('active');
            }
        });
    </script>
</body>
</html>