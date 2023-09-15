<?php
require_once 'config.php';

$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$cat = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;

$where = "WHERE 1=1";
if ($search) $where .= " AND (p.name LIKE '%$search%' OR p.description LIKE '%$search%')";
if ($cat) $where .= " AND p.category_id = $cat";

$products = $conn->query("SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id $where ORDER BY p.id")->fetch_all(MYSQLI_ASSOC);
$categories = $conn->query("SELECT * FROM categories")->fetch_all(MYSQLI_ASSOC);

$cart_count = 0;
if (isset($_SESSION['user_id'])) {
    $uid = $_SESSION['user_id'];
    $r = $conn->query("SELECT SUM(quantity) as total FROM cart WHERE user_id = $uid");
    $cart_count = $r->fetch_assoc()['total'] ?? 0;
}

$emojis = ['🍎','🥬','🌾','🥛','🍵','🥜','🧃','🫐'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop – Green Groove</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="navbar">
    <a href="index.php" class="logo">🌿 Green <span>Groove</span></a>
    <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="products.php" style="color: #52b788;">Shop</a></li>
        <?php if (isset($_SESSION['user_id'])): ?>
            <li><a href="cart.php" class="cart-icon">🛒<span class="cart-badge"><?= $cart_count ?></span></a></li>
            <li><a href="logout.php">Logout</a></li>
        <?php else: ?>
            <li><a href="login.php">Login</a></li>
            <li><a href="register.php" class="btn-nav">Sign Up</a></li>
        <?php endif; ?>
    </ul>
</nav>

<section class="section">
    <h2 class="section-title">Organic Shop</h2>
    <p class="section-sub">Fresh from the farm, straight to your table</p>

    <!-- Search -->
    <form method="GET" action="products.php">
        <div class="search-bar">
            <?php if ($cat): ?><input type="hidden" name="cat" value="<?= $cat ?>"><?php endif; ?>
            <input type="text" name="search" placeholder="Search organic products..." value="<?= htmlspecialchars($search) ?>">
            <button type="submit">🔍</button>
        </div>
    </form>

    <!-- Category Filters -->
    <div style="display: flex; gap: 0.7rem; justify-content: center; flex-wrap: wrap; margin-bottom: 2rem;">
        <a href="products.php" class="btn btn-sm <?= !$cat ? 'btn-primary' : 'btn-outline' ?>" style="<?= !$cat ? '' : 'color: #2d6a4f; border-color: #2d6a4f;' ?>">All</a>
        <?php foreach ($categories as $c): ?>
        <a href="products.php?cat=<?= $c['id'] ?>" class="btn btn-sm <?= $cat == $c['id'] ? 'btn-primary' : '' ?>" style="<?= $cat == $c['id'] ? '' : 'background: white; color: #2d6a4f; border: 1.5px solid #d8f3dc;' ?>"><?= htmlspecialchars($c['name']) ?></a>
        <?php endforeach; ?>
    </div>

    <!-- Results count -->
    <?php if ($search): ?>
    <p style="text-align: center; color: #6c757d; margin-bottom: 1.5rem; font-size: 0.9rem;">
        Found <strong><?= count($products) ?></strong> result(s) for "<?= htmlspecialchars($search) ?>"
    </p>
    <?php endif; ?>

    <!-- Products -->
    <?php if (empty($products)): ?>
    <div style="text-align: center; padding: 4rem; color: #6c757d;">
        <div style="font-size: 3rem; margin-bottom: 1rem;">🌱</div>
        <h3>No products found</h3>
        <p>Try a different search or browse all categories.</p>
        <a href="products.php" class="btn btn-primary" style="margin-top: 1rem;">View All</a>
    </div>
    <?php else: ?>
    <div class="products-grid">
        <?php foreach ($products as $idx => $p): ?>
        <div class="product-card">
            <div class="product-img"><?= $emojis[$idx % count($emojis)] ?></div>
            <div class="product-body">
                <span class="eco-badge"><?= htmlspecialchars($p['eco_badge']) ?></span>
                <div class="product-name"><?= htmlspecialchars($p['name']) ?></div>
                <div class="product-desc"><?= htmlspecialchars($p['description']) ?></div>
                <div style="font-size: 0.78rem; color: #52b788; margin-bottom: 8px;">📦 In stock: <?= $p['stock'] ?></div>
                <div class="product-footer">
                    <div class="product-price">₹<?= number_format($p['price'], 2) ?></div>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <form method="POST" action="cart_action.php">
                            <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="redirect" value="products.php<?= $search ? '?search='.$search : ($cat ? '?cat='.$cat : '') ?>">
                            <button type="submit" class="btn btn-primary btn-sm">Add 🛒</button>
                        </form>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-primary btn-sm">Add 🛒</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</section>

<footer class="footer">
    <div class="footer-bottom">
        <p>&copy; 2024 Green Groove. Built with 💚 for the planet.</p>
    </div>
</footer>

</body>
</html>
