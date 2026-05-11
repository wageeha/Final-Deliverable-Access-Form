<?php
session_start();
header('Content-Type: application/json');

// Database connection
$host = 'localhost';
$db = 'accessform';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die(json_encode(['success' => false, 'message' => 'Database connection failed']));
}

$action = isset($_POST['action']) ? $_POST['action'] : '';

// ========== SIGNUP ==========
if($action === 'signup') {
    $fname = trim($_POST['fname'] ?? '');
    $lname = trim($_POST['lname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';
    $role = trim($_POST['role'] ?? '');

    // Validation
    if(!$fname || !$lname || !$email || !$username || !$password || !$confirm || !$role) {
        echo json_encode(['success' => false, 'message' => '❌ All fields are required!']);
        exit;
    }

    if($password !== $confirm) {
        echo json_encode(['success' => false, 'message' => '❌ Passwords do not match!']);
        exit;
    }

    if(strlen($password) < 6) {
        echo json_encode(['success' => false, 'message' => '❌ Password must be at least 6 characters!']);
        exit;
    }

    if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => '❌ Invalid email address!']);
        exit;
    }

    // Check if user exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
    $stmt->execute([$email, $username]);
    
    if($stmt->rowCount() > 0) {
        echo json_encode(['success' => false, 'message' => '❌ User already exists!']);
        exit;
    }

    // Insert new user
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
    
    $stmt = $pdo->prepare("INSERT INTO users (fname, lname, email, username, password, role, created_at) 
                           VALUES (?, ?, ?, ?, ?, ?, NOW())");
    
    if($stmt->execute([$fname, $lname, $email, $username, $hashed_password, $role])) {
        echo json_encode(['success' => true, 'message' => '✅ Signup successful! Redirecting...']);
    } else {
        echo json_encode(['success' => false, 'message' => '❌ Signup failed! Try again.']);
    }
}

// ========== LOGIN ==========
elseif($action === 'login') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if(!$username || !$password) {
        echo json_encode(['success' => false, 'message' => '❌ Please enter username and password!']);
        exit;
    }

    // Get user from database
    $stmt = $pdo->prepare("SELECT id, fname, lname, email, username, role, password FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if($user && password_verify($password, $user['password'])) {
        // Set session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['fname'] = $user['fname'];
        $_SESSION['lname'] = $user['lname'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];

        // Create user data JSON for frontend
        $userData = [
            'id' => $user['id'],
            'fname' => $user['fname'],
            'lname' => $user['lname'],
            'email' => $user['email'],
            'username' => $user['username'],
            'role' => $user['role']
        ];

        echo json_encode([
            'success' => true, 
            'message' => '✅ Login successful! Loading...',
            'user' => $userData
        ]);

        // Log login activity
        $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, action, ip_address, created_at) 
                               VALUES (?, 'login', ?, NOW())");
        $stmt->execute([$user['id'], $_SERVER['REMOTE_ADDR']]);
    } else {
        echo json_encode(['success' => false, 'message' => '❌ Invalid credentials!']);
    }
}

// ========== LOGOUT ==========
elseif($action === 'logout') {
    if(isset($_SESSION['user_id'])) {
        // Log logout activity
        $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, action, ip_address, created_at) 
                               VALUES (?, 'logout', ?, NOW())");
        $stmt->execute([$_SESSION['user_id'], $_SERVER['REMOTE_ADDR']]);
    }
    
    session_destroy();
    echo json_encode(['success' => true, 'message' => '✅ Logged out successfully']);
}

// ========== CHECK SESSION ==========
elseif($action === 'check_session') {
    if(isset($_SESSION['user_id'])) {
        echo json_encode([
            'success' => true,
            'user' => [
                'id' => $_SESSION['user_id'],
                'fname' => $_SESSION['fname'],
                'lname' => $_SESSION['lname'],
                'email' => $_SESSION['email'],
                'username' => $_SESSION['username'],
                'role' => $_SESSION['role']
            ]
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Not logged in']);
    }
}

else {
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
?>