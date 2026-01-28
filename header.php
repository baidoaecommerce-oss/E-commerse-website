<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';

// Cart count
$cart_count = 0;
if (isset($_SESSION['cart'])) {
    $cart_count = array_sum($_SESSION['cart']);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern Store</title>
    <link rel="stylesheet" href="/ecommerce_store/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>
    <header>
        <div class="container header-content">
            <a href="/ecommerce_store/index.php" class="brand">Baidoa Online Shoping</a>

            <nav class="nav-links">
                <a href="/ecommerce_store/index.php">Home</a>
                <a href="/ecommerce_store/shop.php">Shop</a>
                <a href="/ecommerce_store/shop.php?category=men">Men</a>
                <a href="/ecommerce_store/shop.php?category=women">Women</a>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="/ecommerce_store/my_orders.php">My Orders</a>
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <a href="/ecommerce_store/admin/index.php" style="color: var(--primary);">Admin Panel</a>
                    <?php endif; ?>
                    <a href="/ecommerce_store/logout.php">Logout</a>
                <?php else: ?>
                    <a href="/ecommerce_store/login.php">Login</a>
                    <a href="/ecommerce_store/register.php" class="btn btn-primary btn-sm">Register</a>
                <?php endif; ?>

                <a href="/ecommerce_store/cart.php" class="cart-icon">
                    <span>Cart</span>
                    <?php if ($cart_count > 0): ?>
                        <span class="cart-badge">
                            <?php echo $cart_count; ?>
                        </span>
                    <?php endif; ?>
                </a>
            </nav>
        </div>
    </header>

    <main class="container" style="padding-top: 2rem; padding-bottom: 4rem;">