<?php
require_once 'config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$action = $_POST['action'] ?? '';

switch ($action) {
    case 'login':
        handleLogin();
        break;
    case 'register':
        handleRegister();
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}

function handleLogin() {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'Please fill in all fields']);
        return;
    }
    
    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Please enter a valid email address']);
        return;
    }
    
    // Check for admin login
    if ($email === 'admin2@vossie.net' && $password === 'password123') {
        // Set admin session variables
        $_SESSION['user_id'] = 0; // Special ID for admin
        $_SESSION['first_name'] = 'Admin';
        $_SESSION['last_name'] = 'User';
        $_SESSION['email'] = $email;
        $_SESSION['user_type'] = 'admin';
        $_SESSION['campus'] = 'All Campuses';
        $_SESSION['logged_in'] = true;
        $_SESSION['is_admin'] = true;
        
        echo json_encode([
            'success' => true,
            'message' => 'Admin login successful!',
            'user' => [
                'name' => 'Admin User',
                'email' => $email,
                'type' => 'admin',
                'campus' => 'All Campuses'
            ],
            'is_admin' => true
        ]);
        return;
    }
    
    $user = loginUser($email, $password);
    
    if ($user) {
        // Set session variables
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['first_name'] = $user['first_name'];
        $_SESSION['last_name'] = $user['last_name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['user_type'] = $user['user_type'];
        $_SESSION['campus'] = $user['campus'];
        $_SESSION['logged_in'] = true;
        $_SESSION['is_admin'] = false;
        
        // Create login notification
        createNotification(
            $user['user_id'],
            'login',
            'Welcome back!',
            'You have successfully logged into IdeaForge.'
        );
        
        echo json_encode([
            'success' => true,
            'message' => 'Login successful!',
            'user' => [
                'name' => $user['first_name'] . ' ' . $user['last_name'],
                'email' => $user['email'],
                'type' => $user['user_type'],
                'campus' => $user['campus']
            ]
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid email or password']);
    }
}

function handleRegister() {
    $firstName = sanitize($_POST['firstName'] ?? '');
    $lastName = sanitize($_POST['lastName'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $userType = sanitize($_POST['userType'] ?? '');
    $campus = sanitize($_POST['campus'] ?? '');
    
    // Validation
    if (empty($firstName) || empty($lastName) || empty($email) || empty($password) || empty($userType) || empty($campus)) {
        echo json_encode(['success' => false, 'message' => 'Please fill in all fields']);
        return;
    }
    
    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Please enter a valid email address']);
        return;
    }
    
    // Validate email domain (should be eduvos.com)
    if (!str_ends_with($email, '@eduvos.com')) {
        echo json_encode(['success' => false, 'message' => 'Please use your Eduvos email address (@eduvos.com)']);
        return;
    }
    
    // Validate password length
    if (strlen($password) < 6) {
        echo json_encode(['success' => false, 'message' => 'Password must be at least 6 characters long']);
        return;
    }
    
    // Validate user type
    $validUserTypes = ['student', 'lecturer', 'staff'];
    if (!in_array($userType, $validUserTypes)) {
        echo json_encode(['success' => false, 'message' => 'Please select a valid role']);
        return;
    }
    
    // Validate campus
    $validCampuses = [
        'Midrand Campus', 
        'Pretoria Campus', 
        'Bedfordview Campus', 
        'Vanderbijlpark Campus', 
        'Bloemfontein Campus', 
        'Cape Town – Mowbray Campus', 
        'Cape Town – Tyger Valley Campus', 
        'Durban (Umhlanga) Campus', 
        'Mbombela (Nelspruit) Campus', 
        'East London Campus', 
        'Nelson Mandela Bay (Port Elizabeth) Campus', 
        'Potchefstroom Campus'
    ];
    if (!in_array($campus, $validCampuses)) {
        echo json_encode(['success' => false, 'message' => 'Please select a valid campus']);
        return;
    }
    
    // Validate name format (letters, spaces, hyphens, apostrophes only)
    if (!preg_match("/^[a-zA-Z\s\-']+$/", $firstName) || !preg_match("/^[a-zA-Z\s\-']+$/", $lastName)) {
        echo json_encode(['success' => false, 'message' => 'Names can only contain letters, spaces, hyphens, and apostrophes']);
        return;
    }
    
    $userId = registerUser($firstName, $lastName, $email, $password, $userType, $campus);
    
    if ($userId) {
        // Set session variables for the new user
        $_SESSION['user_id'] = $userId;
        $_SESSION['first_name'] = $firstName;
        $_SESSION['last_name'] = $lastName;
        $_SESSION['email'] = $email;
        $_SESSION['user_type'] = $userType;
        $_SESSION['campus'] = $campus;
        $_SESSION['logged_in'] = true;
        $_SESSION['is_admin'] = false;
        
        // Create welcome notification
        createNotification(
            $userId,
            'welcome',
            'Welcome to IdeaForge!',
            'Thank you for joining our innovation community. Start by submitting your first idea!'
        );
        
        // Award first badge if exists
        awardWelcomeBadge($userId);
        
        echo json_encode([
            'success' => true,
            'message' => 'Account created successfully!',
            'user' => [
                'name' => $firstName . ' ' . $lastName,
                'email' => $email,
                'type' => $userType,
                'campus' => $campus
            ]
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Email address is already registered']);
    }
}

function awardWelcomeBadge($userId) {
    global $conn;
    
    try {
        // Check if "Newcomer" badge exists
        $sql = "SELECT badge_id FROM badges WHERE badge_name = 'Newcomer' OR badge_name = 'Welcome' LIMIT 1";
        $result = $conn->query($sql);
        
        if ($result && $result->num_rows > 0) {
            $badge = $result->fetch_assoc();
            
            // Award the badge to the user
            $sql = "INSERT IGNORE INTO user_badges (user_id, badge_id) VALUES (?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ii", $userId, $badge['badge_id']);
            $stmt->execute();
        }
    } catch (Exception $e) {
        // Silently fail - badge system is not critical for registration
        error_log("Badge award failed: " . $e->getMessage());
    }
}
?>