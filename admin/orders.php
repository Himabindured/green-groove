<?php
require_once '../config.php';

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

$orders = $conn->query("
    SELECT o.*, u.name as user_name, u.email FROM orders o
    JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC
")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders – Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="admin-layout">
    <aside class="sidebar">
        <div class="sidebar-logo">🌿 Green <span>Groove</span><br><small style="font-size:0.7rem; opacity:0.7;">Admin Panel</small></div>
        <ul class="sidebar-menu">
            <li><a href="index.php">📊 Dashboard</a></li>
            <li><a href="products.php">🛒 Products</a></li>
            <li><a href="orders.php" class="active">📦 Orders</a></li>
            <li><a href="users.php">👤 Users</a></li>
            <li><a href="../index.php" target="_blank">🌐 View Site</a></li>
            <li><a href="logout.php" style="color: #f4845f;">🚪 Logout</a></li>
        </ul>
    </aside>

    <main class="admin-content">
        <div class="admin-header">
            <h1>📦 Orders</h1>
            <span style="font-size: 0.85rem; color: #6c757d;"><?= count($orders) ?> total orders</span>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th>#Order</th>
                    <th>Customer</th>
                    <th>Email</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Address</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                <tr><td colspan="7" style="text-align:center; color:#6c757d; padding: 2rem;">No orders yet</td></tr>
                <?php else: ?>
                <?php foreach ($orders as $o): ?>
                <tr>
                    <td><strong>#<?= $o['id'] ?></strong></td>
                    <td><?= htmlspecialchars($o['user_name']) ?></td>
                    <td style="font-size: 0.83rem; color: #6c757d;"><?= htmlspecialchars($o['email']) ?></td>
                    <td><strong>₹<?= number_format($o['total'], 2) ?></strong></td>
                    <td><span class="badge <?= $o['status'] == 'confirmed' ? 'badge-green' : 'badge-orange' ?>"><?= ucfirst($o['status']) ?></span></td>
                    <td style="font-size: 0.82rem; max-width: 180px;"><?= htmlspecialchars(substr($o['address'], 0, 60)) ?>...</td>
                    <td style="color: #6c757d; font-size: 0.85rem;"><?= date('d M Y', strtotime($o['created_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </main>
</div>
</body>
</html>
