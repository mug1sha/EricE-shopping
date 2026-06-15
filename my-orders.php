<?php
$page_title = 'My Orders';
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

require_customer();

$customer_id = $_SESSION['user_id'];

// Fetch all orders for this customer
$stmt = $pdo->prepare("SELECT o.*, p.product_name, p.image, u.fullname as seller_name 
                       FROM orders o 
                       JOIN products p ON o.product_id = p.id 
                       JOIN users u ON p.seller_id = u.id
                       WHERE o.customer_id = ? 
                       ORDER BY o.created_at DESC");
$stmt->execute([$customer_id]);
$orders = $stmt->fetchAll();

include 'includes/header.php';
?>

<h1 style="margin-bottom: 30px;">Order History</h1>

<div style="background: var(--white); border-radius: 8px; box-shadow: var(--shadow); overflow-x: auto;">
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #f8f9fa; text-align: left; border-bottom: 1px solid var(--border-color);">
                <th style="padding: 15px;">Order ID</th>
                <th style="padding: 15px;">Product</th>
                <th style="padding: 15px;">Seller</th>
                <th style="padding: 15px;">Qty</th>
                <th style="padding: 15px;">Total Price</th>
                <th style="padding: 15px;">Status</th>
                <th style="padding: 15px;">Date</th>
                <th style="padding: 15px; text-align: center;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($orders): ?>
                <?php foreach ($orders as $order): ?>
                    <tr style="border-bottom: 1px solid var(--border-color);">
                        <td style="padding: 15px;">#<?php echo $order['id']; ?></td>
                        <td style="padding: 15px; display: flex; align-items: center; gap: 10px;">
                            <img src="uploads/products/<?php echo $order['image'] ?? 'default-product.png'; ?>" alt="" style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px;">
                            <span><?php echo $order['product_name']; ?></span>
                        </td>
                        <td style="padding: 15px;"><?php echo $order['seller_name']; ?></td>
                        <td style="padding: 15px;"><?php echo $order['quantity']; ?></td>
                        <td style="padding: 15px; font-weight: bold;"><?php echo format_price($order['total_price']); ?></td>
                        <td style="padding: 15px;">
                            <span style="padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; background: <?php 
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
                        <td style="padding: 15px; font-size: 0.9rem;"><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                        <td style="padding: 15px; text-align: center;">
                            <a href="product-details.php?id=<?php echo $order['product_id']; ?>" class="btn btn-sm btn-primary">Rate Product</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" style="padding: 40px; text-align: center; color: var(--light-text);">
                        <p>You haven't placed any orders yet.</p>
                        <a href="products.php" class="btn btn-primary" style="margin-top: 15px;">Start Shopping</a>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
