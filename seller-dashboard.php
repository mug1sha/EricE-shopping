<?php
$page_title = 'Seller Dashboard';
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

require_seller();
include 'includes/header.php';

$seller_id = $_SESSION['user_id'];

// Fetch stats
$stmt = $pdo->prepare("SELECT COUNT(*) FROM products WHERE seller_id = ?");
$stmt->execute([$seller_id]);
$total_products = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM orders o JOIN products p ON o.product_id = p.id WHERE p.seller_id = ?");
$stmt->execute([$seller_id]);
$total_orders = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT SUM(o.total_price) FROM orders o JOIN products p ON o.product_id = p.id WHERE p.seller_id = ? AND o.status = 'Delivered'");
$stmt->execute([$seller_id]);
$total_earnings = $stmt->fetchColumn() ?: 0;

// Recent orders
$stmt = $pdo->prepare("SELECT o.*, p.product_name, u.fullname as customer_name 
                       FROM orders o 
                       JOIN products p ON o.product_id = p.id 
                       JOIN users u ON o.customer_id = u.id
                       WHERE p.seller_id = ? 
                       ORDER BY o.created_at DESC LIMIT 5");
$stmt->execute([$seller_id]);
$recent_orders = $stmt->fetchAll();
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <h1>Seller Dashboard</h1>
    <a href="add-product.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add New Product</a>
</div>

<div class="dashboard-grid">
    <div class="card">
        <i class="fas fa-box" style="font-size: 2rem; color: var(--secondary-color); margin-bottom: 10px;"></i>
        <h3>Total Products</h3>
        <p style="font-size: 1.5rem; font-weight: bold;"><?php echo $total_products; ?></p>
    </div>
    <div class="card">
        <i class="fas fa-shopping-bag" style="font-size: 2rem; color: var(--success-color); margin-bottom: 10px;"></i>
        <h3>Total Orders</h3>
        <p style="font-size: 1.5rem; font-weight: bold;"><?php echo $total_orders; ?></p>
    </div>
    <div class="card">
        <i class="fas fa-dollar-sign" style="font-size: 2rem; color: #f1c40f; margin-bottom: 10px;"></i>
        <h3>Total Earnings</h3>
        <p style="font-size: 1.5rem; font-weight: bold;"><?php echo format_price($total_earnings); ?></p>
    </div>
</div>

<div style="margin-top: 50px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Recent Orders</h2>
        <a href="#" style="color: var(--secondary-color);">View All Orders</a>
    </div>
    
    <div style="background: var(--white); border-radius: 8px; box-shadow: var(--shadow); overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f8f9fa; text-align: left; border-bottom: 1px solid var(--border-color);">
                    <th style="padding: 15px;">Order ID</th>
                    <th style="padding: 15px;">Customer</th>
                    <th style="padding: 15px;">Product</th>
                    <th style="padding: 15px;">Quantity</th>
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
                            <td style="padding: 15px;"><?php echo $order['customer_name']; ?></td>
                            <td style="padding: 15px;"><?php echo $order['product_name']; ?></td>
                            <td style="padding: 15px;"><?php echo $order['quantity']; ?></td>
                            <td style="padding: 15px;"><?php echo format_price($order['total_price']); ?></td>
                            <td style="padding: 15px;">
                                <span style="padding: 5px 10px; border-radius: 20px; font-size: 0.8rem; background: <?php 
                                    echo $order['status'] === 'Delivered' ? '#d4edda; color: #155724;' : 
                                        ($order['status'] === 'Pending' ? '#fff3cd; color: #856404;' : '#f8d7da; color: #721c24;');
                                ?>">
                                    <?php echo $order['status']; ?>
                                </span>
                            </td>
                            <td style="padding: 15px;"><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="padding: 30px; text-align: center; color: var(--light-text);">No orders found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div style="margin-top: 50px; display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
    <div class="card" style="text-align: left;">
        <h3>Quick Actions</h3>
        <ul style="margin-top: 20px;">
            <li style="margin-bottom: 10px;"><a href="add-product.php" style="color: var(--secondary-color);"><i class="fas fa-plus-circle"></i> Add a new product</a></li>
            <li style="margin-bottom: 10px;"><a href="manage-products.php" style="color: var(--secondary-color);"><i class="fas fa-tasks"></i> Manage your products</a></li>
            <li style="margin-bottom: 10px;"><a href="#" style="color: var(--secondary-color);"><i class="fas fa-user-edit"></i> Edit your profile</a></li>
        </ul>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
