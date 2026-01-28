<?php require 'header.php'; ?>

<?php
requireLogin();

if (!isset($_GET['id'])) {
    redirect('my_orders.php');
}

$order_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Fetch Order (Ensure it belongs to user)
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$order_id, $user_id]);
$order = $stmt->fetch();

if (!$order) {
    echo "<div class='container' style='padding: 2rem;'><div class='alert alert-error'>Order not found or access denied.</div></div>";
    require 'footer.php';
    exit;
}

// Fetch Order Items
$stmt_items = $pdo->prepare("SELECT oi.*, p.name, p.image FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
$stmt_items->execute([$order_id]);
$items = $stmt_items->fetchAll();
?>

<div class="header-content" style="margin-bottom: 2rem;">
    <h1>Order #
        <?php echo $order['id']; ?>
    </h1>
    <a href="my_orders.php" class="btn btn-outline">Back to My Orders</a>
</div>

<div
    style="background: white; border: 1px solid #e2e8f0; border-radius: 0.5rem; overflow: hidden; margin-bottom: 2rem;">
    <div
        style="padding: 1.5rem; border-bottom: 1px solid #e2e8f0; background: #f8fafc; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <strong>Placed on:</strong>
            <?php echo date('F j, Y', strtotime($order['created_at'])); ?>
        </div>
        <div>
            <strong>Status:</strong>
            <span
                style="padding: 0.25rem 0.5rem; border-radius: 999px; font-size: 0.875rem; font-weight: 600; background: #e2e8f0;">
                <?php echo ucfirst($order['status']); ?>
            </span>
        </div>
    </div>

    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="text-align: left; border-bottom: 1px solid #e2e8f0;">
                <th style="padding: 1rem;">Product</th>
                <th style="padding: 1rem;">Price</th>
                <th style="padding: 1rem;">Qty</th>
                <th style="padding: 1rem;">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td
                        style="padding: 1rem; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; gap: 1rem;">
                        <?php if ($item['image']): ?>
                            <img src="uploads/<?php echo htmlspecialchars($item['image']); ?>"
                                style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                        <?php else: ?>
                            <div style="width: 50px; height: 50px; background: #e2e8f0; border-radius: 4px;"></div>
                        <?php endif; ?>
                        <?php echo htmlspecialchars($item['name']); ?>
                    </td>
                    <td style="padding: 1rem; border-bottom: 1px solid #e2e8f0;">
                        <?php echo format_currency($item['price']); ?>
                    </td>
                    <td style="padding: 1rem; border-bottom: 1px solid #e2e8f0;">
                        <?php echo $item['quantity']; ?>
                    </td>
                    <td style="padding: 1rem; border-bottom: 1px solid #e2e8f0; font-weight: 600;">
                        <?php echo format_currency($item['price'] * $item['quantity']); ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" style="padding: 1rem; text-align: right;"><strong>Subtotal:</strong></td>
                <td style="padding: 1rem;">
                    <?php echo format_currency($order['total_amount']); ?>
                </td>
            </tr>
            <tr style="background: #f8fafc;">
                <td colspan="3" style="padding: 1rem; text-align: right; font-weight: 700;">Grand Total:</td>
                <td style="padding: 1rem; font-weight: 700; color: var(--primary); font-size: 1.2rem;">
                    <?php echo format_currency($order['total_amount']); ?>
                </td>
            </tr>
        </tfoot>
    </table>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
    <div style="background: white; border: 1px solid #e2e8f0; border-radius: 0.5rem; padding: 1.5rem;">
        <h3 style="margin-top: 0; margin-bottom: 1rem;">Payment Information</h3>
        <p><strong>Method:</strong>
            <?php echo ucfirst(str_replace('_', ' ', $order['payment_method'])); ?>
        </p>
        <p><strong>Total Paid:</strong>
            <?php echo format_currency($order['total_amount']); ?>
        </p>
    </div>
    <div style="background: white; border: 1px solid #e2e8f0; border-radius: 0.5rem; padding: 1.5rem;">
        <h3 style="margin-top: 0; margin-bottom: 1rem;">Shipping Details</h3>
        <p><strong>Customer:</strong>
            <?php echo htmlspecialchars($_SESSION['user_name']); ?>
        </p>
        <p><strong>Address:</strong> 123 Main St, City, Country (Simulated)</p>
    </div>
</div>

<?php require 'footer.php'; ?>