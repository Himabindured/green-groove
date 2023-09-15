<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$uid = $_SESSION['user_id'];
$items = $conn->query("
    SELECT c.quantity, p.price, p.name FROM cart c
    JOIN products p ON c.product_id = p.id WHERE c.user_id = $uid
")->fetch_all(MYSQLI_ASSOC);

if (empty($items)) {
    header('Location: cart.php');
    exit;
}

$subtotal = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $items));
$delivery = $subtotal > 499 ? 0 : 49;
$total    = $subtotal + $delivery;

$order_placed = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address = trim($conn->real_escape_string($_POST['address'] ?? ''));
    $method  = $_POST['payment_method'] ?? '';

    if (!$address || !$method) {
        $error = 'Please fill in all fields.';
    } else {
        // Create order
        $conn->query("INSERT INTO orders (user_id, total, status, address) VALUES ($uid, $total, 'confirmed', '$address')");
        $order_id = $conn->insert_id;

        foreach ($items as $item) {
            $price = $item['price'];
            $qty   = $item['quantity'];
            $conn->query("INSERT INTO order_items (order_id, product_id, quantity, price)
                SELECT $order_id, p.id, $qty, $price FROM products p WHERE p.name = '{$item['name']}'");
        }

        // Clear cart
        $conn->query("DELETE FROM cart WHERE user_id=$uid");
        $order_placed = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment – Green Groove</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .payment-method { display: none; margin-top: 1rem; }
        .payment-method.active { display: block; }
        .method-tabs { display: flex; gap: 0; margin-bottom: 0; border-radius: 8px; overflow: hidden; border: 1.5px solid #e0e0e0; }
        .method-tab { flex: 1; padding: 10px; text-align: center; cursor: pointer; font-size: 0.88rem; background: #f9f9f9; border: none; font-weight: 500; transition: all 0.2s; }
        .method-tab.active { background: #2d6a4f; color: white; }
        .success-box { text-align: center; padding: 3rem 2rem; }
        .success-icon { font-size: 4rem; margin-bottom: 1rem; }
    </style>
</head>
<body>

<nav class="navbar">
    <a href="index.php" class="logo">🌿 Green <span>Groove</span></a>
    <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="cart.php">← Back to Cart</a></li>
    </ul>
</nav>

<section class="section">
    <?php if ($order_placed): ?>
    <div class="payment-container">
        <div class="payment-card">
            <div class="success-box">
                <div class="success-icon">✅</div>
                <h2 style="color: #1b4332; margin-bottom: 0.5rem;">Order Confirmed!</h2>
                <p style="color: #6c757d; margin-bottom: 1.5rem;">Thank you for shopping with Green Groove. Your organic products are on the way! 🌿</p>
                <p style="font-size: 0.9rem; color: #6c757d; margin-bottom: 2rem;">Total paid: <strong style="color: #1b4332;">₹<?= number_format($total, 2) ?></strong></p>
                <a href="products.php" class="btn btn-primary">Continue Shopping</a>
            </div>
        </div>
    </div>
    <?php else: ?>

    <h2 class="section-title">Secure Checkout 💳</h2>
    <p class="section-sub">Almost there! Complete your payment</p>

    <?php if ($error): ?>
        <div class="alert alert-error" style="max-width: 600px; margin: 0 auto 1rem;"><?= $error ?></div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 1fr 340px; gap: 1.5rem; max-width: 960px; margin: 0 auto; align-items: start;">

        <form method="POST">
            <!-- Delivery Address -->
            <div class="payment-card">
                <h3>📍 Delivery Address</h3>
                <div class="form-group">
                    <label>Full Address</label>
                    <textarea name="address" rows="3" placeholder="House no., Street, Area, City, Pincode" required style="width:100%; padding: 11px 14px; border: 1.5px solid #e0e0e0; border-radius: 8px; font-size: 0.95rem; outline: none; resize: vertical;"><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea>
                </div>
            </div>

            <!-- Payment Method -->
            <div class="payment-card">
                <h3>💳 Payment Method</h3>
                <div class="method-tabs">
                    <button type="button" class="method-tab active" onclick="showTab('card')">💳 Card</button>
                    <button type="button" class="method-tab" onclick="showTab('upi')">📱 UPI</button>
                    <button type="button" class="method-tab" onclick="showTab('cod')">💵 Cash</button>
                </div>

                <input type="hidden" name="payment_method" id="payment_method" value="card">

                <!-- Card -->
                <div class="payment-method active" id="tab-card">
                    <div class="card-icons">
                        <span class="card-icon">VISA</span>
                        <span class="card-icon">MC</span>
                        <span class="card-icon">RuPay</span>
                    </div>
                    <div class="form-group">
                        <label>Card Number</label>
                        <input type="text" placeholder="1234  5678  9012  3456" maxlength="19" oninput="formatCard(this)">
                    </div>
                    <div class="card-row">
                        <div class="form-group">
                            <label>Expiry</label>
                            <input type="text" placeholder="MM / YY" maxlength="7">
                        </div>
                        <div class="form-group">
                            <label>CVV</label>
                            <input type="password" placeholder="•••" maxlength="3">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Cardholder Name</label>
                        <input type="text" placeholder="Name on card">
                    </div>
                </div>

                <!-- UPI -->
                <div class="payment-method" id="tab-upi">
                    <div class="form-group" style="margin-top: 1rem;">
                        <label>UPI ID</label>
                        <input type="text" placeholder="yourname@upi">
                    </div>
                    <p style="font-size: 0.82rem; color: #6c757d;">You'll receive a payment request on your UPI app</p>
                </div>

                <!-- COD -->
                <div class="payment-method" id="tab-cod">
                    <div style="padding: 1.5rem; background: #f9fafb; border-radius: 8px; margin-top: 1rem; text-align: center;">
                        <div style="font-size: 2rem; margin-bottom: 0.5rem;">💵</div>
                        <p style="font-size: 0.9rem; color: #6c757d;">Pay with cash when your order is delivered. No extra charges.</p>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 15px; font-size: 1rem; border-radius: 12px;">
                🔒 Place Order – ₹<?= number_format($total, 2) ?>
            </button>
        </form>

        <!-- Order Summary -->
        <div>
            <div class="payment-card">
                <h3>🧾 Order Summary</h3>
                <?php foreach ($items as $item): ?>
                <div style="display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #f0f0f0; font-size: 0.88rem;">
                    <span><?= htmlspecialchars($item['name']) ?> × <?= $item['quantity'] ?></span>
                    <span style="font-weight: 600;">₹<?= number_format($item['price'] * $item['quantity'], 2) ?></span>
                </div>
                <?php endforeach; ?>
                <div class="summary-row" style="margin-top: 0.8rem;"><span>Subtotal</span><span>₹<?= number_format($subtotal, 2) ?></span></div>
                <div class="summary-row"><span>Delivery</span><span><?= $delivery == 0 ? '<span style="color:#52b788;">FREE</span>' : '₹'.$delivery ?></span></div>
                <div class="summary-row total"><span>Total</span><span>₹<?= number_format($total, 2) ?></span></div>
            </div>
            <div style="text-align: center; font-size: 0.8rem; color: #6c757d; margin-top: 1rem;">
                🔒 Secured by SSL encryption<br>Your data is safe with us
            </div>
        </div>
    </div>
    <?php endif; ?>
</section>

<script>
function showTab(tab) {
    document.querySelectorAll('.payment-method').forEach(el => el.classList.remove('active'));
    document.querySelectorAll('.method-tab').forEach(el => el.classList.remove('active'));
    document.getElementById('tab-' + tab).classList.add('active');
    event.target.classList.add('active');
    document.getElementById('payment_method').value = tab;
}

function formatCard(input) {
    let v = input.value.replace(/\D/g, '').substring(0, 16);
    input.value = v.replace(/(.{4})/g, '$1  ').trim();
}
</script>

</body>
</html>
