<?php
require_once 'config.php';

// Check if user is logged in
if (!isLoggedIn()) {
    redirect('auth.html');
}

$currentUser = getUserData($_SESSION['user_id']);

// Get filters
$statusFilter = $_GET['status'] ?? '';
$campusFilter = $_GET['campus'] ?? '';
$searchQuery = $_GET['search'] ?? '';

// Query to get ideas
$sql = "SELECT DISTINCT i.*, u.first_name, u.last_name, u.user_type
        FROM ideas i 
        JOIN users u ON i.user_id = u.user_id
        WHERE i.status = 'approved'";

$params = [];
$types = "";

// Apply filters
if (!empty($statusFilter)) {
    $sql .= " AND i.status = ?";
    $params[] = $statusFilter;
    $types .= "s";
}

if (!empty($campusFilter)) {
    $sql .= " AND i.campus = ?";
    $params[] = $campusFilter;
    $types .= "s";
}

if (!empty($searchQuery)) {
    $sql .= " AND (i.title LIKE ? OR i.description LIKE ?)";
    $searchParam = "%$searchQuery%";
    $params[] = $searchParam;
    $params[] = $searchParam;
    $types .= "ss";
}

$sql .= " ORDER BY i.created_at DESC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

$ideas = [];
while ($row = $result->fetch_assoc()) {
    $ideas[] = $row;
}

