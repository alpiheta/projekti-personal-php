<?php
require_once 'config.php';
require_once 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit;
}

if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
    die('Security error.');
}

$action = $_POST['action'] ?? '';

if ($action === 'save_pwd' && isset($_SESSION['user_id'])) {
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
elseif ($action === 'delete_user' && isAdmin()) {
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
?>