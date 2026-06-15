<?php
require_once 'config.php';

$error = '';
$page = $_GET['page'] ?? 'login';

// Handle POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        die('Security error.');
    }
    
    $action = $_POST['action'] ?? '';
    
    if ($action === 'login') {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([sanitize($_POST['email'])]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($_POST['password'], $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            redirect($user['role'] === 'admin' ? 'admin' : 'dashboard');
        } else {
            $error = "Invalid email or password.";
            $page = 'login';
        }
    }
    elseif ($action === 'register') {
        $name = sanitize($_POST['name']);
        $email = sanitize($_POST['email']);
        $pwd = $_POST['password'];
        $secret = $_POST['admin_secret'] ?? '';
        $role = ($secret === 'Cyber2026!') ? 'admin' : 'user';
        
        if (strlen($pwd) < 8) {
            $error = "Password must be 8+ characters.";
            $page = 'register';
        } else {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->fetch()) {
                $error = "Email already exists.";
                $page = 'register';
            } else {
                $hash = password_hash($pwd, PASSWORD_ARGON2ID);
                $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
                $stmt->execute([$name, $email, $hash, $role]);
                redirect('login');
            }
        }
    }
    elseif ($action === 'save_pwd' && isset($_SESSION['user_id'])) {
        $stmt = $pdo->prepare("INSERT INTO passwords (user_id, title, generated_password) VALUES (?, ?, ?)");
        $stmt->execute([$_SESSION['user_id'], sanitize($_POST['title']), sanitize($_POST['password'])]);
        echo json_encode(['status' => 'success']);
        exit;
    }
    elseif ($action === 'delete_pwd' && isset($_SESSION['user_id'])) {
        $stmt = $pdo->prepare("DELETE FROM passwords WHERE id = ? AND user_id = ?");
        $stmt->execute([(int)$_POST['id'], $_SESSION['user_id']]);
        echo json_encode(['status' => 'success']);
        exit;
    }
    elseif ($action === 'delete_user' && ($_SESSION['user_role'] ?? '') === 'admin') {
        $uid = (int)$_POST['id'];
        if ($uid !== $_SESSION['user_id']) {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$uid]);
        }
        redirect('admin');
    }
    elseif ($action === 'logout') {
        session_destroy();
        redirect('login');
    }
}

// Check authentication
if (($page === 'dashboard' || $page === 'admin') && !isset($_SESSION['user_id'])) {
    redirect('login');
}
if ($page === 'admin' && ($_SESSION['user_role'] ?? '') !== 'admin') {
    redirect('dashboard');
}

// Load the view
$viewFile = "views/$page.php";
if (file_exists($viewFile)) {
    include $viewFile;
} else {
    echo "Page not found: $page";
}
?>