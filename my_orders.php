<?php require 'header.php'; ?>

<?php
requireLogin();
$user_id = $_SESSION['user_id'];
?>

<div class="header-content" style="margin-bottom: 2rem;">
    <h1>My Orders</h1>
</div>

<?php
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll();
?>

<?php if (count($orders) > 0): ?>
    <div style="background: white; border: 1px solid #e2e8f0; border-radius: 0.5rem; overflow: hidden;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f8fafc; text-align: left;">
                    <th style="padding: 1rem; border-bottom: 1px solid #e2e8f0;">Order #</th>
                    <th style="padding: 1rem; border-bottom: 1px solid #e2e8f0;">Date</th>
                    <th style="padding: 1rem; border-bottom: 1px solid #e2e8f0;">Total</th>
                    <th style="padding: 1rem; border-bottom: 1px solid #e2e8f0;">Status</th>
                    <th style="padding: 1rem; border-bottom: 1px solid #e2e8f0;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td style="padding: 1rem; border-bottom: 1px solid #e2e8f0;">#
                            <?php echo $order['id']; ?>
                        </td>
                        <td style="padding: 1rem; border-bottom: 1px solid #e2e8f0;">
                            <?php echo date('M j, Y', strtotime($order['created_at'])); ?>
                        </td>
                        <td style="padding: 1rem; border-bottom: 1px solid #e2e8f0; font-weight: 600;">
                            <?php echo format_currency($order['total_amount']); ?>
                        </td>
                        <td style="padding: 1rem; border-bottom: 1px solid #e2e8f0;">
                            <span
                                style="padding: 0.25rem 0.5rem; border-radius: 999px; font-size: 0.75rem; font-weight: 600; background: #e2e8f0;">
                                <?php echo ucfirst($order['status']); ?>
                            </span>
                        </td>
                        <td style="padding: 1rem; border-bottom: 1px solid #e2e8f0;">
                            <a href="view_order.php?id=<?php echo $order['id']; ?>" class="btn btn-outline btn-sm">View
                                Details</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <div style="text-align: center; padding: 4rem; background: white; border-radius: 1rem; border: 1px solid #e2e8f0;">
        <h2 style="margin-bottom: 1rem;">No orders yet</h2>
        <p style="color: #64748b; margin-bottom: 2rem;">You haven't placed any orders yet.</p>
        <a href="shop.php" class="btn btn-primary">Start Shopping</a>
    </div>
<?php endif; ?>

<?php require 'footer.php'; ?>