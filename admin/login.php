<?php
session_start();

if (isset($_SESSION['admin'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Simple hardcoded admin credentials
    // Change these before deploying!
    $admin_user = 'admin';
    $admin_pass = 'greengroove@admin';

    if ($_POST['username'] === $admin_user && $_POST['password'] === $admin_pass) {
        $_SESSION['admin'] = true;
        header('Location: index.php');
        exit;
    } else {
        $error = 'Invalid credentials.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login – Green Groove</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body style="background: #f0f7f4;">

<div class="form-container" style="margin-top: 100px;">
    <h2 class="form-title">🌿 Admin Login</h2>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" placeholder="admin" required autofocus>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="••••••••" required>
        </div>
        <button type="submit" class="btn btn-primary form-btn">Login to Admin</button>
    </form>

    <div class="form-link">
        <a href="../index.php">← Back to store</a>
    </div>
</div>

</body>
</html>
