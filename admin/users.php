<?php
require_once '../config.php';

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

$users = $conn->query("SELECT u.*, COUNT(o.id) as order_count FROM users u LEFT JOIN orders o ON u.id = o.user_id GROUP BY u.id ORDER BY u.created_at DESC")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users – Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="admin-layout">
    <aside class="sidebar">
        <div class="sidebar-logo">🌿 Green <span>Groove</span><br><small style="font-size:0.7rem; opacity:0.7;">Admin Panel</small></div>
        <ul class="sidebar-menu">
            <li><a href="index.php">📊 Dashboard</a></li>
            <li><a href="products.php">🛒 Products</a></li>
            <li><a href="orders.php">📦 Orders</a></li>
            <li><a href="users.php" class="active">👤 Users</a></li>
            <li><a href="../index.php" target="_blank">🌐 View Site</a></li>
            <li><a href="logout.php" style="color: #f4845f;">🚪 Logout</a></li>
        </ul>
    </aside>

    <main class="admin-content">
        <div class="admin-header">
            <h1>👤 Users</h1>
            <span style="font-size: 0.85rem; color: #6c757d;"><?= count($users) ?> registered users</span>
        </div>

        <table class="data-table">
            <thead>
                <tr><th>ID</th><th>Name</th><th>Email</th><th>Orders</th><th>Joined</th></tr>
            </thead>
            <tbody>
                <?php if (empty($users)): ?>
                <tr><td colspan="5" style="text-align:center; color:#6c757d; padding:2rem;">No users yet</td></tr>
                <?php else: ?>
                <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= $u['id'] ?></td>
                    <td><strong><?= htmlspecialchars($u['name']) ?></strong></td>
                    <td style="color:#6c757d; font-size:0.88rem;"><?= htmlspecialchars($u['email']) ?></td>
                    <td><span class="badge badge-green"><?= $u['order_count'] ?> orders</span></td>
                    <td style="color:#6c757d; font-size:0.85rem;"><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </main>
</div>
</body>
</html>
