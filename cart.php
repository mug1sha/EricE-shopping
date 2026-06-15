<?php
$page_title = 'Shopping Cart';
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

require_customer();

$customer_id = $_SESSION['user_id'];

// Handle removing from cart
if (isset($_GET['remove_id'])) {
    $remove_id = (int)$_GET['remove_id'];
    $stmt = $pdo->prepare("DELETE FROM cart WHERE id = ? AND customer_id = ?");
    $stmt->execute([$remove_id, $customer_id]);
    $_SESSION['success'] = "Item removed from cart.";
    redirect('cart.php');
}

// Handle updating quantity
if (isset($_POST['update_cart'])) {
    foreach ($_POST['quantity'] as $cart_id => $qty) {
        $qty = (int)$qty;
        if ($qty > 0) {
            $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND customer_id = ?");
            $stmt->execute([$qty, $cart_id, $customer_id]);
        } else {
            $stmt = $pdo->prepare("DELETE FROM cart WHERE id = ? AND customer_id = ?");
            $stmt->execute([$cart_id, $customer_id]);
        }
    }
    $_SESSION['success'] = "Cart updated.";
    redirect('cart.php');
}

// Handle Checkout
if (isset($_POST['checkout'])) {
    // Fetch cart items
    $stmt = $pdo->prepare("SELECT c.*, p.price, p.stock FROM cart c JOIN products p ON c.product_id = p.id WHERE c.customer_id = ?");
    $stmt->execute([$customer_id]);
    $cart_items = $stmt->fetchAll();
    
    if ($cart_items) {
        $pdo->beginTransaction();
        try {
            foreach ($cart_items as $item) {
                if ($item['stock'] < $item['quantity']) {
                    throw new Exception("Not enough stock for one or more items.");
                }
                
                $total_price = $item['price'] * $item['quantity'];
                
                // Create order
                $stmt = $pdo->prepare("INSERT INTO orders (customer_id, product_id, quantity, total_price, status) VALUES (?, ?, ?, ?, 'Pending')");
                $stmt->execute([$customer_id, $item['product_id'], $item['quantity'], $total_price]);
                
                // Update stock
                $stmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
                $stmt->execute([$item['quantity'], $item['product_id']]);
            }
            
            // Clear cart
            $stmt = $pdo->prepare("DELETE FROM cart WHERE customer_id = ?");
            $stmt->execute([$customer_id]);
            
            $pdo->commit();
            $_SESSION['success'] = "Order placed successfully!";
            redirect('my-orders.php');
        } catch (Exception $e) {
            $pdo->rollBack();
            $_SESSION['error'] = "Checkout failed: " . $e->getMessage();
        }
    }
}

// Fetch cart items
$stmt = $pdo->prepare("SELECT c.*, p.product_name, p.price, p.image, p.stock 
                       FROM cart c 
                       JOIN products p ON c.product_id = p.id 
                       WHERE c.customer_id = ?");
$stmt->execute([$customer_id]);
$cart_items = $stmt->fetchAll();

$total_cart_amount = 0;
foreach ($cart_items as $item) {
    $total_cart_amount += $item['price'] * $item['quantity'];
}

include 'includes/header.php';
?>

<h1 style="margin-bottom: 30px;">Your Shopping Cart</h1>

<?php if ($cart_items): ?>
    <div style="display: grid; grid-template-columns: 1fr 350px; gap: 40px; align-items: flex-start;">
        <!-- Cart Items -->
        <form action="cart.php" method="POST">
            <div style="background: var(--white); border-radius: 8px; box-shadow: var(--shadow); overflow: hidden;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #f8f9fa; text-align: left; border-bottom: 1px solid var(--border-color);">
                            <th style="padding: 15px;">Product</th>
                            <th style="padding: 15px;">Price</th>
                            <th style="padding: 15px;">Quantity</th>
                            <th style="padding: 15px;">Total</th>
                            <th style="padding: 15px; text-align: center;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cart_items as $item): ?>
                            <tr style="border-bottom: 1px solid var(--border-color);">
                                <td style="padding: 15px; display: flex; align-items: center; gap: 15px;">
                                    <img src="uploads/products/<?php echo $item['image'] ?? 'default-product.png'; ?>" alt="" style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px;">
                                    <a href="product-details.php?id=<?php echo $item['product_id']; ?>" style="color: var(--secondary-color); font-weight: 600;"><?php echo $item['product_name']; ?></a>
                                </td>
                                <td style="padding: 15px;"><?php echo format_price($item['price']); ?></td>
                                <td style="padding: 15px;">
                                    <input type="number" name="quantity[<?php echo $item['id']; ?>]" value="<?php echo $item['quantity']; ?>" min="1" max="<?php echo $item['stock']; ?>" style="width: 60px; padding: 5px;">
                                </td>
                                <td style="padding: 15px; font-weight: bold;"><?php echo format_price($item['price'] * $item['quantity']); ?></td>
                                <td style="padding: 15px; text-align: center;">
                                    <a href="cart.php?remove_id=<?php echo $item['id']; ?>" class="btn btn-danger btn-sm" title="Remove"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div style="margin-top: 20px; display: flex; justify-content: space-between;">
                <a href="products.php" class="btn" style="background: #eee; color: #333;"><i class="fas fa-arrow-left"></i> Continue Shopping</a>
                <button type="submit" name="update_cart" class="btn btn-primary" style="background: var(--primary-color);">Update Cart</button>
            </div>
        </form>

        <!-- Order Summary -->
        <aside style="background: var(--white); padding: 30px; border-radius: 8px; box-shadow: var(--shadow);">
            <h2 style="margin-bottom: 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 10px;">Order Summary</h2>
            <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                <span>Subtotal</span>
                <span><?php echo format_price($total_cart_amount); ?></span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                <span>Shipping</span>
                <span style="color: var(--success-color);">Free</span>
            </div>
            <hr style="margin: 20px 0; border: 0; border-top: 1px solid var(--border-color);">
            <div style="display: flex; justify-content: space-between; margin-bottom: 30px; font-size: 1.3rem; font-weight: bold;">
                <span>Total</span>
                <span style="color: var(--secondary-color);"><?php echo format_price($total_cart_amount); ?></span>
            </div>
            
            <form action="cart.php" method="POST">
                <button type="submit" name="checkout" class="btn btn-primary" style="width: 100%; padding: 15px; font-size: 1.1rem;">Proceed to Checkout</button>
            </form>
            
            <div style="margin-top: 20px; text-align: center; color: var(--light-text); font-size: 0.9rem;">
                <p><i class="fas fa-shield-alt"></i> Secure Payment Guaranteed</p>
            </div>
        </aside>
    </div>
<?php else: ?>
    <div style="text-align: center; padding: 100px 20px; background: var(--white); border-radius: 8px; box-shadow: var(--shadow);">
        <i class="fas fa-shopping-cart" style="font-size: 5rem; color: var(--border-color); margin-bottom: 30px;"></i>
        <h2>Your cart is empty!</h2>
        <p style="color: var(--light-text); margin: 15px 0 30px;">Looks like you haven't added anything to your cart yet.</p>
        <a href="products.php" class="btn btn-primary" style="padding: 12px 30px;">Start Shopping</a>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
