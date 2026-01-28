<?php require 'header.php'; ?>

<div class="header-content" style="margin-bottom: 2rem;">
    <h1>Shop All</h1>

    <div style="display: flex; gap: 1rem; align-items: center;">
        <span style="font-weight: 500; color: #64748b;">Filter by:</span>
        <?php
        $cats = $pdo->query("SELECT * FROM categories")->fetchAll();
        ?>
        <select onchange="window.location.href='?category='+this.value" style="padding: 0.5rem; width: auto;">
            <option value="">All Categories</option>
            <?php foreach ($cats as $cat): ?>
                <option value="<?php echo $cat['id']; ?>" <?php echo (isset($_GET['category']) && $_GET['category'] == $cat['id']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($cat['name']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
</div>

<div class="product-grid">
    <?php
    $sql = "SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id";
    $params = [];

    if (isset($_GET['category']) && !empty($_GET['category'])) {
        $cat_input = $_GET['category'];

        // Check if numeric (ID) or string (Slug)
        if (is_numeric($cat_input)) {
            $sql .= " WHERE p.category_id = ?";
            $params[] = $cat_input;
        } else {
            // Look up ID by slug
            $stmt_cat = $pdo->prepare("SELECT id FROM categories WHERE slug = ?");
            $stmt_cat->execute([$cat_input]);
            $cat_id = $stmt_cat->fetchColumn();

            if ($cat_id) {
                $sql .= " WHERE p.category_id = ?";
                $params[] = $cat_id;
            }
        }
    }

    $sql .= " ORDER BY p.created_at DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $products = $stmt->fetchAll();

    foreach ($products as $row):
        ?>
        <div class="product-card">
            <a href="product.php?id=<?php echo $row['id']; ?>">
                <?php if ($row['image']): ?>
                    <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" class="product-image"
                        alt="<?php echo htmlspecialchars($row['name']); ?>">
                <?php else: ?>
                    <div class="product-image"
                        style="display: flex; align-items: center; justify-content: center; color: #94a3b8;">No Image</div>
                <?php endif; ?>
            </a>
            <div class="product-info">
                <div class="product-category">
                    <?php echo htmlspecialchars($row['category_name'] ?? 'Other'); ?>
                </div>
                <h3 class="product-title">
                    <a href="product.php?id=<?php echo $row['id']; ?>">
                        <?php echo htmlspecialchars($row['name']); ?>
                    </a>
                </h3>
                <div class="product-price">
                    <?php echo format_currency($row['price']); ?>
                </div>
                <a href="cart.php?action=add&id=<?php echo $row['id']; ?>" class="btn btn-primary btn-block">Add to Cart</a>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php if (count($products) == 0): ?>
    <div style="text-align: center; padding: 4rem; color: #64748b;">
        <p style="font-size: 1.25rem;">No products found in this category.</p>
        <a href="shop.php" class="btn btn-primary" style="margin-top: 1rem;">View All</a>
    </div>
<?php endif; ?>

<?php require 'footer.php'; ?>