<?php
require_once 'config.php';

// Check if user is logged in
if (!isLoggedIn()) {
    redirect('auth.html');
}

$currentUser = getUserData($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Your Idea - IdeaForge</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="css/gamification.css">
    <link rel="stylesheet" href="rocket_animation.css">
    <style>
        .strategic-tags-section {
            margin: 1.5rem 0;
        }
        
        .strategic-tags-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }
        
        .strategic-tag-option {
            display: flex;
            align-items: center;
            padding: 1rem;
            border: 2px solid var(--medium-gray);
            border-radius: var(--radius-lg);
            cursor: pointer;
            transition: var(--transition);
            background: var(--white);
        }
        
        .strategic-tag-option:hover {
            border-color: var(--accent-blue);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }
        
        .strategic-tag-option.selected {
            border-color: var(--primary-orange);
            background: var(--light-orange);
        }
        
        .strategic-tag-option input[type="checkbox"] {
            margin-right: 0.75rem;
            transform: scale(1.2);
        }
        
        .tag-content {
            flex: 1;
        }
        
        .tag-name {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.25rem;
        }
        
        .tag-description {
            font-size: 0.875rem;
            color: var(--text-light);
        }
        
        .tag-icon {
            font-size: 1.5rem;
            margin-left: 0.75rem;
            color: var(--primary-blue);
        }
        
        .notification {
            position: fixed;
            top: 100px;
            right: 20px;
            background: var(--white);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-xl);
            padding: 1rem 1.5rem;
            z-index: 9999;
            border-left: 4px solid var(--success);
            min-width: 300px;
            transform: translateX(100%);
            transition: transform 0.3s ease-out;
        }
        
        .notification.show {
            transform: translateX(0);
        }
        
        .notification.error {
            border-left-color: var(--error);
        }
        
        .notification.warning {
            border-left-color: var(--warning);
        }
        
        .notification-content {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .notification-icon {
            font-size: 1.25rem;
        }
        
        .notification-message {
            flex: 1;
        }
        
        .notification-title {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.25rem;
        }
        
        .notification-text {
            font-size: 0.875rem;
            color: var(--text-light);
        }
        
        .notification-close {
            background: none;
            border: none;
            font-size: 1rem;
            color: var(--dark-gray);
            cursor: pointer;
            padding: 0.25rem;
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
                <li><a href="submit-idea.php" class="current-page"><i class="fas fa-plus-circle"></i> Submit Idea</a></li>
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
    <div class="main-content">
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-lightbulb" style="color: var(--primary-orange);"></i> 
                Submit Your Innovative Idea
            </h1>
            <p class="page-subtitle">
                Transform your vision into reality. Share your idea with the Eduvos community and watch it grow through collaboration and feedback.
            </p>
        </div>

        <div class="card">
            <form id="ideaForm" method="POST" onsubmit="handleIdeaSubmission(event)">
                <div class="card-body">
                    <div class="form-group">
                        <label for="title" class="form-label">
                            <i class="fas fa-lightbulb"></i> Idea Title *
                        </label>
                        <input type="text" 
                               id="title" 
                               name="title" 
                               class="form-input" 
                               placeholder="Give your idea a compelling title..."
                               required 
                               maxlength="200">
                        <small class="form-help">Make it memorable and descriptive (max 200 characters)</small>
                    </div>

                    <div class="form-group">
                        <label for="description" class="form-label">
                            <i class="fas fa-edit"></i> Detailed Description *
                        </label>
                        <textarea id="description" 
                                  name="description" 
                                  class="form-input form-textarea" 
                                  placeholder="Describe your idea in detail. What problem does it solve? How would it work?"
                                  required 
                                  rows="6"></textarea>
                        <small class="form-help">Provide comprehensive details about your innovative concept</small>
                    </div>

                    <div class="form-group">
                        <label for="expectedImpact" class="form-label">
                            <i class="fas fa-chart-line"></i> Expected Impact *
                        </label>
                        <textarea id="expectedImpact" 
                                  name="expectedImpact" 
                                  class="form-input form-textarea" 
                                  placeholder="What positive changes would this idea bring? Who would benefit and how?"
                                  required 
                                  rows="4"></textarea>
                        <small class="form-help">Describe the potential benefits and outcomes</small>
                    </div>

                    <div class="form-group">
                        <label for="implementationApproach" class="form-label">
                            <i class="fas fa-cogs"></i> Implementation Approach
                        </label>
                        <textarea id="implementationApproach" 
                                  name="implementationApproach" 
                                  class="form-input form-textarea" 
                                  placeholder="How could this idea be implemented? What resources would be needed?"
                                  rows="4"></textarea>
                        <small class="form-help">Optional: Share your thoughts on how to make this idea reality</small>
                    </div>

                    <!-- Strategic Alignment Tags -->
                    <div class="strategic-tags-section">
                        <label class="form-label">
                            <i class="fas fa-tags"></i> Strategic Alignment
                        </label>
                        <p class="form-help">Select which Eduvos strategic priorities your idea supports:</p>
                        
                        <div class="strategic-tags-grid">
                            <div class="strategic-tag-option" onclick="toggleTag(this, 'digital-transformation')">
                                <input type="checkbox" name="strategic_tags[]" value="digital-transformation" id="tag-digital">
                                <div class="tag-content">
                                    <div class="tag-name">Digital Transformation</div>
                                    <div class="tag-description">Technology integration and digital capabilities</div>
                                </div>
                                <i class="fas fa-laptop tag-icon"></i>
                            </div>
                            
                            <div class="strategic-tag-option" onclick="toggleTag(this, 'sustainability')">
                                <input type="checkbox" name="strategic_tags[]" value="sustainability" id="tag-sustainability">
                                <div class="tag-content">
                                    <div class="tag-name">Sustainability</div>
                                    <div class="tag-description">Environmental and social sustainability initiatives</div>
                                </div>
                                <i class="fas fa-leaf tag-icon"></i>
                            </div>
                            
                            <div class="strategic-tag-option" onclick="toggleTag(this, 'student-experience')">
                                <input type="checkbox" name="strategic_tags[]" value="student-experience" id="tag-student">
                                <div class="tag-content">
                                    <div class="tag-name">Student Experience</div>
                                    <div class="tag-description">Enhancing learning, engagement, and campus life</div>
                                </div>
                                <i class="fas fa-graduation-cap tag-icon"></i>
                            </div>
                            
                            <div class="strategic-tag-option" onclick="toggleTag(this, 'collaboration')">
                                <input type="checkbox" name="strategic_tags[]" value="collaboration" id="tag-collaboration">
                                <div class="tag-content">
                                    <div class="tag-name">Collaboration</div>
                                    <div class="tag-description">Cross-team and cross-campus initiatives</div>
                                </div>
                                <i class="fas fa-users tag-icon"></i>
                            </div>
                            
                            <div class="strategic-tag-option" onclick="toggleTag(this, 'infrastructure')">
                                <input type="checkbox" name="strategic_tags[]" value="infrastructure" id="tag-infrastructure">
                                <div class="tag-content">
                                    <div class="tag-name">Infrastructure</div>
                                    <div class="tag-description">Campus facilities and operational improvements</div>
                                </div>
                                <i class="fas fa-building tag-icon"></i>
                            </div>
                            
                            <div class="strategic-tag-option" onclick="toggleTag(this, 'innovation-research')">
                                <input type="checkbox" name="strategic_tags[]" value="innovation-research" id="tag-research">
                                <div class="tag-content">
                                    <div class="tag-name">Innovation & Research</div>
                                    <div class="tag-description">Research initiatives and innovative approaches</div>
                                </div>
                                <i class="fas fa-flask tag-icon"></i>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="campus" class="form-label">
                            <i class="fas fa-map-marker-alt"></i> Campus *
                        </label>
                        <select id="campus" name="campus" class="form-select" required>
                            <option value="<?php echo htmlspecialchars($currentUser['campus']); ?>" selected>
                                <?php echo htmlspecialchars($currentUser['campus']); ?> (Your Campus)
                            </option>
                            <option value="Cross-Campus Initiative">Cross-Campus Initiative</option>
                            <option value="Midrand Campus">Midrand Campus</option>
                            <option value="Pretoria Campus">Pretoria Campus</option>
                            <option value="Bedfordview Campus">Bedfordview Campus</option>
                            <option value="Vanderbijlpark Campus">Vanderbijlpark Campus</option>
                            <option value="Bloemfontein Campus">Bloemfontein Campus</option>
                            <option value="Cape Town – Mowbray Campus">Cape Town – Mowbray Campus</option>
                            <option value="Cape Town – Tyger Valley Campus">Cape Town – Tyger Valley Campus</option>
                            <option value="Durban (Umhlanga) Campus">Durban (Umhlanga) Campus</option>
                            <option value="Mbombela (Nelspruit) Campus">Mbombela (Nelspruit) Campus</option>
                            <option value="East London Campus">East London Campus</option>
                            <option value="Nelson Mandela Bay (Port Elizabeth) Campus">Nelson Mandela Bay (Port Elizabeth) Campus</option>
                            <option value="Potchefstroom Campus">Potchefstroom Campus</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="checkbox-container">
                            <input type="checkbox" id="isAnonymous" name="isAnonymous" value="1">
                            <span class="checkmark"></span>
                            <span class="checkbox-label">
                                <i class="fas fa-user-secret"></i> Submit anonymously
                            </span>
                        </label>
                        <small class="form-help">Your identity will be hidden from other users if checked</small>
                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary btn-submit">
                        <i class="fas fa-rocket"></i>
                        <span class="btn-text">Launch Your Idea</span>
                        <span class="btn-loading" style="display: none;">
                            <i class="fas fa-spinner fa-spin"></i> Submitting...
                        </span>
                    </button>
                    
                    <a href="dashboard.php" class="btn btn-outline">
                        <i class="fas fa-arrow-left"></i> Back to Dashboard
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Notification Container -->
    <div id="notificationContainer"></div>

    <script src="js/gamification.js"></script>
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

        // Strategic tag selection
        function toggleTag(element, tagSlug) {
            const checkbox = element.querySelector('input[type="checkbox"]');
            checkbox.checked = !checkbox.checked;
            element.classList.toggle('selected', checkbox.checked);
        }

        // Enhanced notification system
        function showNotification(title, message, type = 'success', duration = 5000) {
            const container = document.getElementById('notificationContainer');
            
            const notification = document.createElement('div');
            notification.className = `notification ${type}`;
            
            const iconMap = {
                success: 'fas fa-check-circle',
                error: 'fas fa-exclamation-circle',
                warning: 'fas fa-exclamation-triangle',
                info: 'fas fa-info-circle'
            };
            
            notification.innerHTML = `
                <div class="notification-content">
                    <i class="notification-icon ${iconMap[type]}"></i>
                    <div class="notification-message">
                        <div class="notification-title">${title}</div>
                        <div class="notification-text">${message}</div>
                    </div>
                    <button class="notification-close" onclick="closeNotification(this)">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `;
            
            container.appendChild(notification);
            
            // Trigger animation
            setTimeout(() => notification.classList.add('show'), 100);
            
            // Auto-remove
            setTimeout(() => {
                closeNotification(notification.querySelector('.notification-close'));
            }, duration);
        }

        function closeNotification(button) {
            const notification = button.closest('.notification');
            notification.classList.remove('show');
            setTimeout(() => notification.remove(), 300);
        }

        // Handle form submission
        async function handleIdeaSubmission(event) {
            event.preventDefault();
            
            const form = event.target;
            const submitBtn = form.querySelector('.btn-submit');
            const btnText = submitBtn.querySelector('.btn-text');
            const btnLoading = submitBtn.querySelector('.btn-loading');
            
            // Show loading state
            submitBtn.disabled = true;
            btnText.style.display = 'none';
            btnLoading.style.display = 'inline-flex';
            
            try {
                const formData = new FormData(form);
                
                const response = await fetch('submit-idea.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    // 🚀 Launch rocket animation
                    launchRocketAnimation();
                    
                    // Show success notification
                    showNotification(
                        'Idea Submitted Successfully!', 
                        `"${formData.get('title')}" has been added to IdeaForge and is pending review.`,
                        'success'
                    );
                    
                    // Trigger gamification celebration
                    if (window.gamification) {
                        window.gamification.celebrateIdeaSubmission(formData.get('title'));
                    }
                    
                    // Reset form
                    form.reset();
                    document.querySelectorAll('.strategic-tag-option.selected').forEach(tag => {
                        tag.classList.remove('selected');
                    });
                    
                    // Redirect after celebration
                    setTimeout(() => {
                        window.location.href = 'ideas.php';
                    }, 3000);
                    
                } else {
                    showNotification(
                        'Submission Failed', 
                        result.message || 'Please check your input and try again.',
                        'error'
                    );
                }
                
            } catch (error) {
                console.error('Error submitting idea:', error);
                showNotification(
                    'Network Error', 
                    'Unable to submit your idea. Please check your connection and try again.',
                    'error'
                );
            } finally {
                // Reset button state
                submitBtn.disabled = false;
                btnText.style.display = 'inline';
                btnLoading.style.display = 'none';
            }
        }

        // Character counter for title
        document.getElementById('title').addEventListener('input', function() {
            const maxLength = 200;
            const currentLength = this.value.length;
            
            if (currentLength > maxLength - 20) {
                const counter = document.createElement('small');
                counter.style.color = currentLength >= maxLength ? 'var(--error)' : 'var(--warning)';
                counter.textContent = `${currentLength}/${maxLength} characters`;
                
                const existing = this.parentNode.querySelector('.char-counter');
                if (existing) existing.remove();
                
                counter.className = 'char-counter';
                this.parentNode.appendChild(counter);
            }
        });
    </script>
    <script src="rocket_animation.js"></script>
</body>
</html>

<?php
// Handle AJAX form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST)) {
    header('Content-Type: application/json');
    
    try {
        // Validate input
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $expectedImpact = trim($_POST['expectedImpact'] ?? '');
        $implementationApproach = trim($_POST['implementationApproach'] ?? '');
        $campus = $_POST['campus'] ?? '';
        $isAnonymous = isset($_POST['isAnonymous']) ? 1 : 0;
        $strategicTags = $_POST['strategic_tags'] ?? [];
        $userId = $_SESSION['user_id'];
        
        // Validation
        if (empty($title) || empty($description) || empty($expectedImpact) || empty($campus)) {
            echo json_encode(['success' => false, 'message' => 'Please fill in all required fields']);
            exit;
        }
        
        if (strlen($title) > 200) {
            echo json_encode(['success' => false, 'message' => 'Title must be 200 characters or less']);
            exit;
        }
        
        // Insert idea
        $sql = "INSERT INTO ideas (user_id, title, description, expected_impact, implementation_approach, campus, is_anonymous, status, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', NOW())";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("isssssi", $userId, $title, $description, $expectedImpact, $implementationApproach, $campus, $isAnonymous);
        
        if ($stmt->execute()) {
            $ideaId = $conn->insert_id;
            
            // Save strategic tags
            if (!empty($strategicTags)) {
                $tagSql = "INSERT INTO idea_tags (idea_id, tag_slug) VALUES (?, ?)";
                $tagStmt = $conn->prepare($tagSql);
                foreach($strategicTags as $tagSlug) {
                    $tagStmt->bind_param("is", $ideaId, $tagSlug);
                    $tagStmt->execute();
                }
            }
            
            // Award points for idea submission
            $logSql = "INSERT INTO activity_log (user_id, action_type, points_earned, related_idea_id, description) 
                       VALUES (?, 'idea_submitted', 10, ?, ?)";
            $logStmt = $conn->prepare($logSql);
            $logDescription = 'Submitted idea: ' . $title;
            $logStmt->bind_param("iis", $userId, $ideaId, $logDescription);
            $logStmt->execute();
            
            // Update user points
            $updateSql = "UPDATE users SET total_points = total_points + 10 WHERE user_id = ?";
            $updateStmt = $conn->prepare($updateSql);
            $updateStmt->bind_param("i", $userId);
            $updateStmt->execute();
            
            // Create notification
            createNotification(
                $userId,
                'idea_submitted',
                'Idea Submitted Successfully!',
                'Your idea "' . $title . '" has been submitted and is pending review.',
                $ideaId
            );
            
            // Check for badge eligibility
            $ideaCount = getUserIdeaCount($userId);
            if ($ideaCount == 1) {
                // Award "First Steps" badge
                $badgeSql = "SELECT badge_id FROM badges WHERE badge_name = 'First Steps'";
                $badgeResult = $conn->query($badgeSql);
                if ($badgeResult && $badgeResult->num_rows > 0) {
                    $badge = $badgeResult->fetch_assoc();
                    $awardSql = "INSERT IGNORE INTO user_badges (user_id, badge_id) VALUES (?, ?)";
                    $awardStmt = $conn->prepare($awardSql);
                    $awardStmt->bind_param("ii", $userId, $badge['badge_id']);
                    $awardStmt->execute();
                    
                    createNotification(
                        $userId,
                        'badge_earned',
                        'New Badge Earned!',
                        'Congratulations! You earned the "First Steps" badge.',
                        null
                    );
                }
            }

            // 🔥 SEND TEAMS NOTIFICATION - BEFORE SENDING RESPONSE
            try {
                $notificationData = [
                    'title' => $title, 
                    'campus' => $campus
                ];
                sendIdeaForgeTeamsNotification($userId, 'idea_submitted', $notificationData);
            } catch (Exception $e) {
                // Log error but don't fail the submission
                error_log("Teams notification failed: " . $e->getMessage());
            }
            
            echo json_encode([
                'success' => true, 
                'message' => 'Idea submitted successfully!',
                'ideaId' => $ideaId
            ]);
            
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to submit idea']);
        }
        
    } catch (Exception $e) {
        error_log("Idea submission error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'An error occurred while submitting your idea']);
    }
    
    exit;
}
?>
