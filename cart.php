<?php require 'header.php'; ?>

<?php
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle Actions
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    $id = $_GET['id'] ?? null;

    if ($action == 'add' && $id) {
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]++;
        } else {
            $_SESSION['cart'][$id] = 1;
        }
        redirect('cart.php');
    }

    if ($action == 'remove' && $id) {
        unset($_SESSION['cart'][$id]);
        redirect('cart.php');
    }

    if ($action == 'clear') {
        $_SESSION['cart'] = [];
        redirect('cart.php');
    }
}

// Update Quantities
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    foreach ($_POST['qty'] as $id => $qty) {
        if ($qty > 0) {
            $_SESSION['cart'][$id] = $qty;
        } else {
            unset($_SESSION['cart'][$id]);
        }
    }
    redirect('cart.php');
}

// Fetch Cart Products
$products_in_cart = [];
$total_price = 0;

if (!empty($_SESSION['cart'])) {
    $ids = implode(',', array_keys($_SESSION['cart']));
    $stmt = $pdo->query("SELECT * FROM products WHERE id IN ($ids)");
    $products_in_cart = $stmt->fetchAll();
}
?>

<div class="header-content" style="margin-bottom: 2rem;">
    <h1>Shopping Cart</h1>
    <?php if (!empty($products_in_cart)): ?>
        <a href="?action=clear" class="btn btn-outline btn-sm">Clear Cart</a>
    <?php endif; ?>
</div>

<?php if (empty($products_in_cart)): ?>
    <div style="text-align: center; padding: 4rem; background: white; border-radius: 1rem; border: 1px solid #e2e8f0;">
        <div style="font-size: 3rem; margin-bottom: 1rem;">&#128722;</div>
        <h2 style="margin-bottom: 1rem;">Your cart is empty</h2>
        <p style="color: #64748b; margin-bottom: 2rem;">Looks like you haven't added anything yet.</p>
        <a href="shop.php" class="btn btn-primary">Start Shopping</a>
    </div>
<?php else: ?>
    <form method="POST">
        <div
            style="background: white; border: 1px solid #e2e8f0; border-radius: 0.5rem; overflow: hidden; margin-bottom: 2rem;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f8fafc; text-align: left;">
                        <th style="padding: 1rem;">Product</th>
                        <th style="padding: 1rem;">Price</th>
                        <th style="padding: 1rem;">Quantity</th>
                        <th style="padding: 1rem;">Total</th>
                        <th style="padding: 1rem;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products_in_cart as $product):
                        $qty = $_SESSION['cart'][$product['id']];
                        $line_total = $product['price'] * $qty;
                        $total_price += $line_total;
                        ?>
                        <tr>
                            <td style="padding: 1rem; border-bottom: 1px solid #e2e8f0;">
                                <div style="display: flex; align-items: center; gap: 1rem;">
                                    <?php if ($product['image']): ?>
                                        <img src="uploads/<?php echo htmlspecialchars($product['image']); ?>"
                                            style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                                    <?php else: ?>
                                        <div style="width: 50px; height: 50px; background: #e2e8f0; border-radius: 4px;"></div>
                                    <?php endif; ?>
                                    <a href="product.php?id=<?php echo $product['id']; ?>" style="font-weight: 500;">
                                        <?php echo htmlspecialchars($product['name']); ?>
                                    </a>
                                </div>
                            </td>
                            <td style="padding: 1rem; border-bottom: 1px solid #e2e8f0;">
                                <?php echo format_currency($product['price']); ?>
                            </td>
                            <td style="padding: 1rem; border-bottom: 1px solid #e2e8f0;">
                                <input type="number" name="qty[<?php echo $product['id']; ?>]" value="<?php echo $qty; ?>"
                                    min="1" style="width: 70px; padding: 0.25rem;">
                            </td>
                            <td style="padding: 1rem; border-bottom: 1px solid #e2e8f0; font-weight: 600;">
                                <?php echo format_currency($line_total); ?>
                            </td>
                            <td style="padding: 1rem; border-bottom: 1px solid #e2e8f0;">
                                <a href="?action=remove&id=<?php echo $product['id']; ?>"
                                    style="color: #ef4444; font-size: 0.9rem;">Remove</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 2rem;">
            <button type="submit" name="update_cart" class="btn btn-outline">Update Cart</button>

            <div
                style="background: white; border: 1px solid #e2e8f0; border-radius: 0.5rem; padding: 1.5rem; width: 350px;">
                <h3 style="margin-top: 0; margin-bottom: 1rem; border-bottom: 1px solid #e2e8f0; padding-bottom: 1rem;">
                    Order Summary</h3>
                <div
                    style="display: flex; justify-content: space-between; margin-bottom: 1rem; font-size: 1.1rem; font-weight: 700;">
                    <span>Total</span>
                    <span>
                        <?php echo format_currency($total_price); ?>
                    </span>
                </div>
                <a href="checkout.php" class="btn btn-primary btn-block" style="padding: 1rem;">Proceed to Checkout</a>
            </div>
        </div>
    </form>
<?php endif; ?>

<?php require 'footer.php'; ?>