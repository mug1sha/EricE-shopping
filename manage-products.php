<?php
$page_title = 'Manage Products';
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

require_seller();

$seller_id = $_SESSION['user_id'];

// Handle Deletion
if (isset($_GET['delete_id'])) {
    $delete_id = (int)$_GET['delete_id'];
    
    // Security check: ensure product belongs to seller
    $stmt = $pdo->prepare("SELECT image, document FROM products WHERE id = ? AND seller_id = ?");
    $stmt->execute([$delete_id, $seller_id]);
    $product = $stmt->fetch();
    
    if ($product) {
        // Delete files
        if ($product['image'] && file_exists("uploads/products/" . $product['image'])) {
            unlink("uploads/products/" . $product['image']);
        }
        if ($product['document'] && file_exists("uploads/documents/" . $product['document'])) {
            unlink("uploads/documents/" . $product['document']);
        }
        
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$delete_id]);
        $_SESSION['success'] = "Product deleted successfully!";
    } else {
        $_SESSION['error'] = "Unauthorized or product not found.";
    }
    redirect('manage-products.php');
}

// Fetch all products for this seller
$stmt = $pdo->prepare("SELECT * FROM products WHERE seller_id = ? ORDER BY created_at DESC");
$stmt->execute([$seller_id]);
$products = $stmt->fetchAll();

include 'includes/header.php';
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <h1>Manage Your Products</h1>
    <a href="add-product.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add New Product</a>
</div>

<div style="background: var(--white); border-radius: 8px; box-shadow: var(--shadow); overflow-x: auto;">
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #f8f9fa; text-align: left; border-bottom: 1px solid var(--border-color);">
                <th style="padding: 15px;">Image</th>
                <th style="padding: 15px;">Product Name</th>
                <th style="padding: 15px;">Category</th>
                <th style="padding: 15px;">Price</th>
                <th style="padding: 15px;">Stock</th>
                <th style="padding: 15px;">Added On</th>
                <th style="padding: 15px; text-align: center;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($products): ?>
                <?php foreach ($products as $product): ?>
                    <tr style="border-bottom: 1px solid var(--border-color);">
                        <td style="padding: 15px;">
                            <img src="uploads/products/<?php echo $product['image'] ?? 'default-product.png'; ?>" alt="" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                        </td>
                        <td style="padding: 15px;">
                            <a href="product-details.php?id=<?php echo $product['id']; ?>" style="color: var(--secondary-color); font-weight: 600;"><?php echo $product['product_name']; ?></a>
                        </td>
                        <td style="padding: 15px;"><?php echo $product['category']; ?></td>
                        <td style="padding: 15px;"><?php echo format_price($product['price']); ?></td>
                        <td style="padding: 15px;">
                            <span style="color: <?php echo $product['stock'] < 10 ? 'red' : 'inherit'; ?>; font-weight: <?php echo $product['stock'] < 10 ? 'bold' : 'normal'; ?>;">
                                <?php echo $product['stock']; ?>
                            </span>
                        </td>
                        <td style="padding: 15px; font-size: 0.9rem;"><?php echo date('M d, Y', strtotime($product['created_at'])); ?></td>
                        <td style="padding: 15px; text-align: center;">
                            <div style="display: flex; gap: 10px; justify-content: center;">
                                <a href="add-product.php?edit_id=<?php echo $product['id']; ?>" class="btn btn-sm" style="background: #f1c40f; color: #fff;" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="manage-products.php?delete_id=<?php echo $product['id']; ?>" class="btn btn-danger btn-sm btn-delete" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" style="padding: 40px; text-align: center; color: var(--light-text);">
                        <p>You haven't added any products yet.</p>
                        <a href="add-product.php" class="btn btn-primary" style="margin-top: 15px;">Add Your First Product</a>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
