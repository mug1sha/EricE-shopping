<?php
$page_title = 'Manage Orders';
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

require_admin();

// Handle Status Update
if (isset($_POST['update_status'])) {
    $order_id = (int)$_POST['order_id'];
    $new_status = sanitize($_POST['status']);
    
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    if ($stmt->execute([$new_status, $order_id])) {
        $_SESSION['success'] = "Order #$order_id status updated to $new_status.";
    } else {
        $_SESSION['error'] = "Failed to update order status.";
    }
    redirect('manage-orders.php');
}

// Fetch all orders with user and product details
$stmt = $pdo->query("SELECT o.*, u.fullname as customer_name, p.product_name, s.fullname as seller_name 
                       FROM orders o 
                       JOIN users u ON o.customer_id = u.id 
                       JOIN products p ON o.product_id = p.id
                       JOIN users s ON p.seller_id = s.id
                       ORDER BY o.created_at DESC");
$orders = $stmt->fetchAll();

include 'includes/header.php';
?>

<h1 style="margin-bottom: 30px;">Manage All Orders</h1>

<div style="background: var(--white); border-radius: 8px; box-shadow: var(--shadow); overflow-x: auto;">
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #f8f9fa; text-align: left; border-bottom: 1px solid var(--border-color);">
                <th style="padding: 15px;">Order ID</th>
                <th style="padding: 15px;">Customer</th>
                <th style="padding: 15px;">Product</th>
                <th style="padding: 15px;">Seller</th>
                <th style="padding: 15px;">Total</th>
                <th style="padding: 15px;">Status</th>
                <th style="padding: 15px; text-align: center;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($orders): ?>
                <?php foreach ($orders as $order): ?>
                    <tr style="border-bottom: 1px solid var(--border-color);">
                        <td style="padding: 15px;">#<?php echo $order['id']; ?></td>
                        <td style="padding: 15px;"><?php echo $order['customer_name']; ?></td>
                        <td style="padding: 15px;"><?php echo $order['product_name']; ?></td>
                        <td style="padding: 15px;"><?php echo $order['seller_name']; ?></td>
                        <td style="padding: 15px; font-weight: bold;"><?php echo format_price($order['total_price']); ?></td>
                        <td style="padding: 15px;">
                            <span style="padding: 4px 10px; border-radius: 20px; font-size: 0.8rem; background: <?php 
                                switch($order['status']) {
                                    case 'Delivered': echo '#d4edda; color: #155724;'; break;
                                    case 'Processing': echo '#cce5ff; color: #004085;'; break;
                                    case 'Cancelled': echo '#f8d7da; color: #721c24;'; break;
                                    default: echo '#fff3cd; color: #856404;'; // Pending
                                }
                            ?>">
                                <?php echo $order['status']; ?>
                            </span>
                        </td>
                        <td style="padding: 15px; text-align: center;">
                            <form action="manage-orders.php" method="POST" style="display: flex; gap: 10px; justify-content: center;">
                                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                <select name="status" style="padding: 5px; font-size: 0.8rem; border-radius: 4px; border: 1px solid var(--border-color);">
                                    <option value="Pending" <?php echo $order['status'] === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="Processing" <?php echo $order['status'] === 'Processing' ? 'selected' : ''; ?>>Processing</option>
                                    <option value="Delivered" <?php echo $order['status'] === 'Delivered' ? 'selected' : ''; ?>>Delivered</option>
                                    <option value="Cancelled" <?php echo $order['status'] === 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                </select>
                                <button type="submit" name="update_status" class="btn btn-primary btn-sm" title="Update Status">
                                    <i class="fas fa-check"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" style="padding: 30px; text-align: center; color: var(--light-text);">No orders found in the system.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
