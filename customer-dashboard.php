<?php
$page_title = 'Customer Dashboard';
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

require_customer();
include 'includes/header.php';

$customer_id = $_SESSION['user_id'];

// Fetch stats
$stmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE customer_id = ?");
$stmt->execute([$customer_id]);
$total_orders = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM cart WHERE customer_id = ?");
$stmt->execute([$customer_id]);
$items_in_cart = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM comments WHERE customer_id = ?");
$stmt->execute([$customer_id]);
$total_reviews = $stmt->fetchColumn();

// Recent orders
$stmt = $pdo->prepare("SELECT o.*, p.product_name, p.image 
                       FROM orders o 
                       JOIN products p ON o.product_id = p.id 
                       WHERE o.customer_id = ? 
                       ORDER BY o.created_at DESC LIMIT 5");
$stmt->execute([$customer_id]);
$recent_orders = $stmt->fetchAll();
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <h1>Welcome, <?php echo $_SESSION['fullname']; ?>!</h1>
    <a href="products.php" class="btn btn-primary"><i class="fas fa-shopping-bag"></i> Continue Shopping</a>
</div>

<div class="dashboard-grid">
    <div class="card">
        <i class="fas fa-shopping-basket" style="font-size: 2rem; color: var(--secondary-color); margin-bottom: 10px;"></i>
        <h3>Total Orders</h3>
        <p style="font-size: 1.5rem; font-weight: bold;"><?php echo $total_orders; ?></p>
        <a href="my-orders.php" style="font-size: 0.9rem; color: var(--secondary-color);">View History</a>
    </div>
    <div class="card">
        <i class="fas fa-shopping-cart" style="font-size: 2rem; color: var(--success-color); margin-bottom: 10px;"></i>
        <h3>Items in Cart</h3>
        <p style="font-size: 1.5rem; font-weight: bold;"><?php echo $items_in_cart; ?></p>
        <a href="cart.php" style="font-size: 0.9rem; color: var(--secondary-color);">Go to Cart</a>
    </div>
    <div class="card">
        <i class="fas fa-star" style="font-size: 2rem; color: #f1c40f; margin-bottom: 10px;"></i>
        <h3>Total Reviews</h3>
        <p style="font-size: 1.5rem; font-weight: bold;"><?php echo $total_reviews; ?></p>
        <a href="#" style="font-size: 0.9rem; color: var(--secondary-color);">See My Reviews</a>
    </div>
</div>

<div style="margin-top: 50px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Your Recent Orders</h2>
        <a href="my-orders.php" style="color: var(--secondary-color);">View All</a>
    </div>
    
    <div style="background: var(--white); border-radius: 8px; box-shadow: var(--shadow); overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f8f9fa; text-align: left; border-bottom: 1px solid var(--border-color);">
                    <th style="padding: 15px;">Order ID</th>
                    <th style="padding: 15px;">Product</th>
                    <th style="padding: 15px;">Total</th>
                    <th style="padding: 15px;">Status</th>
                    <th style="padding: 15px;">Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($recent_orders): ?>
                    <?php foreach ($recent_orders as $order): ?>
                        <tr style="border-bottom: 1px solid var(--border-color);">
                            <td style="padding: 15px;">#<?php echo $order['id']; ?></td>
                            <td style="padding: 15px; display: flex; align-items: center; gap: 10px;">
                                <img src="uploads/products/<?php echo $order['image'] ?? 'default-product.png'; ?>" alt="" style="width: 35px; height: 35px; object-fit: cover; border-radius: 4px;">
                                <span><?php echo $order['product_name']; ?></span>
                            </td>
                            <td style="padding: 15px;"><?php echo format_price($order['total_price']); ?></td>
                            <td style="padding: 15px;">
                                <span style="padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; background: <?php 
                                    echo $order['status'] === 'Delivered' ? '#d4edda; color: #155724;' : 
                                        ($order['status'] === 'Pending' ? '#fff3cd; color: #856404;' : '#f8d7da; color: #721c24;');
                                ?>">
                                    <?php echo $order['status']; ?>
                                </span>
                            </td>
                            <td style="padding: 15px; font-size: 0.85rem;"><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="padding: 30px; text-align: center; color: var(--light-text);">You haven't placed any orders yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div style="margin-top: 50px; display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
    <div class="card" style="text-align: left;">
        <h3>Account Settings</h3>
        <ul style="margin-top: 20px;">
            <li style="margin-bottom: 12px;"><a href="#" style="color: var(--secondary-color);"><i class="fas fa-user-circle"></i> Update Profile Information</a></li>
            <li style="margin-bottom: 12px;"><a href="#" style="color: var(--secondary-color);"><i class="fas fa-lock"></i> Change Password</a></li>
            <li style="margin-bottom: 12px;"><a href="#" style="color: var(--secondary-color);"><i class="fas fa-map-marker-alt"></i> Manage Shipping Addresses</a></li>
        </ul>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
