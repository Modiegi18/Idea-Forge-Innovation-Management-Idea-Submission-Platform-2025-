<?php
require_once 'config.php';

// Check if user is logged in
if (!isLoggedIn()) {
    redirect('auth.html');
}

$currentUser = getUserData($_SESSION['user_id']);

// Check if teams_integration table exists - if not, we'll show setup instructions
$tableExists = false;
try {
    $checkTable = $conn->query("SHOW TABLES LIKE 'teams_integration'");
    $tableExists = $checkTable->num_rows > 0;
} catch (Exception $e) {
    $tableExists = false;
}

$teamsIntegration = null;
if ($tableExists) {
    $sql = "SELECT * FROM teams_integration WHERE user_id = ? AND is_active = 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $teamsIntegration = $result->fetch_assoc();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Microsoft Teams Integration - IdeaForge</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
    <style>
        .teams-hero {
            background: linear-gradient(135deg, #464775 0%, #5b2c87 50%, #744da9 100%);
            color: var(--white);
            padding: 3rem 2rem;
            border-radius: var(--radius-xl);
            text-align: center;
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
        }
        
        .teams-hero::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.1'%3E%3Ccircle cx='7' cy='7' r='1'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E") repeat;
            animation: float 20s linear infinite;
        }
        
        .teams-hero-content {
            position: relative;
            z-index: 2;
        }
        
        .teams-logo {
            font-size: 4rem;
            margin-bottom: 1rem;
            animation: pulse 2s ease-in-out infinite;
        }
        
        .teams-title {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            font-weight: 700;
        }
        
        .teams-subtitle {
            font-size: 1.25rem;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .setup-required {
            background: linear-gradient(135deg, #ff6b35, #ff8f65);
            color: white;
            padding: 2rem;
            border-radius: var(--radius-xl);
            text-align: center;
            margin: 2rem 0;
            box-shadow: var(--shadow-xl);
        }
        
        .setup-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        .setup-title {
            font-size: 1.8rem;
            margin-bottom: 1rem;
            font-weight: 700;
        }
        
        .setup-message {
            font-size: 1.1rem;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }
        
        .integration-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }
        
        .integration-card {
            background: var(--white);
            border-radius: var(--radius-xl);
            padding: 2rem;
            box-shadow: var(--shadow-md);
            border: 1px solid var(--medium-gray);
            transition: var(--transition);
        }
        
        .integration-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-xl);
        }
        
        .card-icon {
            width: 60px;
            height: 60px;
            background: var(--gradient-blue);
            border-radius: var(--radius-lg);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--white);
            margin-bottom: 1.5rem;
        }
        
        .card-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 1rem;
        }
        
        .card-description {
            color: var(--text-light);
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }
        
        .feature-list {
            list-style: none;
            margin-bottom: 2rem;
        }
        
        .feature-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 0.75rem;
            color: var(--text-dark);
        }
        
        .feature-icon {
            width: 20px;
            height: 20px;
            background: var(--success);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            color: var(--white);
        }
        
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: var(--radius-full);
            font-weight: 600;
            font-size: 0.875rem;
            margin-bottom: 1rem;
        }

        .status-connected {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success);
        }
        
        .status-pending {
            background: rgba(255, 152, 0, 0.1);
            color: #ff9800;
        }
        
        .status-disconnected {
            background: rgba(239, 68, 68, 0.1);
            color: var(--error);
        }
        
        .setup-steps {
            background: var(--white);
            border-radius: var(--radius-xl);
            padding: 2rem;
            box-shadow: var(--shadow-md);
            border: 1px solid var(--medium-gray);
        }
        
        .step {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid var(--medium-gray);
        }
        
        .step:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }
        
        .step-number {
            width: 40px;
            height: 40px;
            background: var(--gradient-orange);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: var(--white);
            flex-shrink: 0;
        }
        
        .step-content {
            flex: 1;
        }
        
        .step-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }
        
        .step-description {
            color: var(--text-light);
            line-height: 1.6;
        }
        
        .code-block {
            background: var(--text-dark);
            color: var(--white);
            padding: 1rem;
            border-radius: var(--radius-md);
            font-family: 'Courier New', monospace;
            font-size: 0.875rem;
            margin: 0.5rem 0;
            overflow-x: auto;
        }
        
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        /* --- Modal Styles --- */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.5);
            animation: fadeIn 0.3s ease;
        }
        
        .modal-content {
            background-color: var(--white);
            margin: 10% auto;
            padding: 2rem;
            border-radius: var(--radius-xl);
            width: 90%;
            max-width: 500px;
            box-shadow: var(--shadow-xl);
            animation: slideIn 0.3s ease-out;
        }
        
        .modal-close {
            color: var(--text-light);
            float: right;
            font-size: 2rem;
            font-weight: bold;
            cursor: pointer;
        }
        
        .modal-close:hover {
            color: var(--text-dark);
        }

        .modal h3 {
            font-size: 1.75rem;
            margin-bottom: 1rem;
            color: var(--text-dark);
        }
        
        .modal p {
            color: var(--text-light);
            margin-bottom: 1.5rem;
        }
        
        .form-group {
            margin-bottom: 1rem;
        }
        
        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--text-dark);
        }
        
        .form-group input[type="text"] {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid var(--medium-gray);
            border-radius: var(--radius-md);
            font-size: 1rem;
            box-sizing: border-box;
        }
        
        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
            margin-top: 2rem;
        }
        
        .modal-message {
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 0 !important;
            display: none;
        }
        
        .modal-message.error {
            color: var(--error);
            display: block;
        }
        
        .modal-message.success {
            color: var(--success);
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes slideIn {
            from { transform: translateY(-30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        /* --- End Modal Styles --- */
    </style>
</head>
<body>
    <nav>
        <div class="nav-container">
            <a href="dashboard.php" class="logo">
                <div class="logo-icon">🔥</div>
                <span>IdeaForge</span>
            </a>
            
            <ul class="nav-links">
                <li><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="ideas.php"><i class="fas fa-lightbulb"></i> Ideas</a></li>
                <li><a href="submit-idea.php"><i class="fas fa-plus-circle"></i> Submit Idea</a></li>
                <li><a href="teams.php" class="current-page"><i class="fab fa-microsoft"></i> Teams</a></li>
                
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

    <div class="main-content">
        <div class="teams-hero">
            <div class="teams-hero-content">
                <div class="teams-logo">
                    <i class="fab fa-microsoft"></i>
                </div>
                <h1 class="teams-title">Microsoft Teams Integration</h1>
                <p class="teams-subtitle">
                    Connect your IdeaForge experience with Microsoft Teams to receive real-time notifications and collaborate seamlessly with your team.
                </p>
            </div>
        </div>

        <?php if (!$tableExists): ?>
            <div class="setup-required">
                <div class="setup-icon">⚙️</div>
                <h2 class="setup-title">Database Update Required</h2>
                <p class="setup-message">
                    To enable Microsoft Teams integration, you need to run the database update script first. 
                    This will create the necessary tables and enable all enhanced features including strategic tags, 
                    advanced notifications, and Teams connectivity.
                </p>
                <div style="background: rgba(255,255,255,0.2); padding: 1rem; border-radius: 8px; margin-top: 1rem;">
                    <strong>Next Steps:</strong><br>
                    1. Download and run the database fix script<br>
                    2. Refresh this page to access Teams integration<br>
                    3. Connect your Teams webhook for notifications
                </div>
            </div>
        <?php endif; ?>

        <div class="integration-cards">
            <div class="integration-card">
                <div class="card-icon">
                    <i class="fas fa-bell"></i>
                </div>
                <h3 class="card-title">Real-time Notifications</h3>
                <?php if ($tableExists && $teamsIntegration): ?>
                    <div class="status-badge status-connected">
                        <i class="fas fa-check-circle"></i>
                        Connected
                    </div>
                <?php else: ?>
                    <div class="status-badge status-<?php echo $tableExists ? 'disconnected' : 'pending'; ?>">
                        <i class="fas fa-<?php echo $tableExists ? 'times-circle' : 'clock'; ?>"></i>
                        <?php echo $tableExists ? 'Not Connected' : 'Setup Required'; ?>
                    </div>
                <?php endif; ?>
                <p class="card-description">
                    Get instant notifications in your Teams channels when ideas are submitted, voted on, or approved.
                </p>
                <ul class="feature-list">
                    <li class="feature-item">
                        <div class="feature-icon">✓</div>
                        Idea submission alerts
                    </li>
                    <li class="feature-item">
                        <div class="feature-icon">✓</div>
                        Vote milestone notifications
                    </li>
                    <li class="feature-item">
                        <div class="feature-icon">✓</div>
                        Status change updates
                    </li>
                    <li class="feature-item">
                        <div class="feature-icon">✓</div>
                        Collaboration invitations
                    </li>
                </ul>
                
                <?php if ($tableExists): ?>
                    <?php if ($teamsIntegration): ?>
                        <button class="btn btn-outline" onclick="handleDisconnectTeams()">
                            <i class="fas fa-unlink"></i> Disconnect Teams
                        </button>
                         <button class="btn btn-secondary" onclick="handleTestConnection()" style="margin-left: 10px;">
                            <i class="fas fa-paper-plane"></i> Test
                        </button>
                    <?php else: ?>
                        <button class="btn btn-primary" onclick="showModal('connectModal')">
                            <i class="fab fa-microsoft"></i> Connect Teams
                        </button>
                    <?php endif; ?>
                <?php else: ?>
                    <button class="btn btn-outline" disabled>
                        <i class="fas fa-wrench"></i> Setup Required
                    </button>
                <?php endif; ?>
            </div>
            
            <div class="integration-card">
                <div class="card-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h3 class="card-title">Team Collaboration</h3>
                <div class="status-badge status-pending">
                    <i class="fas fa-clock"></i>
                    Coming Soon
                </div>
                <p class="card-description">
                    Share ideas directly in Teams channels and invite team members to collaborate on innovation projects.
                </p>
                <ul class="feature-list">
                    <li class="feature-item">
                        <div class="feature-icon">✓</div>
                        Share ideas in channels
                    </li>
                    <li class="feature-item">
                        <div class="feature-icon">✓</div>
                        Invite team collaboration
                    </li>
                    <li class="feature-item">
                        <div class="feature-icon">✓</div>
                        Cross-campus projects
                    </li>
                    <li class="feature-item">
                        <div class="feature-icon">✓</div>
                        Progress tracking
                    </li>
                </ul>
                
                <button class="btn btn-secondary" disabled>
                    <i class="fas fa-share"></i> Share Ideas
                </button>
            </div>
        </div>

        <div class="setup-steps">
            <h2><?php echo $tableExists ? 'Setup Microsoft Teams Integration' : 'How to Enable Teams Integration'; ?></h2>
            <p style="color: var(--text-light); margin-bottom: 2rem;">
                <?php if ($tableExists): ?>
                    Follow these steps to connect your IdeaForge account with Microsoft Teams and start receiving notifications.
                <?php else: ?>
                    Complete these steps to unlock the full Teams integration experience.
                <?php endif; ?>
            </p>
            
            <?php if (!$tableExists): ?>
                <div class="step">
                    <div class="step-number">1</div>
                    <div class="step-content">
                        <h3 class="step-title">Run Database Update</h3>
                        <p class="step-description">
                            First, download and run the database fix script to create the necessary tables for Teams integration and other enhanced features.
                        </p>
                        <div class="code-block">
                            1. Upload fix_database.php to your server<br>
                            2. Visit: http://localhost/ideaforge2/fix_database.php<br>
                            3. Wait for completion message<br>
                            4. Delete the file for security
                        </div>
                    </div>
                </div>
            <?php endif; ?>
            
            <div class="step">
                <div class="step-number"><?php echo $tableExists ? '1' : '2'; ?></div>
                <div class="step-content">
                    <h3 class="step-title">Create Teams Webhook</h3>
                    <p class="step-description">
                        In your Microsoft Teams channel, go to <strong>More options (...)</strong> → <strong>Connectors</strong> → <strong>Configure</strong> next to "Incoming Webhook".
                    </p>
                </div>
            </div>
            
            <div class="step">
                <div class="step-number"><?php echo $tableExists ? '2' : '3'; ?></div>
                <div class="step-content">
                    <h3 class="step-title">Configure Webhook</h3>
                    <p class="step-description">
                        Provide a name (e.g., "IdeaForge Notifications") and optionally upload an image. Click <strong>Create</strong> and copy the webhook URL.
                    </p>
                </div>
            </div>
            
            <div class="step">
                <div class="step-number"><?php echo $tableExists ? '3' : '4'; ?></div>
                <div class="step-content">
                    <h3 class="step-title">Connect to IdeaForge</h3>
                    <p class="step-description">
                        <?php if ($tableExists): ?>
                            Click the "Connect Teams" button above and paste your webhook URL. We'll test the connection and start sending notifications.
                        <?php else: ?>
                            After completing the database setup, refresh this page and use the "Connect Teams" button to link your webhook URL.
                        <?php endif; ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div id="connectModal" class="modal">
        <div class="modal-content">
            <span class="modal-close" onclick="hideModal('connectModal')">&times;</span>
            <h3>Connect to Microsoft Teams</h3>
            <p>Paste your Incoming Webhook URL below to connect IdeaForge.</p>
            <div class="form-group">
                <label for="webhookUrl">Webhook URL</label>
                <input type="text" id="webhookUrl" placeholder="https://your-tenant.webhook.office.com/...">
            </div>
            <p id="modalMessage" class="modal-message"></p>
            <div class="modal-actions">
                <button class="btn btn-outline" onclick="hideModal('connectModal')">Cancel</button>
                <button class="btn btn-primary" onclick="handleConnectTeams()" id="connectButton">
                    <i class="fas fa-check"></i> Connect
                </button>
            </div>
        </div>
    </div>

    <script>
        // --- Teams Integration JS ---
        
        function showModal(modalId) {
            document.getElementById(modalId).style.display = 'block';
        }
        
        function hideModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
            // Clear any messages
            const msgEl = document.getElementById('modalMessage');
            if (msgEl) {
                msgEl.textContent = '';
                msgEl.className = 'modal-message';
            }
            // Clear input
            const inputEl = document.getElementById('webhookUrl');
            if (inputEl) {
                inputEl.value = '';
            }
        }
        
        // Handle Teams Connection
        async function handleConnectTeams() {
            const webhookUrl = document.getElementById('webhookUrl').value.trim();
            const msgEl = document.getElementById('modalMessage');
            const connectBtn = document.getElementById('connectButton');
            
            if (!webhookUrl) {
                msgEl.textContent = 'Please enter a webhook URL.';
                msgEl.className = 'modal-message error';
                return;
            }
            
            if (!webhookUrl.startsWith('https://') || !webhookUrl.includes('webhook.office.com')) {
                msgEl.textContent = 'Please enter a valid Microsoft Teams webhook URL.';
                msgEl.className = 'modal-message error';
                return;
            }
            
            msgEl.textContent = 'Connecting and testing...';
            msgEl.className = 'modal-message';
            connectBtn.disabled = true;
            connectBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Connecting...';
            
            const formData = new FormData();
            formData.append('action', 'connect');
            formData.append('webhook_url', webhookUrl);
            
            try {
                const response = await fetch('teams_handler.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    msgEl.textContent = result.message;
                    msgEl.className = 'modal-message success';
                    // Reload page after 2 seconds to show new status
                    setTimeout(() => {
                        window.location.reload();
                    }, 2000);
                } else {
                    msgEl.textContent = 'Error: ' + result.message;
                    msgEl.className = 'modal-message error';
                    connectBtn.disabled = false;
                    connectBtn.innerHTML = '<i class="fas fa-check"></i> Connect';
                }
                
            } catch (error) {
                console.error('Error:', error);
                msgEl.textContent = 'A network error occurred. Please try again.';
                msgEl.className = 'modal-message error';
                connectBtn.disabled = false;
                connectBtn.innerHTML = '<i class="fas fa-check"></i> Connect';
            }
        }
        
        // Handle Teams Disconnection
        async function handleDisconnectTeams() {
            if (!confirm('Are you sure you want to disconnect from Microsoft Teams? You will stop receiving all notifications.')) {
                return;
            }
            
            const formData = new FormData();
            formData.append('action', 'disconnect');
            
            try {
                const response = await fetch('teams_handler.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    alert(result.message);
                    window.location.reload();
                } else {
                    alert('Error: ' + result.message);
                }
                
            } catch (error) {
                console.error('Error:', error);
                alert('A network error occurred. Please try again.');
            }
        }
        
        // Handle Test Connection
        async function handleTestConnection() {
            const formData = new FormData();
            formData.append('action', 'test');
            
            // Show loading state
            const testBtn = document.querySelector('button[onclick="handleTestConnection()"]');
            const originalText = testBtn.innerHTML;
            testBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
            testBtn.disabled = true;
            
            try {
                const response = await fetch('teams_handler.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    alert(result.message);
                } else {
                    alert('Error: ' + result.message);
                }
                
            } catch (error) {
                console.error('Error:', error);
                alert('A network error occurred. Please try again.');
            } finally {
                // Restore button
                testBtn.innerHTML = originalText;
                testBtn.disabled = false;
            }
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('connectModal');
            if (event.target == modal) {
                hideModal('connectModal');
            }
        }

        // --- Profile Dropdown JS ---
        function toggleProfileDropdown() {
            const dropdown = document.getElementById('profileDropdown');
            dropdown.classList.toggle('active');
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('profileDropdown');
            const userProfile = document.querySelector('.user-profile');
            
            if (dropdown && userProfile && !userProfile.contains(event.target)) {
                dropdown.classList.remove('active');
            }
        });
    </script>
</body>
</html>