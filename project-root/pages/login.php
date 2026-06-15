<?php include 'includes/header.php'; ?>

<div class="glass auth-box">
    <div class="logo"><i class="fa-solid fa-shield-halved"></i>HetaPassGenerator</div>
    <p class="tagline">Secure Password Management System</p>
    <h2 style="margin-bottom: 1.5rem;">Welcome Back</h2>
    
    <?php if (!empty($error)): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>
    
    <form method="POST" style="margin-top: 1.5rem;">
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
        <input type="hidden" name="action" value="login">
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password (Min 8 chars)" required>
        <button type="submit" class="btn-main">Login</button>
    </form>
    
    <p style="margin-top: 1.5rem; font-size: 0.95rem;">
        No account? <a href="?page=register">Register</a>
    </p>
</div>

<?php include 'includes/footer.php'; ?>