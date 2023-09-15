<?php
require_once '../config.php';

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

$success = '';
$error   = '';

// Add product
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $name     = $conn->real_escape_string(trim($_POST['name']));
    $desc     = $conn->real_escape_string(trim($_POST['description']));
    $price    = (float)$_POST['price'];
    $stock    = (int)$_POST['stock'];
    $cat_id   = (int)$_POST['category_id'];
    $eco      = $conn->real_escape_string(trim($_POST['eco_badge']));

    if (!$name || !$price || !$cat_id) {
        $error = 'Name, price and category are required.';
    } else {
        $conn->query("INSERT INTO products (name, description, price, stock, category_id, eco_badge) VALUES ('$name','$desc',$price,$stock,$cat_id,'$eco')");
        $success = 'Product added successfully!';
    }
}

// Delete product
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM products WHERE id=$id");
    header('Location: products.php?deleted=1');
    exit;
}

if (isset($_GET['deleted'])) $success = 'Product deleted.';

$products   = $conn->query("SELECT p.*, c.name as cat FROM products p JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC")->fetch_all(MYSQLI_ASSOC);
$categories = $conn->query("SELECT * FROM categories")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products – Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="admin-layout">
    <aside class="sidebar">
        <div class="sidebar-logo">🌿 Green <span>Groove</span><br><small style="font-size:0.7rem; opacity:0.7;">Admin Panel</small></div>
        <ul class="sidebar-menu">
            <li><a href="index.php">📊 Dashboard</a></li>
            <li><a href="products.php" class="active">🛒 Products</a></li>
            <li><a href="orders.php">📦 Orders</a></li>
            <li><a href="users.php">👤 Users</a></li>
            <li><a href="../index.php" target="_blank">🌐 View Site</a></li>
            <li><a href="logout.php" style="color: #f4845f;">🚪 Logout</a></li>
        </ul>
    </aside>

    <main class="admin-content">
        <div class="admin-header">
            <h1>🛒 Products</h1>
            <button class="btn btn-primary btn-sm" onclick="document.getElementById('add-form').style.display=document.getElementById('add-form').style.display==='none'?'block':'none'">+ Add Product</button>
        </div>

        <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>

        <!-- Add Product Form -->
        <div id="add-form" style="display:none; background: white; padding: 1.5rem; border-radius: 12px; box-shadow: 0 2px 15px rgba(0,0,0,0.08); margin-bottom: 1.5rem;">
            <h3 style="margin-bottom: 1rem; color: #1b4332;">Add New Product</h3>
            <form method="POST">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label>Product Name *</label>
                        <input type="text" name="name" placeholder="e.g. Organic Tomatoes (500g)" required>
                    </div>
                    <div class="form-group">
                        <label>Category *</label>
                        <select name="category_id" required>
                            <option value="">Select category</option>
                            <?php foreach ($categories as $c): ?>
                            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Price (₹) *</label>
                        <input type="number" name="price" step="0.01" min="0" placeholder="0.00" required>
                    </div>
                    <div class="form-group">
                        <label>Stock Quantity</label>
                        <input type="number" name="stock" min="0" placeholder="50" value="50">
                    </div>
                    <div class="form-group">
                        <label>Eco Badge</label>
                        <input type="text" name="eco_badge" placeholder="e.g. 100% Organic">
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <input type="text" name="description" placeholder="Short product description">
                    </div>
                </div>
                <button type="submit" name="add_product" class="btn btn-primary">Add Product</button>
                <button type="button" class="btn" style="background: #f0f0f0; color: #555;" onclick="document.getElementById('add-form').style.display='none'">Cancel</button>
            </form>
        </div>

        <!-- Products Table -->
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Eco Badge</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                <tr>
                    <td><?= $p['id'] ?></td>
                    <td><strong><?= htmlspecialchars($p['name']) ?></strong></td>
                    <td><?= htmlspecialchars($p['cat']) ?></td>
                    <td>₹<?= number_format($p['price'], 2) ?></td>
                    <td><?= $p['stock'] ?></td>
                    <td><span class="badge badge-green"><?= htmlspecialchars($p['eco_badge']) ?></span></td>
                    <td>
                        <a href="?delete=<?= $p['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this product?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>
</div>
</body>
</html>
