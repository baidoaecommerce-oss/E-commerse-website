<?php require 'header.php'; ?>

<!-- Hero Section -->
<!-- <div
    style="background: linear-gradient(to right, #2563eb, #1e40af); color: white; padding: 4rem 2rem; border-radius: 1rem; text-align: center; margin-bottom: 3rem;">
    <h1 style="font-size: 3rem; margin-bottom: 1rem;">Welcome to Baido Online Shoping</h1>
    <p style="font-size: 1.25rem; margin-bottom: 2rem; opacity: 0.9;">Discover the latest trends in electronics,
        fashion, and more.</p>
    <a href="shop.php" class="btn active"
        style="background: white; color: #2563eb; padding: 0.75rem 2rem; font-weight: 600;">Shop Now</a>
</div> -->



<style>
    .hero-container {
        position: relative;
        width: 100%;
        height: 480px;
        overflow: hidden;
        border-radius: 1.5rem;
        margin-bottom: 3rem;
        background: linear-gradient(to right, #2563eb, #1e40af);
        font-family: 'Inter', sans-serif;
    }

    .slider {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }

    .slide-item {
        position: absolute;
        width: 100%;
        height: 100%;
        background-size: cover;
        background-position: center;
        opacity: 0;
        background-blend-mode: multiply;
        background-color: #2563eb; 
        /* Wadarta waqtiga: 20 ilbiriqsi (5 sawir * 4s) */
        animation: fadeAnimation 20s infinite;
    }

    /* Shanta Sawir */
    .slide-item:nth-child(1) { 
        background-image: url('https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?q=80&w=1000'); 
        animation-delay: 0s; 
    }
    .slide-item:nth-child(2) { 
        background-image: url('https://images.unsplash.com/photo-1441986300917-64674bd600d8?q=80&w=1000'); 
        animation-delay: 4s; 
    }
    .slide-item:nth-child(3) { 
        background-image: url('https://images.unsplash.com/photo-1483985988355-763728e1935b?q=80&w=1000'); 
        animation-delay: 8s; 
    }
    .slide-item:nth-child(4) { 
        background-image: url('https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?q=80&w=1000'); 
        animation-delay: 12s; 
    }
    .slide-item:nth-child(5) { 
        background-image: url('https://images.unsplash.com/photo-1523275335684-37898b6baf30?q=80&w=1000'); 
        animation-delay: 16s; 
    }

    /* Animation-ka loo habeeyay 5 sawir (100% / 5 = 20% kasta) */
    @keyframes fadeAnimation {
        0% { opacity: 0; transform: scale(1.1); }
        5% { opacity: 0.6; } /* Soo muuqasho */
        20% { opacity: 0.6; } /* Joogitaan */
        25% { opacity: 0; }  /* Dhumid */
        100% { opacity: 0; }
    }

    .content-layer {
        position: relative;
        z-index: 10;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: white;
        padding: 2rem;
        text-shadow: 0px 2px 10px rgba(0,0,0,0.3);
    }
</style>

<div class="hero-container">
    <div class="slider">
        <div class="slide-item"></div>
        <div class="slide-item"></div>
        <div class="slide-item"></div>
        <div class="slide-item"></div>
        <div class="slide-item"></div>
    </div>

    <div class="content-layer">
        <h1 style="font-size: 3.5rem; margin-bottom: 1rem; font-weight: 800;">Welcome to Baido Online Shopping</h1>
        <p style="font-size: 1.3rem; margin-bottom: 2.5rem; max-width: 700px; opacity: 0.95;">
            Discover the latest trends in electronics, fashion, and more with secure local payments.
        </p>
        
        <a href="shop.php" style="background: white; color: #1e40af; padding: 1rem 3rem; font-weight: 700; text-decoration: none; border-radius: 50px; font-size: 1.1rem; transition: 0.3s; box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
           Shop Now
        </a>
    </div>
</div>
<!-- Featured Products -->
<h2 style="font-size: 1.75rem; border-bottom: 2px solid #e2e8f0; padding-bottom: 0.5rem; margin-bottom: 2rem;">Featured
    Products</h2>

<div class="product-grid">
    <?php
    $stmt = $pdo->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC LIMIT 4");
    while ($row = $stmt->fetch()):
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
    <?php endwhile; ?>
</div>

<div style="text-align: center; margin-top: 3rem;">
    <a href="shop.php" class="btn btn-outline">View All Products</a>
</div>

<?php require 'footer.php'; ?>