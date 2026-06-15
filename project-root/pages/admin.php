<?php
include 'includes/header.php';

$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalAdmins = $pdo->query("SELECT COUNT(*) FROM users WHERE role='admin'")->fetchColumn();
$totalPwds = $pdo->query("SELECT COUNT(*) FROM passwords")->fetchColumn();
$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
?>

<div class="app">
    <aside class="sidebar">
        <div class="logo"><i class="fa-solid fa-shield-halved"></i>HetaPassGenerator</div>
        <a href="?page=dashboard"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <a href="?page=admin" class="active"><i class="fa-solid fa-users-gear"></i> Admin Panel</a>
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
        <h1 style="margin-bottom: 1.5rem;">Admin Dashboard 🛡️</h1>
        
        <div class="stats">
            <div class="glass stat-card"><h3><?= $totalUsers ?></h3><p>Total Users</p></div>
            <div class="glass stat-card"><h3><?= $totalAdmins ?></h3><p>Admins</p></div>
            <div class="glass stat-card"><h3><?= $totalPwds ?></h3><p>Passwords Stored</p></div>
        </div>
        
        <div class="glass" style="margin-bottom: 1.5rem; max-width: 400px; margin: 0 auto 1.5rem auto;">
            <canvas id="roleChart"></canvas>
        </div>
        
        <div class="glass">
            <h3>User Management</h3>
            <table>
                <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Joined</th><th>Action</th></tr></thead>
                <tbody>
                    <?php foreach($users as $u): ?>
                    <tr>
                        <td><?= sanitize($u['name']) ?></td>
                        <td><?= sanitize($u['email']) ?></td>
                        <td><span style="background: <?= $u['role']=='admin'?'rgba(245,158,11,0.2);color:#fbbf24':'rgba(59,130,246,0.2);color:#60a5fa' ?>; padding: 4px 10px; border-radius: 12px; font-size: 0.85rem; font-weight: 600;"><?= $u['role'] ?></span></td>
                        <td><?= date('Y-m-d', strtotime($u['created_at'])) ?></td>
                        <td>
                            <?php if($u['id'] != $_SESSION['user_id']): ?>
                            <form method="POST" style="display:inline; margin:0;">
                                <input type="hidden" name="action" value="delete_user">
                                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                                <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                <button type="submit" class="btn-sm btn-danger" onclick="return confirm('Delete user?')"><i class="fa-solid fa-trash"></i></button>
                            </form>
                            <?php else: ?>
                            <span style="color: var(--text); font-size: 0.9rem; font-weight: 500;">You</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<script>
new Chart(document.getElementById('roleChart'), {
    type: 'doughnut',
    data: {
        labels: ['Users', 'Admins'],
        datasets: [{
            data: [<?= $totalUsers - $totalAdmins ?>, <?= $totalAdmins ?>],
            backgroundColor: ['#3b82f6', '#f59e0b'],
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom' }
        }
    }
});
</script>

<?php include 'includes/footer.php'; ?>