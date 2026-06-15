<?php
$page_title = 'Add Product';
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

require_seller();

$edit_mode = false;
$product = [
    'product_name' => '',
    'description' => '',
    'price' => '',
    'category' => '',
    'location' => '',
    'stock' => '',
    'image' => '',
    'document' => ''
];

// Check if editing
if (isset($_GET['edit_id'])) {
    $edit_mode = true;
    $edit_id = (int)$_GET['edit_id'];
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ? AND seller_id = ?");
    $stmt->execute([$edit_id, $_SESSION['user_id']]);
    $product = $stmt->fetch();
    if (!$product) {
        $_SESSION['error'] = "Product not found or unauthorized.";
        redirect('manage-products.php');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['product_name']);
    $desc = sanitize($_POST['description']);
    $price = (float)$_POST['price'];
    $category = sanitize($_POST['category']);
    $location = sanitize($_POST['location']);
    $stock = (int)$_POST['stock'];
    $seller_id = $_SESSION['user_id'];

    // Handle image upload
    $image_name = $product['image'];
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === 0) {
        $uploaded_image = upload_image($_FILES['product_image'], 'uploads/products/');
        if ($uploaded_image) {
            $image_name = $uploaded_image;
        }
    }

    // Handle document upload
    $doc_name = $product['document'];
    if (isset($_FILES['product_document']) && $_FILES['product_document']['error'] === 0) {
        $uploaded_doc = upload_document($_FILES['product_document'], 'uploads/documents/');
        if ($uploaded_doc) {
            $doc_name = $uploaded_doc;
        }
    }

    if ($edit_mode) {
        $stmt = $pdo->prepare("UPDATE products SET product_name = ?, description = ?, price = ?, image = ?, document = ?, location = ?, category = ?, stock = ? WHERE id = ? AND seller_id = ?");
        $success = $stmt->execute([$name, $desc, $price, $image_name, $doc_name, $location, $category, $stock, $edit_id, $seller_id]);
        $msg = "Product updated successfully!";
    } else {
        $stmt = $pdo->prepare("INSERT INTO products (seller_id, product_name, description, price, image, document, location, category, stock) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $success = $stmt->execute([$seller_id, $name, $desc, $price, $image_name, $doc_name, $location, $category, $stock]);
        $msg = "Product added successfully!";
    }

    if ($success) {
        $_SESSION['success'] = $msg;
        redirect('manage-products.php');
    } else {
        $_SESSION['error'] = "Failed to save product. Please try again.";
    }
}

include 'includes/header.php';
?>

<div class="form-container" style="max-width: 800px;">
    <h2><?php echo $edit_mode ? 'Edit Product' : 'Add New Product'; ?></h2>
    <form action="add-product.php<?php echo $edit_mode ? '?edit_id='.$edit_id : ''; ?>" method="POST" enctype="multipart/form-data">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label for="product_name">Product Name</label>
                <input type="text" name="product_name" id="product_name" value="<?php echo $product['product_name']; ?>" required>
            </div>
            <div class="form-group">
                <label for="category">Category</label>
                <input type="text" name="category" id="category" value="<?php echo $product['category']; ?>" placeholder="e.g. Electronics, Fashion" required>
            </div>
        </div>

        <div class="form-group">
            <label for="description">Product Description</label>
            <textarea name="description" id="description" rows="5" style="width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 4px;" required><?php echo $product['description']; ?></textarea>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label for="price">Price ($)</label>
                <input type="number" step="0.01" name="price" id="price" value="<?php echo $product['price']; ?>" required>
            </div>
            <div class="form-group">
                <label for="stock">Stock Quantity</label>
                <input type="number" name="stock" id="stock" value="<?php echo $product['stock']; ?>" required>
            </div>
            <div class="form-group">
                <label for="location">Location</label>
                <input type="text" name="location" id="location" value="<?php echo $product['location']; ?>" placeholder="e.g. New York, Online" required>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label for="product_image">Product Image</label>
                <input type="file" name="product_image" id="product_image" accept="image/*" <?php echo $edit_mode ? '' : 'required'; ?>>
                <?php if ($edit_mode && $product['image']): ?>
                    <p style="font-size: 0.8rem; margin-top: 5px;">Current: <?php echo $product['image']; ?></p>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label for="product_document">Product Document (Optional)</label>
                <input type="file" name="product_document" id="product_document" accept=".pdf,.doc,.docx,.txt">
                <?php if ($edit_mode && $product['document']): ?>
                    <p style="font-size: 0.8rem; margin-top: 5px;">Current: <?php echo $product['document']; ?></p>
                <?php endif; ?>
            </div>
        </div>

        <div style="display: flex; gap: 15px; margin-top: 20px;">
            <button type="submit" class="btn btn-primary" style="flex-grow: 1;">
                <?php echo $edit_mode ? 'Update Product' : 'Add Product'; ?>
            </button>
            <a href="manage-products.php" class="btn" style="background: #ccc; color: #333;">Cancel</a>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
