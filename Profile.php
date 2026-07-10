<?php
require_once 'config.php';

// Check if user is logged in
if (!isLoggedIn()) {
    redirect('auth.html');
}

// Get user data
$userId = $_SESSION['user_id'];
$userData = getUserData($userId);
$userIdeaCount = getUserIdeaCount($userId);
$userTotalVotes = getUserTotalVotes($userId);
$implementedCount = getImplementedIdeasCount($userId);
$unreadNotifications = getUnreadNotificationCount($userId);

// Get user's ideas with their statuses
$userIdeasSql = "SELECT * FROM ideas WHERE user_id = ? ORDER BY created_at DESC LIMIT 10";
$stmt = $conn->prepare($userIdeasSql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$userIdeasResult = $stmt->get_result();
$userIdeas = [];
while ($row = $userIdeasResult->fetch_assoc()) {
    $userIdeas[] = $row;
}

// Get user's badges
$userBadgesSql = "SELECT b.*, ub.earned_at FROM user_badges ub 
                  JOIN badges b ON ub.badge_id = b.badge_id 
                  WHERE ub.user_id = ? ORDER BY ub.earned_at DESC";
$badgeStmt = $conn->prepare($userBadgesSql);
$badgeStmt->bind_param("i", $userId);
$badgeStmt->execute();
$userBadgesResult = $badgeStmt->get_result();
$userBadges = [];
while ($row = $userBadgesResult->fetch_assoc()) {
    $userBadges[] = $row;
}

// Calculate user level based on points
$totalPoints = $userData['total_points'];
$userLevel = 'Newcomer';
if ($totalPoints >= 500) {
    $userLevel = 'Innovation Champion';
} elseif ($totalPoints >= 200) {
    $userLevel = 'Idea Master';
} elseif ($totalPoints >= 100) {
    $userLevel = 'Rising Star';
} elseif ($totalPoints >= 50) {
    $userLevel = 'Contributor';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($userData['first_name']) ?>'s Profile - IdeaForge</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="css/gamification.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Additional profile-specific styles */
        .profile-container {
            max-width: 1000px;
            margin: 0 auto;
        }

        .profile-header {
            text-align: center;
            background: var(--gradient-blue);
            color: var(--white);
            padding: 3rem 2rem;
            border-radius: var(--radius-xl);
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
        }

        .profile-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="20" cy="20" r="2" fill="rgba(255,255,255,0.1)"/><circle cx="80" cy="30" r="1.5" fill="rgba(255,255,255,0.1)"/><circle cx="40" cy="70" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="90" cy="80" r="2.5" fill="rgba(255,255,255,0.1)"/></svg>');
            pointer-events: none;
        }

        .profile-avatar-large {
            width: 120px;
            height: 120px;
            border-radius: var(--radius-full);
            background: var(--gradient-orange);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            font-weight: 700;
            color: var(--white);
            margin: 0 auto 1rem;
            border: 4px solid rgba(255, 255, 255, 0.3);
            position: relative;
            z-index: 1;
        }

        .profile-header h2 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            position: relative;
            z-index: 1;
        }

        .level-badge {
            background: var(--gradient-orange);
            color: var(--white);
            padding: 0.75rem 2rem;
            border-radius: var(--radius-full);
            font-weight: 700;
            font-size: 1.1rem;
            display: inline-block;
            box-shadow: var(--shadow-lg);
            position: relative;
            z-index: 1;
        }

        .profile-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .stat-item {
            background: var(--white);
            padding: 2rem;
            border-radius: var(--radius-xl);
            text-align: center;
            box-shadow: var(--shadow-md);
            transition: var(--transition);
            border: 1px solid var(--medium-gray);
        }

        .stat-item:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
        }

        .stat-item .number {
            font-size: 3rem;
            font-weight: 700;
            background: var(--gradient-blue);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
        }

        .stat-item .label {
            color: var(--text-light);
            font-weight: 500;
        }

        .badges-section {
            margin-bottom: 3rem;
        }

        .badges-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1.5rem;
        }

        .badge-item {
            background: var(--white);
            padding: 1.5rem;
            border-radius: var(--radius-xl);
            text-align: center;
            box-shadow: var(--shadow-md);
            transition: var(--transition);
            border: 2px solid var(--medium-gray);
            position: relative;
        }

        .badge-item:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .badge-item.earned {
            border-color: var(--success);
            background: linear-gradient(135deg, var(--white) 0%, rgba(16, 185, 129, 0.05) 100%);
        }

        .badge-item.locked {
            opacity: 0.5;
            background: var(--light-gray);
        }

        .badge-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            display: block;
        }

        .badge-item .badge-name {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }

        .badge-item .badge-description {
            font-size: 0.875rem;
            color: var(--text-light);
        }

        .badge-earned-date {
            position: absolute;
            top: 0.5rem;
            right: 0.5rem;
            background: var(--success);
            color: var(--white);
            padding: 0.25rem 0.5rem;
            border-radius: var(--radius-md);
            font-size: 0.75rem;
            font-weight: 600;
        }

        .contribution-history {
            background: var(--white);
            border-radius: var(--radius-xl);
            padding: 2rem;
            box-shadow: var(--shadow-md);
            border: 1px solid var(--medium-gray);
        }

        .history-item {
            padding: 1.5rem;
            border-radius: var(--radius-lg);
            margin-bottom: 1rem;
            border-left: 4px solid var(--medium-gray);
            background: var(--light-gray);
            transition: var(--transition);
        }

        .history-item:hover {
            transform: translateX(5px);
            box-shadow: var(--shadow-md);
        }

        .history-item.status-pending {
            border-left-color: var(--warning);
        }

        .history-item.status-under_review {
            border-left-color: var(--info);
        }

        .history-item.status-approved {
            border-left-color: var(--success);
        }

        .history-item.status-implemented {
            border-left-color: var(--primary-orange);
            background: linear-gradient(135deg, var(--light-gray) 0%, rgba(255, 107, 53, 0.05) 100%);
        }

        .history-item.status-rejected {
            border-left-color: var(--error);
        }

        .status-label {
            float: right;
            padding: 0.25rem 0.75rem;
            border-radius: var(--radius-full);
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .status-label.pending {
            background: var(--light-orange);
            color: var(--warning);
        }

        .status-label.under_review {
            background: rgba(59, 130, 246, 0.1);
            color: var(--info);
        }

        .status-label.approved {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success);
        }

        .status-label.implemented {
            background: var(--gradient-orange);
            color: var(--white);
        }

        .status-label.rejected {
            background: rgba(239, 68, 68, 0.1);
            color: var(--error);
        }

        @media (max-width: 768px) {
            .profile-stats {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .badges-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .profile-header h2 {
                font-size: 2rem;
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
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="ideas.php">Browse Ideas</a></li>
                <li><a href="submit-idea.php">Submit Idea</a></li>
                <?php if (isStaff() || isLecturer()): ?>
                <li><a href="admin.php">Admin Panel</a></li>
                <?php endif; ?>
                
                <!-- Profile dropdown -->
                <li class="user-section">
                    <button class="user-profile" id="profileDropdownBtn">
                        <div class="user-avatar">
                            <?= strtoupper(substr($userData['first_name'], 0, 1) . substr($userData['last_name'], 0, 1)) ?>
                        </div>
                        <span><?= htmlspecialchars($userData['first_name'] . ' ' . $userData['last_name']) ?></span>
                        <i class="fas fa-chevron-down"></i>
                        <?php if ($unreadNotifications > 0): ?>
                        <span class="notification-badge"><?= $unreadNotifications ?></span>
                        <?php endif; ?>
                    </button>
                    <div class="profile-dropdown" id="profileDropdown">
                        <a href="Profile.php" class="dropdown-item">
                            <i class="fas fa-user"></i> View Profile
                        </a>
                        <a href="notifications.php" class="dropdown-item">
                            <i class="fas fa-bell"></i> Notifications 
                            <?php if ($unreadNotifications > 0): ?>
                            <span class="notification-badge"><?= $unreadNotifications ?></span>
                            <?php endif; ?>
                        </a>
                        <a href="settings.php" class="dropdown-item">
                            <i class="fas fa-cog"></i> Settings
                        </a>
                        <a href="Logout.php" class="dropdown-item logout-item">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </div>
                </li>
            </ul>
        </div>
    </nav>

    <div class="main-content profile-container">
        
        <!-- Profile Header -->
        <div class="profile-header">
            <div class="profile-avatar-large">
                <?= strtoupper(substr($userData['first_name'], 0, 1) . substr($userData['last_name'], 0, 1)) ?>
            </div>
            <h2><?= htmlspecialchars($userData['first_name'] . ' ' . $userData['last_name']) ?></h2>
            <p style="font-size: 1.1rem; opacity: 0.9; margin-bottom: 0.5rem;">
                <?= ucfirst($userData['user_type']) ?> Innovator | <?= htmlspecialchars($userData['campus']) ?>
            </p>
            <div class="level-badge"><?= $userLevel ?></div>
        </div>

        <!-- Profile Stats -->
        <div class="profile-stats">
            <div class="stat-item">
                <div class="number"><?= $userIdeaCount ?></div>
                <div class="label">Ideas Submitted</div>
            </div>
            <div class="stat-item">
                <div class="number"><?= $implementedCount ?></div>
                <div class="label">Ideas Implemented</div>
            </div>
            <div class="stat-item">
                <div class="number"><?= $userTotalVotes ?></div>
                <div class="label">Total Votes Received</div>
            </div>
            <div class="stat-item">
                <div class="number"><?= $totalPoints ?></div>
                <div class="label">Innovation Points</div>
            </div>
        </div>

        <!-- Edit Profile Section -->
        <div class="card" style="margin-top: 2rem;">
            <div class="card-header">
                <h3><i class="fas fa-user-edit"></i> Edit Profile</h3>
            </div>
            <div class="card-body">
                <!-- Personal Information Form -->
                <form id="profileForm" onsubmit="updateProfile(event)" style="margin-bottom: 2rem;">
                    <h4 style="color: var(--primary-blue); margin-bottom: 1rem;">Personal Information</h4>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label class="form-label">First Name</label>
                            <input type="text" name="first_name" class="form-input" 
                                   value="<?php echo htmlspecialchars($userData['first_name']); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Last Name</label>
                            <input type="text" name="last_name" class="form-input" 
                                   value="<?php echo htmlspecialchars($userData['last_name']); ?>" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-input" 
                               value="<?php echo htmlspecialchars($userData['email']); ?>" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </form>
                
                <!-- Change Password Form -->
                <form id="passwordForm" onsubmit="changePassword(event)" style="border-top: 1px solid var(--medium-gray); padding-top: 2rem;">
                    <h4 style="color: var(--primary-blue); margin-bottom: 1rem;">Change Password</h4>
                    
                    <div class="form-group">
                        <label class="form-label">Current Password</label>
                        <input type="password" name="current_password" class="form-input" required>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label class="form-label">New Password</label>
                            <input type="password" name="new_password" class="form-input" minlength="6" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Confirm New Password</label>
                            <input type="password" name="confirm_password" class="form-input" minlength="6" required>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-secondary">
                        <i class="fas fa-key"></i> Change Password
                    </button>
                </form>
            </div>
        </div>

        <!-- Badges Section -->
        <div class="badges-section">
            <h3 style="color: var(--primary-blue); margin-bottom: 2rem; text-align: center; font-size: 2rem;">Achievements & Badges</h3>
            <div class="badges-grid">
                <?php if (!empty($userBadges)): ?>
                    <?php foreach ($userBadges as $badge): ?>
                    <div class="badge-item earned">
                        <div class="badge-earned-date">✓ Earned</div>
                        <i class="badge-icon <?= $badge['badge_icon'] ?>" style="color: var(--success);"></i>
                        <div class="badge-name"><?= htmlspecialchars($badge['badge_name']) ?></div>
                        <div class="badge-description"><?= htmlspecialchars($badge['description']) ?></div>
                        <div style="font-size: 0.75rem; color: var(--text-light); margin-top: 0.5rem;">
                            Earned <?= date('M j, Y', strtotime($badge['earned_at'])) ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
                
                <!-- Sample locked badges based on criteria -->
                <div class="badge-item <?= $userIdeaCount >= 1 ? 'earned' : 'locked' ?>" title="<?= $userIdeaCount >= 1 ? 'First Steps: Submitted your first idea.' : 'Locked: Submit your first idea to unlock.' ?>">
                    <i class="badge-icon fas fa-baby" style="color: <?= $userIdeaCount >= 1 ? 'var(--success)' : 'var(--medium-gray)' ?>;"></i>
                    <div class="badge-name">First Steps</div>
                    <div class="badge-description">Submit your first idea to the platform</div>
                </div>
                
                <div class="badge-item <?= $userIdeaCount >= 5 ? 'earned' : 'locked' ?>" title="<?= $userIdeaCount >= 5 ? 'Idea Generator: Submitted 5+ ideas.' : 'Locked: Submit 5 ideas to unlock.' ?>">
                    <i class="badge-icon fas fa-lightbulb" style="color: <?= $userIdeaCount >= 5 ? 'var(--accent-blue)' : 'var(--medium-gray)' ?>;"></i>
                    <div class="badge-name">Idea Generator</div>
                    <div class="badge-description">Consistently contribute ideas</div>
                </div>
                
                <div class="badge-item <?= $userTotalVotes >= 50 ? 'earned' : 'locked' ?>" title="<?= $userTotalVotes >= 50 ? 'Rising Star: Received 50+ votes.' : 'Locked: Get 50 votes to unlock.' ?>">
                    <i class="badge-icon fas fa-star" style="color: <?= $userTotalVotes >= 50 ? 'var(--warning)' : 'var(--medium-gray)' ?>;"></i>
                    <div class="badge-name">Rising Star</div>
                    <div class="badge-description">Popular ideas in the community</div>
                </div>
                
                <div class="badge-item <?= $implementedCount >= 1 ? 'earned' : 'locked' ?>" title="<?= $implementedCount >= 1 ? 'Champion: One idea implemented.' : 'Locked: Get one idea implemented to unlock.' ?>">
                    <i class="badge-icon fas fa-medal" style="color: <?= $implementedCount >= 1 ? 'var(--primary-orange)' : 'var(--medium-gray)' ?>;"></i>
                    <div class="badge-name">Champion</div>
                    <div class="badge-description">Have an idea implemented</div>
                </div>
            </div>
        </div>

        <!-- Contribution History -->
        <div class="contribution-history">
            <h3 style="color: var(--primary-blue); margin-bottom: 2rem;">Your Idea History</h3>
            
            <?php if (!empty($userIdeas)): ?>
                <?php foreach ($userIdeas as $idea): ?>
                <div class="history-item status-<?= $idea['status'] ?>">
                    <p style="color: var(--text-dark); margin-bottom: 0.5rem;">
                        <strong><?= htmlspecialchars($idea['title']) ?></strong>
                        <span class="status-label <?= $idea['status'] ?>">
                            <?= ucfirst(str_replace('_', ' ', $idea['status'])) ?>
                        </span>
                    </p>
                    <p style="font-size: 0.9rem; color: var(--text-light); margin-bottom: 0.5rem;">
                        <?= htmlspecialchars(substr($idea['description'], 0, 100)) ?>...
                    </p>
                    <p style="font-size: 0.8rem; color: var(--text-light);">
                        <?= date('M j, Y', strtotime($idea['created_at'])) ?> • 
                        <?= $idea['total_votes'] ?> votes • 
                        <?= htmlspecialchars($idea['campus']) ?>
                    </p>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="text-align: center; padding: 3rem; color: var(--text-light);">
                    <i class="fas fa-lightbulb" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>
                    <h3>No ideas submitted yet</h3>
                    <p>Ready to share your first innovative idea?</p>
                    <a href="submit-idea.php" class="btn btn-primary" style="margin-top: 1rem;">Submit Your First Idea</a>
                </div>
            <?php endif; ?>
        </div>       
    </div>

    <script src="js/gamification.js"></script>
    <script>
        // Navigation functionality
        document.addEventListener('DOMContentLoaded', () => {
            const profileDropdownBtn = document.getElementById('profileDropdownBtn');
            const profileDropdown = document.getElementById('profileDropdown');

            // Profile dropdown toggle
            if (profileDropdownBtn && profileDropdown) {
                profileDropdownBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    profileDropdown.classList.toggle('active');
                });

                document.addEventListener('click', (e) => {
                    if (!profileDropdownBtn.contains(e.target) && !profileDropdown.contains(e.target)) {
                        profileDropdown.classList.remove('active');
                    }
                });
            }

            // Animate stats on load
            const statItems = document.querySelectorAll('.stat-item');
            statItems.forEach((item, index) => {
                setTimeout(() => {
                    item.style.animation = 'fadeInUp 0.5s ease forwards';
                }, index * 100);
            });

            // Animate badge items
            const badgeItems = document.querySelectorAll('.badge-item');
            badgeItems.forEach((item, index) => {
                setTimeout(() => {
                    item.style.animation = 'fadeInUp 0.5s ease forwards';
                }, 200 + (index * 100));
            });

            // Check for new badge notifications
            <?php if (isset($_SESSION['new_badge'])): ?>
            const badgeData = <?= json_encode($_SESSION['new_badge']) ?>;
            triggerBadgeEarned(badgeData.name, badgeData.description, badgeData.icon);
            <?php unset($_SESSION['new_badge']); ?>
            <?php endif; ?>
        });

        // Add CSS animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(20px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            
            .stat-item, .badge-item {
                opacity: 0;
            }
        `;
        document.head.appendChild(style);

        // Profile update functions
        async function updateProfile(event) {
            event.preventDefault();
            const formData = new FormData(event.target);
            formData.append('action', 'update_profile');
            
            try {
                const response = await fetch('profile_update_handler.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();
                
                if (result.success) {
                    showNotification('Profile updated successfully!', 'success');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showNotification(result.message, 'error');
                }
            } catch (error) {
                showNotification('Failed to update profile', 'error');
            }
        }

        async function changePassword(event) {
            event.preventDefault();
            const formData = new FormData(event.target);
            
            if (formData.get('new_password') !== formData.get('confirm_password')) {
                showNotification('New passwords do not match', 'error');
                return;
            }
            
            formData.append('action', 'change_password');
            
            try {
                const response = await fetch('profile_update_handler.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();
                
                if (result.success) {
                    showNotification('Password changed successfully!', 'success');
                    event.target.reset();
                } else {
                    showNotification(result.message, 'error');
                }
            } catch (error) {
                showNotification('Failed to change password', 'error');
            }
        }

        function showNotification(message, type) {
            // Use existing notification system or create simple alert
            alert(message);
        }
    </script>
</body>
</html>