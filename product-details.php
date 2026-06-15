<?php
$page_title = 'Product Details';
include 'includes/header.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    redirect('products.php');
}

// Fetch product details
$stmt = $pdo->prepare("SELECT p.*, u.fullname as seller_name, u.email as seller_email, u.phone as seller_phone 
                       FROM products p 
                       JOIN users u ON p.seller_id = u.id 
                       WHERE p.id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    $_SESSION['error'] = "Product not found!";
    redirect('products.php');
}

// Fetch average rating and review count
$stmt = $pdo->prepare("SELECT AVG(rating) as avg_rating, COUNT(*) as review_count FROM comments WHERE product_id = ?");
$stmt->execute([$id]);
$stats = $stmt->fetch();
$avg_rating = round($stats['avg_rating'], 1) ?: 0;
$review_count = $stats['review_count'];

// Fetch comments
$stmt = $pdo->prepare("SELECT c.*, u.fullname FROM comments c JOIN users u ON c.customer_id = u.id WHERE c.product_id = ? ORDER BY c.created_at DESC");
$stmt->execute([$id]);
$comments = $stmt->fetchAll();

// Handle adding to cart
if (isset($_POST['add_to_cart'])) {
    if (!is_logged_in()) {
        $_SESSION['error'] = "Please login to add items to cart.";
        redirect('login.php');
    }
    
    if ($_SESSION['role'] !== 'customer') {
        $_SESSION['error'] = "Only customers can add items to cart.";
    } else {
        $quantity = (int)$_POST['quantity'];
        $customer_id = $_SESSION['user_id'];
        
        // Check if item already in cart
        $stmt = $pdo->prepare("SELECT id, quantity FROM cart WHERE customer_id = ? AND product_id = ?");
        $stmt->execute([$customer_id, $id]);
        $existing = $stmt->fetch();
        
        if ($existing) {
            $new_qty = $existing['quantity'] + $quantity;
            $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
            $stmt->execute([$new_qty, $existing['id']]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO cart (customer_id, product_id, quantity) VALUES (?, ?, ?)");
            $stmt->execute([$customer_id, $id, $quantity]);
        }
        
        $_SESSION['success'] = "Product added to cart!";
        redirect("product-details.php?id=$id");
    }
}

// Handle adding comment
if (isset($_POST['submit_comment'])) {
    if (!is_logged_in() || $_SESSION['role'] !== 'customer') {
        $_SESSION['error'] = "Only logged-in customers can leave reviews.";
    } else {
        $comment_text = sanitize($_POST['comment']);
        $rating = (int)$_POST['rating'];
        $customer_id = $_SESSION['user_id'];
        
        $stmt = $pdo->prepare("INSERT INTO comments (customer_id, product_id, comment, rating) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$customer_id, $id, $comment_text, $rating])) {
            $_SESSION['success'] = "Review submitted successfully!";
        } else {
            $_SESSION['error'] = "Failed to submit review.";
        }
        redirect("product-details.php?id=$id");
    }
}
?>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 50px; margin-top: 30px;">
    <!-- Product Images & Info -->
    <div>
        <img src="uploads/products/<?php echo $product['image'] ?? 'default-product.png'; ?>" alt="<?php echo $product['product_name']; ?>" style="width: 100%; border-radius: 8px; box-shadow: var(--shadow); margin-bottom: 20px;">
        
        <?php if ($product['document']): ?>
            <div style="background: #eef2f7; padding: 20px; border-radius: 8px; display: flex; align-items: center; gap: 15px;">
                <i class="fas fa-file-pdf" style="font-size: 2rem; color: #e74c3c;"></i>
                <div style="flex-grow: 1;">
                    <h4 style="margin: 0;">Product Documentation</h4>
                    <p style="margin: 5px 0 0; font-size: 0.9rem; color: var(--light-text);">Learn more about this product.</p>
                </div>
                <a href="uploads/documents/<?php echo $product['document']; ?>" class="btn btn-primary" download>Download</a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Product Details -->
    <div>
        <span style="color: var(--secondary-color); font-weight: 600; text-transform: uppercase; letter-spacing: 1px;"><?php echo $product['category']; ?></span>
        <h1 style="margin: 10px 0 20px;"><?php echo $product['product_name']; ?></h1>
        
        <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 20px;">
            <div style="color: #f1c40f;">
                <?php for($i=1; $i<=5; $i++): ?>
                    <i class="<?php echo $i <= $avg_rating ? 'fas' : 'far'; ?> fa-star"></i>
                <?php endfor; ?>
            </div>
            <span style="font-weight: bold;"><?php echo $avg_rating; ?></span>
            <span style="color: var(--light-text);">(<?php echo $review_count; ?> reviews)</span>
        </div>

        <h2 style="color: var(--secondary-color); font-size: 2rem; margin-bottom: 30px;"><?php echo format_price($product['price']); ?></h2>
        
        <div style="margin-bottom: 30px;">
            <h3>Description</h3>
            <p style="color: var(--light-text); margin-top: 10px;"><?php echo nl2br($product['description']); ?></p>
        </div>

        <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 30px;">
            <h4 style="margin-bottom: 10px;"><i class="fas fa-info-circle"></i> Additional Information</h4>
            <p><strong>Location:</strong> <?php echo $product['location']; ?></p>
            <p><strong>Stock:</strong> <?php echo $product['stock'] > 0 ? $product['stock'] . ' units available' : '<span style="color: red;">Out of stock</span>'; ?></p>
            <p><strong>Seller:</strong> <?php echo $product['seller_name']; ?></p>
        </div>

        <form action="product-details.php?id=<?php echo $id; ?>" method="POST" style="display: flex; gap: 15px; align-items: flex-end;">
            <div class="form-group" style="margin-bottom: 0;">
                <label for="quantity">Quantity</label>
                <input type="number" name="quantity" id="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>" style="width: 80px;" required>
            </div>
            <button type="submit" name="add_to_cart" class="btn btn-primary" style="flex-grow: 1; padding: 12px;" <?php echo $product['stock'] <= 0 ? 'disabled' : ''; ?>>
                <i class="fas fa-shopping-cart"></i> Add to Cart
            </button>
        </form>
    </div>
</div>

<hr style="margin: 60px 0; border: 0; border-top: 1px solid var(--border-color);">

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 50px;">
    <!-- Reviews Listing -->
    <div>
        <h2 style="margin-bottom: 30px;">Customer Reviews</h2>
        <?php if ($comments): ?>
            <?php foreach ($comments as $comment): ?>
                <div style="background: var(--white); padding: 20px; border-radius: 8px; box-shadow: var(--shadow); margin-bottom: 20px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                        <h4 style="margin: 0;"><?php echo $comment['fullname']; ?></h4>
                        <span style="font-size: 0.8rem; color: var(--light-text);"><?php echo date('M d, Y', strtotime($comment['created_at'])); ?></span>
                    </div>
                    <div style="color: #f1c40f; font-size: 0.8rem; margin-bottom: 10px;">
                        <?php for($i=1; $i<=5; $i++): ?>
                            <i class="<?php echo $i <= $comment['rating'] ? 'fas' : 'far'; ?> fa-star"></i>
                        <?php endfor; ?>
                    </div>
                    <p><?php echo nl2br($comment['comment']); ?></p>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No reviews yet. Be the first to review this product!</p>
        <?php endif; ?>
    </div>

    <!-- Review Form -->
    <div>
        <h2 style="margin-bottom: 30px;">Leave a Review</h2>
        <?php if (is_logged_in() && $_SESSION['role'] === 'customer'): ?>
            <form action="product-details.php?id=<?php echo $id; ?>" method="POST" style="background: var(--white); padding: 30px; border-radius: 8px; box-shadow: var(--shadow);">
                <div class="form-group">
                    <label for="rating">Rating</label>
                    <select name="rating" id="rating" required>
                        <option value="5">5 Stars - Excellent</option>
                        <option value="4">4 Stars - Very Good</option>
                        <option value="3">3 Stars - Good</option>
                        <option value="2">2 Stars - Fair</option>
                        <option value="1">1 Star - Poor</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="comment">Your Comment</label>
                    <textarea name="comment" id="comment" rows="5" required style="width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 4px;"></textarea>
                </div>
                <button type="submit" name="submit_comment" class="btn btn-primary" style="width: 100%;">Submit Review</button>
            </form>
        <?php else: ?>
            <div style="background: #fff3cd; padding: 20px; border-radius: 8px; border: 1px solid #ffeeba;">
                <p style="margin: 0;">Please <a href="login.php" style="color: #856404; font-weight: bold; text-decoration: underline;">login as a customer</a> to leave a review.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
