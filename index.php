<?php
require_once 'config.php';

// Fetch featured products
$result = $conn->query("SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id LIMIT 8");
$products = $result->fetch_all(MYSQLI_ASSOC);

// Cart count
$cart_count = 0;
if (isset($_SESSION['user_id'])) {
    $uid = $_SESSION['user_id'];
    $r = $conn->query("SELECT SUM(quantity) as total FROM cart WHERE user_id = $uid");
    $cart_count = $r->fetch_assoc()['total'] ?? 0;
}

$emojis = ['🍎','🥬','🌾','🥛','🍵','🥜','🧃','🫐'];
$i = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Green Groove – Nourish & Nurture</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <a href="index.php" class="logo">🌿 Green <span>Groove</span></a>
    <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="products.php">Shop</a></li>
        <?php if (isset($_SESSION['user_id'])): ?>
            <li><a href="cart.php" class="cart-icon">🛒<span class="cart-badge"><?= $cart_count ?></span></a></li>
            <li><a href="logout.php">Logout</a></li>
        <?php else: ?>
            <li><a href="login.php">Login</a></li>
            <li><a href="register.php" class="btn-nav">Sign Up</a></li>
        <?php endif; ?>
    </ul>
</nav>

<!-- HERO -->
<section class="hero">
    <h1>Fresh. Organic. <span>Sustainable.</span></h1>
    <p>Discover nature's best — farm-fresh organic groceries delivered to your door, with love for the planet.</p>
    <div class="hero-btns">
        <a href="products.php" class="btn btn-primary">Shop Now 🛒</a>
        <a href="#features" class="btn btn-outline">Learn More</a>
    </div>
</section>

<!-- FEATURES -->
<section class="section" id="features" style="background: #fff;">
    <h2 class="section-title">Why Green Groove?</h2>
    <p class="section-sub">We care about what you eat and the planet you live on</p>
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1.5rem; max-width: 900px; margin: 0 auto; text-align: center;">
        <?php
        $features = [
            ['🌱', 'Certified Organic', 'All products are 100% certified organic'],
            ['🚜', 'Farm Direct', 'Sourced directly from trusted local farms'],
            ['♻️', 'Eco Packaging', 'Fully biodegradable packaging materials'],
            ['⚡', 'Fast Delivery', 'Same-day delivery within city limits'],
        ];
        foreach ($features as $f): ?>
        <div style="padding: 1.5rem; background: #f9fafb; border-radius: 12px;">
            <div style="font-size: 2.5rem; margin-bottom: 0.8rem;"><?= $f[0] ?></div>
            <h4 style="color: #1b4332; margin-bottom: 0.4rem;"><?= $f[1] ?></h4>
            <p style="font-size: 0.85rem; color: #6c757d;"><?= $f[2] ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- FEATURED PRODUCTS -->
<section class="section">
    <h2 class="section-title">Featured Products</h2>
    <p class="section-sub">Handpicked organic goodness just for you</p>
    <div class="products-grid">
        <?php foreach ($products as $p): ?>
        <div class="product-card">
            <div class="product-img"><?= $emojis[$i++ % count($emojis)] ?></div>
            <div class="product-body">
                <span class="eco-badge"><?= htmlspecialchars($p['eco_badge']) ?></span>
                <div class="product-name"><?= htmlspecialchars($p['name']) ?></div>
                <div class="product-desc"><?= htmlspecialchars($p['description']) ?></div>
                <div class="product-footer">
                    <div class="product-price">₹<?= number_format($p['price'], 2) ?></div>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <form method="POST" action="cart_action.php">
                            <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                            <input type="hidden" name="action" value="add">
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
    <div style="text-align: center; margin-top: 2rem;">
        <a href="products.php" class="btn btn-primary">View All Products</a>
    </div>
</section>

<!-- FOOTER -->
<footer class="footer">
    <div class="footer-grid">
        <div>
            <h4>🌿 Green Groove</h4>
            <p style="font-size: 0.85rem; line-height: 1.6;">Nourishing families with organic goodness while nurturing our planet for future generations.</p>
        </div>
        <div>
            <h4>Shop</h4>
            <ul>
                <li><a href="products.php">All Products</a></li>
                <li><a href="products.php?cat=1">Fruits & Vegetables</a></li>
                <li><a href="products.php?cat=2">Grains & Cereals</a></li>
                <li><a href="products.php?cat=3">Dairy</a></li>
            </ul>
        </div>
        <div>
            <h4>Help</h4>
            <ul>
                <li><a href="#">About Us</a></li>
                <li><a href="#">Contact</a></li>
                <li><a href="#">Shipping Policy</a></li>
                <li><a href="#">Returns</a></li>
            </ul>
        </div>
        <div>
            <h4>Contact</h4>
            <p style="font-size: 0.85rem; line-height: 1.8;">
                📧 hello@greengroove.com<br>
                📞 +91 98765 43210<br>
                📍 Hyderabad, Telangana
            </p>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; 2024 Green Groove. Built with 💚 for the planet.</p>
    </div>
</footer>

</body>
</html>
