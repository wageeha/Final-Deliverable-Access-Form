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

// Check if user is logged in
if(!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

$action = isset($_POST['action']) ? $_POST['action'] : '';

// ========== RESPONDENT FUNCTIONS ==========

// Get available forms for respondent
if($action === 'get_available_forms') {
    try {
        $stmt = $pdo->prepare("
            SELECT f.id, f.title, f.description, f.status, u.fname, u.lname 
            FROM forms f 
            JOIN users u ON f.user_id = u.id 
            WHERE f.status = 'active' 
            ORDER BY f.created_at DESC
        ");
        $stmt->execute();
        $forms = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach($forms as &$form) {
            $form['creator_name'] = $form['fname'] . ' ' . $form['lname'];
            unset($form['fname'], $form['lname']);
        }
        
        echo json_encode(['success' => true, 'forms' => $forms]);
    } catch(Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error fetching forms']);
    }
}

// Get respondent's responses
elseif($action === 'get_my_responses') {
    try {
        $user_id = $_POST['user_id'];
        
        $stmt = $pdo->prepare("
            SELECT r.id, f.title, r.created_at, r.status 
            FROM responses r 
            JOIN forms f ON r.form_id = f.id 
            WHERE r.user_id = ? 
            ORDER BY r.created_at DESC
        ");
        $stmt->execute([$user_id]);
        $responses = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode(['success' => true, 'responses' => $responses]);
    } catch(Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error fetching responses']);
    }
}

// ========== CREATOR FUNCTIONS ==========

// Get creator dashboard stats
elseif($action === 'get_creator_stats') {
    try {
        $user_id = $_POST['user_id'];
        
        // Total forms
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM forms WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $total_forms = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        // Total responses
        $stmt = $pdo->prepare("
            SELECT COUNT(*) as count FROM responses r 
            JOIN forms f ON r.form_id = f.id 
            WHERE f.user_id = ?
        ");
        $stmt->execute([$user_id]);
        $total_responses = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        // Active forms
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM forms WHERE user_id = ? AND status = 'active'");
        $stmt->execute([$user_id]);
        $active_forms = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        // This month responses
        $stmt = $pdo->prepare("
            SELECT COUNT(*) as count FROM responses r 
            JOIN forms f ON r.form_id = f.id 
            WHERE f.user_id = ? AND MONTH(r.created_at) = MONTH(NOW()) AND YEAR(r.created_at) = YEAR(NOW())
        ");
        $stmt->execute([$user_id]);
        $this_month_responses = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        echo json_encode([
            'success' => true,
            'stats' => [
                'total_forms' => $total_forms,
                'total_responses' => $total_responses,
                'active_forms' => $active_forms,
                'this_month_responses' => $this_month_responses
            ]
        ]);
    } catch(Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error fetching stats']);
    }
}

// Get creator's forms
elseif($action === 'get_creator_forms') {
    try {
        $user_id = $_POST['user_id'];
        
        $stmt = $pdo->prepare("
            SELECT f.id, f.title, f.created_at, 
                   (SELECT COUNT(*) FROM responses WHERE form_id = f.id) as response_count
            FROM forms f 
            WHERE f.user_id = ? 
            ORDER BY f.created_at DESC
        ");
        $stmt->execute([$user_id]);
        $forms = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode(['success' => true, 'forms' => $forms]);
    } catch(Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error fetching forms']);
    }
}

// Save form
elseif($action === 'save_form') {
    try {
        $user_id = $_POST['user_id'];
        $title = $_POST['title'];
        $description = $_POST['description'] ?? '';
        $fields = $_POST['fields'] ?? '[]';
        
        $stmt = $pdo->prepare("
            INSERT INTO forms (user_id, title, description, fields, status, created_at) 
            VALUES (?, ?, ?, ?, 'draft', NOW())
        ");
        
        if($stmt->execute([$user_id, $title, $description, $fields])) {
            $form_id = $pdo->lastInsertId();
            echo json_encode(['success' => true, 'message' => 'Form saved successfully', 'form_id' => $form_id]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error saving form']);
        }
    } catch(Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
}

// Publish form
elseif($action === 'publish_form') {
    try {
        $form_id = $_POST['form_id'];
        $user_id = $_POST['user_id'];
        
        // Verify ownership
        $stmt = $pdo->prepare("SELECT user_id FROM forms WHERE id = ?");
        $stmt->execute([$form_id]);
        $form = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($form['user_id'] != $user_id) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }
        
        $stmt = $pdo->prepare("UPDATE forms SET status = 'active' WHERE id = ?");
        
        if($stmt->execute([$form_id])) {
            echo json_encode(['success' => true, 'message' => 'Form published successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error publishing form']);
        }
    } catch(Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
}

// Get form responses
elseif($action === 'get_form_responses') {
    try {
        $form_id = $_POST['form_id'];
        $user_id = $_POST['user_id'];
        
        // Verify ownership
        $stmt = $pdo->prepare("SELECT user_id FROM forms WHERE id = ?");
        $stmt->execute([$form_id]);
        $form = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($form['user_id'] != $user_id) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }
        
        $stmt = $pdo->prepare("
            SELECT r.id, r.user_id, r.created_at, r.status, u.email 
            FROM responses r 
            JOIN users u ON r.user_id = u.id 
            WHERE r.form_id = ? 
            ORDER BY r.created_at DESC
        ");
        $stmt->execute([$form_id]);
        $responses = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode(['success' => true, 'responses' => $responses]);
    } catch(Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error fetching responses']);
    }
}

// ========== ADMIN FUNCTIONS ==========

// Get admin dashboard stats
elseif($action === 'get_admin_stats') {
    try {
        // Total users
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM users");
        $stmt->execute();
        $total_users = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        // Active forms
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM forms WHERE status = 'active'");
        $stmt->execute();
        $active_forms = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        // Pending items
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM forms WHERE status = 'draft'");
        $stmt->execute();
        $pending_items = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        // Alerts (users with no activity in 30 days)
        $stmt = $pdo->prepare("
            SELECT COUNT(*) as count FROM users 
            WHERE last_login IS NULL OR last_login < DATE_SUB(NOW(), INTERVAL 30 DAY)
        ");
        $stmt->execute();
        $alerts = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        echo json_encode([
            'success' => true,
            'stats' => [
                'total_users' => $total_users,
                'active_forms' => $active_forms,
                'pending_items' => $pending_items,
                'alerts' => $alerts
            ]
        ]);
    } catch(Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error fetching stats']);
    }
}

// Get all users
elseif($action === 'get_all_users') {
    try {
        $stmt = $pdo->prepare("
            SELECT id, fname, lname, email, role, created_at 
            FROM users 
            ORDER BY created_at DESC
        ");
        $stmt->execute();
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode(['success' => true, 'users' => $users]);
    } catch(Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error fetching users']);
    }
}

// Get all forms (admin)
elseif($action === 'get_all_forms_admin') {
    try {
        $stmt = $pdo->prepare("
            SELECT f.id, f.title, f.created_at, f.status, u.fname, u.lname,
                   (SELECT COUNT(*) FROM responses WHERE form_id = f.id) as response_count
            FROM forms f 
            JOIN users u ON f.user_id = u.id 
            ORDER BY f.created_at DESC
        ");
        $stmt->execute();
        $forms = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach($forms as &$form) {
            $form['owner'] = $form['fname'] . ' ' . $form['lname'];
            unset($form['fname'], $form['lname']);
        }
        
        echo json_encode(['success' => true, 'forms' => $forms]);
    } catch(Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error fetching forms']);
    }
}

// Get all responses (admin)
elseif($action === 'get_all_responses_admin') {
    try {
        $stmt = $pdo->prepare("
            SELECT r.id, r.created_at, r.status, f.title, u.email 
            FROM responses r 
            JOIN forms f ON r.form_id = f.id 
            JOIN users u ON r.user_id = u.id 
            ORDER BY r.created_at DESC 
            LIMIT 100
        ");
        $stmt->execute();
        $responses = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode(['success' => true, 'responses' => $responses]);
    } catch(Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error fetching responses']);
    }
}

// Get activity logs
elseif($action === 'get_activity_logs') {
    try {
        $stmt = $pdo->prepare("
            SELECT al.id, al.action, al.created_at, al.ip_address, u.email 
            FROM activity_logs al 
            JOIN users u ON al.user_id = u.id 
            ORDER BY al.created_at DESC 
            LIMIT 100
        ");
        $stmt->execute();
        $logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode(['success' => true, 'logs' => $logs]);
    } catch(Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error fetching logs']);
    }
}

// Update user role
elseif($action === 'update_user_role') {
    try {
        $user_id = $_POST['user_id'];
        $new_role = $_POST['role'];
        $admin_id = $_SESSION['user_id'];
        
        // Verify admin access
        $stmt = $pdo->prepare("SELECT role FROM users WHERE id = ?");
        $stmt->execute([$admin_id]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($admin['role'] !== 'admin') {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }
        
        $stmt = $pdo->prepare("UPDATE users SET role = ? WHERE id = ?");
        
        if($stmt->execute([$new_role, $user_id])) {
            // Log activity
            $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, action, ip_address, created_at) VALUES (?, ?, ?, NOW())");
            $stmt->execute([$admin_id, "updated user role to $new_role", $_SERVER['REMOTE_ADDR']]);
            
            echo json_encode(['success' => true, 'message' => 'User role updated']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error updating user role']);
        }
    } catch(Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
}

// Block user
elseif($action === 'block_user') {
    try {
        $user_id = $_POST['user_id'];
        $admin_id = $_SESSION['user_id'];
        
        // Verify admin access
        $stmt = $pdo->prepare("SELECT role FROM users WHERE id = ?");
        $stmt->execute([$admin_id]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($admin['role'] !== 'admin') {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }
        
        $stmt = $pdo->prepare("UPDATE users SET status = 'blocked' WHERE id = ?");
        
        if($stmt->execute([$user_id])) {
            // Log activity
            $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, action, ip_address, created_at) VALUES (?, ?, ?, NOW())");
            $stmt->execute([$admin_id, "blocked user", $_SERVER['REMOTE_ADDR']]);
            
            echo json_encode(['success' => true, 'message' => 'User blocked successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error blocking user']);
        }
    } catch(Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
}

// Unblock user
elseif($action === 'unblock_user') {
    try {
        $user_id = $_POST['user_id'];
        $admin_id = $_SESSION['user_id'];
        
        // Verify admin access
        $stmt = $pdo->prepare("SELECT role FROM users WHERE id = ?");
        $stmt->execute([$admin_id]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($admin['role'] !== 'admin') {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }
        
        $stmt = $pdo->prepare("UPDATE users SET status = 'active' WHERE id = ?");
        
        if($stmt->execute([$user_id])) {
            // Log activity
            $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, action, ip_address, created_at) VALUES (?, ?, ?, NOW())");
            $stmt->execute([$admin_id, "unblocked user", $_SERVER['REMOTE_ADDR']]);
            
            echo json_encode(['success' => true, 'message' => 'User unblocked successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error unblocking user']);
        }
    } catch(Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
}

// ========== SUBMIT FORM RESPONSE ==========
elseif($action === 'submit_response') {
    try {
        $form_id = $_POST['form_id'];
        $user_id = $_SESSION['user_id'];
        $response_data = $_POST['response_data'] ?? '{}';
        
        $stmt = $pdo->prepare("
            INSERT INTO responses (form_id, user_id, response_data, status, created_at) 
            VALUES (?, ?, ?, 'completed', NOW())
        ");
        
        if($stmt->execute([$form_id, $user_id, $response_data])) {
            echo json_encode(['success' => true, 'message' => 'Response submitted successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error submitting response']);
        }
    } catch(Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
}

else {
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
?>