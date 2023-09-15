<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$uid = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action     = $_POST['action'] ?? '';
    $product_id = (int)($_POST['product_id'] ?? 0);
    $redirect   = $_POST['redirect'] ?? 'cart.php';

    if ($action === 'add' && $product_id) {
        $check = $conn->query("SELECT id, quantity FROM cart WHERE user_id=$uid AND product_id=$product_id");
        if ($check->num_rows > 0) {
            $row = $check->fetch_assoc();
            $conn->query("UPDATE cart SET quantity=quantity+1 WHERE id={$row['id']}");
        } else {
            $conn->query("INSERT INTO cart (user_id, product_id, quantity) VALUES ($uid, $product_id, 1)");
        }
        header("Location: $redirect");
        exit;
    }

    if ($action === 'remove' && $product_id) {
        $conn->query("DELETE FROM cart WHERE user_id=$uid AND product_id=$product_id");
        header('Location: cart.php');
        exit;
    }

    if ($action === 'update' && $product_id) {
        $qty = (int)$_POST['quantity'];
        if ($qty <= 0) {
            $conn->query("DELETE FROM cart WHERE user_id=$uid AND product_id=$product_id");
        } else {
            $conn->query("UPDATE cart SET quantity=$qty WHERE user_id=$uid AND product_id=$product_id");
        }
        header('Location: cart.php');
        exit;
    }
}

header('Location: cart.php');
exit;
