<?php
$page_title = 'Home';
include 'includes/header.php';

// Fetch featured products
$stmt = $pdo->query("SELECT p.*, u.fullname as seller_name FROM products p JOIN users u ON p.seller_id = u.id ORDER BY p.created_at DESC LIMIT 8");
$featured_products = $stmt->fetchAll();
?>

<section class="hero" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1441986300917-64674bd600d8?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80'); background-size: cover; background-position: center; height: 400px; display: flex; align-items: center; justify-content: center; color: white; text-align: center; border-radius: 8px; margin-bottom: 40px;">
    <div class="hero-content">
        <h1 style="font-size: 3rem; margin-bottom: 20px;">Welcome to Eric E-Shopping</h1>
        <p style="font-size: 1.2rem; margin-bottom: 30px;">Discover quality products from trusted sellers.</p>
        <a href="products.php" class="btn btn-primary" style="font-size: 1.1rem; padding: 12px 30px;">Shop Now</a>
    </div>
</section>

<section class="featured-products">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h2>Featured Products</h2>
        <a href="products.php" style="color: var(--secondary-color);">View All <i class="fas fa-arrow-right"></i></a>
    </div>

    <div class="product-grid">
        <?php if ($featured_products): ?>
            <?php foreach ($featured_products as $product): ?>
                <div class="product-card">
                    <img src="uploads/products/<?php echo $product['image'] ?? 'default-product.png'; ?>" alt="<?php echo $product['product_name']; ?>" class="product-image">
                    <div class="product-info">
                        <h3><?php echo $product['product_name']; ?></h3>
                        <p style="color: var(--light-text); font-size: 0.9rem;"><?php echo $product['category']; ?> | <?php echo $product['location']; ?></p>
                        <p style="font-weight: bold; font-size: 1.2rem; margin: 10px 0;"><?php echo format_price($product['price']); ?></p>
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-size: 0.8rem; color: var(--light-text);">Seller: <?php echo $product['seller_name']; ?></span>
                            <a href="product-details.php?id=<?php echo $product['id']; ?>" class="btn btn-primary btn-sm">Details</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No products found. Stay tuned for updates!</p>
        <?php endif; ?>
    </div>
</section>

<section class="why-choose-us" style="margin-top: 60px; padding: 40px; background: var(--white); border-radius: 8px; text-align: center;">
    <h2 style="margin-bottom: 40px;">Why Shop With Us?</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 30px;">
        <div>
            <i class="fas fa-shipping-fast" style="font-size: 3rem; color: var(--secondary-color); margin-bottom: 20px;"></i>
            <h3>Fast Delivery</h3>
            <p>We ensure your orders reach you in the shortest time possible.</p>
        </div>
        <div>
            <i class="fas fa-shield-alt" style="font-size: 3rem; color: var(--secondary-color); margin-bottom: 20px;"></i>
            <h3>Secure Payment</h3>
            <p>Your transactions are protected with industry-standard security.</p>
        </div>
        <div>
            <i class="fas fa-headset" style="font-size: 3rem; color: var(--secondary-color); margin-bottom: 20px;"></i>
            <h3>24/7 Support</h3>
            <p>Our dedicated team is always here to help you with any queries.</p>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
