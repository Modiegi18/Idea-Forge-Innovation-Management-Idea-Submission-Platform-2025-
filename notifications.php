<?php
require_once 'config.php';

// Check if user is logged in
if (!isLoggedIn()) {
    redirect('auth.html');
}

$currentUser = getUserData($_SESSION['user_id']);

// Handle marking notifications as read
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    
    switch ($_POST['action']) {
        case 'mark_read':
            $notificationId = intval($_POST['notification_id']);
            $sql = "UPDATE notifications SET is_read = 1 WHERE notification_id = ? AND user_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ii", $notificationId, $_SESSION['user_id']);
            echo json_encode(['success' => $stmt->execute()]);
            exit;
            
        case 'mark_all_read':
            $sql = "UPDATE notifications SET is_read = 1 WHERE user_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $_SESSION['user_id']);
            echo json_encode(['success' => $stmt->execute()]);
            exit;
            
        case 'delete_notification':
            $notificationId = intval($_POST['notification_id']);
            $sql = "DELETE FROM notifications WHERE notification_id = ? AND user_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ii", $notificationId, $_SESSION['user_id']);
            echo json_encode(['success' => $stmt->execute()]);
            exit;
    }
}

// Get notifications with pagination
$page = max(1, intval($_GET['page'] ?? 1));
$limit = 20;
$offset = ($page - 1) * $limit;

$sql = "SELECT n.*, i.title as idea_title 
        FROM notifications n 
        LEFT JOIN ideas i ON n.related_idea_id = i.idea_id 
        WHERE n.user_id = ? 
        ORDER BY n.created_at DESC 
        LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iii", $_SESSION['user_id'], $limit, $offset);
$stmt->execute();
$result = $stmt->get_result();

$notifications = [];
while ($row = $result->fetch_assoc()) {
    $notifications[] = $row;
}

// Get total count for pagination
$countSql = "SELECT COUNT(*) as total FROM notifications WHERE user_id = ?";
$countStmt = $conn->prepare($countSql);
$countStmt->bind_param("i", $_SESSION['user_id']);
$countStmt->execute();
$totalNotifications = $countStmt->get_result()->fetch_assoc()['total'];
$totalPages = ceil($totalNotifications / $limit);

