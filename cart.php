<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$uid = $_SESSION['user_id'];
$items = $conn->query("
    SELECT c.id as cart_id, c.quantity, p.id as product_id, p.name, p.price, p.description
    FROM cart c JOIN products p ON c.product_id = p.id
    WHERE c.user_id = $uid
")->fetch_all(MYSQLI_ASSOC);

$subtotal = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $items));
$delivery = $subtotal > 499 ? 0 : 49;
$total = $subtotal + $delivery;

$emojis = ['🍎','🥬','🌾','🥛','🍵','🥜','🧃','🫐'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart – Green Groove</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="navbar">
    <a href="index.php" class="logo">🌿 Green <span>Groove</span></a>
    <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="products.php">Shop</a></li>
        <li><a href="cart.php" class="cart-icon" style="color: #52b788;">🛒</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>

<section class="section">
    <h2 class="section-title">Your Cart 🛒</h2>
    <p class="section-sub">Hello, <?= htmlspecialchars($_SESSION['user_name']) ?>!</p>

    <?php if (empty($items)): ?>
    <div style="text-align: center; padding: 4rem; color: #6c757d;">
        <div style="font-size: 4rem; margin-bottom: 1rem;">🛒</div>
        <h3>Your cart is empty</h3>
        <p>Add some organic goodness to get started!</p>
        <a href="products.php" class="btn btn-primary" style="margin-top: 1rem;">Start Shopping</a>
    </div>
    <?php else: ?>

    <div class="cart-container">
        <?php foreach ($items as $idx => $item): ?>
        <div class="cart-item">
            <div class="cart-item-img"><?= $emojis[$idx % count($emojis)] ?></div>
            <div class="cart-item-info">
                <div class="cart-item-name"><?= htmlspecialchars($item['name']) ?></div>
                <div class="cart-item-price">₹<?= number_format($item['price'], 2) ?> each</div>
            </div>
            <div class="qty-control">
                <form method="POST" action="cart_action.php" style="display:inline;">
                    <input type="hidden" name="product_id" value="<?= $item['product_id'] ?>">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="quantity" value="<?= $item['quantity'] - 1 ?>">
                    <button type="submit" class="qty-btn">−</button>
                </form>
                <span style="font-weight: 600; min-width: 20px; text-align: center;"><?= $item['quantity'] ?></span>
                <form method="POST" action="cart_action.php" style="display:inline;">
                    <input type="hidden" name="product_id" value="<?= $item['product_id'] ?>">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="quantity" value="<?= $item['quantity'] + 1 ?>">
                    <button type="submit" class="qty-btn">+</button>
                </form>
            </div>
            <div style="font-weight: 700; color: #1b4332; min-width: 80px; text-align: right;">
                ₹<?= number_format($item['price'] * $item['quantity'], 2) ?>
            </div>
            <form method="POST" action="cart_action.php">
                <input type="hidden" name="product_id" value="<?= $item['product_id'] ?>">
                <input type="hidden" name="action" value="remove">
                <button type="submit" class="btn btn-danger btn-sm">✕</button>
            </form>
        </div>
        <?php endforeach; ?>

        <div class="cart-summary">
            <h3>Order Summary</h3>
            <div class="summary-row"><span>Subtotal</span><span>₹<?= number_format($subtotal, 2) ?></span></div>
            <div class="summary-row"><span>Delivery</span><span><?= $delivery == 0 ? '<span style="color:#52b788;">FREE</span>' : '₹'.$delivery ?></span></div>
            <?php if ($delivery > 0): ?>
            <div class="summary-row" style="font-size: 0.8rem; color: #52b788;"><span>Add ₹<?= 500 - $subtotal ?> more for free delivery!</span></div>
            <?php endif; ?>
            <div class="summary-row total"><span>Total</span><span>₹<?= number_format($total, 2) ?></span></div>
            <a href="payment.php" class="btn btn-primary" style="width: 100%; text-align: center; margin-top: 1rem; display: block;">Proceed to Payment 💳</a>
            <a href="products.php" style="display: block; text-align: center; margin-top: 0.8rem; color: #6c757d; font-size: 0.88rem;">← Continue Shopping</a>
        </div>
    </div>
    <?php endif; ?>
</section>

</body>
</html>
