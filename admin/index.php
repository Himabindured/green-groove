<?php
require_once '../config.php';

// Simple admin auth (session-based)
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

$total_products = $conn->query("SELECT COUNT(*) as c FROM products")->fetch_assoc()['c'];
$total_users    = $conn->query("SELECT COUNT(*) as c FROM users")->fetch_assoc()['c'];
$total_orders   = $conn->query("SELECT COUNT(*) as c FROM orders")->fetch_assoc()['c'];
$total_revenue  = $conn->query("SELECT SUM(total) as t FROM orders WHERE status='confirmed'")->fetch_assoc()['t'] ?? 0;

$recent_orders = $conn->query("
    SELECT o.*, u.name as user_name FROM orders o JOIN users u ON o.user_id = u.id
    ORDER BY o.created_at DESC LIMIT 8
")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard – Green Groove</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="admin-layout">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-logo">🌿 Green <span>Groove</span><br><small style="font-size:0.7rem; opacity:0.7;">Admin Panel</small></div>
        <ul class="sidebar-menu">
            <li><a href="index.php" class="active">📊 Dashboard</a></li>
            <li><a href="products.php">🛒 Products</a></li>
            <li><a href="orders.php">📦 Orders</a></li>
            <li><a href="users.php">👤 Users</a></li>
            <li><a href="../index.php" target="_blank">🌐 View Site</a></li>
            <li><a href="logout.php" style="color: #f4845f;">🚪 Logout</a></li>
        </ul>
    </aside>

    <!-- Content -->
    <main class="admin-content">
        <div class="admin-header">
            <h1>Dashboard</h1>
            <span style="font-size: 0.85rem; color: #6c757d;">Welcome back, Admin 👋</span>
        </div>

        <!-- Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-num">₹<?= number_format($total_revenue, 0) ?></div>
                <div class="stat-label">Total Revenue</div>
            </div>
            <div class="stat-card" style="border-color: #52b788;">
                <div class="stat-num"><?= $total_orders ?></div>
                <div class="stat-label">Total Orders</div>
            </div>
            <div class="stat-card" style="border-color: #f4845f;">
                <div class="stat-num"><?= $total_users ?></div>
                <div class="stat-label">Registered Users</div>
            </div>
            <div class="stat-card" style="border-color: #a8dadc;">
                <div class="stat-num"><?= $total_products ?></div>
                <div class="stat-label">Products Listed</div>
            </div>
        </div>

        <!-- Recent Orders -->
        <h3 style="margin-bottom: 1rem; color: #1b4332;">Recent Orders</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th>#ID</th>
                    <th>Customer</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recent_orders)): ?>
                <tr><td colspan="5" style="text-align:center; color: #6c757d; padding: 2rem;">No orders yet</td></tr>
                <?php else: ?>
                <?php foreach ($recent_orders as $order): ?>
                <tr>
                    <td><strong>#<?= $order['id'] ?></strong></td>
                    <td><?= htmlspecialchars($order['user_name']) ?></td>
                    <td>₹<?= number_format($order['total'], 2) ?></td>
                    <td><span class="badge <?= $order['status'] == 'confirmed' ? 'badge-green' : 'badge-orange' ?>"><?= ucfirst($order['status']) ?></span></td>
                    <td style="color: #6c757d; font-size: 0.85rem;"><?= date('d M Y', strtotime($order['created_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </main>
</div>
</body>
</html>