// Get unread count
$unreadCount = getUnreadNotificationCount($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications - IdeaForge</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="css/gamification.css">
    <style>
        .notifications-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .notifications-stats {
            display: flex;
            align-items: center;
            gap: 1rem;
            font-size: 0.875rem;
            color: var(--text-light);
        }
        
        .unread-badge {
            background: var(--primary-orange);
            color: var(--white);
            padding: 0.25rem 0.75rem;
            border-radius: var(--radius-full);
            font-weight: 600;
            font-size: 0.75rem;
        }
        
        .notification-actions {
            display: flex;
            gap: 0.5rem;
        }
        
        .notification-item {
            background: var(--white);
            border-radius: var(--radius-lg);
            margin-bottom: 1rem;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--medium-gray);
            overflow: hidden;
            transition: var(--transition);
            position: relative;
        }
        
        .notification-item:hover {
            transform: translateY(-1px);
            box-shadow: var(--shadow-md);
        }
        
        .notification-item.unread {
            border-left: 4px solid var(--primary-orange);
            background: linear-gradient(135deg, var(--white) 0%, rgba(255, 107, 53, 0.02) 100%);
        }
        
        .notification-content {
            padding: 1.5rem;
            position: relative;
        }
        
        .notification-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }
        
        .notification-type {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 600;
            color: var(--text-dark);
        }
        
        .notification-icon {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.875rem;
            color: var(--white);
        }
        
        .type-idea_submitted .notification-icon {
            background: var(--gradient-blue);
        }
        
        .type-vote_received .notification-icon {
            background: var(--success);
        }
        
        .type-badge_earned .notification-icon {
            background: var(--gradient-orange);
        }
        
        .type-collaboration_invite .notification-icon {
            background: var(--gradient-orange);
        }
        
        .type-status_changed .notification-icon {
            background: var(--warning);
        }
        
        .type-teams_connected .notification-icon {
            background: #464775;
        }
        
        .notification-timestamp {
            font-size: 0.75rem;
            color: var(--text-light);
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }
        
        .notification-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }
        
        .notification-message {
            color: var(--text-light);
            line-height: 1.5;
            margin-bottom: 1rem;
        }
        
        .notification-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .notification-related {
            font-size: 0.875rem;
            color: var(--accent-blue);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }
        
        .notification-related:hover {
            text-decoration: underline;
        }
        
        .notification-controls {
            display: flex;
            gap: 0.5rem;
        }
        
        .notification-btn {
            background: none;
            border: none;
            padding: 0.25rem 0.5rem;
            border-radius: var(--radius-sm);
            cursor: pointer;
            color: var(--dark-gray);
            transition: var(--transition);
            font-size: 0.875rem;
        }
        
        .notification-btn:hover {
            background: var(--light-gray);
            color: var(--text-dark);
        }
        
        .notification-btn.mark-read {
            color: var(--success);
        }
        
        .notification-btn.delete {
            color: var(--error);
        }
        
        .empty-notifications {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--text-light);
        }
        
        .empty-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }
        
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 0.5rem;
            margin-top: 2rem;
        }
        
        .pagination-btn {
            padding: 0.5rem 1rem;
            border: 1px solid var(--medium-gray);
            background: var(--white);
            color: var(--text-dark);
            border-radius: var(--radius-md);
            text-decoration: none;
            transition: var(--transition);
        }
        
        .pagination-btn:hover {
            background: var(--light-blue);
            border-color: var(--accent-blue);
        }
        
        .pagination-btn.active {
            background: var(--accent-blue);
            color: var(--white);
            border-color: var(--accent-blue);
        }
        
        .pagination-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        .notification-filters {
            background: var(--white);
            border-radius: var(--radius-lg);
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--medium-gray);
            display: flex;
            gap: 1rem;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .filter-btn {
            padding: 0.5rem 1rem;
            border: 1px solid var(--medium-gray);
            background: var(--white);
            color: var(--text-dark);
            border-radius: var(--radius-md);
            cursor: pointer;
            transition: var(--transition);
            font-size: 0.875rem;
        }
        
        .filter-btn.active {
            background: var(--accent-blue);
            color: var(--white);
            border-color: var(--accent-blue);
        }
        
        @media (max-width: 768px) {
            .notifications-header {
                flex-direction: column;
                align-items: stretch;
            }
            
            .notification-actions {
                justify-content: center;
            }
            
            .notification-footer {
                flex-direction: column;
                gap: 0.5rem;
                align-items: stretch;
            }
            
            .notification-controls {
                justify-content: center;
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
                <li><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="ideas.php"><i class="fas fa-lightbulb"></i> Ideas</a></li>
                <li><a href="submit-idea.php"><i class="fas fa-plus-circle"></i> Submit Idea</a></li>
                <li><a href="teams.php"><i class="fab fa-microsoft"></i> Teams</a></li>
                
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
                        <a href="notifications.php" class="dropdown-item current-page">
                            <i class="fas fa-bell"></i> Notifications
                            <?php if ($unreadCount > 0): ?>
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
    <div class="main-content">
        <div class="notifications-header">
            <div>
                <h1 class="page-title">Notifications</h1>
                <div class="notifications-stats">
                    <span>Total: <?php echo $totalNotifications; ?></span>
                    <?php if ($unreadCount > 0): ?>
                        <span class="unread-badge"><?php echo $unreadCount; ?> Unread</span>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="notification-actions">
                <?php if ($unreadCount > 0): ?>
                    <button class="btn btn-outline" onclick="markAllAsRead()">
                        <i class="fas fa-check-double"></i> Mark All Read
                    </button>
                <?php endif; ?>
                <button class="btn btn-secondary" onclick="refreshNotifications()">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
            </div>
        </div>

        <!-- Notifications List -->
        <?php if (empty($notifications)): ?>
            <div class="empty-notifications">
                <div class="empty-icon">🔔</div>
                <h3>No Notifications Yet</h3>
                <p>You'll see notifications here when there are updates about your ideas, votes, and collaborations.</p>
                <a href="submit-idea.php" class="btn btn-primary" style="margin-top: 1rem;">
                    <i class="fas fa-plus-circle"></i> Submit Your First Idea
                </a>
            </div>
        <?php else: ?>
            <div class="notifications-list">
                <?php foreach ($notifications as $notification): ?>
                    <div class="notification-item <?php echo $notification['is_read'] ? '' : 'unread'; ?> type-<?php echo $notification['notification_type']; ?>" 
                         data-notification-id="<?php echo $notification['notification_id']; ?>">
                        <div class="notification-content">
                            <div class="notification-header">
                                <div class="notification-type">
                                    <div class="notification-icon">
                                        <?php
                                        $icons = [
                                            'idea_submitted' => '💡',
                                            'vote_received' => '👍',
                                            'badge_earned' => '🏆',
                                            'collaboration_invite' => '🤝',
                                            'status_changed' => '📋',
                                            'teams_connected' => '🔗',
                                            'login' => '🚀',
                                            'welcome' => '🎉'
                                        ];
                                        echo $icons[$notification['notification_type']] ?? '📢';
                                        ?>
                                    </div>
                                    <span><?php echo htmlspecialchars($notification['title']); ?></span>
                                </div>
                                
                                <div class="notification-timestamp">
                                    <i class="fas fa-clock"></i>
                                    <?php echo timeAgo($notification['created_at']); ?>
                                </div>
                            </div>
                            
                            <div class="notification-message">
                                <?php echo htmlspecialchars($notification['message']); ?>
                            </div>
                            
                            <div class="notification-footer">
                                <div>
                                    <?php if ($notification['related_idea_id'] && $notification['idea_title']): ?>
                                        <a href="idea-details.php?id=<?php echo $notification['related_idea_id']; ?>" 
                                           class="notification-related">
                                            <i class="fas fa-lightbulb"></i>
                                            <?php echo htmlspecialchars($notification['idea_title']); ?>
                                        </a>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="notification-controls">
                                    <?php if (!$notification['is_read']): ?>
                                        <button class="notification-btn mark-read" 
                                                onclick="markAsRead(<?php echo $notification['notification_id']; ?>)"
                                                title="Mark as read">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    <?php endif; ?>
                                    <button class="notification-btn delete" 
                                            onclick="deleteNotification(<?php echo $notification['notification_id']; ?>)"
                                            title="Delete notification">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
                <div class="pagination">
                    <?php if ($page > 1): ?>
                        <a href="?page=<?php echo $page - 1; ?>" class="pagination-btn">
                            <i class="fas fa-chevron-left"></i> Previous
                        </a>
                    <?php endif; ?>
                    
                    <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                        <a href="?page=<?php echo $i; ?>" 
                           class="pagination-btn <?php echo $i === $page ? 'active' : ''; ?>">
                            <?php echo $i; ?>
                        </a>
                    <?php endfor; ?>
                    
                    <?php if ($page < $totalPages): ?>
                        <a href="?page=<?php echo $page + 1; ?>" class="pagination-btn">
                            Next <i class="fas fa-chevron-right"></i>
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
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
            
            if (!userProfile.contains(event.target)) {
                dropdown.classList.remove('active');
            }
        });

        // Mark notification as read
        async function markAsRead(notificationId) {
            try {
                const formData = new FormData();
                formData.append('action', 'mark_read');
                formData.append('notification_id', notificationId);
                
                const response = await fetch('notifications.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    const notification = document.querySelector(`[data-notification-id="${notificationId}"]`);
                    notification.classList.remove('unread');
                    
                    const markReadBtn = notification.querySelector('.mark-read');
                    if (markReadBtn) {
                        markReadBtn.remove();
                    }
                    
                    updateUnreadCount();
                }
            } catch (error) {
                console.error('Error marking notification as read:', error);
            }
        }

        // Mark all notifications as read
        async function markAllAsRead() {
            try {
                const formData = new FormData();
                formData.append('action', 'mark_all_read');
                
                const response = await fetch('notifications.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    location.reload();
                }
            } catch (error) {
                console.error('Error marking all notifications as read:', error);
            }
        }

        // Delete notification
        async function deleteNotification(notificationId) {
            if (!confirm('Are you sure you want to delete this notification?')) {
                return;
            }
            
            try {
                const formData = new FormData();
                formData.append('action', 'delete_notification');
                formData.append('notification_id', notificationId);
                
                const response = await fetch('notifications.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    const notification = document.querySelector(`[data-notification-id="${notificationId}"]`);
                    notification.style.opacity = '0';
                    notification.style.transform = 'translateX(100%)';
                    
                    setTimeout(() => {
                        notification.remove();
                        updateUnreadCount();
                    }, 300);
                }
            } catch (error) {
                console.error('Error deleting notification:', error);
            }
        }

        // Refresh notifications
        function refreshNotifications() {
            location.reload();
        }

        // Update unread count in navigation
        function updateUnreadCount() {
            // This would typically make an AJAX call to get the updated count
            // For now, we'll just reload the page
            setTimeout(() => location.reload(), 1000);
        }

        // Auto-refresh notifications every 30 seconds
        setInterval(() => {
            if (document.visibilityState === 'visible') {
                // Only refresh if page is visible to user
                fetch('notifications.php')
                    .then(() => {
                        // Silently check for new notifications
                        // In a real app, you'd update the count without full reload
                    })
                    .catch(() => {
                        // Silently handle errors
                    });
            }
        }, 30000);
    </script>
</body>
</html>

<?php
// Helper function to display time ago
function timeAgo($datetime) {
    $time = time() - strtotime($datetime);
    
    if ($time < 60) return 'Just now';
    if ($time < 3600) return floor($time / 60) . ' minutes ago';
    if ($time < 86400) return floor($time / 3600) . ' hours ago';
    if ($time < 2592000) return floor($time / 86400) . ' days ago';
    if ($time < 31536000) return floor($time / 2592000) . ' months ago';
    
    return floor($time / 31536000) . ' years ago';
}
?>