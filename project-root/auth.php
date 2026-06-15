<?php
require_once 'config.php';
require_once 'includes/functions.php';

$error = '';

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
        } else {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->fetch()) {
                $error = "Email already exists.";
            } else {
                $hash = password_hash($pwd, PASSWORD_ARGON2ID);
                $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
                $stmt->execute([$name, $email, $hash, $role]);
                redirect('login');
            }
        }
    }
}

return $error;
?>