<?php require 'header.php'; ?>

<?php
requireLogin();

if (empty($_SESSION['cart'])) {
    redirect('cart.php');
}

// Calculate Total
$total_amount = 0;
$ids = implode(',', array_keys($_SESSION['cart']));
$stmt = $pdo->query("SELECT * FROM products WHERE id IN ($ids)");
$products_in_cart = $stmt->fetchAll(PDO::FETCH_ASSOC); // Fetch as associative array

foreach ($products_in_cart as $product) {
    $total_amount += $product['price'] * $_SESSION['cart'][$product['id']];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Create Order
    try {
        $pdo->beginTransaction();

        $payment_method = $_POST['payment'] ?? 'cod';
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, status, payment_method) VALUES (?, ?, 'pending', ?)");
        $stmt->execute([$_SESSION['user_id'], $total_amount, $payment_method]);
        $order_id = $pdo->lastInsertId();

        // 2. Add Order Items
        $stmt_item = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");

        foreach ($products_in_cart as $product) {
            $qty = $_SESSION['cart'][$product['id']];
            $stmt_item->execute([$order_id, $product['id'], $qty, $product['price']]);
        }

        $pdo->commit();

        // Clear Cart
        $_SESSION['cart'] = [];

        // Redirect to Success
        redirect("checkout.php?success=$order_id");

    } catch (PDOException $e) {
        $pdo->rollBack();
        $error = "Order failed: " . $e->getMessage();
    }
}

if (isset($_GET['success'])) {
    ?>
    <div style="text-align: center; padding: 4rem; max-width: 600px; margin: 0 auto;">
        <div style="font-size: 4rem; color: #10b981; margin-bottom: 1rem;">&#10003;</div>
        <h1 style="margin-bottom: 1rem;">Order Placed Successfully!</h1>
        <p style="color: #64748b; margin-bottom: 2rem;">Thank you for your purchase. Your order ID is #
            <?php echo htmlspecialchars($_GET['success']); ?>.
        </p>
        <a href="index.php" class="btn btn-primary">Continue Shopping</a>
    </div>
    <?php
    require 'footer.php';
    exit();
}
?>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem; max-width: 1000px; margin: 0 auto;">
    <div class="form-container" style="margin: 0; max-width: none;">
        <h2 style="margin-bottom: 2rem;">Checkout</h2>

        <?php if (isset($error)): ?>
            <div class="alert alert-error">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <h3>Shipping Information</h3>
            <!-- Assuming address is pulled from user profile or entered here (simplified for now) -->
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" value="<?php echo htmlspecialchars($_SESSION['user_name']); ?>" disabled
                    style="background: #f1f5f9;">
            </div>
            <div class="form-group">
                <label>Shipping Address (Simulated)</label>
                <textarea rows="3" disabled style="background: #f1f5f9;">123 Main St, City, Country</textarea>
            </div>

            <h3 style="margin-top: 2rem;">Payment Method</h3>
            <div
                style="border: 1px solid #e2e8f0; border-radius: 0.5rem; padding: 1rem; margin-bottom: 2rem; display: flex; flex-direction: column; gap: 0.5rem;">
                <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                    <input type="radio" name="payment" value="cod" checked>
                    Cash on Delivery
                </label>
                <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                    <input type="radio" name="payment" value="credit_card">
                    Credit Card (Visa/Mastercard)
                </label>
                <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                    <input type="radio" name="payment" value="bank_transfer">
                    Direct Bank Transfer
                </label>
            </div>

            <button type="submit" class="btn btn-primary btn-block" style="padding: 1rem; font-size: 1.1rem;">Place
                Order</button>
        </form>
    </div>

    <div
        style="background: white; border: 1px solid #e2e8f0; border-radius: 0.5rem; padding: 1.5rem; height: fit-content;">
        <h3 style="margin-top: 0; margin-bottom: 1rem; border-bottom: 1px solid #e2e8f0; padding-bottom: 1rem;">Order
            Summary</h3>

        <?php foreach ($products_in_cart as $product):
            $qty = $_SESSION['cart'][$product['id']];
            ?>
            <div style="display: flex; justify-content: space-between; margin-bottom: 1rem; font-size: 0.95rem;">
                <div>
                    <?php echo htmlspecialchars($product['name']); ?> <span style="color: #64748b;">x
                        <?php echo $qty; ?>
                    </span>
                </div>
                <div>
                    <?php echo format_currency($product['price'] * $qty); ?>
                </div>
            </div>
        <?php endforeach; ?>

        <div
            style="border-top: 2px solid #e2e8f0; margin-top: 1rem; padding-top: 1rem; display: flex; justify-content: space-between; font-weight: 700; font-size: 1.2rem;">
            <span>Total</span>
            <span>
                <?php echo format_currency($total_amount); ?>
            </span>
        </div>
    </div>
</div>

<?php require 'footer.php'; ?>