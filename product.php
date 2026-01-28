<?php require 'header.php'; ?>

<?php
if (!isset($_GET['id'])) {
    redirect('shop.php');
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    redirect('shop.php');
}
?>

<div style="background: white; border-radius: 1rem; border: 1px solid #e2e8f0; overflow: hidden; margin-top: 2rem;">
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0;">
        <div
            style="background: #f8fafc; display: flex; align-items: center; justify-content: center; min-height: 400px; border-right: 1px solid #e2e8f0;">
            <?php if ($product['image']): ?>
                <img src="uploads/<?php echo htmlspecialchars($product['image']); ?>"
                    alt="<?php echo htmlspecialchars($product['name']); ?>"
                    style="max-width: 100%; max-height: 400px; object-fit: contain;">
            <?php else: ?>
                <div style="color: #94a3b8; font-size: 1.25rem;">No Image Available</div>
            <?php endif; ?>
        </div>

        <div style="padding: 3rem;">
            <div
                style="font-size: 0.9rem; color: #64748b; font-weight: 600; text-transform: uppercase; margin-bottom: 0.5rem;">
                <?php echo htmlspecialchars($product['category_name'] ?? 'Other'); ?>
            </div>

            <h1 style="font-size: 2.5rem; margin: 0 0 1rem 0; line-height: 1.1;">
                <?php echo htmlspecialchars($product['name']); ?>
            </h1>

            <div style="font-size: 2rem; font-weight: 700; color: #2563eb; margin-bottom: 2rem;">
                <?php echo format_currency($product['price']); ?>
            </div>

            <div style="line-height: 1.8; color: #334155; margin-bottom: 2rem;">
                <?php echo nl2br(htmlspecialchars($product['description'])); ?>
            </div>

            <div style="display: flex; gap: 1rem; align-items: center; margin-bottom: 2rem;">
                <?php if ($product['stock'] > 0): ?>
                    <span
                        style="color: #166534; background: #dcfce7; padding: 0.25rem 0.75rem; border-radius: 999px; font-weight: 600; font-size: 0.875rem;">In
                        Stock (
                        <?php echo $product['stock']; ?>)
                    </span>
                <?php else: ?>
                    <span
                        style="color: #991b1b; background: #fee2e2; padding: 0.25rem 0.75rem; border-radius: 999px; font-weight: 600; font-size: 0.875rem;">Out
                        of Stock</span>
                <?php endif; ?>
            </div>

            <div style="display: flex; gap: 1rem;">
                <a href="cart.php?action=add&id=<?php echo $product['id']; ?>" class="btn btn-primary btn-block"
                    style="padding: 1rem; font-size: 1.1rem;">
                    Add to Cart
                </a>
            </div>
        </div>
    </div>
</div>

<?php require 'footer.php'; ?>