// Get filter options
$campuses = [
    'Midrand Campus', 'Pretoria Campus', 'Bedfordview Campus', 'Vanderbijlpark Campus', 
    'Bloemfontein Campus', 'Cape Town – Mowbray Campus', 'Cape Town – Tyger Valley Campus', 
    'Durban (Umhlanga) Campus', 'Mbombela (Nelspruit) Campus', 'East London Campus', 
    'Nelson Mandela Bay (Port Elizabeth) Campus', 'Potchefstroom Campus'
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Ideas - Idea Forge</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="styles.css">

    <style>
        /* Hide mobile menu by default */
        .mobile-menu {
            display: none;
        }

        /* Hide hamburger on desktop */
        .hamburger {
            display: none;
            cursor: pointer;
        }
        
        /* Styles for the hamburger spans (the lines) */
        .hamburger span {
            display: block;
            width: 25px;
            height: 3px;
            background-color: #fff; /* White lines, change as needed */
            border-radius: 3px;
            transition: all 0.3s ease-in-out;
        }

        /* Responsive Breakpoint: Adjust '920px' if needed */
        @media (max-width: 920px) {
            
            /* Hide desktop nav links on mobile */
            nav .nav-links {
                display: none;
            }
            
            /* Show hamburger icon on mobile */
            .hamburger {
                display: flex;
                flex-direction: column;
                gap: 5px;
            }

            /* Show mobile menu *only* when hamburger is clicked */
            .mobile-menu.active {
                display: block;
            }
        }
    </style>
</head>
<body>
    <nav>
        <div class="nav-container">
            <a href="Dashboard.php" class="logo">
                <div class="logo-icon">💡</div> 
                <span>Idea Forge</span>
            </a>
            
            <div class="hamburger" id="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>

            <ul class="nav-links">
                <li><a href="Dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="ideas.php" class="current-page"><i class="fas fa-lightbulb"></i> Browse Ideas</a></li>
                <li><a href="submit-idea.php"><i class="fas fa-plus-circle"></i> Submit Idea</a></li>
                <li class="user-section">
                    <button class="user-profile profile-link" id="profileDropdownBtn">
                        <div class="user-avatar">
                            <?php echo strtoupper(substr($currentUser['first_name'], 0, 1) . substr($currentUser['last_name'], 0, 1)); ?>
                        </div>
                        <span><?php echo htmlspecialchars($currentUser['first_name']); ?></span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="profile-dropdown" id="profileDropdown">
                        <a href="Profile.php" class="dropdown-item">
                            <i class="fas fa-user"></i> View Profile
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

    <div class="mobile-menu" id="mobileMenu">
        <ul class="nav-links">
            <li><a href="Dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="ideas.php"><i class="fas fa-lightbulb"></i> Browse Ideas</a></li>
            <li><a href="submit-idea.php"><i class="fas fa-plus-circle"></i> Submit Idea</a></li>
            <li><a href="teams.php"><i class="fab fa-microsoft"></i> Teams</a></li>
            <li>
                <a href="Profile.php" class="user-profile mobile-profile-link">
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($currentUser['first_name'], 0, 1) . substr($currentUser['last_name'], 0, 1)); ?>
                    </div>
                    <span><?php echo htmlspecialchars($currentUser['first_name']); ?></span>
                </a>
            </li>
            
            <li>
                <a href="Logout.php" class="nav-link logout-link-mobile">
                    Logout <i class="fas fa-sign-out-alt"></i>
                </a>
            </li>
        </ul>
    </div>

    <div class="main-content">
        <h1 class="page-title">All Submitted Ideas</h1>

        <?php if (empty($ideas)): ?>
            <div class="empty-state">
                <div class="empty-icon">💡</div>
                <h3 class="empty-title">No Ideas Found</h3>
                <p>Try adjusting your filters or be the first to submit an idea!</p>
                <a href="submit-idea.php" class="btn btn-primary" style="margin-top: 1rem;">
                    <i class="fas fa-plus-circle"></i> Submit Your Idea
                </a>
            </div>
        <?php else: ?>
            <div class="ideas-grid" id="ideasGrid">
                <div class="idea-card">
                    <div class="idea-card-header">
                        <h3 class="idea-title">AI-Powered Project Assistant</h3>
                    </div>
                    <div class="idea-description">
                        <p>A tool to automate project setup and initial documentation generation, saving development time.</p>
                    </div>
                    <div class="idea-meta">
                        <span class="idea-author">Author: Modiegi</span> 
                        <span class="idea-status status-approved">Approved</span>
                    </div>
                    <div class="idea-actions">
                        <button class="btn btn-secondary collaborate-btn" onclick="window.location.href='collaboration.php?idea_id=1'">
                            Collaboration Hub
                        </button>
                        <div class="vote-controls" data-idea-id="1">
                            <button class="vote-btn upvote-btn" title="Upvote Idea" onclick="handleVote(1, 'up', event)">
                                <i class="fas fa-thumbs-up"></i>
                            </button>
                            <span class="vote-count" id="vote-count-1">154</span>
                            <button class="vote-btn downvote-btn" title="Downvote Idea" onclick="handleVote(1, 'down', event)">
                                <i class="fas fa-thumbs-down"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="idea-card">
                    <div class="idea-card-header">
                        <h3 class="idea-title">Internal Knowledge Base Upgrade</h3>
                    </div>
                    <div class="idea-description">
                        <p>Migrate our current fragmented documentation to a unified, searchable, and collaborative platform.</p>
                    </div>
                    <div class="idea-meta">
                        <span class="idea-author">Author: Tshepang</span> 
                        <span class="idea-status status-under_review">In Review</span>
                    </div>
                    <div class="idea-actions">
                        <button class="btn btn-secondary collaborate-btn" onclick="window.location.href='collaboration.php?idea_id=2'">
                            Collaboration Hub
                        </button>
                        <div class="vote-controls" data-idea-id="2">
                            <button class="vote-btn upvote-btn" title="Upvote Idea" onclick="handleVote(2, 'up', event)">
                                <i class="fas fa-thumbs-up"></i>
                            </button>
                            <span class="vote-count" id="vote-count-2">88</span>
                            <button class="vote-btn downvote-btn" title="Downvote Idea" onclick="handleVote(2, 'down', event)">
                                <i class="fas fa-thumbs-down"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <?php foreach ($ideas as $idea): ?>
                <div class="idea-card">
                    <div class="idea-card-header">
                        <h3 class="idea-title"><?php echo htmlspecialchars($idea['title']); ?></h3>
                    </div>
                    <div class="idea-description">
                        <p>
                            <?php 
                            $description = htmlspecialchars($idea['description']);
                            echo strlen($description) > 150 ? substr($description, 0, 150) . '...' : $description;
                            ?>
                        </p>
                    </div>
                    <div class="idea-meta">
                        <span class="idea-author">
                            Author: 
                            <?php 
                            if ($idea['is_anonymous']) {
                                echo 'Anonymous';
                            } else {
                                echo htmlspecialchars($idea['first_name'] . ' ' . $idea['last_name']);
                            }
                            ?>
                        </span> 
                        <span class="idea-status status-<?php echo $idea['status']; ?>">
                            <?php echo ucfirst(str_replace('_', ' ', $idea['status'])); ?>
                        </span>
                    </div>
                    <div class="idea-actions">
                        <button class="btn btn-secondary collaborate-btn" onclick="window.location.href='collaboration.php?idea_id=<?php echo $idea['idea_id']; ?>'">
                            Collaboration Hub
                        </button>
                        <div class="vote-controls" data-idea-id="<?php echo $idea['idea_id']; ?>">
                            <button class="vote-btn upvote-btn" title="Upvote Idea" onclick="handleVote(<?php echo $idea['idea_id']; ?>, 'up', event)">
                                <i class="fas fa-thumbs-up"></i>
                            </button>
                            <span class="vote-count" id="vote-count-<?php echo $idea['idea_id']; ?>">
                                <?php echo $idea['total_votes']; ?>
                            </span>
                            <button class="vote-btn downvote-btn" title="Downvote Idea" onclick="handleVote(<?php echo $idea['idea_id']; ?>, 'down', event)">
                                <i class="fas fa-thumbs-down"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <script>
        // Navigation functionality
        document.addEventListener('DOMContentLoaded', () => {
            const hamburger = document.getElementById('hamburger');
            const mobileMenu = document.getElementById('mobileMenu');
            const profileDropdownBtn = document.getElementById('profileDropdownBtn');
            const profileDropdown = document.getElementById('profileDropdown');

            // Hamburger menu toggle
            if (hamburger && mobileMenu) {
                hamburger.addEventListener('click', () => {
                    hamburger.classList.toggle('active');
                    mobileMenu.classList.toggle('active');
                });
                
                mobileMenu.querySelectorAll('.nav-links a').forEach(link => {
                    link.addEventListener('click', () => {
                        hamburger.classList.remove('active');
                        mobileMenu.classList.remove('active');
                    });
                });
            }

            // Profile dropdown toggle
            if (profileDropdownBtn && profileDropdown) {
                profileDropdownBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    profileDropdown.classList.toggle('active');
                });

                // Close dropdown when clicking outside
                document.addEventListener('click', (e) => {
                    if (!profileDropdownBtn.contains(e.target) && !profileDropdown.contains(e.target)) {
                        profileDropdown.classList.remove('active');
                    }
                });
            }

            // Initialize vote button states
            initializeVoteStates();
        });

        // Voting functionality with AJAX
        function handleVote(ideaId, voteType, event) {
            event.preventDefault();
            event.stopPropagation();
            
            // Send AJAX request to vote endpoint
            fetch('vote-handler.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    idea_id: ideaId,
                    vote_type: voteType
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update vote count
                    const voteCountEl = document.getElementById(`vote-count-${ideaId}`);
                    voteCountEl.textContent = data.new_count;
                    
                    // Update local storage for visual feedback
                    const voteKey = `vote_idea_${ideaId}`;
                    const previousVote = localStorage.getItem(voteKey);
                    
                    if (data.action === 'removed') {
                        localStorage.removeItem(voteKey);
                    } else {
                        localStorage.setItem(voteKey, voteType);
                    }
                    
                    // Update button states
                    updateVoteButtons(ideaId);
                } else {
                    alert(data.message || 'Failed to register vote');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to register vote. Please try again.');
            });
        }

        // Update vote button styling based on user's vote
        function updateVoteButtons(ideaId) {
            const voteKey = `vote_idea_${ideaId}`;
            const userVote = localStorage.getItem(voteKey);
            const voteControls = document.querySelector(`[data-idea-id="${ideaId}"]`);
            
            if (voteControls) {
                const upvoteBtn = voteControls.querySelector('.upvote-btn');
                const downvoteBtn = voteControls.querySelector('.downvote-btn');
                
                // Reset styles
                upvoteBtn.style.color = '';
                upvoteBtn.style.background = '';
                downvoteBtn.style.color = '';
                downvoteBtn.style.background = '';
                
                // Apply active style
                if (userVote === 'up') {
                    upvoteBtn.style.color = 'var(--accent-blue)';
                    upvoteBtn.style.background = 'var(--light-blue)';
                } else if (userVote === 'down') {
                    downvoteBtn.style.color = 'var(--primary-orange)';
                    downvoteBtn.style.background = 'var(--light-orange)';
                }
            }
        }

        // Initialize vote states on page load
        function initializeVoteStates() {
            const allVoteControls = document.querySelectorAll('.vote-controls');
            allVoteControls.forEach(control => {
                const ideaId = control.getAttribute('data-idea-id');
                updateVoteButtons(ideaId);
            });
        }
    </script>
</body>
</html>