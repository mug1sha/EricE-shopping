<?php
$page_title = 'Admin Dashboard';
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

require_admin();
include 'includes/header.php';

// Fetch system stats
$total_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$total_products = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$total_orders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$total_sales = $pdo->query("SELECT SUM(total_price) FROM orders WHERE status = 'Delivered'")->fetchColumn() ?: 0;

// Recent users
$recent_users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 5")->fetchAll();

// Recent products
$recent_products = $pdo->query("SELECT p.*, u.fullname as seller_name FROM products p JOIN users u ON p.seller_id = u.id ORDER BY p.created_at DESC LIMIT 5")->fetchAll();
?>

<h1 style="margin-bottom: 30px;">Admin Dashboard</h1>

<div class="dashboard-grid">
    <div class="card">
        <i class="fas fa-users" style="font-size: 2rem; color: var(--secondary-color); margin-bottom: 10px;"></i>
        <h3>Total Users</h3>
        <p style="font-size: 1.5rem; font-weight: bold;"><?php echo $total_users; ?></p>
        <a href="manage-users.php" style="font-size: 0.9rem; color: var(--secondary-color);">Manage Users</a>
    </div>
    <div class="card">
        <i class="fas fa-box-open" style="font-size: 2rem; color: var(--success-color); margin-bottom: 10px;"></i>
        <h3>Total Products</h3>
        <p style="font-size: 1.5rem; font-weight: bold;"><?php echo $total_products; ?></p>
        <a href="products.php" style="font-size: 0.9rem; color: var(--secondary-color);">View All Products</a>
    </div>
    <div class="card">
        <i class="fas fa-shopping-cart" style="font-size: 2rem; color: var(--accent-color); margin-bottom: 10px;"></i>
        <h3>Total Orders</h3>
        <p style="font-size: 1.5rem; font-weight: bold;"><?php echo $total_orders; ?></p>
        <a href="manage-orders.php" style="font-size: 0.9rem; color: var(--secondary-color);">Manage Orders</a>
    </div>
    <div class="card">
        <i class="fas fa-chart-line" style="font-size: 2rem; color: #f1c40f; margin-bottom: 10px;"></i>
        <h3>Total Sales</h3>
        <p style="font-size: 1.5rem; font-weight: bold;"><?php echo format_price($total_sales); ?></p>
        <span style="font-size: 0.9rem; color: var(--light-text);">Delivered orders</span>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(450px, 1fr)); gap: 30px; margin-top: 50px;">
    <!-- Recent Users -->
    <div style="background: var(--white); padding: 25px; border-radius: 8px; box-shadow: var(--shadow);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3>Recently Registered Users</h3>
            <a href="manage-users.php" class="btn btn-sm btn-primary">View All</a>
        </div>
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="text-align: left; border-bottom: 1px solid var(--border-color);">
                    <th style="padding: 10px;">User</th>
                    <th style="padding: 10px;">Role</th>
                    <th style="padding: 10px;">Joined</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recent_users as $user): ?>
                    <tr style="border-bottom: 1px solid #f8f9fa;">
                        <td style="padding: 10px;">
                            <div style="font-weight: 600;"><?php echo $user['fullname']; ?></div>
                            <div style="font-size: 0.8rem; color: var(--light-text);"><?php echo $user['email']; ?></div>
                        </td>
                        <td style="padding: 10px; text-transform: capitalize;"><?php echo $user['role']; ?></td>
                        <td style="padding: 10px; font-size: 0.85rem;"><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Recent Products -->
    <div style="background: var(--white); padding: 25px; border-radius: 8px; box-shadow: var(--shadow);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3>Recently Added Products</h3>
            <a href="products.php" class="btn btn-sm btn-primary">View All</a>
        </div>
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="text-align: left; border-bottom: 1px solid var(--border-color);">
                    <th style="padding: 10px;">Product</th>
                    <th style="padding: 10px;">Seller</th>
                    <th style="padding: 10px;">Price</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recent_products as $product): ?>
                    <tr style="border-bottom: 1px solid #f8f9fa;">
                        <td style="padding: 10px;">
                            <div style="font-weight: 600;"><?php echo $product['product_name']; ?></div>
                            <div style="font-size: 0.8rem; color: var(--light-text);"><?php echo $product['category']; ?></div>
                        </td>
                        <td style="padding: 10px;"><?php echo $product['seller_name']; ?></td>
                        <td style="padding: 10px; font-weight: bold;"><?php echo format_price($product['price']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div style="margin-top: 50px; background: var(--white); padding: 30px; border-radius: 8px; box-shadow: var(--shadow);">
    <h3>System Quick Tasks</h3>
    <div style="display: flex; gap: 15px; flex-wrap: wrap; margin-top: 20px;">
        <a href="manage-users.php" class="btn btn-primary"><i class="fas fa-user-shield"></i> User Moderation</a>
        <a href="manage-orders.php" class="btn btn-primary" style="background: var(--accent-color);"><i class="fas fa-tasks"></i> Order Management</a>
        <a href="#" class="btn btn-primary" style="background: #2ecc71;"><i class="fas fa-file-export"></i> Generate Reports</a>
        <a href="#" class="btn" style="background: #34495e; color: #fff;"><i class="fas fa-cog"></i> Site Settings</a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
