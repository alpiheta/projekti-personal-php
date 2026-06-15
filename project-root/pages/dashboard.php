<?php
include 'includes/header.php';

$uid = $_SESSION['user_id'];
$count = $pdo->query("SELECT COUNT(*) FROM passwords WHERE user_id = $uid")->fetchColumn();
$history = $pdo->query("SELECT * FROM passwords WHERE user_id = $uid ORDER BY created_at DESC LIMIT 10")->fetchAll();
?>

<div class="app">
    <aside class="sidebar">
        <div class="logo"><i class="fa-solid fa-shield-halved"></i>HetaPassGenerator</div>
        <a href="?page=dashboard" class="<?= $page === 'dashboard' ? 'active' : '' ?>"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <?php if (isAdmin()): ?>
            <a href="?page=admin" class="<?= $page === 'admin' ? 'active' : '' ?>"><i class="fa-solid fa-users-gear"></i> Admin Panel</a>
        <?php endif; ?>
        <form method="POST" style="margin: 0; width: 100%;">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
            <input type="hidden" name="action" value="logout">
            <button type="submit"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>
        </form>
        <div style="margin-top: auto; padding-top: 1.5rem; border-top: 1px solid var(--border); font-size: 0.95rem;">
            <i class="fa-solid fa-user-circle"></i> <?= sanitize($_SESSION['user_name']) ?><br>
            <small style="color: var(--accent);"><?= ucfirst($_SESSION['user_role']) ?></small>
        </div>
    </aside>

    <main class="content">
        <h1 style="margin-bottom: 1.5rem;">Welcome, <?= sanitize($_SESSION['user_name']) ?> 👋</h1>
        
        <div class="stats">
            <div class="glass stat-card">
                <i class="fa-solid fa-key" style="font-size: 1.8rem; color: var(--accent);"></i>
                <h3><?= $count ?></h3>
                <p>Saved Passwords</p>
            </div>
            <div class="glass stat-card">
                <i class="fa-solid fa-shield" style="font-size: 1.8rem; color: var(--success);"></i>
                <h3>Secure</h3>
                <p>Account Status</p>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1.5rem;">
            <div class="glass">
                <h3 style="margin-bottom: 1rem;"><i class="fa-solid fa-wand-magic-sparkles"></i> Generator</h3>
                <input type="text" id="gen-out" readonly style="text-align: center; font-family: monospace; font-size: 1.1rem;">
                <div class="strength-bar"><div id="str-bar"></div></div>
                <div class="toggles">
                    <label><input type="checkbox" id="t-up" checked> Uppercase</label>
                    <label><input type="checkbox" id="t-low" checked> Lowercase</label>
                    <label><input type="checkbox" id="t-num" checked> Numbers</label>
                    <label><input type="checkbox" id="t-sym" checked> Symbols</label>
                </div>
                <label>Length: <span id="len-val">16</span> <input type="range" id="len-r" min="8" max="50" value="16" style="width: 100%; margin: 0.5rem 0;"></label>
                <div style="display: flex; gap: 0.5rem;">
                    <button class="btn-sm" onclick="genPwd()" style="flex:1; background: var(--accent);"><i class="fa-solid fa-arrows-rotate"></i> Generate</button>
                    <button class="btn-sm" onclick="copyPwd()" style="flex:1; background: var(--glass); border: 1px solid var(--border);"><i class="fa-regular fa-copy"></i> Copy</button>
                </div>
                <form id="save-form" style="margin-top: 1rem; display: flex; gap: 0.5rem;">
                    <input type="hidden" name="action" value="save_pwd">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                    <input type="hidden" name="password" id="save-pwd">
                    <input type="text" name="title" placeholder="Service Name (e.g., Gmail)" required style="margin:0; flex:1;">
                    <button type="submit" class="btn-sm" style="width: auto; background: var(--success);"><i class="fa-solid fa-save"></i></button>
                </form>
            </div>

            <div class="glass">